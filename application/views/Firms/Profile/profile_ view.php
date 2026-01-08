<style>
  .img_blockp .newbtn img {
    border-radius: 50%;
    box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
    height: 100px;
    width: 100px;
  }

  .img-thumbnail {
    padding: 0.25rem;
    background-color: #fff;
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;
    max-width: 100%;
    height: auto;
  }

  .img_blockp .newbtn .bottom_right {
    position: absolute;
    bottom: 16px;
    right: -12px;
    color: #6c757d;
    font-size: 20px;
  }

  .choose {
    position: absolute;
    bottom: 27%;
    left: 48%;
    color: var(--commom_color);
    font-size: 20px;
    background: white;
    border-radius: 50%;
    height: 40px;
    width: 40px;
    line-height: 40px
  }

  .proinfo h3 {
    font-size: 18px;
    margin-bottom: 0px;
    font-family: 'Open Sans';
    font-weight: 600;
    font-family: 'Poppins';
    color: var(--common_color) !important;
  }

  .img_blockp .newbtn .bottom_right i {
    background: var(--common_color) !important;
  }

  .proinfo p {
    margin: 0;
    color: #676767;
    font-weight: 500;
    font-family: 'Poppins';
  }

  .card {
    border-radius: 3px;
  }

  .cinfo .name {
    font-size: 16px;
    margin-bottom: 0px;
    font-family: 'Open Sans';
    font-weight: 600;
    font-family: 'Poppins';
    color: #181818;
  }

  .cinfo p {
    margin: 0;
    color: #676767;
    font-weight: 500;
    font-family: 'Poppins';
  }

  .address p {
    margin: 0;
    color: #676767;
    font-weight: 500;
    font-family: 'Poppins';
  }

  .pen i:hover {
    color: var(--common_color) !important;
    cursor: pointer;
  }

  .pencil i:hover {
    color: var(--common_color) !important;
    cursor: pointer;

  }
