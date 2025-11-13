<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Class_model extends CI_Model {

    protected $table = 'class_master';

    public function __construct() {
        parent::__construct();
    }

    public function get_all() {
        return $this->db->order_by('class_name', 'ASC')->get($this->table)->result_array();
    }

    public function insert($class_name) {
        return $this->db->insert($this->table, [
            'class_name' => $class_name
        ]);
    }
}
