<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penggajian extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
        $this->load->model('Kredit_model');
    }

    public function index()
    {
        $data['menu'] = 'gaji';
        $data['title'] = 'Penggajian';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();

        if ($data['user']['role_id'] !== '1' && $data['user']['role_id'] !== '3') {
            $this->db->where('id_peng', $data['user']['id']);
        }
        $this->db->order_by('id', 'DESC');
        $data['penggajian'] =  $this->db->get('penggajian')->result_array();

        $this->form_validation->set_rules('tgl_awal', 'Tanggal Awal', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_penggajian('penggajian', $data);
        } else {
            if ($data['user']['role_id'] !== '1' && $data['user']['role_id'] !== '3') {
                redirect('admin/dashboard');
            }
            $tgl_awal = $this->input->post('tgl_awal');
            $tgl_akhir = $this->input->post('tgl_akhir');

            $cek_kar = $this->db->get_where('pegawai', ['status' => '1', 'role_id !=' => 1])->result_array();

            foreach ($cek_kar as $a) {
                $data = [
                    'id_peng' => $a['id'],
                    'id_divisi' => $a['id_divisi'],
                    'tgl_awal' => $tgl_awal,
                    'tgl_akhir' => $tgl_akhir,
                    'status' => 0,
                ];
                $this->db->insert('penggajian', $data);
            }

            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data Penggajian berhasil di tambahkan.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
            redirect('admin/penggajian');
        }
    }


    public function batal_penggajian()
    {
        $id    = $this->input->get('id');
        $cek = $this->db->get_where('penggajian', ['id' => $id])->row_array();
        $nama = $this->db->get_where('pegawai', ['id' => $cek['id_peng']])->row_array();

        $this->db->set('status', 0);
        $this->db->where('id', $id);
        $this->db->update('penggajian');

        //Status Lunas
        $get_cicilan = $this->db->get_where('data_cicilan', ['id_peng' => $cek['id_peng'], 'tenor' => 0])->row_array();
        if ($get_cicilan['tenor'] == 0) {
            $this->db->set('tgl_lunas', 0);
            $this->db->set('status', 'Belum Lunas');
            $this->db->where('id_peng', $nama['id']);
            $this->db->where('tenor', 0);
            $this->db->update('data_cicilan');
        }

        $this->db->set('tenor', 'tenor+1', FALSE);
        $this->db->where('id_peng', $nama['id']);
        $this->db->update('data_cicilan');

        $kredit = $this->db->get_where('kredit', ['gaji' => 1, 'user_user_id' => $id])->row_array();
      
        $this->db->where('kredit_id', $kredit['kredit_id']);
        $this->db->delete('kredit');
        
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data penggajian <strong>' . $nama['nama'] . '</strong> berhasil di batalkan.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/penggajian');
    }

    public function update_penggajian()
    {
        $id = $this->input->post('id');
        $id_peng = $this->input->post('id_peng');
        $nama = $this->db->get_where('pegawai', ['id' => $id_peng])->row_array();

        //sum hdir
        $get_penggajian = $this->db->get_where('penggajian', ['id' => $id])->row_array();
        $tgl_akhir = $get_penggajian['tgl_akhir'];
        
        $this->db->set('tgl_akhir', $tgl_akhir);
        $this->db->set('status', 1);
        $this->db->where('id', $id);
        $this->db->update('penggajian');

        $this->db->set('tenor', 'tenor-1', FALSE);
        $this->db->where('id_peng', $nama['id']);
        $this->db->update('data_cicilan');

        //Status Lunas
        $get_cicilan = $this->db->get_where('data_cicilan', ['id_peng' => $id_peng, 'tenor' => 0])->row_array();
        if($get_cicilan){
            if ($get_cicilan['tenor'] == 0) {
                $tgl = date('Y-m-d');
                $this->db->set('tgl_lunas', $tgl);
                $this->db->set('status', 'Lunas');
                $this->db->where('id_peng', $nama['id']);
                $this->db->where('tenor', 0);
                $this->db->update('data_cicilan');
            }
        }

        $guru = $this->db->get_where('pegawai', ['id' => $id_peng])->row_array();
        $divisi = $this->db->get_where('data_divisi', ['id' => $nama['id_divisi']])->row_array();
        $data_cicilan = $this->db->get_where('data_cicilan', ['id_peng' => $id_peng, 'tenor !=' => 0])->result_array();
        $penggajian = $this->db->get('penggajian')->result_array();

        foreach($penggajian as $d){
            $this->db->where('tgl >=', $d['tgl_awal']);
            $this->db->where('tgl <=', $d['tgl_akhir']);
            $this->db->where('id_peng', $d['id_peng']);
            $this->db->where('status', '1');
            $sum_hadir = $this->db->get('absen_pegawai')->num_rows();
            //sum Total Jam
            $this->db->select_sum('sum_jam');
            $this->db->where('tgl >=', $d['tgl_awal']);
            $this->db->where('tgl <=', $d['tgl_akhir']);
            $sum_jam = $this->db->get_where('absen_pegawai', ['id_peng' => $d['id_peng']])->row_array();
        }

        $sum = 0;
        foreach($data_cicilan as $c){
            $sum += $c['nominal'];
        }

        $jumlah_gaji = $divisi['gaji'] + $divisi['tunjangan'] + $guru['intensif'] * $sum_hadir + $guru['nominal_jam'] * $sum_jam['sum_jam'];
        $sum_bkst = $guru['bpjs'] + $guru['koperasi'] + $guru['simpanan'] + $guru['tabungan'];
        $total_diterima = $jumlah_gaji - $sum - $sum_bkst;
        $params['kredit_date'] = date('Y-m-d');
        $params['kredit_value'] = $total_diterima;
        $params['user_user_id'] = $id;
        $params['kredit_desc'] = 'Penggajian';
        $params['kredit_input_date'] = date('Y-m-d H:i:s');
        $params['kredit_last_update'] = date('Y-m-d H:i:s');
        $params['gaji'] = 1;
        $this->Kredit_model->add($params);

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Penggajian <strong>' . $nama['nama'] . '</strong> berhasil diupdate.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/penggajian');
    }

    
    public function data_cicilan()
    {
        $data['menu'] = 'gaji';
        $data['title'] = 'Data cicilan';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();
        
        if ($data['user']['role_id'] !== '1' && $data['user']['role_id'] !== '3') {
            redirect('admin/dashboard');
        }

        $this->db->order_by('id', 'DESC');
        $data['cicilan'] =  $this->db->get('data_cicilan')->result_array();

        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('pegawai', 'Nama Pegawai', 'required');
        $this->form_validation->set_rules('nominal', 'Nominal', 'required');
        $this->form_validation->set_rules('tenor', 'Tenor', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('penggajian/data_cicilan', $data);
        } else {
            $nama = $this->input->post('nama');
            $id_peng = $this->input->post('pegawai');
            $this->db->where('nama', $nama);
            $this->db->where('id_peng', $id_peng);
            $cek_data =  $this->db->get('data_cicilan')->row_array();

            $this->db->where('id', $id_peng);
            $cek_peng =  $this->db->get('pegawai')->row_array();

            if (!empty($cek_data['nama'])) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Data cicilan <strong>' . $nama . '</strong> dengan nama <strong>' . $cek_peng['nama'] . '</strong> Sudah Ada.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
              </div>');
                redirect('admin/penggajian/data_cicilan');
            }

            $data = [
                'nama' => $nama,
                'id_peng' => $id_peng,
                'nominal' =>  $this->input->post('nominal'),
                'tenor' =>  $this->input->post('tenor')
            ];
            $this->db->insert('data_cicilan', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data cicilan <strong>' . $nama . '</strong> dengan nama <strong>' . $cek_peng['nama'] . '</strong> berhasil ditambahkan.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
            redirect('admin/penggajian/data_cicilan');
        }
    }

    
    public function update_data_cicilan()
    {
        $id    = $this->input->post('id');
        $nama = $this->input->post('nama');
        $peng = $this->input->post('pegawai');
        if (!empty($peng)) {
            $pegawai = $this->input->post('pegawai');
        } else {
            $pegawai = $this->input->post('pegawai1');
        }

        $this->db->where('id', $pegawai);
        $cek_peng =  $this->db->get('pegawai')->row_array();

        $data = [
            'nama' => $nama,
            'id_peng' => $pegawai,
            'nominal' =>  $this->input->post('nominal'),
            'tenor' =>  $this->input->post('tenor')
        ];
        $this->db->where('id', $id);
        $this->db->update('data_cicilan', $data);

        //Status Lunas
        $get_cicilan = $this->db->get_where('data_cicilan', ['id' => $id])->row_array();
        if ($get_cicilan['tenor'] == 0) {
            $tgl = date('Y-m-d');
            $this->db->set('tgl_lunas', $tgl);
            $this->db->set('status', 'Lunas');
            $this->db->where('id', $id);
            $this->db->update('data_cicilan');
        }
        
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data cicilan <strong>' . $nama . '</strong> dengan nama <strong>' . $cek_peng['nama'] . '</strong> berhasil diupdate
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/penggajian/data_cicilan');
    }

    
    public function hapus_penggajian()
    {
        $id = $this->input->get('id');
        $this->db->delete('penggajian', ['id' => $id]);

        $this->db->where('gaji', 1);
        $this->db->where('user_user_id', $id);
        $this->db->delete('kredit');

        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data cicilan berhasil dihapus.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/penggajian');
    }

    
    public function hapus_data_cicilan()
    {
        $id = $this->input->get('id');
        $this->db->delete('data_cicilan', ['id' => $id]);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data cicilan berhasil dihapus.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/penggajian/data_cicilan');
    }


}