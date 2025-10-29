<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Data_divisi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
    }

    public function index()
    {
        $data['menu'] = 'menu-2';
        $data['title'] = 'Level Divisi';
        $data['user'] = sess_user_admin();
        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }
        $data['web'] =  $this->db->get('website')->row_array();

        $this->db->order_by('id', 'DESC');
        $data['gaji'] =  $this->db->get('data_divisi')->result_array();

        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('gaji', 'Gaji', 'required');
        $this->form_validation->set_rules('tunjangan', 'Tunjangan', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('data/divisi', $data);
        } else {
            $nama = $this->input->post('nama');
            $this->db->where('nama', $nama);
            $cek_data =  $this->db->get('data_divisi')->row_array();

            if (!empty($cek_data['nama'])) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Data gaji <strong>' . $nama . '</strong> Sudah Ada.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
              </div>');
                redirect('admin/data_divisi');
            }

            $data = [
                'nama' => $nama,
                'gaji' => $this->input->post('gaji'),
                'tunjangan' => $this->input->post('tunjangan'),
                'role_id' => $this->input->post('level')

            ];
            $this->db->insert('data_divisi', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data Potongan <strong>' . $nama . '</strong> berhasil ditambahkan.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
            redirect('admin/data_divisi');
        }
    }

    
    public function update_data_divisi()
    {
        $id    = $this->input->post('id');
        $nama  = $this->input->post('nama');
        $data = [
            'nama' => $nama,
            'gaji' => $this->input->post('gaji'),
            'tunjangan' => $this->input->post('tunjangan'),
            'role_id' => $this->input->post('level')
        ];
        $this->db->where('id', $id);
        $this->db->update('data_divisi', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data divisi <strong>' . $nama . '</strong> berhasil diupdate
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/data_Divisi');
    }

    public function hapus_divisi()
    {
        $id = $this->input->get('id');
        $this->db->delete('data_divisi', ['id' => $id]);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Divisi berhasil dihapus.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/data_divisi');
    }
}