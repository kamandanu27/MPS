<?php
define('BASEPATH', __DIR__ . '/system/');
define('ENVIRONMENT', 'development');
require 'application/config/database.php';
$db_cfg = $db['default'];
$mysqli = new mysqli($db_cfg['hostname'], $db_cfg['username'], $db_cfg['password'], $db_cfg['database']);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$queries = [
    "ALTER TABLE retur_jual_detail MODIFY COLUMN id_retur_jual VARCHAR(36) DEFAULT '0'",
    "ALTER TABLE retur_jual_detail MODIFY COLUMN id_barang VARCHAR(36)",
    "ALTER TABLE retur_beli_detail MODIFY COLUMN id_retur_beli VARCHAR(36) DEFAULT '0'",
    "ALTER TABLE retur_beli_detail MODIFY COLUMN id_barang VARCHAR(36)",
    "ALTER TABLE stok_detail MODIFY COLUMN id VARCHAR(36)",
    "ALTER TABLE stok_detail MODIFY COLUMN id_barang VARCHAR(36)",
    "ALTER TABLE piutang_bayar MODIFY COLUMN id_penjualan VARCHAR(36)",
    "ALTER TABLE hutang_bayar MODIFY COLUMN id_pembelian VARCHAR(36)"
];

echo "<pre>";
foreach ($queries as $q) {
    if ($mysqli->query($q)) {
        echo "Success: $q\n";
    } else {
        echo "Error: " . $mysqli->error . "\nQuery: $q\n";
    }
}
echo "\nSelesai. Silakan coba kembali fitur Anda.";
echo "</pre>";
?>
