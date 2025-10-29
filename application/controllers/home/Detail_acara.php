<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Detail_acara extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_home');
    }

    public function view($slug)
    {
        $data['menu'] = 'acara';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['home'] =  $this->db->get('home')->row_array();
        
        $params['slug'] = $slug;
        $data['data'] =  $this->M_home->get_acara($params);
        $data['kategori'] =  $this->db->get('kategori_acara')->result_array();
        $this->db->where_not_in('slug', $slug);
        $data['acara_lain'] =  $this->db->get('acara', '5')->result_array();

        $this->load->view('frontend/header', $data);
        $this->load->view('frontend/detail_acara', $data);
        $this->load->view('frontend/footer', $data);
    }
}
