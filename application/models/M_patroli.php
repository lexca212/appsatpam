<?php


defined('BASEPATH') OR exit('No direct script access allowed');

class M_patroli extends CI_Model {

    //datatables SSP

    var $table = 'patroli'; // tabel DB untuk patroli
    var $column_order = ['id','tanggal_patroli','jam_patroli',null]; // kolom untuk order
    var $column_search = ['petugas_ruang_patroli','tanggal_patroli','jam_patroli','satpam_patroli']; // kolom untuk search
    var $order = ['id' => 'desc']; // urutan default

    private function _get_datatables_query()
    {
        $this->db->from($this->table);

        $i = 0;
        foreach ($this->column_search as $item) {
            if($_POST['search']['value']) {
                if($i===0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if(count($this->column_search)-1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        if(isset($_POST['order'])) {
            $this->db->order_by(
                $this->column_order[$_POST['order'][0]['column']],
                $_POST['order'][0]['dir']
            );
        } else if(isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function get_datatables()
    {
        $this->_get_datatables_query();
        if($_POST['length'] != -1)
            $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get()->result();
    }

    function count_filtered()
    {
        $this->_get_datatables_query();
        return $this->db->get()->num_rows();
    }

    function count_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    //datatables SSP
    function ambil_data()
    {
        return $this->db->get('patroli');
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('patroli', [
            'id' => $id
        ])->row();
        
    }

    public function insert($data)
    {
        return $this->db->insert('patroli', $data);
    }
    
    public function update($id, $data) {
        return $this->db->where('id', $id)->update('patroli', $data);
                
    }
    function delete($id) {
        return $this->db->where('id', $id)->delete('patroli');
        
    }
    

}

?>


