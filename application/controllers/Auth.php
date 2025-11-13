<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }

    public function login() {
        // If already logged in, send to dashboard
        if ($this->session->userdata('admin_id')) {
            redirect('dashboard');
        }

        $data = [];
        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('username', 'Username', 'trim|required');
            $this->form_validation->set_rules('password', 'Password', 'trim|required');

            if ($this->form_validation->run()) {
                $username = $this->input->post('username', TRUE);
                $password = md5($this->input->post('password', TRUE)); // simple hashing for learning

                $admin = $this->db->get_where('admin', [
                    'username' => $username,
                    'password' => $password
                ])->row();

                if ($admin) {
                    // set session
                    $this->session->set_userdata([
                        'admin_id' => $admin->admin_id,
                        'username' => $admin->username
                    ]);

                    // optional: set a cookie for "remember me" — example (expires 7 days)
                    if ($this->input->post('remember')) {
                        $cookie = array(
                            'name'   => 'remember_admin',
                            'value'  => $admin->admin_id . '|' . md5($admin->username . $admin->password),
                            'expire' => 86400 * 7,
                            'secure' => false
                        );
                        $this->input->set_cookie($cookie);
                    }

                    redirect('dashboard');
                } else {
                    $data['error'] = 'Invalid username or password.';
                }
            }
        }

        $this->load->view('auth/login', $data);
    }

    public function logout() {
        // destroy session and cookie if present
        $this->session->sess_destroy();
        delete_cookie('remember_admin');
        redirect('auth/login');
    }
}
