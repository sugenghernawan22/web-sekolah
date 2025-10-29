<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kontak extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
    }

    public function index()
    {
        $data['menu'] = 'kontak';
        $data['title'] = 'Data Kontak';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        $this->db->order_by('id', 'DESC');
        $data['kontak'] =  $this->db->get('kontak')->result_array();

        $this->db->where('status', 1);
        $kontak =  $this->db->get('kontak')->row_array();

       if ($kontak != null && $kontak['status']) {
            $this->db->set('status', 2);
            $this->db->update('kontak');
        }

        $this->template->load_admin('website/kontak', $data);
    }

    public function balas_kontak()
    {
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');

        if ($this->form_validation->run() == false) {
            redirect('admin/kontak');
        } else {

            $id = $this->input->post('id');
            $email = $this->input->post('email');
            $subjek = $this->input->post('subjek');
            $pesan = $this->input->post('pesan');

            $this->email_send->sendEmail($id, $email, $subjek, $pesan, 'balas');

            $this->db->set('status', 3);
            $this->db->where('id', $id);
            $this->db->update('kontak');

            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Berhasil!</strong> Email berhasil di kirim ke' . $email . '.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/kontak');
        }
    }

    public function hapus_kontak()
    {
        $id = $this->input->get('id');
        $this->db->delete('kontak', ['id' => $id]);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Kontak berhasil dihapus.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
                </div>');
        redirect('admin/kontak');
    }
  
}