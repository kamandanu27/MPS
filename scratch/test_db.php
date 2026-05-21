<?php
$mysqli = new mysqli("localhost", "root", "", "pos_zeahanif");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$result = $mysqli->query("SELECT * FROM jurnal WHERE mode='Pengeluaran'");
echo "Pengeluaran count: " . $result->num_rows . "\n";
while($row = $result->fetch_assoc()) {
    print_r($row);
}
?>
