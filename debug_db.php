<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

foreach(['data_produk', 'info_umum', 'data_penjualan'] as $t) {
    echo "Table: $t\n";
    try {
        $cols = Schema::getColumnListing($t);
        print_r($cols);
        $first = DB::table($t)->first();
        if ($first) {
            echo "First record keys: " . implode(', ', array_keys((array)$first)) . "\n";
        }
    } catch (\Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
    echo "-------------------\n";
}
