<?php
  class Firm_model extends CI_Model {
    public function __construct()
      {
          $this->load->database();
      }
  
      
    public function insertdata($model)
        {
          return $this->db->insert('businessregistration_master',$model);
            // return $sql->result();
          return $this->db->insert_id();
        } 
        public function getallEmp()
        {      
         // SELECT studId, studentname, phone FROM `student_master`
         
                $this->db->select("businessregistration_master.*");
                $this->db->from('businessregistration_master');
                 $query = $this->db->get();
                 return $query->result();
                
        }
        public function get_data_by_id($id)
        {
            $this->db->where('Id', $id);
            $query = $this->db->get('businessregistration_master');
            return $query->row();
        }
        public function get_birthdays_today() {
          $this->db->select('ownerName');
          $this->db->from('businessregistration_master');
          
          $this->db->where("DATE_FORMAT(birthdate, '%m-%d') = DATE_FORMAT(CURDATE(), '%m-%d')", NULL, FALSE);
  
          $query = $this->db->get();
          return $query->result();
      }

        
   
}
?>