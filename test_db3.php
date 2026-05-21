<?php
header('Content-Type: text/plain');
$conn = new mysqli('localhost', 'root', '', 'mpos_rayhan');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "=== JURNAL ROWS STARTING WITH PN, PM, TF ===\n";
$res = $conn->query("SELECT id, id_cabang, no_faktur, tgl, id_akun, debit, kredit, mode, is_deleted, created_at FROM jurnal WHERE no_faktur LIKE 'PN%' OR no_faktur LIKE 'PM%' OR no_faktur LIKE 'TF%' ORDER BY created_at DESC LIMIT 10");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo "Error: " . $conn->error . "\n";
}

$conn->close();
?>
