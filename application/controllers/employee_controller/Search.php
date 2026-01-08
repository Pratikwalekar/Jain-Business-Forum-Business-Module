<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Search extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Login_model');
        $this->load->model('Profile_model');
       
       
        
    }
	 
   
    public function search($id = null)
	{
        // $data['Qualification'] = $this->Teacher_model->getallQualification();
        // $data['Experience'] = $this->Teacher_model->getallExperience();
        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

        // Retrieve the ID from the session
        $user_id = $this->session->userdata('user_id');


        // Fetch user data using Login_model
        $data['user'] = $this->Login_model->get_user_by_id($user_id);
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';
		$this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Search/search_view');
        $this->load->view('common/dash_footer');
		
	

	}
   
	
}
?>