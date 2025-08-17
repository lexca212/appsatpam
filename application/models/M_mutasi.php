<?php


defined('BASEPATH') or exit('No direct script access allowed');

class M_mutasi extends CI_Model
{

    public function ambil_data()
    {
        return $this->db->get('mutasi_satpam')->result();

    }

    public function get_by_id($id)
    {
        return $this->db->get_where('mutasi', [
            'id' => $id
        ])->row();

    }

    public function insert($data)

    {
        return $this->db->insert('mutasi', $data);
        
    }



}

/* End of file M_mutasi.php */


?>