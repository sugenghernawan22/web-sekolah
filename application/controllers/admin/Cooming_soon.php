<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cooming_soon extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
    }

    public function index()
    {
        $data['menu'] = 'cooming_soon';
        $data['title'] = 'Cooming Soon';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        $this->load->view('template/header', $data);
        if ($data['user']['role_id'] !== '1') {
            $this->load->view('template/sidebar_pegawai', $data);
        }else{
            $this->load->view('template/sidebar_admin', $data);
        }
        $this->load->view('template/topbar_admin', $data);
        $this->load->view('cooming_soon', $data);
        $this->load->view('template/footer_admin');
    }
}