<?php
/**
 * Dummy Data Seeder for POS Zeahanif
 * Generates 50 minimarket items with multi-unit support.
 */

$host = "localhost";
$user = "root";
$pass = "";
$db   = "pos_zeahanif";

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// 1. Categories
$categories = ['Makanan', 'Minuman', 'Kebutuhan Dapur', 'Peralatan Mandi', 'Rumah Tangga', 'Rokok & Korek', 'Obat-obatan'];
$cat_ids = [];
foreach ($categories as $cat) {
    $mysqli->query("INSERT IGNORE INTO kategori (nama_kategori) VALUES ('$cat')");
    $res = $mysqli->query("SELECT id FROM kategori WHERE nama_kategori = '$cat'");
    $cat_ids[$cat] = $res->fetch_assoc()['id'];
}

// 2. Base Units
$units = ['Pcs', 'Btl', 'Sachet', 'Pack', 'Box', 'Dus', 'Lusin', 'Renteng'];
$unit_ids = [];
foreach ($units as $u) {
    $mysqli->query("INSERT IGNORE INTO satuan (nama_satuan) VALUES ('$u')");
    $res = $mysqli->query("SELECT id FROM satuan WHERE nama_satuan = '$u'");
    $unit_ids[$u] = $res->fetch_assoc()['id'];
}

// 3. Products Data Template
$items_template = [
    ['cat' => 'Makanan', 'name' => 'Indomie Goreng Spesial', 'price' => 2800, 'sell' => 3100, 'base_unit' => 'Pcs', 'multi' => ['Dus' => [40, 115000]]],
    ['cat' => 'Makanan', 'name' => 'Indomie Ayam Bawang', 'price' => 2700, 'sell' => 3000, 'base_unit' => 'Pcs', 'multi' => ['Dus' => [40, 112000]]],
    ['cat' => 'Makanan', 'name' => 'Chitato Sapi Panggang 68g', 'price' => 9500, 'sell' => 11500, 'base_unit' => 'Pcs', 'multi' => ['Box' => [10, 108000]]],
    ['cat' => 'Makanan', 'name' => 'Silverqueen Milk Chocolate 62g', 'price' => 12500, 'sell' => 15500, 'base_unit' => 'Pcs', 'multi' => []],
    ['cat' => 'Makanan', 'name' => 'Oreo Vanilla 133g', 'price' => 7800, 'sell' => 9500, 'base_unit' => 'Pcs', 'multi' => ['Box' => [12, 105000]]],
    ['cat' => 'Minuman', 'name' => 'Aqua 600ml', 'price' => 3000, 'sell' => 4500, 'base_unit' => 'Btl', 'multi' => ['Dus' => [24, 85000]]],
    ['cat' => 'Minuman', 'name' => 'Teh Botol Sosro 450ml', 'price' => 5000, 'sell' => 7000, 'base_unit' => 'Btl', 'multi' => ['Dus' => [12, 75000]]],
    ['cat' => 'Minuman', 'name' => 'Pocari Sweat 500ml', 'price' => 6200, 'sell' => 8500, 'base_unit' => 'Btl', 'multi' => ['Dus' => [24, 185000]]],
    ['cat' => 'Minuman', 'name' => 'Coca Cola 390ml', 'price' => 4800, 'sell' => 6000, 'base_unit' => 'Btl', 'multi' => ['Dus' => [12, 65000]]],
    ['cat' => 'Minuman', 'name' => 'Bear Brand 189ml', 'price' => 8500, 'sell' => 10500, 'base_unit' => 'Pcs', 'multi' => ['Dus' => [30, 295000]]],
    ['cat' => 'Peralatan Mandi', 'name' => 'Pepsodent White 190g', 'price' => 12000, 'sell' => 15000, 'base_unit' => 'Pcs', 'multi' => ['Lusin' => [12, 165000]]],
    ['cat' => 'Peralatan Mandi', 'name' => 'Lifebuoy Red 75g', 'price' => 3500, 'sell' => 4500, 'base_unit' => 'Pcs', 'multi' => ['Box' => [12, 50000]]],
    ['cat' => 'Peralatan Mandi', 'name' => 'Sunsilk Soft & Smooth 160ml', 'price' => 18000, 'sell' => 22500, 'base_unit' => 'Btl', 'multi' => []],
    ['cat' => 'Peralatan Mandi', 'name' => 'Garnier Men Face Wash', 'price' => 25000, 'sell' => 32000, 'base_unit' => 'Pcs', 'multi' => []],
    ['cat' => 'Kebutuhan Dapur', 'name' => 'Bimoli Minyak Goreng 2L', 'price' => 32000, 'sell' => 38000, 'base_unit' => 'Pcs', 'multi' => ['Dus' => [6, 215000]]],
    ['cat' => 'Kebutuhan Dapur', 'name' => 'Gulaku Gula Pasir 1kg', 'price' => 14500, 'sell' => 17000, 'base_unit' => 'Pcs', 'multi' => ['Dus' => [24, 395000]]],
    ['cat' => 'Kebutuhan Dapur', 'name' => 'Sasa Santan 65ml', 'price' => 2500, 'sell' => 3500, 'base_unit' => 'Sachet', 'multi' => ['Box' => [24, 75000], 'Renteng' => [10, 32000]]],
    ['cat' => 'Rumah Tangga', 'name' => 'Rinso Molto 770g', 'price' => 24000, 'sell' => 29000, 'base_unit' => 'Pcs', 'multi' => ['Dus' => [12, 330000]]],
    ['cat' => 'Rumah Tangga', 'name' => 'Sunlight Limau 755ml', 'price' => 13500, 'sell' => 16500, 'base_unit' => 'Pcs', 'multi' => ['Dus' => [12, 185000]]],
    ['cat' => 'Rokok & Korek', 'name' => 'Sampoerna Mild 16', 'price' => 30000, 'sell' => 33500, 'base_unit' => 'Pack', 'multi' => ['Slop' => [10, 325000]]],
];

