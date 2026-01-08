<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Help_desk extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');

        $this->load->model('Login_model');
        $this->load->model('Help_model');

        $this->load->model('Profile_model');
       
       
        
    }
	 
    public function Help_desk($id = null)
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
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';
		$this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Help/Help_desk');
        $this->load->view('common/dash_footer');
	}
    function insertHelp(){
        $created_by= $this->session->userdata('user_id'); 
        $helpdescription= $this->input->post('helpdescription'); 
       
      
     
       $fields=array(
        'created_by'=>$created_by,
        'helpdescription'=>$helpdescription,
                      


                     
                      
        //  'created_date'=>date('Y-m-d H:i:s'),
        //      'created_by'=>1
            );
            $this->Help_model->insertdata($fields);
         echo json_encode($fields);
    //  $this->Teacher_model->insertRecord("teacherdetails",$fields);
   } 
    
}
?>