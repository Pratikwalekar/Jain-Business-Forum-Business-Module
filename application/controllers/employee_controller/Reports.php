<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Login_model');
        $this->load->model('Job_post_model');
        $this->load->model('Material_model');
        $this->load->model('Employee_model');
        $this->load->model('Firm_model');
        $this->load->model('blood_model');
        $this->load->model('Profile_model');


        $this->load->model('Firmcategory_model');




       
       
        
    }
	 
    public function job_report($id = null)
	{
        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

      
        $user_id = $this->session->userdata('user_id');


       
        $data['user'] = $this->Login_model->get_user_by_id($user_id);

        $data['alldata'] = $this->Job_post_model->getdetailview_job();
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'default.png';
        
        

		// $this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Reports/job_list_report',$data);
        // $this->load->view('common/dash_footer');
	}
    public function Report_material($id = null)
	{
        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

        // Retrieve the ID from the session
        $user_id = $this->session->userdata('user_id');


        // Fetch user data using Login_model
        $data['user'] = $this->Login_model->get_user_by_id($user_id);

        $data['alldata'] = $this->Material_model->getdetailview();
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'default.png';
        
        

		// $this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Reports/material_list_report.php',$data);
        // $this->load->view('common/dash_footer');
	}
    public function Report_main($id = null)
	{
        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

        // Retrieve the ID from the session
        $user_id = $this->session->userdata('user_id');


        // Fetch user data using Login_model
        $data['user'] = $this->Login_model->get_user_by_id($user_id);

        $data['alldata'] = $this->Job_post_model->getdetailview_job();
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'default.png';
        
        

		$this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Reports/Report_main_page.php',$data);
        $this->load->view('common/dash_footer');
	}
    public function all_emp_report($id = null)
	{
        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

      
        $user_id = $this->session->userdata('user_id');


       
        $data['user'] = $this->Login_model->get_user_by_id($user_id);

        $data['alldata'] = $this->Employee_model->getallStudents();
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'default.png';
        
        

		// $this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Reports/All_employees_report',$data);
        // $this->load->view('common/dash_footer');
	}
    public function all_businessman_report($id = null)
	{
        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

      
        $user_id = $this->session->userdata('user_id');


       
        $data['user'] = $this->Login_model->get_user_by_id($user_id);

        $data['alldata'] = $this->Firm_model->getallEmp();
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';
        
        
        $data ['business'] = $this->Firmcategory_model->businesscategory();

		// $this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Reports/all_businessman_report',$data);
        // $this->load->view('common/dash_footer');
	}
    public function doctor_report($id = null)
	{
        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

      
        $user_id = $this->session->userdata('user_id');


       
        $data['user'] = $this->Login_model->get_user_by_id($user_id);

        $data['alldata'] = $this->blood_model->doctorlist();
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'default.png';
        
        

		// $this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Reports/doctor_report',$data);
        // $this->load->view('common/dash_footer');
	}
    public function gender($id = null)
	{
        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

      
        $user_id = $this->session->userdata('user_id');


       
        $data['user'] = $this->Login_model->get_user_by_id($user_id);

        $data['alldata'] = $this->Firm_model->getallEmp();
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';
        
        
        $data ['business'] = $this->Firmcategory_model->businesscategory();

		// $this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Reports/gender',$data);
        // $this->load->view('common/dash_footer');
	}
   
    
}
?> 