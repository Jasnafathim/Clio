<?php
class Blog extends CI_Controller{

    public function index(){
        $this->load->model("Blogmodel");
        $article=$this->Blogmodel->get_list();
        $data["articles"]=$article;
        $this->load->view('newdemo',$data);
    }
}
?>