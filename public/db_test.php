<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

$out = "";
foreach(['data_produk', 'info_umum', 'data_penjualan', 'users'] as $t) {
    if (!Schema::hasTable($t)) {
        $out .= "Table $t not found\n";
        continue;
    }
    $out .= "Table: $t\n";
    $cols = Schema::getColumnListing($t);
    $out .= "Columns: " . implode(', ', $cols) . "\n";
    try {
        $records = DB::table($t)->limit(1)->get();
        $out .= "First Record: " . json_encode($records) . "\n";
    } catch (\Exception $e) {
        $out .= "Error: " . $e->getMessage() . "\n";
    }
    $out .= "-------------------\n";
}
file_put_contents(__DIR__.'/db_test.txt', $out);
echo "Done";