</style>
<div class=" col-lg-7 main-container px-1 container-fluid sc">


  <form id="Form" method="post" enctype="multipart/form-data">
    <div class="col-12   card py-3 px-2">

      <div class="row">
        <div class="col-4 col-sm-4 col-md-6 col-lg-6  text-center">
          <div class="img_blockp">

            <label class="newbtn mt-0">
              <!-- <img class="col-12" src="<?=base_url();?>Assets/images/Profile.jpg" id="imgpreview" style=" cursor: pointer;">

            

              <input type="hidden" name="hiddenphoto" value=""> -->
              <img class="col-12" id="imgpreview" src="" alt="" style=" cursor: pointer;"/>
              <!-- <input type="file" id="AttachFile" name="AttachFile" /> -->

              <input type="hidden" name="cId" id="cId" value="<?= $user->Id; ?>">
              <div class="text-center">
                <input type="file" class="form-control d-none form-control-sm" id="AttachFile" name="profile"
                  onchange="loadProfile(event);">

                <div class="bottom_right"><i class="fas fa-camera"></i></div>

              </div>
            </label>
          </div>
        </div>



        <div class="col-8 col-sm-8 col-md-6 col-lg-6 proinfo px-2">
          <div class="d-flex justify-content-between">
            <h3 class="mb-2"><?= $user->firmName; ?></h3>
            <div><a href="<?=base_url();?>employee_controller/Profile_Edit/profile_Edit/<?= $user->Id; ?>" class="pen">
                <i class="fas fa-pencil-alt mx-2" style="color:#7d7d7d;"></i> </a></div>
          </div>
          <p> <i class="fas fa-phone-volume"></i> &nbsp;<a style="color: #181818;"
              href="javascript:void(0)"><?= $user->mobileNo; ?></a></p>

          <div class="d-flex gap-2">
            <div style="margin: 0;
    color: #676767;
    font-weight: 500;
    font-family: 'Poppins';"><i class="fas fa-envelope"></i></div>
            <div style="margin: 0;
    color: #676767;
    font-weight: 500;
    font-family: 'Poppins';width: 90%;"><a style="color: #181818;" href="javascript:void(0)"><?= $user->email; ?></a>
            </div>



          </div>
          <p><i class="fas fa-building"></i> &nbsp;<?= $user->ownerName; ?></p>
        </div>
      </div>

    </div>


    <div class="col-12 card py-3 mt-2 px-2">
      <!-- Comapnay Information -->
      <div class="col-12 d-flex justify-content-between proinfo px-2 py-1" style="border-bottom:1px solid #b5adad;">
        <h3><i class="fas fa-building"></i>&nbsp;Company Information</h3>
        <div>
          <p style="color: green;">Verified <i class="fas fa-certificate"></i></p>

        </div>

        <div> <a href="<?=base_url();?>employee_controller/Profile_Edit/profile_Edit/<?= $user->Id; ?>" class="pen"> <i
              class="fas fa-pencil-alt mx-2" style="color:#7d7d7d;"></i> </a></div>

      </div>



      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Company Name</p>
        <div class="col-6 name text-right"><?= $user->firmName; ?></div>

      </div>
      <!-- 
       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">CEO Name</p>
        <div class="col-6 name text-right">Mr Abhinandan Patil</div>
         
       </div> -->


      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Office Address</p>
        <div class="col-6 name text-right"><?= $user->officeAddress; ?> </div>

      </div>

      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Office Mobile No.</p>
        <div class="col-6 name text-right"><a style="color: #181818;"
            href="javascript:void(0)"><?= $user->officemobileNo; ?></a></div>

      </div>
      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Firm Type</p>
        <div class="col-6 name text-right"><?= $details->businesstypeName; ?></div>

      </div>

      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Firm Category</p>
        <div class="col-6 name text-right"><?= $details->businessName; ?></div>

      </div>

      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Website</p>
        <div class="col-6 name text-right"><a target="_blank" href="https://"><?= $details->website; ?></a></div>

      </div>


      <!-- <img src="Assets/img/loading.gif" alt="" id="loadershow" class=""  style="height: auto;
    position: absolute;
    bottom: 40%;
    right: 50%;
    border-radius: 50%;
    width: auto;
    display: block;"> -->


    </div>


    <!-- Personal Information -->
    <div class="col-12 card py-3 mt-2 px-2">
      <div class="col-12 d-flex justify-content-between proinfo px-2 py-1" style="border-bottom:1px solid #b5adad;">
        <h3><i class="fas fa-user"></i>&nbsp;Personal Information</h3>
        <div>
          <p style="color: green;">Verified <i class="fas fa-certificate"></i></p>

        </div>

        <div> <a href="<?=base_url();?>employee_controller/Profile_Edit/profile_Edit/<?= $user->Id; ?>" class="pen"> <i
              class="fas fa-pencil-alt mx-2" style="color:#7d7d7d;"></i> </a></div>

      </div>

      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Owner Name</p>
        <div class="col-6 name text-right"><?= $user->ownerName; ?></div>
      </div>
      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Birthdate</p>
        <div class="col-6 name text-right" id="showdate"><?= date('d-m-Y', strtotime($user->birthdate)); ?></div>
        <input type="hidden" id="birthdates" value="2001-12-21">


      </div>

      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Blood Group</p>
        <div class="col-6 name text-right"><?= $details->bloodgroup; ?></div>

      </div>

      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6"> Address</p>
        <div class="col-6 name text-right"><?= $user->residenceAddress; ?></div>

      </div>

      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6"> Mobile No.</p>
        <div class="col-6 name text-right"><a style="color: #181818;"
            href="javascript:void(0)"><?= $user->mobileNo; ?></a></div>

      </div>






    </div>


    <div class="col-12 card py-3 mt-2 px-2">

      <div class="col-12 d-flex justify-content-between proinfo px-2 " style="border-bottom:1px solid #b5adad;">
        <h3><i class="fas fa-street-view"></i>&nbsp;Firm Description</h3>
        <div><a href="<?=base_url();?>employee_controller/Profile_Edit/profile_Edit/<?= $user->Id; ?>" class="pen"> <i
              class="fas fa-pencil-alt mx-2" style="color:#7d7d7d;"></i> </a></div>
      </div>

      <div class="address py-1 px-2">
        <p class="col-12">
          <!-- <i class="fas fa-map-marker-alt"></i> -->
          <?= $user->farmdescription; ?> </p>


      </div>


    </div>



    <!-- *****second box******* -->
    <div class="col-12 card shadow proinfo mt-3">

      <div class="card-header d-flex justify-content-between py-2">
        <h3> <i class="fas fa-users-cog"></i>&nbsp; Services</h3>
        <div> <a id="btn_savee" name="btn_savee" href="javascript:void(0)" class="site-button px-2 py-1 "
            style="font-size:13px">Save</a></div>
      </div>

      <div class="card-body p-2">
        <div class="col-12">
          <div class="row">
            <div class="col-12 col-lg-12 col-xl-12 col-md-12 col-sm-12">
              <div class="form-group">
                <!-- <label class="label15">Address <span class="text-danger">*</span></label> -->
                <div class="smm_input5">
                  <textarea class="note-input" style="height:165px;" id="services"
                    name="services"> <?= $user->services; ?> </textarea>


                </div>

              </div>
            </div>




          </div>

        </div>
      </div>

    </div>


    <div class="loadershow" id="loadershow" style="display:none;   position:   fixed;
    z-index:    1000;
    top:        0;
    left:       0;
    height:     100%;
    width:      100%;
    background:  rgba( 255, 255, 255, .8 )
                <?=base_url('Assets/images/loader.svg ')?>
                50% 50% 
                no-repeat;
     opacity: 0.80; ">
    </div>

    <!-- *****second box******* -->
    <div class="col-12 card shadow proinfo mt-3">

      <div class="card-header d-flex justify-content-between py-2">
        <h3><i class="fas fa-id-card"></i>&nbsp; Brochure / Visiting Card</h3>
        <!-- <div>  <a  id="btn_save1" name="btn_save1"   href="javascript:void(0)" class="site-button px-2 py-1  " style="font-size:13px">Save</a></div> -->
      </div>

      <div class="card-body p-2">
        <div class="col-12">
          <div class="row">
            <div class="col-12 col-lg-12 col-md-12">

            <!-- <?php echo base_url('Assets/images/broch/') . $user->visitingCard; ?> -->
              <label class="w-100 ">
                <img class="col-12 col-lg-12 col-md-12" src="" id="imgpreview4" style=" cursor: pointer;
                                    height: 170px!important;
                                   width: 100%!important;border-radius:5px" alt="Image">

                <input type="hidden" name="hiddenphoto2" value="">


                <div class="text-center">
                  <input type="file" class="form-control d-none form-control-sm" id="AttachFile2" name="UserPhoto4"
                    onchange="loadFile(event);">

                  <div class="choose"><i class="fas fa-camera"></i></div>

                </div>
              </label>

            </div>

