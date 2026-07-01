<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Message_model extends CI_Model
{

    private $table = 'messages';

    public function get_all()
    {
        return $this->db->order_by('tanggal', 'DESC')->get($this->table)->result();
    }

    public function get_by_id($id)
    {
        return $this->db->where('id', $id)->get($this->table)->row();
    }

    public function insert($data)
    {
        // Debug: lihat data yang akan diinsert
        log_message('debug', 'Insert message data: ' . print_r($data, true));

        $result = $this->db->insert($this->table, $data);

        // Debug: cek hasil insert
        if ($result) {
            log_message('debug', 'Insert success, ID: ' . $this->db->insert_id());
        } else {
            log_message('error', 'Insert failed: ' . print_r($this->db->error(), true));
        }

        return $result;
    }

    public function delete($id)
    {
        return $this->db->delete($this->table, array('id' => $id));
    }

    public function count_all()
    {
        return $this->db->count_all_results($this->table);
    }

    public function count_unread()
    {
        return $this->db->where('status', 'baru')->count_all_results($this->table);
    }

    public function mark_as_read($id)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, array('status' => 'dibaca'));
    }

    public function get_unread()
    {
        return $this->db->where('status', 'baru')
            ->order_by('tanggal', 'DESC')
            ->get($this->table)
            ->result();
    }

    public function delete_all()
    {
        // Ambil semua pesan untuk menghapus lampirannya
        $messages = $this->get_all();

        // Hapus semua file lampiran
        foreach ($messages as $msg) {
            if ($msg->lampiran) {
                $file_path = './uploads/messages/' . $msg->lampiran;
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
            }
        }

        // Hapus semua data dari database
        return $this->db->empty_table($this->table);
    }
}
