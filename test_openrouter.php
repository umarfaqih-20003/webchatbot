<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Http;

$key = env('OPENROUTER_API_KEY');
$model = env('OPENROUTER_MODEL', 'google/gemini-2.0-flash-lite-preview-02-05:free');

echo "Testing OpenRouter API directly with env() values...\n";
echo "Key prefix: " . substr($key, 0, 10) . "...\n";
echo "Model: " . $model . "\n";

$url = "https://openrouter.ai/api/v1/chat/completions";

try {
    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $key,
        'Content-Type' => 'application/json',
    ])->timeout(20)->post($url, [
        'model' => $model,
        'messages' => [
            ['role' => 'user', 'content' => 'Halo, apakah kamu aktif?']
        ]
    ]);

    echo "Status: " . $response->status() . "\n";
    if ($response->successful()) {
        echo "Response: " . ($response['choices'][0]['message']['content'] ?? 'No content') . "\n";
    } else {
        echo "Body: " . $response->body() . "\n";
    }
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
