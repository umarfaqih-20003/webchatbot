<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

$tables = Schema::getTables();
foreach ($tables as $table) {
    echo "Table: " . $table['name'] . "\n";
    $columns = Schema::getColumnListing($table['name']);
    echo "Columns: " . implode(", ", $columns) . "\n\n";
}
