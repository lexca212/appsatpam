<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class M_users extends CI_Model {

    public function ambil_data() {
        return $this->db->get('users')->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('users', [
            'id' => $id
        ]);
    }

    public function tambah($data)
    {
        return $this->db->insert('users', $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update('users', $data);
    }
}

/* End of file M_users.php */


?>