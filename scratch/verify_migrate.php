<?php
$mysqli = new mysqli("localhost", "root", "", "pos_zeahanif");
$tables = ['kasir_shift', 'harga_tier', 'poin_history'];
foreach ($tables as $t) {
    $res = $mysqli->query("SHOW TABLES LIKE '$t'");
    echo $t . ': ' . ($res->num_rows ? 'OK ✓' : 'TIDAK ADA ✗') . "\n";
}
// Cek kolom baru di barang dan pelanggan
$r = $mysqli->query("SHOW COLUMNS FROM barang LIKE 'is_weighted'");
echo "barang.is_weighted: " . ($r->num_rows ? 'OK ✓' : 'TIDAK ADA ✗') . "\n";
$r = $mysqli->query("SHOW COLUMNS FROM pelanggan LIKE 'poin'");
echo "pelanggan.poin: " . ($r->num_rows ? 'OK ✓' : 'TIDAK ADA ✗') . "\n";
?>
