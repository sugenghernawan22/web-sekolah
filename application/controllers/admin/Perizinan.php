<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Perizinan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
        $this->load->model('Main_model');
    }

    public function index()
    {
        $data['menu'] = 'menu-3';
        $data['title'] = 'Daftar Perizinan';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();
        
        $params = [];
        if ($data['user']['role_id'] == '4') {
            $id_peng = $data['user']['id'];
            $data_kelas = $this->db->get_where('kelas_pengajar', ['id_peng' => $id_peng])->result_array();
            $params['id_kelas'] = array_column($data_kelas,"id_kelas");
        }
        $data['perizinan'] = $this->Main_model->get_perizinan($params, 'id', 'DESC');
        
        $data['data_izin'] =  $this->db->get('data_perizinan')->result_array();
        $data['pendidikan'] =  $this->db->get('data_pendidikan')->result_array();

        $this->form_validation->set_rules('siswa', 'siswa', 'required');
        $this->form_validation->set_rules('jenis', 'Jenis', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('perizinan', $data);
        } else {
            $id_san = $this->input->post('siswa');
            $cek = $this->db->get_where('siswa', ['id' => $id_san])->row_array();

            $data = [
                'id_siswa' => $id_san,
                'id_izin' => $this->input->post('jenis'),
                'keterangan' => $this->input->post('keterangan'),
                'tgl' => $this->input->post('tanggal'),
                'expired' => $this->input->post('expired'),
                'status' => 'Proses',
                'id_pend' => $cek['id_pend'],
                'id_kelas' => $cek['id_kelas']
            ];

            $this->db->insert('perizinan', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data perizinan <strong>' . $cek['nama'] . '</strong> berhasil dibuat.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/perizinan');
        }
    }

    public function data_perizinan()
    {
        $data['menu'] = 'menu-4';
        $data['title'] = 'Data Perizinan';
        $data['user'] = sess_user_admin();

        if ($data['user']['role_id'] !== '1' && $data['user']['role_id'] !== '2') {
            redirect('admin/dashboard');
        }

        $data['web'] =  $this->db->get('website')->row_array();

        $data['perizinan'] =  $this->db->order_by('id', 'DESC')->get('data_perizinan')->result_array();

        $this->form_validation->set_rules('izin', 'Perizinan', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('data/perizinan', $data);
        } else {
            $nama = $this->input->post('izin');

            $data = [
                'nama' => $nama,
                'point' => $this->input->post('point')
            ];
            $this->db->insert('data_perizinan', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data perizinan <strong>' . $nama . '</strong> berhasil ditambahkan.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/perizinan/data_perizinan');
        }
    }

    
    public function update_perizinan()
    {
        $id           = $this->input->post('id');

        $id_san = $this->input->post('siswa');
        $jenis = $this->input->post('jenis');
        $cek = $this->db->get_where('siswa', ['id' => $id_san])->row_array();
        $cek_izin = $this->db->get_where('data_perizinan', ['id' => $jenis])->row_array();

        $data = [
            'id_izin' => $jenis,
            'keterangan' => $this->input->post('keterangan'),
            'tgl' => $this->input->post('tanggal'),
            'expired' => $this->input->post('expired')
        ];
        $this->db->where('id', $id);
        $this->db->update('perizinan', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
             Perizinan <strong>' . $cek_izin['nama'] . '</strong> dari siswa <strong>' . $cek['nama'] . '</strong> berhasil diupdate
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>');
        redirect('admin/perizinan');
    }

    public function update_pending_izin()
    {
        $id    = $this->input->post('id');
        $nama  = $this->input->post('nama');
        $izin  = $this->input->post('izin');
        $data = [
            'status' => 'Proses'
        ];
        $this->db->where('id', $id);
        $this->db->update('perizinan', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> Data perizinan <strong>' . $nama . '</strong> dengan izin <strong>' . $izin . '</strong> berhasil diproses.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
            redirect('admin/perizinan');
    }

    public function update_proses_izin()
    {
        $id    = $this->input->post('id');
        $nama  = $this->input->post('nama');
        $izin  = $this->input->post('izin');
        $data = [
            'status' => 'Success'
        ];
        $this->db->where('id', $id);
        $this->db->update('perizinan', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong> Data perizinan <strong>' . $nama . '</strong> dengan izin <strong>' . $izin . '</strong> berhasil diupdate.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
            redirect('admin/perizinan');
    }

    public function update_data_perizinan()
    {
        $id    = $this->input->post('id');
        $nama  = $this->input->post('izin');
        $data = [
            'nama' => $nama,
            'point' => $this->input->post('point')
        ];
        $this->db->where('id', $id);
        $this->db->update('data_perizinan', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data perizinan <strong>' . $nama . '</strong> berhasil diupdate
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/perizinan/data_perizinan');
    }

    
    public function hapus_perizinan()
    {
        $id = $this->input->get('id');
        $this->db->delete('perizinan', ['id' => $id]);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Perizinan berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/perizinan');
    }
    
    public function hapus_data_perizinan()
    {
        $id = $this->input->get('id');
        $this->db->delete('data_perizinan', ['id' => $id]);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Perizinan berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/perizinan/data_perizinan');
    }

}