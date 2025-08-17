<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class  Rander extends CI_Controller {

    
    public function __construct()
    {
        parent::__construct();
        
        $this->load->library('Ciqrcode');
        
    }

   /* public function index()
  {
    $data['title'] = "Belajar Membuat QRcode dan Barcode di PHP CodeIgniter 3";
    $data['data']  = $this->db->get('tamu')->result();
     //echo "<pre>";
     //print_r($data['data']);
   //   exit();
    // echo "</pre>";

    $this->load->view('render', $data); 
  }*/

    
  public function QRcode($nama)
  {
    //render  qr code dengan format gambar PNG
   /* Dengan Tanpa menyimpan gambar Barcode
   QRcode::png(
      $kodenya,
      $outfile = false,
      $level = QR_ECLEVEL_H,
      $size  = 6,
      $margin = 2
    );
    */
    
    /*$tempDir = FCPATH . 'uploads/qrcode/';
    if (!file_exists($tempDir)) {
        mkdir($tempDir, 0777, true);
    }*/

    $kodeUnik = md5($nama . date('Y-m-d')); // tanda tangan digital sederhana
    $dataQR = "Ditandatangani oleh: $nama\nKode: $kodeUnik\nTanggal: " . date('Y-m-d H:i:s');

    $filename = tempnam(sys_get_temp_dir(), 'qrcode');
    QRcode::png($dataQR, $filename, QR_ECLEVEL_H, 4);

    header('Content-Type: image/png');
    readfile($filename);
  }



}
    
    /*public function index($kodenya == 'lexcahelga')
    {
        
    //render  qr code dengan format gambar PNG
    QRcode::png(
      $kodenya,
      $outfile = false,
      $level = QR_ECLEVEL_H,
      $size  = 6,
      $margin = 2
    );
  
    }*/



/* End of file Qrcode.php */
