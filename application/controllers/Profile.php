class Profile extends CI_Controller {
    public function index() {
        $data['user'] = $this->session->userdata('user');
        $this->load->view('profile', $data);
    }

    public function update() {
        $id = $this->session->userdata('user')->id;
        $data = array(
            'fullname' => $this->input->post('fullname'),
            'email' => $this->input->post('email')
        );
        $this->db->where('id', $id);
        $this->db->update('user', $data);
        echo "<script>alert('Profile Updated');</script>";
        redirect('profile');
    }

    public function delete() {
        $id = $this->session->userdata('user')->id;
        $this->db->delete('user', ['id' => $id]);
        $this->session->unset_userdata('user');
        echo "<script>alert('User Deleted');</script>";
        redirect('home_internship');
    }
}
