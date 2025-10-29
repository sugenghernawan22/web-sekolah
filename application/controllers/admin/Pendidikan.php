<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pendidikan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
    }

    public function index()
    {
        $data['menu'] = 'menu-4';
        $data['title'] = 'Data Pendidikan';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();

        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }

        $data['pendidikan'] =  $this->db->get('data_pendidikan')->result_array();

        $this->form_validation->set_rules('pendidikan', 'Jenjang Pendidikan', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('data/pendidikan', $data);
        } else {
            $nama = $this->input->post('pendidikan');
            $majors = $this->input->post('majors');
            $data = [
                'nama' => $nama,
                'majors' => $majors
            ];
            $this->db->insert('data_pendidikan', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Pendidikan <strong>' . $nama . '</strong> berhasil ditambahkan.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
            redirect('admin/pendidikan');
        }
    }

    public function update_pendidikan()
    {
        $id    = $this->input->post('id');
        $nama  = $this->input->post('pendidikan');

        $data = [
            'nama' => $nama,
            'majors' => $this->input->post('majors')
        ];
        $this->db->where('id', $id);
        $this->db->update('data_pendidikan', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data Pendidikan <strong>' . $nama . '</strong> berhasil diubah
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/pendidikan');
    }

    public function hapus_pendidikan()
    {
      $id = $this->input->get('id');
      $kelas = $this->db->get_where('data_kelas', ['id_pend' => $id])->row();
      $this->db->delete('data_pendidikan', ['id' => $id]);
      $this->db->delete('data_jurusan', ['id_pend' => $id]);
      $this->db->delete('data_kelas', ['id_pend' => $id]);
      $this->db->delete('data_kursi', ['id_kelas' => $kelas->id]);
      $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
              Data Pendidikan berhasil dihapus
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            </div>');
      redirect('admin/pendidikan');
    }
  
}