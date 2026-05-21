<?php
/**
 * Standalone Migration Script for Chart of Accounts (COA)
 * Usage: Run this file from the browser or CLI.
 */

define('ENVIRONMENT', 'development');
define('BASEPATH', 'fixed');
require_once 'application/config/database.php';
$db_cfg = $db['default'];

$mysqli = new mysqli($db_cfg['hostname'], $db_cfg['username'], $db_cfg['password'], $db_cfg['database']);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "<pre>";
echo "Starting COA Migration...\n";

// Function to generate UUID v4
function generate_uuid() {
    return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff), mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
    );
}

// 1. Clear existing data (Careful: This is for "normalized" DB as requested)
$mysqli->query("SET FOREIGN_KEY_CHECKS = 0");
$mysqli->query("TRUNCATE TABLE daftar_akun");
$mysqli->query("TRUNCATE TABLE kategori_akun");
$mysqli->query("SET FOREIGN_KEY_CHECKS = 1");

$id_cabang = 1; // Default to branch 1

// 2. Define Categories
$categories = [
    'Aktiva / Aset',
    'Kewajiban',
    'Modal',
    'Pendapatan',
    'Harga Pokok Penjualan',
    'Beban Usaha'
];

$cat_map = [];

foreach ($categories as $cat_name) {
    $uuid = generate_uuid();
    $stmt = $mysqli->prepare("INSERT INTO kategori_akun (id, kategori_akun, id_cabang) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $uuid, $cat_name, $id_cabang);
    if ($stmt->execute()) {
        $cat_map[$cat_name] = $uuid;
        echo "Inserted Category: $cat_name\n";
    }
    $stmt->close();
}

// 3. Define Accounts
$accounts = [
    // Aktiva / Aset
    ['1001', 'Kas', 'Aktiva / Aset', 'Neraca', 'Debit', 0],
    ['1002', 'Bank', 'Aktiva / Aset', 'Neraca', 'Debit', 10000000],
    ['1003', 'Piutang Usaha', 'Aktiva / Aset', 'Neraca', 'Debit', 0],
    ['1004', 'Persediaan Barang Dagang', 'Aktiva / Aset', 'Neraca', 'Debit', 0],
    
    // Kewajiban
    ['2001', 'Hutang Usaha', 'Kewajiban', 'Neraca', 'Kredit', 0],
    
    // Modal
    ['3001', 'Modal Pemilik', 'Modal', 'Neraca', 'Kredit', 10000000],
    ['3002', 'Prive', 'Modal', 'Neraca', 'Debit', 0],
    
    // Pendapatan
    ['4001', 'Penjualan', 'Pendapatan', 'Laba/Rugi', 'Kredit', 0],
    ['4002', 'Retur Penjualan', 'Pendapatan', 'Laba/Rugi', 'Debit', 0],
    ['4003', 'Diskon Penjualan', 'Pendapatan', 'Laba/Rugi', 'Debit', 0],
    ['4004', 'Pendapatan Lainnya', 'Pendapatan', 'Laba/Rugi', 'Kredit', 0],
    
    // Harga Pokok Penjualan
    ['5001', 'Pembelian', 'Harga Pokok Penjualan', 'Laba/Rugi', 'Debit', 0],
    ['5002', 'Retur Pembelian', 'Harga Pokok Penjualan', 'Laba/Rugi', 'Kredit', 0],
    ['5003', 'Potongan Pembelian', 'Harga Pokok Penjualan', 'Laba/Rugi', 'Kredit', 0],
    ['5004', 'Harga Pokok Penjualan', 'Harga Pokok Penjualan', 'Laba/Rugi', 'Debit', 0],
    
    // Beban Usaha
    ['6001', 'Beban Gaji', 'Beban Usaha', 'Laba/Rugi', 'Debit', 0],
    ['6002', 'Beban Listrik, Air, Wifi, Telp', 'Beban Usaha', 'Laba/Rugi', 'Debit', 0],
    ['6003', 'Beban Administrasi & Umum', 'Beban Usaha', 'Laba/Rugi', 'Debit', 0],
    ['6004', 'Beban Selisih Stok Opname', 'Beban Usaha', 'Laba/Rugi', 'Debit', 0],
    ['6005', 'Beban Lain-Lain', 'Beban Usaha', 'Laba/Rugi', 'Debit', 0],
];

foreach ($accounts as $acc) {
    $uuid = generate_uuid();
    $cat_id = $cat_map[$acc[2]];
    
    $stmt = $mysqli->prepare("INSERT INTO daftar_akun (id, nomor_akun, nama_akun, kelompok, posisi, saldo_awal, id_kategori_akun, id_cabang) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssdsi", $uuid, $acc[0], $acc[1], $acc[3], $acc[4], $acc[5], $cat_id, $id_cabang);
    
    if ($stmt->execute()) {
        echo "Inserted Account: {$acc[0]} - {$acc[1]}\n";
    } else {
        echo "Error inserting {$acc[1]}: " . $stmt->error . "\n";
    }
    $stmt->close();
}

echo "\nMigration Completed Successfully.\n";
echo "Silakan hapus file ini demi keamanan.\n";
echo "</pre>";
?>
