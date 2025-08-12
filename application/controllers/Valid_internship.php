<?php
class Valid_internship extends CI_Controller{
    public function index(){
        $this->load->helpers(array('form'));
        $this->load->library('form_validation');
        $this->form_validation->set_rules('fullname','fullname','required');
        $this->form_validation->set_rules('email','email','required');
        if($this->form_validation->run()==FALSE){
            $this->load->view('internship_register');
        }
        else{
            $this->load->view('formsuccess');
        }
    }
}
?>