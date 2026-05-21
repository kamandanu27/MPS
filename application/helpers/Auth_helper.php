<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function cek_login() {
    $ci = &get_instance();
    if (!$ci->session->userdata('user_id')) {
        redirect('auth');
    }

    // Pastikan id_cabang ada di session (untuk handle user yang sudah login sebelum migrasi)
    if (!$ci->session->userdata('id_cabang')) {
        $user = $ci->db->get_where('users', ['id' => $ci->session->userdata('user_id')])->row();
        if ($user) {
            $ci->session->set_userdata('id_cabang', $user->id_cabang);
        }
    }

    // Owner Read-Only Restriction on Server Mode
    $role = $ci->session->userdata('role');
    
    // Check sync_mode from settings
    $pengaturan = $ci->db->get_where('pengaturan', ['id' => 1])->row();
    $is_server = ($pengaturan && $pengaturan->sync_mode == 'online');

    if ($role == 'owner' && $is_server) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $current_class = $ci->router->fetch_class();
            $current_method = $ci->router->fetch_method();
            
            // Whitelist for profile updates or specific safe posts
            $whitelist_controllers = ['profile', 'akun', 'auth'];
            if (!in_array(strtolower($current_class), $whitelist_controllers)) {
                
                if ($ci->input->is_ajax_request()) {
                    echo json_encode([
                        'status' => false, 
                        'message' => 'Mode Server: Akun Owner hanya diizinkan untuk melihat data (Read-Only).'
                    ]);
                    exit;
                }

                set_swal('error', 'Akses Terbatas!', 'Akun Owner tidak diizinkan melakukan perubahan data di mode Server.');
                redirect('dashboard');
            }
        }
    }
}

function has_akses($module, $action = 'view') {
    $ci = &get_instance();
    $role = strtolower($ci->session->userdata('role'));
    $module = strtolower($module);
    
    // RULE 1: Programmer / Super Admin memiliki akses mutlak ke segala hal
    if ($role == 'programmer') {
        return true;
    }

    // RULE 2: Modul 'akses' (Management Role) hanya boleh diakses oleh Programmer
    if ($module == 'akses') {
        return false;
    }

    // RULE 3: Admin (Kasir) dilarang masuk ke Pengaturan Sistem
    if ($role == 'admin' && $module == 'pengaturan') {
        return false;
    }

    // RULE 4: Admin memiliki akses penuh ke modul operasional lainnya
    if ($role == 'admin') {
        return true;
    }

    // RULE 4b: Kasir memiliki akses ke modul Penjualan, Barang, dan Pelanggan
    if ($role == 'kasir') {
        $allowed = ['dashboard', 'penjualan', 'barang', 'pelanggan', 'profile'];
        if (in_array($module, $allowed)) {
            return true;
        }
    }
    
    // RULE 5: Owner Restriction on Server
    $pengaturan = $ci->db->get_where('pengaturan', ['id' => 1])->row();
    $is_server = ($pengaturan && $pengaturan->sync_mode == 'online');

    if ($role == 'owner') {
        // Owner has full view access to all modules
        if ($action == 'view') {
            return true;
        }

        // Owner boleh buka Pengaturan (untuk lihat status sync / restore), 
        if ($module == 'pengaturan') {
            return true;
        }

        // Always allow profile/akun updates for self
        if ($module == 'profile' || $module == 'akun') {
            return true;
        }

        // NEW RULE: Owner is READ-ONLY for transactions and master data
        if ($action == 'add' || $action == 'edit' || $action == 'delete') {
            return false;
        }

        if ($is_server) {
            if ($action !== 'view') {
                return false;
            }
        }
        
        // Default allow for other owner cases if any
        return true;
    }
    
    $column = 'can_' . $action; // can_view, can_add, can_edit, can_delete
    $access = $ci->db->get_where('user_access', [
        'role' => $role,
        'module' => strtolower($module),
        $column => 1
    ])->row();
    
    return $access ? true : false;
}

function cek_akses($module, $action = 'view') {
    if (!has_akses($module, $action)) {
        set_swal('error', 'Akses Ditolak!', 'Anda tidak memiliki izin untuk mengakses modul ini.');
        redirect('dashboard');
    }
}

function set_swal($type, $title, $text = '') {
    $ci = &get_instance();
    $ci->session->set_flashdata('swal_type', $type);
    $ci->session->set_flashdata('swal_title', $title);
    $ci->session->set_flashdata('swal_text', $text);
    
    // Support another standard swal array format:
    $ci->session->set_flashdata('swal', [
        'type' => $type,
        'text' => $text
    ]);
}

