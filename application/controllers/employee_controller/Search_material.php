<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Search_material extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Login_model');
        $this->load->model('Material_model');

        $this->load->model('Profile_model');
       
       
        
    }
	 
    public function search_material($id = null)
	{
        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

        // Retrieve the ID from the session
        $user_id = $this->session->userdata('user_id');


        // Fetch user data using Login_model
        $data['user'] = $this->Login_model->get_user_by_id($user_id);

        $data['material'] = $this->Material_model->getdetailview();
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';


        
		$this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Search/search_material',$data);
        $this->load->view('common/dash_footer');
	}
    public function search_material_details($id = null)
	{
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            // Redirect to login if no user ID is set
            redirect('login');
        } 

        if ($id) {
            $data['material'] = $this->Material_model->getmaterial_by_id($id,$user_id);
        }
       
        // Fetch user data using Login_model
        $data['user'] = $this->Login_model->get_user_by_id($user_id);
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'default.png';


		$this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Search/search_material_details',$data);
        $this->load->view('common/dash_footer');
	}

    
}
?>