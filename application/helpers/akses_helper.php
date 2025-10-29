<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('is_logged_in_admin')) {
    function is_logged_in_admin()
    {
        $ci = get_instance();
        
        $email = $ci->session->userdata('email');
        $role_id = $ci->session->userdata('role_id');

        $ci->db->where('email', $email);
        $ci->db->where('role_id', $role_id);
        $user = $ci->db->get('pegawai')->row();

        if ($user) {
            if ($email !== $user->email || $role_id !== $user->role_id) {
                $ci->session->unset_userdata('email');
                $ci->session->unset_userdata('role_id');
                delete_cookie('remember_me_admin');

                $ci->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Silahkan login terlebih dahulu!
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button></div>');
                redirect('auth/admin');
            }
        } else {
            $ci->session->unset_userdata('email');
            $ci->session->unset_userdata('role_id');
            delete_cookie('remember_me_admin');

            $ci->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            Silahkan login terlebih dahulu!
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span></button></div>');
            redirect('auth/admin');
        }
    }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in()
    {
        $ci = get_instance();
        
        $nis = $ci->session->userdata('nis');
        $role_id = $ci->session->userdata('role_id');

        $ci->db->where('nis', $nis);
        $ci->db->where('role_id', $role_id);
        $user = $ci->db->get('siswa')->row();

        if ($user) {
            if ($nis !== $user->nis || $role_id !== $user->role_id) {
                $ci->session->unset_userdata('nis');
                $ci->session->unset_userdata('role_id');
                delete_cookie('remember_me');

                $ci->session->set_flashdata('message', 
                '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                Silahkan login terlebih dahulu!
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
                redirect('auth');
            }
        } else {
            $ci->session->unset_userdata('nis');
            $ci->session->unset_userdata('role_id');
            delete_cookie('remember_me');

            $ci->session->set_flashdata('message', 
            '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            Silahkan login terlebih dahulu!
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>');
            redirect('auth');
        }
    }
}

if (!function_exists('sess_user_admin')) {
    function sess_user_admin()
    {
        $ci = get_instance();
        $array = $ci->db->get_where('pegawai', ['email' => $ci->session->userdata('email')]);
        return $array->row_array();
    }
}

if (!function_exists('sess_user_siswa')) {
    function sess_user_siswa()
    {
        $ci = get_instance();
        $array = $ci->db->get_where('siswa', ['nis' => $ci->session->userdata('nis')]);
        return $array->row_array();
    }
}