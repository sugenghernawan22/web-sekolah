<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Settings extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
    }

    public function index()
    {
        $data['menu'] = 'website';
        $data['title'] = 'Setting Website';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();
        
        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }

        $data['website'] =  $this->db->get('website')->result_array();

        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required');

        
        if ($this->form_validation->run() == false) {
            $this->template->load_admin('website/website', $data);
        } else {
            $id = $this->input->post('id');
            $data = [
                'nama' => $this->input->post('nama'),
                'deskripsi' => $this->input->post('deskripsi'),
                'alamat' => $this->input->post('alamat'),
                'kab' => $this->input->post('kab'),
                'email' => $this->input->post('email'),
                'telp' => $this->input->post('no_telp')
            ];

            $this->db->where('id', $id);
            $this->db->update('website', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong>  Update data website berhasil!
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
            </div>');
            redirect('admin/website/settings');
        }
    }


    public function maps()
    {
        $data['user'] = sess_user_admin();
        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }
      
        $id    = $this->input->post('id');
        $data = [
            'maps' => $this->input->post('maps', false),
        ];

        $this->db->where('id', $id);
        $this->db->update('website', $data);
        $this->session->set_flashdata('messageMaps', '<div class="alert alert-success alert-dismissible fade show" role="alert">
        Update data Maps website berhasil!
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
        </div>');
        redirect('admin/website/settings');
    }

    

    public function Logo()
    {
        $id = $this->input->post('id');
        $gambar        = $_FILES['gambar'];

        if ($gambar = '') {
        } else {
            $config['upload_path'] = './assets/img/';
            $config['allowed_types'] = 'jpg|png|jpeg';
            $config['max_size']  = '8048';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config); // Load konfigurasi uploadnya
            if (!$this->upload->do_upload('gambar')) {
                $this->session->set_flashdata('messagelogo', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Logo Header gagal diubah.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                  </div>');
                redirect('admin/website/settings');
            } else {
                $gambar = $this->upload->data('file_name');
            }
        }
        $g =  $this->db->get('website')->row_array();
        //hapus gambar di path
        unlink("./assets/img/" . $g['logo']);
        $data = [
            'logo' => $gambar
        ];

        $this->db->where('id', $id);
        $this->db->update('website', $data);
        $this->session->set_flashdata('messagelogo', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Logo Header baru berhasil diubah.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/website/settings');
    }

    public function status_logo()
    {
        $st = $this->input->post('status');
        $id = $this->input->post('id');  
        if ($st == 'on' || $st == 'off') {
            $this->db->set('status_logo', $st);
            $this->db->where('id', $id);
            $this->db->update('website');

            $this->session->set_flashdata('messagelogo', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Status Logo berhasil diupdate.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>');
        } else {
            $this->session->set_flashdata('messagelogo', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Status Logo tidak valid.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>');
        }
        redirect('admin/website/settings');
    }


    public function LogoFav()
    {
        $id = $this->input->post('id');
        $gambar = $_FILES['fav'];

        if ($gambar = '') {
        } else {
            $config['upload_path'] = './assets/img/';
            $config['allowed_types'] = 'jpg|png|ico|jpeg';
            $config['max_size']  = '8048';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config); // Load konfigurasi uploadnya
            if (!$this->upload->do_upload('fav')) {
                $this->session->set_flashdata('messagelogo', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Logo Favicon gagal diubah.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                  </div>');
                redirect('admin/website/settings');
            } else {
                $gambar = $this->upload->data('file_name');
            }
        }
        $g =  $this->db->get('website')->row_array();
        //hapus gambar di path
        unlink("./assets/img/" . $g['fav']);
        $data = [
            'fav' => $gambar
        ];

        $this->db->where('id', $id);
        $this->db->update('website', $data);
        $this->session->set_flashdata('messagelogo', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Logo Favicon baru berhasil diubah.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/website/settings');
    }

    public function imgUser()
    {
        $id = $this->input->post('id');
        $gambar = $_FILES['imgUser'];

        if ($gambar = '') {
        } else {
            $config['upload_path'] = './assets/img/';
            $config['allowed_types'] = 'jpg|png|ico|jpeg';
            $config['max_size']  = '8048';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config); // Load konfigurasi uploadnya
            if (!$this->upload->do_upload('imgUser')) {
                $this->session->set_flashdata('messagelogo', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Gambar login user gagal diubah.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                  </div>');
                redirect('admin/website/settings');
            } else {
                $gambar = $this->upload->data('file_name');
            }
        }
        $g =  $this->db->get('website')->row_array();
        //hapus gambar di path
        unlink("./assets/img/" . $g['img_login']);
        $data = [
            'img_login' => $gambar
        ];

        $this->db->where('id', $id);
        $this->db->update('website', $data);
        $this->session->set_flashdata('messagelogo', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Gambar login user baru berhasil diubah.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/website/settings');
    }

    public function imgAdmin()
    {
        $id = $this->input->post('id');
        $gambar = $_FILES['imgAdmin'];

        if ($gambar = '') {
        } else {
            $config['upload_path'] = './assets/img/';
            $config['allowed_types'] = 'jpg|png|ico|jpeg';
            $config['max_size']  = '8048';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config); // Load konfigurasi uploadnya
            if (!$this->upload->do_upload('imgAdmin')) {
                $this->session->set_flashdata('messagelogo', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Gambar login admin gagal diubah.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                  </div>');
                redirect('admin/website/settings');
            } else {
                $gambar = $this->upload->data('file_name');
            }
        }
        $g =  $this->db->get('website')->row_array();
        //hapus gambar di path
        unlink("./assets/img/" . $g['img_login_admin']);
        $data = [
            'img_login_admin' => $gambar
        ];

        $this->db->where('id', $id);
        $this->db->update('website', $data);
        $this->session->set_flashdata('messagelogo', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Gambar login admin baru berhasil diubah.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/website/settings');
    }

    public function link_sosmed()
    {
        $id    = $this->input->post('id');

        $data = [
            'link_fb' => $this->input->post('link_fb'),
            'link_ig' => $this->input->post('link_ig'),
            'link_tt' => $this->input->post('link_tt'),
            'link_wa' => $this->input->post('link_wa', false),
            'link_yt' => $this->input->post('link_yt'),
        ];
        $this->db->where('id', $id);
        $this->db->update('website', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
           <strong>Success!</strong>  Data link sosmed website berhasil diupdate!
           <button type="button" class="close" data-dismiss="alert" aria-label="Close">
           <span aria-hidden="true">&times;</span>
         </button>
          </div>');
        redirect('admin/website/settings');
    }


    public function tema()
    {
        $id    = $this->input->post('id');

        $data = [
            'color' => $this->input->post('color'),
            'hover' => $this->input->post('hover'),
        ];
        $this->db->where('id', $id);
        $this->db->update('website', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
           <strong>Success!</strong> Tema website berhasil diupdate!
           <button type="button" class="close" data-dismiss="alert" aria-label="Close">
           <span aria-hidden="true">&times;</span>
         </button>
          </div>');
        redirect('admin/website/settings');
    }

}