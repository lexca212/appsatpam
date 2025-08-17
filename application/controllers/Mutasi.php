<?php


defined('BASEPATH') or exit('No direct script access allowed');

class Mutasi extends CI_Controller
{


    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            echo "<script>alert('Silahkan Login Dulu!');</script>";
        }


        $this->load->model('m_mutasi');


    }


    public function index()
    {
        $data['title'] = "Data Mutasi";
        $data['user'] = $this->session->userdata('nama');
        $data['mutasi'] = $this->m_mutasi->ambil_data();


        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('mutasi/mutasi', $data);
        $this->load->view('templates/footer');

    }

    public function tambah()
    {
        $data['title'] = "Tambah Data";
        $data['user'] = $this->session->userdata('nama');



        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('mutasi/tambahmutasi', $data);
        $this->load->view('templates/footer');
    }

    public function simpan()
    {
        $gambar = _uploadGambar();

        $data = [
            'tanggal'   => $this->input->post('tanggal'),
            'dari_shift' => $this->input->post('dari_shift'),
            'ke_shift'   => $this->input->post('ke_shift'),
            'uraian'      => $this->input->post('uraian'),
            'foto'      => $this->input->post('foto'),    
        ]

        $this->m_mutasi->insert($data);
    }

}

/* End of file Mutasi.php */


?>