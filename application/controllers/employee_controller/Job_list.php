<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Job_list extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Login_model');
        $this->load->model('Job_post_model');
        $this->load->library('session');
        $this->load->model('Profile_model');

       
       
        
    }
	 
    public function job_list($id = null)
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
        $data['job'] = $this->Job_post_model->getdetailview_job();
        $data['user'] = $this->Login_model->get_user_by_id($user_id);
        
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';
        

		$this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Jobs/job_list',$data);
        $this->load->view('common/dash_footer');
	}
    public function job_list_view($id = null)
	{
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            // Redirect to login if no user ID is set
            redirect('login');
        }

        if ($id) {
            $data['job'] = $this->Job_post_model->getjob_by_id($id,$user_id);
        }

        // Retrieve the ID from the session
        //$user_id = $this->session->userdata('user_id');
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';
        
        

        // Fetch user data using Login_model
        $data['user'] = $this->Login_model->get_user_by_id($user_id);
        
		$this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Jobs/job_list_view',$data);
        $this->load->view('common/dash_footer');
	}
    
}
?>