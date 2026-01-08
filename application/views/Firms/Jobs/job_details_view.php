<div class="main-container container sc">
           
        

        <div class="col-12 cards bg-white py-3 px-2">
           


        <!-- <div class="pt-3 pb-2 px-3"><p class=" arrow mb-0" onclick="history.back()"><i class="fas fa-reply"></i> &nbsp;Back</p></div> -->

<div class="main-heading bids_heading">
        <h2 class="mb-0">Job Details</h2>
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
									 <th scope="col">Job Name</th>
									 <th>Description</th>
									 
								   </tr>
								   </thead>
								   
								   <tbody>
					   
										   

								   <?php  
										   $i=1;
										   foreach($alldata as $rw=>$value){

										   echo "<tr>";
										   echo '<td scope="row"><div class="user_dt_trans"><p><a class="btn btn-default myview" href="'.base_url().'employee_controller/Add_job/job_details/'.$value->jobpostId.'">View</a></p></div></td>';
										   echo '<td><div class="user_dt_trans"><p>'.$i.'</p></div></td>';

										   echo '<td><div class="user_dt_trans"><p>'.$value->jobpostName.'</p></div></td>';
										   echo '<td><div class="user_dt_trans"><p>'.$value->jobdescription.'</p></div></td>';

										   echo "</tr>"; 
										   $i++;
								   
																  
									   }
									   ?> 
									   </tbody>
							  
							   </table>														
						   </div>
					   </div>

				   
				   </div>

				  
				   <div class="pt-3 pb-2 px-3 ms-3 text-center"><a  onclick="history.back()" class="bottomclick mb-0"><i class="fas fa-reply"></i> &nbsp;<span class="bgback">Back</span></a></div>

 

		   </div>

		  

		   
	   </div>
	   </div>


   </div>
   <!-- main page content ends -->


</main>
<!-- Page ends-->
<script src="<?php echo base_url(); ?>web_resources/dist/js/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function() {


$('#example').dataTable( {} );
 
    
} );


</script>
