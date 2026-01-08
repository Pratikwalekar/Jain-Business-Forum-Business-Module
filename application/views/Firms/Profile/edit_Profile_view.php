

<div class="col-lg-7 main-container  container-fluid">

    <form id="Form" action="<?php echo site_url('Profile_Edit/update_job'); ?>" method="post"
        enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $newuser['Id']; ?>">
        <div class="col-12 col-lg-12 card shadow basic ">

            <div class="card-header py-2">
                <p> Primary information </p>
            </div>

            <div class="card-body p-2">
                <div class="col-12 col-lg-12">
                    <div class="row">
                        <input type="hidden" name="Id" id="Id" value="48">
                        <div class="col-12 col-lg-4 col-xl-4 col-md-6 col-sm-6">
                            <div class="form-group">
                                <label class="label15">Mobile No <span class="text-danger">*</span></label>
                                <div class="smm_input5">
                                    <input type="text" style="background:#f3f3f3" readonly name="mobileNo" id="mobileNo"
                                        class="website-input"
                                        value="<?php echo htmlspecialchars($newuser['mobileNo']); ?>">
                                    <div class="loc_icon5 py-2"><i class="fas fa-mobile-alt"></i></div>
                                </div>

                            </div>
                        </div>



                        <div class="col-12 col-lg-4 col-xl-4 col-md-6 col-sm-6 ">
                            <div class="form-group">
                                <label class="label15">Owner Name <span class="text-danger">*</span></label>
                                <div class="smm_input5">
                                    <input type="text" name="ownerName" id="ownerName" class="website-input"
                                        value="<?php echo htmlspecialchars($newuser['ownerName']); ?>">
                                    <div class="loc_icon5 py-2"><i class="fas fa-newuser-tie"></i></div>
                                </div>

                            </div>
                        </div>


                        <div class="col-12 col-lg-4 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">Email <span class="text-danger">*</span></label>
                                <div class="smm_input5">
                                    <input type="text" readonly style="background:#f3f3f3" name="email" id="email"
                                        class="website-input" value="<?php echo htmlspecialchars($newuser['email']); ?>">
                                    <div class="loc_icon5 py-2"><i class="fas fa-envelope"></i></div>
                                </div>

                            </div>
                        </div>

                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">Company <span class="text-danger">*</span></label>
                                <div class="smm_input5">
                                    <input type="text" readonly style="background:#f3f3f3" name="firmName" id="firmName"
                                        class="website-input"
                                        value="<?php echo htmlspecialchars($newuser['firmName']); ?>">
                                    <div class="loc_icon5 py-2"><i class="fas fa-building"></i></div>
                                </div>

                            </div>
                        </div>

                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">Firm Type <span class="text-danger">*</span></label>
                                <div class="smm_input5">
                                    <select class="form-control website-input" id="firmType" name="firmType">
                                    <option value="0"><?php echo htmlspecialchars($newuser['firmType']); ?></option>

                                        <option value="1">Sole Propritorship</option>
                                        <option value="2">Partnership</option>
                                        <option value="3">Private Limited Company</option>
                                        <option value="4">Limited Liability Partnership</option>
                                        <option value="5" selected='selected'>Publcily Listed Company</option>
                                        <option value="6">developing</option>
                                        <option value="7">a</option>
                                    </select>
                                    <div class="loc_icon5 py-2"><i class="fas fa-building"></i></div>
                                </div>

                            </div>
                        </div>


                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">Firm Category <span class="text-danger">*</span></label>
                                <div class="smm_input5">
                                    <select class="form-control website-input " id="firmCategory" name="firmCategory">
                                    <option value="0">--Secect--</option>

                                        <?php
                                            foreach($business as $value)
                                            {
                                                
                                                                
                                                echo '<option value="'.$value->	businessId.'" '.$selected.'>'.$value->businessName.'</option>';
                                            } 
                                         ?>
                                    </select>
                                    <div class="loc_icon5 py-2"><i class="fas fa-globe"></i></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">Partner </label>
                                <div class="smm_input5">
                                    <input type="text" name="partner" id="partner" class="website-input"
                                        value="<?php echo htmlspecialchars($newuser['partner']); ?>">
                                    <div class="loc_icon5 py-2"><i class="fa fa-handshake"></i></div>
                                </div>

                            </div>
                        </div>

                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">Website </label>
                                <div class="smm_input5">
                                    <input type="text" name="website" id="website" class="website-input"
                                        value="<?php echo htmlspecialchars($newuser['website']); ?>">
                                    <div class="loc_icon5 py-2"><i class="fas fa-globe"></i></div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>


        </div>





        <!-- ******second box******** -->
        <div class="col-12 col card shadow basic mt-3">

            <div class="card-header py-2">
                <p> Other information </p>
            </div>

            <div class="card-body p-2">
                <div class="col-12">
                    <div class="row">
                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">Office Address <span class="text-danger">*</span></label>
                                <div class="smm_input5">
                                    <textarea class="note-input" id="officeAddress"
                                        name="officeAddress"><?php echo htmlspecialchars($newuser['officeAddress']); ?></textarea>

                                </div>

                            </div>
                        </div>


                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">Office Number </label>
                                <div class="smm_input5">
                                    <input type="number" onKeyPress="if(this.value.length==10) return false;"
                                        name="officemobileNo" id="officemobileNo" class="website-input"
                                        value="<?php echo htmlspecialchars($newuser['officemobileNo']); ?>">
                                    <div class="loc_icon5 py-2"><i class="fas fa-mobile-alt"></i></div>
                                </div>

                            </div>
                        </div>

                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">Recidence Address <span class="text-danger">*</span></label>
                                <div class="smm_input5">

                                    <textarea style="text-align:left" class="note-input" id="residenceAddress"
                                        name="residenceAddress"><?php echo htmlspecialchars($newuser['residenceAddress']); ?></textarea>




                                </div>

                            </div>
                        </div>

                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">WhatsApp Number </label>
                                <div class="smm_input5">
                                    <input type="number" onKeyPress="if(this.value.length==10) return false;"
                                        name="wpmobileNo" id="wpmobileNo" class="website-input"
                                        value="<?php echo htmlspecialchars($newuser['wpmobileNo']); ?>">
                                    <div class="loc_icon5 py-2"><i class="fas fa-mobile-alt"></i></div>
                                </div>

                            </div>
                        </div>

                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">State <span class="text-danger">*</span></label>
                                <div class="smm_input5">
                                    <input type="text" name="state" id="state" class="website-input"
                                        value="<?php echo htmlspecialchars($newuser['state']); ?> ">
                                    <div class="loc_icon5 py-2"><i class="fa fa-city"></i></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">District <span class="text-danger">*</span></label>
                                <div class="smm_input5">
                                    <input type="text" name="district" id="district" class="website-input"
                                        value="<?php echo htmlspecialchars($newuser['district']); ?> ">
                                    <div class="loc_icon5 py-2"><i class="fas fa-chart-area"></i></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">Taluka <span class="text-danger">*</span></label>
                                <div class="smm_input5">
                                    <input type="text" name="taluka" id="taluka" class="website-input"
                                        value="<?php echo htmlspecialchars($newuser['taluka']); ?> ">
                                    <div class="loc_icon5 py-2"><i class="fa fa-city"></i></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">Village <span class="text-danger">*</span></label>
                                <div class="smm_input5">
                                    <input type="text" name="village" onkeydown="return /[a-z]/i.test(event.key)"
                                        id="village" class="website-input"
                                        value="<?php echo htmlspecialchars($newuser['village']); ?> ">
                                    <div class="loc_icon5 py-2"><i class="fa fa-map-marker"></i></div>
                                </div>

                            </div>
                        </div>

                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">Pincode <span class="text-danger">*</span></label>
                                <div class="smm_input5">
                                    <input type="text" style="background:#f3f3f3" readonly name="pinCode"
                                        onkeydown="return /[a-z]/i.test(event.key)" readonly id="pinCode"
                                        class="website-input"
                                        value="<?php echo htmlspecialchars($newuser['pinCode']); ?> ">
                                    <div class="loc_icon5 py-2"><i class="fa fa-map-pin"></i></div>
                                </div>

                            </div>
                        </div>


                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">Birthdate <span class="text-danger">*</span></label>
                                <div class="smm_input5">
                                    <input type="date" readonly style="background:#f3f3f3" name="birthdate"
                                        id="birthdate" class="website-input"
                                        value="<?= htmlspecialchars(date($newuser['birthdate'])); ?>">
                                    <div class="loc_icon5 py-2"><i class="fa fa-calendar"></i></div>
                                </div>

                            </div>
                        </div>

                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">Blood group <span class="text-danger">*</span></label>
                                <div class="smm_input5">
                                    <input type="text" readonly style="background:#f3f3f3" name="bloodgroup"
                                        id="bloodgroup" class="website-input" readonly
                                        value="<?= $blood -> bloodgroup?> ">

                                    <div class="loc_icon5 py-2"><i class="fa fa-file-medical"></i></div>
                                </div>

                            </div>
                        </div>

                        <div class="col-12 col-lg-3 col-xl-4 col-md-6 col-sm-6 col-12">
                            <div class="form-group">
                                <label class="label15">Business Description <span class="text-danger">*</span></label>
                                <div class="smm_input5">
                                    <textarea class="note-input" id="farmdescription"
                                        name="farmdescription"><?php echo htmlspecialchars($newuser['farmdescription']); ?> </textarea>
                                </div>
                            </div>

                        </div>
                    </div>



                </div>


                <div class="col-11 col-sm-11 mt-auto mx-auto py-lg-0 ">
                    <div class="row ">
                        <div class="col-6 col-md-6 col-xl-6 mx-auto d-grid">

                            <a id="btn_savee" name="btn_savee" href="javascript:void(0)" class="site-button">Save</a>

                        </div>
                    </div>
                </div>

                <p class="bottomclick mb-1" onclick="history.back()"><i class="fas fa-reply"></i> &nbsp;Back</p>

            </div>


        </div>



    </form>



