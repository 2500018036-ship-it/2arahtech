<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Project_model extends CI_Model {

    private $table = 'projects';

    public function get_all() {
        $rows = $this->db->order_by('urutan', 'ASC')
                        ->order_by('created_at', 'DESC')
                        ->get($this->table)->result();

        return $this->normalize_project_images($rows);
    }

    /**
     * Hanya project yang status = 'published' — digunakan di frontend
     */
    public function get_published() {
        $rows = $this->db->where('status', 'published')
                        ->order_by('featured', 'DESC')
                        ->order_by('urutan', 'ASC')
                        ->order_by('created_at', 'DESC')
                        ->get($this->table)->result();

        return $this->normalize_project_images($rows);
    }

    /**
     * Project unggulan untuk ditampilkan di homepage (featured = 1)
     */
    public function get_featured($limit = 6) {
        $rows = $this->db->where('status', 'published')
                        ->where('featured', 1)
                        ->order_by('urutan', 'ASC')
                        ->limit($limit)
                        ->get($this->table)->result();

        return $this->normalize_project_images($rows);
    }

    public function get_by_id($id) {
        $row = $this->db->where('id', $id)->get($this->table)->row();

        return $this->normalize_project_image($row);
    }

    public function get_by_kategori($kategori) {
        $rows = $this->db->where('kategori', $kategori)
                        ->where('status', 'published')
                        ->order_by('urutan', 'ASC')
                        ->get($this->table)->result();

        return $this->normalize_project_images($rows);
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

    public function count_published() {
        return $this->db->where('status', 'published')
                        ->count_all_results($this->table);
    }

    /**
     * Ambil daftar kategori yang unik — untuk filter portfolio
     */
    public function get_categories() {
        $this->db->select('DISTINCT kategori');
        $this->db->where('status', 'published');
        $this->db->where('kategori IS NOT NULL', null, false);
        $result = $this->db->get($this->table)->result();
        return array_column($result, 'kategori');
    }

    /**
     * Hindari URL 404 untuk image project yang filenya sudah tidak ada di server.
     */
    private function normalize_project_images($rows)
    {
        if (empty($rows)) {
            return $rows;
        }

        foreach ($rows as $idx => $row) {
            $rows[$idx] = $this->normalize_project_image($row);
        }

        return $rows;
    }

    private function normalize_project_image($row)
    {
        if (!$row || empty($row->gambar)) {
            return $row;
        }

        $image_path = FCPATH . 'uploads/projects/' . $row->gambar;
        if (!is_file($image_path)) {
            $row->gambar = null;
        }

        return $row;
    }
}
