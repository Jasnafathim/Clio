<?php
class News extends CI_Controller{
    public function show($id){
        $this->load->model('Newsmodel');
        $news=$this->Newsmodel->getnews($id);
        $data['title']=$news['title'];
        $data['body']=$news['body'];
        $this->load->view('newsarticle',$data);
    }
}
?>