<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ppdb extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
        $this->load->model(['Student_model']);
    }

    public function index()
    {
        $data['menu'] = 'ppdb';
        $data['title'] = 'Daftar PPDB';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        $this->db->order_by('id', 'DESC');
        $data['siswa'] = $this->Student_model->get_ppdb([NULL]);

        $this->template->load_admin('ppdb/ppdb', $data);
    }

    
    public function edit_ppdb()
    {
        $id = $this->input->get('id'); 
        $data['menu'] = 'ppdb';
        $data['title'] = 'Kelola PPDB';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        $data['prov'] = $this->db->order_by('nama', 'asc')->get('provinsi')->result_array();
        $data['siswa'] = $this->Student_model->get_ppdb(['id' => $id]);

        $data['pembayaran'] = $this->db->get_where('data_pembayaran', ['jenis' => 'PPDB'])->result_array();

        $data['staff'] = $this->db->get_where('pegawai', ['id' => $data['siswa']['staff_konfirmasi']])->row_array();

        if(!$data['siswa']){
            redirect('admin/ppdb');
        }

        $data['pendidikan'] = $this->db->get('data_pendidikan')->result_array();
        $data['jurusan'] = $this->db->get('data_jurusan')->result_array();
        $data['kelas'] = $this->db->get_where('data_kelas', ['id_pend' => $data['siswa']['id_pend']])->result_array();

        $this->form_validation->set_rules('email', 'Email', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('ppdb/edit_ppdb', $data);
        } else {
            $id = $this->input->post('id');
            $id_prov = $this->input->post('prov');
            $id_pend = $this->input->post('pendidikan');

            $pend = $this->db->get_where('data_pendidikan', ['id' => $id_pend])->row_array();
            if($pend['majors'] == 1){
                $majors = $this->input->post('jurusan');
            }elseif($pend['majors'] == 0){
                $majors = '';
            }
            $provinsi = $this->db->get_where('provinsi', ['id_prov' => $id_prov])->row_array();

            //GAMBAR
            $config['upload_path'] = './assets/img/data/';
            $config['allowed_types'] = 'jpg|png|jpeg';
            $config['max_size']  = '8048';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            $this->db->where('id', $id);
            $g =  $this->db->get('ppdb')->row_array();

          
            if ($this->upload->do_upload('img_siswa')) {
                $img_siswa = $this->upload->data('file_name');
                if ($g['img_siswa'] !== null) {
                    unlink("./assets/img/data/" . $g['img_siswa']);
                }
            } else {
                $img_siswa = $g['img_siswa'];
            }
            
            if ($this->upload->do_upload('img_kk')) {
                $img_kk = $this->upload->data('file_name');
                if ($g['img_kk'] !== null) {
                    unlink("./assets/img/data/" . $g['img_kk']);
                }
            } else {
                $img_kk = $g['img_kk'];
            }
            
            if ($this->upload->do_upload('img_ijazah')) {
                $img_ijazah = $this->upload->data('file_name');
                if ($g['img_ijazah'] !== null) {
                    unlink("./assets/img/data/" . $g['img_ijazah']);
                }
            } else {
                $img_ijazah = $g['img_ijazah'];
            }
            
            if ($this->upload->do_upload('img_ktp')) {
                $img_ktp = $this->upload->data('file_name');
                if ($g['img_ktp'] !== null) {
                    unlink("./assets/img/data/" . $g['img_ktp']);
                }
            } else {
                $img_ktp = $g['img_ktp'];
            }

            $kabup = $this->input->post('kab');
         
            if (is_numeric($kabup)) {
                $kab = $this->db->get_where('kabupaten', ['id_kab' => $kabup])->row();
                $kec = $this->db->get_where('kecamatan', ['id_kec' => $this->input->post('kec')])->row();
                $kel = $this->db->get_where('kelurahan', ['id_kel' => $this->input->post('kel')])->row();
                
                $kabb = $kab->nama_kab;
                $kecc = $kec->nama;
                $kell = $kel->nama;
            }else{
                $kabu = $this->db->get_where('kabupaten', ['nama_kab' => $kabup])->row();
                $keca = $this->db->get_where('kecamatan', ['nama' => $this->input->post('kec')])->row();
                $kelu = $this->db->get_where('kelurahan', ['nama' => $this->input->post('kel')])->row();

                $kabb = $kabu->nama_kab;
                $kecc = $keca->nama;
                $kell = $kelu->nama;
            }

            $data = [
                'nik' => $this->input->post('nik'),
                'nis' => $this->input->post('nis'),
                'nama' => $this->input->post('nama'),
                'email' => $this->input->post('email'),
                'no_hp' => $this->input->post('no_hp'),
                'jk' => $this->input->post('jk'),
                'ttl' => $this->input->post('ttl'),
                'prov' => $provinsi['nama'],
                'kab' => $kabb,
                'kec' => $kecc,
                'kel' => $kell,
                'alamat' => $this->input->post('alamat'),
                'nama_ayah' => $this->input->post('nama_ayah'),
                'nama_ibu' => $this->input->post('nama_ibu'),
                'pek_ayah' => $this->input->post('pek_ayah'),
                'pek_ibu' => $this->input->post('pek_ibu'),
                'nama_wali' => $this->input->post('nama_wali'),
                'pek_wali' => $this->input->post('pek_wali'),
                'peng_ortu' => $this->input->post('peng_ortu'),
                'no_telp' => $this->input->post('no_telp'),
                'thn_lls'         => $this->input->post('thn_lls'),
                'sekolah_asal' => $this->input->post('sekolah_asal'),
                'kelas'         => $this->input->post('old_kelas'),
                'id_pend'       => $id_pend,
                'id_majors'     => $majors,
                'id_kelas'     => $this->input->post('kelas'),
                'img_siswa' => $img_siswa,
                'img_kk' => $img_kk,
                'img_ijazah' => $img_ijazah,
                'img_ktp' => $img_ktp
            ];

            $this->db->where('id', $id);
            $this->db->update('ppdb', $data);

            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> Data pendaftaran berhasil di update.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/ppdb/edit_ppdb?id=' . $id);
        }
    }

    public function import_ppdb()
    {
        $id = $this->input->get('id');
        $siswa = $this->db->get_where('ppdb', ['id' => $id])->row_array();
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        if(empty($siswa['id_kelas'])){
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> Data kelas wajib diisi.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>');
            redirect('admin/ppdb/edit_ppdb?id=' . $id);
        }

        $tgl = date('Y-m-d');
        $nama = $siswa['nama'];
        $id_pend = $siswa['id_pend'];

        $cek_siswa = $this->db->get_where('siswa', ['email' => $siswa['email']])->num_rows();
        if($cek_siswa == 1){
            $this->session->set_flashdata('message', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
            Data siswa <strong>' . $nama . '</strong> sudah masuk daftar siswa!
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
            </div>');
            redirect('admin/daftar_siswa');
        }

        $pend = $this->db->get_where('data_pendidikan', ['id' => $id_pend])->row_array();
        if($pend['majors'] == 1){
            $majors = $siswa['id_majors'];
        }elseif($pend['majors'] == 0){
            $majors = '';
        }

        $data = [
            'point'         => '100',
            'nik'           => $siswa['nik'],
            'nis'           => $siswa['nis'],
            'nama'          => $nama,
            'email'         => $siswa['email'],
            'password'      => $siswa['password'],
            'jk'            => $siswa['jk'],
            'ttl'           => $siswa['ttl'],
            'prov'          => $siswa['prov'],
            'kab'           => $siswa['kab'],
            'alamat'        => $siswa['alamat'],
            'nama_ayah'     => $siswa['nama_ayah'],
            'nama_ibu'      => $siswa['nama_ibu'],
            'pek_ayah'      => $siswa['pek_ayah'],
            'pek_ibu'       => $siswa['pek_ibu'],
            'nama_wali'     => $siswa['nama_wali'],
            'pek_wali'      => $siswa['pek_wali'],
            'peng_ortu'     => $siswa['peng_ortu'],
            'no_telp'       => $siswa['no_telp'],
            'thn_msk'       => $siswa['thn_msk'],
            'sekolah_asal'  => $siswa['sekolah_asal'],
            'kelas'         => $siswa['kelas'],
            'img_siswa'     => $siswa['img_siswa'],
            'img_kk'        => $siswa['img_kk'],
            'img_ijazah'    => $siswa['img_ijazah'],
            'img_ktp'       => $siswa['img_ktp'],
            'id_pend'       => $id_pend,
            'id_majors'     => $majors,
            'id_kelas'      => $siswa['id_kelas'],
            'date_created'  => $tgl,
            'status'        => 1,
            'role_id'       => 5
        ];

        $this->db->insert('siswa', $data);

        $this->db->delete('ppdb', ['id' => $id]);

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data siswa <strong>' . $nama . '</strong> berhasil ditambahkan!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>');
        redirect('admin/daftar_siswa');
    }

    
    public function konfirmasi_ppdb()
    {
        
        $find = array("https://","http://");
        $replace = "www.";
        $arr = site_url();
        $site = str_replace($find,$replace,$arr);

        $id    = $this->input->get('id');
        $staff    = $this->input->get('staff');
        $data = [
            'status' => 1,
            'staff_konfirmasi' => $staff
        ];

        $this->db->where('id', $id);
        $this->db->update('ppdb', $data);

        $ppdb =  $this->db->get_where('ppdb', ['id' => $id])->row_array();
        $no = $ppdb['no_hp'];
        $pesan = 'Pendaftaran PPDB anda telah di konfirmasi dengan data :

Nama : '.$ppdb['nama'].'
Nomor Pendaftaran : '.$ppdb['no_daftar'].'
NISN : '.$ppdb['nis'].'
Email : '.$ppdb['email'].'

Untuk pengumuman PPDB akan di infokan melalui website :
' . $site . '

Terimakasih.';
        wa_api($no, $pesan);

        $this->email_send->ppdbEmail($id);

        $this->session->set_flashdata('messageInfo', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data ppdb berhasil di konfirmasi.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
            redirect('admin/ppdb/edit_ppdb?id=' . $id);
    }

    public function batal_konfirmasi_ppdb()
    {
        $id    = $this->input->get('id');

        $this->db->set('status', 0);
        $this->db->where('id', $id);
        $this->db->update('ppdb');
        $this->session->set_flashdata('messageInfo', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data ppdb berhasil di batalkan.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
            redirect('admin/ppdb/edit_ppdb?id=' . $id);
    }


    
    public function bayar_ppdb()
    {
        $id    = $this->input->get('id');

        $nomax = str_pad($id, 5, "0", STR_PAD_LEFT);
        $kode = 'INV' . $nomax;
        
        // Cek apakah kode sudah ada di database
        $is_kode_exist = true;
        while ($is_kode_exist) {
            $query = $this->db->get_where('tbl_invoice',['kode_inv' => $kode]);
            if ($query->num_rows() > 0) {
                $nomax++;
                $kode = 'INV' . str_pad($nomax, 5, "0", STR_PAD_LEFT);
            } else {
                $is_kode_exist = false;
            }
        }
          
        $datainv = [
            'reference' => 'MANUAL',
            'kode_inv'  => $kode,
            'jenis_inv' => 'pay_manual',
            'url_inv'   => '#',
            'status'    => 'PAID',
            'date_inv' => date('Y-m-d')
        ];
        $this->db->insert('tbl_invoice', $datainv);

        $this->db->set('kode_inv', $kode);
        $this->db->where('id', $id);
        $this->db->update('ppdb');

        $ppdb =  $this->Student_model->get_ppdb(['id' => $id]);
        $sum_pemb = $this->db->select_sum('jumlah')->get('data_pembayaran')->row()->jumlah;

        $data = [
            'nama_pemb' => 'PPDB - TP '. $ppdb['period_start'].'/'.$ppdb['period_end'],
            'nama' => $ppdb['nama_siswa'],
            'nis' => $ppdb['nis'],
            'pend' => $ppdb['pend_name'],
            'tgl' => date('Y-m-d'),
            'jumlah' => $sum_pemb
        ];
        $this->db->insert('log_ppdb', $data);

        $this->session->set_flashdata('messageInfo', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Pembayaran ppdb berhasil di konfirmasi.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/ppdb/edit_ppdb?id=' . $id);
    }

    public function batal_bayar_ppdb()
    {
        $id    = $this->input->get('id');

        $ppdb = $this->db->get_where('ppdb', ['id' => $id])->row();
        $this->db->delete('tbl_invoice', ['kode_inv' => $ppdb->kode_inv]);
        $this->db->delete('log_ppdb', ['nis' => $ppdb->nis]);

        $this->db->set('kode_inv', NULL);
        $this->db->update('ppdb');
        $this->session->set_flashdata('messageInfo', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Pembayaran ppdb berhasil di batalkan.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/ppdb/edit_ppdb?id=' . $id);
    }


    public function tolak_ppdb()
    {
        $id    = $this->input->post('id');

        $data = [
            'alasan' => $this->input->post('alasan'),
            'status' => 2
        ];

        $this->db->where('id', $id);
        $this->db->update('ppdb', $data);
        $this->session->set_flashdata('messageInfo', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data ppdb berhasil di batalkan.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
            redirect('admin/ppdb/edit_ppdb?id=' . $id);
    }

    
    public function password_ppdb()
    {
        $id    = $this->input->post('id');
        $psswrd = $this->input->post('password');

        $this->db->set('password', password_hash($psswrd, PASSWORD_DEFAULT));
        $this->db->where('id', $id);
        $this->db->update('ppdb');
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Password baru berhasil di Update.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/ppdb/edit_ppdb?id=' . $id);
    }
        
    
    public function update_raport()
    {
        $id = $this->input->post('id');
        $rap = $this->input->post('raport');
        
        $this->db->set('raport', $rap);
        $this->db->where('id', $id);
        $this->db->update('ppdb');
        $this->session->set_flashdata('messageRap', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Raport berhasil di update.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>');
        redirect('admin/ppdb/edit_ppdb?id='.$id);
    }


    public function hapus_ppdb()
    {
        $id = $this->input->get('id');

        $g =  $this->db->get_where('ppdb', ['id' => $id])->row_array();
        
        $this->db->delete('tbl_invoice', ['kode_inv' => $g['kode_inv']]);

        if (!empty($g['img_siswa'])) {
        unlink("./assets/img/data/" . $g['img_siswa']);
        }
        if (!empty($g['img_kk'])) {
        unlink("./assets/img/data/" . $g['img_kk']);
        }
        if (!empty($g['img_ijazah'])) {
        unlink("./assets/img/data/" . $g['img_ijazah']);
        }
        if (!empty($g['img_ktp'])) {
        unlink("./assets/img/data/" . $g['img_ktp']);
        }

        $this->db->delete('ppdb', ['id' => $id]);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data PPDB berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/ppdb');
    }

}