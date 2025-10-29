<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kejuruan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
    }

    public function index()
    {
        $data['menu'] = 'menu-4';
        $data['title'] = 'Data Kejuruan';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();

        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }

        $data['jurusan'] =  $this->db->get('data_jurusan')->result_array();
        $data['pendidikan'] =  $this->db->get_where('data_pendidikan', ['majors' => 1])->result_array();

        $this->form_validation->set_rules('jurusan', 'Nama Kejuruan', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('data/jurusan', $data);
        } else {
            $nama = $this->input->post('jurusan');
            $data = [
                'nama' => $nama,
                'id_pend' => $this->input->post('pendidikan')
            ];
            $this->db->insert('data_jurusan', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Kejuruan <strong>' . $nama . '</strong> berhasil ditambahkan.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
            redirect('admin/kejuruan');
        }
    }
    
    public function update_jurusan()
    {
        $id    = $this->input->post('id');
        $nama = $this->input->post('jurusan');
        $data = [
            'nama' => $nama,
            'id_pend' => $this->input->post('pendidikan')
        ];
        $this->db->where('id', $id);
        $this->db->update('data_jurusan', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data jurusan <strong>' . $nama . '</strong> berhasil diubah
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/kejuruan');
    }

    public function hapus_jurusan()
    {
        $id = $this->input->get('id');
        $kelas = $this->db->get_where('data_kelas', ['id_jurus' => $id])->row();
        $this->db->delete('data_jurusan', ['id' => $id]);
        $this->db->delete('data_kelas', ['id_jurus' => $id]);
        $this->db->delete('data_kursi', ['id_kelas' => $kelas->id]);

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data jurusan berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/kejuruan');
    }

}