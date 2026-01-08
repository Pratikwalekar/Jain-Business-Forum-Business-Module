<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Project extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
       
        $this->load->model('Student_model');
        
    }
	 
    public function index()
	{
        // $data['Qualification'] = $this->Teacher_model->getallQualification();
        // $data['Experience'] = $this->Teacher_model->getallExperience();

		$this->load->view('common/header_view2');
		$this->load->view('Project/project_view');
		$this->load->view('common/footer_view2');
	

	}
    public function about()
	{
        // $data['Qualification'] = $this->Teacher_model->getallQualification();
        // $data['Experience'] = $this->Teacher_model->getallExperience();

		$this->load->view('common/header_view2');
		$this->load->view('Project/About_view');
		$this->load->view('common/footer_view2');
	}
    public function categories()
	{
        // $data['Qualification'] = $this->Teacher_model->getallQualification();
        // $data['Experience'] = $this->Teacher_model->getallExperience();

		$this->load->view('common/header_view2');
		$this->load->view('Project/Categories_view');
		$this->load->view('common/footer_view2');
	}
    public function events()
	{
        // $data['Qualification'] = $this->Teacher_model->getallQualification();
        // $data['Experience'] = $this->Teacher_model->getallExperience();

		$this->load->view('common/header_view2');
		$this->load->view('Project/Events_view');
		$this->load->view('common/footer_view2');
	}
    public function contact_us()
	{
        // $data['Qualification'] = $this->Teacher_model->getallQualification();
        // $data['Experience'] = $this->Teacher_model->getallExperience();

		$this->load->view('common/header_view2');
		$this->load->view('Project/Contact_us_view');
		$this->load->view('common/footer_view2');
	}

    public function registration()
	{
        // $data['Qualification'] = $this->Teacher_model->getallQualification();
        // $data['Experience'] = $this->Teacher_model->getallExperience();
 
		$this->load->view('Project/RegistrationInfo_view'); 
	}

	public function student_form()
	{
        // $data['Qualification'] = $this->Teacher_model->getallQualification();
        // $data['Experience'] = $this->Teacher_model->getallExperience();

		$this->load->view('Project/Student_form_view');
	}
	public function student_data()
	{
        // $data['Qualification'] = $this->Teacher_model->getallQualification();
        // $data['Experience'] = $this->Teacher_model->getallExperience();

        $data['alldata'] = $this->Student_model->getallStudent();

		$this->load->view('Project/Student_form_Detailed',$data);
	}
    public function login()
	{
 
		$this->load->view('Project/Login'); 
	}

    // public function Business_form()
	// {
    //     // $data['Qualification'] = $this->Teacher_model->getallQualification();
    //     // $data['Experience'] = $this->Teacher_model->getallExperience();

	// 	$this->load->view('Project/Business_form_view');
	// }
	// public function business_data()
	// {
    //     // $data['Qualification'] = $this->Teacher_model->getallQualification();
    //     // $data['Experience'] = $this->Teacher_model->getallExperience();

    //     $data['alldata'] = $this->Student_model->getallBusiness();

	// 	$this->load->view('Project/Student_form_Detailed',$data);
	// }



    function insertStudent(){
        $studentName= $this->input->post('studentName'); 
        $mobileNo= $this->input->post('mobileNo'); 
        $password= $this->input->post('password'); 
        $email= $this->input->post('email');
        $jobdescription= $this->input->post('jobdescription');
        $address= $this->input->post('address'); 
        $gender= $this->input->post('gender'); 
        $bloodgroup= $this->input->post('bloodgroup');
        $experience= $this->input->post('experience');
       
      
     
       $fields=array('studentName'=>$studentName,
                      'mobileNo'=>$mobileNo,
                      'password'=>$password,
                      'email'=>$email,
                      'jobdescription'=>$jobdescription,
                      'address'=>$address,
                      'gender'=>$gender,
                      'bloodgroup'=> $bloodgroup,
                      'experience'=> $experience


                     
                      
        //  'created_date'=>date('Y-m-d H:i:s'),
        //      'created_by'=>1
            );
            $this->Student_model->insertdata($fields);
         echo json_encode($fields);
    //  $this->Teacher_model->insertRecord("teacherdetails",$fields);
   } 

//    function insertFirm(){
//     $firm_name= $this->input->post('firm_name'); 
//     $mobile= $this->input->post('mobile'); 
//     $password= $this->input->post('password'); 
//     $email= $this->input->post('email');
//     $state= $this->input->post('state');
//     $district= $this->input->post('district'); 
//     $taluka= $this->input->post('taluka'); 
//     $village= $this->input->post('village');
//     $pincode= $this->input->post('pincode');
//     $office_address= $this->input->post('office_address'); 
//     $office_mobile= $this->input->post('office_mobile'); 
//     $residence_address= $this->input->post('residence_address');
//     $whatsapp_no= $this->input->post('whatsapp_no');
//     $website= $this->input->post('website'); 
//     $firm_category= $this->input->post('firm_category'); 
//     $firm_type= $this->input->post('firm_type');
//     $owner_name= $this->input->post('owner_name');
//     $blood_group= $this->input->post('blood_group'); 
//     $birthdate= $this->input->post('birthdate'); 
//     // $aadhaar_card= $this->input->post('aadhaar_card');
//     // $pan_card= $this->input->post('pan_card');
//     // $gst_certificate= $this->input->post('gst_certificate'); 
//     // $udyog_aadhar= $this->input->post('udyog_aadhar'); 
//     $business_details= $this->input->post('business_details');
     
   
  
 
//    $fields=array('firm_name'=>$firm_name,
//                   'mobile'=>$mobile,
//                   'password'=>$password,
//                   'email'=>$email,
//                   'state'=>$state,
//                   'district'=>$district,
//                   'taluka'=>$taluka,
//                   'village'=> $village,
//                   'pincode'=> $pincode,
//                   'office_address'=>$office_address,
//                   'office_mobile'=>$office_mobile,
//                   'residence_address'=>$residence_address,
//                   'whatsapp_no'=>$whatsapp_no,
//                   'website'=>$website,
//                   'firm_category'=>$firm_category,
//                   'firm_type'=> $firm_type,
//                   'owner_name'=> $owner_name,
//                   'blood_group'=>$blood_group,
//                   'birthdate'=>$birthdate,
//                 //   'aadhaar_card'=>$aadhaar_card,
//                 //   'pan_card'=>$pan_card,
//                 //   'gst_certificate'=>$gst_certificate,
//                 //   'udyog_aadhar'=>$udyog_aadhar,
//                   'business_details'=> $business_details
                  


                 
                  
