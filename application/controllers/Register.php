<?php
class Register extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url');
    }
    function index(){
        $this->load->view('register_view');
    }
    function insert(){
        $this->load->model('Register');
        $this->Register->reginsert();
        $data['query']=$this->Register->regdetails();
        $this->load->view('regview',$data);
        
    }
    function fetchdata(){
        $id=$_REQUEST['id'];
        $this->load->model('RegisterModel');
        $data['query']=$this->Register->fetchm($id);
        $this->load->view('updateform',$data);
    }
    function myupdate(){
        $this->load->model('RegisterModel');
        $this->Register->regupdate();
        $data['query']=$this->Register->regdetails();
        $this->load->view('register_output_view',$data);
    }
    function del(){
        $id=$_REQUEST['id'];
        $this->load->model('Register');
        $this->Register->mydel($id);
        $data['query']=$this->Register->regdetails();
        $this->load->view('register_output_view',$data);
    }
        
}

?>