<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Periode extends CI_Controller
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
        $data['title'] = 'Data Periode';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();

        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }

        $this->db->order_by('id', 'ASC');
        $data['period'] =  $this->db->get('period')->result_array();

        $this->form_validation->set_rules('period_start', 'Periode Awal', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('period', $data);
        } else {

            $data = [
                'period_start' =>  $this->input->post('period_start'),
                'period_end' => $this->input->post('period_end'),
                'period_status' => $this->input->post('status')

            ];
            $this->db->insert('period', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data periode berhasil ditambahkan.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/periode');
        }
    }

    
    public function update_periode()
    {
        $id    = $this->input->post('id');
        if(!empty($this->input->post('period_end'))){
            $period_end = $this->input->post('period_end');
        }else{
            $period_end = $this->input->post('period_start')+1;
        }

        $data = [
            'period_start' =>  $this->input->post('period_start'),
            'period_end' => $period_end,
            'period_status' => $this->input->post('status')

        ];
        $this->db->where('id', $id);
        $this->db->update('period', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data period berhasil diupdate
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/periode');
    }

    
  public function hapus_periode()
  {
    $id = $this->input->get('id');
    $this->db->delete('period', array('id' => $id));
    $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data periode berhasil dihapus
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
    redirect('admin/periode');
  }

}