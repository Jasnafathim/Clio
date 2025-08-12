<?php
class Validform extends CI_Controller{
    public function index(){
        $this->load->helpers(array('form'));
        $this->load->library('form_validation');
        $this->form_validation->set_rules('tn','Name','required');
        if($this->form_validation->run()==FALSE){
            $this->load->view('myform');
        }
        else{
            $this->load->view('formsuccess');
        }
    }
}
?>