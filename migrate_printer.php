<?php
define('BASEPATH', dirname(__FILE__) . '/system/');
define('ENVIRONMENT', 'development');
require_once dirname(__FILE__) . '/application/config/database.php';

$db_host = $db['default']['hostname'];
$db_user = $db['default']['username'];
$db_pass = $db['default']['password'];
$db_name = $db['default']['database'];

$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($mysqli->connect_errno) {
    die("Connect Error: " . $mysqli->connect_error);
}

$alterQuery = "ALTER TABLE `pengaturan`
    ADD COLUMN IF NOT EXISTS `ukuran_printer` ENUM('58', '80') DEFAULT '58',
    ADD COLUMN IF NOT EXISTS `nama_printer` VARCHAR(255) DEFAULT 'POS-58';";

if($mysqli->query($alterQuery)) {
    echo "Columns added to pengaturan successfully.\n";
} else {
    echo "Error adding columns: " . $mysqli->error . "\n";
}
$mysqli->close();
?>
