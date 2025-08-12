<?php
class Myform extends CI_Controller{
    function __construct(){
        parent::__construct();
        $this->load->helper('url');
    }
    function index(){
        $this->load->view('form1');
    }
    function insert(){
        $this->load->model('Regmodel');
        $this->Regmodel->reginsert();
        $data['query']=$this->Regmodel->regdetails();
        $this->load->view('regview',$data);
        
    }
    function fetchdata(){
        $id=$_REQUEST['id'];
        $this->load->model('Regmodel');
        $data['query']=$this->Regmodel->fetchm($id);
        $this->load->view('updateform',$data);
    }
    function myupdate(){
        $this->load->model('Regmodel');
        $this->Regmodel->regupdate();
        $data['query']=$this->Regmodel->regdetails();
        $this->load->view('regview',$data);
    }
    function del(){
        $id=$_REQUEST['id'];
        $this->load->model('Regmodel');
        $this->Regmodel->mydel($id);
        $data['query']=$this->Regmodel->regdetails();
        $this->load->view('regview',$data);
    }
        
}

?>