</div>



</main>



<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?=base_url()?>Assets/js/CreateJs/sw.js"></script>


<!-- <script>
var base_path = "<?php echo base_url();?>";
	a=false;
  $(document).ready(function(){
    $("#btn_savee").click(function(){
        if(a == false) {
            saveperform();
        }
    });
});

function saveperform() {
    var firmName = $('#firmName').val();
    var email = $('#email').val();
    var state = $('#state').val();
    var district = $('#district').val();
    var taluka = $('#taluka').val();
    var village = $('#village').val();
    var officeAddress = $('#officeAddress').val();
    var residenceAddress = $('#residenceAddress').val();
    var firmCategory = $('#firmCategory').val();
    var firmType = $('#firmType').val();
    var ownerName = $('#ownerName').val();
    var bloodgroup = $('#bloodgroup').val();
    var birthdate = $('#birthdate').val();
    var farmdescription = $('#farmdescription').val();
    var Id = $('#Id').val();
    var pinCode = $('#pinCode').val();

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
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    // Validation
    if (officeAddress == "") {
        toastMixin.fire({
            title: 'Please Enter Office Address',
            icon: 'error'
        });
    } else if (residenceAddress == "") {
        toastMixin.fire({
            title: 'Please Enter Residence Address',
            icon: 'error'
        });
    } else if (state == 0) {
        toastMixin.fire({
            title: 'Please Enter State',
            icon: 'error'
        });
    } else if (district == 0) {
        toastMixin.fire({
            title: 'Please Enter District',
            icon: 'error'
        });
    } else if (taluka == 0) {
        toastMixin.fire({
            title: 'Please Enter Taluka',
            icon: 'error'
        });
    } else if (village == "") {
        toastMixin.fire({
            title: 'Please Enter Village',
            icon: 'error'
        });
    } else if (pinCode == "") {
        toastMixin.fire({
            title: 'Please Enter Pincode',
            icon: 'error'
        });
    } else if (pinCode.length != 6) {
        toastMixin.fire({
            title: 'Please Enter 6 Digit Pin',
            icon: 'error'
        });
    } else if (ownerName == "") {
        toastMixin.fire({
            title: 'Please Enter Owner Name',
            icon: 'error'
        });
    } else if (firmType == 0) {
        toastMixin.fire({
            title: 'Please Select Firm Type',
            icon: 'error'
        });
    } else if (firmCategory == 0) {
        toastMixin.fire({
            title: 'Please Select Firm Category',
            icon: 'error'
        });
    } else if (farmdescription == "") {
        toastMixin.fire({
            title: 'Please Enter Business Description',
            icon: 'error'
        });
    } else {
        if (Id > 0) {
            a = true;

            var form = $("#Form").closest("form");
            var formData = new FormData(form[0]);

            $.ajax({
                url: base_path + "employee_controller/Profile_Edit/update_job",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function(){
                    $('#btn_savee').prop('disabled', true);
                    $('#btn_savee').html('<i class="fa fa-spinner" style="padding-right:2%;"></i> Loading');
                },
                success: function(data) {
                    $("#Form").trigger("reset");
                    $('#btn_savee').html('<i class="fa fa-check-circle" style="color: #FFF;"></i> Save');
                    $('#btn_savee').prop('disabled', false);

                    toastMixin.fire({
                        animation: true,
                        title: 'Data updated Successfully'
                    });

                    window.location.href = base_path + "Profile/index";
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error("AJAX Error:", textStatus, errorThrown);
                    toastMixin.fire({
                        title: 'Error updating data',
                        icon: 'error'
                    });
                }
            });
        }
    }
}

    
</script>
 -->
