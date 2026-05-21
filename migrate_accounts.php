<?php
require 'application/config/database.php';
$db_cfg = $db['default'];
$mysqli = new mysqli($db_cfg['hostname'], $db_cfg['username'], $db_cfg['password'], $db_cfg['database']);

function generate_uuid() {
    return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff), mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
    );
}

$branches = [2, 3];

foreach ($branches as $target_branch) {
    echo "Migrating to Branch $target_branch...\n";
    
    // 1. Map and Copy kategori_akun
    $kat_mapping = [];
    $res = $mysqli->query("SELECT * FROM kategori_akun WHERE id_cabang = 1");
    while ($row = $res->fetch_assoc()) {
        $old_id = $row['id'];
        $new_id = generate_uuid();
        $kat_mapping[$old_id] = $new_id;
        
        $stmt = $mysqli->prepare("INSERT INTO kategori_akun (id, id_cabang, kategori_akun, uuid, sync_status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->bind_param("siss", $new_id, $target_branch, $row['kategori_akun'], $new_id);
        $stmt->execute();
    }
    echo "Copied " . count($kat_mapping) . " categories.\n";
    
    // 2. Copy daftar_akun
    $acc_count = 0;
    $res = $mysqli->query("SELECT * FROM daftar_akun WHERE id_cabang = 1");
    while ($row = $res->fetch_assoc()) {
        $new_id = generate_uuid();
        $new_kat_id = $kat_mapping[$row['id_kategori_akun']] ?? null;
        
        $stmt = $mysqli->prepare("INSERT INTO daftar_akun (id, id_cabang, nomor_akun, nama_akun, kelompok, posisi, saldo_awal, id_kategori_akun, uuid, sync_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("sissssiss", $new_id, $target_branch, $row['nomor_akun'], $row['nama_akun'], $row['kelompok'], $row['posisi'], $row['saldo_awal'], $new_kat_id, $new_id);
        $stmt->execute();
        $acc_count++;
    }
    echo "Copied $acc_count accounts.\n";
}

echo "Migration complete!";
?>
