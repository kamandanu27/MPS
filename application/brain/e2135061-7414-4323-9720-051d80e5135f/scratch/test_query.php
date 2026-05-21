<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'zeahanif';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id_cabang = '1'; // Adjust if needed
$stok_query = "(
    SELECT IFNULL(SUM(masuk) - SUM(keluar), 0)
    FROM (
        SELECT COALESCE(pd.qty * pd.konversi, pd.qty) as masuk, 0 as keluar, pd.id_barang, j.id_cabang FROM pembelian_detail pd JOIN jurnal j ON pd.id_pembelian = j.id
        UNION ALL
        SELECT rd.qty as masuk, 0 as keluar, rd.id_barang, j.id_cabang FROM retur_jual_detail rd JOIN jurnal j ON rd.id_retur_jual = j.id
        UNION ALL
        SELECT (CASE WHEN sd.selisih > 0 THEN sd.selisih ELSE 0 END) as masuk, (CASE WHEN sd.selisih < 0 THEN ABS(sd.selisih) ELSE 0 END) as keluar, sd.id_barang, so.id_cabang FROM stok_opname_detail sd JOIN stok_opname so ON sd.id_opname = so.id
        UNION ALL
        SELECT 0 as masuk, COALESCE(pd.qty * pd.konversi, pd.qty) as keluar, pd.id_barang, j.id_cabang FROM penjualan_detail pd JOIN jurnal j ON pd.id_penjualan = j.id
        UNION ALL
        SELECT 0 as masuk, rd.qty as keluar, rd.id_barang, j.id_cabang FROM retur_beli_detail rd JOIN jurnal j ON rd.id_retur_beli = j.id
    ) as t_stok
    WHERE t_stok.id_barang = barang.id AND t_stok.id_cabang = '$id_cabang'
)";

$sql = "SELECT barang.id, $stok_query as stok_real FROM barang LIMIT 1";
$result = $conn->query($sql);

if (!$result) {
    echo "Error: " . $conn->error;
} else {
    echo "Success: " . print_r($result->fetch_assoc(), true);
}

$conn->close();
?>
