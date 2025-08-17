<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Rubah extends CI_Controller
{

    public function index()
    {

    }

    public function edit()
    {
        $data['title'] = "Rubah Password";
        $data['user'] =
            $this->session->userdata('nama');

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('ganti', $data);
        $this->load->view('templates/footer');





    }

    public function rubah_passwd()
    {
        $passwordlama = md5($this->input->post('password_lama'));
        $user_id =
            $this->session->userdata('id');


        $data = [
            'password' => md5($this->input->post('password'))
        ];
        //$this->load->model('m_users');
        $cek = $this->db->get_where('users', [
            'id' => $user_id,
            'password' => $passwordlama
        ]);
        if ($cek->num_rows() > 0) {
            $this->db->where('id', $user_id)->update('users', $data);
            echo "<script>alert('berhasil');
            window.location.href='" . site_url('login') . "';
            </script>";
        } else {
            echo "<script>alert('gagal');</script>";
        }
        ;


    }

}

/* End of file Rubah.php */

?>