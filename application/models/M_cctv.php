<?php


defined('BASEPATH') or exit('No direct script access allowed');

class M_cctv extends CI_Model
{

    public function ambil_data()
    {
        return $this->db->get('cctv')->result();
    }
    public function tambah_data($data)
    {

        /* $this->db->where('no_cctv', $data['no_cctv']);
         $cek = $this->db->get('cctv')->num_rows();

         if ($cek > 0) {
             echo "<script>alert('data nomer kamera sama atau sudah ada!');
             window.location.href='" . base_url('cctv/tambah_data') . "';
             </script>";
             exit;
         }*/


        return $this->db->insert('cctv', $data);
    }
    public function hapus_data($id)
    {
        return $this->db->where('id', $id)->delete('cctv');
    }
    public function get_id_data($id)
    {
       return $this->db->get_where('cctv', [
            'id' => $id
        ]);
        
    }

    public function update($id, $data)
    {
       return $this->db->where('id', $id)->update('cctv', $data);
    }
        //pantauan CCTv
        public function ambil_pantau(
    ) {
        return $this->db->get('pantau_cctv')->result();
    }
    public function insert_pantau($data)
    {
        return $this->db->insert('pantau_cctv', $data);
    }

     public function get_id_pantau($id)
    {
       return $this->db->get_where('pantau_cctv', [
            'id' => $id
        ])->row();
        
    }

    function update_pantau($id, $data) 
    {
        return $this->db->where('id', $id)->update('pantau_cctv', $data);
    }

    public function hapus_pantau($id)
    {
        return $this->db->where('id', $id)->delete('pantau_cctv');
    }

}

/* End of file M_cctv.php */


?>