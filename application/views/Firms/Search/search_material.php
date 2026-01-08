<link href="https://cdn.datatables.net/2.1.5/css/dataTables.dataTables.min.css" rel="stylesheet">

<script src="https://cdn.datatables.net/2.1.5/js/dataTables.min.js"></script>

<div class="main-container container sc px-1">



	<div class="col-12 col-md-11 col-lg-8 mx-auto cards bg-white py-3">

		<div class="main-heading bids_heading" style="margin-top:-3px">
			<h2>Material List</h2>
			<div class="line-shape1 d-md-none" style="margin-top:-10px;">
				<img src="<?=base_url()?>Assets/images/Dashboard/line.svg" alt="">
			</div>
		</div>


		<div class=" mx-auto row">



			<div
				class="px-2 col-12  col-sm-12 joblist col-md-10 col-lg-11 col-xl-11 mx-auto align-self-center pt-2 pb-1 browse-section">
				<div class="statement_table   checkout_dt" style="margin-top:5px!important;padding:10px!important"  id="detialview">
					   <div class="statement_body">
						   <div class="table-responsive-md">
							   <table class="display table  no-footer mt-3" id="example">
							   <thead style="background:#ededed!important;">
							   <tr>
									 <th scope="col" ></th>
									 
									 
									 
								   </tr>
								   </thead>

							<tbody>
								<?php if (!empty($material)): ?>
								<?php foreach ($material as $material): ?>
								<td>
										<input type="hidden" name="Id" value="<?= $material->Id; ?>">
										<input type="hidden" name="firmId" value="<?= $material->Id; ?>">
										<div
											class="lg-item col-md-12 col-sm-12 col-lg-12 mx-auto col-12 grid-group-item1">
											<div class="job-item" style="margin-top:10px;">
												<div class="job-top-dt">
													<div class="job-left-dt">
														<a
															href="<?=base_url()?>employee_controller/Employee_list/employee_profile/<?= $material->Id; ?>">
															<img src="<?php echo base_url('Assets/images/profile/') . $material -> profile; ?>" alt="">
														</a>
														<div class="job-ut-dts">
															<a
																href="<?=base_url()?>employee_controller/Employee_list/employee_profile/<?= $material->Id; ?>">
																<h4><?= $material->firmName; ?></h4>
																<span><i
																		class="fas fa-map-marker-alt"></i><?= $material->officeAddress; ?></span>
															</a>
															<p
																style="font-size: 14px; margin-left: 13px; color: #757575; font-weight: 400;">
																Post Date: <?= date('d-m-Y', strtotime($material->date)); ?>
															</p>
														</div>
													</div>
												</div>
												<div class="job-des-dt">
													<p class="jobdec myjobdec" style="height: 50px!important;">
														<?= $material->materialdescription; ?>
													</p>
													<div class="job-skills"></div>
												</div>
												<div class="job-buttons">
													<ul class="link-btn mb-0 p-0">
														<li><a href="javascript:void(0)" style="color:#242424"
																class="link-j1" title="Apply Now"><i
																	class="fas fa-phone-alt mx-2"></i><?= $material->mobileNo; ?></a>
														</li>
														<li><a href="<?=base_url()?>employee_controller/Search_material/search_material_details/<?= $material->materialId; ?>"
																class="link-j1" title="View Job">View Details</a></li>
													</ul>
												</div>
											</div>
										</div>
									</td>
								</tr>
								<?php endforeach; ?>
								<?php else: ?>
								<tr>
									<td colspan="2">No materials found.</td>
								</tr>
								<?php endif; ?>


								</tbody>
							  
							  </table>														
						  </div>
					  </div>

				  
				  </div>
					<p class="bottomclick" onclick="history.back()"><i class="fas fa-reply"></i> &nbsp;Back</p>
				</div>


			</div>







		</div>
	</div>
</div>
<script src="<?php echo base_url(); ?>web_resources/dist/js/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>

<!-- <script>
	$(document).ready(function() {
   

    $('#example').dataTable( {} );
 
    
    } );
   

</script> -->
<script>
$(document).ready(function() {
    var table = new DataTable('#example');;
});
</script>