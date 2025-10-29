<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Absensi_siswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
        $this->load->model('Main_model');
    }
    
    public function index()
    {
        $data['menu'] = 'menu-3';
        $data['title'] = 'Daftar Absen';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();
        
        $params = [];
        if ($data['user']['role_id'] == '4') {
            $id_peng = $data['user']['id'];
            $data_kelas = $this->db->get_where('kelas_pengajar', ['id_peng' => $id_peng])->result_array();
            $id_kelas = array_column($data_kelas,"id_kelas");
            $params['id_kelas'] = $id_kelas;
        }
        $data['pendidikan'] = $this->db->get("data_pendidikan")->result_array();
        
        $data['absen'] =  $this->Main_model->get_daftar_absen($params, 'id', 'DESC');

        $this->form_validation->set_rules('kelas', 'Kelas', 'required');
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('absen/absensi_siswa', $data);
        } else {
            $id_kam = $this->input->post('kelas');
            $tgl = $this->input->post('tanggal');

            $kelas = $this->db->get_where('data_kelas', ['id' => $id_kam])->row_array();
            $cek_daftar = $this->db->get_where('daftar_absen', ['id_kelas' => $id_kam, 'tgl' => $tgl])->row_array();

            if ($cek_daftar['id_kelas'] == $id_kam || $cek_daftar['tgl'] == $tgl) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Data absen kelas <strong>' . $kelas['nama'] . '</strong> tanggal <strong>' . mediumdate_indo(date($tgl)) . '</strong> sudah ada.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
              </div>');
                redirect('admin/absensi_siswa');
            } else {
                $data = [
                    'id_pend' => $this->input->post('pendidikan'),
                    'id_kelas' => $id_kam,
                    'tgl' => $tgl,
                    'status' => 'Belum Selesai'
                ];
                $this->db->insert('daftar_absen', $data);

                $absen  =  $this->db->get_where('daftar_absen', ['id_kelas' => $id_kam, 'tgl' => $tgl])->row_array();

                $cek_kelas = $this->db->get_where('siswa', ['status' => '1', 'id_kelas' => $id_kam])->result_array();

                foreach ($cek_kelas as $a) {
                $izin  =  $this->db->get_where('perizinan', ['id_siswa' => $a['id'], 'tgl <=' => $tgl, 'expired >=' => $tgl])->row_array();
                $data_izin  =  $this->db->get_where('data_perizinan', ['id' => $izin['id_izin']])->row_array();
                
                if(!empty($izin)){
                    $status = 'Izin';
                    $ket = $data_izin['nama'];
                }else{
                    $status = 'Belum Absen';
                    $ket = 'test';
                }
                
                    $data2 = [
                        'id_siswa' => $a['id'],
                        'tgl' => $tgl,
                        'waktu' => date('h:i:s'),
                        'id_kelas' => $a['id_kelas'],
                        'status' => $status,
                        'ket' => $ket,
                        'role_absen' => $absen['id']
                    ];
                    $this->db->insert('absen', $data2);
                }

                $this->session->set_flashdata('messageA', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data absen kelas <strong>' . $kelas['nama'] . '</strong> tanggal <strong>' . $tgl . '</strong> berhasil dibuat.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>');
                redirect('admin/absensi_siswa/absen/' . $tgl . '?id=' . $absen['id'] . '');
            }
        }
    }

    public function absen()
    {
        $id_absen  = $this->input->get('id');
        $params['id_absen'] = $id_absen;
        $absen  = $this->Main_model->get_daftar_absen($params);

        $data['tgl_absen'] = $this->uri->segment(3);
        $data['menu'] = 'menu-8';
        $data['title'] = 'Absensi ' . $absen->pend_name . ' : kelas ' . $absen->class_name . ($absen->majors_name ? ' - ' . $absen->majors_name : '');
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();
        $id_peng = $data['user']['id'];

        $params['id_absen'] = $id_absen;
        $this->db->order_by('id', 'desc');
        $data['absen'] =  $this->Main_model->get_absen($params);

        if ($data['user']['role_id'] == '4') {
            $data_kelas = $this->db->get_where('kelas_pengajar', ['id_peng' => $id_peng])->result_array();
            $id_kelas = array_column($data_kelas,"id_kelas");
            $this->db->where_in('id', $id_kelas);
        }
        $data['kelas_data'] = $this->db->get('data_kelas')->result_array();
        $data['daftar_absen'] = $this->db->get_where('daftar_absen', ['id' => $id_absen])->row_array();

        $data['hadir'] = $this->db->get_where('absen', ['role_absen' => $data['daftar_absen']['id'], 'status' => 'Hadir'])->num_rows();
        $data['no_hadir'] = $this->db->get_where('absen', ['role_absen' => $data['daftar_absen']['id'], 'status' => 'Tidak Hadir'])->num_rows();
        $data['izin'] = $this->db->get_where('absen', ['role_absen' => $data['daftar_absen']['id'], 'status' => 'Izin'])->num_rows();

        $this->template->load_admin('absen/view_absen_siswa', $data);
    }


    public function update_status_absen()
    {
        $id    = $this->input->post('id');
        $status  = $this->input->post('absen');
        $izin  = $this->input->post('izin');

        $cek = $this->db->get_where('absen', ['id' => $id])->row_array();

        $this->db->set('ket', $izin);
        $this->db->set('status', $status);
        $this->db->where('id', $id);
        $this->db->update('absen');

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data siswa <strong>' . $cek['siswa'] . '</strong> berhasil diupdate dengan status <strong>' . $status . '</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
            redirect('admin/absensi_siswa/absen/' . $cek['tgl'] . '?id=' . $cek['role_absen'] . '');
    }

    public function tutup_absen_kelas()
    {
        $seg_daftar = $this->uri->segment(4);
        $id      = $this->input->get('id');

        $absen  = $this->db->get_where('daftar_absen', ['id' => $id])->row_array();
        $cek  = $this->db->get_where('absen', ['role_absen' => $id, 'status' => 'Belum Absen'])->row_array();
        $kelas  = $this->db->get_where('data_kelas', ['id' => $absen['id_kelas']])->row_array();

        if ($cek['status']) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Oops!</strong> Masih ada Siswa yang <strong>Belum Absen</strong>.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
            if ($seg_daftar == 'daftar_absen') {
                    redirect('admin/absensi_siswa');
            } else {
                    redirect('admin/absensi_siswa/absen/' . $absen['tgl'] . '?id=' . $id . '');
            }
        } else {
            $data = [
                'status' => 'Selesai'
            ];
            $this->db->where('id', $id);
            $this->db->update('daftar_absen', $data);

            if ($seg_daftar == 'daftar_absen') {
                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data absen tanggal <strong>' . mediumdate_indo(date($absen['tgl'])) . '</strong> dari kelas <b>' . $kelas['nama'] . '</b> berhasil ditutup.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
              </div>');
                    redirect('admin/absensi_siswa');
            } else {
                $this->session->set_flashdata('messageA', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data absen tanggal <strong>' . mediumdate_indo(date($absen['tgl'])) . '</strong> dari kelas <b>' . $kelas['nama'] . '</b> berhasil ditutup.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
              </div>');
                    redirect('admin/absensi_siswa/absen/' . $absen['tgl'] . '?id=' . $id . '');
            }
        }
    }

    public function hapus_daftar_absen()
    {
      $id = $this->input->get('id');
  
      $this->db->delete('absen', ['role_absen' => $id]);
      $this->db->delete('daftar_absen', ['id' => $id]);
      $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
              Data daftar Absen berhasil dihapus
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/absensi_siswa');
    }
  
    public function hapus_absen_siswa()
    {
      $tgl = $this->uri->segment(4);
      $id = $this->input->get('id');
      $absen =  $this->db->get_where('absen', ['id' => $id])->row_array();
  
      $this->db->delete('absen', ['id' => $id]);
      $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
              Data absen siswa <strong>' . $absen['siswa'] . '</strong> berhasil dihapus
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/absensi_siswa/absen/' . $tgl . '?id=' . $absen['role_absen'] . '');
    }
}
