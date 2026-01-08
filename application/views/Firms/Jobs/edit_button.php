<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">











<!-- Begin page content -->
<main class="container-fluid pt-1 pb-0 " style="">
    <div class="col-12 col-sm-10 deskcard col-md-12 col-lg-11 col-xl-11 mx-auto align-self-center py-4 browse-section"
        style="">




        <form id="Form" action="<?php echo base_url('Add_job/updateJob'); ?>" method="post"
            enctype="multipart/form-data">


            <div class="main-heading bids_heading">
                <h2>Modify Job Post</h2>
                <div class="line-shape1 d-md-none">
                    <img src="<?=base_url()?>Assets/images/Dashboard/line.svg" alt="">
                </div>
            </div>

            <input type="hidden" name="jobpostId" id="jobpostId" value='<?php echo $job_details->jobpostId; ?>'>

            <div class="row">
                <div class="col-md-6 col-lg-4 col-sm-12 col-12 deskrow">
                    <div class="form-group">
                        <label class="label15">Job Name <span class="text-danger">*</span></label>
                        <input type="text" name="jobpostName" id="jobpostName" class="job-input"
                            value='<?php echo $job_details->jobpostName; ?>'>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-12 col-sm-12">
                    <div class="form-group">
                        <label class="label15">Job Description <span class="text-danger">*</span></label>
                        <textarea class="note-input" id="jobdescription"
                            name="jobdescription"><?php echo $job_details->jobdescription; ?> </textarea>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="requires">
                        What are the job requirements
                    </div>
                </div>


                <div class="col-12 col-sm-6 col-md-4  col-lg-2">
                    <div class="form-group">
                        <label class="label15">Mobile Number <span class="text-danger">*</span> </label>
                        <input type="number" onKeyPress="if(this.value.length==10) return false;" id="mobileNo"
                            name="mobileNo" class="job-input" value='<?php echo $job_details->mobileNo; ?>'>
                    </div>
                </div>


                <div class="col-12 col-sm-6 col-md-4  col-lg-2">
                    <div class="form-group">
                        <label for="">job Type</label>
                        <select class="form-control" name="jobtype" id="jobtype">
                            <option value="<?php echo $get->jobtypeId; ?>"><?php echo $get->jobtypeName; ?> </option>


                            <?php
                                            
                                            foreach($jobtype as $value)
                                            {
                                                 
                                                                
                                                echo '<option value="'.$value->jobtypeId.'" '.$selected.'>'.$value->jobtypeName.'</option>';
                                            } 
                                         
                                             ?>
                        </select>
                    </div>
                </div>


                <!-- <div class="col-md-6 col-lg-4 col-12 col-sm-12">
											<div class="form-group">
												<label class="label15">Job Category <span class="text-danger">*</span></label>
                                                <textarea class="note-input" id="jobcategory" name="jobcategory" > </textarea>
											</div>
										</div> -->
                <!-- <div class="col-12 col-sm-6 col-md-4  col-lg-2">
										<div class="form-group">
											<label class="label15">Job Category <span class="text-danger">*</span>  </label>
											<div  class="ui fluid  search selection dropdown skills-search ">

												<input name="jobcategory" id="jobcategory"  type="hidden" value=''>

												<i class="dropdown icon"></i>

												<input  class="search" autocomplete="off" tabindex="0">
                                                <span class="sizer"></span>
                                                <span class="sizer" style=""></span>

                                                <div class="default text">Job Category</div>
												<div class="menu transition hidden" tabindex="-1">
                                                       
	
                                            <div class="item"  data-value="1" >UX Designer</div><div class="item"  data-value="2" >UI Designer</div><div class="item"  data-value="3" >Web development</div><div class="item"  data-value="4" >Web Developer</div>												</div>
											</div>
										</div>
									</div> -->


                <div class="col-12 col-sm-6 col-md-4  col-lg-2">
                    <div class="form-group">
                        <label for="">Experience Level</label>
                        <select class="form-control" name="experiencelevel" id="experiencelevel">

                            <option value="<?php echo $get->experienceId; ?>"><?php echo $get->experienceName; ?></option>


                            <?php 
                                             foreach($experience as $value)
                                             {
                                                    
                                                                     
                                                     echo '<option value="'.$value->experienceId.'" '.$selected.'>'.$value->experienceName.'</option>';
                                         }
                                            ?>

                        </select>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-4  col-lg-2">
                    <div class="form-group">
                        <label class="label15">Salary Min <span class="text-danger">*</span></label>
                        <div class="smm_input">
                            <input type="number" class="job-input" name="salaryMin" id="salaryMin"
                                value='<?php echo $job_details->salaryMin; ?>'>
                            <div class="mix_max">₹</div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-4  col-lg-2">
                    <div class="form-group">
                        <label class="label15">Salary Max <span class="text-danger">*</span></label>
                        <div class="smm_input">
                            <input type="number" name="salaryMax" id="salaryMax" class="job-input"
                                value='<?php echo $job_details->salaryMax; ?>'>
                            <div class="mix_max">₹</div>
                        </div>
                    </div>
                </div>


                <div class="col-12 col-sm-6 col-md-4  col-lg-2">
                    <div class="form-group">
                        <label class="label15">Location <span class="text-danger">*</span></label>
                        <div class="smm_input">
                            <input type="text" name="location" id="location" class="job-input" placeholder="Location"
                                value='<?php echo $job_details->location; ?>'>
                            <div class="loc_icon"><i class="fas fa-map-marker-alt"></i></div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-md-4  col-lg-2">
                    <div class="form-group">
                        <label class="label15">Qualification <span class="text-danger">*</span></label>
                        <div class="smm_input">
                            <input type="text" name="qualification" id="qualification" class="job-input"
                                value='<?php echo $job_details->qualification; ?>'>

                        </div>
                    </div>
                </div>

                <!-- <div class="col-12 col-sm-6 col-md-4  col-lg-2">
										<div class="form-group">
											<label class="label15">Qualification <span class="text-danger">*</span>  </label>
											<div  class="ui fluid  search selection dropdown skills-search " >

												<input name="qualification" id="qualification"  type="hidden" value=''>

												<i class="dropdown icon"></i>

												<input  class="search" autocomplete="off" tabindex="0">
                                                <span class="sizer"></span>
                                                <span class="sizer" style=""></span>

                                                <div class="default text">Qualification</div>
												<div class="menu transition hidden" tabindex="-1">
                                                        <div class="item"  data-value="1" >BTech</div><div class="item"  data-value="2" >BSc</div><div class="item"  data-value="3" >Any Bachlor Degree</div><div class="item"  data-value="4" >Any Master Degree</div><div class="item"  data-value="5" >MTech</div>	
													
												</div>
											</div>
										</div>
									</div> -->


                <!-- <div class="col-12 col-sm-6 col-md-4  col-lg-2">
										<div class="form-group">
											<label class="label15">Skills <span class="text-danger">*</span>  </label>
											<div  class="ui fluid multiple  search selection dropdown skills-search" id="semantic-dropdown2">

												<input name="skills[]" id="skills"  type="hidden" value=''>

												<i class="dropdown icon"></i>

												<input  class="search" autocomplete="off" tabindex="0">
                                                <span class="sizer"></span>
                                                <span class="sizer" style=""></span>

                                                <div class="default text" value="x">Skills</div>
												<div class="menu transition hidden uiskills" id="skillf" tabindex="1">


                                                    <div class="item" id="dataskill" data-value="1" >Temwork skills</div><div class="item" id="dataskill" data-value="2" ></div><div class="item" id="dataskill" data-value="3" ></div><div class="item" id="dataskill" data-value="4" ></div><div class="item" id="dataskill" data-value="5" >sdsfsdsd</div><div class="item" id="dataskill" data-value="6" >dadsa</div><div class="item" id="dataskill" data-value="7" ></div><div class="item" id="dataskill" data-value="8" >jghj</div>	
													
												</div>
											</div>
										</div>
									</div> -->
                                    <div class="col-12 col-sm-6 col-md-4  col-lg-2">
                    <div class="form-group">
                        <label for="">Skills</label>
                        <select class="form-control" name="skills" id="skills">

                            <option value="0">-Select-</option>
                           

                            <?php 
                                foreach($keyskill as $value)
                                        {
                                               
                                                                
                                                echo '<option value="'.$value->keyId.'" '.$selected.'>'.$value->keyName.'</option>';
                                    }
                                ?>

                        </select>
                    </div>
                </div>




                <!--                                  
                                        <div class="col-12 col-sm-6 col-md-4  col-lg-2">
										<div class="form-group">
											<label class="label15">Upload File </label>
                                            <label class="filelabel d-flex justify-content-center gap-3">
                                                <div><i class="fas fa-upload"></i></div>
                                                </i>
                                                <div class="title">
                                                     
                                                Upload File                                            </div>
                                            
                                                <input class="FileUpload1" id="FileInput" name="uploadfile" type="file" value=''/>
                                                
                                                <input type="hidden" name="hidden_fileinput" id="hidden_fileinput" value=""> 
                                            </label>
										</div> -->

                <!-- <img src="Assets/img/loading.gif" alt="" id="loadershow" class=""  style="height: auto;
    position: absolute;
    bottom: -20px;
    right: 50%;
    border-radius: 50%;
    width: auto;
    display: block;"> -->
            </div>



            <div class="loadershow" id="loadershow" style="display:none;   position:   fixed;
    z-index:    1000;
    top:        0;
    left:       0;
    height:     100%;
    width:      100%;
    background:  rgba( 255, 255, 255, .8 )
                <?=base_url()?>Assets/images/Dashboard/line.svg
                50% 50% 
                no-repeat;
     opacity: 0.80; ">
            </div>


            <div class="col-12 col-sm-6 col-md-4  col-lg-2" id="checkradio">
                <div class="form-group">

                    <div class="ui form ">
                        <div class="grouped fields d-flex gap-4">
                            <div class="field fltr-radio">
                                <div class="ui radio checkbox">
                                    <input type="radio" name="status" id="status" value="1" tabindex="0" class="hidden"
                                        checked>
                                    <label>Active</label>
                                </div>
                                <!-- checked="checked" -->
                            </div>
                            <div class="field">
                                <div class="ui radio checkbox">
                                    <input type="radio" value="2" name="status" id="status1" tabindex="0"
                                        class="hidden">
                                    <label>Deactive</label>
                                </div>
                            </div>

                        </div>
                    </div>




                </div>

            </div>

            <h1 id="titleName" class="text-danger"> </h1>


            <div class="modal fade" id="preview">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius:10px!important;">


                        <div class="modal-header">
                            <h4 class="modal-title font-weight-bold">Job Details</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <!--  -->
                        <div class="modal-body">
                            <div class="container-fluid ">


                                <div
                                    class="col-12 col-sm-12 joblist col-md-12 col-lg-12 col-xl-12 mx-auto  lg-item col-lg-12 px-1  grid-group-item1">
                                    <div class="job-item ">
                                        <div class="job-top-dt">
                                            <div class="job-left-dt">


                                                <img src="" alt="">
                                                <div class="job-ut-dts">


                                                    <a href="#">
                                                        <h4>HDFC LIFE INSURANCE CO LTD</h4>
                                                    </a>
                                                    <span id="address"><i class="fas fa-map-marker-alt"> </i>HDFC Life ,
                                                        2nd floor, Shiv Pavilion,
                                                        Ram Mandir Chowk,
                                                        Sangli </span>

                                                </div>
                                            </div>
                                            <div class="job-right-dt">
                                                <div class="job-fp" id="hellp"></div>
                                            </div>
                                        </div>
                                        <div class="job-des-dt">
                                            <h4 id="postname"></h4>
                                            <p id="description"></p>
                                            <div class="job-skills" id="jobskills">

                                            </div>
                                        </div>
                                        <div class="job-buttons">
                                            <ul class="link-btn mb-0 p-0">
                                                <p><a href="#" class="link-j1" title="Apply Now"><i
                                                            class="fas fa-phone-alt"></i> &nbsp;&nbsp;<span
                                                            id="mobileno"></span></a></p>


                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <!-- </div> -->
                            </div>
                        </div>
                        <!-- </div> -->
                    </div>
                </div>
            </div>
    </div>
    </form>

    <!-- <p class="bottomclick" onclick="history.back()"><i class="fas fa-reply"></i> &nbsp;Back</p> -->
    <!-- <input id="hellp" type="text"> -->


    <p data-bs-toggle="modal" data-bs-target="#preview" id="jobboxdetail" class="label15 text-end mt-2 d-none  mr-5"
        style="color:var(--common_color); cursor:pointer;   font-size: 16px;"><i class="fas fa-eye"></i>&nbsp; <b>Job
            Details</b> </p>



    <div class="col-11 col-sm-11 col-md-6 col-lg-3 mt-auto mx-auto py-4">
        <div class="row ">
            <div class="col-8 mx-auto d-grid">
                <a href="javascript:void(0)" id="btn_save" type="button" class="site-button">Post</a>

            </div>
        </div>
    </div>
    <div class="pt-3 pb-2 px-3 text-center"><a href="<?=base_url();?>employee_controller/Job_details/job_details"
            class="bottomclick mb-0"><i class="fas fa-reply"></i> &nbsp;<span class="bgback">Back</span></a></div>

    </div>

