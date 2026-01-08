<style>
	.download {
		color: blue;
		font-weight: bold;
	}

	.download:hover {
		color: green;
	}

	.joblist .job-item {

		/*border: 3px solid #1e3265!important;*/
		border: 1px solid #e5e5e5 !important;

	}

	.jobdec {
		height: 50px;
		overflow: hidden;
		text-overflow: ellipsis;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		line-clamp: 2;
		-webkit-box-orient: vertical;
	}
</style>




<div class="main-container container sc pb-0">



	<div class="col-12 cards bg-white py-3">

		<div class="main-heading bids_heading" style="margin-top:-3px">
			<h2>Job Details</h2>
			<div class="line-shape1 d-md-none" style="margin-top:-10px;">
				<img src="<?=base_url()?>Assets/images/Dashboard/line.svg" alt="">
			</div>
		</div>


		<div class=" mx-auto row">



			<div
				class="px-2 col-12  col-sm-12 joblist col-md-10 col-lg-11 col-xl-11 mx-auto align-self-center pt-2 pb-5 browse-section">
				<div class="row  view-group" id="products">


					<div class="lg-item col-md-12 col-sm-12 mx-auto col-lg-8 col-12 col-xs-12 grid-group-item1 box">

						<div class="job-item ptrl_2 mt-20">
							<div class="job-top-dt">
								<div class="job-left-dt">
									<!-- href i have to user profileid so user can go to the profile page -->
									<a href=""><img src="<?php echo base_url('Assets/images/profile/') . $job -> profile; ?>" alt="">
										<div class="job-ut-dts">
											<a href="javascript:void(0)">
												<h4><?= $job->firmName; ?></h4>
											</a>
											<span><i class="fas fa-map-marker-alt"></i><?= $job->officeAddress; ?>
											</span>
									</a>
									<p style="font-size: 14px;
																		margin-left: 13px;
																		color: #757575;
																		font-weight: 400;">Post Date : <?= $job->created_date; ?></p>

								</div>
							</div>
							<div class="job-right-dt">
								<div class="job-fp"><?= $job->jobtypeName; ?></div>
							</div>
						</div>
						<div class="job-des-dt">
							<p class="jobdec mb-1" style="font-weight:bold;color:black"><?= $job->jobpostName; ?></p>
							<p class="jobdec"><?= $job->jobdescription; ?></p>
							<div class="job-skills"><a href="javascript:void(0)"><?= $job->keyName; ?></a>
							</div>
						</div>
						<div class="job_dts">
							<h4>Requirements</h4>
							<ul class="p-0">
								<li>
									<div class="job_dt_1">
										<h6>Availability :</h6>
										<span><?= $job->jobtypeName; ?></span>
									</div>
								</li>
								<li>
									<div class="job_dt_1">
										<h6>Mobile No:</h6>
										<span><a style="color:#757575"
												href="javascript:void(0)"><?= $job->mobileNo; ?><a></span>
									</div>
								</li>
								<li>
									<div class="job_dt_1">
										<h6>Experience Level :</h6>
										<span><?= $job->experienceName; ?></span>
									</div>
								</li>

								<li>
									<div class="job_dt_1">
										<h6>Qualification :</h6>
										<span><?= $job->qualification; ?></span>
									</div>
								</li>


								<li>
								</li>
							</ul>
						</div>

					</div>

				</div>




			</div>
		</div>
	</div>



	<p class="bottomclick" onclick="history.back()"><i class="fas fa-reply"></i> &nbsp;Back</p>

</div>


</div>




</div>




</div>
</div>


</div>