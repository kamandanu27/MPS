<?php
include 'index.php'; // This might not work as intended for a CLI dump in CI, but let's try a simple PDO one.
$dsn = 'mysql:host=localhost;dbname=pos_zeahanif';
$username = 'root';
$password = '';
try {
    $db = new PDO($dsn, $username, $password);
    $stmt = $db->query("SELECT * FROM kategori_akun");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        print_r($row);
    }
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}
