<?php
header('Content-Type: text/plain');
$conn = new mysqli('localhost', 'root', '', 'mpos_rayhan');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "=== COUNT OF ALL ROWS IN JURNAL ===\n";
$res = $conn->query("SELECT COUNT(*) as cnt FROM jurnal");
$row = $res->fetch_assoc();
echo "Total rows: " . $row['cnt'] . "\n\n";

echo "=== COUNT BY MODE ===\n";
$res = $conn->query("SELECT mode, COUNT(*) as cnt FROM jurnal GROUP BY mode");
while ($row = $res->fetch_assoc()) {
    echo "Mode: '" . $row['mode'] . "' - Count: " . $row['cnt'] . "\n";
}
echo "\n";

echo "=== SEARCH FOR ANY ROW CONTAINING 'Pengeluaran' OR 'Transfer' OR 'Mutasi' OR 'PM' OR 'PN' OR 'TF' IN no_faktur OR memo OR reff ===\n";
$res = $conn->query("SELECT id, id_cabang, no_faktur, tgl, id_akun, debit, kredit, mode, memo, reff FROM jurnal WHERE no_faktur LIKE '%PN%' OR no_faktur LIKE '%PM%' OR no_faktur LIKE '%TF%' OR memo LIKE '%Pengeluaran%' OR memo LIKE '%Transfer%' OR reff LIKE '%Pengeluaran%' OR reff LIKE '%Mutasi%' ORDER BY created_at DESC LIMIT 10");
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo "No matching cash transactions found in jurnal.\n";
}

$conn->close();
?>
