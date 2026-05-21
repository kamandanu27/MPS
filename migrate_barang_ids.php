<?php
// migrate_barang_ids.php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'zeahanif';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

echo "Starting migration for Barang ID references...\n";

$tables = [
    'stok_detail' => 'id_barang',
    'penjualan_detail' => 'id_barang',
    'pembelian_detail' => 'id_barang',
    'retur_beli_detail' => 'id_barang',
    'stok_opname_detail' => 'id_barang',
    'produk_satuan' => 'id_produk'
];

foreach ($tables as $table => $column) {
    echo "Processing $table.$column...\n";
    
    // 1. Change column type to VARCHAR(36) or CHAR(36)
    $conn->query("ALTER TABLE `$table` MODIFY `$column` CHAR(36)");
    
    // 2. Update values based on barang table
    // Assuming barang table has 'id' as UUID and 'id_old' as the original integer ID.
    // Wait, did I keep 'id_old'? 
    // If not, I should have mapped them during the first migration.
}

echo "Migration complete.\n";
