<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Firmcategory_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        // Load the database library
        $this->load->database();
    }

    // Method to get categories by firm ID
    public function get_category_by_firmid($firmid) {
        $this->db->select('businessId, businessName');
        $this->db->from('businesscategory_master'); // Replace with your actual table name
        $this->db->where('businessId', $firmid);
        $query = $this->db->get();

        return $query->result_array(); // Return the result as an array
    }

    // Method to get firm details by firm ID
    public function get_category($firmid) {      
        $this->db->select('
            businessregistration_master.Id, 
            businessregistration_master.firmName, 
            businessregistration_master.mobileNo, 
            businessregistration_master.email, 
            businessregistration_master.officeAddress, 
            businessregistration_master.state, 
            businessregistration_master.district, 
            businessregistration_master.taluka, 
            businessregistration_master.village, 
            businessregistration_master.pinCode, 
            businessregistration_master.website, 
            businesscategory_master.businessName, 
            businessregistration_master.firmType, 
            businessregistration_master.partner, 
            businessregistration_master.ownerName, 
            businessregistration_master.bloodgroup, 
            businessregistration_master.birthdate, 
            businessregistration_master.aadhaarCard, 
            businessregistration_master.panCard, 
            businessregistration_master.gstCertificate, 
            businessregistration_master.udyogCertifcate, 
            businessregistration_master.farmdescription, 
            businessregistration_master.termcondition, 
            businessregistration_master.services, 
            businessregistration_master.visitingCard, 
            businessregistration_master.status, 
            businessregistration_master.profile, 
            businessregistration_master.navId'
        );
        $this->db->from('businessregistration_master');
        $this->db->join('businesscategory_master', 'businessregistration_master.firmCategory = businesscategory_master.businessId', 'left');
        $this->db->where('businessregistration_master.firmCategory', $firmid);
        $query = $this->db->get();

        return $query->result_array();// Return a single row object
        log_message('debug', 'Query Result: ' . print_r($result, true));
    
    return $result;
    }
   
        public function get_blood($bloodgroup) {
            $this->db->select('
                businessregistration_master.Id, 
                businessregistration_master.firmName, 
                businessregistration_master.mobileNo, 
                businessregistration_master.email, 
                businessregistration_master.officeAddress, 
                businessregistration_master.state, 
                businessregistration_master.district, 
                businessregistration_master.taluka, 
                businessregistration_master.village, 
                businessregistration_master.pinCode, 
                businessregistration_master.website, 
                businesscategory_master.businessName, 
                businessregistration_master.firmType, 
                businessregistration_master.partner, 
                businessregistration_master.ownerName, 
                bloodgropup_master.bloodgroup, 
                businessregistration_master.birthdate, 
                businessregistration_master.aadhaarCard, 
                businessregistration_master.panCard, 
                businessregistration_master.gstCertificate, 
                businessregistration_master.udyogCertifcate, 
                businessregistration_master.farmdescription, 
                businessregistration_master.termcondition, 
                businessregistration_master.services, 
                businessregistration_master.visitingCard, 
                businessregistration_master.status, 
                businessregistration_master.profile, 
                businessregistration_master.navId
            ');
            $this->db->from('businessregistration_master');
            $this->db->join('businesscategory_master', 'businessregistration_master.firmCategory = businesscategory_master.businessId', 'left');
            $this->db->join('bloodgropup_master', 'businessregistration_master.bloodgroup = bloodgropup_master.bgroupId', 'left');

            $this->db->where('businessregistration_master.bloodgroup', $bloodgroup); // Filter by bloodgroup
            $query = $this->db->get();
    
            return $query->result_array(); // Return data as an array
        }
    

    public function get_profile_by($id)
{      
    $this->db->select('businessregistration_master.Id, businessregistration_master.firmName, businessregistration_master.mobileNo, businessregistration_master.password, businessregistration_master.email, businessregistration_master.officeAddress, businessregistration_master.officemobileNo, businessregistration_master.residenceAddress, businessregistration_master.wpmobileNo, businessregistration_master.state, businessregistration_master.district, businessregistration_master.taluka, businessregistration_master.village, businessregistration_master.pinCode, businessregistration_master.website, businesscategory_master.businessName, businesstype_master.businesstypeName, businessregistration_master.partner, businessregistration_master.ownerName, bloodgropup_master.bloodgroup, businessregistration_master.birthdate, businessregistration_master.aadhaarCard, businessregistration_master.panCard, businessregistration_master.gstCertificate, businessregistration_master.udyogCertifcate, businessregistration_master.farmdescription, businessregistration_master.termcondition, businessregistration_master.services, businessregistration_master.visitingCard, businessregistration_master.status, businessregistration_master.profile, businessregistration_master.navId');
    $this->db->from('businessregistration_master');
    $this->db->join('bloodgropup_master','businessregistration_master.bloodgroup=bloodgropup_master.bgroupId', 'left');
    $this->db->join('businesstype_master','businessregistration_master.firmType=businesstype_master.businesstypeId', 'left');
    $this->db->join('businesscategory_master', 'businessregistration_master.firmCategory=businesscategory_master.businessId', 'left');
    $this->db->where('businessregistration_master.Id', $id); // Filter by user ID

    $query = $this->db->get();
    return $query->row(); // Return a single row instead of result() for a specific user
}

     public function bloodgroup()
     {      
      
             $this->db->select('bloodgropup_master.*');
             $this->db->from('bloodgropup_master');
              $query = $this->db->get();
              return $query->result();
             
     }
     public function businesstype()
     {      
      
             $this->db->select('businesstype_master.*');
             $this->db->from('businesstype_master');
              $query = $this->db->get();
              return $query->result();
             
     }
     public function businesscategory()
     {      
      
             $this->db->select('businesscategory_master.*');
             $this->db->from('businesscategory_master');
              $query = $this->db->get();
              return $query->result();
             
     }
    
}
?>
