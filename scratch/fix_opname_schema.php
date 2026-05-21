<?php
$conn = new mysqli("localhost", "root", "", "pos_zeahanif");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
$conn->query("ALTER TABLE stok_opname ADD COLUMN IF NOT EXISTS id_user INT(11) DEFAULT NULL");
echo "Done";
$conn->close();
