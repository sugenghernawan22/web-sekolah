<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mapel extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
        $this->load->model('Main_model');
    }

    public function index()
    {
        $get = $this->input->get(NULL, TRUE);
        $data['get'] = $get;

        $data['menu'] = 'mapel';
        $data['title'] = 'Jadwal Pelajaran';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        $params = [];
        if (isset($get['pd']) && !empty($get['pd']) && $get['pd'] != '') {
            $params['id_pend'] = $get['pd'];
        }
        if (isset($get['mjr']) && !empty($get['mjr']) && $get['mjr'] != '') {
            $params['id_jurus'] = $get['mjr'];
        }
        $data['mapel'] = $this->Main_model->get_mapel($params, 'id', 'DESC');
        
        $data['data_mapel'] =  $this->db->get('data_mapel')->result_array();
        $data['pendidikan'] = $this->db->get("data_pendidikan")->result_array();

        $this->form_validation->set_rules('id_mapel', 'mapel', 'required');
        $this->form_validation->set_rules('id_peng', 'guru', 'required');
        $this->form_validation->set_rules('kelas', 'Kelas', 'required');
        $this->form_validation->set_rules('hari', 'Hari', 'required');
        $this->form_validation->set_rules('jam', 'Jam Mapel', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('mapel', $data);
        } else {
            
            if ($data['user']['role_id'] !== '1' && $data['user']['role_id'] !== '2') {
                redirect('admin/dashboard');
            }

            $id_mapel = $this->input->post('id_mapel');
            $id_kelas = $this->input->post('kelas');
            $hari =  $this->input->post('hari');
            $cek = $this->db->get_where('tbl_mapel', ['id_mapel' => $id_mapel, 'id_kelas' => $id_kelas, 'hari' => $hari])->row();

            if($cek){
                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Data mata pelajaran sudah ada.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>');
                redirect('admin/mapel');
            }

            $data = [
                'id_mapel' => $id_mapel,
                'id_peng' => $this->input->post('id_peng'),
                'id_kelas' => $id_kelas,
                'dr_tgl' => $this->input->post('dr_tgl'),
                'to_tgl' => $this->input->post('to_tgl'),
                'hari' => $hari,
                'jam' => $this->input->post('jam')
            ];

            $this->db->insert('tbl_mapel', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data mata pelajaran berhasil dibuat.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/mapel');
        }   

    }

    public function update_mapel()
    {
        $user = sess_user_admin();

        if ($user['role_id'] !== '1' && $user['role_id'] !== '2') {
            redirect('admin/dashboard');
        }

        $id = $this->input->post('id');
        $id_mapel = $this->input->post('id_mapel');
        $id_kelas = $this->input->post('kelas');
        $hari =  $this->input->post('hari');
        $cek = $this->db->get_where('tbl_mapel', ['id_mapel' => $id_mapel, 'id_kelas' => $id_kelas, 'hari' => $hari])->row();

        if($cek && $cek->id != $id){
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Data mata pelajaran sudah ada.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/mapel');
        }

        $data = [
            'id_mapel' => $id_mapel,
            'id_peng' => $this->input->post('id_peng'),
            'id_kelas' => $id_kelas,
            'dr_tgl' => $this->input->post('dr_tgl'),
            'to_tgl' => $this->input->post('to_tgl'),
            'hari' => $hari,
            'jam' => $this->input->post('jam')
        ];

        $this->db->where('id', $id);
        $this->db->update('tbl_mapel', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data mata pelajaran berhasil di update.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/mapel');
    }

    public function data_mapel()
    {
        $user = sess_user_admin();

        if ($user['role_id'] !== '1' && $user['role_id'] !== '2') {
            redirect('admin/dashboard');
        }

        $data['menu'] = 'mapel';
        $data['title'] = 'Data Mata Pelajaran';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();
        
        $data['data'] = $this->db->get('data_mapel')->result_array();

        $this->form_validation->set_rules('kode', 'Kode Mapel', 'required');
        $this->form_validation->set_rules('mapel', 'Mata Pelajaran', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('data/mapel', $data);
        } else {
            $mapel = $this->input->post('mapel');
            $cek = $this->db->get_where('data_mapel', ['mapel' => $mapel])->row();

            if($cek){
                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Data Mapel <strong>' . $mapel . '</strong> sudah ada.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>');
                redirect('admin/mapel/data_mapel');
            }

            $data = [
                'kode' => $this->input->post('kode'),
                'mapel' => $mapel,
                'link' => $this->input->post('link')
            ];

            $this->db->insert('data_mapel', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data Mapel <strong>' . $mapel . '</strong> berhasil dibuat.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/mapel/data_mapel');
        }   

    }

    public function update_data_mapel()
    {
        $user = sess_user_admin();

        if ($user['role_id'] !== '1' && $user['role_id'] !== '2') {
            redirect('admin/dashboard');
        }

        $id = $this->input->post('id');
        $mapel = $this->input->post('mapel');
        $cek = $this->db->get_where('data_mapel', ['mapel' => $mapel])->row();

        if($cek && $cek->id != $id){
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Data Mapel <strong>' . $mapel . '</strong> sudah ada.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/mapel/data_mapel');
        }

        $data = [
            'kode' => $this->input->post('kode'),
            'mapel' => $mapel,
            'link' => $this->input->post('link')
        ];

        $this->db->where('id', $id);
        $this->db->update('data_mapel', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Mapel <strong>' . $mapel . '</strong> berhasil dibuat.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/mapel/data_mapel'); 
    }
  
    public function hapus_mapel()
    {
        $id = $this->input->get('id');
        $this->db->delete('tbl_mapel', ['id' => $id]);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Jadwal mata pelajaran berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/mapel');
    }
  
    public function hapus_data_mapel()
    {
        $id = $this->input->get('id');
        $this->db->delete('data_mapel', ['id' => $id]);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data mata pelajaran berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/mapel/data_mapel');
    }
}