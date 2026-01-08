<?php
class Material_model extends CI_Model {
    public function __construct() {
        $this->load->database();
    }

    public function insertdata($model) {
        return $this->db->insert('material_master', $model);
    }

    public function getallMaterial()
    {
        // This function will now be used for getting all materials, not filtered
        $this->db->select("material_master.*");
        $this->db->from('material_master');
        $this->db->where('material_master.status', 1);
        $query = $this->db->get();
        return $query->result();
    }

    public function getMaterialsByUserId($user_id)
    {
        $this->db->select("material_master.*");
        $this->db->from('material_master');
        $this->db->where('created_by', $user_id);
        // $this->db->where('status', 1);
        $query = $this->db->get();
        return $query->result();
    }



    public function updateMaterial($id, $data) {
        $this->db->where('materialId', $id);
        return $this->db->update('material_master', $data);
    }

    public function getMaterialById($id) {
        $this->db->where('materialId', $id);
        $query = $this->db->get('material_master');
        return $query->row();
    }
    public function getdetailview()
{      
    $this->db->select('businessregistration_master.Id, businessregistration_master.firmName, businessregistration_master.mobileNo, businessregistration_master.email, businessregistration_master.officeAddress, businessregistration_master.state, businessregistration_master.district, businessregistration_master.taluka, businessregistration_master.village, businessregistration_master.pinCode, businessregistration_master.website, businessregistration_master.firmCategory, businessregistration_master.firmType, businessregistration_master.partner, businessregistration_master.ownerName, businessregistration_master.bloodgroup, businessregistration_master.birthdate, businessregistration_master.aadhaarCard, businessregistration_master.panCard, businessregistration_master.gstCertificate, businessregistration_master.udyogCertifcate, businessregistration_master.farmdescription, businessregistration_master.termcondition, businessregistration_master.services, businessregistration_master.visitingCard, businessregistration_master.status, businessregistration_master.profile, businessregistration_master.navId,material_master.materialdescription,material_master.materialId,material_master.date,material_master.created_date');
    $this->db->from('businessregistration_master');
    $this->db->join('material_master', 'businessregistration_master.Id = material_master.created_by', 'inner'); // Inner join to fetch only users who added materials
    $this->db->where('material_master.status', 1);
    // $this->db->order_by('material_master.created_date', 'ASC');
    $query = $this->db->get();
    return $query->result(); 
}

    
         public function material()
         {      
          
                 $this->db->select('material_master.*');
                 $this->db->from('material_master');
                  $query = $this->db->get();
                  return $query->result();
                 
         }
//          public function getmaterial_by_id($id)
// {      
//     $this->db->select('businessregistration_master.Id, businessregistration_master.firmName, businessregistration_master.mobileNo, businessregistration_master.email, businessregistration_master.officeAddress, businessregistration_master.state, businessregistration_master.district, businessregistration_master.taluka, businessregistration_master.village, businessregistration_master.pinCode, businessregistration_master.website, businessregistration_master.firmCategory, businessregistration_master.firmType, businessregistration_master.partner, businessregistration_master.ownerName, businessregistration_master.bloodgroup, businessregistration_master.birthdate, businessregistration_master.aadhaarCard, businessregistration_master.panCard, businessregistration_master.gstCertificate, businessregistration_master.udyogCertifcate, businessregistration_master.farmdescription, businessregistration_master.termcondition, businessregistration_master.services, businessregistration_master.visitingCard, businessregistration_master.status, businessregistration_master.profile, businessregistration_master.navId,material_master.materialId,material_master.materialdescription,material_master.date');
//     $this->db->from('businessregistration_master');
//     $this->db->join('material_master', 'businessregistration_master.Id = material_master.created_by', 'inner'); // Inner join to fetch only users who added materials
//     $this->db->where('Id', $id);
//     $query = $this->db->get();
//     return $query->row(); 
// }
public function getmaterial_by_id($id) 
{      
    $this->db->select('businessregistration_master.Id, businessregistration_master.firmName, businessregistration_master.mobileNo, businessregistration_master.email, businessregistration_master.officeAddress, businessregistration_master.state, businessregistration_master.district, businessregistration_master.taluka, businessregistration_master.village, businessregistration_master.pinCode, businessregistration_master.website, businessregistration_master.firmCategory, businessregistration_master.firmType, businessregistration_master.partner, businessregistration_master.ownerName, businessregistration_master.bloodgroup, businessregistration_master.birthdate, businessregistration_master.farmdescription, businessregistration_master.profile, businessregistration_master.navId, material_master.materialdescription, material_master.date, material_master.created_date');
    $this->db->from('businessregistration_master');
    $this->db->join('material_master', 'businessregistration_master.Id = material_master.created_by', 'inner'); 
    $this->db->where('material_master.materialId', $id); 

    $query = $this->db->get();
    return $query->row(); 
}



    
         public function material_by_id()
         {      
          
                 $this->db->select('material_master.*');
                 $this->db->from('material_master');
                  $query = $this->db->get();
                  return $query->result();
                 
         }
         public function getMaterial($id) {
            $this->db->where('materialId', $id);
            $query = $this->db->get('material_master');
            return $query->row(); // Return a single row
        }


}


// $id = $_GET['catid'];
// $sql = "SELECT * FROM `categories1` Where category_id = $id";
// $result = mysqli_query($con, $sql);
// while ($row = mysqli_fetch_assoc($result)){
//     $catname = $row['category_name'];
//     $catdis = $row['category_discription'];
// }
?>