// Generate more to reach 50
for ($i = 21; $i <= 50; $i++) {
    $rand_cat = $categories[array_rand($categories)];
    $items_template[] = [
        'cat' => $rand_cat,
        'name' => "Item Dummy Mini $i " . $rand_cat,
        'price' => rand(1000, 50000),
        'sell' => rand(60000, 100000), // simple random pricing
        'base_unit' => 'Pcs',
        'multi' => ['Box' => [rand(6, 40), rand(100000, 1000000)]]
    ];
}

echo "Generating 50 Items...\n";

foreach ($items_template as $idx => $item) {
    $barcode = '899' . str_pad($idx + 1, 10, '0', STR_PAD_LEFT);
    $kode    = 'BRG' . str_pad($idx + 1, 4, '0', STR_PAD_LEFT);
    $name    = $mysqli->real_escape_string($item['name']);
    $cid     = $cat_ids[$item['cat']];
    $uid     = $unit_ids[$item['base_unit']];
    $buy     = $item['price'];
    $sell    = $item['sell'];
    
    // Insert Barang
    $q = "INSERT INTO barang (barcode, kode_barang, nama_barang, id_kategori, id_satuan, harga_beli, hpp, harga_jual, terjual, stok_limit) 
          VALUES ('$barcode', '$kode', '$name', $cid, $uid, $buy, $buy, $sell, 0, 10)";
    
    if ($mysqli->query($q)) {
        $pid = $mysqli->insert_id;
        
        // Multi Unit (produk_satuan)
        if (!empty($item['multi'])) {
            foreach ($item['multi'] as $m_unit => $m_data) {
                $m_name = $mysqli->real_escape_string($m_unit);
                $m_conv = $m_data[0];
                $m_sell = $m_data[1];
                $mysqli->query("INSERT INTO produk_satuan (id_produk, nama_satuan, konversi, harga_jual) 
                               VALUES ($pid, '$m_name', $m_conv, $m_sell)");
            }
        }
        
        // Initial Stock (stok_detail)
        $qty = rand(20, 100);
        $mysqli->query("INSERT INTO stok_detail (id_barang, no_batch, expired, qty, harga_beli) 
                       VALUES ($pid, 'BATCH-001', '2026-12-31', $qty, $buy)");
        
        echo "Inserted: $name\n";
    } else {
        echo "Error: " . $mysqli->error . "\n";
    }
}

echo "Done! 50 Dummy Items Created.\n";
$mysqli->close();
?>
