<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Box\Spout\Writer\Common\Creator\WriterEntityFactory;
use Box\Spout\Common\Entity\Row;
use Box\Spout\Reader\Common\Creator\ReaderEntityFactory;

class Export_data extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
        $this->load->model('Export_model');
    }

    public function index()
    {
        $segmen = $this->input->get('page');
        
        // Fetch data based on segment
        if ($segmen == 'ppdb') {
            $get = $this->Export_model->getPPDB();
        } else {
            $get = $this->Export_model->getAll();
        }
        
        // Check if there is data to export
        if ($get->num_rows() > 0) {
            // Initialize PhpSpreadsheet writer
            $writer = WriterEntityFactory::createXLSXWriter();
            
            // Determine filename and open writer
            $filename = ($segmen == 'ppdb') ? "data_ppdb.xlsx" : "data_siswa.xlsx";
            $writer->openToBrowser($filename);
            
            // Define header row
            $header = [
                'No', 'Nik', 'Nis', 'Nama', 'Email', 'No Hp', 'Jenis Kelamin', 'Tanggal lahir',
                'Provinsi', 'Kabupaten', 'Alamat', 'Nama Ayah', 'Nama Ibu', 'Pek Ayah', 'Pek Ibu',
                'Nama Wali', 'Pek Wali', 'Peng Ortu/Wali', 'Nomor telepon', 'Tahun Masuk', 'Sekolah Asal',
                'Kelas Lama', 'Pendidikan', 'Kejuruan', 'Kelas'
            ];
            
            // Add header row
            $headerRow = WriterEntityFactory::createRow(array_map(function($item) {
                return WriterEntityFactory::createCell($item);
            }, $header));
            
            $writer->addRow($headerRow);
            
            // Process data rows
            $no = 1;
            foreach ($get->result() as $key) {
                // Format fields as needed
                $th_msk = ''; // initialize
                
                $thn_msk = $this->db->get_where('period', ['id' => $key->thn_msk])->row_array();
                if ($thn_msk) {
                    $th_msk = $thn_msk['period_start'].'/'.$thn_msk['period_end'];
                }
                
                $jenkel = ($key->jk == 'L') ? 'Laki-Laki' : 'Perempuan';
                
                $pend = $this->db->get_where('data_pendidikan', ['id' => $key->id_pend])->row_array();
                $majors = ($pend['majors'] == 1) ? $this->db->get_where('data_jurusan', ['id' => $key->id_majors])->row('nama') : '-';
                
                $kelas = $this->db->get_where('data_kelas', ['id' => $key->id_kelas])->row('nama');
                
                // Create data row
                $dataRow = [
                    $no++,
                    $key->nis ?? '',
                    $key->nik ?? '',
                    $key->nama ?? '',
                    $key->email ?? '',
                    $key->no_hp ?? '',
                    $jenkel,
                    $key->ttl ?? '',
                    $key->prov ?? '',
                    $key->kab ?? '',
                    $key->alamat ?? '',
                    $key->nama_ayah ?? '',
                    $key->nama_ibu ?? '',
                    $key->pek_ayah ?? '',
                    $key->pek_ibu ?? '',
                    $key->nama_wali ?? '',
                    $key->pek_wali ?? '',
                    $key->peng_ortu ?? '',
                    $key->no_telp ?? '',
                    $th_msk,
                    $key->sekolah_asal ?? '',
                    $key->kelas ?? '',
                    $pend['nama'] ?? '',
                    $majors,
                    $kelas ?? ''
                ];
                
                // Add data row to writer
                $rowData = WriterEntityFactory::createRow(array_map(function($item) {
                    return WriterEntityFactory::createCell($item);
                }, $dataRow));
                
                $writer->addRow($rowData);
            }
            
            // Close the writer
            $writer->close();
        } else {
            echo "Data tidak ditemukan";
        }
    }
    
}