<?php
class RegisterModel extends CI_Model{
    function __construct(){
        $this->load->database();
    }
    function reginsert(){       
        $n=$this->input->post('fullname');
        $e=$this->input->post('email');
        $p=$this->input->post('phone');
        $pl=$this->input->post('place'),
        $q=$this->input->post('qualification'),
        $pr=$this->input->post('program')
        $data=array('fullname'=>$n,'email'=>$e,'phone'=>$p,'place'=>$pl,'qualification'=>$q,'program'=>$pr);
        $this->db->insert('user',$data);
    }
    function regdetails(){
        $query=$this->db->get('user');
        return $query->result();
    }
    function fetchm($id){
        $this->db->where('Id',$id);
        $query=$this->db->get('user');
        return $query->result();
    }
    function regupdate(){
        $data=array();
        $data['fullname']=$_POST["fullname"];
        $data['email']=$_POST["email"];
        $data['phone']=$_POST["phone"];
        $data['place']=$_POST["place"];
        $data['qualification']=$_POST["qualification"];
        $data['program']=$_POST["program"];
        $uid=$_POST['Id'];
        $this->db->where('Id',$uid);
        $this->db->update('user',$data);
    }
    function mydel($id){
        $this->db->where('Id',$id);
        $this->db->delete('user');
    }

    }
?>