<!-- 
            <img src="Assets/img/loading.gif" alt="" id="loadershow" class=""  style="height: auto;
    position: absolute;
    bottom: 40%;
    right: 50%;
    border-radius: 50%;
    width: auto;
    display: block;">  -->

          </div>

        </div>
      </div>

    </div>


    <!-- *****second box******* -->
    <div class="col-12 card shadow proinfo mt-3 mb-3">






      <div class="card-header py-2" id="showpwd">
        <h3><i class="fas fa-key"></i>&nbsp; Change Password</h3>
      </div>

      <div class="card-body p-2" id="pwdBox" style="display: none;">
        <div class="col-12">
          <div class="row">
            <div class="col-12 col-lg-6 col-xl-6 col-md-8 mx-auto col-sm-12">


              <div class="form-group">


                <input type="text" name="password" id="password" placeholder="Enter New password" value="<?= $user->password; ?>"
                  class="website-input px-2" style="font-family: 'Poppins'; ">

                <div id="toggle_pwd" style="margin-top: 11px;" class="fa fa-fw fa-eye field-icon toggle-password"></div>

              </div>

              <a id="btn_save3" name="btn_save3" href="javascript:void(0)"
                class="site-button py-1 mt-3 text-center mx-auto col-3 col-lg-4 col-md-4 col-sm-4 d-block">Save</a>

            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
