<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Material extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Material_model');
        $this->load->library('session');
        $this->load->model('Login_model');
        $this->load->model('Profile_model');
    }
	 
    public function materials($id = null)
	{

        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

        // Retrieve the ID from the session
        $user_id = $this->session->userdata('user_id');


        // Fetch user data using Login_model
        $data['user'] = $this->Login_model->get_user_by_id($user_id);

        $data['alldata'] = $this->Material_model->getMaterialsByUserId($user_id);
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';

		$this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Material/material_view',$data);
        $this->load->view('common/dash_footer');
	}

    function insertMaterial(){
        $created_by= $this->session->userdata('user_id'); 
        $materialdescription= $this->input->post('materialdescription'); 
        
        
       
      
     
       $fields=array(
                    'created_by'=>$created_by,
                   
                    'materialdescription'=>$materialdescription,
                      


                     
                      
         'created_date'=>date('Y-m-d H:i:s'),

            );
            $this->Material_model->insertdata($fields);
         echo json_encode($fields);
    //  $this->Teacher_model->insertRecord("teacherdetails",$fields);
   } 
    
}
?>