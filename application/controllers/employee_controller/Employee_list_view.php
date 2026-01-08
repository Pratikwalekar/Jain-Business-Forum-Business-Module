<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee_list_view extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Login_model');
        $this->load->model('Employee_model');
        $this->load->model('Profile_model');

       
       
        
    }
	 
    public function employee_list_view($id = null)
	{
        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

        // Retrieve the ID from the session
        $user_id = $this->session->userdata('user_id');


        // Fetch user data using Login_model
        $data['user'] = $this->Login_model->get_user_by_id($user_id);
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'default.png';

		$this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Employees/employee_list_view',$data);
        $this->load->view('common/dash_footer');
	}

    public function edit_list($id = null) {
        

        // Retrieve the ID from the session
        $user_id = $this->session->userdata('user_id');

        $data['user'] = $this->Login_model->get_user_by_id($user_id);


       
        $data['list'] = $this->Employee_model->getStudentsById($id);
       
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';



        $this->load->view('common/dash_header',$data);
        $this->load->view('Firms/Employees/employee_list_view',$data);
        $this->load->view('common/dash_footer');
    }
    
}
?>