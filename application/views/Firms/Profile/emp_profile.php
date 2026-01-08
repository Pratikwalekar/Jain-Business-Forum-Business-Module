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
      <div class="col-4 col-sm-4 col-md-6 col-lg-6 text-center">
    <div class="img_blockp">
        <label class="newbtn mt-0">
            <img class="col-12" src="<?= $user->profile; ?>" id="imgpreview" style="cursor: pointer;">
            <input type="hidden" name="hiddenphoto" value="">
            <input type="file" class="form-control d-none form-control-sm" id="AttachFile" name="profile" onchange="saveperform();">
            <div class="bottom_right">
                <i class="fas fa-camera"></i>
            </div>
        </label>
    </div>
</div>



        <div class="col-8 col-sm-8 col-md-6 col-lg-6 proinfo px-2">
          <div class="d-flex justify-content-between">
            <h3 class="mb-2"><?= $user->firmName; ?></h3>
            <div><a href="<?=base_url();?>employee_controller/Profile_Edit/profile_Edit" class="pen"> <i
                  class="fas fa-pencil-alt mx-2" style="color:#7d7d7d;"></i> </a></div>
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

        <div> <a href="<?=base_url();?>employee_controller/Profile_Edit/profile_Edit" class="pen"> <i
              class="fas fa-pencil-alt mx-2" style="color:#7d7d7d;"></i> </a></div>

      </div>



      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Company Name</p>
        <div class="col-6 name text-right"><?php echo $profile['firmName']; ?></div>

      </div>
      <!-- 
       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">CEO Name</p>
        <div class="col-6 name text-right">Mr Abhinandan Patil</div>
         
       </div> -->
      <?php if ($profile): ?>

      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Office Address</p>
        <div class="col-6 name text-right"> <?php echo $profile['ownerName']; ?> </div>

      </div>

      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Office Mobile No.</p>
        <div class="col-6 name text-right"><a style="color: #181818;"
            href="javascript:void(0)"><?php echo $profile['mobileNo']; ?></a></div>

      </div>
      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Firm Type</p>
        <div class="col-6 name text-right"><?php echo $profile['officeAddress']; ?></div>

      </div>

      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Firm Category</p>
        <div class="col-6 name text-right"><?php echo $profile['services']; ?></div>

      </div>

      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Website</p>
        <div class="col-6 name text-right"><a target="_blank" href="https://"></a></div>

      </div>
      <?php else: ?>
      <p>No profile data found.</p>
      <?php endif; ?>

      <!-- <img src="Assets/img/loading.gif" alt="" id="loadershow" class=""  style="height: auto;
    position: absolute;
    bottom: 40%;
    right: 50%;
    border-radius: 50%;
    width: auto;
    display: block;"> -->


    </div>


    <!-- Personal Information -->
    <!-- <div class="col-12 card py-3 mt-2 px-2">
<div class="col-12 d-flex justify-content-between proinfo px-2 py-1" style="border-bottom:1px solid #b5adad;">
        <h3><i class="fas fa-user"></i>&nbsp;Personal Information</h3>
        <div>
        <p style="color: green;">Verified <i class="fas fa-certificate"></i></p>

        </div> 

        <div> <a href="<?=base_url();?>employee_controller/Profile_Edit/profile_Edit" class="pen"> <i class="fas fa-pencil-alt mx-2" style="color:#7d7d7d;"></i> </a></div>
         
       </div>

       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Owner Name</p>
        <div class="col-6 name text-right"><?= $user->ownerName; ?></div>
       </div>
       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Birthdate</p>
        <div class="col-6 name text-right" id="showdate"><?= $user->birthdate; ?></div>
        <input type="hidden" id="birthdates" value="1984-07-31"> 

         
       </div>

       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Blood Group</p>
        <div class="col-6 name text-right"><?= $user->bloodgroup; ?></div>
         
       </div>

       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6"> Address</p>
        <div class="col-6 name text-right"><?= $user->residenceAddress; ?></div>
         
       </div>

       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6"> Mobile No.</p>
        <div class="col-6 name text-right"><a style="color: #181818;" href="javascript:void(0)"><?= $user->mobileNo; ?></a></div>
         
       </div>
     

       

      

