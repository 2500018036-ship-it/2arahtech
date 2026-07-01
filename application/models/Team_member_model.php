<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Team_member_model extends CI_Model
{

    private $table = 'team_members';

    public function get_all($active_only = false)
    {
        $this->db->select('team_members.*, admin.username');
        $this->db->join('admin', 'admin.id = team_members.user_id', 'left');
        if ($active_only) $this->db->where('team_members.is_active', 1);
        $rows = $this->db->order_by('team_members.urutan', 'ASC')->get($this->table)->result();
        foreach ($rows as &$r) $r = $this->decode_skills($r);
        return $rows;
    }

    public function get_by_id($id)
    {
        $this->db->select('team_members.*, admin.username');
        $this->db->join('admin', 'admin.id = team_members.user_id', 'left');
        $row = $this->db->where('team_members.id', $id)->get($this->table)->row();
        return $row ? $this->decode_skills($row) : null;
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
        $row = $this->get_by_id($id);
        if ($row && $row->foto) {
            $f = './uploads/team/' . $row->foto;
            if (file_exists($f)) unlink($f);
        }
        return $this->db->delete($this->table, ['id' => $id]);
    }

    public function count_all()
    {
        return $this->db->count_all_results($this->table);
    }

    /**
     * Cek apakah username sudah dipakai di tabel admin
     */
    public function is_username_taken($username)
    {
        return $this->db->where('username', $username)->count_all_results('admin') > 0;
    }

    /**
     * Hitung tahun pengalaman dari tahun_mulai
     */
    public function get_experience_years($member)
    {
        if (empty($member->tahun_mulai)) return 0;
        return date('Y') - $member->tahun_mulai;
    }

    /**
     * Decode JSON skills array
     */
    public function decode_skills($member)
    {
        if (!empty($member->skills_json) && is_string($member->skills_json)) {
            $member->skills_array = json_decode($member->skills_json, true) ?: [];
        } else {
            $member->skills_array = [];
        }
        return $member;
    }
}