//     //  'created_date'=>date('Y-m-d H:i:s'),
//     //      'created_by'=>1
//         );
//         $this->Student_model->insertdata($fields);
//      echo json_encode($fields);
//  $this->Teacher_model->insertRecord("teacherdetails",$fields);
//    public function update()
//    {
    //        $id=$this->uri->segment(3);
    //           $data['data']=$this->Teacher_model->getbyid($id);

//         //   echo "<pre>";
//         //   print_r($data);


//           $this->load->view('common/header_view');
// 		$this->load->view('teacher/Teacher_view',$data);
// 		$this->load->view('common/footer_view');
//    }
//    public function updateTEACHER()
// 	{
    //         $Id  = $this->input->post('Id');
    //         $FullName= $this->input->post('FullName'); 
    //         $Address= $this->input->post('Address'); 
    //         $JoinDate= $this->input->post('JoinDate'); 
    //         $EndDate= $this->input->post('EndDate');
    //         $Qualification= $this->input->post('Qualification');
    //         $Experience= $this->input->post('Experience'); 
    //         $DateOB= $this->input->post('DateOB'); 
    //         $Mobile= $this->input->post('Mobile');
    //         $Gender= $this->input->post('Gender');  
    
    
    
    //         $fields=array(
        //                       'Id'=>$Id ,
        //                       'FullName'=>$FullName,
        //                       'Address'=>$Address,
        //                       'JoinDate'=>$JoinDate,
        //                       'EndDate'=>$EndDate,
        //                       'Qualification'=>$Qualification,
        //                       'Experience'=>$Experience,
        //                       'DateOB'=>$DateOB,
        //                       'Mobile'=> $Mobile,
        //                       'Gender'=>$Gender
        
        //                     );
        // 	    $this->Teacher_model->update($fields);
        // 	}
        
        
        
        
        
        
        // <?php  
        // class Patient extends CI_Controller
        // {
            // 	public function __construct()
            // 	 {		
                // 		parent::__construct();
                // 		if($this->session->userdata('userId')==0)
                // 		{
                    // 		redirect('Login');
// 		}
// 		$this->load->model('Model_Patient');	
// 	} 

// 	public function index()
// 	{
    // 		$data['data']=$this->Model_Patient->getallpatient();
    // 		// echo "<pre>";
    // 		// print_r($data);
    // 		$this->load->view("common/header");
    // 		$this->load->view("admin/patient/Patient_Detailsview",$data);
    // 		$this->load->view("common/footer");
    // 	}
    
    // 	public function create()
    // 	{
        // 		$this->load->view("common/header");
        // 		$this->load->view("admin/patient/Patient_view");
        // 		$this->load->view("common/footer");
        // 	}
        // 	function insertPATIENT(){
            // 		$memberId = $this->input->post('memberId');
            // 		$MEMBER_NAME= $this->input->post('MEMBER_NAME');
            // 		$REGI_DATE= $this->input->post('REGI_DATE'); 
            // 		$MEMBER_ADD= $this->input->post('MEMBER_ADD'); 
            // 		$MEMBER_EMAIL= $this->input->post('MEMBER_EMAIL'); 
            // 		$SEX= $this->input->post('gender');
            // 		$MOBILE_NO= $this->input->post('MOBILE_NO'); 
            // 		$BLOOD= $this->input->post('BLOOD'); 
            // 		$AGE= $this->input->post('AGE'); 
            // 		// $DESCRIPTION= $this->input->post('DESCRIPTION');
            
            // 		 $fields=array(
                // 						'memberId '=>$memberId,
                // 						'MEMBER_NAME'=>$MEMBER_NAME,
                // 						'REGI_DATE'=>$REGI_DATE,
                // 						'MEMBER_ADD'=>$MEMBER_ADD,
                // 						'MEMBER_EMAIL'=>$MEMBER_EMAIL,
                // 						'SEX'=>$SEX,
                // 						'MOBILE_NO'=>$MOBILE_NO,
                // 						'BLOOD'=>$BLOOD,
                // 						'AGE'=>$AGE
                // 						// 'DESCRIPTION'=>$DESCRIPTION
                
                
                // 			//    'created_date'=>date('Y-m-d H:i:s'),
                // 			// 	   'created_by'=>1
                // 		   );
                // 		   $this->Model_Patient->insertdata($fields);
                // 	} 
                // }
}
?> 