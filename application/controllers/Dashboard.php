<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    
    public function __construct()
    {
        parent::__construct();
        if(!$this->session->userdata('logged_in')){
            redirect('login');
        };
    }
    

    public function index()
    {
        $data['title'] ="Dashboard";
        $data['user'] = 
        $this->session->userdata('nama');
        
        $this->load->view('templates/header.php');
        $this->load->view('templates/sidebar.php', $data);
        $this->load->view('dashboard', $data);
        $this->load->view('templates/footer.php');
    }

}

/* End of file Dashboard.php */
