<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Laporan_model extends CI_Model
{
 
    function absensi_pegawai($params = array())
    {

        if (isset($params['tgl_awal']) && isset($params['tgl_akhir'])) {
            if (!empty($params['tgl_awal']) && !empty($params['tgl_akhir'])) {
                $this->db->where('absen_pegawai.tgl >=', $params['tgl_awal']);
                $this->db->where('absen_pegawai.tgl <=', $params['tgl_akhir']);
            }
        }
        if (isset($params['divisi'])) {
            $this->db->where('pegawai.id_divisi', $params['divisi']);
        }
        
        $this->db->select('pegawai.*, pegawai.nama as nama_pegawai, data_divisi.nama as nama_divisi');
        $this->db->join('data_divisi', 'data_divisi.id = pegawai.id_divisi', 'left');
        $this->db->join('absen_pegawai', 'absen_pegawai.id_peng = pegawai.id', 'left');
        $this->db->where('pegawai.role_id !=', '1');
        $res = $this->db->get('pegawai');
        return $res->result_array();
    }
 
    function absensi_persiswa($params = array())
    {
        if (isset($params['id'])) {
            $this->db->where('absen.id', $params['id']);
        }

        if (isset($params['id_siswa'])) {
            $this->db->where('siswa.id', $params['id_siswa']);
        }

        if (isset($params['tgl_awal']) && isset($params['tgl_akhir'])) {
            if (!empty($params['tgl_awal']) && !empty($params['tgl_akhir'])) {
                $this->db->where('absen.tgl >=', $params['tgl_awal']);
                $this->db->where('absen.tgl <=', $params['tgl_akhir']);
            }
        }

        $this->db->where('daftar_absen.status', 'Selesai');

        $this->db->select('absen.*');
        $this->db->select('siswa.nis, siswa.nama as nama_siswa,
            siswa.id_pend, data_pendidikan.nama as pend_name,
            siswa.id_majors, data_jurusan.nama as majors_name,
            siswa.id_kelas, data_kelas.nama as class_name,
        ');
        $this->db->join('daftar_absen', 'daftar_absen.id = absen.role_absen', 'left');
        $this->db->join('siswa', 'siswa.id = absen.id_siswa', 'left');
        $this->db->join('data_pendidikan', 'data_pendidikan.id = siswa.id_pend', 'left');
        $this->db->join('data_jurusan', 'data_jurusan.id = siswa.id_majors', 'left');
        $this->db->join('data_kelas', 'data_kelas.id = siswa.id_kelas', 'left');
        $res = $this->db->get('absen');
        if (isset($params['id'])) {
            return $res->row();
        } else {
            return $res->result_array();
        }
    }
}