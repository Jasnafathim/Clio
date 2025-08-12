<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
        $this->load->database();
    }

    public function index() {
        $this->load->view('login_view');
    }

    public function authenticate() {
        // Get input data
        $email = $this->input->post('email');
        $full_name = $this->input->post('full_name');

        // Validate user credentials
        $this->db->where('email', $email);
        $this->db->where('full_name', $full_name);
        $query = $this->db->get('user'); // Check against 'user' table

        if ($query->num_rows() > 0) {
            // User is authenticated
            $this->session->set_flashdata('success', 'Login successful!');
            redirect('home'); // Redirect to home page
        } else {
            // Authentication failed
            $this->session->set_flashdata('error', 'Invalid email or full name.');
            redirect('login'); // Redirect back to login page
        }
    }

    public function forgot_password() {
        // Load the forgot password view
        $this->load->view('forgot_password_view');
    }

    public function update_credentials() {
        // Get input data
        $email = $this->input->post('email');
        $full_name = $this->input->post('full_name');

        // Update logic (in this example, we just check if the user exists)
        $this->db->where('email', $email);
        $this->db->where('full_name', $full_name);
        $query = $this->db->get('user');

        if ($query->num_rows() > 0) {
            // In real scenarios, you would generate a reset link or directly allow updates.
            $this->session->set_flashdata('success', 'Credentials updated successfully!');
            redirect('login'); // Redirect to login page
        } else {
            // User not found
            $this->session->set_flashdata('error', 'User not found.');
            redirect('login/forgot_password'); // Redirect back to forgot password page
        }
    }
}
