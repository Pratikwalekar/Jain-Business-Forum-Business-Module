<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Firm_category extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Login_model');
        $this->load->model('Firmcategory_model');
        $this->load->model('Profile_model');
    }
	 
    public function firm_category($id = null) {
        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

        // Retrieve the ID from the session
        $user_id = $this->session->userdata('user_id');

        // Fetch user data using Login_model
        $data['user'] = $this->Login_model->get_user_by_id($user_id);
        $data ['business'] = $this->Firmcategory_model->businesscategory();
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';

        $this->load->view('common/dash_header', $data);
        $this->load->view('Firms/Dashboard/firm_category',$data);
        $this->load->view('common/dash_footer');
    }

    public function getdata() {
        // Get the firm ID from the POST request
        $firmid = $this->input->post('firmid');

        if ($firmid) {
            // Fetch data from the model
            $data = $this->Firmcategory_model->get_category($firmid);

           
            if ($data) {
                echo json_encode($data);
            } else {
                echo json_encode([]); 
            }
        } else {
            echo json_encode([]); // Return an empty array if no firm ID is provided
        }
    }
    public function getdata_blood() {
        // Get the firm ID from the POST request
        $bloodgroup = $this->input->post('bloodgroup');

        if ($bloodgroup) {
            // Fetch data from the model
            $data = $this->Firmcategory_model->get_blood($bloodgroup);


           
            if ($data) {
                echo json_encode($data);
            } else {
                echo json_encode([]); 
            }
        } else {
            echo json_encode([]); // Return an empty array if no firm ID is provided
        }
    }
    
}
?>
