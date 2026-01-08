<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Add_job extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
       
        $this->load->model('Job_post_model');
        $this->load->model('Login_model');
        $this->load->model('Profile_model');
        
        // Ensure the user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('login'); // redirect to login if not logged in
        }
    }
    public function add_job($id = null)
	{
        if ($id) {
            $this->session->set_userdata('user_id', $id);
        }

        // Retrieve the ID from the session
        $user_id = $this->session->userdata('user_id');


        // Fetch user data using Login_model
        $data['user'] = $this->Login_model->get_user_by_id($user_id);
       // $data['details'] = $this->Job_post_model->getdetailview();

        $data['experience']=$this->Job_post_model->experience();
        $data['jobtype']=$this->Job_post_model->jobtype();
        $data['keyskill']=$this->Job_post_model->keyskill();
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';

		$this->load->view('common/dash_header',$data);
        $this->load->view('Firms/Jobs/post_job_view',$data);
        $this->load->view('common/dash_footer');
        
	}

    // Method to display the job details form
    public function job_details($jobpostId)
    {
        // Retrieve the user_id from the session
        $user_id = $this->session->userdata('user_id');


        $data['experience']=$this->Job_post_model->experience();
        $data['jobtype']=$this->Job_post_model->jobtype();
        // Fetch job details from the database using the Job_post_model, with the created_by condition
        $data['job_details'] = $this->Job_post_model->getJobByIdAndCreatedBy($jobpostId, $user_id);
        $data['get'] = $this->Job_post_model->getdetailview();
        $data['keyskill']=$this->Job_post_model->keyskill();

        if (!$data['job_details']) {
            // If no job is found or the job doesn't belong to the user, show an error or redirect
            show_error('No job found or you do not have permission to view this job.');
        }
        $profile_data = $this->Profile_model->get_profile_photo($user_id);

        // Pass the profile photo path to the view
        $data['profile_photo'] = !empty($profile_data['profile']) ? $profile_data['profile'] : 'Assets/images/studentlogo.png';

        // Load the view with the job details
        $this->load->view('common/dash_header', $data);
        $this->load->view('Firms/Jobs/edit_button', $data);
        $this->load->view('common/dash_footer');
    }

    // Method to update job details
    public function update_job() {
        // Retrieve user_id from the session
        $user_id = $this->session->userdata('user_id');
    
        // Gather data from the form submission
        $jobpostId = $this->input->post('jobpostId'); 
        $jobpostName = $this->input->post('jobpostName'); 
        $jobdescription = $this->input->post('jobdescription'); 
        $mobileNo = $this->input->post('mobileNo'); 
        $jobtype = $this->input->post('jobtype');
        $experiencelevel = $this->input->post('experiencelevel');
        $salaryMin = $this->input->post('salaryMin'); 
        $salaryMax = $this->input->post('salaryMax'); 
        $location = $this->input->post('location');
        $qualification = $this->input->post('qualification');
        $skills = $this->input->post('skills');
        $status = $this->input->post('status');

    
        // Prepare the fields array for updating
        $fields = array(
            'jobpostName' => $jobpostName,
            'jobdescription' => $jobdescription,
            'mobileNo' => $mobileNo,
            'jobtype' => $jobtype,
            'experiencelevel' => $experiencelevel,
            'salaryMin' => $salaryMin,
            'salaryMax' => $salaryMax,
            'location' => $location,
            'qualification' => $qualification,
            'skills' => $skills,
            'status' => $status
        );
    
        
        $update_status = $this->Job_post_model->updateJob($jobpostId, $user_id, $fields);
    
        if ($update_status) {
           
            echo json_encode(array('status' => 'success', 'message' => 'Data updated successfully'));
        } else {
           
            echo json_encode(array('status' => 'error', 'message' => 'Update failed or you do not have permission to update this job.'));
        }
    }

    // Method to add a new job
    public function insertJob() {
        // Retrieve user_id from the session
        $user_id = $this->session->userdata('user_id');
    
        // Gather data from the form submission
        $jobpostId = $this->input->post('jobpostId'); 
        $jobpostName = $this->input->post('jobpostName'); 
        $jobdescription = $this->input->post('jobdescription'); 
        $mobileNo = $this->input->post('mobileNo'); 
        $jobtype = $this->input->post('jobtype');
        $experiencelevel = $this->input->post('experiencelevel');
        $salaryMin = $this->input->post('salaryMin'); 
        $salaryMax = $this->input->post('salaryMax'); 
        $location = $this->input->post('location');
        $qualification = $this->input->post('qualification');
        $skills = $this->input->post('skills');
        // $status = $this->input->post('status');
        // $uploadfile = $this->input->post('uploadfile');
    
        // Prepare the fields array
        $fields = array(
            'jobpostId' => $jobpostId,
            'jobpostName' => $jobpostName,
            'jobdescription' => $jobdescription,
            'mobileNo' => $mobileNo,
            'jobtype' => $jobtype,
            'experiencelevel' => $experiencelevel,
            'salaryMin' => $salaryMin,
            'salaryMax' => $salaryMax,
            'location' => $location,
            'qualification' => $qualification,
            'skills' => $skills,
            'status' => 1,
            // 'uploadfile' => $uploadfile,
            'created_by' => $user_id // Include the user ID who created the job post
        );
    
        // Insert the data into the database using the model
        $this->Job_post_model->insertdata($fields);
    
        // Optionally, return a response or redirect the user
        // redirect('Add_job/job_details/' . $jobpostId);
    }
}
?>
