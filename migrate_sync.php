<?php
// Untuk memudahkan eksekusi di Hosting tanpa ubah password, kita panggil config database bawaan aplikasi
require_once dirname(__FILE__) . '/application/config/database.php';

$db_host = $db['default']['hostname'];
$db_user = $db['default']['username'];
$db_pass = $db['default']['password'];
$db_name = $db['default']['database'];

$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($mysqli->connect_errno) {
    die("Connect Error: " . $mysqli->connect_error);
}

$tables = [
    'barang', 'daftar_akun', 'hutang_bayar', 'jenis_pelanggan', 'jurnal', 
    'kas', 'kategori', 'kategori_akun', 'pelanggan', 'pembelian_detail', 
    'pengaturan', 'penjualan', 'penjualan_detail', 'piutang_bayar', 
    'produk_satuan', 'retur_beli_detail', 'retur_jual_detail', 'sales', 
    'satuan', 'stok_detail', 'stok_opname', 'stok_opname_detail', 
    'supplier', 'users', 'user_access'
];

echo "<pre>";
echo "Starting Migration for Sync Preparedness Phase 1...\n";

foreach ($tables as $table) {
    echo "Processing table: $table...\n";
    
    // 1. Alter Table
    $alterQuery = "ALTER TABLE `$table`
        ADD COLUMN IF NOT EXISTS `uuid` VARCHAR(36) NULL UNIQUE,
        ADD COLUMN IF NOT EXISTS `sync_status` ENUM('pending', 'synced', 'failed') DEFAULT 'pending',
        ADD COLUMN IF NOT EXISTS `sync_date` DATETIME NULL,
        ADD COLUMN IF NOT EXISTS `is_deleted` TINYINT(1) DEFAULT 0,
        ADD COLUMN IF NOT EXISTS `deleted_at` DATETIME NULL;";
    
    if($mysqli->query($alterQuery)) {
        echo "- Columns added successfully.\n";
    } else {
        echo "- Error adding columns: " . $mysqli->error . "\n";
    }

    // 2. Generate UUIDs for existing rows where uuid is NULL
    $updateQuery = "UPDATE `$table` SET `uuid` = UUID() WHERE `uuid` IS NULL;";
    if($mysqli->query($updateQuery)) {
        echo "- UUIDs generated for existing rows.\n";
    } else {
        echo "- Error generating UUIDs: " . $mysqli->error . "\n";
    }
    
    echo "----------------------------------------\n";
}

echo "\nMIGRATION COMPLETED SUCCESSFULY.\n";
echo "</pre>";
$mysqli->close();
?>
