<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model
{
    private $table = 'users';

    public function __construct()
    {
        parent::__construct();
    }

    public function get_user_by_username($username)
    {
        return $this->db->get_where($this->table, ['username' => $username])->row();
    }

    public function login($username, $password)
    {
        return $this->db->where('username', $username)
            ->where('password', $password)
            ->get('users')
            ->row();
    }

    public function is_logged_in()
    {
        return $this->session->userdata('is_login') === TRUE;
    }

    public function logout()
    {
        $this->session->sess_destroy();
    }

    public function get_user_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }
}
