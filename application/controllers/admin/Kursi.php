<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kursi extends CI_Controller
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
        $data['title'] = 'Data Kursi';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();

        $params = [];
        if ($data['user']['role_id'] == '4') {
            $id_peng = $data['user']['id'];
            $data_kelas = $this->db->get_where('kelas_pengajar', ['id_peng' => $id_peng])->result_array();
            $params['id_kelas'] = array_column($data_kelas,"id_kelas");
        }
        $data['kursi'] =  $this->Main_model->get_kursi($params);
        $data['pendidikan'] = $this->db->get("data_pendidikan")->result_array();

        $this->form_validation->set_rules('kursi', 'Kursi', 'required');
        $this->form_validation->set_rules('tipe', 'Kursi', 'required');
        $this->form_validation->set_rules('kelas', 'Kelas', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('data/kursi', $data);
        } else {

            $kelas = $this->input->post('kelas');
            $nama = $this->input->post('kursi');

            $cek_kelas = $this->db->get_where('data_kelas', ['id' => $kelas])->row_array();

            $cek = $this->db->get_where('data_kursi', ['nama' => $nama, 'id_kelas' => $kelas])->row_array();

            if ($cek['nama']) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Data Kursi <strong>' . $nama . '</strong> di kelas <strong>' . $cek_kelas['nama'] . '</strong> sudah ada.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
                redirect('admin/kursi');
            } else {
                $data = [
                    'nama' => $nama,
                    'tipe' => $this->input->post('tipe'),
                    'id_kelas' => $kelas
                ];

                $this->db->insert('data_kursi', $data);
                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data Kursi <strong>' . $nama . '</strong> di kelas <strong>' . $cek_kelas['nama'] . '</strong> berhasil ditambahkan.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
                redirect('admin/kursi');
            }
        }
    }

    public function tambah_kursi()
    {
        $id_kelas = $this->input->get('id');
        $this->form_validation->set_rules('kursi', 'Kursi', 'required');
        $this->form_validation->set_rules('tipe', 'Kursi', 'required');

        $nama = $this->input->post('kursi');

        $cek_kelas = $this->db->get_where('data_kelas', ['id' => $id_kelas])->row_array();

        $cek = $this->db->get_where('data_kursi', ['nama' => $nama, 'id_kelas' => $id_kelas])->row_array();

        if ($cek['nama']) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Data Kursi <strong>' . $nama . '</strong> di kelas <strong>' . $cek_kelas['nama'] . '</strong> sudah ada.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/kelas/view_kelas?id=' . $id_kelas);
        } else {
            $data = [
                'nama'     => $nama,
                'tipe'     => $this->input->post('tipe'),
                'id_kelas' => $id_kelas
            ];

            $this->db->insert('data_kursi', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data Kursi <strong>' . $nama . '</strong> di kelas <strong>' . $cek_kelas['nama'] . '</strong> berhasil ditambahkan.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/kelas/view_kelas?id=' . $id_kelas);
        }
    }

    public function update_data_kursi()
    {
        $id     = $this->input->post('id');
        $nama   = $this->input->post('kursi');
        $kelas = $this->input->post('kelas');

        $cek_kelas = $this->db->get_where('data_kelas', ['id' => $kelas])->row_array();
        $cek = $this->db->get_where('data_kursi', ['nama' => $nama, 'id_kelas' => $kelas])->row_array();

        if ($cek['nama']) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Data Kursi <strong>' . $nama . '</strong> di kelas <strong>' . $cek_kelas['nama'] . '</strong> sudah ada.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
            redirect('admin/kursi');
        } else {
            $data = [
                'nama' => $nama,
                'tipe' => $this->input->post('tipe'),
                'id_kelas'  => $kelas
            ];
            $this->db->where('id', $id);
            $this->db->update('data_kursi', $data);

            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data Kursi <strong>' . $nama . '</strong> di kelas <strong>' . $cek_kelas['nama'] . '</strong> berhasil diupdate.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                    </div>');
            redirect('admin/kursi');
        }
    }

    public function tambah_isi_kursi()
    {
        $id     = $this->input->post('id');
        $id_kelas   = $this->input->post('id_kelas');
        $page   = $this->input->post('page');
        $id_siswa   = $this->input->post('siswa');

        $cek = $this->db->get_where('data_kursi', ['id_siswa' => $id_siswa])->row();
        $sis = $this->db->get_where('siswa', ['id' => $id_siswa])->row_array();

        if ($cek) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            siswa <strong>' . $sis['nama'] . '</strong> sudah mempunyai kursi.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');

            if ($page == 'admin') {
                redirect('admin/kursi');
            }else{
                redirect('admin/kelas/view_kelas?id=' . $id_kelas);
            }
        } else {

            $this->db->set('id_siswa', $id_siswa);
            $this->db->where('id', $id);
            $this->db->update('data_kursi');

            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        siswa <strong>' . $sis['nama'] . '</strong> berhasil ditambahkan.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>');
      
            if ($page == 'admin') {
                redirect('admin/kursi');
            }else{
                redirect('admin/kelas/view_kelas?id=' . $id_kelas);
            }
        }
    }


    public function update_isi_kursi()
    {
        $id     = $this->input->post('id');
        $id_kelas = $this->input->post('id_kelas');
        $sis   = $this->input->post('siswa');
        $page   = $this->input->post('page');

        $cek = $this->db->get_where('data_kursi', ['id_siswa' => $sis])->row();
        $siswa = $this->db->get_where('siswa', ['id' => $sis])->row_array();

        if ($cek) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    siswa <strong>' . $siswa['nama'] . '</strong> sudah punya kursi.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            if ($page == 'admin') {
                redirect('admin/kursi');
            }else{
                redirect('admin/kelas/view_kelas?id=' . $id_kelas);
            }

        } else {
            $this->db->set('id_siswa', $sis);
            $this->db->where('id', $id);
            $this->db->update('data_kursi');

            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Isi kursi dengan nama <strong>' . $siswa['nama'] . '</strong> berhasil diubah.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>');
                if ($page == 'admin') {
                    redirect('admin/kursi');
                }else{
                    redirect('admin/kelas/view_kelas?id=' . $id_kelas);
                }
        }
    }


    public function kosongkan_kursi()
    {
        $id     = $this->input->post('id');
        $page = $this->input->post('page');
        $dk = $this->db->get_where('data_kursi', ['id' => $id])->row();

        $this->db->set('id_siswa', '');
        $this->db->where('id', $id);
        $this->db->update('data_kursi');

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Isi kursi berhasil di kosongkan.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>');
        if ($page == 'admin') {
            redirect('admin/kursi');
        }else{
            redirect('admin/kelas/view_kelas?id=' . $dk->id_kelas);
        }
    }

    public function hapus_kursi()
    {
        $id = $this->input->get('id');
        $id_kelas = $this->input->get('id_kelas');
        $page = $this->input->get('page');

        $this->db->delete('data_kursi', ['id' => $id]);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Kursi berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
            if ($page == 'admin') {
                redirect('admin/kursi');
            }else{
                redirect('admin/kelas/view_kelas?id=' . $id_kelas);
            }
    }

}