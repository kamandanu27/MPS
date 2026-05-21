<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Audit_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function log($action, $table_name = null, $record_id = null, $description = null)
    {
        $CI =& get_instance();

        // Cek apakah tabel ada, jika tidak, lewatkan logging tanpa error
        if (!$this->db->table_exists('audit_logs')) {
            return false;
        }

        $user_id = $CI->session->userdata('user_id') ?: 0;
        $username = $CI->session->userdata('username') ?: 'System';

        $data = [
            'user_id' => $user_id,
            'username' => $username,
            'id_cabang' => $CI->session->userdata('id_cabang'),
            'action' => $action,
            'table_name' => $table_name,
            'record_id' => $record_id,
            'description' => $description,
            'ip_address' => '',
            'user_agent' => substr($CI->input->user_agent(), 0, 255) // Batasi panjang user agent
        ];

        // Mematikan debug sementara agar error insert tidak mematikan script utama
        $db_debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;
        $res = $this->db->insert('audit_logs', $data);
        $this->db->db_debug = $db_debug;

        return $res;
    }

    public function get_logs($limit = 100, $offset = 0)
    {
        $this->db->where('id_cabang', $this->session->userdata('id_cabang'));
        $this->db->order_by('timestamp', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get('audit_logs')->result();
    }

    // --- SERVER SIDE DATATABLES ---
    private $table = 'audit_logs';
    private $column_order = array(null, 'username', 'action', 'description', 'timestamp');
    private $column_search = array('username', 'action', 'description');

    private function _get_datatables_query()
    {
        $this->db->from($this->table);
        $this->db->where('id_cabang', $this->session->userdata('id_cabang'));
        
        $i = 0;
        foreach ($this->column_search as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if (count($this->column_search) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('timestamp', 'DESC');
        }
    }

    public function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->db->from('audit_logs');
        $this->db->where('id_cabang', $this->session->userdata('id_cabang'));
        return $this->db->count_all_results();
    }
}
