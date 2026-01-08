<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Firms extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
       
       
        
    }
	 
    public function dashboard()
	{
        // $data['Qualification'] = $this->Teacher_model->getallQualification();
        // $data['Experience'] = $this->Teacher_model->getallExperience();

		$this->load->view('common/dash_header');
		$this->load->view('Firms/dashboard_view');
        $this->load->view('common/dash_footer');
		
	

	}
    public function search()
	{
        // $data['Qualification'] = $this->Teacher_model->getallQualification();
        // $data['Experience'] = $this->Teacher_model->getallExperience();

		$this->load->view('common/dash_header');
		$this->load->view('Firms/search_view');
        $this->load->view('common/dash_footer');
		
	

	}
    public function profile()
	{
        // $data['Qualification'] = $this->Teacher_model->getallQualification();
        // $data['Experience'] = $this->Teacher_model->getallExperience();

		$this->load->view('common/dash_header');
		$this->load->view('Firms/profile_ view');
        $this->load->view('common/dash_footer');
		
	

	}
    public function profile_Edit()
	{
		$this->load->view('common/dash_header');
		$this->load->view('Firms/edit_Profile_view');
        $this->load->view('common/dash_footer');
	}
    public function add_job()
	{
		$this->load->view('common/dash_header');
		$this->load->view('Firms/post_job_view');
        $this->load->view('common/dash_footer');
	}
    public function job_details()
	{
		$this->load->view('common/dash_header');
		$this->load->view('Firms/job_details_view');
        $this->load->view('common/dash_footer');
	}
    public function edit_buttons()
	{
		$this->load->view('common/dash_header');
		$this->load->view('Firms/edit_button');
        $this->load->view('common/dash_footer');
	}
    public function materials()
	{
		$this->load->view('common/dash_header');
		$this->load->view('Firms/material_view');
        $this->load->view('common/dash_footer');
	}
    public function materials_details()
	{
		$this->load->view('common/dash_header');
		$this->load->view('Firms/material_details');
        $this->load->view('common/dash_footer');
	}
    public function edit_material()
	{
		$this->load->view('common/dash_header');
		$this->load->view('Firms/edit_material');
        $this->load->view('common/dash_footer');
	}
    public function search_material()
	{
		$this->load->view('common/dash_header');
		$this->load->view('Firms/search_material');
        $this->load->view('common/dash_footer');
	}
    public function job_list()
	{
		$this->load->view('common/dash_header');
		$this->load->view('Firms/job_list');
        $this->load->view('common/dash_footer');
	}
	public function requirement_view()
	{
		$this->load->view('common/dash_header');
		$this->load->view('Firms/requirement_view');
        $this->load->view('common/dash_footer');
	}
	public function firm_category()
	{
		$this->load->view('common/dash_header');
		$this->load->view('Firms/firm_category');
		$this->load->view('common/dash_footer');
	}
	public function employee_list()
	{
		$this->load->view('common/dash_header');
		$this->load->view('Firms/employee_list');
        $this->load->view('common/dash_footer');
	}
	public function employee_list_view()
	{
		$this->load->view('common/dash_header');
		$this->load->view('Firms/employee_list_view');
        $this->load->view('common/dash_footer');
	}
	public function blood_view()
	{
		$this->load->view('common/dash_header');
		$this->load->view('Firms/blood_view');
        $this->load->view('common/dash_footer');
	}
	public function Doctor_list()
	{
		$this->load->view('common/dash_header');
		$this->load->view('Firms/Doctor_list');
        $this->load->view('common/dash_footer');
	}
	public function Help_desk()
	{
		$this->load->view('common/dash_header');
		$this->load->view('Firms/Help_desk');
        $this->load->view('common/dash_footer');
	}
}
?>