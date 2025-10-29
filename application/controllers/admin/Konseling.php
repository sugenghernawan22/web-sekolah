<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Konseling extends CI_Controller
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
        $data['title'] = 'Daftar Konseling';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();
        $id_peng = $data['user']['id'];
        
        $params = [];
        if ($data['user']['role_id'] == '4') {
            $params['id_peng'] = $id_peng;
        }
        $data['konseling'] =  $this->Main_model->get_konseling($params);

        $this->form_validation->set_rules('siswa', 'siswa', 'required');
        $this->form_validation->set_rules('topik', 'Topik', 'required');
        $this->form_validation->set_rules('solusi', 'Solusi', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('konseling/konseling', $data);
        } else {
            $id_san = $this->input->post('siswa');
            $topik = $this->input->post('topik');
            $cek_kelas = $this->db->get_where('siswa', ['id' => $id_san])->row_array();

            $data = [
                'id_siswa' => $id_san,
                'id_peng' => $id_peng,
                'id_kelas' => $cek_kelas['id_kelas'],
                'topik' => $topik,
                'solusi' => $this->input->post('solusi'),
                'tgl_pengajuan' => date('Y-m-d'),
                'pembuka' => 'Pegawai',
                'status' => 'Respon',
            ];

            $this->db->insert('konseling', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data konseling <strong>' . $topik . '</strong> berhasil dibuat.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
            redirect('admin/konseling');
        }
    }

    public function update_konseling()
    {
        $id     = $this->input->post('id');

        $data = [
            'topik' => $this->input->post('topik'),
            'solusi' => $this->input->post('solusi')
        ];
        $this->db->where('id', $id);
        $this->db->update('konseling', $data);

        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data konseling <strong>' . $this->input->post('topik') . '</strong> berhasil diubah.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
            </div>'
        );
        redirect('admin/konseling');
    }

    public function balas_konseling()
    {
        $id_konseling = $this->input->get('id');
        $id_konseling = $this->secure->decrypt($id_konseling);
        $data['menu'] = 'menu-7';
        $data['title'] = 'Konseling';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        $data['konseling'] =  $this->db->get_where('konseling', ['id' => $id_konseling])->row_array();
        $data['balas_konseling'] =  $this->db->get_where('balas_konseling', ['role_konseling' => $id_konseling]);

        if ($data['konseling']['status']  !== 'Respon') {
            $this->db->set('status', 'Terbaca');
            $this->db->where('id', $id_konseling);
            $this->db->update('konseling');
        }

        $this->form_validation->set_rules('balasan', 'Balasan', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('konseling/balas_konseling', $data);
        } else {

            $this->db->set('status', 'Respon');
            $this->db->where('id', $id_konseling);
            $this->db->update('konseling');

            $id = $this->input->post('id');
            $id_siswa = $data['konseling']['id_siswa'];

            $tgl = date('Y-m-d');
            $data = [
                'pengirim'  => 'Pegawai',
                'id_peng'   => $this->input->post('nama'),
                'id_siswa' => $id_siswa,
                'balasan'   => $this->input->post('balasan'),
                'tgl'       => $tgl,
                'waktu'     => date('h:i:s'),
                'role_konseling' => $id
            ];
            $this->db->insert('balas_konseling', $data);

            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Balasan Terkirim!
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/konseling/balas_konseling?id=' . $this->secure->encrypt($id_konseling) . '');
        }
    }

    public function tutup_konseling()
    {
        $tgl = date('Y-m-d');
        $id    = $this->input->post('id');
        $nama  = $this->input->post('siswa');
        $topik  = $this->input->post('topik');
        $penutup = $this->input->post('penutup');
        $data = [
            'tgl_tutup' => $tgl,
            'penutup' => $penutup,
            'status' => 'Selesai'
        ];
        $this->db->where('id', $id);
        $this->db->update('konseling', $data);

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data Konseling <strong>' . $topik . '</strong> dari <strong>' . $nama . '</strong> berhasil ditutup.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/konseling');
     
    }

    public function hapus_konseling()
    {
      $id = $this->input->get('id');
      $this->db->delete('konseling', ['id' => $id]);
      $this->db->delete('balas_konseling', ['role_konseling' => $id]);
      $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
              Data Konseling berhasil dihapus
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/konseling');
    }

}
    