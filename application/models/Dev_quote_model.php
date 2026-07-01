<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dev_quote_model extends CI_Model {

    private $table = 'dev_quotes';

    /**
     * Ambil semua quote + data team member (JOIN)
     */
    public function get_all($active_only = false) {
        $this->db->select('dq.*, tm.nama AS member_nama, tm.role AS member_role, tm.foto AS member_foto');
        $this->db->from($this->table . ' dq');
        $this->db->join('team_members tm', 'tm.id = dq.team_member_id', 'left');
        if ($active_only) $this->db->where('dq.is_active', 1);
        $this->db->order_by('dq.urutan', 'ASC');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        $this->db->select('dq.*, tm.nama AS member_nama, tm.role AS member_role, tm.foto AS member_foto');
        $this->db->from($this->table . ' dq');
        $this->db->join('team_members tm', 'tm.id = dq.team_member_id', 'left');
        $this->db->where('dq.id', $id);
        return $this->db->get()->row();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }

    public function count_all() {
        return $this->db->count_all_results($this->table);
    }
}
