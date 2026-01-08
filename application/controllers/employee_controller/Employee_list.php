<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee_list extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Login_model');
        $this->load->model('Employee_model');
        $this->load->model('Firmcategory_model');
        $this->load->library('session');
         $this->load->model('Profile_model');


       
       
        
    }
	 
    public function employee_list($id = null)
	{
        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

        // Retrieve the ID from the session
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            // Redirect to login if no user ID is set
            redirect('login');
        }

        // Fetch user data using Login_model
        $data['user'] = $this->Login_model->get_user_by_id($user_id);

        
        $data['alldata'] = $this->Employee_model->getallStudents($user_id);
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';
        
		$this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Employees/employee_list',$data);
        $this->load->view('common/dash_footer');
	}


    public function employee_profile($id = null){
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            // Redirect to login if no user ID is set
            redirect('login');
        }
        if ($id) {
            $data['profile'] = $this->Firmcategory_model->get_profile_by($id,$user_id);
        }

        // Retrieve the ID from the session
       // $user_id = $this->session->userdata('user_id');


        // Fetch user data using Login_model
        $data['user'] = $this->Login_model->get_user_by_id($user_id);

        
        //$data['alldata'] = $this->Employee_model->getallStudents();
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';

		$this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Employees/employee_profile',$data);
        $this->load->view('common/dash_footer');
    }
    
}
?>