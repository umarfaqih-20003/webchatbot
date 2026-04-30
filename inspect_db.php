<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

$tables = ['users', 'data_penjualan', 'info_umum', 'data_produk'];
foreach ($tables as $table) {
    echo "--- $table ---\n";
    try {
        if (Schema::hasTable($table)) {
            $columns = Schema::getColumnListing($table);
            echo "Columns: " . implode(", ", $columns) . "\n";
            $first = DB::table($table)->first();
            if ($first) {
                print_r($first);
            } else {
                echo "No data found.\n";
            }
        } else {
            echo "Table does not exist.\n";
        }
    } catch (\Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
