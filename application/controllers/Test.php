<?php
class Test extends CI_Controller {
public function index(){
    $data["name"]="Jasna";
    $data["designation"]="intern";
    $this->load->view('demoview',$data);
}
}
?>