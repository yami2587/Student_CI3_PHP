<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Session_master extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('admin_id')) {
            redirect('auth/login');
        }
        $this->load->model('Session_model', 'sessionModel');
    }

    // list sessions
    public function index() {
        $data['sessions'] = $this->sessionModel->get_all();
        $this->load->view('layouts/header', $data);
        $this->load->view('session/list', $data);
        $this->load->view('layouts/footer', $data);
    }

    // show add form
    public function add() {
        $this->load->view('layouts/header');
        $this->load->view('session/add');
        $this->load->view('layouts/footer');
    }

    // handle create POST
    public function create() {
        if ($this->input->method() !== 'post') {
            redirect('session/add');
        }

        $this->form_validation->set_rules('start_year', 'Start Year', 'required|integer|greater_than[1900]|less_than[2100]');
        $this->form_validation->set_rules('end_year', 'End Year', 'required|integer|greater_than[1900]|less_than[2100]');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('layouts/header');
            $this->load->view('session/add');
            $this->load->view('layouts/footer');
            return;
        }

        $start = $this->input->post('start_year', TRUE);
        $end   = $this->input->post('end_year', TRUE);

        $this->sessionModel->insert($start, $end);
        $this->session->set_flashdata('success', 'Session added successfully.');
        redirect('session');
    }
}
