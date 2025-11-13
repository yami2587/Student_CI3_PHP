<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Students extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('admin_id')) redirect('auth/login');

        $this->load->model('Student_model', 'studentModel');
        $this->load->model('Class_model', 'classModel');
        $this->load->model('Session_model', 'sessionModel');
        $this->load->library('pagination');
    }

    // LIST with pagination + search + toggle view
    public function index() {
        $search = $this->input->get('q', TRUE);
        $view_type = $this->input->get('view') ?? 'table';

        // Pagination config
        $config = [];
        $config['base_url'] = site_url('students') . ($search ? '?q=' . urlencode($search) : '');
        $config['per_page'] = 8;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'per_page'; // default
        $config['total_rows'] = $this->studentModel->count_filtered($search);

        // Bootstrap 5 pagination markup
        $config['full_tag_open'] = '<nav><ul class="pagination">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '</span></li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['attributes'] = array('class' => 'page-link');

        $this->pagination->initialize($config);

        $page = (int)$this->input->get('per_page') ?: 0;
        $students = $this->studentModel->get_paginated($config['per_page'], $page, $search);

        $data = [
            'students' => $students,
            'view_type' => $view_type,
            'pagination' => $this->pagination->create_links(),
            'search' => $search
        ];

        $this->load->view('layouts/header');
        $this->load->view('students/list', $data);
        $this->load->view('layouts/footer');
    }

    // ADD form
    public function add() {
        $data['classes'] = $this->classModel->get_all();
        $data['sessions'] = $this->sessionModel->get_all();

        $this->load->view('layouts/header');
        $this->load->view('students/add', $data);
        $this->load->view('layouts/footer');
    }

    // CREATE
    public function create() {
        $this->form_validation->set_rules('student_name', 'Student Name', 'required|trim');
        $this->form_validation->set_rules('roll_no', 'Roll No', 'required|trim|is_unique[students.roll_no]');
        $this->form_validation->set_rules('class_id', 'Class', 'required|integer');
        $this->form_validation->set_rules('session_id', 'Session', 'required|integer');

        if ($this->form_validation->run() === FALSE) {
            return $this->add();
        }

        $image_name = $this->_do_upload_image();

        $data = $this->_collect_post_data();
        $data['image'] = $image_name;

        $this->studentModel->insert($data);
        $this->session->set_flashdata('success', 'Student added successfully!');
        redirect('students');
    }

    // EDIT form
    public function edit($id = null) {
        $id = (int)$id;
        $student = $this->studentModel->get_by_id($id);
        if (!$student) {
            show_404();
            return;
        }

        $data['student'] = $student;
        $data['classes'] = $this->classModel->get_all();
        $data['sessions'] = $this->sessionModel->get_all();

        $this->load->view('layouts/header');
        $this->load->view('students/edit', $data);
        $this->load->view('layouts/footer');
    }

    // UPDATE
    public function update($id = null) {
        $id = (int)$id;
        $student = $this->studentModel->get_by_id($id);
        if (!$student) {
            show_404();
            return;
        }

        // If roll_no changed, ensure unique (manual check)
        $this->form_validation->set_rules('student_name', 'Student Name', 'required|trim');
        $this->form_validation->set_rules('roll_no', 'Roll No', 'required|trim');
        $this->form_validation->set_rules('class_id', 'Class', 'required|integer');
        $this->form_validation->set_rules('session_id', 'Session', 'required|integer');

        if ($this->form_validation->run() === FALSE) {
            return $this->edit($id);
        }

        // If user uploaded new image, delete old file
        $new_image = null;
        if (!empty($_FILES['image']['name'])) {
            $new_image = $this->_do_upload_image();
            // remove old file if exists
            if ($student['image'] && file_exists(FCPATH . 'uploads/students/' . $student['image'])) {
                @unlink(FCPATH . 'uploads/students/' . $student['image']);
            }
        }

        $data = $this->_collect_post_data();
        if ($new_image) $data['image'] = $new_image;

        $this->studentModel->update($id, $data);
        $this->session->set_flashdata('success', 'Student updated successfully!');
        redirect('students');
    }

    // DELETE
    public function delete($id = null) {
        $id = (int)$id;
        $student = $this->studentModel->get_by_id($id);
        if (!$student) {
            show_404();
            return;
        }

        // delete image file
        if ($student['image'] && file_exists(FCPATH . 'uploads/students/' . $student['image'])) {
            @unlink(FCPATH . 'uploads/students/' . $student['image']);
        }

        $this->studentModel->delete($id);
        $this->session->set_flashdata('success', 'Student deleted successfully!');
        redirect('students');
    }

    // PROFILE PAGE
    public function profile($id = null) {
        $id = (int)$id;
        $student = $this->studentModel->get_by_id($id);
        if (!$student) {
            show_404();
            return;
        }

        $data['student'] = $student;
        $this->load->view('layouts/header');
        $this->load->view('students/profile', $data);
        $this->load->view('layouts/footer');
    }

    // helper: collect POST data into array
    private function _collect_post_data() {
        return [
            'roll_no' => $this->input->post('roll_no', TRUE),
            'student_name' => $this->input->post('student_name', TRUE),
            'class_id' => (int)$this->input->post('class_id', TRUE),
            'session_id' => (int)$this->input->post('session_id', TRUE),
            'contact_number' => $this->input->post('contact_number', TRUE),
            'address' => $this->input->post('address', TRUE),
            'details' => $this->input->post('details', TRUE),
            'guardian_name' => $this->input->post('guardian_name', TRUE),
            'guardian_number' => $this->input->post('guardian_number', TRUE),
            'dob' => $this->input->post('dob', TRUE)
        ];
    }

    // helper: upload image, returns file name or null
    private function _do_upload_image() {
        if (empty($_FILES['image']['name'])) return null;

        $config['upload_path'] = './uploads/students/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 2048;
        $config['file_name'] = time() . '_' . preg_replace('/\s+/', '_', $_FILES['image']['name']);

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('image')) {
            return $this->upload->data('file_name');
        } else {
            // set flash error and redirect back to add/edit
            $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
            redirect($_SERVER['HTTP_REFERER'] ?? 'students');
        }
    }
}
