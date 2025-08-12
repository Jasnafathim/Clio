<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home_internship extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url'); // Load URL helper
    }

    public function index() {
        $this->load->view('home_internship'); // Load the homepage view
    }

    public function internship() {
        $this->load->view('internship_internship'); // Load the internship view
    }

    public function about() {
        $this->load->view('internship_about');
    }

    public function contact() {
        $this->load->view('internship_contact');
    }
    public function register() {
        $this->load->view('register_internship');
    }

}
?>