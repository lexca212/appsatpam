<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Users extends CI_Controller
{


    public function __construct()
    {
        parent::__construct();
        $this->load->model('m_users');

        if ($this->session->userdata('level') != 'koordinator') {
            redirect('dashboard');
        }
    }


    public function index()
    {

        $data['title'] = "Data anggota";
        $data['user'] =
            $this->session->userdata('nama');
        $data['anggota'] = $this->m_users->ambil_data();



        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/users', $data);
        $this->load->view('templates/footer');


    }

    public function tambah()
    {
        $data['title'] = "Tambah data anggota";
        $data['user'] =
            $this->session->userdata('nama');




        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/tambahusers', $data);
        $this->load->view('templates/footer');
    }

    public function simpan()
    {
        $data = [
            'nama' => $this->input->post('nama'),
            'user' => $this->input->post('user'),
            'password' => md5($this->input->post('password')),
            'level' => $this->input->post('level'),
        ];

        $this->m_users->tambah($data);
        redirect('admin/users');
    }

    public function edit($id)
    {

    }

    public function rubah_passwd($id)
    {
        $data = [
            'password' => md5($this->input->post('password')),
        ];
    }

}

/* End of file Users.php */


?>