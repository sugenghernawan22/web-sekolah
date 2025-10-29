<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Setting_akun extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
        $this->load->model('Main_model');
    }

    public function index()
    {
        $data['menu'] = 'menu-5';
        $data['title'] = 'Setting Akun';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|max_length[15]', [
            'max_length' => 'Kolom Nama Lengkap tidak boleh lebih dari 15 karakter.'
        ]);

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('setting', $data);
        } else {
            $id = $this->input->post('id');
            $email = $this->input->post('email');
            $cek_email = $this->db->get_where('pegawai', ['id !=' => $id, 'email' => $email])->row();

            if($cek_email){
                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> Email sudah di gunakan!
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>');
                redirect('admin/setting_akun');
            }

            $edit = [
                'email' => $this->security->xss_clean($email),
                'nama' => $this->security->xss_clean($this->input->post('nama')),
                'alamat' => $this->security->xss_clean($this->input->post('alamat')),
                'telp' => $this->security->xss_clean($this->input->post('no_hp'))
            ];

            $this->db->where('id', $id);
            $this->db->update('pegawai', $edit);

            $cek = $this->db->get_where('pegawai', ['id' => $id, 'email' => $email])->row();
            if($cek){
                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Akun kamu berhasil di Update!
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>');
                redirect('admin/setting_akun');
            }else{
                $this->session->unset_userdata('email');
                $this->session->unset_userdata('role_id');
                delete_cookie('remember_me_admin');

                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Email berhasil di Update, Silahkan login dengan email baru!
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>');
                redirect('auth/admin');
            }
        }
    }

    
    public function edit_pass()
    {
        $data['menu'] = 'menu-5';
        $data['title'] = 'Setting Akun';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        $this->form_validation->set_rules('old_password', 'Password Lama', 'required|trim');
        $this->form_validation->set_rules('password1', 'Password Baru', 'required|trim|min_length[3]|matches[password2]', [
            'matches' => 'Password tidak sama!', 'min_length' => 'Password terlalu pendek'
        ]);
        $this->form_validation->set_rules('password2', 'Konfirmasi Password Baru', 'required|trim|min_length[3]|matches[password1]', [
            'matches' => 'Password tidak sama!', 'min_length' => 'Password terlalu pendek'
        ]);
        if ($this->form_validation->run() == false) {
            $this->template->load_admin('setting', $data);
        } else {
            $old_password = $this->input->post('old_password');
            $new_password = $this->input->post('password1');
            if (!password_verify($old_password, $data['user']['password'])) {
                $this->session->set_flashdata('messagepp', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                Password lama salah!
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        </div>');
                redirect('admin/setting_akun');
            } else {
                if ($old_password == $new_password) {
                    $this->session->set_flashdata('messagepp', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Password baru tidak boleh sama dengan Password saat ini!
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        </div>');
                    redirect('admin/setting_akun');
                } else {
                    // password sudah ok
                    $password_hash = password_hash($new_password, PASSWORD_DEFAULT);

                    $this->db->set('password', $password_hash);
                    $this->db->where('email', $this->session->userdata('email'));
                    $this->db->update('pegawai');

                    $this->session->set_flashdata('messagepp', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        Password berhasil di ubah!.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        </div>');
                    redirect('admin/setting_akun');
                }
            }
        }
    }

}
