<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tech_stack_model extends CI_Model
{

    private $table = 'tech_stack';

    public function get_all($active_only = false)
    {
        if ($active_only) $this->db->where('is_active', 1);
        return $this->db->order_by('urutan', 'ASC')->get($this->table)->result();
    }

    public function get_by_id($id)
    {
        return $this->db->where('id', $id)->get($this->table)->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->delete($this->table, ['id' => $id]);
    }

    public function count_all()
    {
        return $this->db->count_all_results($this->table);
    }
}
