<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_home extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }


    function get_acara($params = array())
    {
        if (isset($params['slug'])) {
            $this->db->where('acara.slug', $params['slug']);
        }
        $this->db->select('acara.*, kategori_acara.nama as nama_kat, pegawai.nama as nama_peng');
        $this->db->join('kategori_acara', 'kategori_acara.id = acara.id_kat', 'left');
        $this->db->join('pegawai', 'pegawai.id = acara.id_peng', 'left');
        $res = $this->db->get('acara');
        if (isset($params['slug'])) {
            return $res->row();
        } else {
            return $res->result_array();
        }
    }

    function get_gallery($params = array())
    {
        if (isset($params['slug'])) {
            $this->db->where('gallery.slug', $params['slug']);
        }
        $this->db->select('gallery.*, kategori_gallery.nama as nama_kat, pegawai.nama as nama_peng');
        $this->db->join('kategori_gallery', 'kategori_gallery.id = gallery.id_kat', 'left');
        $this->db->join('pegawai', 'pegawai.id = gallery.id_peng', 'left');
        $res = $this->db->get('gallery');
        if (isset($params['slug'])) {
            return $res->row();
        } else {
            return $res->result_array();
        }
    }

    function daftar_acara($limit, $start)
    {
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get('acara', $limit, $start);
        return $query;
    }

    function daftar_acara_kat($limit, $start, $uniq)
    {
        $data_kat =  $this->db->get_where('kategori_acara', ['uniq' => $uniq])->row_array();
        $this->db->where('id_kat', $data_kat['id']);
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get('acara', $limit, $start);
        return $query;
    }


    function daftar_gallery($limit, $start)
    {
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get('gallery', $limit, $start);
        return $query;
    }

    function daftar_gallery_kat($limit, $start, $uniq)
    {
        $data_kat =  $this->db->get_where('kategori_gallery', ['uniq' => $uniq])->row_array();
        $this->db->where('id_kat', $data_kat['id']);
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get('gallery', $limit, $start);
        return $query;
    }

    public function count_all_gallery() {
        return $this->db->count_all('gallery');
    }
}
