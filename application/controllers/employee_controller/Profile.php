<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
       
        $this->load->library('session');
        $this->load->model('Login_model'); 
        $this->load->model('Profile_model');
        $this->load->library('upload'); 
        
         
        
    }
    
	 
   
    public function profile($id = null)
    {
        // Set the ID in the session if provided
        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

        // Retrieve the ID from the session
        $user_id = $this->session->userdata('user_id');


        // Fetch user data using Login_model
        $data['user'] = $this->Login_model->get_user_by_id($user_id);
        //$data['bloodgroup']=$this->Profile_model->bloodgroup();
        $data['details'] = $this->Profile_model->getdetailview($user_id);
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : base_url('Assets/images/studentlogo.png');




        $broch_data = $this->Profile_model->get_broch($user_id);

        // Pass the profile photo path to the view
        //$data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'default.png';
        $data['broch_photo'] = !empty($broch_data['visitingCard']) ? $broch_data['visitingCard'] : 'default.png';
        

        // Adjust as needed
		$this->load->view('common/dash_header',$data);
		$this->load->view('Firms/Profile/profile_ view',$data);
        $this->load->view('common/dash_footer');
		
	

	}
     // Method to load the edit material view with details
     public function edit_services($id = null) {
        if ($id) {
            $data['services'] = $this->Login_model->get_user_by_id($id);
        } else {
            $data['services'] = null;
        }
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'default.png';
        $this->load->view('common/dash_header');
        $this->load->view('Firms/Profile/profile_view',$data);
        $this->load->view('common/dash_footer');
    }

    // Method to insert material
    public function insertservices() {
        $created_by= $this->session->userdata('user_id'); 
        $services = $this->input->post('services'); 
        
        $fields = array(
            'created_by'=>$created_by,
            'services' => $services,
        );

        $this->Profile_model->insertservices($fields);
       // redirect('edit_services/edit_services'); // Redirect to the material list or edit page
    }
    public function getbyId($id = null) {
        if ($id === null) {
            show_404(); // If no ID is provided, show a 404 error
        }

        // Fetch the profile data using the model
        $data['profile'] = $this->Profile_model->get_profile_by_id($id);

        if (empty($data['profile'])) {
            show_404(); // If no profile is found, show a 404 error
        }
        $data['bloodgroup']=$this->Profile_model->bloodgroup();
         $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'default.png';

        // Load the profile view and pass the data
        $this->load->view('common/dash_header', $data);
        $this->load->view('Firms/Profile/emp_profile', $data);
        $this->load->view('common/dash_footer');
    }
    


    // public function upload_picture() {
    //     $user_id = $this->input->post('user_id'); // Assuming user ID is passed as a hidden field

    //     $config['upload_path'] = './uploads/';
    //     $config['allowed_types'] = 'jpg|jpeg|png';
    //     $config['max_size'] = 10240; // 10MB
    //     $this->upload->initialize($config);

    //     if (!$this->upload->do_upload('profile')) {
    //         $error = array('error' => $this->upload->display_errors());
    //         $this->load->view('profile_upload_view', $error);
    //     } else {
    //         $file_data = $this->upload->data();
    //         $image_data = file_get_contents($file_data['full_path']);

    //         // Save image to database
    //         if ($this->Profile_model->save_profile_picture($user_id, $image_data)) {
    //             $this->load->view('upload_success_view', array('upload_data' => $file_data));
    //         } else {
    //             echo "Failed to save the profile picture.";
    //         }
    //     }
    // }

    // public function fetch_picture($user_id) {
    //     $image_data = $this->Profile_model->get_profile_picture($user_id);

    //     if ($image_data) {
    //         header("Content-Type: image/jpeg"); // Adjust MIME type based on your image type
    //         echo $image_data;
    //     } else {
    //         show_404(); // Handle case where image is not found
    //     }
    // }

    // Method to update material
    public function updateServices() {
        $created_by= $this->session->userdata('user_id'); 
        $services = $this->input->post('services'); 

        $fields = array(
            'created_by'=>$created_by,
            'services' => $services,
        
        );

        $update_status = $this->Profile_model->updateServices($user_id, $data);
        if ($update_status) {
            // Return success response
            echo json_encode(array('success' => true));
        } else {
            // Return error response
            echo json_encode(array('success' => false, 'error' => 'Update failed.'));
        }
        //redirect('edit_services/edit_services/' . $user_id); // Redirect to the updated material's edit page
    }


    // //profile photos
    // public function photoupdate() {
    //     $user_id = $this->session->userdata('user_id'); // Fetch the logged-in user ID
    //     $config['upload_path'] = './uploads/profile_photos/'; // Ensure this directory exists and is writable
    //     $config['allowed_types'] = 'jpg|jpeg|png';
    //     $config['max_size'] = 2048; // 2MB
    //     $config['file_name'] = time() . '_' . $_FILES['profile']['name']; // Custom file name to avoid collisions

    //     $this->upload->initialize($config);

    //     if ($this->upload->do_upload('profile')) {
    //         // File uploaded successfully
    //         $upload_data = $this->upload->data();
    //         $photo = $upload_data['file_name'];

    //         // Prepare data for the database
    //         $data = [
    //             'profile' => $photo
    //         ];

    //         // Update the existing profile photo in the database
    //         $this->Profile_model->update_profile_photo($data, $user_id);

    //         // Return the uploaded image path as a response
    //         echo json_encode(['status' => 'success', 'photo' => base_url('uploads/profile_photos/' . $photo)]);
    //     } else {
    //         // Handle errors
    //         echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
    //     }
    // }

    // // Function to retrieve and display the current profile photo
    // public function getprofilephoto() {
    //     $user_id = $this->session->userdata('user_id'); // Fetch the logged-in user ID
    //     $photo = $this->Profile_model->get_photo_by_user($user_id);

    //     if ($photo) {
    //         echo json_encode(['status' => 'success', 'profile' => base_url('uploads/profile_photos/' . $photo->profile)]);
    //     } else {
    //         echo json_encode(['status' => 'error', 'message' => 'No photo found']);
    //     }
    // }
    public function photoupdate() {
        $user_id = $this->session->userdata('user_id');  // Assuming user ID is stored in session

        $config['upload_path'] = './Assets/images/profile/';  
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size'] = 2048;  // 2MB max
        $config['encrypt_name'] = TRUE;

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('image')) {
            // If upload fails
            $response = array(
                'status' => 'error',
                'message' => $this->upload->display_errors()
            );
        } else {
            // If upload succeeds
            $upload_data = $this->upload->data();
            $profile_photo = $upload_data['file_name'];

            // Update the database with the new profile photo
            if ($this->Profile_model->save_profile_photo($user_id, $profile_photo)) {
                $response = array(
                    'status' => 'success',
                    'photo' => $profile_photo
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Failed to update profile photo in the database.'
                );
            }
        }

        echo json_encode($response);
    }

    
    public function get_profile_photo() {
        $user_id = $this->session->userdata('user_id');  
        $photo = $this->Profile_model->get_profile_photo($user_id);

        if ($photo) {
            $response = array(
                'status' => 'success',
                'profile' => $photo['profile']
            );
        } else {
            $response = array(
                'status' => 'error',
                'message' => 'No profile photo found.'
            );
        }

        echo json_encode($response);
    }

    //Code for uploading visiting card in the database 
    public function brochupdate() {
    $user_id = $this->session->userdata('user_id');  // Assuming user ID is stored in session

    $config['upload_path'] = './Assets/images/broch/';  
    $config['allowed_types'] = 'jpg|jpeg|png';
    $config['max_size'] = 2048;  // 2MB max
    $config['encrypt_name'] = TRUE;

    $this->upload->initialize($config);

    if (!$this->upload->do_upload('image')) {
        // If upload fails
        $response = array(
            'status' => 'error',
            'message' => $this->upload->display_errors()
        );
    } else {
        // If upload succeeds
        $upload_data = $this->upload->data();
        $visit_photo = $upload_data['file_name'];

        // Update the database with the new profile photo
        if ($this->Profile_model->save_broch($user_id, $visit_photo)) {
            $response = array(
                'status' => 'success',
                'photo' => $visit_photo
            );
        } else {
            $response = array(
                'status' => 'error',
                'message' => 'Failed to update visiting card photo in the database.'
            );
        }
    }

    echo json_encode($response);
}

// Method to get profile photo
public function get_broch1() {
    $user_id = $this->session->userdata('user_id');  // Assuming user ID is stored in session
    $photo = $this->Profile_model->get_broch($user_id);

    if ($photo) {
        $response = array(
            'status' => 'success',
            'visitingCard' => $photo['visitingCard']
        );
    } else {
        $response = array(
            'status' => 'error',
            'message' => 'No visiting card photo found.'
        );
    }

    echo json_encode($response);
}

}
    

    
    
   

?>

