<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Session_model extends CI_Model {

    protected $table = 'session_master';

    public function __construct() {
        parent::__construct();
    }

    public function get_all() {
        return $this->db->order_by('start_year', 'DESC')->get($this->table)->result_array();
    }

    public function insert($start, $end) {
        $data = [
            'start_year' => (int)$start,
            'end_year'   => (int)$end
        ];
        return $this->db->insert($this->table, $data);
    }
}
