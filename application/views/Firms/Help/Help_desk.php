<main class="container-fluid pt-1 pb-0" style="min-height: 424px; padding-top: 90px; padding-bottom: 76px;">
    <div class="col-12 col-sm-10 deskcard col-md-12 col-lg-11 col-xl-11 mx-auto align-self-center py-4 browse-section" style="">

      
             
             <form id="Form" action="" method="post" enctype="multipart/form-data">
                        
             
             <div class="main-heading bids_heading">
							<h2>Help</h2>
							<div class="line-shape1 d-md-none">
								<img src="<?=base_url()?>Assets/images/Dashboard/line.svg" alt="">
							</div>
						</div>
 
                        <div class="row ">

                                    <div class="col-md-6 col-sm-7 col-12 deskrow" style="">

											<div class="form-group">
												<label class="label15">Send Message :
                                                </label>
                                                <textarea class="note-input" id="helpdescription" name="helpdescription" placeholder="Type Message"></textarea>
											</div>
										</div>


                                        <!-- <div class="loadershow" id="loadershow"> </div> -->
          
             </div>
        </form>
             
         <div class="col-11 col-sm-11 col-md-6 col-lg-3 mt-auto mx-auto py-4">
                <div class="row ">
                    <div class="col-8 mx-auto d-grid mt-5">
                    <a href="javascript:void(0)" id="btn_save" type="button" class="site-button">Send</a>

                    </div>
                </div>
            </div>
        </div>
        <p class="bottomclick" onclick="history.back()"><i class="fas fa-reply"></i> &nbsp;Back</p>
     </main>

     <script  src="https://www.appjainbusiness.padmamanisilver.com/web_resources/dist/js/jquery.min.js"></script>
<!-- <script  src="https://www.appjainbusiness.padmamanisilver.com/web_resources/dist/js/controllers/HelpdeskCreate.js"></script> -->
<script src="https://www.appjainbusiness.padmamanisilver.com/Assets/js/sw.js"></script>


     <script>
    $('#checkradio').hide();
    var materialId =$('#materialId').val();
    // alert(materialId);
    if(materialId>0){
        $('#checkradio').show();

    }
</script>

<script>
   var base_path = "<?php echo base_url();?>";
    var a=false;
$(document).ready(function(){
$("#btn_save").click(function(){
  if(a==false){
    
    // alert("hii");
    saveperform();
   }
  }); 
});


 function saveperform() 
{ 
    var helpdescription=$('#helpdescription').val();
 
   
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
    


    if(helpdescription=="") 
    {
      // alert(required);
//       Swal.fire({
//   icon: 'error',
//   title: 'Oops...',
//   text: 'Please Enter Required Fields',
  
// })
toastMixin.fire({
  title: 'Please Enter Required Fields',
  icon: 'error'
});
      
  }
  
  
      
        else
    	{a=true;

        var form = $("#Form").closest("form");
        var formData = new FormData(form[0]);
    		// alert("fhfghfh");
    		$.ajax({
        url:base_path+"employee_controller/Help_desk/insertHelp",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        // data: $('#Form').serialize(),
         beforeSend: function(){
               $('#btn_save').prop('disabled', true);
               $('#btn_save').html('Loading');
          }, 
        success: function(data) {
           console.log(data);
            $('#btn_save').prop('disabled', false);
           $('#btn_save').html('Save');
             $("#Form").trigger("reset");
//              Swal.fire({
//   position: 'center',
//   icon: 'success',
//   title: 'data sumitted successfully',
//   showConfirmButton: false,
//   timer: 1500
// })
      toastMixin.fire({
        animation: true,
        title: 'Data submited Successfully'
      });
      // window.location.href = base_path+"employee_controller/Help_desk/Help_desk";
      // window.location.href = base_path+"Home/index";
           a=false;

                }
      });
    	}
      }
    
</script>
