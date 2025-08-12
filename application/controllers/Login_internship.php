<?php
defined ('BASEPATH') OR exit('No direct script access allowed');

class Login_internship extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database(); // Load the database
        $this->load->helper('url'); // Load the URL helper
        $this->load->library('session'); // Load session library for managing sessions
    }

    public function index() {
        // Load the login view
        $this->load->view('login_internship');
    }

    public function authenticate() {
        // Get input data
        $full_name = $this->input->post('full_name');
        $email = $this->input->post('email');

        // Query the database for user
        $this->db->where('full_name', $full_name);
        $this->db->where('email', $email);
        $query = $this->db->get('users');

        if ($query->num_rows() == 1) {
            // Successful login
            $user = $query->row(); // Fetch the user data

            // Store user information in session
            $this->session->set_userdata('user_id', $user->id);
            $this->session->set_userdata('full_name', $user->full_name);

            // Redirect to login success page
            redirect('http://localhost/Codeigniter/bcit-ci-CodeIgniter-bcb17eb/index.php/login_internship/success');

        } else {
            // Invalid credentials
            $data['error'] = 'Invalid full name or email. Please try again.';
            $this->load->view('login_internship', $data);
        }
    }

    public function success() {
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            // Not logged in, redirect to login page
            redirect('login_internship');
        }

        // Fetch user data from session
        $data['full_name'] = $this->session->userdata('full_name');
        $data['user_id'] = $this->session->userdata('user_id');

        // Load the success view with user details
        $this->load->view('login_success', $data);
    }

    public function edit($user_id) {
        // Fetch the user's details from the database
        $this->db->where('id', $user_id);
        $query = $this->db->get('users');
        $data['user'] = $query->row(); // Get the user data

        // Load the edit view with user details
        $this->load->view('edit_profile', $data);
    }

    // Update user profile in the database
    public function update_profile($user_id) {
        // Get the updated input values
        $data = array(
            'full_name' => $this->input->post('full_name'),
            'email' => $this->input->post('email'),
            'phone' => $this->input->post('phone'),
            'place' => $this->input->post('place'),
            'qualification' => $this->input->post('qualification'),
            'program' => $this->input->post('program')
        );

        // Update the user's details in the database
        $this->db->where('id', $user_id);
        $this->db->update('users', $data);

        // Redirect without duplicating index.php
        redirect('http://localhost/Codeigniter/bcit-ci-CodeIgniter-bcb17eb/index.php/login_internship/success');
    }

    public function delete($user_id) {
        // Delete user data from database
        $this->db->delete('users', array('id' => $user_id));

        // Destroy session and redirect to login page
        $this->session->sess_destroy();
        redirect('http://localhost/Codeigniter/bcit-ci-CodeIgniter-bcb17eb/index.php/login_internship');
    }
}
?>