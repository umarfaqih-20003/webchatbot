<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\ChatbotService;

echo "Verifying Config...\n";
echo "LM_STUDIO_API_BASE: " . env('LM_STUDIO_API_BASE') . "\n";
echo "LM_STUDIO_MODEL: " . env('LM_STUDIO_MODEL') . "\n";
echo "Services Config URL: " . config('services.lmstudio.url') . "\n";

// Test if ChatbotService class exists
if (class_exists(ChatbotService::class)) {
    echo "ChatbotService class found.\n";
} else {
    echo "ChatbotService class NOT found.\n";
    exit(1);
}

echo "Verification complete.\n";
