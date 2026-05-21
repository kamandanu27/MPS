<?php
define('BASEPATH', __DIR__ . '/system/');
define('ENVIRONMENT', 'development');
require 'application/config/database.php';
$db_cfg = $db['default'];
$mysqli = new mysqli($db_cfg['hostname'], $db_cfg['username'], $db_cfg['password'], $db_cfg['database']);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$output = "================ KAS-RELATED JURNAL ENTRIES (PN, TF, PM) ================\n";
$res = $mysqli->query("SELECT id, no_faktur, tgl, id_akun, debit, kredit, mode, id_cabang, is_deleted, memo, reff FROM jurnal WHERE no_faktur LIKE 'PN%' OR no_faktur LIKE 'TF%' OR no_faktur LIKE 'PM%' ORDER BY created_at DESC, id DESC");
if ($res) {
    $count = 0;
    while($row = $res->fetch_assoc()) {
        $output .= print_r($row, true) . "\n";
        $count++;
    }
    $output .= "Total found: $count rows\n";
} else {
    $output .= "Query error: " . $mysqli->error . "\n";
}

file_put_contents('scratch/jurnal_dump.txt', $output);
echo "Dump complete.";
?>
