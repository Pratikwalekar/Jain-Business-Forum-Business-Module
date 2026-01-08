<main class="container-fluid pt-1 pb-0" style="min-height: 370px; padding-top: 90px; padding-bottom: 76px;">
 <div class="col-12 col-sm-10 deskcard shadow col-md-12 col-lg-11 col-xl-11 mx-auto align-self-center py-4 browse-section">
      
             
             <form id="Form" action="<?= base_url('edit_material/' . (isset($material->materialId) ? 'updateMaterial' : 'insertMaterial')) ?>" method="post" enctype="multipart/form-data">
                        
             <div class="container">   
             
             <div class="main-heading bids_heading">
							<h2>Modify Material Post</h2>
							<div class="line-shape1 d-md-none">
								<img src="<?=base_url()?>Assets/images/Dashboard/line.svg">
							</div>
						</div>
 
                        <input type="hidden" name="materialId" id="materialId" value="<?= isset($material->materialId) ? $material->materialId : '' ?>">

                        <div class="row ">

                                    <div class="col-md-6 col-sm-7 col-12 deskrow">
											<div class="form-group">
												<label class="label15">Material Description <span class="text-danger">*</span></label>
                                                <textarea class="note-input" id="materialdescription" name="materialdescription"><?= isset($material->materialdescription) ? $material->materialdescription : '' ?></textarea>
											</div>
										</div>


                                      
                                    <div class="col-12 col-lg-12" id="checkradio" style="display: block;">
										<div class="form-group">
                                        <div class="ui form ">
									<div class="grouped fields d-flex gap-4">										
										<div class="field fltr-radio">
											<div class="ui radio checkbox">
												<input type="radio" name="status" id="status" value="1" tabindex="0" class="hidden">
												<label>Active</label>
											  </div>
                                              <!-- checked="checked" -->
										</div>
										<div class="field">
											<div class="ui radio checkbox">
												<input type="radio" value="2" name="status" id="status1" tabindex="0" class="hidden">
												<label>Deactive</label>
											</div>
										</div>
																				
									</div>
								</div>
                      </div>
                      </div>


                      <div class="loadershow" id="loadershow"> </div>
             </div>
        
             
         <div class="col-11 col-sm-11 col-md-6 col-lg-3 mt-auto mx-auto py-4">
                <div class="row ">
                    <div class="col-8 mx-auto d-grid mt-5">
                    <a href="javascript:void(0)" id="btn_savee" type="button" class="site-button">Post Material</a>

                    </div>
                </div>
            </div>
        </div></form>
        <p class="bottomclick" onclick="history.back()"><i class="fas fa-reply"></i> &nbsp;Back</p>
     </div></main>

<!--  -->

	 <script>
		//Sem UI Checkbox
$('.ui.checkbox')
  .checkbox()
;  







// $('#checkradio').hide();
//     var materialId = $('#materialId').val();
    
//     if (materialId > 0) {
//         $('#checkradio').show();
//     }

//     var status = $("input[name='status']:checked").val();
//     if (status == "1") {
//         $("#status").prop("checked", true);
//     } else if (status == "2") {
//         $("#status1").prop("checked", true);
//     } else {
//         $("#status").prop("checked", false);
//         $("#status1").prop("checked", false);
//     }


      
    
 
</script>
<script>
    var base_path = "<?php echo base_url();?>";

var a=false;
$(document).ready(function() {
    // Show the status section if a materialId exists
    var materialId = $('#materialId').val();
    if (materialId > 0) {
        $('#checkradio').show();
    }

    // Ensure the correct radio button is selected on load
    var status = $("input[name='status']:checked").val();
    if (status == "1") {
        $("#status").prop("checked", true);
    } else if (status == "2") {
        $("#status1").prop("checked", true);
    }

    // Handle form submission
    $("#btn_savee").click(function() {
        if (!a) {
            saveperform();
        }
    });
});

function saveperform() {
    var materialdescription = $('#materialdescription').val();
    var materialId = $('#materialId').val();
    var status = $("input[name='status']:checked").val();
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

    if (materialdescription == "") {
        toastMixin.fire({
            title: 'Please Enter Required Fields',
            icon: 'error'
        });
    } else {
        a = true;

        var form = $("#Form");
        var formData = new FormData(form[0]);
        var url = materialId > 0 ? base_path + "employee_controller/Edit_material/updateMaterial" : base_path + "employee_controller/Edit_material/insertMaterial";
        
        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function() {
                $('#btn_savee').prop('disabled', true).html('<i class="fa fa-spinner " style="padding-right:2%;"></i> Loading');
                $('#loadershow').show();
            },
            success: function(data) {
                $('#loadershow').hide();
                $("#Form").trigger("reset");
                $('#btn_savee').html('<i class="fa fa-check-circle" style="font-size: 20px;color: #FFF;"></i> Save').prop('disabled', false);

                toastMixin.fire({
                    animation: true,
                    title: materialId > 0 ? 'Data update Successfully' : 'Material Add Successfully'
                });

                window.location.href = base_path + "employee_controller/Material_details/material_details";
            }
        });
    }
}


</script>

<!--  -->