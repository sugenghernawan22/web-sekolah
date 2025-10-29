<?php
defined('BASEPATH') or exit('No direct script access allowed');

class About extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
    }

    public function index()
    {
        $data['menu'] = 'website';
        $data['title'] = 'About & Terms';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['home'] =  $this->db->get('home')->row_array();
        $data['user'] = sess_user_admin();

        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }

        $data['about'] =  $this->db->get('about')->result_array();
        $data['img'] =  $this->db->get('about')->row_array();

        $this->form_validation->set_rules('about', 'About', 'required');
        $this->form_validation->set_rules('visi', 'Visi', 'required');
        $this->form_validation->set_rules('misi', 'Misi', 'required');

        $id = $this->input->post('id');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('website/about', $data);
        } else {
            $data = [
                'about' => $this->input->post('about'),
                'visi' => $this->input->post('visi'),
                'misi' => $this->input->post('misi')
            ];

            $this->db->where('id', $id);
            $this->db->update('about', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Update data website berhasil!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>');
            redirect('admin/website/about');
        }
    }


    public function img_about()
    {
        $gambar        = $_FILES['gambar'];
        $id = $this->input->post('id');

        if ($gambar = '') {
        } else {
            $config['upload_path'] = './assets/img/';
            $config['allowed_types'] = 'jpg|png|jpeg';
            $config['max_size']  = '8048';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config); // Load konfigurasi uploadnya
            if (!$this->upload->do_upload('gambar')) {
                $this->session->set_flashdata('messageimg', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Gambar About Gagal di Ubah.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                  </div>');
                redirect('admin/website/about');
            } else {
                $gambar = $this->upload->data('file_name');
            }
        }
        $g =  $this->db->get('about')->row_array();
        //hapus gambar di path
        unlink("./assets/img/" . $g['img']);

        $this->db->set('img', $gambar);
        $this->db->where('id', $id);
        $this->db->update('about');
        $this->session->set_flashdata('messageimg', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Gambar baru berhasil diubah.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/website/about');
    }

    public function terms()
    {
        $id    = $this->input->post('id');

        $data = [
            'terms' => $this->input->post('terms', false),
        ];
        $this->db->where('id', $id);
        $this->db->update('home', $data);
        $this->session->set_flashdata('messageterms', '<div class="alert alert-success alert-dismissible fade show" role="alert">
           <strong>Success!</strong> Syarat & ketentuan website berhasil diupdate!
           <button type="button" class="close" data-dismiss="alert" aria-label="Close">
           <span aria-hidden="true">&times;</span>
         </button>
          </div>');
        redirect('admin/website/about');
    }
    
}