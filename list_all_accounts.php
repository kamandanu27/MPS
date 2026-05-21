<?php
$mysqli = new mysqli("localhost", "root", "", "pos_zeahanif");
$res = $mysqli->query("SELECT * FROM daftar_akun");
echo "<pre>";
while($row = $res->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | Cabang: " . $row['id_cabang'] . " | No: " . $row['nomor_akun'] . " | Nama: " . $row['nama_akun'] . "\n";
}
echo "</pre>";
?>
