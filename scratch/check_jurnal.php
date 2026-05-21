<?php
define('BASEPATH', '1');
require_once 'application/config/database.php';
$db_config = $db['default'];
$mysqli = new mysqli($db_config['hostname'], $db_config['username'], $db_config['password'], $db_config['database']);

echo "Table Structure for 'jurnal':\n";
$res = $mysqli->query("DESCRIBE jurnal");
while($row = $res->fetch_assoc()) {
    print_r($row);
}

echo "\nSample Data (last 5 rows):\n";
$res = $mysqli->query("SELECT id, no_faktur, tgl, id_akun, debit, kredit, mode FROM jurnal ORDER BY id DESC LIMIT 5");
while($row = $res->fetch_assoc()) {
    print_r($row);
}
