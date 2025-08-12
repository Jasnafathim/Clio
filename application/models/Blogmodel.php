<?php
class Blogmodel extends CI_Model{
    function get_list(){
        $list=Array();
        $list[0]=(object)NULL;
        $list[0]->title="First Blog Title";
        $list[0]->author="Author 1";
        $list[1]=(object)NULL;
        $list[1]->title="Second Blog Title";
        $list[1]->author="Author 2";
        return $list;
    }
}
?>