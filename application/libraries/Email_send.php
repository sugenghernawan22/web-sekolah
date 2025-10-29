<?php
if (!defined("BASEPATH")) exit("No direct script access allowed");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Email_send {
    protected $CI;

    public function __construct() {
        // Assign the CodeIgniter super-object
        $this->CI =& get_instance();
    }

    // ---------------- SEND EMAIL SENDER ----------------- //
    public function sendEmail($id, $email, $subjek, $pesan, $type)
    {   
        $response = false;
        $mail = new PHPMailer(true);
        
        $data['user'] = sess_user_admin();
        $data['web'] =  $this->CI->db->get('website')->row_array();
        $data['kontak'] =  $this->CI->db->get_where('kontak', ['id' => $id])->row_array();

        $web = $data['web'];

        $esen =  $this->CI->db->get('email_sender')->row_array();

        try{
            // SMTP configuration
            // $mail->SMTPDebug = SMTP::DEBUG_SERVER;
            $mail->SMTPDebug = 0;
            $mail->isSMTP();
            $mail->Host     = $esen['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $esen['email']; // user email
            $mail->Password = $esen['password']; // password email
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port     = $esen['port'];

            $mail->SMTPKeepAlive = true;

            $mail->setFrom($esen['email'], ''); // user email
            $mail->addReplyTo($esen['email'], ''); //user email
            $mail->IsHTML(true);

            // Add a recipient
            $mail->addAddress($email); //email tujuan pengiriman email

            // Set email format to HTML
            $mail->isHTML(true);

            $data['link_web'] = base_url();
            $data['email'] = $email;
            $data['pesan']   = $pesan;

            $body_test = $this->CI->load->view('email/test', $data, TRUE);
            $body_balas = $this->CI->load->view('email/balas', $data, TRUE);

            if ($type == 'test') {
                $mail->Subject = $subjek . ' - ' . $web['nama'];
                $mail->Body = $body_test;
            } else if ($type == 'balas') {
                $mail->Subject = $subjek . ' - ' . $web['nama'];
                $mail->Body = $body_balas;
            }

            if ($mail->send()) {
                return true; // Email sent successfully
            } else {
                $this->CI->session->set_flashdata('messageEmail', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Info!</strong> Email sender belum di setting.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>');
            // throw new Exception('Mailer Error: ' . $mail->ErrorInfo);
            return true;
            }
        } catch (Exception $e) {
            $this->CI->session->set_flashdata('messageEmail', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Email sender error!</strong><br /> ' . $e->getMessage() . '
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>');
            // throw new Exception('Mailer Error: ' . $mail->ErrorInfo);
            return true;
        }
    }


    public function daftarPPDB($id)
    {
        $response = false;
        $mail = new PHPMailer(true);

        $data['web'] =  $this->CI->db->get('website')->row_array();

        $data['ppdb'] =  $this->CI->db->get_where('ppdb', ['id' => $id])->row_array();
        $email = $data['ppdb']['email'];

        $web = $data['web'];

        $esen =  $this->CI->db->get('email_sender')->row_array();

        
        try {
            // SMTP configuration
            $mail->SMTPDebug = SMTP::DEBUG_SERVER;
            $mail->isSMTP();
            $mail->Host     = $esen['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $esen['email']; // user email
            $mail->Password = $esen['password']; // password email
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port     = $esen['port'];

            $mail->SMTPKeepAlive = true;

            $mail->setFrom($esen['email'], $web['nama']); // user email
            $mail->addReplyTo($esen['email'], ''); //user email
            $mail->IsHTML(true);

            // Add a recipient
            $mail->addAddress($email); //email tujuan pengiriman email

            // Email subject
            // $mail->Subject = $subjek; 

            // Set email format to HTML
            $mail->isHTML(true);

            $data['link_web'] = base_url();
            $data['email'] = $email;

            $body = $this->CI->load->view('email/daftar_ppdb', $data, TRUE);

            $mail->Subject = 'Informasi Pendaftaran PPDB - ' . $web['nama'];
            $mail->Body = $body;

            if ($mail->send()) {
                return true; // Email sent successfully
            } else {
                $this->CI->session->set_flashdata('messagePPDB', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Info!</strong> Email sender belum di setting.
                <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>
            </div>');
            return true;
                // throw new Exception('Mailer Error: ' . $mail->ErrorInfo);
            }
        } catch (Exception $e) {
            $this->CI->session->set_flashdata('messagePPDB', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Email sender error!</strong><br /> ' . $e->getMessage() . '
                <button type="button" class="btn-close" data-dismiss="alert" aria-label="Close"></button>
            </div>');
            return true; // Indicate failure
        }
    }


    public function ppdbEmail($id) {
        $response = false;
        $mail = new PHPMailer(true);

        $data['web'] =  $this->CI->db->get('website')->row_array();

        $data['ppdb'] =  $this->CI->db->get_where('ppdb', ['id' => $id])->row_array();
        $email = $data['ppdb']['email'];

        $web = $data['web'];

        $esen =  $this->CI->db->get('email_sender')->row_array();

        try{
            // SMTP configuration
            // $mail->SMTPDebug = SMTP::DEBUG_SERVER;
            $mail->SMTPDebug = 0;
            $mail->isSMTP();
            $mail->Host     = $esen['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $esen['email']; // user email
            $mail->Password = $esen['password']; // password email
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port     = $esen['port'];

            $mail->SMTPKeepAlive = true;

            $mail->setFrom($esen['email'], $web['nama']); // user email
            $mail->addReplyTo($esen['email'], ''); //user email
            $mail->IsHTML(true);

            // Add a recipient
            $mail->addAddress($email); //email tujuan pengiriman email

            // Email subject
            // $mail->Subject = $subjek; 

            // Set email format to HTML
            $mail->isHTML(true);

            $data['link_web'] = base_url();
            $data['email'] = $email;

            $body = $this->CI->load->view('email/ppdb', $data, TRUE);

            $mail->Subject = 'Selamat Anda di Konfirmasi - ' . $web['nama'];
            $mail->Body = $body;
    

            if ($mail->send()) {
                return true; // Email sent successfully
            } else {
                $this->CI->session->set_flashdata('messagePPDB', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Info!</strong> Email sender belum di setting.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>');
            return true;
                // throw new Exception('Mailer Error: ' . $mail->ErrorInfo);
            }
        } catch (Exception $e) {
            $this->CI->session->set_flashdata('messagePPDB', '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Email sender error!</strong><br /> ' . $e->getMessage() . '
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>');
            return true; // Indicate failure
        }
    }


    public function notifEmail($id, $student_id, $type)
    {
        $this->CI->load->model(['Bulan_model', 'Bebas_pay_model']);
        $response = false;
        $mail = new PHPMailer(true);
        
        $data['user'] = sess_user_admin();
        $data['web'] = $this->CI->db->get('website')->row_array();
        $data['kontak'] = $this->CI->db->get_where('kontak', ['id' => $id])->row_array();
        $data['type'] = $type;
        $web = $data['web'];

        if ($type == 'pay_bebas') {
            $pay = $this->CI->Bebas_pay_model->get(['id' => $id]);

            $data['nama'] = $pay['pos_name'] . ' - T.A ' . $pay['period_start'] . '/' . $pay['period_end'];
            $data['invoice'] = $pay['kode_inv'];
            $data['tgl'] = $pay['bebas_pay_last_update'];
            $data['tot_pemb'] = $pay['bebas_pay_bill'];
        } elseif ($type == 'pay_bulan') {
            $pay = $this->CI->Bulan_model->get(['id' => $id]);

            $data['nama'] = $pay['pos_name'] . ' - T.P ' . $pay['period_start'] . '/' . $pay['period_end'] . ' (' . $pay['month_name'] . ')';
            $data['invoice'] = $pay['kode_inv'];
            $data['tgl'] = $pay['bulan_date_pay'];
            $data['tot_pemb'] = $pay['bulan_bill'];
        }

        if ($type == 'pay_ppdb') {
            $data['student'] = $this->CI->db->get_where('ppdb', ['id' => $student_id])->row();
            $data['pembayaran'] = $this->CI->db->get_where('data_pembayaran', ['jenis' => 'PPDB'])->result_array();
            $data['nama'] = $data['student']->nama;
        }else{
            $data['student'] = $this->CI->db->get_where('siswa', ['id' => $student_id])->row();
        }

        $esen =  $this->CI->db->get('email_sender')->row_array();

        try{
            // SMTP configuration
            // $mail->SMTPDebug = SMTP::DEBUG_SERVER;
            $mail->SMTPDebug = 0;
            $mail->isSMTP();
            $mail->Host     = $esen['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $esen['email']; // user email
            $mail->Password = $esen['password']; // password email
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port     = $esen['port'];

            $mail->SMTPKeepAlive = true;

            $mail->setFrom($esen['email'], $web['nama']);
            $mail->addReplyTo($esen['email'], ''); //user email
            $mail->IsHTML(true);

            // Add a recipient
            $mail->addAddress($data['student']->email); //email tujuan pengiriman email

            // Set email format to HTML
            $mail->isHTML(true);

            $data['link_web'] = base_url();
            $data['email'] = $data['student']->email;

            $mail->Subject = 'Informasi Pembayaran '. $data['nama'] .' - ' . $web['nama'];
            $mail->Body =$this->CI->load->view('email/notif', $data, TRUE);

            if ($mail->send()) {
                return true; // Email sent successfully
            } else {
            throw new Exception('Mailer Error: ' . $mail->ErrorInfo);
            return false;
            }
        } catch (Exception $e) {
            echo 'Email Sender Error : ' . $e->getMessage();
            return false;
        }
    }

    
}