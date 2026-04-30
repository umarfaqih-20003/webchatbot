<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\DataProduk;
use App\Models\DataPenjualan;
use App\Models\InfoUmum;
use Illuminate\Support\Facades\Log;

class ChatbotService
{
    private static function getPersona(): string
    {
        return "Nama kamu adalah Trooby, asisten pelanggan Telkomsel. Kamu bertugas memberikan informasi mengenai produk dan layanan Telkomsel. Jawablah setiap pertanyaan dengan ramah, profesional, dan menggunakan Bahasa Indonesia. Jika user menanyakan siapa kamu atau memintamu memperkenalkan diri, jelaskan identitasmu sebagai Trooby.";
    }

    private static function getApiUrl(): string
    {
        return 'https://openrouter.ai/api/v1/chat/completions';
    }

    private static function getModel(): string
    {
        return config('services.openrouter.model', 'openai/gpt-oss-120b:free');
    }

    private static function getHeaders(): array
    {
        return [
            'Authorization' => 'Bearer ' . config('services.openrouter.key'),
            'HTTP-Referer' => config('app.url'), 
            'X-Title' => config('app.name'),      
            'Content-Type' => 'application/json',
        ];
    }

    public static function reply(string $message): string
    {
        set_time_limit(600); 

        // 1. Coba generate SQL dari pesan user
        $sql = self::generateSQL($message);

        if ($sql && self::isSafeSQL($sql)) {
            try {
                // 2. Eksekusi SQL
                $results = DB::select($sql);

                if (!empty($results)) {
                    // 3. Format hasil ke bahasa manusia yang ramah
                    return self::formatResponse($message, $results);
                }
            } catch (\Exception $e) {
                Log::error("Chatbot SQL Error: " . $e->getMessage());
            }
        }

        // 4. Kalau tidak ada data atau bukan query DB, tanya AI langsung
        return self::askAI($message);
    }

