<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Surat extends CI_Controller
{


    public function __construct()
    {
        parent::__construct();
        $this->load->model('m_surat');

        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

    }


    public function index()
    {
        $data['surat'] = $this->m_surat->ambil_data();
        $data['title'] = "Data Surat";
        $data['user'] = $this->session->userdata('nama');

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);


        $this->load->view('surat/surat');
        $this->load->view('templates/footer');

    }

    public function tambah()
    {
        $data['user'] = $this->session->userdata('nama');
        $data['title'] = 'Tambah Data Surat';
        $this->load->view('templates/header.php');
        $this->load->view('templates/sidebar.php', $data);
        $this->load->view('surat/tambahsurat');
        $this->load->view('templates/footer');
    }

    public function simpan()
    {
        $gambar = $this->_uploadGambar();
        $data = [
            'tanggal' => $this->input->post('tanggal'),
            'pengirim_surat' => $this->input->post('pengirim_surat'),
            'tujuan_surat' => $this->input->post('tujuan_surat'),
            'petugas_satpam' => $this->input->post('petugas_satpam'),
            'penerima' => $this->input->post('penerima'),
            'waktu_diterima' => $this->input->post('waktu_diterima'),
            'foto' => $gambar
        ];
        $this->m_surat->insert($data);
        echo "<script>alert('Berhasil Tambah Data');
                window.location.href='" . site_url('surat') . "';
                </script>";

    }

    private function _uploadGambar()
    {
        $config['upload_path'] = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size'] = 10240;
        $config['encrypt_name'] = TRUE;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('foto')) {
             $upload_data = $this->upload->data();

            // Resize
            $resize_config['image_library'] = 'gd2';
            $resize_config['source_image'] = $upload_data['full_path'];
            $resize_config['maintain_ratio'] = TRUE;
            $resize_config['width'] = 800;
            $resize_config['height'] = 800;
            $resize_config['quality'] = '80%';

            $this->load->library('image_lib', $resize_config);
            $this->image_lib->resize();

            return $upload_data['file_name'];
        } else {
            // Tampilkan error upload
            echo $this->upload->display_errors();
            return false; // biar di simpan() bisa dibatalkan
        }
    }

    public function detail($id)
    {
        $data['title'] = "Detail Data Surat";
        $data['surat'] = $this->m_surat->get_by_id($id);
        $data['user'] = $this->session->userdata('nama');

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('surat/editsurat', $data);
        $this->load->view('templates/footer');

    }

    public function edit($id)
    {
        $data['title'] = "Edit Data";
        $data['surat'] = $this->m_surat->get_by_id($id);
        $data['user'] =
            $this->session->userdata('nama');

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('surat/editsurat', $data);
        $this->load->view('templates/footer');


    }

    public function update($id)
    {

        $gambarBaru = $this->_uploadGambar();
        $gambarLama = $this->input->post('gambar_lama');


        $data['title'] = "Edit Data";
        $data['user'] =
            $this->session->userdata('nama');

        $data = [
            'tanggal' => $this->input->post('tanggal'),
            'pengirim_surat' => $this->input->post('pengirim_surat'),
            'tujuan_surat' => $this->input->post('tujuan_surat'),
            'penerima' => $this->input->post('penerima'),
            'waktu_diterima' => $this->input->post('waktu_diterima'),
            'foto' => $gambarBaru ? $gambarBaru : $gambarLama
        ];
        $this->m_surat->update($id, $data);
        redirect('surat');
    }
    public function hapus($id)
    {
        $this->m_surat->delete($id);
        redirect('surat');
    }
}


/* End of file Surat.php */


?>