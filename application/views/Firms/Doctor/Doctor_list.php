<div class="main-container container sc">


    <div class="col-12 cards bg-white py-3 px-2">

        <!-- <div class="pt-3 pb-2 px-3"><p class="bottomclick mb-0" onclick="history.back()"><i class="fas fa-reply"></i> &nbsp;Back</p></div> -->


        <div class="main-heading bids_heading">
            <h2 class="mb-0">Doctor List</h2>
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
									 <th scope="col" >Action</th>
									 <th scope="col">Id</th>

                                     <th scope="col">Firm Name</th>
                                     <th scope="col">Name</th>

									 <th scope="col">Mobile No.</th>
                                     <th scope="col">Location</th>

									 
								   </tr>
								   </thead>
								   
								   <tbody>
					   
										   

								   <?php  
										   $i=1;
										   foreach($doctors as $rw=>$value){

										   echo "<tr>";
										   echo '<td scope="row"><div class="user_dt_trans"><p><a class="btn btn-default myview" href="'.base_url().'employee_controller/Employee_list/employee_profile/'.$value->Id.'">View</a></p></div></td>';
										   echo '<td><div class="user_dt_trans"><p>'.$i.'</p></div></td>';

										   echo '<td><div class="user_dt_trans"><p>'.$value->firmName.'</p></div></td>';
										   echo '<td><div class="user_dt_trans"><p>'.$value->ownerName.'</p></div></td>';
										   echo '<td><div class="user_dt_trans"><p>'.$value->mobileNo.'</p></div></td>';
                                           
										   echo '<td><div class="user_dt_trans"><p>'.$value->officeAddress.'</p></div></td>';
										   
                                           echo "</tr>"; 
										   $i++;
								   
																  
									   }
									   ?> 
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