</div>


<div class="col-12 card py-3 mt-2 px-2">
       
       <div class="col-12 d-flex justify-content-between proinfo px-2 " style="border-bottom:1px solid #b5adad;">
         <h3><i class="fas fa-street-view"></i>&nbsp;Firm Description</h3>
         <div><a href="<?=base_url();?>employee_controller/Profile_Edit/profile_Edit" class="pen"> <i class="fas fa-pencil-alt mx-2" style="color:#7d7d7d;"></i> </a></div>
       </div>
       
       <div class="address py-1 px-2">
         <p class="col-12"> -->
    <!-- <i class="fas fa-map-marker-alt"></i> -->
    <!-- <?= $user->farmdescription; ?> </p>
      
   
         </div>

       
        </div> -->



    <!-- ******second box******** -->
    <div class="col-12 card shadow proinfo mt-3">

      <div class="card-header d-flex justify-content-between py-2">
        <h3> <i class="fas fa-users-cog"></i>&nbsp; Services</h3>
        <div> <a id="btn_save" name="btn_save" href="javascript:void(0)" class="site-button px-2 py-1 "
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
                    name="services"> <?= isset($services->services) ? $services->services : '' ?> </textarea>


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
                <?=base_url('Assets/images/Dashboard/loader.svg')?>
                50% 50% 
                no-repeat;
     opacity: 0.80; ">
    </div>

    <!-- ******second box******** -->
    <div class="col-12 card shadow proinfo mt-3">

      <div class="card-header d-flex justify-content-between py-2">
        <h3><i class="fas fa-id-card"></i>&nbsp; Brochure / Visiting Card</h3>
        <!-- <div>  <a  id="btn_save1" name="btn_save1"   href="javascript:void(0)" class="site-button px-2 py-1  " style="font-size:13px">Save</a></div> -->
      </div>

      <div class="card-body p-2">
        <div class="col-12">
          <div class="row">
            <div class="col-12 col-lg-12 col-md-12">


              <label class="w-100 ">
                <img class="col-12 col-lg-12 col-md-12" src="" id="imgpreview4" style=" cursor: pointer;
                                    height: 170px!important;
                                   width: 100%!important;border-radius:5px">

                <input type="hidden" name="hiddenphoto2" value="">


                <div class="text-center">
                  <input type="file" class="form-control d-none form-control-sm" id="AttachFile2" name="UserPhoto4"
                    onchange="loadFile(event);">

                  <div class="choose"><i class="fas fa-camera"></i></div>

                </div>
              </label>

            </div>


            <!-- <img src="Assets/img/loading.gif" alt="" id="loadershow" class=""  style="height: auto;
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


    <!-- ******second box******** -->
    <div class="col-12 card shadow proinfo mt-3 mb-3">






      <div class="card-header py-2" id="showpwd">
        <h3><i class="fas fa-key"></i>&nbsp; Change Password</h3>
      </div>

      <div class="card-body p-2" id="pwdBox" style="display: none;">
        <div class="col-12">
          <div class="row">
            <div class="col-12 col-lg-6 col-xl-6 col-md-8 mx-auto col-sm-12">


              <div class="form-group">


                <input type="text" name="changepwd" id="changepwd" placeholder="Enter New password"
                  class="website-input px-2" style="font-family: 'Poppins';">

                <div id="toggle_pwd" style="margin-top: 11px;" class="fa fa-fw fa-eye field-icon toggle-password"></div>

              </div>

              <a id="btn_save2" name="btn_save2" href="javascript:void(0)"
                class="site-button py-1 mt-3 text-center mx-auto col-3 col-lg-4 col-md-4 col-sm-4 d-block">Save</a>

            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
<script src="<?=base_url()?>Assets/js/CreateJs/sw.js"></script>



