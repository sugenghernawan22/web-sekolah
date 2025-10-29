<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('notif_admin')) {
    function notif_admin() {
        $ci = get_instance();
        $user = $ci->db->get_where('pegawai', ['email' => $ci->session->userdata('email')])->row();

        if ($user->role_id == '4'){
            $data_kelas = $ci->db->get_where('kelas_pengajar', ['id_peng' => $user->id])->result_array();
            $id_kelas = array_column($data_kelas, "id_kelas");
            $ci->db->where_in('id_kelas', $id_kelas);
        }
        
        $notif_izin = $ci->db->get_where('perizinan', ['status' => 'Pending'])->num_rows();
        $notif_konseling = $ci->db->get_where('konseling', ['status' => 'Pending', 'id_peng' => $user->id])->num_rows();
        $notif_ppdb = $ci->db->get_where('ppdb', ['status' => '0'])->num_rows();
        $notif_kontak = $ci->db->get_where('kontak', ['status' => 1])->num_rows();

        return (object) [
            'notif_izin' => $notif_izin,
            'notif_konseling' => $notif_konseling,
            'notif_ppdb' => $notif_ppdb,
            'notif_kontak' => $notif_kontak,
        ];
    }
}

if (!function_exists('notif_siswa')) {
    function notif_siswa() {
        $ci = get_instance();
        $user = $ci->db->get_where('siswa', ['nis' => $ci->session->userdata('nis')])->row();

        $notif_izin      = $ci->db->get_where('perizinan', ['status' => 'Proses', 'id_siswa' => $user->id])->num_rows();
        $notif_konseling = $ci->db->get_where('konseling', ['status' => 'Respon', 'id_siswa' => $user->id])->num_rows();

        return (object) [
            'notif_izin' => $notif_izin,
            'notif_konseling' => $notif_konseling,
        ];
    }
}

if (!function_exists('sess_expired')) {
    function sess_expired() 
    {
        $ci = get_instance();
        $date = date('Y-m-d');
        $ci->db->where('expired <', $date);
        $izin = $ci->db->get('perizinan')->result_array();
        
        foreach($izin as $z){
            $sis = $ci->db->get_where('siswa', ['id' => $z['id_siswa']])->row_array();
            $data_izin = $ci->db->get_where('data_perizinan', ['id' => $z['id_izin']])->row_array();
            
            // Check if $sis and $data_izin are not null
            if ($sis !== null && $data_izin !== null) {
                $sum = $sis['point'] - $data_izin['point'];
                if($z['status'] == 'Proses'){
                    $ci->db->set('point', max($sum, 0));
                    $ci->db->where('id', $sis['id']);
                    $ci->db->update('siswa');

                    $ci->db->set('status', 'Expired');
                    $ci->db->where('id_siswa', $sis['id']);
                    $ci->db->update('perizinan');
                }
            }
        }
    }
}


?>
