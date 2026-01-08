

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
    public function __construct()
    {
		parent::__construct();
        $this->load->library('session');
        $this->load->model('Login_model');
		
    }

	public function index()
	{
        
       $this->load->view('login');
	}

    // 
    public function login_validation() {
        $this->load->model('Login_model'); // Load the model
        $mobileNo = $this->input->post('mobileNo');
        $password = $this->input->post('password');
        
        $result = $this->Login_model->get_user_by_mobileNo($mobileNo, $password);
        
        if($result) {
            // Store user ID in session
            $this->session->set_userdata('user_id', $result->Id);
            echo json_encode(['status' => 1, 'message' => 'Login successful', 'user_id' => $result->Id]);
        } else {
            echo json_encode(['status' => 0, 'message' => 'Invalid credentials']);
        }
    }

    function logout(){

        session_destroy();

        redirect('employee_controller/Login/index');

 
    }
}

?>