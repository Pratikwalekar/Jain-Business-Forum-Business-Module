

<?php
class Login_model extends CI_Model 
	{
		public function __construct()
		{
			parent::__construct();	
		} 



   
        // public function AdminLogin($username,$password)
        // {
        //     $this->db->select('username,password,loginId');
        //     $this->db->where('username',$username);
        //     $this->db->where('password',$password);
        //     $query=$this->db->get('login_master');
        //       if($query->num_rows()>0)
        //         {
        //             return $query->result(); 
        //         }
        //       else
        //         {
        //             return false;
        //         }


        // }
        public function get_user_by_mobileNo($mobileNo, $password) {
          $this->db->select('Id, mobileNo, password');
          $this->db->where('mobileNo', $mobileNo);
          $this->db->where('password',$password); // Add WHERE clause
          $query = $this->db->get('businessregistration_master'); // Execute query on businessregistration_master table
          return $query->row();  // Returns a single row object from the database
      }

     


      public function get_user_by_id($id) {
        $this->db->select('businessregistration_master.*');  // Add other columns as needed
        $this->db->where('Id', $id);
        $query = $this->db->get('businessregistration_master'); 
        return $query->row();  
    }

   

    
    

        // public function getallUser()
        // {
        //   $this->db->select('businessregistration_master.*');
        //   $this->db->from('businessregistration_master');
        //   $this->db->where('login_master.is_active','1');
        //   $query=$this->db->get();
        //   return $query->result();
        // }
	
	

    

    

		
    
  }
?>


