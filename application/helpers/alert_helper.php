<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('set_swal')) {
    function set_swal($type = 'success', $text = 'Berhasil!') {
        $CI = &get_instance();
        $CI->session->set_flashdata('swal', [
            'type' => $type,
            'text' => $text
        ]);
    }
}
