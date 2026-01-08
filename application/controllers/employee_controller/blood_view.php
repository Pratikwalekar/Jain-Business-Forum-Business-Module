<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class blood_view extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Login_model');
        $this->load->model('blood_model');
        $this->load->model('Profile_model');
    }

    public function blood_view($id = null)
    {
        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

        $user_id = $this->session->userdata('user_id');
        $data['user'] = $this->Login_model->get_user_by_id($user_id);
        $profile_data = $this->Profile_model->get_profile_photo($user_id);
        $data['blood'] = $this->blood_model->bloodgroup();


        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';
        $this->load->view('common/dash_header', $data);
        $this->load->view('Firms/Doctor/blood_view',$data);
        $this->load->view('common/dash_footer');
    }

    public function getdata() {
        
        $blood = $this->input->post('bloodgroup');
        
        if ($blood) {
            try {
                $data = $this->blood_model-> get_bloodgroup($blood);
                if ($data) {
                    echo json_encode($data);
                } else {
                    echo json_encode([]);
                }
            } catch (Exception $e) {
                log_message('error', 'Error in getdata: ' . $e->getMessage());
                echo json_encode(['error' => 'An error occurred']);
            }
        } else {
            echo json_encode([]);
        }
    }
}
?>
