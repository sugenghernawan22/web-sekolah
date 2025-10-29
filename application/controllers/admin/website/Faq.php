<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Faq extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
    }

    public function index()
    {
        $data['menu'] = 'website';
        $data['title'] = 'FAQ';
        $data['user'] = sess_user_admin();
        if ($data['user']['role_id'] !== '1') {
            redirect('admin/dashboard');
        }
        $data['web'] =  $this->db->get('website')->row_array();
        
        $this->db->order_by('role', 'asc');
        $data['faq'] =  $this->db->get('faq')->result_array();

        $this->form_validation->set_rules('pertanyaan', 'Pertanyaan', 'required');
        $this->form_validation->set_rules('jawaban', 'Jawaban', 'required');
        
         if ($this->form_validation->run() == false) {
            $this->template->load_admin('website/faq', $data);
        } else {
              $data = [
                'pertanyaan'    => $this->input->post('pertanyaan'),
                'jawaban'       => $this->input->post('jawaban'),
                'role'          => $this->input->post('role')
            ];

            $this->db->insert('faq', $data);
               $this->session->set_flashdata(
                'message',
                '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> FAQ berhasil di tambahkan..
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>'
            );
            redirect('admin/website/faq');
        }
    }

    public function update_faq()
    {
        $id = $this->input->post('id');
        $data = [
            'pertanyaan'    => $this->input->post('pertanyaan'),
            'jawaban'       => $this->input->post('jawaban'),
            'role'          => $this->input->post('role')
        ];
        
        $this->db->where('id', $id);
        $this->db->update('faq', $data);
        
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Faq berhasil di update.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>');
        
        redirect('admin/website/faq');
    }

    
    public function hapus_faq()
    {
        $id = $this->input->get('id');
        $this->db->where('id', $id);
        $this->db->delete('faq');
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data FAQ berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/website/faq');
    }

}