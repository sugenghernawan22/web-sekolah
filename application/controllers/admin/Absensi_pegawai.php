<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Box\Spout\Writer\Common\Creator\WriterEntityFactory;
use Box\Spout\Common\Entity\Row;
use Box\Spout\Reader\Common\Creator\ReaderEntityFactory;
class Absensi_pegawai extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
        $this->load->model('Import_model');
    }
    
    public function index()
    {
        $data['menu'] = 'absen';
        $data['title'] = 'Data Absensi Pegawai';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }
        
        $data['absen'] =  $this->db->order_by('tgl', 'DESC')->get('absen_pegawai')->result_array();
        $data['pegawai'] =  $this->db->where('role_id !=', '1')->get('pegawai')->result_array();

        $data['pendidikan'] =  $this->db->get('data_pendidikan')->result_array();
        $data['data_divisi'] =  $this->db->get('data_divisi')->result_array();

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('absen/data_absensi_pegawai', $data);
        } else {
            $tgl = $this->input->post('tanggal');

            $data = [
                'tgl' => $tgl,
                'status' => 0
            ];
            $this->db->insert('data_absen_pegawai', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data absen pegawai tanggal <strong>' . mediumdate_indo(date($tgl)) . '</strong> berhasil ditambahkan.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/absensi_pegawai');
        }
    }

    
    public function absen_pegawai()
    {
        $data['menu'] = 'absen';
        $data['title'] = 'Absensi Pegawai';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();

        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }

        $data['absen_pegawai'] =  $this->db->order_by('tgl', 'DESC')->get('data_absen_pegawai')->result_array();
        $data['absen'] =  $this->db->get('absen_pegawai')->result_array();

        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('absen/absensi_pegawai', $data);
        } else {
            $tgl = $this->input->post('tanggal');

            $data = [
                'tgl' => $tgl,
                'status' => 0
            ];
            $this->db->insert('data_absen_pegawai', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data absen pegawai tanggal <strong>' . mediumdate_indo(date($tgl)) . '</strong> berhasil ditambahkan.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/absensi_pegawai/absen_pegawai');
        }

        if ($this->input->post('submit', TRUE) == 'upload') {
            $config['upload_path']      = './assets/temp_doc/'; //siapkan path untuk upload file
            $config['allowed_types']    = 'xlsx|xls'; //siapkan format file
            $config['file_name']        = 'doc' . time(); //rename file yang diupload

            $this->load->library('upload', $config);

            //looping pembacaan sheet dalam file        
            if ($this->upload->do_upload('excel')) {
                //fetch data upload
                $file   = $this->upload->data();

                $reader = ReaderEntityFactory::createXLSXReader(); //buat xlsx reader
                $reader->open('./assets/temp_doc/' . $file['file_name']); //open file xlsx yang baru saja diunggah

                foreach ($reader->getSheetIterator() as $sheet1) {
                    $numRow1 = 1;
                    $save1   = array();

                    //looping pembacaan row dalam sheet
                    foreach ($sheet1->getRowIterator() as $row1) {

                        if ($numRow1 > 1) {
                            // ambil cell
                            $cells1 = $row1->getCells();

                            $data_tgl = $this->db->get_where('data_absen_pegawai', ['tgl' => $cells1[1]])->num_rows();

                            if ($data_tgl == 0) {
                                $insert1 = [
                                    'tgl'      => $cells1[1],
                                    'status'      => 1
                                ];

                                $this->db->insert('data_absen_pegawai', $insert1);
                            }
                        }
                        $numRow1++;
                    }
                }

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

                            $data_tgl = $this->db->get_where('data_absen_pegawai', ['tgl' => $cells[1]])->row_array();

                            $cek_p = $this->db->get_where('pegawai', ['id_fingerprint' => $cells[0]])->row_array();
                            if (!$cek_p) {
                                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong>Error!</strong> ID Fingerprint tidak di temukan.
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                </div>');
                                redirect('admin/absensi_pegawai/absen_pegawai');
                            }

                            $data = array(
                                'id_peng'      => $cek_p['id'],
                                'tgl'          => $cells[1],
                                'jam_masuk'    => $cells[2],
                                'sum_jam'      => $cek_p['jam_mengajar'],
                                'status'       => 1,
                                'role_absen'   => $data_tgl['id']
                            );

                            //tambahkan array $data ke $save
                            array_push($save, $data);
                        }

                        $numRow++;
                    }

                    //simpan data ke database
                    $this->Import_model->simpan_absen($save);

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
                      </div>');
                    redirect('admin/absensi_pegawai/absen_pegawai');
                }
            } else {
                //tampilkan pesan error jika file gagal diupload
                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> ' . $this->upload->display_errors() . '
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                  </div>');
                redirect('admin/absensi_pegawai/absen_pegawai');
            }
        }
    }

    
    public function view_absen_pegawai()
    {
        $data['user'] = sess_user_admin();
        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }
        $id_absen  = $this->input->get('id');
        $tgl_absen  = $this->input->get('tgl');
        $absen     = $this->db->get_where('data_absen_pegawai', ['id' => $id_absen])->row_array();

        $data['id_absen'] = $this->input->get('id');
        $data['tgl_absen'] = $tgl_absen;

        $data['menu'] = 'absen';
        $data['title'] = 'Absen Pegawai';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        $data['absen'] = $this->db->order_by('id', 'desc')->where('tgl', $tgl_absen)->get_where('absen_pegawai', ['role_absen' => $id_absen])->result_array();

        $data['daftar_absen'] = $absen;

        $this->template->load_admin('absen/view_absen_pegawai', $data);
    }

    public function update_status()
    {
        $id    = $this->input->post('id');
        $status  = $this->input->post('absen');

        $cek = $this->db->get_where('absen_pegawai', ['id' => $id])->row_array();
        $nama = $this->db->get_where('pegawai', ['id' => $cek['id_peng']])->row_array();

        $this->db->set('status', $status);
        $this->db->where('id', $id);
        $this->db->update('absen_pegawai');

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data absen pegawai <strong>' . $nama['nama'] . '</strong> berhasil di update.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/absensi_pegawai/view_absen_pegawai/' . $cek['tgl'] . '?id=' . $cek['role_absen'] . '');
    }

    
    public function tutup_absen()
    {
        $page = $this->input->get('page');
        $tgll = $this->input->get('tgl');
        $id    = $this->input->get('id');

        $this->db->set('status', 1);
        $this->db->where('id', $id);
        $this->db->update('data_absen_pegawai');
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data absen pegawai tanggal <strong>' . mediumdate_indo(date($tgll)) . '</strong> berhasil di tutup.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        if ($page == 'daftar_absen') {
            redirect('admin/absensi_pegawai/absen_pegawai');
        } else if ($page == 'view_absen') {
            redirect('admin/absensi_pegawai/view_absen_pegawai/' . $tgll . '?id=' . $id . '');
        }
        
    }

    public function batal_absen()
    {
        $tgl = $this->uri->segment(3);
        $id    = $this->input->get('id');

        $this->db->set('status', 0);
        $this->db->where('id', $id);
        $this->db->update('data_absen_pegawai');
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data absen pegawai tanggal <strong>' . mediumdate_indo(date($tgl)) . '</strong> berhasil di batalkan.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/absensi_pegawai/absen_pegawai');
    }


    public function update_time_absen()
    {
        $id    = $this->input->post('id');
        $jam_keluar  = $this->input->post('jam_keluar');

        $cek = $this->db->get_where('absen_pegawai', ['id' => $id])->row_array();
        $nama = $this->db->get_where('pegawai', ['id' => $cek['id_peng']])->row_array();

        $date1 = new DateTime($cek['tgl'] . 'T' . $cek['jam_masuk']);
        $date2 = new DateTime($cek['tgl'] . 'T' . $jam_keluar);

        $diff = $date2->diff($date1);

        $hours = $diff->h;
        $hours = $hours + ($diff->days * 24);

        $this->db->set('jam_keluar', $jam_keluar);
        $this->db->set('sum_jam', $hours);
        $this->db->where('id', $id);
        $this->db->update('absen_pegawai');

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data absen pegawai <strong>' . $nama['nama'] . '</strong> berhasil di update.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/absensi_pegawai/view_absen_pegawai/' . $cek['tgl'] . '?id=' . $cek['role_absen'] . '');
    }
    
    public function hapus_absen()
    {
        $id = $this->input->get('id');
        $this->db->delete('data_absen_pegawai', array('id' => $id));
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data absensi pegawai berhasil dihapus.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/absensi_pegawai/absen_pegawai');
    }
  
}