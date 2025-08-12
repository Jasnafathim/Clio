<?php
class UserModel extends CI_Model {
    function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function register_user() {
        $data = array(
            'fullname' => $this->input->post('fullname'),
            'email' => $this->input->post('email'),
            'phone' => $this->input->post('phone'),
            'place' => $this->input->post('place'),
            'qualification' => $this->input->post('qualification'),
            'program' => $this->input->post('program'),
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT)
        );
        return $this->db->insert('users', $data);
    }

    public function get_users() {
        $query = $this->db->get('users');
        return $query->result();
    }

    public function get_user($id) {
        return $this->db->get_where('users', array('id' => $id))->row();
    }

    public function update_user() {
        $data = array(
            'fullname' => $this->input->post('fullname'),
            'email' => $this->input->post('email'),
            'phone' => $this->input->post('phone'),
            'place' => $this->input->post('place'),
            'qualification' => $this->input->post('qualification'),
            'program' => $this->input->post('program')
        );
        $this->db->where('id', $this->input->post('id'));
        return $this->db->update('users', $data);
    }

    public function delete_user($id) {
        $this->db->where('id', $id);
        return $this->db->delete('users');
    }
}
?>
