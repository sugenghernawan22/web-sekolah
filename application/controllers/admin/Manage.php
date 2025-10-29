<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Manage extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in_admin();
        $this->load->model(['Main_model', 'Student_model', 'Kredit_model', 'Debit_model', 'Period_model', 'Bulan_model', 'Bebas_model', 'Bebas_pay_model', 'Pos_model']);
    }

	// kredit view in list
	public function Keluaran($offset = NULL)
	{
        $data['menu'] = 'Keluaran';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();
		// Apply Filter
		// Get $_GET variable
		$f = $this->input->get(NULL, TRUE);

		$data['f'] = $f;

		$params = array();
		// Nip
		if (isset($f['n']) && !empty($f['n']) && $f['n'] != '') {
			$params['kredit_desc'] = $f['n'];
		}

		$params['offset'] = $offset;
        $this->db->where('gaji !=', 1);
		$data['kredit'] = $this->Kredit_model->get($params);

		$data['title'] = 'Pengeluaran Umum';

        $this->template->load_admin('manage/keluaran', $data);
	}

	// Add kredit and Update
	public function add_keluaran($id = NULL)
	{
        $user = sess_user_admin();
		$this->load->library('form_validation');
		$this->form_validation->set_rules('kredit_date', 'Tanggal', 'trim|required|xss_clean');
		$this->form_validation->set_rules('kredit_value', 'Nilai', 'trim|required|xss_clean');
		$this->form_validation->set_rules('kredit_desc', 'Keterangan', 'trim|required|xss_clean');

		$this->form_validation->set_error_delimiters('<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>', '</div>');
		$data['operation'] = is_null($id) ? 'Tambah' : 'Sunting';

		if ($_POST and $this->form_validation->run() == TRUE) {

			if ($this->input->post('kredit_id')) {
				$params['kredit_id'] = $this->input->post('kredit_id');
			} else {
				$params['kredit_input_date'] = date('Y-m-d H:i:s');
			}

			$params['kredit_date'] = $this->input->post('kredit_date');
			$params['kredit_value'] = $this->input->post('kredit_value');
			$params['kredit_desc'] = $this->input->post('kredit_desc');
			$params['kredit_last_update'] = date('Y-m-d H:i:s');
			$params['user_user_id'] = $user['id'];

			$status = $this->Kredit_model->add($params);
			$paramsupdate['kredit_id'] = $status;
			$this->Kredit_model->add($paramsupdate);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data Pengeluaran berhasil ditambahkan.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
			redirect('admin/manage/keluaran');
		} else {
			redirect('admin/manage/keluaran');
		}
	}



	// debit view in list
	public function masukan($offset = NULL)
	{
        $data['menu'] = 'masukan';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();
		// Apply Filter
		// Get $_GET variable
		$f = $this->input->get(NULL, TRUE);

		$data['f'] = $f;

		$params = array();
		// Nip
		if (isset($f['n']) && !empty($f['n']) && $f['n'] != '') {
			$params['debit_desc'] = $f['n'];
		}

		$params['offset'] = $offset;
		$data['debit'] = $this->Debit_model->get($params);

		$data['title'] = 'Pemasukan Umum';

        $this->template->load_admin('manage/masukan', $data);
	}

	// Add debit and Update
	public function add_masukan($id = NULL)
	{
        $user = sess_user_admin();
		$this->load->library('form_validation');
		$this->form_validation->set_rules('debit_date', 'Tanggal', 'trim|required|xss_clean');
		$this->form_validation->set_rules('debit_value', 'Nilai', 'trim|required|xss_clean');
		$this->form_validation->set_rules('debit_desc', 'Keterangan', 'trim|required|xss_clean');

		$this->form_validation->set_error_delimiters('<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>', '</div>');
		$data['operation'] = is_null($id) ? 'Tambah' : 'Sunting';

		if ($_POST and $this->form_validation->run() == TRUE) {

			if ($this->input->post('debit_id')) {
				$params['debit_id'] = $this->input->post('debit_id');
			} else {
				$params['debit_input_date'] = date('Y-m-d H:i:s');
			}

			$params['debit_date'] = $this->input->post('debit_date');
			$params['debit_value'] = $this->input->post('debit_value');
			$params['debit_desc'] = $this->input->post('debit_desc');
			$params['debit_last_update'] = date('Y-m-d H:i:s');
			$params['user_user_id'] = $user['id'];

			$status = $this->Debit_model->add($params);
			$paramsupdate['debit_id'] = $status;
			$this->Debit_model->add($paramsupdate);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data Pengeluaran berhasil ditambahkan.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
			redirect('admin/manage/masukan');
		} else {
			redirect('admin/manage/masukan');
		}
	}

    public function data_pembayaran()
    {
        $data['menu'] = 'pembayaran_ppdb';
        $data['title'] = 'Pembayaran PPDB';
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->db->get('website')->row_array();

        $data['pembayaran'] =  $this->db->get('data_pembayaran')->result_array();

        $this->form_validation->set_rules('nama', 'Nama pembayaran', 'required');
        $this->form_validation->set_rules('jumlah', 'Nominal', 'required');

        if ($this->form_validation->run() == false) {
            $this->template->load_admin('manage/pem_ppdb', $data);
        } else {
            $nama = $this->input->post('nama');
            $data = [
                'jenis' => 'PPDB',
                'nama' => $nama,
                'jumlah' => $this->input->post('jumlah')
            ];
            $this->db->insert('data_pembayaran', $data);
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data pembayaran <strong>' . $nama . '</strong> berhasil ditambahkan.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
            redirect('admin/manage/pembayaran_ppdb');
        }
    }

    public function update_data_pembayaran()
    {
        $id    = $this->input->post('id');
        $nama = $this->input->post('nama');
        $data = [
            'nama' => $nama,
            'jumlah' => $this->input->post('jumlah')
        ];
        $this->db->where('id', $id);
        $this->db->update('data_pembayaran', $data);
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Data pembayaran <strong>' . $nama . '</strong> berhasil diubah
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
          </div>');
        redirect('admin/manage/pembayaran_ppdb');
    }

    // pos view in list
    public function pos($offset = NULL)
    {
        $data['menu'] = 'pos';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();
        $f = $this->input->get(NULL, TRUE);

        $data['f'] = $f;

        $params = array();
        // Nip
        if (isset($f['n']) && !empty($f['n']) && $f['n'] != '') {
            $params['pos_name'] = $f['n'];
        }

        $params['offset'] = $offset;
        $data['pos'] = $this->Pos_model->get($params);

        $data['title'] = 'Nama Pembayaran';
   
        $this->template->load_admin('manage/pos_list', $data);
    }

    // Add pos and Update
    public function add_pos($id = NULL)
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('pos_name', 'Pos Bayar', 'trim|required|xss_clean');

        $this->form_validation->set_error_delimiters('<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>', '</div>');
        $data['operation'] = is_null($id) ? 'Tambah' : 'Sunting';

        if ($_POST and $this->form_validation->run() == TRUE) {

            if ($this->input->post('pos_id')) {
                $params['pos_id'] = $this->input->post('pos_id');
            }

            $params['pos_name'] = $this->input->post('pos_name');
            $params['pos_description'] = $this->input->post('pos_description');

            $status = $this->Pos_model->add($params);
            $paramsupdate['pos_id'] = $status;
            $this->Pos_model->add($paramsupdate);

            if ($this->input->post('pos_id')) {
                $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data pembayaran <strong>' . $params['pos_name'] . '</strong> berhasil diupdate.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                </div>');
                redirect('admin/manage/pos');
            }else{
            $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data pembayaran <strong>' . $params['pos_name'] . '</strong> berhasil ditambahkan.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
            redirect('admin/manage/pos');
            }
        } else {
            redirect('admin/manage/pos');
        }
    }


	// payment view in list
	public function report($offset = NULL)
	{
		$data['menu'] = 'report';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();
		
		$q = $this->input->get(NULL, TRUE);

		$data['q'] = $q;

		$params = array();

		// Date start
		if (isset($q['ds']) && !empty($q['ds']) && $q['ds'] != '') {
			$params['date_start'] = $q['ds'];
		}
        
		// Date end
		if (isset($q['de']) && !empty($q['de']) && $q['de'] != '') {
            $params['date_end'] = $q['de'];
		}
        
		$paramsPage = $params;
		$data['period'] = $this->Period_model->get($params);
		$data['student'] = $this->Bulan_model->get(array('group' => true));
		$data['bulan'] = $this->Bulan_model->get(array_merge($params, ['status' => 'PAID']));
		$data['month'] = $this->Bulan_model->get(array('grup' => true));
		$data['py'] = $this->Bulan_model->get(array('paymentt' => true));
		$data['bebas'] = $this->Bebas_model->get(array('grup' => true));
		$data['free'] = $this->Bebas_model->get($params);
		$data['free'] = $this->Bebas_pay_model->get(array_merge($params, ['status' => 'PAID']));
		$data['ppdb'] = $this->db->get('log_ppdb')->result_array();
        
		$data['bebas'] = $this->Bebas_model->get($params);
		$data['kredit'] = $this->Kredit_model->get($params);
		$data['debit'] = $this->Debit_model->get($params);


		$config['base_url'] = site_url('admin/manage/report/index');
		$config['suffix'] = '?' . http_build_query($_GET, '', "&");
		$config['total_rows'] = count($this->Bulan_model->get($paramsPage));

		$data['title'] = 'Laporan Keuangan';
 
        $this->template->load_admin('manage/report_list', $data);
	}
  

	public function report_kelas()
	{
        $data['menu'] = 'report_kelas';
        $data['web'] =  $this->db->get('website')->row_array();
        $data['user'] = sess_user_admin();
		$q = $this->input->get(NULL, TRUE);

		$data['q'] = $q;

		$params = array();
		$param = array();
		$stu = array();
		$free = array();

		if (isset($q['c']) && !empty($q['c']) && $q['c'] != '') {
			$params['class_id'] = $q['c'];
			$param['class_id'] = $q['c'];
			$stu['class_id'] = $q['c'];
			$free['class_id'] = $q['c'];
		}

		if (isset($q['k']) && !empty($q['k']) && $q['k'] != '') {
			$params['majors_id'] = $q['k'];
			$param['majors_id'] = $q['k'];
			$stu['majors_id'] = $q['k'];
			$free['majors_id'] = $q['k'];
		}

        if (isset($q['pd']) && !empty($q['pd']) && $q['pd'] != '') {
            $params['id_pend'] = $q['pd'];
			$param['id_pend'] = $q['pd'];
			$stu['id_pend'] = $q['pd'];
			$free['id_pend'] = $q['pd'];

            $data['pendkkn'] = $this->db->get_where('data_pendidikan', ['id' => $q['pd']])->row_array();
        }


		$param['paymentt'] = TRUE;
		$params['grup'] = TRUE;
		$stu['group'] = TRUE;

		$data['period'] = $this->Period_model->get($params);
        $data['pend'] = $this->Student_model->get_pend($params);
		$data['class'] = $this->Student_model->get_class($params);
		$data['majors'] = $this->Student_model->get_majors($params);
		$data['student'] = $this->Bulan_model->get($stu);
		$data['bulan'] = $this->Bulan_model->get($free);
		$data['month'] = $this->Bulan_model->get($params);
		$data['py'] = $this->Bulan_model->get($param);
		$data['bebas'] = $this->Bebas_model->get($params);
		$data['free'] = $this->Bebas_model->get($free);

		$config['suffix'] = '?' . http_build_query($_GET, '', "&");

		$data['title'] = 'Rekapitulasi';

        $this->template->load_admin('manage/report_kelas', $data);
	}


    public function edit_keluaran()
    {
    $id = $this->input->post('id');
    $data = [
        'kredit_desc' =>  $this->input->post('kredit_desc'),
        'kredit_value' =>  $this->input->post('kredit_value'),
        'kredit_last_update' =>  date('Y-m-d H:i:s')
    ];
    $this->db->where('kredit_id', $id);
    $this->db->update('kredit', $data);
      $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
              Data Pengeluaran berhasil di update.
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            </div>');
      redirect('admin/manage/keluaran');
    }

    public function edit_masukan()
    {
    $id = $this->input->post('id');
    $data = [
        'debit_desc' =>  $this->input->post('debit_desc'),
        'debit_value' =>  $this->input->post('debit_value'),
        'debit_last_update' =>  date('Y-m-d H:i:s')
    ];
    $this->db->where('debit_id', $id);
    $this->db->update('debit', $data);
      $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
              Data Pemasukan berhasil di update.
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            </div>');
      redirect('admin/manage/masukan');
    }


    public function hapus_data_pembayaran()
    {
      $id = $this->input->get('id');
      $this->db->delete('data_pembayaran', array('id' => $id));
      $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
              Data pembayaran berhasil dihapus
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            </div>');
      redirect('admin/manage/pembayaran_ppdb');
    }

    
    public function hapus_keluaran()
    {
        $id = $this->input->get('id');
        $this->db->delete('kredit', array('kredit_id' => $id));
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Pengeluaran berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/manage/keluaran');
    }

    public function hapus_masukan()
    {
        $id = $this->input->get('id');
        $this->db->delete('debit', array('debit_id' => $id));
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Pengeluaran berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/manage/masukan');
    }

    
    public function hapus_jenis_pembayaran($jenis)
    {
        $id = $this->input->get('id');
        $this->db->where('payment_id', $id);
        $this->db->delete('pembayaran');

        if($jenis == 'BULAN'){
            $bulan = $this->db->get_where('bulan', ['payment_payment_id' => $id])->result_array();
            
            $this->db->where('payment_payment_id', $id);
            $this->db->delete('bulan');
        }elseif($jenis == 'BEBAS'){
            $bebas = $this->db->get_where('bebas', ['payment_payment_id' => $id])->result_array();

            foreach($bebas as $be){
                $beb_pay = $this->db->get_where('bebas_pay', ['bebas_bebas_id' => $be['bebas_id']])->row_array();

                $this->db->where('bebas_bebas_id', $be['bebas_id']);
                $this->db->delete('bebas_pay');
            }
            $this->db->where('payment_payment_id', $id);
            $this->db->delete('bebas');
        }
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Jenis pembayaran berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/manage/jenis_pembayaran');
    }

    public function hapus_data_pos()
    {
        $id = $this->input->get('id');
        $this->db->where('pos_id', $id);
        $this->db->delete('pos');
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data Nama pembayaran berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/manage/pos');
    }

    public function hapus_data_payment_bebas()
    {
        $pay = $this->input->post('payment_id');
        $this->db->where('student_student_id',$this->input->post('student_id'));
        $this->db->where('payment_payment_id',$pay);
        $this->db->where('bebas_id',$this->input->post('bebas_id'));
        $this->db->delete('bebas');
        $this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert">
                Data pembayaran bebas berhasil dihapus
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        redirect('admin/manage/jenis_pembayaran/view_bebas/'.$pay);
    }

}
