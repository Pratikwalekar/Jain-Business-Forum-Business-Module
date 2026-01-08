<?php
class Employee_model extends CI_Model {
    public function __construct() {
        $this->load->database();
    }

    // public function insertdata($model) {
    //     return $this->db->insert('material_master', $model);
    // }

    public function getallStudents()
    {
        
        $this->db->select("studentregistration_master.*");
        $this->db->from('studentregistration_master');
        $query = $this->db->get();
        return $query->result();
    }

    // public function getMaterialsByUserId($user_id)
    // {
    //    
    //     $this->db->where('created_by', $user_id);
    //     $query = $this->db->get();
    //     return $query->result();
    // }



    // public function updateMaterial($id, $data) {
    //     $this->db->where('materialId', $id);
    //     return $this->db->update('material_master', $data);
    // }

    public function getStudentsById($id) {
        $this->db->select("studentregistration_master.Id,studentregistration_master.studentName,studentregistration_master.mobileNo,studentregistration_master.email,studentregistration_master.address,studentregistration_master.gender,studentregistration_master.jobdescription,studentregistration_master.resume,bloodgropup_master.bloodgroup,experience_master.experienceName");
        $this->db->from('studentregistration_master');
        $this->db->join('bloodgropup_master', 'studentregistration_master.bloodgroup=bloodgropup_master.bgroupId');
        $this->db->join('experience_master', 'studentregistration_master.experience=experience_master.experienceId');

        $this->db->where('Id', $id);

        $query = $this->db->get();
        return $query->row();
    }
}
?>
