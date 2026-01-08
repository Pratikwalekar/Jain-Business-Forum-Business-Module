<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Firms extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Material_model');
        $this->load->model('Firm_model');
        $this->load->model('Job_post_model');
        $this->load->model('Profile_model');
        $this->load->library('session');
        $this->load->model('Login_model');  // Load the model
         // Check if user is logged in
         if (!$this->session->userdata('user_id')) {
            redirect('employee_controller/Login/index');
        }
    }
    
    // Dashboard method to handle ID parameter
    public function dashboard() {
        $user_id = $this->session->userdata('user_id');

        
        $data['user'] = $this->Login_model->get_user_by_id($user_id);
        // Fetch all firms data
        $data['alldata_firms'] = $this->Firm_model->getallEmp();

        // Fetch all materials data
        $data['alldata'] = $this->Material_model->getallMaterial();

        // Fetch data of material model
        $data['material'] = $this->Material_model->getdetailview();

         // Fetch data by user_id if provided
         if ($user_id) {
            $data['user'] = $this->Login_model->get_user_by_id($user_id);
        }

        
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';
       
       
        $data['birthday'] = $this->Firm_model->get_birthdays_today();
        
        $data['job'] = $this->Job_post_model->getdetailview_job();

        // Load the views with the data
        $this->load->view('common/dash_header', $data);
        $this->load->view('Firms/Dashboard/dashboard_view', $data);
        $this->load->view('common/dash_footer');
    }
}
?>
