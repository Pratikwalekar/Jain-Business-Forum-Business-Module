<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Edit_material extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Login_model');

        $this->load->model('Material_model');
        $this->load->model('Profile_model');
        $this->load->library('session');
    }

    // Method to load the edit material view with details
    public function edit_material($id = null) {
        // Retrieve the user ID from the session first
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            // Redirect to login if no user ID is set
            redirect('login');
        }
    
        // Fetch user data using Login_model
        $data['user'] = $this->Login_model->get_user_by_id($user_id);
    
        // Fetch material data if $id is provided
        if ($id) {
            $data['material'] = $this->Material_model->getMaterialById($id);
        } else {
            $data['material'] = null;
        }
    
        // Fetch profile photo
        $profile_data = $this->Profile_model->get_profile_photo($user_id);
    
        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';
    
        // Load views
        $this->load->view('common/dash_header', $data);
        $this->load->view('Firms/Material/edit_material', $data);
        $this->load->view('common/dash_footer');
    }
    

    // Method to insert material
    public function insertMaterial() {
        $materialId = $this->input->post('materialId'); 
        $materialdescription = $this->input->post('materialdescription'); 
        $status = $this->input->post('status'); 

        $fields = array(
            'materialId' => $materialId,
            'materialdescription' => $materialdescription,
            'status' => $status,
        );

        $this->Material_model->insertdata($fields);
        echo json_encode(array('status' => 'success', 'message' => 'Material added successfully'));
        // redirect('edit_material/edit_material'); // Redirect to the material list or edit page
    }

    // Method to update material
    public function updateMaterial() {
        $id = $this->input->post('materialId');
        $materialdescription = $this->input->post('materialdescription');
        $status = $this->input->post('status');

        $data = array(
            'materialdescription' => $materialdescription,
            'status' => $status,
        );

        $this->Material_model->updateMaterial($id, $data);
        echo json_encode(array('status' => 'success', 'message' => 'Data updated successfully')); // Redirect to the updated material's edit page
    }

   

}
?>
