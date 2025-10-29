<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        sess_expired();
        is_logged_in_admin();
        $this->load->model(['Bulan_model', 'Bebas_model', 'Bebas_pay_model', 'Kredit_model', 'Debit_model']);
    }

    public function index()
    {
        //Setting point default data semua siswa
        // $this->db->set('point', 100);
        // $this->db->update('siswa');

        $data['menu'] = '';
        $data['title'] = 'Dashboard';
        $data['user'] = sess_user_admin();

        if ($data['user']['role_id'] == '6') {
            redirect('marketing');
        }else if ($data['user']['role_id'] == '3') {
            redirect('bendahara');
        }

        $data['web'] =  $this->db->get('website')->row_array();

        $data['pendidikan'] = $this->db->get("data_pendidikan")->result_array();
        $data['about'] = $this->db->get("about")->row_array();

        $data['tot_siswa'] = $this->db->get("siswa")->num_rows();
        $data['sum_pria'] = $this->db->get_where("siswa", ['jk' => 'L'])->num_rows();
        $data['sum_wanita'] = $this->db->get_where("siswa", ['jk' => 'P'])->num_rows();

        if ($data['user']['role_id'] == '4') {
            $id_peng = $data['user']['id'];
            $data_kelas = $this->db->get_where('kelas_pengajar', ['id_peng' => $id_peng])->result_array();
            $id_kelas = array_column($data_kelas,"id_kelas");

            if(empty($data_kelas)){
                $this->session->unset_userdata('email');
                $this->session->set_flashdata(
                    'message',
                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Ops!</strong> Tidak ada data kelas pengajar.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    </div>'
                );
                redirect('auth/admin');
            }

            $this->db->where_in('id', $id_kelas);
            $data['sum_kelas'] = $this->db->get("data_kelas")->num_rows();

            $this->db->where_in('id_kelas', $id_kelas);
            $data['sum_siswa'] = $this->db->get("siswa")->num_rows();

            $this->db->where('id_peng', $id_peng);
            $data['sum_konsel'] = $this->db->get("konseling")->num_rows();

            $this->db->where_in('id_kelas', $id_kelas);
            $data['sum_izin'] = $this->db->get("perizinan")->num_rows();
            
            $this->db->where_in('id_kelas', $id_kelas);
            $data['sum_pelanggaran'] = $this->db->get("pelanggaran")->num_rows();

            $this->db->where('id_peng', $id_peng);
            $data['sum_gallery'] = $this->db->get("gallery")->num_rows();
            
            $this->db->where('id_peng', $id_peng);
            $data['sum_acara'] = $this->db->get("acara")->num_rows();

            $this->db->where_in('id_kelas', $id_kelas);
            $data['siswa'] = $this->db->where('point !=', 100)->order_by('point', 'ASC')->get('siswa', 7)->result_array();
        }else{
            $data['sum_siswa'] = $this->db->get("siswa")->num_rows();
            $data['sum_jurus'] = $this->db->get("data_jurusan")->num_rows();
            $data['sum_kelas'] = $this->db->get("data_kelas")->num_rows();
            $data['sum_peng'] = $this->db->get("pegawai")->num_rows();
            $data['sum_konsel'] = $this->db->get("konseling")->num_rows();
            $data['sum_izin'] = $this->db->get("perizinan")->num_rows();
            $data['sum_pelanggaran'] = $this->db->get("pelanggaran")->num_rows();
            $data['sum_kontak'] = $this->db->get("kontak")->num_rows();
            $data['sum_gallery'] = $this->db->get("gallery")->num_rows();
            $data['sum_acara'] = $this->db->get("acara")->num_rows();
            $data['siswa'] = $this->db->where('point !=', 100)->order_by('point', 'ASC')->get('siswa', 7)->result_array();
        }

        $this->db->where('jumlah !=', 0);
        $this->db->order_by('jumlah', 'DESC');
        $data['pelanggaran'] = $this->db->limit(7)->get('data_pelanggaran')->result_array();

        $this->template->load_index_admin('index', $data);
    }

    public function bendahara()
	{
		$data['menu'] = '';
        $data['title'] = 'Dashboard';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();
        
        $data['sum_siswa'] = $this->db->get("siswa")->num_rows();
        $data['sum_kelas'] = $this->db->get("data_kelas")->num_rows();
        $data['sum_jurus'] = $this->db->get("data_jurusan")->num_rows();
        $data['tot_siswa'] = $this->db->get("siswa")->num_rows();
        $data['sum_pria'] = $this->db->get_where("siswa", ['jk' => 'L'])->num_rows();
        $data['sum_wanita'] = $this->db->get_where("siswa", ['jk' => 'P'])->num_rows();

        $data['about'] = $this->db->get("about")->row_array();
        
		$bulan = $this->Bulan_model->get();
		$free = $this->Bebas_model->get();

        $bulan = $this->Bulan_model->get();
		$free = $this->Bebas_pay_model->get();
		$kredit = $this->Kredit_model->get();
		$debit = $this->Debit_model->get();

        $sum_bulan = 0; 
        foreach ($bulan as $row){
            $sum_bulan += $row['bulan_bill'];
        }
        $sum_free = 0; 
        foreach ($free as $row){
            $sum_free += $row['bebas_pay_bill'];
        }
        $sum_kredit = 0; 
        foreach ($kredit as $row){
            $sum_kredit += $row['kredit_value'];
        } 
        $sum_debit = 0; 
        foreach($debit as $row){
            $sum_debit += $row['debit_value'];
        }

        $data['tot_msk'] = $sum_bulan + $sum_free + $sum_debit;
        $data['tot_klr'] = $sum_kredit;

	
		$params['date'] = date('Y-m-d');

		$bulan = $this->Bulan_model->get($params);
		$free = $this->Bebas_model->get($params);

        $bulan = $this->Bulan_model->get($params);
		$free = $this->Bebas_pay_model->get($params);
		$kredit = $this->Kredit_model->get($params);
		$debit = $this->Debit_model->get($params);

        $sum_bulan = 0; 
        foreach ($bulan as $row){
            $sum_bulan += $row['bulan_bill'];
        }
        $sum_free = 0; 
        foreach ($free as $row){
            $sum_free += $row['bebas_pay_bill'];
        }
        $sum_kredit = 0; 
        foreach ($kredit as $row){
            $sum_kredit += $row['kredit_value'];
        } 
        $sum_debit = 0; 
        foreach($debit as $row){
            $sum_debit += $row['debit_value'];
        }

        $data['msk'] = $sum_bulan + $sum_free + $sum_debit;
        $data['klr'] = $sum_kredit;

        $this->template->load_pegawai('index_bendahara', $data);
	}

}