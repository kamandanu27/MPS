<?php
define('BASEPATH', __DIR__ . '/system/');
define('ENVIRONMENT', 'development');
require 'application/config/database.php';
$db_cfg = $db['default'];
$mysqli = new mysqli($db_cfg['hostname'], $db_cfg['username'], $db_cfg['password'], $db_cfg['database']);

$res = $mysqli->query("SHOW COLUMNS FROM stok_opname");
echo "<pre>";
while($row = $res->fetch_assoc()) {
    print_r($row);
}
echo "</pre>";
?>
