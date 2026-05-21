<?php
$mysqli = new mysqli('localhost', 'root', '', 'pos_zeahanif');
if ($mysqli->connect_error) {
    die('Connect Error (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}

$result = $mysqli->query("SHOW COLUMNS FROM kasir_shift");
if ($result) {
    echo "Columns in kasir_shift:\n";
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
} else {
    echo "Table kasir_shift does not exist or error query.\n";
}
$mysqli->close();
