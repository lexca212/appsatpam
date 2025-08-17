<?php


defined('BASEPATH') or exit('No direct script access allowed');

class Cctv extends CI_Controller
{


    public function __construct()
    {
        parent::__construct();

        $this->load->model('m_cctv');

        if (!$this->session->userdata('logged_in')) {
            echo "<script>alert('Anda Belum Login');
            window.location.href='" . site_url('login') . "';
            </script>";
        }

    }


    public function index()
    {
        $data['title'] = "Data CCtv";
        $data['user'] = $this->session->userdata('nama');
        $data['cctv'] = $this->m_cctv->ambil_data();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('cctv/cctv', $data);
        $this->load->view('templates/footer');

    }

    public function tambah_data()
    {
        $data['title'] = "Data CCtv";
        $data['user'] = $this->session->userdata('nama');

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('cctv/tambahcctv', $data);
        $this->load->view('templates/footer');

    }
    public function simpan_data()
    {
        $data = [
            'no_cctv' => $this->input->post('no_cctv'),
            'letak_cctv' => $this->input->post('letak_cctv'),
            'kondisi' => $this->input->post('kondisi')
        ];

        
        
        $this->db->where('no_cctv', $data['no_cctv']);
        $cek = $this->db->get('cctv')->num_rows();
        if($cek > 0){
            echo "<script>alert('data nomer sama');</script>";
            exit;
        }else{
            $this->m_cctv->tambah_data($data);
        }
        redirect('cctv');
    }

    public function edit_data($id)
    {
        $data['title']  = "Edit Data CCTV";
        $data['user']   = $this->session->userdata('nama');
        $data['cctv']   = $this->m_cctv->get_id_data($id)->row_array();
        
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('cctv/editdata', $data);
        $this->load->view('templates/footer');
        
    }
    public function update_data($id)
    {
        $data = [
            'no_cctv' => $this->input->post('no_cctv'),
            'letak_cctv' => $this->input->post('letak_cctv'),
            'kondisi'   => $this->input->post('kondisi'),
            
            
            
        ];
        $this->m_cctv->update($id, $data);
        redirect('cctv');
    }

    public function hapus_data($id)
    {
        $this->m_cctv->hapus_data($id);
        echo "<script>alert('hapus data cctv berhasil!');
        window.location.href='" . site_url('cctv') . "';
        </script>";
        //redirect('cctv');
    }
    //================================================

    public function pantauan()
    {
        $data['title'] = "Data Pantauan";
        $data['pantau'] = $this->m_cctv->ambil_pantau();
        $data['user'] = $this->session->userdata('nama');

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('cctv/pantau', $data);
        $this->load->view('templates/footer');

    }

    public function tambah_pantau()
    {
        $data['lokasi_terpilih'] = [''];
        $data['title'] = "Tambah Pantauan";
        $data['cctv'] = $this->m_cctv->ambil_data();
        $data['user'] = $this->session->userdata('nama');

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('cctv/tambahpantau', $data);
        $this->load->view('templates/footer');
    }

    public function simpan_pantau()
    {
        $lokasi_mati = $this->input->post('lokasi_mati');
        $lokasi_mati_str = implode(",", $lokasi_mati);

        // Simpan data pantauan
        $data = [
            'tanggal' => $this->input->post('tanggal'),

            'cctv_aktif' => $this->input->post('cctv_aktif'),
            'cctv_mati' => $this->input->post('cctv_mati'),
            'petugas'   => $this->input->post('petugas'),
            
            'lokasi_mati' => $lokasi_mati_str,
            'keterangan' => $this->input->post('keterangan')
        ];
        $this->m_cctv->insert_pantau($data);

        // Update kondisi CCTV
        // 1. Semua CCTV default jadi 'Aktif'
       // $this->db->update('cctv', ['kondisi' => 'Aktif']);

        // 2. CCTV yang mati diupdate jadi 'Mati'
        if (!empty($lokasi_mati)) {
            $this->db->where_in('letak_cctv', $lokasi_mati)
                ->update('cctv', ['kondisi' => 'Mati']);
        }

        redirect('cctv/pantauan');
    }

    public function edit_pantau($id)
    {
        $data['lokasi_terpilih'] = [''];
        $data['title'] = "Edit Pantauan CCTV";
        $data['user'] =
        $this->session->userdata('nama');
        $data['pantau'] = $this->m_cctv->get_id_pantau($id);
        $data['cctv'] = $this->m_cctv->ambil_data();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar', $data);
        $this->load->view('cctv/editpantau', $data);
        $this->load->view('templates/footer');
        
    }

    public function hapus_pantau($id)
    {
        $this->m_cctv->hapus_pantau($id);
        echo "<script>alert('Berhasil Hapus Data');
        window.location.href='" . site_url('cctv/pantauan') . "';
         </script>";
    }

    function update_pantau($id)
     {
      $data = [
        'tanggal'
      ] ; 
    }
}

/* End of file Cctv.php */


?>