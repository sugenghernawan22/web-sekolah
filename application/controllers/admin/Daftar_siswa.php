<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Box\Spout\Writer\Common\Creator\WriterEntityFactory;
use Box\Spout\Common\Entity\Row;
use Box\Spout\Reader\Common\Creator\ReaderEntityFactory;

class Daftar_siswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
        $this->load->model(['Student_model', 'Import_model']);
    }
    
    public function index()
    {
        $data['menu'] = 'menu-1';
        $data['title'] = 'Daftar siswa';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        $this->db->order_by('nama', 'asc');
        $data['prov'] = $this->db->get('provinsi')->result_array();
        $data['kab'] = $this->db->get('kabupaten')->result_array();
        
        if ($data['user']['role_id'] == '4') {
            $id_peng = $data['user']['id'];
            $data_kelas = $this->db->get_where('kelas_pengajar', ['id_peng' => $id_peng])->result_array();
            $params['id_kelas'] = array_column($data_kelas,"id_kelas");
        }

        $params['filter'] = $this->input->post('filter');
        $params['point'] = 'asc';

        $data['siswa'] =  $this->Student_model->get($params);

        $this->template->load_admin('student/daftar_siswa', $data);

        if ($this->input->post('submit', TRUE) == 'upload') {
            $config['upload_path']      = './assets/temp_doc/'; //siapkan path untuk upload file
            $config['allowed_types']    = 'xlsx|xls'; //siapkan format file
            $config['file_name']        = 'doc' . time(); //rename file yang diupload

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('excel')) {
                //fetch data upload
                $file   = $this->upload->data();

                $reader = ReaderEntityFactory::createXLSXReader(); //buat xlsx reader
                $reader->open('./assets/temp_doc/' . $file['file_name']); //open file xlsx yang baru saja diunggah

                //looping pembacaan sheet dalam file        
                foreach ($reader->getSheetIterator() as $sheet) {
                    $numRow = 1;

                    //siapkan variabel array kosong untuk menampung variabel array data
                    $save   = array();

                    //looping pembacaan row dalam sheet
                    foreach ($sheet->getRowIterator() as $row) {

                        if ($numRow > 1) {
                            //ambil cell
                            $cells = $row->getCells();

                            $thn_msk = $this->db->get_where('period', ['period_start' => date('Y'), 'period_status' => '1'])->row();
                            $cek_nik = $this->db->get_where('siswa', ['nik' => $cells[0]]);
                            $cek_nis = $this->db->get_where('siswa', ['nis' => $cells[1]]);
                            $cek_email = $this->db->get_where('siswa', ['email' => $cells[3]]);

                            if($cek_nik->num_rows() == 1){
                                unlink('./assets/temp_doc/' . $file['file_name']);
                                    $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong>Error!</strong> Siswa dengan NIK <b>'.$cells[0].'</b> sudah terdaftar.
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                </div>');
                                redirect('admin/daftar_siswa');
                            }
                            if($cek_nis->num_rows() == 1){
                                unlink('./assets/temp_doc/' . $file['file_name']);
                                    $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong>Error!</strong> Siswa dengan NISN <b>'.$cells[1].'</b> sudah terdaftar.
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                </div>');
                                redirect('admin/daftar_siswa');
                            }
                            if($cek_email->num_rows() == 1){
                                unlink('./assets/temp_doc/' . $file['file_name']);
                                    $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong>Error!</strong> Siswa dengan Email <b>'.$cells[3].'</b> sudah terdaftar.
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                </div>');
                                redirect('admin/daftar_siswa');
                            }
                            if (isset($cells[3]) && !filter_var($cells[3], FILTER_VALIDATE_EMAIL)) {
                                unlink('./assets/temp_doc/' . $file['file_name']);
                                    $this->session->set_flashdata('message', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <strong>File tidak sah!</strong> File excel tidak sah silahkan download <a target="_blank" href="'.base_url('assets/contoh/Contoh_data_siswa.xlsx').'" class="badge badge-info">Contoh data excel</a>.
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                </div>');
                                redirect('admin/daftar_siswa');
                            }
                            
                            $data = array(
                                'point'         => '100',
                                'nik'           => $cells[0],
                                'nis'           => $cells[1],
                                'nama'          => $cells[2],
                                'email'         => $cells[3],
                                'no_hp'         => $cells[4],
                                'password'      => password_hash($cells[1], PASSWORD_DEFAULT),
                                'jk'            => $cells[5],
                                'ttl'           => $cells[6],
                                'prov'          => $cells[7],
                                'kab'           => $cells[8],
                                'alamat'        => $cells[9],
                                'nama_ayah'     => $cells[10],
                                'nama_ibu'      => $cells[11],
                                'pek_ayah'      => $cells[12],
                                'pek_ibu'       => $cells[13],
                                'nama_wali'     => $cells[14],
                                'pek_wali'      => $cells[15],
                                'peng_ortu'     => $cells[16], 
                                'no_telp'       => $cells[17],
                                'thn_msk'       => $thn_msk->id,
                                'sekolah_asal'  => $cells[18],
                                'kelas'         => $cells[19],
                                'status'        => 1,
                                'role_id'       => 5
                            );

                            //tambahkan array $data ke $save
                            array_push($save, $data);
                        }

                        $numRow++;
                    }

                    //simpan data ke database
                    $this->Import_model->simpan($save);

                    //tutup spout reader
                    $reader->close();

                    //hapus file yang sudah diupload
                    unlink('./assets/temp_doc/' . $file['file_name']);

                    //tampilkan pesan success dan redirect ulang ke index controller import
                    $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success!</strong> berhasil mengimport data.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                      </div>
                      <div class="alert alert-warning alert-dismissible fade show" role="alert">
                      <strong>Penting!</strong> Password siswa sama dengan <b>NISN</b>
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                    </div>');
                    redirect('admin/daftar_siswa');
                }
            } else {
                //tampilkan pesan error jika file gagal diupload
                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> ' . $this->upload->display_errors() . '
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                  </div>');
                redirect('admin/daftar_siswa');
            }
        }
    }

    
    public function tambah_siswa()
    {
        $data['menu'] = 'menu-1';
        $data['title'] = 'Tambah siswa';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        $data['prov'] = $this->db->order_by('nama', 'asc')->get('provinsi')->result_array();
        $data['pendidikan'] = $this->db->get('data_pendidikan')->result_array();

        $this->form_validation->set_rules('nik', 'NIK', 'required|is_unique[siswa.nik]', [
            'is_unique' => 'Nik ini sudah terdaftar!',
            'required' => 'Nik tidak boleh kosong!'
        ]);
        $this->form_validation->set_rules('nis', 'NISN', 'required|is_unique[siswa.nis]', [
            'is_unique' => 'Nis ini sudah terdaftar!',
            'required' => 'Nis tidak boleh kosong!'
        ]);
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[siswa.email]', [
            'is_unique' => 'Email ini sudah terdaftar!',
            'required' => 'Email tidak boleh kosong!'
        ]);
        $this->form_validation->set_rules('jk', 'Jenis Kelamin', 'required');
        $this->form_validation->set_rules('ttl', 'Tanggal Lahir', 'required');
        $this->form_validation->set_rules('prov', 'Provinsi', 'required');
        $this->form_validation->set_rules('kab', 'Kota', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        $this->form_validation->set_rules('nama_ayah', 'Nama Ayah', 'required');
        $this->form_validation->set_rules('nama_ibu', 'Nama ibu', 'required');
        $this->form_validation->set_rules('pek_ayah', 'Pekerjaan Ayah', 'required');
        $this->form_validation->set_rules('pek_ibu', 'Pekerjaan Ibu', 'required');
        $this->form_validation->set_rules('no_telp', 'Nomor Telepon', 'required');
        $this->form_validation->set_rules('peng_ortu', 'Penghasilan Ortu / Wali', 'required');
        $this->form_validation->set_rules('sekolah_asal', 'Sekolah Asal', 'required');
        $this->form_validation->set_rules('old_kelas', 'Kelas', 'required');
        $this->form_validation->set_rules('pendidikan', 'Pendidikan', 'required');
        $this->form_validation->set_rules('kelas', 'Kelas', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('student/tambah_siswa', $data);
        } else {

            $tgl = date('Y-m-d');
            $nama = $this->input->post('nama');
            $id_prov = $this->input->post('prov');
            $id_pend = $this->input->post('pendidikan');

            $provinsi = $this->db->get_where('provinsi', ['id_prov' => $id_prov])->row_array();
            $pend = $this->db->get_where('data_pendidikan', ['id' => $id_pend])->row_array();

            if($pend['majors'] == 1){
                $majors = $this->input->post('jurusan');
            }elseif($pend['majors'] == 0){
                $majors = '';
            }

            $thn_msk = $this->db->get_where('period', ['period_start' => date('Y'), 'period_status' => '1'])->row();
            
            //GAMBAR
            $config['upload_path'] = './assets/img/data/';
            $config['allowed_types'] = 'jpg|png|jpeg';
            $config['max_size']  = '8048';
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('img_siswa')) {
                $img_siswa  = $this->upload->data('file_name');
            } else {
                $img_siswa  = '';
            }
            if ($this->upload->do_upload('img_kk')) {
                $img_kk  = $this->upload->data('file_name');
            } else {
                $img_kk  = '';
            }
            if ($this->upload->do_upload('img_ijazah')) {
                $img_ijazah  = $this->upload->data('file_name');
            } else {
                $img_ijazah  = '';
            }
            if ($this->upload->do_upload('img_ktp')) {
                $img_ktp  = $this->upload->data('file_name');
            } else {
                $img_ktp  = '';
            }

            $data = [
                'point'         => '100',
                'nik'           => $this->input->post('nik'),
                'nis'           => $this->input->post('nis'),
                'nama'          => $nama,
                'email'         => $this->input->post('email'),
                'password'      => password_hash($this->input->post('nis'), PASSWORD_DEFAULT),
                'jk'            => $this->input->post('jk'),
                'ttl'           => $this->input->post('ttl'),
                'prov'          => $provinsi['nama'],
                'kab'           => $this->input->post('kab'),
                'alamat'        => $this->input->post('alamat'),
                'nama_ayah'     => $this->input->post('nama_ayah'),
                'nama_ibu'      => $this->input->post('nama_ibu'),
                'pek_ayah'      => $this->input->post('pek_ayah'),
                'pek_ibu'       => $this->input->post('pek_ibu'),
                'nama_wali'     => $this->input->post('nama_wali'),
                'pek_wali'      => $this->input->post('pek_wali'),
                'peng_ortu'     => $this->input->post('peng_ortu'),
                'no_telp'       => $this->input->post('no_telp'),
                'thn_msk'       => $thn_msk->id,
                'sekolah_asal'  => $this->input->post('sekolah_asal'),
                'kelas'         => $this->input->post('old_kelas'),
                'img_siswa'     => $img_siswa,
                'img_kk'        => $img_kk,
                'img_ijazah'    => $img_ijazah,
                'img_ktp'       => $img_ktp,
                'id_pend'       => $id_pend,
                'id_majors'     => $majors,
                'id_kelas'      => $this->input->post('kelas'),
                'date_created'  => $tgl,
                'status'        => 1,
                'role_id'       => 5
            ];

            $this->db->insert('siswa', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data siswa <strong>' . $nama . '</strong> berhasil ditambahkan!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/daftar_siswa');
        }
    }

    
    public function update_siswa()
    {
        $id      = $this->input->get('id');

        $data['menu'] = 'menu-1';
        $data['title'] = 'Update siswa';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        $this->db->order_by('nama', 'asc');
        $data['prov'] = $this->db->get('provinsi')->result_array();
        $data['pendidikan'] = $this->db->get('data_pendidikan')->result_array();
        $data['siswa'] =  $this->db->get_where('siswa', ['id' => $id])->row_array();

        if(!$data['siswa']){
            redirect('admin/daftar_siswa');
        }
        
        $data['kelas'] = $this->db->get_where('data_kelas', ['id_pend' => $data['siswa']['id_pend']])->result_array();
        $data['jurusan'] = $this->db->get('data_jurusan')->result_array();
        $data['thn_msk'] = $this->db->where('period_status', 1)->get('period')->result_array();

        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required');

        $this->template->load_admin('student/edit_siswa', $data);
    }
    
    public function save_siswa()
    {
        $id      = $this->input->post('id');
        $nama = $this->input->post('nama');
        $id_prov = $this->input->post('prov');
        $id_pend = $this->input->post('pendidikan');

        if(empty($this->input->post('kelas'))){
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Data kelas wajib diisi.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>');
            redirect('admin/daftar_siswa/update_siswa?id=' . $id);
        }

        $provinsi = $this->db->get_where('provinsi', ['id_prov' => $id_prov])->row_array();
        $pend = $this->db->get_where('data_pendidikan', ['id' => $id_pend])->row_array();

        if($pend['majors'] == 1){
            $majors = $this->input->post('jurusan');
        }elseif($pend['majors'] == 0){
            $majors = '';
        }
        
        //GAMBAR
        $config['upload_path'] = './assets/img/data/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size']  = '8048';
        $config['encrypt_name'] = TRUE;

        $this->load->library('upload', $config);

        $this->db->where('id', $id);
        $g =  $this->db->get('siswa')->row_array();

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

        
        $data = [
            'nik' => $this->input->post('nik'),
            'nis' => $this->input->post('nis'),
            'nama' => $nama,
            'email' => $this->input->post('email'),
            'no_hp' => $this->input->post('no_hp'),
            'jk' => $this->input->post('jk'),
            'ttl' => $this->input->post('ttl'),
            'prov' => $provinsi['nama'],
            'kab' => $this->input->post('kab'),
            'alamat' => $this->input->post('alamat'),
            'nama_ayah' => $this->input->post('nama_ayah'),
            'nama_ibu' => $this->input->post('nama_ibu'),
            'pek_ayah' => $this->input->post('pek_ayah'),
            'pek_ibu' => $this->input->post('pek_ibu'),
            'nama_wali' => $this->input->post('nama_wali'),
            'pek_wali' => $this->input->post('pek_wali'),
            'peng_ortu' => $this->input->post('peng_ortu'),
            'no_telp' => $this->input->post('no_telp'),
            'thn_msk' => $this->input->post('thn_msk'),
            'sekolah_asal' => $this->input->post('sekolah_asal'),
            'kelas' => $this->input->post('old_kelas'),
            'img_siswa' => $img_siswa,
            'img_kk' => $img_kk,
            'img_ijazah' => $img_ijazah,
            'img_ktp' => $img_ktp,
            'id_pend' => $id_pend,
            'id_majors' => $majors,
            'id_kelas' => $this->input->post('kelas'),
            'status' => $this->input->post('status')
        ];

        $this->db->where('id', $id);
        $this->db->update('siswa', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data siswa <strong>' . $nama . '</strong> berhasil diupdate.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>');
        redirect('admin/daftar_siswa/update_siswa?id=' . $id . '');
    }


    public function password_siswa()
    {
        $id    = $this->input->post('id');
        $psswrd = $this->input->post('password');

        $this->db->set('password', password_hash($psswrd, PASSWORD_DEFAULT));
        $this->db->where('id', $id);
        $this->db->update('siswa');
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Password <strong>Siswa</strong> berhasil di Update.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/daftar_siswa/update_siswa?id=' . $id);
    }

    public function reset_point()
    {
      $id = $this->input->get('id');
      $this->db->set('point', 100);
      $this->db->where('id', $id);
      $this->db->update('siswa');
      $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
              Reset point ke 100 berhasil.
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            </div>');
      redirect('admin/daftar_siswa');
    }

    public function hapus_siswa()
    {
      $id = $this->input->get('id');
  
      $this->db->delete('siswa', ['id' => $id]);
      $this->db->delete('absen', ['id_siswa' => $id]);
      $this->db->delete('data_kursi', ['id_siswa' => $id]);
      $this->db->delete('konseling', ['id_siswa' => $id]);
      $this->db->delete('pelanggaran', ['id_siswa' => $id]);
      $this->db->delete('perizinan', ['id_siswa' => $id]);
      $this->db->delete('pres_akademik', ['id_siswa' => $id]);
      $this->db->delete('pres_non_akademik', ['id_siswa' => $id]);
  
      $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
              Data siswa berhasil dihapus
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/daftar_siswa');
    }
  
}