<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_tamu extends CI_Model
{
    public function ambil_data()
    {
        return $this->db->get('tamu')->result();


    }
    public function get_by_id($id)
    {
        return $this->db->get_where('tamu', [
            'id' => $id
        ])->row();

    }
    public function insert($data)
    {
        return $this->db->insert('tamu', $data);


    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('tamu', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', $id)->delete('tamu');
    }

}

/* End of file M_tamu.php */

?>