<div class="main-container container sc">



    <div class="col-12 cards bg-white py-3">

        <h2>Material Details</h2>
        <div class="line-shape1 d-md-none" style="margin-top:-10px;">
            <img src="<?=base_url()?>Assets/images/Dashboard/line.svg" alt="">
        </div>
    </div>


    <div class=" mx-auto row">


        <!-- <div class="col-4 text-center col-md-2 mt-0 pt-0">
               <a href="javascript:void(0)" type="button" id="btn_save"  style="padding: 6px 20px" class="site-button">Search</a>
                   </div>
               </div> -->

        <div
            class="px-2 col-12  col-sm-12 joblist col-md-10 col-lg-11 col-xl-11 mx-auto align-self-center pt-2 pb-5 browse-section">
            <div class="row  view-group" id="products">


                <div class="col-lg-9 col-md-8">

                    <div class="job-item ptrl_2 mt-20">
                        <div class="job-top-dt">
                            <div class="job-left-dt"> <a
                                    href="<?=base_url()?>employee_controller/Employee_list/employee_profile/<?= $material->Id; ?>"><img
                                    src="<?php echo base_url('Assets/images/profile/') . $material -> profile; ?>" alt="">

                                    <div class="job-ut-dts">

                                        <h4> <?= $material->firmName; ?></h4>


                                        <span><i
                                                class="fas fa-map-marker-alt"></i><?= $material->officeAddress; ?></span>
                                </a>
                                <p style="font-size: 14px;
										margin-left: 13px;
																		color: #757575;
																		font-weight: 400;">Post Date : <?= date('d-m-Y', strtotime($material->date)); ?></p>
                            </div>
                        </div>
                        <div class="job-right-dt">

                        </div>
                    </div>
                    <div class="job-des-dt pb-0">

                        <p class="jobdec mb-1" style="height: 83px;
									overflow: hidden;
									text-overflow: ellipsis;
									display: -webkit-box;
									-webkit-line-clamp: 3;
									line-clamp: 2;
									-webkit-box-orient: vertical;"><?= $material->materialdescription; ?></p>

                    </div>
                    <div class="job_dts">

                        <ul class="p-0">
                            <li>
                                <div class="job_dt_1">
                                    <h6>Mobile No :</h6>
                                    <span><a style="color:#757575"
                                            href="javascript:void(0)"><?= $material->mobileNo; ?></a></span>
                                </div>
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




<!-- <img src="Assets/img/loader.svg" alt="" id="loadershow" class="shadow bg-white"  style="position:absolute;top:65%;right:47%;bottom:0;border-radius:50%"> -->



</div>




</div>
</div>


</div>
<!-- main page content ends -->


</main>
</div>