<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'pos_zeahanif';

$db = new mysqli($host, $user, $pass, $dbname);
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

echo "Generating Sync Triggers...\n";

$tables = [];
$res = $db->query("SHOW TABLES");
while ($row = $res->fetch_row()) {
    $tables[] = $row[0];
}

$exclude_sync = ['sync_queue', 'audit_logs'];

foreach ($tables as $table) {
    if (in_array($table, $exclude_sync)) continue;
    
    // Drop existing triggers
    $db->query("DROP TRIGGER IF EXISTS `sync_{$table}_insert`");
    $db->query("DROP TRIGGER IF EXISTS `sync_{$table}_update`");
    $db->query("DROP TRIGGER IF EXISTS `sync_{$table}_delete`");
    
    // Check if table has 'id' column
    $has_id = $db->query("SHOW COLUMNS FROM `$table` LIKE 'id'")->num_rows > 0;
    if (!$has_id) continue;
    
    // CREATE INSERT TRIGGER
    $sql_insert = "CREATE TRIGGER `sync_{$table}_insert` AFTER INSERT ON `$table`
    FOR EACH ROW
    BEGIN
        INSERT INTO sync_queue (table_name, record_id, action, status) VALUES ('$table', NEW.id, 'insert', 'pending');
    END;";
    if (!$db->query($sql_insert)) echo "Error Trigger Insert $table: " . $db->error . "\n";
    
    // CREATE UPDATE TRIGGER
    $sql_update = "CREATE TRIGGER `sync_{$table}_update` AFTER UPDATE ON `$table`
    FOR EACH ROW
    BEGIN
        INSERT INTO sync_queue (table_name, record_id, action, status) VALUES ('$table', NEW.id, 'update', 'pending');
    END;";
    if (!$db->query($sql_update)) echo "Error Trigger Update $table: " . $db->error . "\n";
    
    // CREATE DELETE TRIGGER
    $sql_delete = "CREATE TRIGGER `sync_{$table}_delete` AFTER DELETE ON `$table`
    FOR EACH ROW
    BEGIN
        INSERT INTO sync_queue (table_name, record_id, action, status) VALUES ('$table', OLD.id, 'delete', 'pending');
    END;";
    if (!$db->query($sql_delete)) echo "Error Trigger Delete $table: " . $db->error . "\n";
    
    echo "Created triggers for $table\n";
}

echo "Triggers generated.\n";
