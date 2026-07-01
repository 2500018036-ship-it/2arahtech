<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pricing_model extends CI_Model {

    private $table = 'pricing';

    public function get_all($active_only = false) {
        if ($active_only) {
            $this->db->where('is_active', 1);
        }
        return $this->db->order_by('urutan', 'ASC')->get($this->table)->result();
    }

    public function get_by_id($id) {
        return $this->db->where('id', $id)->get($this->table)->row();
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

    /**
     * Decode JSON fitur: returns array of {text, included} objects
     */
    public function decode_fitur($pricing) {
        if (is_string($pricing->fitur)) {
            $pricing->fitur_array = json_decode($pricing->fitur, true) ?: [];
        } else {
            $pricing->fitur_array = [];
        }
        return $pricing;
    }

    /**
     * Toggle featured status (only one can be featured at a time)
     */
    public function set_featured($id) {
        $this->db->update($this->table, ['is_featured' => 0]);
        $this->db->where('id', $id);
        return $this->db->update($this->table, ['is_featured' => 1]);
    }
}
