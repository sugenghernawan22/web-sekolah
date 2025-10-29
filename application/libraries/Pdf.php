<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Mpdf\Mpdf;

class Pdf
{
    protected $mpdf;
    public $filename;

    public function __construct()
    {
        $this->mpdf = new Mpdf();
        $this->filename = "laporan.pdf";
    }

    public function setPaper($size, $orientation)
    {
        $this->mpdf = new Mpdf([
            'format' => $size,
            'orientation' => $orientation[0] // 'P' for portrait, 'L' for landscape
        ]);
    }

    public function load_view($view, $data = array())
    {
        $ci = get_instance();
        $html = $ci->load->view($view, $data, TRUE);
        $this->mpdf->WriteHTML($html);
        $this->mpdf->Output($this->filename, \Mpdf\Output\Destination::INLINE);
        exit;
    }
}