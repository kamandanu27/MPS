<?php
$mysqli = new mysqli('localhost', 'root', '', 'mpospro');
$result = $mysqli->query("DESC produk_satuan");
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
