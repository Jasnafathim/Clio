
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register_internship extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
        $this->load->library('form_validation');
    }

    public function index() {
        $this->load->view('register_internship');
    }

    public function register() {
        // Set validation rules
        $this->form_validation->set_rules('full_name', 'Full Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('phone', 'Phone', 'required');
        $this->form_validation->set_rules('place', 'Place', 'required');
        $this->form_validation->set_rules('qualification', 'Qualification', 'required');
        $this->form_validation->set_rules('program', 'Program', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('register_internship');
        } else {
            $data = array(
                'full_name' => $this->input->post('full_name'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'place' => $this->input->post('place'),
                'qualification' => $this->input->post('qualification'),
                'program' => $this->input->post('program'),
            );
            if ($this->db->insert('users', $data)) {
                // Prepare success message
                $success_message = 'Registration successful! Welcome to our platform.';
                // Load the home view with the success message
                $this->load->view('login_internship', ['success_msg' => $success_message]);
            } else {
                // If insert fails, reload the form with an error message
                $data['error'] = 'There was a problem with registration. Please try again.';
                $this->load->view('internship_register', $data);
            }
        }
    }
}

?>