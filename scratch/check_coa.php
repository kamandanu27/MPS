<?php
define('BASEPATH', 'fixed');
require_once 'application/config/database.php';
$db_cfg = $db['default'];
$mysqli = new mysqli($db_cfg['hostname'], $db_cfg['username'], $db_cfg['password'], $db_cfg['database']);

echo "CATEGORIES:\n";
$res = $mysqli->query("SELECT * FROM kategori_akun");
while ($row = $res->fetch_assoc()) {
    echo "ID: {$row['id']} | Name: {$row['kategori_akun']}\n";
}

echo "\nCOLUMNS daftar_akun:\n";
$res = $mysqli->query("SHOW COLUMNS FROM daftar_akun");
while ($row = $res->fetch_assoc()) {
    echo "Field: {$row['Field']} | Type: {$row['Type']}\n";
}
