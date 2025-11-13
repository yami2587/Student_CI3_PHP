<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // ensure logged in
        if (!$this->session->userdata('admin_id')) {
            redirect('auth/login');
        }
    }

    public function index() {
        $data = [];
        $data['username'] = $this->session->userdata('username');
        $this->load->view('layouts/header', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('layouts/footer', $data);
    }
}
