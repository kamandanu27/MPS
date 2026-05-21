<?php
class Pengaturan_model extends CI_Model {

  public function get_data()
  {
    $id_cabang = $this->session->userdata('id_cabang');

    // Always get branch identity (nama, alamat, telp, logo) from cabang table
    $cabang = $this->db->get_where('cabang', ['id' => $id_cabang])->row();

    // Get system settings from pengaturan (try branch-specific first, then global fallback)
    $pengaturan = $this->db->get_where('pengaturan', ['id_cabang' => $id_cabang])->row();
    if (!$pengaturan) {
        $this->db->limit(1);
        $pengaturan = $this->db->get('pengaturan')->row();
    }

    // Merge: override identity fields with correct branch info
    if ($pengaturan && $cabang) {
        $pengaturan->nama_toko    = $cabang->nama_cabang;
        $pengaturan->nama_cabang  = $cabang->nama_cabang;
        $pengaturan->alamat       = property_exists($cabang, 'alamat') ? $cabang->alamat : ($pengaturan->alamat ?? '');
        $pengaturan->telp         = property_exists($cabang, 'telp')   ? $cabang->telp   : ($pengaturan->telp ?? '');
        $pengaturan->logo         = property_exists($cabang, 'logo')   ? $cabang->logo   : ($pengaturan->logo ?? '');
        return $pengaturan;
    }

    // If only cabang exists (no pengaturan at all), return cabang as stdClass
    if ($cabang) {
      $cabang->nama_toko = $cabang->nama_cabang;
      return $cabang;
    }

    // Ultimate fallback if database is empty or user not logged in and no global pengaturan
    if (!$pengaturan) {
      $pengaturan = new stdClass();
      $pengaturan->nama_toko = 'Zea Hanif POS';
      $pengaturan->logo = '';
      $pengaturan->alamat = '';
      $pengaturan->telp = '';
    }

    return $pengaturan;
  }

  public function update($data, $logo = null)
  {
    // 1. Ambil ID Cabang yang sedang aktif di pengaturan
    $pengaturan = $this->db->get('pengaturan')->row();
    $id_cabang = $pengaturan->id_cabang;

    // 2. Update identitas ke tabel Cabang
    $update_cabang = [
        'nama_cabang' => $data['nama_toko'], // kita tetap pakai key nama_toko dari form agar tidak merusak controller
        'alamat'      => $data['alamat'],
        'telp'        => $data['telp'],
    ];
    if ($logo) {
        $update_cabang['logo'] = $logo;
    }
    $this->db->where('id', $id_cabang)->update('cabang', $update_cabang);

    // 3. Update konfigurasi teknis ke tabel Pengaturan
    $update_config = [
      'jatuh_tempo'          => isset($data['jatuh_tempo']) ? (int)$data['jatuh_tempo'] : 30,
      'maksimal_jatuh_tempo' => isset($data['maksimal_jatuh_tempo']) ? (int)$data['maksimal_jatuh_tempo'] : 60,
      'tampil_produk_pos'    => isset($data['tampil_produk_pos']) ? (int)$data['tampil_produk_pos'] : 1,
      'sync_mode'            => isset($data['sync_mode']) ? $data['sync_mode'] : 'standalone',
      'sync_url'             => isset($data['sync_url']) ? $data['sync_url'] : null,
      'sync_key'             => isset($data['sync_key']) ? $data['sync_key'] : null,
      'ukuran_printer'       => isset($data['ukuran_printer']) ? $data['ukuran_printer'] : '58',
      'nama_printer'         => isset($data['nama_printer']) ? $data['nama_printer'] : 'POS-58',
      'updated_at'           => date('Y-m-d H:i:s')
    ];

    $this->db->update('pengaturan', $update_config);
  }
}
