<?php
class Profile_edit_model extends CI_Model {
    
    public function __construct() {
        $this->load->database();
    }
    public function get_user_by_id($user_id) {
        $query = $this->db->get_where('businessregistration_master', array('Id' => $user_id));
        return $query->row_array();
    }

    // Method to update user details
    public function update_job_details($user_id, $fields) {
        $this->db->where('Id', $user_id);
        return $this->db->update('businessregistration_master', $fields);
    }

    public function get_user($id) {
        $this->db->where('Id', $id); // Replace 'id' with your primary key column name
        $query = $this->db->get('businessregistration_master'); // Replace with your table name

        if ($query->num_rows() > 0) {
            return $query->row_array(); // Return data as an associative array
        } else {
            return false;
        }
    }
}
?>
