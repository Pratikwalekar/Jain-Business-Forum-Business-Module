<link href="https://cdn.datatables.net/2.1.5/css/dataTables.dataTables.min.css" rel="stylesheet">

<script src="https://cdn.datatables.net/2.1.5/js/dataTables.min.js"></script>


<div class="main-container px-1 container sc">



    <div class="col-12 col-md-11 col-lg-8 mx-auto bg-white py-3">

        <div class="main-heading bids_heading" style="margin-top:-3px">
            <h2>Job List</h2>
            <div class="line-shape1 d-md-none" style="margin-top:-10px;">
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
                                    <th scope="col" ></th>
										  
										</tr>
										</thead>
                            <tbody>
                             
                                <?php 
                               
                                foreach ($job as $material): ?>

                                        <td>
                                        <input type="hidden" name="jobId" value="<?= $material->Id; ?>">
                                        <div
                                            class="lg-item col-md-12 col-sm-12 col-lg-12 mx-auto col-12 grid-group-item1">
                                            <div class="job-item" style="margin-top:10px">
                                                <div class="job-top-dt p-1">
                                                    <div class="job-left-dt ">
                                                        <a
                                                            href=""><img
                                                            src="<?php echo base_url('Assets/images/profile/') . $material -> profile; ?>"
                                                                src="<?=base_url()?>Assets/images/Dashboard/logo1.png"
                                                                alt="">
                                                        </a>
                                                        <!-- in two href i have to add jobpostId i have to pass that id and send user to profile page -->
                                                        <div class="job-ut-dts" style="text-align:left"><a
                                                                href="">
                                                                <h4>
                                                                    <?= $material->	jobpostName; ?>
                                                                </h4>
                                                                <h4>
                                                                    <?= $material->firmName; ?>
                                                                </h4>
                                                                <span><i class="fas fa-map-marker-alt"></i>
                                                                    <?= $material->officeAddress; ?>
                                                                </span>
                                                                <p style="font-size: 14px;
																		margin-left: 13px;
																		color: #757575;
																		font-weight: 400;">Post Date :
                                                                    <?= $material->created_date; ?>
                                                                </p>

                                                            </a>

                                                            <p class="mt-2" style="height: 50px;
															overflow: hidden;
															text-overflow: ellipsis;
															display: -webkit-box;
															-webkit-line-clamp: 2;
															line-clamp: 2;
															-webkit-box-orient: vertical;"><span>
                                                                    <?= $material->jobdescription	; ?>
                                                                </span></p>

                                                            <div class="d-flex gap-3">
                                                                <div><a href="javascript:void(0)">
                                                                        <?= $material->mobileNo	; ?>
                                                                    </a></div>

                                                                <div class="job-fp" style="background:#FF9800;">
                                                                    <?= $material->jobtypeName	; ?>
                                                                </div>

                                                            </div>


                                                            <div class="job-skills">



                                                                <a href="javascript:void(0)">
                                                                    <?= $material->qualification	; ?>
                                                                </a>
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="job-right-dt">
                                                        <div class="job-fp"><a
                                                                href="<?=base_url()?>employee_controller/job_list/job_list_view/<?= $material->jobpostId; ?>"
                                                                class="text-white">View </a></div>

                                                    </div>

                                                </div>


                                            </div>
                                        </div>
                                    </td>
                                    </tr>
                                    <?php endforeach; ?>
                            </tbody>
                            
                           
                        </table>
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

<script>
    //index page code
    $(document).ready(function () {
        $('.slider_content').slick({
            dots: true,
            autoplay: true,
            arrows: false,
        });

    });
</script>
<script src="<?php echo base_url(); ?>web_resources/dist/js/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>

<script>
	$(document).ready(function() {
   

    $('#example').dataTable( {} );
 
    
    } );
   

</script>
