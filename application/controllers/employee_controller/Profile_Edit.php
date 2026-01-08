<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile_Edit extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        
        $this->load->model('Profile_edit_model');
        $this->load->model('Login_model');
        $this->load->model('Profile_model');
        $this->load->model('Firmcategory_model');

        

        $this->load->library('form_validation');
    }
	 
    public function profile_Edit($id = null)
    {
        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

        // Retrieve the ID from the session
        $user_id = $this->session->userdata('user_id');

        // Fetch user data using Businessregistration_model
        $data['newuser'] = $this->Profile_edit_model->get_user_by_id($user_id);

        $data['blood'] = $this->Profile_model->getdetailview($user_id);

        $data['user'] = $this->Login_model->get_user_by_id($user_id);

        $data ['business'] = $this->Firmcategory_model->businesscategory();

        $data['newuser'] = $this->Profile_edit_model->get_user($id);
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';

        $this->load->view('common/dash_header',$data);
        $this->load->view('Firms/Profile/edit_Profile_view', $data);
        $this->load->view('common/dash_footer');
    }

    public function update_job() {
        $user_id = $this->session->userdata('user_id');
        
        // Gather data from the form submission
        $fields = array(
            'firmName' => $this->input->post('firmName'),
            'email' => $this->input->post('email'),
            'state' => $this->input->post('state'),
            'district' => $this->input->post('district'),
            'taluka' => $this->input->post('taluka'),
            'village' => $this->input->post('village'),
            'officeAddress' => $this->input->post('officeAddress'),
            'residenceAddress' => $this->input->post('residenceAddress'),
            'firmCategory' => $this->input->post('firmCategory'),
            'firmType' => $this->input->post('firmType'),
            'ownerName' => $this->input->post('ownerName'),
            // 'bloodgroup' => $this->input->post('bloodgroup'),
            'birthdate' => $this->input->post('birthdate'),
            'farmdescription' => $this->input->post('farmdescription'),
            'pinCode' => $this->input->post('pinCode'),
            

        );
    
        $update_status = $this->Profile_edit_model->update_job_details($user_id, $fields);
    
        if ($update_status) {
            // Return success response
            echo json_encode(array('success' => true));
        } else {
            // Return error response
            echo json_encode(array('success' => false, 'error' => 'Update failed.'));
        }
    }
    public function update_services() {
        $user_id = $this->session->userdata('user_id');
        
        // Gather data from the form submission
        $fields = array(
            'services' => $this->input->post('services'),
            


        );
    
        $update_status = $this->Profile_edit_model->update_job_details($user_id, $fields);
    
        if ($update_status) {
            // Return success response
            echo json_encode(array('success' => true));
        } else {
            // Return error response
            echo json_encode(array('success' => false, 'error' => 'Update failed.'));
        }
    }
    public function update_password() {
        $user_id = $this->session->userdata('user_id');
        
        // Gather data from the form submission
        $fields = array(
            'password' => $this->input->post('password'),


        );
    
        $this->Profile_edit_model->update_job_details($user_id, $fields);
        // $this->Material_model->insertdata($fields);
        echo json_encode($fields);
        if ($update_status) {
            // Return success response
            echo json_encode(array('success' => true));
        } else {
            // Return error response
            echo json_encode(array('success' => false, 'error' => 'Update failed.'));
        }
    }
    
}
?>