</main>






<script src="<?php echo base_url();?>Assets/js/jquery.min.js"></script>

<script src="<?php echo base_url();?>Assets/js/CreateJs/semantic.js"></script>
<script src="<?php echo base_url();?>Assets/js/CreateJs/sw.js"></script>


<script>
    var skills = '';
    // alert(skills);
    $('#checkradio').hide();
    var jobpostId = $('#jobpostId').val();
    // alert(jobpostId);
    if (jobpostId > 0) {
        $('#checkradio').show();
    }
    if (skills == "") {
        $('#skills').val(1).trigger('change');
    }
</script>

<script>
    $('.ui.dropdown')
        .dropdown();

    $('.ui.checkbox')
        .checkbox();
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $('#loadershow').hide();
    $("#FileInput").on('change', function (e) {
        $('#loadershow').show();

        setTimeout(() => {
            $('#loadershow').hide();
        }, "1000");
        var labelVal = $(".title").text();
        var oldfileName = $(this).val();
        fileName = e.target.value.split('\\').pop();
        if (oldfileName == fileName) {
            return false;
        }
        var extension = fileName.split('.').pop();
        if ($.inArray(extension, ['jpg', 'jpeg', 'png']) >= 0) {
            setTimeout(() => {
                $('#loadershow').hide();
            }, "1000");
            $(".filelabel i, .filelabel .title").css({
                'color': '#2d53fe'
            });
            $(".filelabel").css({
                'border': ' 1px solid #2d53fe'
            });
        } else if (extension == 'pdf') {
            setTimeout(() => {
                $('#loadershow').hide();
            }, "1000");
            $(".filelabel i, .filelabel .title").css({
                'color': '#2d53fe'
            });
            $(".filelabel").css({
                'border': ' 2px solid #2d53fe'
            });

        } else if (extension !== 'jpg' || extension !== 'jpeg' || extension !== 'png' || extension !== 'pdf') {
            setTimeout(() => {
                $('#loadershow').hide();
            }, "1000");


            $(".filelabel i, .filelabel .title").css({
                'color': 'red'
            });
            $(".filelabel").css({
                'border': ' 1px solid red'
            });
        } else {
            $(".filelabel i, .filelabel .title").css({
                'color': 'black'
            });
            $(".filelabel").css({
                'border': ' 1px solid black'
            });
        }

        if (fileName) {
            if (fileName.length > 10) {
                $(".filelabel .title").text(fileName.slice(0, 4) + '...' + extension);
            } else {
                $(".filelabel .title").text(fileName);
            }
        } else {
            $(".filelabel .title").text(labelVal);
        }
    });



    $(document).ready(function () {
        $('#semantic-dropdown').dropdown();

        $('#semantic-dropdown').on('change', function () {

            var selectedValue = $(this).find('.text').text();

            console.log("Selected value: " + selectedValue);


            var dropdown = $('#hellp').text(selectedValue);
            // alert(dropdown); 
        });





        $('#semantic-dropdown2').dropdown();

        $('#semantic-dropdown2').on('change', function () {

            // var jobpName= $('#skillf').val();

            var selectedValue2 = $(this).find('.text').text();
            //   alert(selectedValue2);
            // console.log("Selected value:" + selectedValue2);


            //    var dropdown= $('#jobskills').text(selectedValue2);
            // alert(dropdown); 
        });


        $("#jobboxdetail").click(function () {
            // alert(selectedValue);

            var jobpName = $('#jobpostName').val();
            var jobdes = $('#jobdescription').val();
            var mobileno = $('#mobileNo').val();
            $('#postname').text(jobpName);
            $('#description').text(jobdes);
            $('#mobileno').text(mobileno);

        });



        if (jobpostId > 0) {

            // alert(jobpostId);

            // var status="";
            // // alert(status);
            // if(status==1){
            //   // alert("hello");
            //   document.getElementById("status").checked = true;
            // }
            // else {
            //  document.getElementById("status1").checked = true;

            // }
        }
    });
