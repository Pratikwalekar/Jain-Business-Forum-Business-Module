
<?php
// class Profile_model extends CI_Model {

//     public function __construct() {
//         parent::__construct();
//     }

//     public function save_profile_picture($user_id, $image_data) {
//         $data = array(
//             'user_id' => $user_id,
//             'profile_picture' => $image_data
//         );
//         return $this->db->insert('user_profiles', $data);
//     }

//     public function get_profile_picture($user_id) {
//         $this->db->select('profile_picture');
//         $this->db->from('user_profiles');
//         $this->db->where('user_id', $user_id);
//         $query = $this->db->get();

//         if ($query->num_rows() > 0) {
//             return $query->row()->profile_picture;
//         } else {
//             return null;
//         }
//     }
// }

defined('BASEPATH') OR exit('No direct script access allowed');

class Profile_model extends CI_Model {

    public function __construct() {
        $this->load->database(); // Load the database
    }

    // Method to fetch profile data by ID
    // public function get_profile_by_id($id) {
    //     $this->db->select('*'); // Select all columns or specify the needed ones
    //     $this->db->from('businessregistration_master'); // Replace 'profiles' with your actual table name
    //     $this->db->where('Id', $id);
    //     $query = $this->db->get();

    //     return $query->row_array(); // Return the result as an associative array
    // }

    public function insertservices($model)
        {
          return $this->db->insert('businessregistration_master',$model);
            // return $sql->result();
        } 
    public function getdetailview($user_id)
{      
    $this->db->select('businessregistration_master.Id, businessregistration_master.firmName, businessregistration_master.mobileNo, businessregistration_master.password, businessregistration_master.email, businessregistration_master.officeAddress, businessregistration_master.officemobileNo, businessregistration_master.residenceAddress, businessregistration_master.wpmobileNo, businessregistration_master.state, businessregistration_master.district, businessregistration_master.taluka, businessregistration_master.village, businessregistration_master.pinCode, businessregistration_master.website, businesscategory_master.businessName, businesstype_master.businesstypeName, businessregistration_master.partner, businessregistration_master.ownerName, bloodgropup_master.bloodgroup, businessregistration_master.birthdate, businessregistration_master.aadhaarCard, businessregistration_master.panCard, businessregistration_master.gstCertificate, businessregistration_master.udyogCertifcate, businessregistration_master.farmdescription, businessregistration_master.termcondition, businessregistration_master.services, businessregistration_master.visitingCard, businessregistration_master.status, businessregistration_master.profile, businessregistration_master.navId');
    $this->db->from('businessregistration_master');
    $this->db->join('bloodgropup_master', 'businessregistration_master.bloodgroup=bloodgropup_master.bgroupId', 'left');
    $this->db->join('businesstype_master', 'businessregistration_master.firmType=businesstype_master.businesstypeId', 'left');
    $this->db->join('businesscategory_master', 'businessregistration_master.firmCategory=businesscategory_master.businessId', 'left');
    $this->db->where('businessregistration_master.Id', $user_id); // Filter by user ID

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
     public function insertdata()
{
    return $this->db->insert('businessregistration_master');
}
public function updateServices($user_id, $fields) {
    $this->db->where('Id', $user_id);
    return $this->db->update('businessregistration_master', $fields);
}




// public function save_photo($data) {
//     $this->db->insert('businessregistration_master', $data);
//     return $this->db->insert_id(); // Return the last inserted ID
// }

// // Function to update an existing profile photo by user_id
// public function update_profile_photo($data, $user_id) {
//     $this->db->where('Id', $user_id); // Assuming you have a user_id column
//     return $this->db->update('businessregistration_master', $data);
// }

// // Function to fetch the profile photo for a specific user by user_id
// public function get_photo_by_user($user_id) {
//     $this->db->select('profile'); // Change 'profile' to match your column name
//     $this->db->where('Id', $user_id); // Assuming you have a user_id column
//     return $this->db->get('businessregistration_master')->row();
// }


    // Method to save the image path in the 'profile' column
    public function save_profile_photo($id, $photo) {
        $this->db->where('Id', $id);  // Assuming 'id' is the primary key
        return $this->db->update('businessregistration_master', ['profile' => $photo]);
    }

    // Method to get the profile photo
    public function get_profile_photo($id) {
        $this->db->select('profile');
        $this->db->from('businessregistration_master');
        $this->db->where('Id', $id);
        return $this->db->get()->row_array();
    }
    public function save_broch($id, $photo) {
        $this->db->where('Id', $id);  // Assuming 'id' is the primary key
        return $this->db->update('businessregistration_master', ['visitingCard' => $photo]);
    }
    
    // Method to get the profile photo
    public function get_broch($id) {
        $this->db->select('visitingCard');
        $this->db->from('businessregistration_master');
        $this->db->where('Id', $id);
        return $this->db->get()->row_array();
    }
}





?>