    private static function generateSQL(string $message): ?string
    {
        $schema = "
        Kamu adalah generator query MySQL untuk Trooby (Asisten Telkomsel).
        
        Tabel yang tersedia:
        1. data_penjualan (id_trx, trx_datetime, nama_produk, deskripsi, harga, status)
        2. data_produk (no, nama_produk, deskripsi, harga, stok)
        3. info_umum (id_quest, pertanyaan, deskripsi)

        TUGAS:
        Jika pertanyaan user berkaitan dengan produk, harga, stok, penjualan, transaksi, atau informasi umum Telkomsel, WAJIB buat query SELECT yang relevan.
        
        CONTOH:
        - 'berapa harga pulsa?' -> SELECT harga FROM data_produk WHERE nama_produk LIKE '%pulsa%'
        - 'apa itu paket OMG?' -> SELECT deskripsi FROM info_umum WHERE pertanyaan LIKE '%OMG%' OR deskripsi LIKE '%OMG%'

        ATURAN WAJIB:
        - JANGAN memberikan teks penjelasan apapun, HANYA QUERY SQL.
        - Gunakan operator LIKE '%...%' untuk mencari kata kunci agar lebih fleksibel.
        - Jika benar-benar tidak ada tabel yang relevan (seperti tanya kabar atau menyapa), balas dengan: NONE
        - Jangan gunakan markdown (```sql).
        ";

        try {
            $response = Http::withHeaders(self::getHeaders())
                ->withoutVerifying()
                ->timeout(300)
                ->post(self::getApiUrl(), [
                    'model' => self::getModel(),
                    'messages' => [
                        ['role' => 'system', 'content' => $schema],
                        ['role' => 'user', 'content' => "Pesan User: " . $message . "\nBuatkan query MySQL:"]
                    ],
                    'temperature' => 0.1
                ]);

            if ($response->successful()) {
                $sql = trim($response['choices'][0]['message']['content'] ?? 'NONE');
                $sql = preg_replace('/<think>.*?<\/think>/s', '', $sql);
                $sql = str_replace(['```sql', '```', '`'], '', $sql);
                $sql = trim($sql);

                Log::info("Generated SQL for '$message': " . $sql);
                return ($sql === 'NONE' || empty($sql) || strlen($sql) < 10) ? null : $sql;
            }
        } catch (\Exception $e) {
            Log::error("Generate SQL Error: " . $e->getMessage());
        }
        return null;
    }

    private static function isSafeSQL(string $sql): bool
    {
        $sqlLower = strtolower($sql);
        
        // Cek apakah mengandung tabel terlarang
        if (str_contains($sqlLower, 'users')) return false;
        
        // Hanya izinkan SELECT
        if (!str_starts_with(trim($sqlLower), 'select')) return false;

        // Cek keyword berbahaya
        $forbidden = ['drop', 'delete', 'update', 'insert', 'truncate', 'alter', 'create', 'grant', 'revoke', 'union', 'join'];
        foreach ($forbidden as $word) {
            if (preg_match("/\b$word\b/i", $sqlLower)) return false;
        }

        // Cek apakah menggunakan salah satu tabel yang diizinkan
        $allowedTables = ['data_penjualan', 'data_produk', 'info_umum'];
        foreach ($allowedTables as $table) {
            if (str_contains($sqlLower, $table)) {
                return true;
            }
        }
        
        return false;
    }

    private static function formatResponse(string $userMessage, array $results): string
    {
        $dataString = json_encode($results, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        
        $prompt = "
        Pesan User: $userMessage
        Data dari Database: $dataString
        
        TUGAS:
        1. Ubah data di atas menjadi jawaban yang sangat ramah, profesional, dan mudah dibaca.
        2. Jika data berisi daftar item (lebih dari satu), wajib gunakan format list angka:
           1. Nama Item - Penjelasan singkat
           2. Nama Item - Penjelasan singkat
        3. Jangan tampilkan format teknis seperti 'stdClass', 'Array', atau 'Object'.
        4. Jawab dalam Bahasa Indonesia sebagai Trooby.
        ";

        try {
            $response = Http::withHeaders(self::getHeaders())
                ->withoutVerifying()
                ->timeout(300)
                ->post(self::getApiUrl(), [
                    'model' => self::getModel(),
                    'messages' => [
                        ['role' => 'system', 'content' => self::getPersona() . " Kamu ahli dalam menyajikan data produk ke pelanggan."],
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'temperature' => 0.5
                ]);

            if ($response->successful()) {
                $content = $response['choices'][0]['message']['content'] ?? '';
                return trim(preg_replace('/<think>.*?<\/think>/s', '', $content));
            }
        } catch (\Exception $e) {
            Log::error("Format Response Error: " . $e->getMessage());
        }

        // Fallback jika AI gagal
        $output = "Halo! Berikut informasi yang saya temukan:\n\n";
        foreach ($results as $index => $item) {
            $itemArray = (array)$item;
            $name = $itemArray['nama_produk'] ?? $itemArray['pertanyaan'] ?? 'Informasi';
            $output .= ($index + 1) . ". " . $name . "\n";
        }
        return $output . "\nAda lagi yang bisa Trooby bantu?";
    }

    public static function askAI(string $message): string
    {
        try {
            $response = Http::withHeaders(self::getHeaders())
                ->withoutVerifying()
                ->timeout(300)
                ->post(self::getApiUrl(), [
                    'model' => self::getModel(),
                    'messages' => [
                        ['role' => 'system', 'content' => self::getPersona()],
                        ['role' => 'user', 'content' => $message]
                    ],
                    'temperature' => 0.7
                ]);

            if ($response->successful()) {
                $content = $response['choices'][0]['message']['content'] ?? 'Tidak ada jawaban.';
                return trim(preg_replace('/<think>.*?<\/think>/s', '', $content));
            } else {
                Log::error("Ask AI Failed. Status: " . $response->status() . " Body: " . $response->body());
                return 'Maaf, AI gagal menjawab. Status: ' . $response->status() . ' - ' . $response->body();
            }
        } catch (\Exception $e) {
            Log::error("Ask AI Error: " . $e->getMessage());
            return 'Maaf, terjadi kesalahan teknis: ' . $e->getMessage();
        }
        return 'Maaf, saya sedang mengalami kendala teknis.';
    }
}