</script>
<script>
    var base_path = "<?php echo base_url();?>";
    var jobpostId = $('#jobpostId').val();
    if (jobpostId > 0) {
        $('#checkradio').show();
    }

    // Ensure the correct radio button is selected on load
    var status = $("input[name='status']:checked").val();
    if (status == "1") {
        $("#status").prop("checked", true);
    } else if (status == "2") {
        $("#status1").prop("checked", true);
    }

    var a = false;

    $(document).ready(function () {
        $("#btn_save").click(function () {
            // if (!a) {
            saveperform();
            // }
        });
    });

    function saveperform() {
        var jobpostId = $('#jobpostId').val();
        var FullName = $('#jobpostName').val();
        var mobileNo = $("#mobileNo").val();
        var jobdescription = $("#jobdescription").val();

        var jobtype = $("#jobtype").val();
        var experiencelevel = $('#experiencelevel').val();
        var salaryMin = $('#salaryMin').val();
        var salaryMax = $('#salaryMax').val();
        var location = $('#location').val();
        var qualification = $('#qualification').val();
        var skills = $('#skills').val();

        var status = $("input[name='status']:checked").val();
        // var uploadfile = $('#uploadfile').val();


        // Debugging to check the captured values
        console.log({
            jobpostId,
            FullName,
            mobileNo,
            jobdescription,
            jobtype,
            experiencelevel,
            salaryMin,
            salaryMax,
            location,
            qualification,
            skills,
            status
        });


        // Check if any of the required fields are empty or haven't been selected
        // if (jobpostId  === "" ||FullName === "" || jobdescription === "" ||jobtype=="0" || experiencelevel === "0" || salaryMin === "" || salaryMax === "0" || location === "" || qualification === "") {
        //     Swal.fire(
        //         'Opps!',
        //         'Please Enter Required Fields!',
        //         'error'
        //     );
        // } else {
        a = true;
        var form = $("#Form");
        var formData = new FormData(form[0]);
        var url = jobpostId > 0 ? base_path + "employee_controller/Add_job/update_job" : base_path +
            "employee_controller/Add_job/insertJob";
        $.ajax({
            url: url,
            type: "POST",
            // data: $('#Form').serialize(),
            data: {
                jobpostId: jobpostId,
                jobpostName: FullName,
                mobileNo: mobileNo,
                jobdescription: jobdescription,
                jobtype: jobtype,
                experiencelevel: experiencelevel,
                salaryMin: salaryMin,
                salaryMax: salaryMax,
                location: location,
                qualification: qualification,
                skills: skills,
                status: status,
            },
            beforeSend: function () {
                $('#btn_save').prop('disabled', true);
                $('#btn_save').html('Loading');
            },
            success: function (data) {
                $('#btn_save').prop('disabled', false);
                $('#btn_save').html('Save');
                $("#Form").trigger("reset");

                Swal.fire(
                    'Good job!',
                    'Data Updated Successfully!',
                    'success'
                );



                window.location.href = base_path + "employee_controller/Job_details/job_details"

                a = false;
            },
            error: function (xhr, textStatus, errorThrown) {
                // Handle errors here
                console.error("Error:", errorThrown);
                Swal.fire(
                    'Error!',
                    'An error occurred during submission. Please try again.',
                    'error'
                );
            }
        });
    }
    // }
</script>