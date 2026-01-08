
 
 <link href="https://cdn.datatables.net/2.1.5/css/dataTables.dataTables.min.css" rel="stylesheet">

<script src="https://cdn.datatables.net/2.1.5/js/dataTables.min.js"></script>
 <style>
    .checkout_dt {
    margin-top: 30px !important;
}
.statement_table {
    float: left;
    width: 100%;
    background: #fff;
    margin-top: 80px;
    /* border: 1px solid #e5e5e5; */
    

}
@media (max-width: 767.98px){
.table-responsive-md {
    display: block;
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
}
.statement_body .table {
    margin-bottom: 0 !important;
    color: #242424;
}
.table {
    width: 100%;
    margin-bottom: 1rem;
    color: #212529;
}
table {
    border-collapse: collapse;
}
table {
    border-collapse: collapse;
    border-spacing: 0;
}
.statement_body .table thead th {
    vertical-align: bottom;
    border-bottom: 0 !important;
    font-size: 14px;
    font-weight: 500;
    color: #242424;
    font-family: 'Roboto', sans-serif;
    padding: 15px 20px;
}


.table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0,0,0,.05);
}


.statement_body .table td, .table th {
    padding: 7px 20px !important;
    vertical-align: middle !important;
    border-top: 0 !important;
}

@media(min-width:767px){
    .statement_body .table td, .table th{
    padding: 11px 20px !important;
   
}
.statement_table {
     padding:20px!important;
}
}

.pd {
    font-size: 13px;
    font-weight: 400;
    color: #888888;
    font-family: inherit;
    margin-bottom: 0;
    color:black;
}
p{
    
    margin: 0 0 1em;
    line-height: 1.4285em;

}
.cards{
    box-shadow: 2px 3px 6px 0 rgba(0, 0, 0, .2), 0 6px 20px 0 rgba(0, 0, 0, .15);
    border-radius: 10px;
    
}

.sc ::-webkit-scrollbar-thumb {
    background-color:#324d9d!important
}
.sc ::-webkit-scrollbar {
    -webkit-appearance: none;
    width: 5px;
    height: 7px!important;
}
.sc ::-webkit-scrollbar-track {
    background: rgba(0,0,0,.1);
    border-radius: 7px!important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current,.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
  color: white!important;
 
}
.arrow{
    font-size: 16px;
    font-family: 'Poppins';
    font-weight: bold;
}
.arrow i{
    border-radius: 50%;
    height: 25px;
    width: 25px;
    font-size: 18px;
    line-height: 25px;
    text-align: center;
    transition: 0.4s;
}
.arrow:hover i {
    background: #c0c0c0a1;
    border-radius: 50%;
    height: 25px;
    width: 25px;
    line-height: 25px;
    text-align: center;
}
td div p{
    text-align:left;
}
 </style>
 
              
<div class="main-heading bids_heading">
        <h2 class="mb-0">Material Details</h2>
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
									 <th scope="col">Material Discription</th>
									 
									 
								   </tr>
								   </thead>
								   
								   <tbody>
					   
										   

								   <?php  
										   $i=1;
										   foreach($alldata as $rw=>$value){

										   echo "<tr>";
										   echo '<td scope="row"><p><a class="btn btn-default myview" href="'.base_url().'employee_controller/Edit_material/edit_material/'.$value->materialId.'">View</a></p></td>';
										   echo '<td><p>'.$i.'</p></td>';
                                           echo '<td><p>'.$value->materialdescription.'</p></td>';
                                           echo "</tr>"; 
										   $i++;
								   
																  
									   }
									   ?> 
									   </tbody>
							  
							   </table>														
						   </div>
					   </div>

				   
				   </div>
                
                <!-- <div class="col-12 col-md-12 col-lg-12" >
                <div class="statement_table   checkout_dt" style="margin-top:5px!important;padding:10px!important"  id="detialview">
							<div class="statement_body">
								<div class="table-responsive-md">
									<table class="display table  no-footer mt-3" id="example">
									<thead style="background:#ededed!important;">
                                    <tr>
										  <th scope="col" >Action</th>
										  <th scope="col">Id</th>
										  <th scope="col">Description</th>
										  
										</tr>
										</thead>
                                        
										<tbody>
                            
												

										<?php  
											// 	$i=0;
											// 	foreach($alldata as $rw=>$value){

											// 	echo "<tr>";
											// 	echo '<td scope="row"><div class="user_dt_trans"><p><a class="btn btn-default myview" href="'.base_url().'employee_controller/Edit_material/edit_material/'.$value->materialId.'">View</a></p></div></td>';
											// 	echo '<td><div class="user_dt_trans"><p>'.$value->materialId.'</p></div></td>';

											// 	echo '<td><div class="user_dt_trans"><p>'.$value->materialdescription.'</p></div></td>';
                                            //     echo "</tr>"; 
											// 	$i++;
                                        
												                       
											// }
											?> 
											</tbody>
                                   
									</table>														
								</div>
							</div>

                        
						</div> -->

                       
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

    

    



