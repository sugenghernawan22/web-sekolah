<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Month extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
        $this->load->model('Main_model');
    }

    public function index()
    {
        $data['menu'] = 'menu-2';
        $data['title'] = 'Data Bulan';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();

        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }

        $this->db->order_by('id', 'ASC');
        $data['month'] =  $this->db->get('month')->result_array();

        $this->form_validation->set_rules('bulan', 'Bulan', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('month', $data);
        } else {
            $nama = $this->input->post('bulan');

            $data = [
                'month_name' => $nama,
            ];
            $this->db->insert('month', $data);
                    $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data bulan <strong>' . $nama . '</strong> berhasil ditambahkan.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/month');
        }
    }
    
    public function update_data_month()
    {
        $id    = $this->input->post('id');
        $nama  = $this->input->post('bulan');
        $data = [
            'month_name' => $nama
        ];
        $this->db->where('id', $id);
        $this->db->update('month', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data bulan <strong>' . $nama . '</strong> berhasil diupdate
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/month');
    }

    public function hapus_data_month()
    {
        $id = $this->input->get('id');
        $this->db->delete('month', array('id' => $id));
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data bulan berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/month');
    }
}