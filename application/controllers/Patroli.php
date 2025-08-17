<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Patroli extends CI_Controller
{


    public function __construct()
    {
        parent::__construct();
        $this->load->model('m_patroli');
        if (
            !$this->session->userdata('logged_in')
        ) {
            redirect('login');
        }
        $user = $this->session->userdata('nama');
        $this->load->library('Ciqrcode');
    }


    public function index()
    {
        $data['title'] = 'PATROLI';
        $data['patroli'] = $this->m_patroli->ambil_data()->result();
        $data['user'] = $this->session->userdata('nama');

        $this->load->view('templates/header.php');
        $this->load->view('templates/sidebar.php', $data);
        $this->load->view('patroli/patroli', $data, FALSE);
        $this->load->view('templates/footer.php');

    }
    public function detail($id)
    {
        $data['user'] = $this->session->userdata('nama');
        $data['title'] = 'Detail Patroli';
        $data['patroli'] = $this->m_patroli->get_by_id($id);
        $this->load->view('templates/header.php');
        $this->load->view('templates/sidebar.php', $data);
        $this->load->view('patroli/patrolidetail', $data, FALSE);
        $this->load->view('templates/footer.php');

    }

    public function tambah()
    {
        $data['user'] = $this->session->userdata('nama');
        $data['title'] = 'Tambah Data PAtroli';
        $this->load->view('templates/header.php');
        $this->load->view('templates/sidebar.php', $data);
        $this->load->view('patroli/tambahpatroli');
        $this->load->view('templates/footer');

    }

    public function simpan()
    {
        $gambar = $this->_uploadGambar();
        if (!$gambar) {
            echo "<script>
            alert('Upload foto gagal, silakan coba lagi.');
            window.location.href='" . site_url('patroli/tambah') . "';
        </script>";
            return;
        }

        $data = [
            'tanggal_patroli' => $this->input->post('tanggal_patroli'),
            'shift_patroli' => $this->input->post('shift_patroli'),
            'petugas_ruang_patroli' => $this->input->post('petugas_ruang_patroli'),
            'jam_patroli' => $this->input->post('jam_patroli'),
            'satpam_patroli' => $this->input->post('satpam_patroli'),
            'foto_patroli' => $gambar

        ];
        $this->m_patroli->insert($data);
        redirect('patroli');
    }
    private function _uploadGambar()
    {
        $config['upload_path'] = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size'] = 10240;
        $config['encrypt_name'] = TRUE;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('foto_patroli')) {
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

    public function edit($id)
    {
        $data['user'] =
            $this->session->userdata('nama');

        $data['title'] = "EDit Data";
        $data['patroli'] = $this->m_patroli->get_by_id($id);

        $this->load->view('templates/header.php');
        $this->load->view('templates/sidebar.php', $data);
        $this->load->view('patroli/editpatroli', $data, FALSE);
        $this->load->view('templates/footer');


    }
    public function update($id)
    {
        $gambarBaru = $this->_uploadGambar();
        $gambarLama = $this->input->post('gambar_lama');

        $data = [
            'tanggal_patroli' => $this->input->post('tanggal_patroli'),
            'shift_patroli' => $this->input->post('shift_patroli'),
            'petugas_ruang_patroli' => $this->input->post('petugas_ruang_patroli'),
            'jam_patroli' => $this->input->post('jam_patroli'),
            'satpam_patroli' => $this->input->post('satpam_patroli'),
            'foto_patroli' => $gambarBaru ? $gambarBaru : $gambarLama
        ];

        $this->m_patroli->update($id, $data);
        redirect('patroli');
    }

    public function filter()
    {
        $data['user'] =
            $this->session->userdata('nama');
        $data['title'] = "Cetak Berdasarkan tanggal";
        $this->load->view('templates/header.php');
        $this->load->view('templates/sidebar.php', $data);
        $this->load->view('patroli/filter');
        $this->load->view('templates/footer');


    }
    public function cetak()
    {
        $ttd = 'Ditandatangani' . " " . "oleh" . " " . $this->session->userdata('nama');

        $dari = $this->input->get('dari');
        $sampai = $this->input->get('sampai');

        if (!$dari || !$sampai) {
            show_error("Tanggal tidak lengkap");
        }

        $data['ttd'] = $ttd;
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;
        $data['patroli'] = $this->db->where('tanggal_patroli >=', $dari)
            ->where('tanggal_patroli <=', $sampai)
            ->get('patroli')
            ->result();

        $this->load->view('patroli/cetak_html', $data);
    }

    public function QRcode($kodenya)
    {
        //render  qr code dengan format gambar PNG
        QRcode::png(
            $kodenya,
            $outfile = false,
            $level = QR_ECLEVEL_H,
            $size = 6,
            $margin = 2
        );
    }

    //ajax patrolo

    public function ajax_list()
    {
        $list = $this->m_patroli->get_datatables();
        $data = [];
        $no = $_POST['start'];
        foreach ($list as $r) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = $r->tanggal_patroli;
            $row[] = $r->shift_patroli;
            $row[] = $r->petugas_ruang_patroli;
            $row[] = $r->jam_patroli;
            $row[] = $r->satpam_patroli;

            $row[] = '
            <a href="' . base_url('patroli/detail/' . $r->id) . '" class="btn btn-success btn-sm">
                <i class="fa fa-list"></i>
            </a>
            <a href="' . base_url('patroli/edit/' . $r->id) . '" class="btn btn-warning btn-sm">
                <i class="fa fa-pen"></i>
            </a>
            <a href="' . base_url('patroli/hapus/' . $r->id) . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin mau hapus?\')">
                <i class="fa fa-trash"></i>
            </a>
        ';
            $data[] = $row;
        }
        echo json_encode([
            "draw" => intval($_POST['draw']),
            "recordsTotal" => $this->m_patroli->count_all(),
            "recordsFiltered" => $this->m_patroli->count_filtered(),
            "data" => $data,
        ]);
    }

    //ajaz patroli


}

/* End of file Patroli.php */
