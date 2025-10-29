<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Callback extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
		$this->load->model(['Student_model', 'Bulan_model', 'Bebas_model', 'Bebas_pay_model', 'Letter_model']);
    }

    public function index()
    {
        $json = $this->input->raw_input_stream;

        $this->db->where('id', 1);  
        $query  =  $this->db->get('payment')->row_array();

        // Isi dengan private key anda
        $privateKey = $query['private_key'];
        $signa = $this->input->server('HTTP_X_CALLBACK_SIGNATURE');
        $event = $this->input->server('HTTP_X_CALLBACK_EVENT');
        
        $callbackSignature = isset($signa) ? $signa: '';
     
        // Generate signature untuk dicocokkan dengan X-Callback-Signature
        $signature = hash_hmac('sha256', $json, $privateKey);
        
        if ($callbackSignature !== $signature) {
            exit('Invalid signature');
        }

        if ('payment_status' !== $event) {
            echo 'Invalid callback event, no action was taken';
        }
        
        $data = json_decode($json);
        $invoice = $data->merchant_ref;
        $status = strtoupper((string) $data->status);

        /*
        |--------------------------------------------------------------------------
        | Proses callback untuk closed payment
        |--------------------------------------------------------------------------
        */

        if (1 === (int) $data->is_closed_payment) {

            $inv =  $this->db->get_where('tbl_invoice', ['kode_inv' => $invoice])->row();

            $data = [
                'status' => $status,
                'date_inv' => date('Y-m-d')
            ];
            $this->db->where('kode_inv', $invoice);
            $this->db->update('tbl_invoice', $data);

            if($inv->jenis_inv == 'pay_bebas'){
         
                if ($status == 'PAID'){

                    $bebas = $this->Bebas_pay_model->get(['kode_inv' => $invoice]);

                    $this->Bebas_pay_model->add(['bebas_pay_id' => $bebas['bebas_pay_id'], 'bebas_pay_status' => 'PAID']);
                    $this->Bebas_model->add([
                        'increase_budget' => $bebas['bebas_pay_bill'], 
                        'bebas_id' =>  $bebas['bebas_bebas_id'],
                        'bebas_last_update' => date('Y-m-d H:i:s')
                    ]);

                    $site = str_replace(["https://", "http://"], "www.", site_url());
            
                    $no = $bebas['no_hp'];
                    $pesan = 'Pembayaran ' . $bebas['pos_name'] . ' - T.A ' . $bebas['period_start'] . '/' . $bebas['period_end'] .' dengan nomor Invoice : '. $invoice .' telah berhasil.
        
Info website : 
' . $site . '

Terimakasih.';

                    $id = $bebas['bebas_pay_id'];
                    $student_id = $bebas['student_student_id'];

                    $this->email_send->notifEmail($id, $student_id, 'pay_bebas');

                    if($no){
                        wa_api($no, $pesan);
                    }
                }
            } elseif ($inv->jenis_inv == 'pay_bulan'){
           
                if ($status == 'PAID'){
                   
                    $bulan = $this->Bulan_model->get(['kode_inv' => $invoice]);

                    $lastletter = $this->Letter_model->get(array('limit' => 1));
                
                    if ($lastletter['letter_year'] < date('Y') or count($lastletter) == 0) {
                      $this->Letter_model->add(array('letter_number' => '00001', 'letter_month' => date('m'), 'letter_year' => date('Y')));
                      $nomor = sprintf('%05d', '00001');
                      $nofull = date('Y') . date('m') . $nomor;
                    } else {
                      $nomor = sprintf('%05d', $lastletter['letter_number'] + 00001);
                      $this->Letter_model->add(array('letter_number' => $nomor, 'letter_month' => date('m'), 'letter_year' => date('Y')));
                      $nofull = date('Y') . date('m') . $nomor;
                    }

                    $this->Bulan_model->add([
                        'bulan_id' => $bulan['bulan_id'], 
                        'bulan_status' =>  'PAID', 
                        'bulan_number_pay' => $nofull,
                        'bulan_date_pay' => date('Y-m-d H:i:s'),
                        'bulan_last_update' => date('Y-m-d H:i:s'),
                    ]);

                    $site = str_replace(["https://", "http://"], "www.", site_url());
            
                    $no = $bulan['no_hp'];
                    $pesan = 'Pembayaran '. $bulan['pos_name'] . ' - T.P ' . $bulan['period_start'] . '/' . $bulan['period_end'] . ' (' . $bulan['month_name'] . ')' .' anda telah berhasil.
        
Info website : 
' . $site . '

Terimakasih.';

                    $id = $bulan['bulan_id'];
                    $student_id = $bulan['student_student_id'];

                    $this->email_send->notifEmail($id, $student_id, 'pay_bulan');

                    if($no){
                        wa_api($no, $pesan);
                    }
                }

            } elseif ($inv->jenis_inv == 'pay_ppdb'){

                if ($status == 'PAID'){
                    
                    $ppdb =  $this->Student_model->get_ppdb(['kode_inv' => $invoice]);
                    $sum_pemb = $this->db->select_sum('jumlah')->get('data_pembayaran')->row()->jumlah;

                    $data = [
                        'nama_pemb' => 'PPDB - TP '. $ppdb['period_start'].'/'.$ppdb['period_end'],
                        'nama' => $ppdb['nama_siswa'],
                        'nis' => $ppdb['nis'],
                        'pend' => $ppdb['pend_name'],
                        'tgl' => date('Y-m-d'),
                        'jumlah' => $sum_pemb
        
                    ];
                    $this->db->insert('log_ppdb', $data);

                    $site = str_replace(["https://", "http://"], "www.", site_url());
            
                    $no = $ppdb['no_hp'];
                    $pesan = 'Pembayaran PPDB dengan nomor invoice '. $invoice .' telah berhasil.
        
Info website : 
' . $site . '

Terimakasih.';

                    $id = NULL;
                    $student_id = $ppdb['id'];

                    $this->email_send->notifEmail($id, $student_id, 'pay_ppdb');

                    if($no){
                        wa_api($no, $pesan);
                    }
                    
                    $staff =  $this->db->get_where('pegawai', ['kode_reff' => $ppdb['kode_reff']])->row_array();
                    if($staff){
                        $jumlah = $staff['jumlah_reff'] + 1;
                        $this->db->set('jumlah_reff', $jumlah);
                        $this->db->where('id', $staff['id']);
                        $this->db->update('pegawai');
                    }
                }
            }
            echo json_encode(['success' => true]);
            exit;
        }

    }

}