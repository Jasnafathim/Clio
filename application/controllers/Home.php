<?php
class Home extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->helper('url');  // Load URL helper
    }

    public function index() {
        $this->load->view('home_view');  // Load the home view
    }
}
