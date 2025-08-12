<?php
class Newsmodel extends CI_Model{
    public function __construct(){
        $this->load->database();
    }
    public function getnews($id){
        if($id!=FALSE){
            $query=$this->db->get_where('news',array('id'=>$id));
            return $query->row_array();
        }
        else{
            return FALSE;
        }
    }
}
?>
