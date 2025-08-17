<?php


defined('BASEPATH') or exit('No direct script access allowed');

class Tamu extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
        ;

        $this->load->model('M_tamu');

    }


    public function index()
    {
        $data['tamu'] = $this->M_tamu->ambil_data();
        $data['user'] = $this->session->userdata('nama');

        $data['title'] = "Data Tamu";
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('tamu/tamu');
        $this->load->view('templates/footer');

    }

    public function detail($id)
    {
        $data['title'] = "Detail Tamu";
        $data['user'] = $this->session->userdata('nama');
        $data['tamu'] = $this->M_tamu->get_by_id($id);

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('tamu/tamudetail');
        $this->load->view('templates/footer');

    }

    public function tambah()
    {
        $data['title'] = "Tambah Data";
        $data['user'] = $this->session->userdata('nama');

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('tamu/tambahtamu');
        $this->load->view('templates/footer');

    }

    public function simpan()
{
    $gambar = $this->_uploadGambar();

    // Jika upload gagal, langsung stop
    if (!$gambar) {
        echo "<script>
            alert('Upload foto gagal, silakan coba lagi.');
            window.location.href='" . site_url('tamu/tambah') . "';
        </script>";
        return;
    }

    $data = [
        'tanggal'    => $this->input->post('tanggal'),
        'nama'       => $this->input->post('nama'),
        'instansi'   => $this->input->post('instansi'),
        'notelp'     => $this->input->post('notelp'),
        'tujuan'     => $this->input->post('tujuan'),
        'keperluan'  => $this->input->post('keperluan'),
        'jam_masuk'  => $this->input->post('jam_masuk'),
        'jam_keluar' => $this->input->post('jam_keluar'),
        'foto_tamu'  => $gambar
    ];

    if ($this->M_tamu->insert($data)) {
        echo "<script>
            alert('Berhasil');
            window.location.href='" . site_url('tamu') . "';
        </script>";
    } else {
        echo "<script>
            alert('Gagal');
            window.location.href='" . site_url('tamu/tambah') . "';
        </script>";
    }
}

private function _uploadGambar()
{
    $config['upload_path']   = './uploads/';
    $config['allowed_types'] = 'jpg|jpeg|png';
    $config['max_size']      = 10240; // 10 MB biar foto kamera bisa masuk
    $config['encrypt_name']  = TRUE;

    $this->load->library('upload', $config);

    if ($this->upload->do_upload('foto_tamu')) {
        $upload_data = $this->upload->data();

        // Resize
        $resize_config['image_library']  = 'gd2';
        $resize_config['source_image']   = $upload_data['full_path'];
        $resize_config['maintain_ratio'] = TRUE;
        $resize_config['width']          = 800;
        $resize_config['height']         = 800;
        $resize_config['quality']        = '80%';

        $this->load->library('image_lib', $resize_config);
        $this->image_lib->resize();

        return $upload_data['file_name'];
    } else {
        // Tampilkan error upload
        echo $this->upload->display_errors();
        return false; // biar di simpan() bisa dibatalkan
    }
}

    public function edit($id)
    {

        $data['title'] = "Edit Data Tamu";
        $data['user'] = $this->session->userdata('nama');
        $data['tamu'] = $this->M_tamu->get_by_id($id);

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('tamu/edittamu', $data);
        $this->load->view('templates/footer');



    }

    public function filter()
    {
        $data['user'] =
            $this->session->userdata('nama');
        $data['title'] = "Cetak Berdasarkan tanggal";
        $this->load->view('templates/header.php');
        $this->load->view('templates/sidebar.php', $data);
        $this->load->view('tamu/filter');
        $this->load->view('templates/footer');
    }

    public function cetak()
    {
        $ttd = "Ditanda_tangani_oleh" . $this->session->userdata('nama');



        $dari = $this->input->get('dari');
        $sampai = $this->input->get('sampai');

        if (!$dari || !$sampai) {
            show_error("Tanggal tidak lengkap");
        }

        $data['ttd'] = $ttd;
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;
        $data['tamu'] = $this->db->where('tanggal >=', $dari)
            ->where('tanggal <=', $sampai)
            ->get('tamu')
            ->result();

        $this->load->view('tamu/cetak_html', $data);
    }
}

/* End of file Tamu.php */


?>