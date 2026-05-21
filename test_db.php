<?php
header('Content-Type: text/plain');
$conn = new mysqli('localhost', 'root', '', 'mpos_rayhan');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "=== COLUMNS FOR produk_satuan ===\n";
$res = $conn->query("SHOW COLUMNS FROM produk_satuan");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
} else {
    echo "Error: " . $conn->error . "\n";
}

echo "\n=== COLUMNS FOR kas ===\n";
$res = $conn->query("SHOW COLUMNS FROM kas");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
} else {
    echo "Error: " . $conn->error . "\n";
}

echo "\n=== COLUMNS FOR jurnal ===\n";
$res = $conn->query("SHOW COLUMNS FROM jurnal");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
} else {
    echo "Error: " . $conn->error . "\n";
}

echo "\n=== KAS TRANSACTIONS COUNT ===\n";
$res = $conn->query("SELECT COUNT(*) as cnt FROM kas");
$row = $res->fetch_assoc();
echo "Total in kas table: " . $row['cnt'] . "\n";

echo "\n=== JURNAL TRANSACTIONS COUNT FOR KAS ===\n";
$res = $conn->query("SELECT COUNT(*) as cnt FROM jurnal WHERE mode = 'Kas'");
$row = $res->fetch_assoc();
echo "Total in jurnal with mode='Kas': " . $row['cnt'] . "\n";

$conn->close();
?>
