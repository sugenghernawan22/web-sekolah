<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kelas extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
        $this->load->model('Main_model');
    }

    public function index()
    {
        $data['menu'] = 'menu-4';
        $data['title'] = 'Data kelas';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();
        
        $params = [];
        if ($data['user']['role_id'] == '4') {
            $id_peng = $data['user']['id'];
            $data_kelas = $this->db->get_where('kelas_pengajar', ['id_peng' => $id_peng])->result_array();
            $id_kelas = array_column($data_kelas,"id_kelas");
            $params['id_kelas'] = $id_kelas;
        }
        $this->db->order_by('id_pend', 'asc');
        $data['kelas'] =  $this->Main_model->get_kelas($params);
        
        $data['pendidikan'] =  $this->db->get('data_pendidikan')->result_array();

        $this->form_validation->set_rules('kelas', 'Kelas', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('kelas/kelas', $data);
        } else {
            $nama = $this->input->post('kelas');

            $cek = $this->db->get_where('data_kelas', ['nama' => $nama])->row_array();
            $cek_rib = $this->db->get_where('data_pendidikan', ['id' => $cek['id_pend']])->row_array();

            if ($cek['kelas']) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Data Kelas <strong>' . $nama . '</strong> sudah ada di Pendidikan <strong>' . $cek_rib['nama'] . '</strong>.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>');
                redirect('admin/kelas');
            } else {
                $data = [
                    'nama'   => $nama,
                    'id_pend'  => $this->input->post('pendidikan'),
                    'id_jurus'  => $this->input->post('jurusan'),
                    'wali'  => $this->input->post('wali')
                ];
                $this->db->insert('data_kelas', $data);
                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Data Kelas <strong>' . $nama . '</strong> berhasil ditambahkan.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>');
                redirect('admin/kelas');
            }
        }
    }

    public function update_kelas()
    {
        $id    = $this->input->post('id');
        $nama  = $this->input->post('kelas');
        $peng = $this->input->post('wali');

        if (!empty($peng)) {
            $wali = $this->input->post('wali');
        } else {
            $wali = $this->input->post('wali1');
        }
        $data = [
            'nama' => $nama,
            'id_pend' => $this->input->post('pendidikan'),
            'id_jurus' => $this->input->post('jurusan'),
            'wali' => $wali
        ];
        $this->db->where('id', $id);
        $this->db->update('data_kelas', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data Kelas <strong>' . $nama . '</strong> berhasil diupdate
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/kelas');
    }

    public function view_kelas()
    {
        $data['menu'] = 'menu-4';
        $data['title'] = 'Daftar Kelas';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        $params['id_kelas'] = $this->input->get('id');
        $data['kelas']  =  $this->Main_model->get_kelas($params);
        $data['kursi_a'] =  $this->db->get_where('data_kursi', ['tipe' => 'Kursi A', 'id_kelas' => $data['kelas']->id])->result_array();
        $data['kursi_b'] =  $this->db->get_where('data_kursi', ['tipe' => 'Kursi B', 'id_kelas' => $data['kelas']->id])->result_array();

        $this->template->load_admin('kelas/view_kelas', $data);
    }

    public function hapus_kelas()
    {
      $id = $this->input->get('id');
      $this->db->delete('data_kelas', ['id' => $id]);
      $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
              Data Kelas berhasil dihapus
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/kelas');
    }

}