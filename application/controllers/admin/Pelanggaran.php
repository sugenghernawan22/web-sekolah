<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pelanggaran extends CI_Controller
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
        $data['title'] = 'Daftar Pelanggaran';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();
        
        $params = [];
        if ($data['user']['role_id'] == '4') {
            $id_peng = $data['user']['id'];
            $data_kelas = $this->db->get_where('kelas_pengajar', ['id_peng' => $id_peng])->result_array();
            $id_kelas = array_column($data_kelas,"id_kelas");
            $params['id_kelas'] = $id_kelas;
        }
        $this->db->order_by('id', 'DESC');
        $data['pelanggaran'] =  $this->Main_model->get_pelanggaran($params);
        $data['data_pelanggaran'] =  $this->db->get('data_pelanggaran')->result_array();
        $data['pendidikan'] =  $this->db->get('data_pendidikan')->result_array();

        $this->form_validation->set_rules('siswa', 'siswa', 'required');
        $this->form_validation->set_rules('jenis', 'Jenis', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('pelanggaran', $data);
        } else {
            $id_san = $this->input->post('siswa');
            $jenis = $this->input->post('jenis');
            $tgl = $this->input->post('tanggal');

            $cek = $this->db->get_where('pelanggaran', ['id_siswa' => $id_san, 'id_pelang' => $jenis, 'tgl' => $tgl])->row();
            $siswa = $this->db->get_where('siswa', ['id' => $id_san])->row_array();
            $pelang = $this->db->get_where('data_pelanggaran', ['id' => $jenis])->row_array();

            if($cek){
                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Data pelanggaran siswa <strong>' . $siswa['nama'] . '</strong> dengan pelanggaran : <strong>'. $pelang['nama'] .'</strong> pada tanggal <strong>'. mediumdate_indo(date($cek->tgl)) .'</strong>, Sudah ada.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
                redirect('admin/pelanggaran');
            }

            $data3 = [
                'id_siswa' => $id_san,
                'id_pelang' => $jenis,
                'tgl' => $tgl,
                'id_pend' => $siswa['id_pend'],
                'id_kelas' => $siswa['id_kelas'],
            ];
            $this->db->insert('pelanggaran', $data3);
            //Mengurangi Point
            $point = $this->db->get_where('siswa', ['id' => $id_san])->row_array();
            $sum_point = $point['point'] - $pelang['point'];
            $this->db->set('point', max($sum_point, 0));
            $this->db->where('id', $id_san);
            $this->db->update('siswa');

            //Tambah jumlah data pelanggaran
            $top_pelang = $this->db->get_where('data_pelanggaran', ['id' => $pelang['id']])->row_array();

            if (!empty($top_pelang['jumlah'])) {
                $this->db->set('jumlah', $top_pelang['jumlah'] + 1);
                $this->db->where('id', $top_pelang['id']);
                $this->db->update('data_pelanggaran');
            } else {
                $this->db->set('jumlah', 1);
                $this->db->where('id', $top_pelang['id']);
                $this->db->update('data_pelanggaran');
            }

            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data Pelanggaran <strong>' . $siswa['nama'] . '</strong> berhasil ditambahkan.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
            </div>');
            redirect('admin/pelanggaran');
        }
    }

    
    public function data_pelanggaran()
    {
        $data['menu'] = 'menu-4';
        $data['title'] = 'Jenis Pelanggaran';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();
        
        if ($data['user']['role_id'] !== '1' && $data['user']['role_id'] !== '2') {
            redirect('admin/dashboard');
        }

        $this->db->order_by('id', 'DESC');
        $data['data_pelanggaran'] =  $this->db->get('data_pelanggaran')->result_array();

        $this->form_validation->set_rules('jenis', 'Jenis Pelanggaran', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('data/pelanggaran', $data);
        } else {
            $nama = $this->input->post('jenis');
            $data = [
                'kode' => $this->input->post('kode'),
                'nama' => $nama,
                'point' => $this->input->post('point')
            ];
            $this->db->insert('data_pelanggaran', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Jenis pelanggaran <strong>' . $nama . '</strong> berhasil ditambahkan.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
            redirect('admin/pelanggaran/data_pelanggaran');
        }
    }
    
    public function update_data_pelanggaran()
    {
        $id    = $this->input->post('id');
        $nama  = $this->input->post('jenis');
        $data = [
            'kode' => $this->input->post('kode'),
            'nama' => $nama,
            'point' => $this->input->post('point')
        ];
        $this->db->where('id', $id);
        $this->db->update('data_pelanggaran', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data Jenis pelanggaran <strong>' . $nama . '</strong> berhasil diupdate
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/pelanggaran/data_pelanggaran');
    }


    public function update_pelanggaran()
    {
        $id    = $this->input->post('id');
        $jen  = $this->input->post('jenis');
        $id_pelang_lama = $this->input->post('id_pelang_lama');

        $pelang = $this->db->get_where('data_pelanggaran', ['id' => $jen])->row_array();

        $pelanggaran = $this->db->get_where('pelanggaran', ['id' => $id])->row_array();
        $nama = $this->db->get_where('siswa', ['id' => $pelanggaran['id_siswa']])->row_array();

        $this->db->set('id_pelang', $jen);
        $this->db->set('tgl', $this->input->post('tanggal'));
        $this->db->where('id', $id);
        $this->db->update('pelanggaran');

        $pelang_lama = $this->db->get_where('data_pelanggaran', ['id' => $id_pelang_lama])->row_array();
        //Mengurangi Point
        $point = $this->db->get_where('siswa', ['id' => $pelanggaran['id_siswa']])->row_array();
        $this->db->set('point', $point['point'] + $pelang_lama['point'] - $pelang['point']);
        $this->db->where('id', $pelanggaran['id_siswa']);
        $this->db->update('siswa');

        $jum_ = $pelang_lama['jumlah'] - 1;

        //Update Jumlah data pelanggaran
        $this->db->set('jumlah', max($jum_, 0));
        $this->db->where('id', $pelang_lama['id']);
        $this->db->update('data_pelanggaran');

        //Update Jumlah data pelanggaran
        $top_pelang = $this->db->get_where('data_pelanggaran', ['id' => $pelang['id']])->row_array();
        $this->db->set('jumlah', $top_pelang['jumlah'] + 1);
        $this->db->where('id', $pelang['id']);
        $this->db->update('data_pelanggaran');

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data Pelanggaran <strong>' . $nama['nama'] . '</strong> berhasil diupdate
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
            redirect('admin/pelanggaran');
    }


    
    public function hapus_pelanggaran()
    {
        $id = $this->input->get('id');
        $id_pelang = $this->input->get('id_pelang');

        $sis = $this->db->get_where('pelanggaran', ['id' => $id])->row_array();
        $top_pelang = $this->db->get_where('data_pelanggaran', ['id' => $id_pelang])->row_array();
        $point = $this->db->get_where('siswa', ['id' => $sis['id_siswa']])->row_array();
        
        //Menambah Point
        $this->db->set('point', $point['point'] + $top_pelang['point']);
        $this->db->where('id', $sis['id_siswa']);
        $this->db->update('siswa');

        //mengurangi jumlah
        $this->db->set('jumlah', $top_pelang['jumlah'] - 1);
        $this->db->where('id', $id_pelang);
        $this->db->update('data_pelanggaran');

        $this->db->delete('pelanggaran', ['id' => $id]);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Pelanggaran berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/pelanggaran');
    }

    public function hapus_data_pelanggaran()
    {
        $id = $this->input->get('id');
        $this->db->delete('data_pelanggaran', ['id' => $id]);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data jenis Pelanggaran berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/pelanggaran/data_pelanggaran');
    }


}