</main>
<script src="<?=base_url()?>Assets/js/CreateJs/sw.js"></script>



<!--  ******* Hide Show Password *********** -->


<script type="text/javascript">
  $(document).ready(function() {
    $("#showpwd").click(function() {
        $("#pwdBox").toggle();  
    });

    $("#toggle_pwd").click(function() {
        $(this).toggleClass("fa-eye fa-eye-slash");
        var type = $(this).hasClass("fa-eye-slash") ? "text" : "password";
        $("#password").attr("type", type);
    });
});


   
</script>

<!-- <script>
  $(document).ready(function () {
    var inputDate = $('#birthdates').val();

    var date = new Date(inputDate);

    // Extract the components (year, month, day)
    var year = date.getFullYear();
    var month = String(date.getMonth() + 1).padStart(2, '0'); // Adding 1 to month because it's zero-based
    var day = String(date.getDate()).padStart(2, '0');

    // Create the new date format (dd/mm/yyyy)
    var formattedDate = day + '-' + month + '-' + year;

    $('#showdate').text(formattedDate);



    $('#pwdBox').hide();

    $('#showpwd').click(function () {
      $('#pwdBox').slideToggle();

    })
  })
  // profile update code
  $('#loadershow').hide();
  $("#AttachFile").change(function () {
    saveperform();
  });

  function saveperform() {
    var input = document.getElementById("AttachFile");
    var toastMixin = Swal.mixin({
        toast: true,
        icon: 'success',
        title: 'General Title',
        animation: false,
        position: 'center',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    var file = input.files[0];
    if (file !== undefined) {
        var formData = new FormData();
        if (!!file.type.match(/image.*/)) {
            formData.append("image", file);

            $.ajax({
                url: base_path + "employee_controller/Profile/photoupdate", // This URL is now defined
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    $('#loadershow').show();
                },
                success: function (data) {
                    $('#loadershow').hide();
                    var response = JSON.parse(data);
                    
                    if (response.status === 'success') {
                        toastMixin.fire({
                            animation: true,
                            title: 'Photo updated successfully'
                        });

                        // Update the preview image
                        $('#imgpreview').attr('src', base_path + 'uploads/profile_photos/' + response.photo);
                    } else {
                        toastMixin.fire({
                            title: response.message,
                            icon: 'error'
                        });
                    }
                }
            });
        } else {
            toastMixin.fire({
                title: 'Allow only JPG or PNG format',
                icon: 'error'
            });
        }
    } else {
        // alert('Please select a photo!');
    }
}

// Function to fetch and display the profile photo on page load
function getprofilephoto() {
    $.ajax({
        url: base_path + "employee_controller/Profile/get_profile_photo",
        method: "POST",
        dataType: 'json',
        success: function (res) {
            if (res.status === 'success') {
                let image = res.profile;
                $('#imgpreview').attr('src', base_path + "Assets\images" + image);
            }
        }
    });
}

  // for visting card
  $('#loadershow').hide();
  $("#AttachFile2").change(function () {
    saveperform2();
  });

  function saveperform2() {
    var input = document.getElementById("AttachFile2");

    var toastMixin = Swal.mixin({
      toast: true,
      icon: 'success',
      title: 'General Title',
      animation: false,
      position: 'center',
      showConfirmButton: false,
      timer: 3000,
      timerProgressBar: true,
      didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
      }
    });
    //  alert(input);
    file = input.files[0];
    if (file != undefined) {
      formData = new FormData();
      if (!!file.type.match(/image.*/)) {
        formData.append("image", file);
        $.ajax({
          url: base_path + "Profile/visitphotoupdate",
          type: "POST",
          data: formData,
          processData: false,
          contentType: false,
          beforeSend: function () {
            $('#loadershow').show();
          },
          success: function (data) {
            $('#loadershow').hide();

            console.log(data)
            toastMixin.fire({
              animation: true,
              title: 'Photo update Successfully'
            });

          }
        });
      } else {
        // alert('Not a valid image!');
        toastMixin.fire({
          title: 'Allow Image only jpg ,png, formate',
          icon: 'error'
        });
      }
    }
    // else{
    //   alert('Input something!');
    // }
  }
