<?php
class UserController extends CI_Controller {
    function __construct() {
        parent::__construct();
        $this->load->helper('url');
        $this->load->model('UserModel');
        $this->load->library('form_validation'); // Load form validation library
    }

    public function index() {
        $this->load->view('userheader');
        $this->load->view('usernavbar');
        $this->load->view('home');
        $this->load->view('user_footer');
    }

    public function register() {
        $this->load->view('userheader');
        $this->load->view('usernavbar');
        $this->load->view('home');
        $this->load->view('user_footer');
    }

    public function do_register() {
        // Set validation rules
        $this->form_validation->set_rules('fullname', 'Full Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('phone', 'Phone Number', 'required|numeric');
        $this->form_validation->set_rules('place', 'Place', 'required');
        $this->form_validation->set_rules('qualification', 'Qualification', 'required');
        $this->form_validation->set_rules('program', 'Program', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() == FALSE) {
            // Validation failed
            $this->userregister();
        } else {
            // Save user to the database
            $this->UserModel->register_user();
            redirect('UserController/user_list');
        }
    }

    public function login() {
        $this->load->view('userheader');
        $this->load->view('usernavbar');
        $this->load->view('home');
        $this->load->view('user_footer');
    }

    public function do_login() {
        // Implement your login logic here
    }

    public function user_list() {
        $data['users'] = $this->UserModel->get_users();
        $this->load->view('userheader');
        $this->load->view('usernavbar');
        $this->load->view('user_list', $data);
        $this->load->view('user_footer');
    }

    public function edit($id) {
        $data['user'] = $this->UserModel->get_user($id);
        $this->load->view('userheader');
        $this->load->view('usernavbar');
        $this->load->view('edit_user', $data);
        $this->load->view('user_footer');
    }

    public function update() {
        // Set validation rules
        $this->form_validation->set_rules('fullname', 'Full Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('phone', 'Phone Number', 'required|numeric');
        $this->form_validation->set_rules('place', 'Place', 'required');
        $this->form_validation->set_rules('qualification', 'Qualification', 'required');
        $this->form_validation->set_rules('program', 'Program', 'required');

        if ($this->form_validation->run() == FALSE) {
            // Validation failed
            $this->edit($this->input->post('id'));
        } else {
            // Update user in the database
            $this->UserModel->update_user();
            redirect('UserController/user_list');
        }
    }

    public function delete($id) {
        $this->UserModel->delete_user($id);
        redirect('UserController/user_list');
    }
}
?>