<!--  ******* Hide Show Password *********** -->


<script type="text/javascript">
  $(function () {
    $("#toggle_pwd").click(function () {
      $(this).toggleClass("fa-eye fa-eye-slash");
      var type = $(this).hasClass("fa-eye-slash") ? "text" : "password";
      $("#changepwd").attr("type", type);
    });
  });
</script>

<script>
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

  // Function to upload profile photo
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
        url: base_path + "employee_controller/Profile/getprofilephoto",
        method: "POST",
        dataType: 'json',
        success: function (res) {
            if (res.status === 'success') {
                let image = res.profile;
                $('#imgpreview').attr('src', base_path + "uploads/profile_photos/" + image);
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



<script>
  var a = false;
  $(document).ready(function () {
    $("#btn_save1").click(function () {
      if (a == false) {

        // alert("hii");
        saveperform3();
      }
    });
  });


  function saveperform3() {
    var services = $('#services').val();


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



    if (services == "") {

      toastMixin.fire({
        title: 'Please Enter Required Fields',
        icon: 'error'
      });

    } else {
      a = true;

      var form = $("#Form").closest("form");
      var formData = new FormData(form[0]);
      // alert("fhfghfh");
      $.ajax({
        url: base_path + "employee_controller/Profile/insertservices",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        // data: $('#Form').serialize(),
        beforeSend: function () {
          $('#btn_save').prop('disabled', true);
          $('#btn_save').html('Loading');
        },
        success: function (data) {
          console.log(data);
          $('#btn_save').prop('disabled', false);
          $('#btn_save').html('Save');
          //  $("#Form").trigger("reset");

          toastMixin.fire({
            animation: true,
            title: 'Data submited Successfully'
          });

          a = false;

        }
      });
    }
  }
</script>


<script>
  var a = false;
  $(document).ready(function () {
    $("#btn_save2").click(function () {
      if (a == false) {

        // alert("hii");
        saveperform4();
      }
    });
  });


  function saveperform4() {
    var changepwd = $('#changepwd').val();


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



    if (changepwd == "") {

      toastMixin.fire({
        title: 'Please Enter correct password',
        icon: 'error'
      });

    } else {
      a = true;

      var form = $("#Form").closest("form");
      var formData = new FormData(form[0]);
      // alert("fhfghfh");
      $.ajax({
        url: base_path + "Profile/insertpassword",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        // data: $('#Form').serialize(),
        beforeSend: function () {
          $('#btn_save').prop('disabled', true);
          $('#btn_save').html('Loading');
        },
        success: function (data) {
          console.log(data);
          $('#btn_save').prop('disabled', false);
          $('#btn_save').html('Save');
          $("#Form").trigger("reset");

          toastMixin.fire({
            animation: true,
            title: 'Password updated Successfully'
          });

          a = false;

        }
      });
    }
  }
</script>

<!-- ******************  profile show image********** -->
<script>
  //  third image upload code
  var loadProfile = function (event) {
    var formData = new FormData();
    var file = document.getElementById("AttachFile").files[0];
    formData.append("Filedata", file);
    var t = file.type.split('/').pop().toLowerCase();




    //code user to prewive the image
    var output = document.getElementById('imgpreview');
    output.src = URL.createObjectURL(event.target.files[0]);

    output.onload = function () {
      URL.revokeObjectURL(output.src)
      return a = false;
    }
  };
</script>


<!-- ******************  visiting card show image********** -->
<script>
  //  third image upload code
  var loadFile = function (event) {
    var formData = new FormData();
    var file = document.getElementById("AttachFile2").files[0];
    formData.append("Filedata", file);
    var t = file.type.split('/').pop().toLowerCase();



    //code user to prewive the image
    var output = document.getElementById('imgpreview4');
    output.src = URL.createObjectURL(event.target.files[0]);

    output.onload = function () {
      URL.revokeObjectURL(output.src) // free memory
      return a = false;
    }
  };
</script>