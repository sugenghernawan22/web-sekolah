<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Payment extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
    }

    public function index()
    {
        $data['menu'] = 'website';
        $data['title'] = 'Payment Gateway';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();
        
        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }

        $data['payment'] =  $this->db->get('payment')->result_array();

        $this->form_validation->set_rules('api_key', 'Api Key', 'required');
        
        if ($this->form_validation->run() == false) {
            $this->template->load_admin('website/payment', $data);
        } else {
            $id = $this->input->post('id');
            $update = [
                'kode_merchant' => $this->input->post('kode_merchant'),
                'api_key'       => $this->input->post('api_key'),
                'private_key'   => $this->input->post('private_key'),
                'mode'          => $this->input->post('mode')
            ];

            $this->db->where('id', $id);
            $this->db->update('payment', $update);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> Payment gateway berhasil di update..
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
            redirect('admin/website/payment');
        }
    }
}