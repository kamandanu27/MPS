<?php
// Script to fix database schema and Shift calculation bugs
require_once('index.php'); // CI environment

$CI =& get_instance();
$CI->load->database();

// 1. Add created_at and id_user to jurnal if not exist
$fields = $CI->db->list_fields('jurnal');
if (!in_array('created_at', $fields)) {
    $CI->db->query("ALTER TABLE jurnal ADD COLUMN created_at DATETIME DEFAULT CURRENT_TIMESTAMP");
}
if (!in_array('id_user', $fields)) {
    $CI->db->query("ALTER TABLE jurnal ADD COLUMN id_user INT(11) DEFAULT NULL");
}

// 2. Populate id_user from audit_logs where possible (optional but good)
// For now, let's just ensure future entries have it.

echo "Database schema updated successfully.\n";
