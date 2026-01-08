<?php
class Job_post_model extends CI_Model {
    
    public function __construct() {
        $this->load->database();
    }

    // Method to insert data into the jobpost_master table
        public function insertdata($model) {
            return $this->db->insert('jobpost_master', $model);
            // return $sql->result();
        }

        public function getallJobs()
        {
            // This function will now be used for getting all materials, not filtered
            $this->db->select("jobpost_master.*");
            $this->db->from('jobpost_master');
            $query = $this->db->get();
            return $query->result();
        }
    
        public function getJobsByUserId($user_id)
        {
            $this->db->select("jobpost_master.*");
            $this->db->from('jobpost_master');
            $this->db->where('created_by', $user_id);
            // $this->db->where('status', 1);
            $query = $this->db->get();
            return $query->result();
        }
        
        public function getJobByIdAndCreatedBy($jobpostId, $user_id) {
            $this->db->where('jobpostId', $jobpostId);
            $this->db->where('created_by', $user_id);
            $query = $this->db->get('jobpost_master');
            
           
            return $query->row(); 
        }
        
        public function updateJob($jobpostId, $user_id, $data) {
            $this->db->where('jobpostId', $jobpostId);
            $this->db->where('created_by', $user_id);
            return $this->db->update('jobpost_master', $data);
        }
    
    
    
        // public function updateJobs($id, $data) {
        //     $this->db->where('materialId', $id);
        //     return $this->db->update('jobpost_master', $data);
        // }
    
        // public function getJobsById($id) {
        //     $this->db->where('materialId', $id);
        //     $query = $this->db->get('jobpost_master');
        //     return $query->row();
        // }

        //     public function getallteacher()
        // {      
        //     $this->db->select('teacher.Id, teacher.FullName, teacher.Address, teacher.JoinDate,teacher.EndDate,teacher.Experience, teacher.DateOB, teacher.Mobile, teacherdrp1.Name');
        //     $this->db->from('jobpost_master');
        //     $this->db->join('teacherdrp1', 'teacher.Qualification=teacherdrp1.id', 'left');
        //     $query = $this->db->get();
        //     return $query->result();


        // }
        public function getjob_by_id($id)
        {      
            $this->db->select('businessregistration_master.Id, businessregistration_master.firmName, businessregistration_master.mobileNo, businessregistration_master.email, businessregistration_master.officeAddress, businessregistration_master.state, businessregistration_master.district, businessregistration_master.taluka, businessregistration_master.village, businessregistration_master.pinCode, businessregistration_master.website, businessregistration_master.firmCategory, businessregistration_master.firmType, businessregistration_master.partner, businessregistration_master.ownerName, businessregistration_master.bloodgroup, businessregistration_master.birthdate, businessregistration_master.aadhaarCard, businessregistration_master.panCard, businessregistration_master.gstCertificate, businessregistration_master.udyogCertifcate, businessregistration_master.farmdescription, businessregistration_master.termcondition, businessregistration_master.services, businessregistration_master.visitingCard, businessregistration_master.status, businessregistration_master.profile, businessregistration_master.navId,jobpost_master.jobpostName,jobpost_master.jobdescription,jobpost_master.mobileNo,jobpost_master.jobtype,jobpost_master.jobpostId,jobpost_master.experiencelevel,jobpost_master.created_date,jobpost_master.qualification,jobpost_master.experiencelevel,jobtype_master.jobtypeName,experience_master.experienceName,keyskill_master.keyName');
            $this->db->from('businessregistration_master');
            
            $this->db->join('jobpost_master', 'businessregistration_master.Id = jobpost_master.created_by', 'inner'); // Inner join to fetch only users who added materials
            $this->db->join('jobtype_master', 'jobpost_master.jobtype=jobtype_master.jobtypeId');
            $this->db->join('experience_master', 'jobpost_master.experiencelevel=experience_master.experienceId');
            $this->db->join('keyskill_master', 'jobpost_master.skills=keyskill_master.keyId');

            $this->db->where('jobpost_master.jobpostId', $id);
            $query = $this->db->get();
            return $query->row(); // Return all rows matching the query
        }
        public function getdetailview()
        {      
        
        $this->db->select('jobpost_master.jobpostId, jobpost_master.jobpostName, jobpost_master.jobdescription, jobpost_master.mobileNo, jobpost_master.salaryMin, jobpost_master.salaryMax,jobpost_master.location,jobpost_master.qualification,jobpost_master.uploadfile,experience_master.experienceId, experience_master.experienceName, jobtype_master.jobtypeName, jobtype_master.jobtypeId');
        $this->db->from('jobpost_master');
        $this->db->join('experience_master', 'jobpost_master.experiencelevel=experience_master.experienceId');
        $this->db->join('jobtype_master', 'jobpost_master.jobtype=jobtype_master.jobtypeId');

        $query = $this->db->get();
        // return $query->result();
        return $query->row();
                
        }
        public function experience()
        {      
                
            $this->db->select('experience_master.*');
            $this->db->from('experience_master');
                $query = $this->db->get();
                return $query->result();
            
        }
        public function jobtype()
        {      
            
                $this->db->select('jobtype_master.*');
                $this->db->from('jobtype_master');
                    $query = $this->db->get();
                    return $query->result();
                
        }
        public function keyskill()
        {      
            
                $this->db->select('keyskill_master.*');
                $this->db->from('keyskill_master');
                    $query = $this->db->get();
                    return $query->result();
                
        }

