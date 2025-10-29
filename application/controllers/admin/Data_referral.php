<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Data_referral extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
        $this->load->model(['Student_model']);
    }

    public function index()
    {
        $data['menu'] = 'reff';
        $data['title'] = 'Data Referral';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        $this->db->order_by('id', 'DESC');
        $data['ppdb'] =  $this->Student_model->get_ppdb(['kode_reff' => $data['user']['kode_reff']]);

        $data['inv'] = $this->Student_model->get_ppdb(['inv_sum' => 'PAID']);
        $data['non_inv'] = $this->Student_model->get_ppdb(['not_inv_sum' => 'PAID']);

        $this->template->load_pegawai('referral', $data);
    }
}