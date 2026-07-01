<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Service_model extends CI_Model {

    private $table = 'services';

    public function get_all($active_only = false) {
        if ($active_only) {
            $this->db->where('is_active', 1);
        }
        return $this->db->order_by('urutan', 'ASC')->get($this->table)->result();
    }

    public function get_by_id($id) {
        return $this->db->where('id', $id)->get($this->table)->row();
    }

    public function get_by_slug($slug) {
        return $this->db->where('slug', $slug)->get($this->table)->row();
    }

    public function insert($data) {
        // Auto-generate slug if not provided
        if (empty($data['slug']) && !empty($data['nama'])) {
            $data['slug'] = $this->make_slug($data['nama']);
        }
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        if (empty($data['slug']) && !empty($data['nama'])) {
            $data['slug'] = $this->make_slug($data['nama']);
        }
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
     * Decode JSON fitur array
     */
    public function decode_fitur($service) {
        if (is_string($service->fitur)) {
            $service->fitur_array = json_decode($service->fitur, true) ?: [];
        } else {
            $service->fitur_array = [];
        }
        return $service;
    }

    private function make_slug($text) {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        return trim($text, '-');
    }
}
