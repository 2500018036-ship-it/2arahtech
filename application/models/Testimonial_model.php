<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Testimonial_model extends CI_Model {

    private $table = 'testimonials';

    public function get_all($active_only = false) {
        if ($active_only) {
            $this->db->where('is_active', 1);
        }
        return $this->db->order_by('urutan', 'ASC')->get($this->table)->result();
    }

    public function get_by_id($id) {
        return $this->db->where('id', $id)->get($this->table)->row();
    }

    public function get_by_token($token) {
        return $this->db->where('token', $token)->get($this->table)->row();
    }

    public function token_exists($token) {
        return $this->db->where('token', $token)->count_all_results($this->table) > 0;
    }

    /**
     * Check if a token has been used (testimonial submitted)
     * A token is "used" if there's a record with that token AND it has isi (content)
     */
    public function token_used($token) {
        $row = $this->get_by_token($token);
        return $row && !empty($row->isi);
    }

    /**
     * Generate a unique token (32 char hex string)
     */
    public function generate_token() {
        do {
            $token = bin2hex(random_bytes(16));
        } while ($this->token_exists($token));
        return $token;
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id) {
        // Hapus foto jika ada
        $row = $this->get_by_id($id);
        if ($row && $row->foto) {
            $file = './uploads/testimonials/' . $row->foto;
            if (file_exists($file)) unlink($file);
        }
        return $this->db->delete($this->table, ['id' => $id]);
    }

    public function count_all() {
        return $this->db->count_all_results($this->table);
    }
}
