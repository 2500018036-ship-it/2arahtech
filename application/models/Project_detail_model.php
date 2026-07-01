<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Project_detail_model extends CI_Model {

    private $table = 'project_details';

    public function get_by_project_id($project_id) {
        return $this->db->where('project_id', $project_id)->get($this->table)->row();
    }

    public function get_by_id($id) {
        return $this->db->where('id', $id)->get($this->table)->row();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($project_id, $data) {
        $this->db->where('project_id', $project_id);
        return $this->db->update($this->table, $data);
    }

    public function delete_by_project_id($project_id) {
        return $this->db->delete($this->table, array('project_id' => $project_id));
    }

    public function exists($project_id) {
        return $this->db->where('project_id', $project_id)->count_all_results($this->table) > 0;
    }
}