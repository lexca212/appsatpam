<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_surat extends CI_Model
{
    public function ambil_data()
    {
        return $this->db->get('surat')->result();


    }
    public function get_by_id($id)
    {
        return $this->db->get_where('surat', [
            'id' => $id
        ])->row();

    }
    public function insert($data)
    {
        return $this->db->insert('surat', $data);


    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('surat', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', $id)->delete('surat');
    }

}

/* End of file M_tamu.php */

?>