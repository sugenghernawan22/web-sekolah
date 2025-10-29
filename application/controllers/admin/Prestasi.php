<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Prestasi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
        $this->load->model(['Student_model', 'Main_model']);
    }

    public function prestasi_akademik()
    {
        $data['menu'] = 'prestasi';
        $data['title'] = 'Daftar Prestasi Akademik';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();
        
        if ($data['user']['role_id'] == '4') {
            $id_peng = $data['user']['id'];
            $data_kelas = $this->db->get_where('kelas_pengajar', ['id_peng' => $id_peng])->result_array();
            $params['id_kelas'] = array_column($data_kelas,"id_kelas");
        }

        $params['pres_ak'] = '1';
        $this->db->order_by('id', 'DESC');
        $data['data_prestasi'] =  $this->Student_model->get($params);
        $data['prestasi'] =  $this->Main_model->get_pres_ak($params);
 
        $this->form_validation->set_rules('prestasi', 'Prestasi', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('student/prestasi_akademik', $data);
        } else {
            $id_san = $this->input->post('id_sis');
            $prestasi = $this->input->post('prestasi');

            $cek_data = $this->db->get_where('pres_akademik', ['id_siswa' => $id_san, 'prestasi' => $prestasi, 'tgl' => $this->input->post('tanggal')])->row();
            if($cek_data){
                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> Duplikat Data Prestasi.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
              </div>');
                redirect('admin/prestasi/prestasi_akademik');
            }
            $cek = $this->db->get_where('siswa', ['id' => $id_san])->row_array();
            
            //GAMBAR
            $config['upload_path'] = './assets/prestasi/';
            $config['allowed_types'] = 'jpg|png|jpeg|pdf|ai';
            $config['max_size']  = '8048';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('dokumen')) {
                $dokumen  = $this->upload->data('file_name');
            } else {
                $dokumen  = '';
            }


            $data3 = [
                'id_siswa' => $id_san,
                'prestasi' => $prestasi,
                'dokumen' => $dokumen,
                'tgl' => $this->input->post('tanggal'),
                'id_pend' => $cek['id_pend'],
                'id_kelas' => $cek['id_kelas'],
            ];
            $this->db->insert('pres_akademik', $data3);  

            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data Prestasi <strong>' . $prestasi . '</strong> berhasil ditambahkan.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/prestasi/prestasi_akademik');
        }
    }

    public function prestasi_non_akademik()
    {
        $data['menu'] = 'prestasi';
        $data['title'] = 'Daftar Prestasi Non Akademik';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();
      
        if ($data['user']['role_id'] == '4') {
            $id_peng = $data['user']['id'];
            $data_kelas = $this->db->get_where('kelas_pengajar', ['id_peng' => $id_peng])->result_array();
            $params['id_kelas'] = array_column($data_kelas,"id_kelas");
        }

        $params['pres_non_ak'] = '1';
        $this->db->order_by('id', 'DESC');
        $data['data_prestasi'] =  $this->Student_model->get($params);
        $data['prestasi'] =  $this->Main_model->get_pres_non_ak($params);

        $this->form_validation->set_rules('prestasi', 'Prestasi', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('student/prestasi_non_akademik', $data);
        } else {
            $id_san = $this->input->post('id_sis');
            $prestasi = $this->input->post('prestasi');

            $cek_data = $this->db->get_where('pres_non_akademik', ['id_siswa' => $id_san, 'prestasi' => $prestasi, 'tgl' => $this->input->post('tanggal')])->row();
            if($cek_data){
                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error!</strong> Duplikat Data Prestasi.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>');
                redirect('admin/prestasi/prestasi_non_akademik');
            }
            $cek = $this->db->get_where('siswa', ['id' => $id_san])->row_array();
            
            //GAMBAR
            $config['upload_path'] = './assets/prestasi/';
            $config['allowed_types'] = 'jpg|png|jpeg|pdf|ai';
            $config['max_size']  = '8048';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('dokumen')) {
                $dokumen  = $this->upload->data('file_name');
            } else {
                $dokumen  = '';
            }


            $data3 = [
                'id_siswa' => $id_san,
                'prestasi' => $prestasi,
                'dokumen' => $dokumen,
                'tgl' => $this->input->post('tanggal'),
                'id_pend' => $cek['id_pend'],
                'id_kelas' => $cek['id_kelas'],
            ];
            $this->db->insert('pres_non_akademik', $data3);  

            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data Prestasi <strong>' . $prestasi . '</strong> berhasil ditambahkan.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/prestasi/prestasi_non_akademik');
        }
    }

    
    public function update_prestasi_akademik()
    {
        $id = $this->input->post('id');
    
        //GAMBAR
        $config['upload_path'] = './assets/prestasi/';
        $config['allowed_types'] = 'jpg|png|jpeg|pdf|ai';
        $config['max_size']  = '8048';
        $config['encrypt_name'] = TRUE;

        $this->load->library('upload', $config);

        $g = $this->db->get_where('pres_akademik', ['id' => $id])->row_array();

        if ($this->upload->do_upload('dokumen')) {
            $dokumen  = $this->upload->data('file_name');
            unlink("./assets/prestasi/" . $g['dokumen']);
        } else {
            $dokumen  = $g['dokumen'];
        }
        
        $data = [
            'id_siswa' => $g['id_siswa'],
            'prestasi' => $this->input->post('prestasi'),
            'dokumen' => $dokumen,
            'tgl' => $this->input->post('tanggal'),
        ];
        
        $this->db->where('id', $id);
        $this->db->update('pres_akademik', $data);
          $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
          Data Prestasi berhasil di update.
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
                </div>');
        redirect('admin/prestasi/prestasi_akademik');
    }

    
    public function update_prestasi_non_akademik()
    {
        $id = $this->input->post('id');
    
        //GAMBAR
        $config['upload_path'] = './assets/prestasi/';
        $config['allowed_types'] = 'jpg|png|jpeg|pdf|ai';
        $config['max_size']  = '8048';
        $config['encrypt_name'] = TRUE;

        $this->load->library('upload', $config);

        $g = $this->db->get_where('pres_non_akademik', ['id' => $id])->row_array();

        if ($this->upload->do_upload('dokumen')) {
            $dokumen  = $this->upload->data('file_name');
            unlink("./assets/prestasi/" . $g['dokumen']);
        } else {
            $dokumen  = $g['dokumen'];
        }
        
        $data = [
            'id_siswa' => $g['id_siswa'],
            'prestasi' => $this->input->post('prestasi'),
            'dokumen' => $dokumen,
            'tgl' => $this->input->post('tanggal'),
        ];
        
        $this->db->where('id', $id);
        $this->db->update('pres_non_akademik', $data);
          $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
          Data Prestasi berhasil di update.
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
                </div>');
        redirect('admin/prestasi/prestasi_non_akademik');
    }
    
    
    public function tambah_prestasi_akademik()
    {
        $id_san = $this->input->post('id_siswa');
        $siswa =  $this->db->get_where('siswa', ['id' => $id_san])->row_array();

        if($siswa['pres_ak'] == '1'){
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Maaf Data Prestasi Akademik sudah ada.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/prestasi/prestasi_akademik');
        }else{
            $this->db->set('pres_ak', '1');  
            $this->db->where('id', $id_san);  
            $this->db->update('siswa');  
    
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data Prestasi berhasil ditambahkan.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
            redirect('admin/prestasi/prestasi_akademik');
        }

    }

    public function tambah_prestasi_non_akademik()
    {
        $id_san = $this->input->post('id_siswa');
        $siswa =  $this->db->get_where('siswa', ['id' => $id_san])->row_array();

        if($siswa['pres_non_ak'] == '1'){
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Maaf Data Prestasi Non Akademik sudah ada.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/prestasi/prestasi_non_akademik');
        }else{
            $this->db->set('pres_non_ak', '1');  
            $this->db->where('id', $id_san);  
            $this->db->update('siswa');  
    
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data Prestasi berhasil ditambahkan.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
            redirect('admin/prestasi/prestasi_non_akademik');
        }

    }

    // Hapus
    
    public function hapus_data_prestasi_akademik()
    {
        $id = $this->input->get('id');

        $sis = $this->db->get_where('siswa', ['id' => $id])->row_array();
        $pres = $this->db->get_where('pres_akademik', ['id_siswa' => $sis['id']])->result_array();

        foreach($pres as $p){
        unlink("./assets/prestasi/" . $p['dokumen']);
        $this->db->delete('pres_akademik', array('id' => $p['id']));
        }
        
        $this->db->set('pres_ak', '');
        $this->db->where('id', $id);
        $this->db->update('siswa');

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data Prestasi berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/prestasi/prestasi_akademik');
    }

    
    public function hapus_data_prestasi_non_akademik()
    {
        $id = $this->input->get('id');

        $sis = $this->db->get_where('siswa', ['id' => $id])->row_array();
        $pres = $this->db->get_where('pres_non_akademik', ['id_siswa' => $sis['id']])->result_array();

        foreach($pres as $p){
        unlink("./assets/prestasi/" . $p['dokumen']);
        $this->db->delete('pres_non_akademik', array('id' => $p['id']));
        }
        
        $this->db->set('pres_non_ak', '');
        $this->db->where('id', $id);
        $this->db->update('siswa');

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data Prestasi berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/prestasi/prestasi_non_akademik');
    }

    
    public function hapus_prestasi_akademik()
    {
        $id = $this->input->get('id');

        $pres = $this->db->get_where('pres_akademik', ['id' => $id])->row_array();
        
        unlink("./assets/prestasi/" . $pres['dokumen']);

        $this->db->delete('pres_akademik', array('id' => $id));
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data Prestasi berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/prestasi/prestasi_akademik');
    }

    
    public function hapus_prestasi_non_akademik()
    {
        $id = $this->input->get('id');

        $pres = $this->db->get_where('pres_non_akademik', ['id' => $id])->row_array();
        
        unlink("./assets/prestasi/" . $pres['dokumen']);

        $this->db->delete('pres_non_akademik', array('id' => $id));
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data Prestasi berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/prestasi/prestasi_non_akademik');
    }


}