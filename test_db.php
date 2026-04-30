<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    $results = DB::select('SELECT 1');
    echo "Database connection success!\n";
    print_r($results);
} catch (\Exception $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
}
