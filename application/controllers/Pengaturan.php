<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengaturan extends CI_Controller {

  public function __construct()
  {
    parent::__construct();
    $this->load->model('Pengaturan_model');
    cek_login(); // pastikan user login
  }

  public function index()
  {
    $data = [
        'pengaturan'    => $this->Pengaturan_model->get_data(),
        'judul'         => $this->Pengaturan_model->get_data()->nama_toko,
        'js'          => 'pengaturan.js'
    ];

    $this->load->view('layouts/header', $data);
    $this->load->view('layouts/sidebar');
    $this->load->view('pengaturan/index', $data);
    $this->load->view('layouts/footer');
  }

  public function simpan()
  {
    $post = $this->input->post();
    $this->Pengaturan_model->update($post);
    
    if ($this->input->is_ajax_request()) {
        echo json_encode(['status' => true, 'message' => 'Pengaturan berhasil disimpan']);
    } else {
        $this->session->set_flashdata('success', 'Pengaturan berhasil disimpan');
        redirect('pengaturan');
    }
  }

  public function simpanlogo()
  {
    $post = $this->input->post();
    $upload_logo = $_FILES['logo']['name'];

    if ($upload_logo) {
      $config['upload_path'] = './uploads/';
      $config['allowed_types'] = 'jpg|jpeg|png';
      $config['file_name'] = 'logo_' . time();

      $this->load->library('upload', $config);

      if ($this->upload->do_upload('logo')) {
        $logo = $this->upload->data('file_name');
        $this->Pengaturan_model->update($post, $logo);
        
        if ($this->input->is_ajax_request()) {
            echo json_encode(['status' => true, 'message' => 'Logo berhasil diperbarui', 'logo' => $logo]);
        } else {
            $this->session->set_flashdata('success', 'Logo berhasil diperbarui');
            redirect('pengaturan');
        }
      } else {
        if ($this->input->is_ajax_request()) {
            echo json_encode(['status' => false, 'message' => $this->upload->display_errors('', '')]);
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('pengaturan');
        }
      }
    } else {
        if ($this->input->is_ajax_request()) {
            echo json_encode(['status' => false, 'message' => 'Tidak ada file yang diunggah']);
        } else {
            redirect('pengaturan');
        }
    }
  }

  public function backup()
  {
    $this->load->dbutil();

    $config = array(
      'format' => 'zip',
      'filename' => 'ansafa_db_' . date('Y-m-d_His') . '.sql'
    );

    $backup = $this->dbutil->backup($config);

    $save   = 'ansafa_db_' . date('Y-m-d_His') . '.zip';

    $this->load->helper('download');
    force_download($save, $backup);
  }

  public function restore()
  {
    $config['upload_path'] = './uploads/db/';
    $config['allowed_types'] = 'sql';
    $config['max_size'] = '5000';
    $config['file_name'] = 'restore_db_' . date('Y-m-d_His');

    if (!is_dir($config['upload_path'])) {
        mkdir($config['upload_path'], 0777, TRUE);
    }

    $this->load->library('upload', $config);

    if (!$this->upload->do_upload('restore_file')) {
      $this->session->set_flashdata('error', $this->upload->display_errors());
      redirect('pengaturan');
    } else {
      $file = $this->upload->data();
      $sql_contents = file_get_contents($file['full_path']);
      $queries = explode(';', $sql_contents);

      foreach ($queries as $query) {
        $pos = strpos(trim($query), '--');
        if (trim($query) != '' && $pos !== 0) {
          $this->db->query($query);
        }
      }

      unlink($file['full_path']); // Hapus file setelah restore
      $this->session->set_flashdata('success', 'Database berhasil direstore');
      redirect('pengaturan');
    }
  }
}
