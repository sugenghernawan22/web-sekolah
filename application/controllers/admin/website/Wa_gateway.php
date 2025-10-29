<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Wa_gateway extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
    }

    public function index()
    {
        $data['menu'] = 'website';
        $data['title'] = 'WA Gateway';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();

        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }

        $data['wa_gateway'] =  $this->db->get('wa_gateway')->result_array();

        $this->form_validation->set_rules('url', 'Url Gate', 'required');
        $this->form_validation->set_rules('nomor_hp', 'Nomor HP', 'required');
        $this->form_validation->set_rules('api_key', 'Api Key', 'required');
        // $this->form_validation->set_rules('number_key', 'Number Key', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('website/wa_gateway', $data);
        } else {
            $id = $this->input->post('id');

            $update = [
                'url'        => $this->input->post('url'),
                'nomor_hp'   => $this->input->post('nomor_hp'),
                'api_key'    => $this->input->post('api_key'),
            ];

            $this->db->where('id', $id);
            $this->db->update('wa_gateway', $update);
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> WA gateway berhasil di update..
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>'
            );
            redirect('admin/website/wa_gateway');
        }
    }


    public function test_wa_gate()
    {
        $this->form_validation->set_rules('nomor', 'Nomor Penerima', 'required');
        $this->form_validation->set_rules('pesan', 'Isi Pesan', 'required');
        if ($this->form_validation->run() == false) {
            redirect('admin/website/wa_gateway');
        }else{
            $no =  $this->input->post('nomor');
            $pesan = $this->input->post('pesan');

            wa_api($no, $pesan);

            $this->session->set_flashdata('messageTest', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> Berhasil mengirim pesan WA gateway..
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
            redirect('admin/website/wa_gateway');
        }
    }

}