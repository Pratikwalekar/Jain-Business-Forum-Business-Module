<div class="main-container container sc">


    <div class="col-12 cards bg-white py-3 px-2">

        <!-- <div class="pt-3 pb-2 px-3"><p class="bottomclick mb-0" onclick="history.back()"><i class="fas fa-reply"></i> &nbsp;Back</p></div> -->


        <div class="main-heading bids_heading">
            <h2 class="mb-0">Reports</h2>
            <div class="line-shape1 mt-0 d-md-none">
                <img src="<?=base_url()?>Assets/images/Dashboard/line.svg" alt="">
            </div>
        </div>
        <div class="row" >
           

		   <div class="col-12 col-md-12 col-lg-12" >
		   <div class="statement_table   checkout_dt" style="margin-top:5px!important;padding:10px!important"  id="detialview">
					   <div class="statement_body">
						   <div class="table-responsive-md">
							   <table class="display table  no-footer mt-3" id="example">
							   <thead style="background:#ededed!important;">
							   <tr>
									 <th scope="col">SR.No</th>

                                     <th scope="col">Report Name</th>
									 <th scope="col" >Action</th>


									 
								   </tr>
								   </thead>
								   
								   <tbody>
					   
										   

								  
										   <tr>
										   <td scope="row"><div class="user_dt_trans"><p>1</p></div></td>
										   

										  <td><div class="user_dt_trans"><p>Job Post Report</p></div></td>
											<td><div class="user_dt_trans"><p><a class="btn btn-default myview" href="<?=base_url()?>employee_controller/Reports/job_report">View</a></p></div></td>						   
                                           </tr> 
                                           <tr>
										   <td scope="row"><div class="user_dt_trans"><p>2</p></div></td>
										  

										  <td><div class="user_dt_trans"><p>Material Post Report</p></div></td>
										<td><div class="user_dt_trans"><p><a class="btn btn-default myview" href="<?=base_url()?>employee_controller/Reports/Report_material">View</a></p></div></td>					   
                                           </tr> 
                                           <tr>
										   <td scope="row"><div class="user_dt_trans"><p>3</p></div></td>
										  

										  <td><div class="user_dt_trans"><p>Employee Report</p></div></td>
										  <td><div class="user_dt_trans"><p><a class="btn btn-default myview" href="<?=base_url()?>employee_controller/Reports/all_emp_report">View</a></p></div></td>
										   										   
                                           </tr> 
										   <tr>
										   <td scope="row"><div class="user_dt_trans"><p>4</p></div></td>
										   

										  <td><div class="user_dt_trans"><p>Businessman Report</p></div></td>
										  <td><div class="user_dt_trans"><p><a class="btn btn-default myview" href="<?=base_url()?>employee_controller/Reports/all_businessman_report">View</a></p></div></td>
										   										   
                                           </tr> 
										   <tr>
										   <td scope="row"><div class="user_dt_trans"><p>5</p></div></td>
										   

										  <td><div class="user_dt_trans"><p>Doctors Report</p></div></td>
										  <td><div class="user_dt_trans"><p><a class="btn btn-default myview" href="<?=base_url()?>employee_controller/Reports/doctor_report">View</a></p></div></td>
										   										   
                                           </tr> 
										   <!-- <tr>
										   <td scope="row"><div class="user_dt_trans"><p>6</p></div></td>
										   

										  <td><div class="user_dt_trans"><p>gender</p></div></td>
										  <td><div class="user_dt_trans"><p><a class="btn btn-default myview" href="<?=base_url()?>employee_controller/Reports/gender">View</a></p></div></td>
										   										   
                                           </tr>
								    -->
																  
									   
									   </tbody>
							  
							   </table>														
						   </div>
					   </div>

				   
				   </div>
       
          
       




   


                <div class="pt-3 pb-2 px-3 ms-3 text-center"><a
                        href="<?=base_url()?>employee_controller/Firms/dashboard" class="bottomclick mb-0"><i
                            class="fas fa-reply"></i> &nbsp;<span class="bgback">Back</span></a></div>



            </div>




        </div>
    </div>


</div>

<script src="<?php echo base_url(); ?>web_resources/dist/js/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>

<script>
	$(document).ready(function() {
   

    $('#example').dataTable( {} );
 
    
    } );
   

</script>