<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reset extends CI_Controller {
    public function index() {
        // Coba tambahkan role 'programmer' ke ENUM jika kolomnya bertipe ENUM
        try {
            $this->db->query("ALTER TABLE users MODIFY COLUMN role ENUM('admin','kasir','manager','owner','programmer') NOT NULL");
            echo "Kolom role berhasil dimodifikasi untuk mendukung 'programmer'.<br>";
        } catch (Exception $e) {
            // Abaikan jika gagal (mungkin bukan ENUM atau hak akses kurang)
        }

        $username = 'dev';
        $password = hash('sha256', 'dev123');
        
        $cek = $this->db->get_where('users', ['username' => $username])->row();
        if ($cek) {
            $this->db->where('username', $username)->update('users', [
                'password' => $password,
                'role' => 'programmer'
            ]);
            echo "User dev ditemukan, password dan role diupdate ke programmer.<br>";
        } else {
            $this->db->insert('users', [
                'id' => '00000000-0000-0000-0000-000000000000', // Example UUID or auto increment
                'nama' => 'Programmer Dev',
                'username' => $username,
                'password' => $password,
                'role' => 'programmer',
                'id_cabang' => 1
            ]);
            echo "User dev tidak ditemukan, user baru dibuat dengan password dev123.<br>";
        }
        echo "Silakan coba login kembali.";
    }
}
