<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$tables = ['kategori_sepatu', 'sepatu', 'sepatu_masuk', 'sepatu_keluar', 'users'];

foreach ($tables as $table) {
    echo "Table: $table\n";
    try {
        $columns = DB::select("DESCRIBE $table");
        foreach ($columns as $column) {
            echo "  {$column->Field} - {$column->Type} - " . ($column->Null === 'YES' ? 'NULL' : 'NOT NULL') . "\n";
        }
    } catch (\Exception $e) {
        echo "  Error: " . $e->getMessage() . "\n";
    }
    echo "\n";
}
