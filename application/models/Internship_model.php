<?php
class Internship_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database(); // Load the database
    }

    public function insert_user($data) {
        return $this->db->insert('users', $data); // Replace 'users' with your actual table name
    }
}


?>