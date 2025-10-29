<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
    }

    public function popup()
    {
        $data['menu'] = 'home';
        $data['title'] = 'PopUp';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();

        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }

        $data['home'] =  $this->db->get('home')->result_array();
        $data['img'] =  $this->db->get('home')->row_array();

        $this->form_validation->set_rules('judul', 'Judul', 'required');
        $this->form_validation->set_rules('isi', 'Isi', 'required');
        $this->form_validation->set_rules('tombol', 'Tombol', 'required');
        $this->form_validation->set_rules('link', 'Link', 'required');

        $id = $this->input->post('id');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('website/popup', $data);
        } else {
            $data = [
                'judul' => $this->input->post('judul'),
                'isi' => $this->input->post('isi', false),
                'tombol' => $this->input->post('tombol'),
                'link' => $this->input->post('link'),
                'status' => $this->input->post('status'),
            ];

            $this->db->where('id', $id);
            $this->db->update('home', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
           Update data PopUp berhasil!
           <button type="button" class="close" data-dismiss="alert" aria-label="Close">
           <span aria-hidden="true">&times;</span>
         </button>
          </div>');
            redirect('admin/home/popup');
        }
    }

    public function slider()
    {
        $data['menu'] = 'home';
        $data['title'] = 'Data Slider';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();

        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }

        $data['slider'] =  $this->db->get('tbl_slider')->result_array();

        $this->form_validation->set_rules('nama', 'Nama', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('website/slider', $data);
        } else {
            if($this->input->post('type') == 'tambah'){
                $img        = $_FILES['gambar'];
                $nama     = $this->input->post('nama');

                $config['upload_path'] = './assets/img/slider/';
                $config['allowed_types'] = 'jpg|png|jpeg';
                $config['max_size']  = '8048';
                $config['encrypt_name'] = TRUE;

                $this->load->library('upload', $config); // Load konfigurasi uploadnya
                if (!$this->upload->do_upload('gambar')) {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Gambar Gagal di Upload.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
                    redirect('admin/home/slider');
                } else {
                    $gambar = $this->upload->data('file_name');

                    $data = [
                        'nama' => $nama,
                        'img_slider' => $gambar,
                        'tgl' => date('Y-m-d'),
                        'peng_id' => $data['user']['id'],
                    ];
                }
                
                $this->db->insert('tbl_slider', $data);
                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Slider <strong>' . $nama . '</strong> berhasil ditambahkan.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');

            } elseif ($this->input->post('type') == 'edit') {
                $id     = $this->input->post('id');
                $img        = $_FILES['gambar'];
                $nama     = $this->input->post('nama');

                if ($img['name'] == '') {
                    $data = [
                        'nama' => $nama,
                    ];
                } else {
                    $config['upload_path'] = './assets/img/slider/';
                    $config['allowed_types'] = 'jpg|png|jpeg';
                    $config['max_size']  = '8048';
                    $config['encrypt_name'] = TRUE;

                    $this->load->library('upload', $config); // Load konfigurasi uploadnya
                    if (!$this->upload->do_upload('gambar')) {
                        $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Gambar Gagal di Upload.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>');
                        redirect('admin/home/slider');
                    } else {
                        $this->db->where('id', $id);
                        $g =  $this->db->get('tbl_slider')->row_array();
                        unlink("./assets/img/slider/" . $g['img_slider']);
                        $gambar = $this->upload->data('file_name');

                        $data = [
                            'nama' => $nama,
                            'img_slider' => $gambar,
                            'tgl' => date('Y-m-d'),
                            'peng_id' => $data['user']['id'],
                        ];
                    }
                }

                $this->db->where('id', $id);
                $this->db->update('tbl_slider', $data);
                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Slider <strong>' . $nama . '</strong> berhasil update.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            }

            redirect('admin/home/slider');
        }
    }

    public function tagline()
    {

        $data['menu'] = 'home';
        $data['title'] = 'Tagline';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();

        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }

        $data['tagline'] =  $this->db->get('tbl_tagline')->result_array();

        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('website/tagline', $data);
        } else {
            if($this->input->post('type') == "tambah"){
                $img        = $_FILES['gambar'];
                $nama     = $this->input->post('nama');
                $deskripsi     = $this->input->post('deskripsi');

                $config['upload_path'] = './assets/img/tagline/';
                $config['allowed_types'] = 'jpg|png|jpeg';
                $config['max_size']  = '8048';
                $config['encrypt_name'] = TRUE;

                $this->load->library('upload', $config); // Load konfigurasi uploadnya
                if (!$this->upload->do_upload('gambar')) {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Gambar Gagal di Upload.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
                    redirect('admin/home/tagline');
                } else {
                    $gambar = $this->upload->data('file_name');

                    $data = [
                        'nama' => $nama,
                        'deskripsi' => $deskripsi,
                        'img' => $gambar
                    ];
                }
                $this->db->insert('tbl_tagline', $data);
                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Tagline <strong>' . $nama . '</strong> berhasil di tambahkan.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            } elseif($this->input->post('type') == "update"){
                $id     = $this->input->post('id');
                $img        = $_FILES['gambar'];
                $nama     = $this->input->post('nama');
                $deskripsi     = $this->input->post('deskripsi');

                if ($img['name'] == '') {

                    $data = [
                        'nama' => $nama,
                        'deskripsi' => $deskripsi
                    ];
                } else {
                    $config['upload_path'] = './assets/img/tagline/';
                    $config['allowed_types'] = 'jpg|png|jpeg';
                    $config['max_size']  = '8048';
                    $config['encrypt_name'] = TRUE;

                    $this->load->library('upload', $config); // Load konfigurasi uploadnya
                    if (!$this->upload->do_upload('gambar')) {
                        $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Gambar Gagal di Upload.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>');
                        redirect('admin/home/tagline');
                    } else {
                        $this->db->where('id', $id);
                        $g =  $this->db->get('tbl_tagline')->row_array();
                        unlink("./assets/img/tagline/" . $g['img']);
                        $gambar = $this->upload->data('file_name');

                        $data = [
                            'nama' => $nama,
                            'deskripsi' => $deskripsi,
                            'img' => $gambar
                        ];
                    }
                }

                $this->db->where('id', $id);
                $this->db->update('tbl_tagline', $data);
                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Tagline <strong>' . $nama . '</strong> berhasil di update.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            }
            redirect('admin/home/tagline');
        }
    }

    public function ciri_khas()
    {
        $data['menu'] = 'home';
        $data['title'] = 'Ciri Khas Sekolah';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();
        
        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }

        $data['data'] =  $this->db->get('ciri_khas')->result_array();
        $data['img'] =  $this->db->get('home')->row_array();

        $this->form_validation->set_rules('isi', 'Ciri Khas', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('website/ciri_khas', $data);
        } else {
            $data = [
                'isi' => $this->input->post('isi'),
                'tgl' => date('Y-m-d'),
            ];
            $this->db->insert('ciri_khas', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
           Tambah list data ciri khas berhasil!
           <button type="button" class="close" data-dismiss="alert" aria-label="Close">
           <span aria-hidden="true">&times;</span>
         </button>
          </div>');
            redirect('admin/home/ciri_khas');
        }
    }

    public function gambar_utama()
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
                redirect('admin/home/utama');
            } else {
                $gambar = $this->upload->data('file_name');
            }
        }
        $g =  $this->db->get('home')->row_array();
        //hapus gambar di path
        unlink("./assets/img/" . $g['img']);
        $data = [
            'img' => $gambar
        ];

        $this->db->update('home', $data);
        $this->session->set_flashdata('messageimg', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Gambar baru berhasil diubah.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/home/utama');
    }

    
    public function update_ciri_khas()
    {
        $id    = $this->input->post('id');

        $this->db->set('isi', $this->input->post('isi'));
        $this->db->where('id', $id);
        $this->db->update('ciri_khas');
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
           <strong>Success!</strong> Data ciri khas berhasil diupdate!
           <button type="button" class="close" data-dismiss="alert" aria-label="Close">
           <span aria-hidden="true">&times;</span>
         </button>
          </div>');
        redirect('admin/home/ciri_khas');
    }

    public function gambar_ciri_khas()
    {
        $gambar        = $_FILES['gambar'];

        if ($gambar = '') {
        } else {
            $config['upload_path'] = './assets/img/';
            $config['allowed_types'] = 'jpg|png|jpeg';
            $config['max_size']  = '8048';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config); // Load konfigurasi uploadnya
            if (!$this->upload->do_upload('gambar')) {
                $this->session->set_flashdata('messageimg', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Gambar Gagal di Ubah.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                  </div>');
                redirect('admin/home/ciri_khas');
            } else {
                $gambar = $this->upload->data('file_name');
            }
        }
        $g =  $this->db->get('home')->row_array();
        //hapus gambar di path
        unlink("./assets/img/" . $g['img_ciri_khas']);
        $data = [
            'img_ciri_khas' => $gambar
        ];
        $this->db->where('id', '1');
        $this->db->update('home', $data);
        $this->session->set_flashdata('messageimg', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Gambar baru berhasil diubah.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/home/ciri_khas');
    }

    public function hapus_ciri_khas()
    {
        $id = $this->input->get('id');
        $this->db->delete('ciri_khas', ['id' => $id]);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data ciri khas berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/home/ciri_khas');
    }

    public function hapus_tagline()
    {
        $id = $this->input->get('id');
        $g =  $this->db->get_where('tbl_tagline', ['id' => $id])->row_array();
        unlink("./assets/img/tagline/" . $g['img']);
        $this->db->delete('tbl_tagline', ['id' => $id]);

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data tagline berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/home/tagline');
    }

    public function hapus_slider()
    {
        $id = $this->input->get('id');
        $g =  $this->db->get_where('tbl_slider', ['id' => $id])->row_array();
        unlink("./assets/img/slider/" . $g['img_slider']);
        $this->db->delete('tbl_slider', ['id' => $id]);

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Slider berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/home/slider');
    }

}