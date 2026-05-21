<?php
$conn = new mysqli("localhost", "root", "", "pos_zeahanif");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
$conn->query("ALTER TABLE jurnal ADD COLUMN IF NOT EXISTS created_at DATETIME DEFAULT CURRENT_TIMESTAMP");
$conn->query("ALTER TABLE jurnal ADD COLUMN IF NOT EXISTS id_user INT(11) DEFAULT NULL");
echo "Done";
$conn->close();
