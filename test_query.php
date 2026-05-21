<?php
define('BASEPATH', __DIR__ . '/system/');
define('ENVIRONMENT', 'development');
require 'application/config/database.php';
$db_cfg = $db['default'];
$mysqli = new mysqli($db_cfg['hostname'], $db_cfg['username'], $db_cfg['password'], $db_cfg['database']);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// 1. Insert Dummy Pengeluaran
$id_j1 = uniqid();
$id_j2 = uniqid();
$no_faktur = 'PN.26.05.9999';
$id_cabang = 1;
$tgl = '2026-05-19';
$id_akun_kas = '12c85431-c5b8-48d3-a572-6df6d856badb'; // Use a real ID from db if possible, or dummy
$id_akun_beban = 'dbd06071-1f71-4b7b-bfd3-4b0c53a8f68f'; // Use dummy

// Debit (Beban)
$mysqli->query("INSERT INTO jurnal (id, no_faktur, tgl, debit, kredit, id_akun, metode, mode, id_cabang, is_deleted) 
    VALUES ('$id_j1', '$no_faktur', '$tgl', 5000, 0, '$id_akun_beban', 'Tunai', '', $id_cabang, 0)");

// Kredit (Kas)
$mysqli->query("INSERT INTO jurnal (id, no_faktur, tgl, debit, kredit, id_akun, metode, mode, id_cabang, is_deleted) 
    VALUES ('$id_j2', '$no_faktur', '$tgl', 0, 5000, '$id_akun_kas', 'Tunai', 'Pengeluaran', $id_cabang, 0)");

$output = "Dummy inserted.\n\n";

// 2. Run the ajax_list query
$mode = 'Pengeluaran';
$sql = "
    SELECT
        j1.id, j1.no_faktur, j1.tgl, j1.memo, j1.debit, j1.kredit,
        da_utama.nama_akun AS nama_akun_utama,
        MAX(da_lawan.nama_akun) AS nama_akun_lawan
    FROM jurnal j1
    JOIN daftar_akun da_utama ON j1.id_akun = da_utama.id
    LEFT JOIN jurnal j2 ON j2.no_faktur = j1.no_faktur 
        AND j2.id != j1.id 
        AND (j2.mode = '' OR j2.mode IS NULL)
    LEFT JOIN daftar_akun da_lawan ON j2.id_akun = da_lawan.id
    WHERE j1.mode = '$mode'
    AND (j1.is_deleted = 0 OR j1.is_deleted IS NULL)
    AND (j1.id_cabang = '$id_cabang' OR j1.id_cabang IS NULL OR j1.id_cabang = '')
    GROUP BY j1.id, j1.no_faktur, j1.tgl, j1.memo, j1.debit, j1.kredit, da_utama.nama_akun
    ORDER BY j1.id DESC
";

$output .= "Executing Query:\n$sql\n\n";

$res = $mysqli->query($sql);
if ($res) {
    $count = 0;
    while($row = $res->fetch_assoc()) {
        $output .= print_r($row, true) . "\n";
        $count++;
    }
    $output .= "Total rows returned: $count\n";
} else {
    $output .= "Query error: " . $mysqli->error . "\n";
}

file_put_contents('scratch/jurnal_test.txt', $output);
echo "Test complete.";
?>
