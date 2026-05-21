<?php
define('BASEPATH', __DIR__ . '/system/');
define('ENVIRONMENT', 'development');
require 'application/config/database.php';
$db_cfg = $db['default'];
$mysqli = new mysqli($db_cfg['hostname'], $db_cfg['username'], $db_cfg['password'], $db_cfg['database']);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "<h3>All Unique Modes in Jurnal:</h3><pre>";
$res = $mysqli->query("SELECT DISTINCT mode FROM jurnal");
while($row = $res->fetch_assoc()) {
    print_r($row);
}
echo "</pre>";

echo "<h3>Last 20 Jurnal Entries (ANY mode):</h3><pre>";
$res = $mysqli->query("SELECT id, no_faktur, tgl, id_akun, debit, kredit, mode, id_cabang, is_deleted, memo, reff FROM jurnal ORDER BY created_at DESC, id DESC LIMIT 20");
if ($res) {
    while($row = $res->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo "Query error: " . $mysqli->error;
}
echo "</pre>";
?>