<script>
    var base_path = "<?php echo base_url();?>";
    var a = false;
    $(document).ready(function () {
        $("#btn_savee").click(function () {
            if (a == false) {
                saveperform();
            }
        });
    });

    function saveperform() {
        var firmName = $('#firmName').val();
        var email = $('#email').val();
        var state = $('#state').val();
        var district = $('#district').val();
        var taluka = $('#taluka').val();
        var village = $('#village').val();
        var officeAddress = $('#officeAddress').val();
        var residenceAddress = $('#residenceAddress').val();
        var firmCategory = $('#firmCategory').val();
        var firmType = $('#firmType').val();
        var ownerName = $('#ownerName').val();
        // var bloodgroup = $('#bloodgroup').val();
        var birthdate = $('#birthdate').val();
        var farmdescription = $('#farmdescription').val();
        var Id = $('#Id').val();
        var pinCode = $('#pinCode').val();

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

        if (Id > 0) {
            a = true;

            var form = $("#Form").closest("form");
            var formData = new FormData(form[0]);

            $.ajax({
                url: base_path + "employee_controller/Profile_Edit/update_job",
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

                    window.location.href = base_path + "employee_controller/Profile/profile";
                }
            });
        }
    }
</script>
<!-- <script>
function getprofilephoto() {

var session_idss = 36;
// alert(session_idss);
$.ajax({
  url: "",
  method: "POST",
  data: {
    'session_idss': session_idss
  },
  dataType: 'json',



  success: function (res) {
    console.log(res[0]['profile']);

    console.log("profile", res[0]['profile']);
    let image = res[0]['profile'];
    document.getElementById("firmphoto").src = base_path + "upload/" + image;


    //  $('.firmphoto').attr('src',base_path+"upload/"+image);
    // $('#ResultData').empty(); 
    //     $('#ResultData').append(res);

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
</script> -->
