<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student_model extends CI_Model {

    private $table = 'students';

    public function __construct() {
        parent::__construct();
    }

    public function get_all() {
        $this->db->select('students.*, class_master.class_name, session_master.start_year, session_master.end_year');
        $this->db->from($this->table);
        $this->db->join('class_master', 'class_master.class_id = students.class_id');
        $this->db->join('session_master', 'session_master.session_id = students.session_id');
        $this->db->order_by('student_id', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_by_id($id) {
        $this->db->select('students.*, class_master.class_name, session_master.start_year, session_master.end_year');
        $this->db->from($this->table);
        $this->db->join('class_master', 'class_master.class_id = students.class_id');
        $this->db->join('session_master', 'session_master.session_id = students.session_id');
        $this->db->where('student_id', (int)$id);
        return $this->db->get()->row_array();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        $this->db->where('student_id', (int)$id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id) {
        $this->db->where('student_id', (int)$id);
        return $this->db->delete($this->table);
    }

    // For pagination + search
    public function count_filtered($search = null) {
        if ($search) {
            $this->db->like('students.student_name', $search);
            $this->db->or_like('students.roll_no', $search);
        }
        return $this->db->count_all_results($this->table);
    }

    public function get_paginated($limit, $offset, $search = null) {
        $this->db->select('students.*, class_master.class_name, session_master.start_year, session_master.end_year');
        $this->db->from($this->table);
        $this->db->join('class_master', 'class_master.class_id = students.class_id', 'left');
        $this->db->join('session_master', 'session_master.session_id = students.session_id', 'left');

        if ($search) {
            $this->db->group_start();
            $this->db->like('students.student_name', $search);
            $this->db->or_like('students.roll_no', $search);
            $this->db->group_end();
        }

        $this->db->order_by('student_id', 'DESC');
        $this->db->limit((int)$limit, (int)$offset);
        return $this->db->get()->result_array();
    }

    public function count_all() {
        return $this->db->count_all($this->table);
    }
}