</script>
 -->






<!-- ******************  profile show image********** -->


<script>
  //upading password
    var base_path = "<?php echo base_url();?>";
    var a = false;
    $(document).ready(function () {
        $("#btn_save3").click(function () {
            if (a == false) {
                saveperform3();
            }
        });
    });

    function saveperform3() {
        var password = $('#password').val();
        
        console.log(password);
        
        
            a = true;

            var form = $("#Form").closest("form");
            var formData = new FormData(form[0]);

            $.ajax({
                url: base_path + "employee_controller/Profile_Edit/update_password",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    $('#btn_save3').prop('disabled', true);
                    $('#btn_save3').html(
                    '<i class="fa fa-spinner " style="padding-right:2%;"></i> Loading');
                },
                success: function (data) {
                    $("#Form").trigger("reset");
                    $('#btn_save3').html('<i class="fa fa-check-circle" style="color: #FFF;"></i> Save');
                    $('#btn_save3').prop('disabled', false);

                    Swal.fire({
                        title: 'Password updated Successfully',
                        icon: 'success'
                    });

                    window.location.href = base_path + "employee_controller/Profile/profile";
                  }
            });
        }
    
</script>







<script>
    var base_path = "<?php echo base_url(); ?>";
    $('#loadershow').hide();

    $("#AttachFile").change(function () {
        saveperform();
    });

    function saveperform() {
        var input = document.getElementById("AttachFile");
        var toastMixin = Swal.mixin({
            toast: true,
            icon: 'success',
            title: 'General Title',
            animation: false,
            position: 'center',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        var file = input.files[0];
        if (file !== undefined) {
            var formData = new FormData();
            if (!!file.type.match(/image.*/)) {
                formData.append("image", file);

                $.ajax({
                    url: base_path + "employee_controller/Profile/photoupdate", 
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function () {
                        $('#loadershow').show();
                    },
                    success: function (data) {
                        $('#loadershow').hide();
                        var response = JSON.parse(data);
                        
                        if (response.status === 'success') {
                            toastMixin.fire({
                                animation: true,
                                title: 'Photo updated successfully'
                            });

                            // Update the preview image
                            $('#imgpreview').attr('src', base_path + 'Assets/images/profile/' + response.photo);
                        } else {
                            toastMixin.fire({
                                title: response.message,
                                icon: 'error'
                            });
                        }
                    }
                });
            } else {
                toastMixin.fire({
                    title: 'Allow only JPG or PNG format',
                    icon: 'error'
                });
            }
        } else {
            toastMixin.fire({
                title: 'Please select a photo!',
                icon: 'error'
            });
        }
    }

    // Fetch and display the profile photo on page load
    function getprofilephoto() {
        $.ajax({
            url: base_path + "employee_controller/Profile/get_profile_photo",
            method: "POST",
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    let image = res.profile;
                    $('#imgpreview').attr('src', base_path + "Assets/images/profile/" + image);
                }
            }
        });
    }

    // Call the function on page load to display the profile photo
    $(document).ready(function() {
        getprofilephoto();
    });
</script>


