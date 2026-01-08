<?php

class Teacher_model extends CI_Model {
  public function __construct()
    {
        $this->load->database();
    }

public function insertdata($model)
  {
      return $this->db->insert('teacher',$model);
          // return $sql->result();
  } 

public function getallteacher()
{      
    $this->db->select('teacher.Id, teacher.FullName, teacher.Address, teacher.JoinDate,teacher.EndDate,teacher.Experience, teacher.DateOB, teacher.Mobile, teacherdrp1.Name');
    $this->db->from('teacher');
    $this->db->join('teacherdrp1', 'teacher.Qualification=teacherdrp1.id', 'left');
    $query = $this->db->get();
    return $query->result();


}



public function getdetailview()
{      
 
 $this->db->select('businessregistration_master.Id, businessregistration_master.firmName, businessregistration_master.mobileNo, businessregistration_master.password,businessregistration_master.email, businessregistration_master.officeAddress, businessregistration_master.officemobileNo, businessregistration_master.residenceAddress, businessregistration_master.wpmobileNo,businessregistration_master.state,businessregistration_master.district,businessregistration_master.taluka,businessregistration_master.village,businessregistration_master.pinCode,businessregistration_master.website,businessregistration_master.firmCategory,businessregistration_master.firmType,businessregistration_master.partner,businessregistration_master.ownerName,bloodgropup_master.bloodgroup,businessregistration_master.birthdate,businessregistration_master.aadhaarCard,businessregistration_master.panCard,businessregistration_master.gstCertificate,businessregistration_master.udyogCertifcate,businessregistration_master.farmdescription,businessregistration_master.termcondition,businessregistration_master.services,businessregistration_master.visitingCard,businessregistration_master.status,businessregistration_master.profile,businessregistration_master.navId');
 $this->db->from('businessregistration_master');
 $this->db->join('bloodgropup_master', 'businessregistration_master.bloodgroup=bloodgropup_master.bgroupId');
 //$this->db->join('businessregistration_masterdrp2', 'businessregistration_master.Experience=businessregistration_masterdrp2.id');

 $query = $this->db->get();
 return $query->result();
        
}
public function bloodgroup()
{      
 
        $this->db->select('bloodgropup_master.*');
        $this->db->from('bloodgropup_master');
         $query = $this->db->get();
         return $query->result();
        
}
     
//        public function getbyid($id)
//        {
//          $this->db->select("teacherdetails.*");
//          $this->db->where('Id',$id);
//          $query = $this->db->get('teacherdetails');
//          return $query->result();
//        }
//        public function update($model)
//        {
//           return $sql = $this->db->where('Id',$model['Id'])->update('teacherdetails',$model); 
//        } 
}
?>


public function create()
	{
        $data['teacher1']=$this->Teacher_model->teacherDrp1();
        $data['teacher2']=$this->Teacher_model->teacherDrp2();

		$this->load->view('common/header_view');
		$this->load->view('teacher/Teacher_view', $data);
		$this->load->view('common/footer_view');
	

	}

  public function getallinvoice()
     {      
      // SELECT studId, studentname, phone FROM student_master
      
             $this->db->select("invoice.Id,invoice_drp.item,invoice.Date,invoice.Barcode,invoice.Id2,invoice_drp2.item2,invoice_drp3.item3,invoice_drp4.item4,invoice.Expiry_Date,invoice.Rate,invoice.Qty,invoice.Free_Qty,invoice.Amount,invoice.Total_Amount");
             $this->db->from('invoice');
             $this->db->join('invoice_drp','invoice.Customer_Name=invoice_drp.Id','left');
             $this->db->join('invoice_drp2','invoice.Product_Name=invoice_drp2.Id','left');
             $this->db->join('invoice_drp3','invoice.Unit=invoice_drp3.Id','left');
             $this->db->join('invoice_drp4','invoice.Batch=invoice_drp4.Id','left');

              $query = $this->db->get();
              return $query->result();
             
     }
