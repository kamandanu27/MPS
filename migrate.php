<?php
$mysqli = new mysqli("localhost", "root", "", "pos_ansafa");
if ($mysqli->connect_errno) {
    die("Connect Error: " . $mysqli->connect_error);
}

// Add last_reminder column
$mysqli->query("ALTER TABLE jurnal ADD COLUMN last_reminder DATETIME NULL DEFAULT NULL");

// Create audit_logs table
$sql = "CREATE TABLE IF NOT EXISTS audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    user_id INT,
    username VARCHAR(50),
    action VARCHAR(255),
    table_name VARCHAR(100),
    record_id VARCHAR(100),
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT
)";
$mysqli->query($sql);

echo "SUCCESS";
$mysqli->close();
?>
