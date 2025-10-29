<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pegawai extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
        $this->load->model('Main_model');
    }
    
    public function index()
    {
        $data['menu'] = 'menu-9';
        $data['title'] = 'Data Pegawai';
        $data['user'] = sess_user_admin();

        if ($data['user']['role_id'] !== '1' && $data['user']['role_id'] !== '3') {
            redirect('admin/dashboard');
        }

        $data['web'] =  $this->db->get('website')->row_array();

        $data['pegawai'] = $this->db->where('role_id !=', 1)->where('role_id !=', $data['user']['role_id'])->get('pegawai')->result_array();

        $data['pendidikan'] = $this->db->get("data_pendidikan")->result_array();
        $data['divisi'] = $this->db->get("data_divisi")->result_array();

        $data['prov'] = $this->db->order_by('nama', 'asc')->get('provinsi')->result_array();
        $data['kab'] = $this->db->get('kabupaten')->result_array();

        $this->form_validation->set_rules('nip', 'NIP Pegawai', 'required');
        $this->form_validation->set_rules('nama', 'Nama Pegawai', 'required');
        $this->form_validation->set_rules('email', 'Email Pegawai', 'required');
        $this->form_validation->set_rules('password', 'Pasword Pegawai', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat Pegawai', 'required');
        $this->form_validation->set_rules('telp', 'Nomor Hp', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('pegawai/pegawai', $data);
        } else {
            $tgl = date('Y-m-d');
            $nama = $this->input->post('nama');
            $data = [
                'id_fingerprint' => $this->input->post('id_fp'),
                'nip' => $this->input->post('nip'),
                'nama' => $nama,
                'email' => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'alamat' => $this->input->post('alamat'),
                'telp' => $this->input->post('telp'),
                'id_divisi' => $this->input->post('divisi'),
                'intensif' => $this->input->post('intensif'),
                'jam_mengajar' => $this->input->post('jam_mengajar'),
                'nominal_jam' => $this->input->post('nominal_jam'),
                'bpjs' => $this->input->post('bpjs'),
                'koperasi' => $this->input->post('koperasi'),
                'simpanan' => $this->input->post('simpanan'),
                'tabungan' => $this->input->post('tabungan'),
                'id_kelas' => $this->input->post('kelas'),
                'role_id' => $this->input->post('level'),
                'status' => '1',
                'date_created' => $tgl
            ];

            $this->db->insert('pegawai', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data pegawai <strong>' . $nama . '</strong> berhasil ditambahkan!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/pegawai');
        }
    }


    public function tambah_pegawai()
    {
        $data['menu'] = 'menu-9';
        $data['title'] = 'Tambah Pegawai';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        if ($data['user']['role_id'] !== '1' && $data['user']['role_id'] !== '3') {
            redirect('admin/dashboard');
        }
        
        $data['divisi'] = $this->db->get('data_divisi')->result_array();

        $this->form_validation->set_rules('nik', 'NIK', 'required|is_unique[pegawai.nik]', [
            'is_unique' => 'NIK ini sudah terdaftar!',
            'required' => 'NIK tidak boleh kosong!'
        ]);

        $this->form_validation->set_rules('nip', 'NIPY', 'required|is_unique[pegawai.nip]', [
            'is_unique' => 'NIP ini sudah terdaftar!',
            'required' => 'NIP tidak boleh kosong!'
        ]);

        $this->form_validation->set_rules('nuptk', 'NUPTK', 'required|is_unique[pegawai.nuptk]', [
            'is_unique' => 'NUPTK ini sudah terdaftar!',
            'required' => 'NUPTK tidak boleh kosong!'
        ]);

        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[pegawai.email]', [
            'is_unique' => 'Email ini sudah terdaftar!',
            'required' => 'Email tidak boleh kosong!'
        ]);

        $this->form_validation->set_rules('jk', 'Jenis Kelamin', 'required');
        $this->form_validation->set_rules('tempat', 'Tempat', 'required');
        $this->form_validation->set_rules('ttl', 'Tanggal Lahir', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('pegawai/tambah_pegawai', $data);
        } else {

            $tgl = date('Y-m-d');
            $nama = $this->input->post('nama');
            $kode_reff = strtoupper(random_string('alnum', 7));
            $data = [
                'id_fingerprint' => $this->input->post('id_fp'),
                'nik' => $this->input->post('nik'),
                'nip' => $this->input->post('nip'),
                'nama' => $nama,
                'jk' => $this->input->post('jk'),
                'tempat' => $this->input->post('tempat'),
                'email' => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'ttl' => $this->input->post('ttl'),
                'telp' => $this->input->post('no_telp'),
                'gol_darah' => $this->input->post('gol_darah'),
                'nama_ibu' => $this->input->post('nama_ibu'),
                'sertifikasi' => $this->input->post('sertifikasi'),
                'tmt' => $this->input->post('tmt'),
                'pend' => $this->input->post('pend'),
                'satuan_pend' => $this->input->post('satuan_pend'),
                'study' => $this->input->post('study'),
                'thn_lulus' => $this->input->post('thn_lulus'),
                'alamat' => $this->input->post('alamat'),
                'id_divisi' => $this->input->post('divisi'),
                'intensif' => $this->input->post('intensif'),
                'jam_mengajar' => $this->input->post('jam_mengajar'),
                'nominal_jam' => $this->input->post('nominal_jam'),
                'bpjs' => $this->input->post('bpjs'),
                'koperasi' => $this->input->post('koperasi'),
                'simpanan' => $this->input->post('simpanan'),
                'tabungan' => $this->input->post('tabungan'),
                'kode_reff' => $$kode_reff,
                'role_id' => $this->input->post('level'),
                'status' => 1,
                'date_created' => $tgl,
            ];

            $this->db->insert('pegawai', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Pegawai <strong>' . $nama . '</strong> berhasil ditambahkan!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/pegawai');
        }
    }


    public function update_pegawai()
    {
        $id      = $this->input->get('id');

        $data['menu'] = 'menu-9';
        $data['title'] = 'Update Pegawai';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        if ($data['user']['role_id'] !== '1' && $data['user']['role_id'] !== '3') {
            redirect('admin/dashboard');
        }

        $data['pegawai'] =  $this->db->get_where('pegawai', ['id' => $id])->row_array();

        if(!$data['pegawai']){
            redirect('admin/pegawai');
        }

        $data['divisi'] =  $this->db->get('data_divisi')->result_array();

        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('pegawai/edit_pegawai', $data);
        } else {
              $nama = $this->input->post('nama');
            $data = [
                'id_fingerprint' => $this->input->post('id_fp'),
                'nik' => $this->input->post('nik'),
                'nip' => $this->input->post('nip'),
                'nama' => $nama,
                'jk' => $this->input->post('jk'),
                'tempat' => $this->input->post('tempat'),
                'email' => $this->input->post('email'),
                'ttl' => $this->input->post('ttl'),
                'telp' => $this->input->post('no_telp'),
                'gol_darah' => $this->input->post('gol_darah'),
                'nama_ibu' => $this->input->post('nama_ibu'),
                'sertifikasi' => $this->input->post('sertifikasi'),
                'tmt' => $this->input->post('tmt'),
                'pend' => $this->input->post('pend'),
                'satuan_pend' => $this->input->post('satuan_pend'),
                'study' => $this->input->post('study'),
                'thn_lulus' => $this->input->post('thn_lulus'),
                'alamat' => $this->input->post('alamat'),
                'id_divisi' => $this->input->post('divisi'),
                'intensif' => $this->input->post('intensif'),
                'jam_mengajar' => $this->input->post('jam_mengajar'),
                'nominal_jam' => $this->input->post('nominal_jam'),
                'bpjs' => $this->input->post('bpjs'),
                'koperasi' => $this->input->post('koperasi'),
                'simpanan' => $this->input->post('simpanan'),
                'tabungan' => $this->input->post('tabungan'),
                'kode_reff' => $this->input->post('reff'),
                'role_id' => $this->input->post('level'),
                'status' => $this->input->post('status')
            ];

            $this->db->where('id', $id);
            $this->db->update('pegawai', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data pegawai <strong>' . $nama . '</strong> berhasil diupdate.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                    </div>');
            redirect('admin/pegawai/update_pegawai?id=' . $id . '');
        }
    }

    public function kelas_pengajar()
    {
        $id_peng = $this->input->post('id_peng');
        $kelas = $this->input->post('kelas');

        $cek_kelas = $this->db->get_where('kelas_pengajar', ['id_kelas' => $kelas])->row_array();
        if ($cek_kelas['id_peng'] == $id_peng) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                     kelas sudah ada.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/pegawai');
        } else {
            $data = [
                'id_peng' => $id_peng,
                'id_kelas' => $kelas,
                'id_jurus' => $this->input->post('jurusan'),
            ];
            $this->db->insert('kelas_pengajar', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Kelas berhasil ditambahkan.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
            redirect('admin/pegawai');
        }
    }

    
    public function withdraw()
    {
        $id = $this->input->post('id');
        $jumlah = $this->input->post('jumlah');
        $get_staff = $this->db->get_where('pegawai', ['id' => $id])->row_array();
        if($jumlah > $get_staff['jumlah_reff']){
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            Jumlah point referral tidak cukup untuk di Withdraw
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
            </div>');
            redirect('admin/pegawai');
        }
        $total = $get_staff['jumlah_reff'] - $jumlah;
        
        $this->db->set('jumlah_reff', $total);
        $this->db->where('id', $id);
        $this->db->update('pegawai');
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Withdraw point referral berhasil.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>');
        redirect('admin/pegawai');
    }

    

    public function password_pegawai()
    {
        $id    = $this->input->post('id');
        $psswrd = $this->input->post('password');

        $this->db->set('password', password_hash($psswrd, PASSWORD_DEFAULT));
        $this->db->where('id', $id);
        $this->db->update('pegawai');
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Password <strong>Pegawai</strong> berhasil di Update.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/pegawai/update_pegawai?id=' . $id);
    }


    public function hapus_pegawai()
    {
        $id = $this->input->get('id');
        $this->db->delete('pegawai', ['id' => $id]);
        $this->db->delete('absen_pegawai', ['id_peng' => $id]);
        $this->db->delete('acara', ['id_peng' => $id]);
        $this->db->delete('balas_konseling', ['id_peng' => $id]);
        $this->db->delete('data_cicilan', ['id_peng' => $id]);
        $this->db->delete('gallery', ['id_peng' => $id]);
        $this->db->delete('konseling', ['id_peng' => $id]);
        $this->db->delete('penggajian', ['id_peng' => $id]);

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Pegawai berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');

        redirect('admin/pegawai');
    }

    public function hapus_kelas_pengajar()
    {
        $id = $this->input->get('id');
        $this->db->delete('kelas_pengajar', array('id' => $id));
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data kelas berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/pegawai');
    }

}