<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CheckTable extends CI_Controller {
    public function index() {
        $fields = $this->db->query("SHOW COLUMNS FROM users LIKE 'role'")->row();
        echo "<pre>";
        print_r($fields);
        echo "</pre>";
    }
}
