<?php
if (!defined("BASEPATH")) exit("No direct script access allowed");

class Template {
    protected $CI;

    public function __construct() {
        // Assign the CodeIgniter super-object
        $this->CI =& get_instance();
    }

    public function load_index_admin($view_name, $params = array()) {
        $user = sess_user_admin();
        
        $this->CI->load->view('template/header', $params);
        if ($user['role_id'] !== '1') {
            $this->CI->load->view('template/sidebar_pegawai', $params);
        }else{
            $this->CI->load->view('template/sidebar_admin', $params);
        }
        $this->CI->load->view('template/topbar_admin', $params);
        
        if ($user['role_id'] !== '1') {
            $this->CI->load->view('pegawai/'. $view_name, $params);
        }else{
            $this->CI->load->view('admin/'. $view_name, $params);
        }
        $this->CI->load->view('template/footer_admin');
    }

    public function load_admin($view_name, $params = array()) {
        $user = sess_user_admin();
        
        $this->CI->load->view('template/header', $params);
        if ($user['role_id'] !== '1') {
            $this->CI->load->view('template/sidebar_pegawai', $params);
        }else{
            $this->CI->load->view('template/sidebar_admin', $params);
        }
        $this->CI->load->view('template/topbar_admin', $params);
        $this->CI->load->view('admin/' . $view_name, $params);
        $this->CI->load->view('template/footer_admin');
    }

    public function load_siswa($view_name, $params = array()) {
        $user = sess_user_admin();
        
        $this->CI->load->view('template/header', $params);
        $this->CI->load->view('template/sidebar', $params);
        $this->CI->load->view('template/topbar', $params);
        $this->CI->load->view('siswa/' . $view_name, $params);
        $this->CI->load->view('template/footer');
    }

    public function load_pegawai($view_name, $params = array()) {
        $this->CI->load->view('template/header', $params);
        $this->CI->load->view('template/sidebar_pegawai', $params);
        $this->CI->load->view('template/topbar_admin', $params);
        $this->CI->load->view('pegawai/'.$view_name, $params);
        $this->CI->load->view('template/footer_admin');
    }

    public function load_penggajian($view_name, $params = array()) {
        $user = sess_user_admin();
        
        $this->CI->load->view('template/header', $params);
        if ($user['role_id'] !== '1') {
            $this->CI->load->view('template/sidebar_pegawai', $params);
        }else{
            $this->CI->load->view('template/sidebar_admin', $params);
        }
        $this->CI->load->view('template/topbar_admin', $params);
        if ($user['role_id'] !== '1' && $user['role_id'] !== '3') {
            $this->CI->load->view('pegawai/'.$view_name, $params);
        }else{
            $this->CI->load->view('admin/penggajian/'.$view_name, $params);
        }
        $this->CI->load->view('template/footer_admin');
    }


}

?>
