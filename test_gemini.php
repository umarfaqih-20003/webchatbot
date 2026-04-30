<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Http;

$key = env('GOOGLE_API_KEY');
$model = env('GEMINI_MODEL', 'gemini-1.5-flash');

echo "Testing Gemini API directly with env() values...\n";
echo "Key prefix: " . substr($key, 0, 8) . "\n";
echo "Model: " . $model . "\n";

$url = "https://generativelanguage.googleapis.com/v1beta/openai/chat/completions?key={$key}";

try {
    $response = Http::timeout(20)->post($url, [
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