<!-- for visiting card -->
<script>
    var base_path = "<?php echo base_url(); ?>";
    $('#loadershow').hide();

    $("#AttachFile2").change(function () {
        saveperform1();
    });

    function saveperform1() {
        var input = document.getElementById("AttachFile2");
        var toastMixin = Swal.mixin({
            toast: true,
            icon: 'success',
            title: 'General Title',
            animation: false,
            position: 'center',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        var file = input.files[0];
        if (file !== undefined) {
            var formData = new FormData();
            if (!!file.type.match(/image.*/)) {
                formData.append("image", file);

                $.ajax({
                    url: base_path + "employee_controller/Profile/brochupdate", 
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function () {
                        $('#loadershow').show();
                    },
                    success: function (data) {
                        $('#loadershow').hide();
                        var response = JSON.parse(data);
                        
                        if (response.status === 'success') {
                            toastMixin.fire({
                                animation: true,
                                title: 'visiting card updated successfully'
                            });
                            

                            // Update the preview image
                            $('#imgpreview4').attr('src', base_path + 'Assets/images/broch/' + response.photo);
                        } else {
                            toastMixin.fire({
                                title: response.message,
                                icon: 'error'
                            });
                           
                        }
                    }
                });
            } else {
                toastMixin.fire({
                    title: 'Allow only JPG or PNG format',
                    icon: 'error'
                });
            }
        } else {
            toastMixin.fire({
                title: 'Please select a photo!',
                icon: 'error'
            });
        }
    }

    function getbroch1() {
        $.ajax({
            url: base_path + "employee_controller/Profile/get_broch1",
            method: "POST",
            dataType: 'json',
            success: function (res) {
                if (res.status === 'success') {
                    let image = res.visitingCard;
                    $('#imgpreview4').attr('src', base_path + "Assets/images/broch/" + image);
                }
            }
        });
        
    }

    $(document).ready(function() {
        getbroch1();
    });
</script>
<script>
    var base_path = "<?php echo base_url();?>";
    var a = false;
    $(document).ready(function () {
        $("#btn_savee").click(function () {
            if (a == false) {
                saveperform_new();
            }
        });
    });

    function saveperform_new() {
        var services = $('#services').val();
        

        // Remove or comment out the validation checks
        // var toastMixin = Swal.mixin({
        //   toast: true,
        //   icon: 'success',
        //   title: 'General Title',
        //   animation: false,
        //   position: 'center',
        //   showConfirmButton: false,
        //   timer: 3000,
        //   timerProgressBar: true,
        //   didOpen: (toast) => {
        //     toast.addEventListener('mouseenter', Swal.stopTimer)
        //     toast.addEventListener('mouseleave', Swal.resumeTimer)
        //   }
        // });

        // Uncomment and simplify validation for testing
        // if (officeAddress == "" || residenceAddress == "" || state == "" || district == "" || taluka == "" || village == "" || pinCode == "" || ownerName == "" || firmType == "" || firmCategory == "" || farmdescription == "") {
        //   toastMixin.fire({
        //     title: 'Please fill all required fields',
        //     icon: 'error'
        //   });
        //   return false;
        // }

        
            a = true;

            var form = $("#Form").closest("form");
            var formData = new FormData(form[0]);

            $.ajax({
                url: base_path + "employee_controller/Profile_Edit/update_services",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    $('#btn_savee').prop('disabled', true);
                    $('#btn_savee').html(
                    '<i class="fa fa-spinner " style="padding-right:2%;"></i> Loading');
                },
                success: function (data) {
                    $("#Form").trigger("reset");
                    $('#btn_savee').html('<i class="fa fa-check-circle" style="color: #FFF;"></i> Save');
                    $('#btn_savee').prop('disabled', false);

                    Swal.fire({
                        title: 'Data updated Successfully',
                        icon: 'success'
                    });
                    setTimeout(function() {
                window.location.href = base_path + "employee_controller/Profile/profile";
                 }, 1000);
                  }
            });
        }
    
</script>