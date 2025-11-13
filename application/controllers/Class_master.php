<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Class_master extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('admin_id')) {
            redirect('auth/login');
        }
        $this->load->model('Class_model', 'classModel');
    }

    public function index() {
        $data['classes'] = $this->classModel->get_all();
        $this->load->view('layouts/header');
        $this->load->view('class/list', $data);
        $this->load->view('layouts/footer');
    }

    public function add() {
        $this->load->view('layouts/header');
        $this->load->view('class/add');
        $this->load->view('layouts/footer');
    }

    public function create() {
        if ($this->input->method() !== 'post') {
            redirect('class/add');
        }

        $this->form_validation->set_rules('class_name', 'Class Name', 'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->add();
            return;
        }

        $class_name = $this->input->post('class_name', TRUE);
        $this->classModel->insert($class_name);

        $this->session->set_flashdata('success', 'Class added successfully.');
        redirect('class');
    }
}
