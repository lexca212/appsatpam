<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{


    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_login');

    }


    public function index()
    {
        $this->load->view('templates/header.php');


        $this->load->view('login');
        //$this->load->view('templates/footer.php');

    }

    public function cek_login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $cek = $this->M_login->cek_login($username, $password);

        if ($cek->num_rows() > 0) {
            $user = $cek->row();
            $this->session->set_userdata([
                'id' => $user->id,
                'nama' => $user->nama,
                'user' => $user->user,
                'level' => $user->level,
                'logged_in' => true
            ]);

            redirect('dashboard');
            # code...
        } else {
            echo "<script>alert('login gagal!');
            window.location.href='" . site_url('login') ."';
            </script>";
        };
    }
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }

}

/* End of file Login.php */

?>