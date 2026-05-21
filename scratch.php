<?php
$mysqli = new mysqli("localhost", "root", "", "pos_ansafa");
echo "PELANGGAN\n";
$r = $mysqli->query("SHOW COLUMNS FROM pelanggan");
while($row = $r->fetch_assoc()) echo $row['Field'] . "\n";
echo "JENIS PELANGGAN\n";
$r2 = $mysqli->query("SHOW COLUMNS FROM jenis_pelanggan");
while($row = $r2->fetch_assoc()) echo $row['Field'] . "\n";
