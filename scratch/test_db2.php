<?php
$mysqli = new mysqli("localhost", "root", "", "pos_zeahanif");
$result = $mysqli->query("SELECT mode, COUNT(*) as c FROM jurnal GROUP BY mode");
while($row = $result->fetch_assoc()) {
    print_r($row);
}
?>