        public function getdetailview_job()
        {      
            $this->db->select('businessregistration_master.Id, businessregistration_master.firmName, businessregistration_master.mobileNo, businessregistration_master.email, businessregistration_master.officeAddress, businessregistration_master.state, businessregistration_master.district, businessregistration_master.taluka, businessregistration_master.village, businessregistration_master.pinCode, businessregistration_master.website, businessregistration_master.firmCategory, businessregistration_master.firmType, businessregistration_master.partner, businessregistration_master.ownerName, businessregistration_master.bloodgroup, businessregistration_master.birthdate, businessregistration_master.aadhaarCard, businessregistration_master.panCard, businessregistration_master.gstCertificate, businessregistration_master.udyogCertifcate, businessregistration_master.farmdescription, businessregistration_master.termcondition, businessregistration_master.services, businessregistration_master.visitingCard, businessregistration_master.status, businessregistration_master.profile, businessregistration_master.navId,jobpost_master.jobpostId,jobpost_master.jobpostName,jobpost_master.jobdescription,jobpost_master.mobileNo,jobpost_master.jobtype,jobpost_master.experiencelevel,jobpost_master.created_date,jobpost_master.qualification,jobpost_master.experiencelevel,jobtype_master.jobtypeName');
            $this->db->from('businessregistration_master');
            
            $this->db->join('jobpost_master', 'businessregistration_master.Id = jobpost_master.created_by', 'inner'); // Inner join to fetch only users who added materials
            $this->db->join('jobtype_master', 'jobpost_master.jobtype=jobtype_master.jobtypeId');

            $this->db->where('jobpost_master.status', 1);
            

            $query = $this->db->get();
            return $query->result(); // Return all rows matching the query
        }
        
            
                 public function jobpost_details()
                 {      
                  
                         $this->db->select('jobpost_master.*');
                         $this->db->from('jobpost_master');
                          $query = $this->db->get();
                          return $query->result();
                         
                 }
        
        
            
                 public function material_by_id()
                 {      
                  
                         $this->db->select('jobpost_master.*');
                         $this->db->from('jobpost_master');
                          $query = $this->db->get();
                          return $query->result();
                         
                 }
        

        /*
    // Method to get all teachers
    public function getallteacher() {      
        $this->db->select("teacher.*");
        $this->db->from('teacher');
        $query = $this->db->get();
        return $query->result();
    }

    // Method to get all qualifications
    public function getallQualification() {      
        $this->db->select("teacher_drp.*");
        $this->db->from('teacher_drp');
        $query = $this->db->get();
        return $query->result();
    }

    // Method to get all experience
    public function getallExperience() {      
        $this->db->select("teacher_drp2.*");
        $this->db->from('teacher_drp2');
        $query = $this->db->get();
        return $query->result();
    }

    // Method to get detailed view of teachers
    public function getdetailview() {      
        $this->db->select('teacher.*');
        $this->db->from('teacher');
        $query = $this->db->get();
        return $query->result();
    }
       
    // Method to get a teacher by ID
    public function getbyid($id) {
        $this->db->select("teacherdetails.*");
        $this->db->where('Id', $id);
        $query = $this->db->get('teacherdetails');
        return $query->result();
    }

    // Method to update teacher details
    public function update($model) {
        return $this->db->where('Id', $model['Id'])->update('teacherdetails', $model); 
    }
    */
}
?>