<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'pos_zeahanif';

$db = new mysqli($host, $user, $pass, $dbname);
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

echo "Starting migration...\n";

// Disable foreign key checks
$db->query("SET FOREIGN_KEY_CHECKS = 0");

$tables = [];
$res = $db->query("SHOW TABLES");
while ($row = $res->fetch_row()) {
    $tables[] = $row[0];
}

// 1. Drop all foreign keys
echo "Dropping foreign keys...\n";
foreach ($tables as $table) {
    $fks = $db->query("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = '$dbname' AND TABLE_NAME = '$table' AND REFERENCED_TABLE_NAME IS NOT NULL");
    while ($fk = $fks->fetch_assoc()) {
        $cname = $fk['CONSTRAINT_NAME'];
        $db->query("ALTER TABLE `$table` DROP FOREIGN KEY `$cname`");
        echo "Dropped FK $cname from $table\n";
    }
}

// 2. Truncate tables and Alter `id` columns to CHAR(36)
echo "Truncating tables and altering columns to UUID...\n";
foreach ($tables as $table) {
    if ($table == 'cabang' || $table == 'sync_queue') continue; // Skip if exist
    
    $db->query("TRUNCATE TABLE `$table`");
    
    $cols = $db->query("SHOW COLUMNS FROM `$table`");
    $alters = [];
    $isIdAutoInc = false;
    
    while ($col = $cols->fetch_assoc()) {
        $colname = $col['Field'];
        $type = $col['Type'];
        $extra = $col['Extra'];
        
        // We only target INT columns that are IDs
        if (strpos($type, 'int') !== false) {
            if ($colname == 'id' || strpos($colname, 'id_') === 0 || substr($colname, -3) == '_id') {
                if ($colname != 'id_cabang') {
                    if ($colname == 'id') {
                        // For id, we must remove auto_increment first if it exists
                        // The easiest way is to modify to CHAR(36) NOT NULL
                        $alters[] = "MODIFY COLUMN `id` CHAR(36) NOT NULL";
                    } else {
                        $alters[] = "MODIFY COLUMN `$colname` CHAR(36) NULL";
                    }
                }
            }
        }
    }
    
    if (!empty($alters)) {
        $sql = "ALTER TABLE `$table` " . implode(", ", $alters);
        if (!$db->query($sql)) {
            echo "Error altering $table: " . $db->error . "\n";
            echo "SQL: $sql\n";
        } else {
            echo "Altered $table successfully.\n";
        }
    }
    
    // Add id_cabang if not exists
    $hasCabang = $db->query("SHOW COLUMNS FROM `$table` LIKE 'id_cabang'")->num_rows > 0;
    if (!$hasCabang) {
        $db->query("ALTER TABLE `$table` ADD COLUMN `id_cabang` INT NULL AFTER `id`");
    }
}

// 3. Create sync_queue table
echo "Creating sync_queue table...\n";
$db->query("DROP TABLE IF EXISTS `sync_queue`");
$db->query("CREATE TABLE `sync_queue` (
  `id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  `table_name` VARCHAR(100) NOT NULL,
  `record_id` CHAR(36) NOT NULL,
  `action` ENUM('insert', 'update', 'delete') NOT NULL,
  `payload` JSON DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('pending', 'synced', 'failed') DEFAULT 'pending',
  `retry_count` INT DEFAULT 0,
  `last_error` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// 4. Create cabang table
echo "Creating cabang table...\n";
$db->query("DROP TABLE IF EXISTS `cabang`");
$db->query("CREATE TABLE `cabang` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_cabang` VARCHAR(20),
  `nama_cabang` VARCHAR(100),
  `alamat` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// 5. Seed default data for admin so we can login
$admin_id = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
      mt_rand(0, 0xffff), mt_rand(0, 0xffff),
      mt_rand(0, 0xffff),
      mt_rand(0, 0x0fff) | 0x4000,
      mt_rand(0, 0x3fff) | 0x8000,
      mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
    );

$pass = password_hash('admin', PASSWORD_DEFAULT);
$db->query("INSERT INTO `users` (`id`, `nama`, `username`, `password`, `role`, `status`) VALUES ('$admin_id', 'Administrator', 'admin', '$pass', 'admin', 1)");

// Default pengaturan
$pengaturan_id = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));
$db->query("INSERT INTO `pengaturan` (`id`, `nama_toko`, `alamat`, `telp`, `sync_mode`) VALUES ('$pengaturan_id', 'Toko Pusat', 'Alamat', '08123456789', 'offline')");

// Default cabang
$db->query("INSERT INTO `cabang` (`id`, `kode_cabang`, `nama_cabang`) VALUES (1, 'CBG-01', 'Cabang Pusat')");

$db->query("SET FOREIGN_KEY_CHECKS = 1");
echo "Migration finished.\n";
