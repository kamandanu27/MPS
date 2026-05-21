<?php
header('Content-Type: text/plain');
$conn = new mysqli('localhost', 'root', '', 'mpos_rayhan');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "=== JURNAL ROWS WITH MODES ===\n";
$res = $conn->query("SELECT id, id_cabang, no_faktur, tgl, id_akun, debit, kredit, mode, is_deleted FROM jurnal WHERE mode IN ('Pengeluaran', 'Pemasukan', 'Transfer', '') OR mode IS NULL ORDER BY created_at DESC LIMIT 20");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo "Error: " . $conn->error . "\n";
}

echo "\n=== ALL DISTINCT MODES IN JURNAL ===\n";
$res = $conn->query("SELECT DISTINCT mode FROM jurnal");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        echo "'" . $row['mode'] . "'\n";
    }
} else {
    echo "Error: " . $conn->error . "\n";
}

$conn->close();
?>
