<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class blood_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        
        $this->load->database();
    }

    
    public function get_bloodgroup_by_firmid($firmid) {
        $this->db->select('bgroupId, bloodgroup');
        $this->db->from('bloodgropup_master');
        $this->db->where('bgroupId', $firmid);
        $query = $this->db->get();

        return $query->result_array(); 
    }

    
    public function get_bloodgroup($blood) {
        $this->db->select('
            businessregistration_master.Id, 
            businessregistration_master.firmName, 
            businessregistration_master.mobileNo, 
            businessregistration_master.email, 
            businessregistration_master.officeAddress, 
            bloodgropup_master.bloodgroup');
        $this->db->from('businessregistration_master');
        $this->db->join('bloodgropup_master', 'businessregistration_master.bloodgropup = bloodgropup_master.bgroupId', 'left');
        $this->db->where('businessregistration_master.bloodgropup', $blood);

        $query = $this->db->get();
        return $query->result_array();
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
     public function doctorlist()
     {      
      
             $this->db->select('businessregistration_master.*');
             $this->db->from('businessregistration_master');
             $this->db->where('firmCategory = 23');
             $query = $this->db->get();
              return $query->result();
             
     }
    
}
?>
