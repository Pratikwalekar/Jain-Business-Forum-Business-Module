<main class="container-fluid pt-1 pb-0" style="min-height: 370px; padding-top: 90px; padding-bottom: 76px;">
 <div class="col-12 col-sm-10 deskcard shadow col-md-12 col-lg-11 col-xl-11 mx-auto align-self-center py-4 browse-section">
      
             
             <form id="Form" action="" method="post" enctype="multipart/form-data">
                        
             <div class="container">   
             
             <div class="main-heading bids_heading">
							<h2>Material Requisition</h2>
							<div class="line-shape1 d-md-none">
								<img src="https://www.appjainbusiness.padmamanisilver.com/Assets/img/line.svg">
							</div>
						</div>
            <input type="hidden" name="created_by" id="created_by" value="<?= isset($user->Id) ? $user->Id : ''; ?>">

                        <!-- <input type="hidden" name="materialId" id="materialId" value=""> -->

                        <div class="row ">

                                    <div class="col-md-6 col-sm-7 col-12 deskrow">
											<div class="form-group">
												<label class="label15">Material Description <span class="text-danger">*</span></label>
                                                <textarea class="note-input" id="materialdescription" name="materialdescription"></textarea>
											</div>
										</div>


                                      
                                    <div class="col-12 col-lg-12" id="checkradio" style="display: none;">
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
                    <a href="javascript:void(0)" id="btn_save" type="button" class="site-button">Post Material</a>

                    </div>
                </div>
            </div>
        </div></form>
        <p class="bottomclick" onclick="history.back()"><i class="fas fa-reply"></i> &nbsp;Back</p>
     </div></main>
   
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
    var materialdescription=$('#materialdescription').val();
    // var materialId =$('#materialId').val();
    var created_by = $('#created_by').val();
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
    


    if(materialdescription=="") 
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
    {
        if(materialId >0)
        {
           a=true;

      var form = $("#Form").closest("form");
      var formData = new FormData(form[0]);
            
            $.ajax({
        url:base_path+"Materialrequisition/updatedata",
        type: "POST",
    
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function(){
              $('#btn_savee').prop('disabled', true);
              $('#btn_savee').html('<i class="fa fa-spinner " style="padding-right:2%;"></i> Loading');
              $('#loadershow').show();

              }, 
        success: function(data) { 
          $('#loadershow').hide();

              $("#Form").trigger("reset");
              $('#btn_savee').html('<i class="fa fa-check-circle" style="font-size: 20px;color: #FFF;"></i>Save');
              $('#btn_savee').prop('disabled', false);

    
              toastMixin.fire({
                animation: true,
                title: 'Data update Successfully'
              });
           window.location.href = base_path+"Materialrequisition/getalldata";   
        }
      });

        }
  
      
        else
    	{a=true;

        var form = $("#Form").closest("form");
        var formData = new FormData(form[0]);
    		// alert("fhfghfh");
    		$.ajax({
        url:base_path+"employee_controller/Material/insertMaterial",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        // data: $('#Form').serialize(),
         beforeSend: function(){
               $('#btn_save').prop('disabled', true);
               $('#btn_save').html('Loading');
               $('#loadershow').show();
          }, 
        success: function(data) {
          $('#loadershow').hide();
           console.log(data);
            $('#btn_save').prop('disabled', false);
           $('#btn_save').html('Save');
             $("#Form").trigger("reset");
    
      toastMixin.fire({
        animation: true,
        title: 'Material Add Successfully'
      });
      setTimeout(function() {
       window.location.href = base_path+"employee_controller/Material_details/material_details";   
      }, 2000);

  
           a=false;

                }
      });
    	}
      }
    }
</script>

<!--  -->

<script>


//Sem UI Checkbox
$('.ui.checkbox')
  .checkbox()
;  







    $('#checkradio').hide();
    var materialId =$('#materialId').val();
    var status =$('#status').val();

    // alert(materialId);
    if(materialId>0){
        $('#checkradio').show();

    }

if(materialId > 0){

// alert(id);

var status="";
// alert(status);


if(status==1){
 
  document.getElementById("status").checked = true;
}
else if(status==2) {
 document.getElementById("status1").checked = true;

}
else{
  document.getElementById("status").checked = false;
 document.getElementById("status1").checked = false;


}
 }


      
    
 
</script>




<style>
.myfooter .nav-item .myfooticon{
    text-align: center;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    line-height: 44px;
    background: var(--common_color);
    display: block;
    margin-top: -26px;
    margin-left: 5px;
    outline: 5px solid white;
}
.myfooter .nav-item{
    height: 66px;
    padding: 16px 0px;
    /* padding-bottom: 14px; */
    line-height: 54px;
}
.myfooter .nav-item .mylink{
    font-size:14px;
}
.mylink{
    flex-direction: column;
    line-height: 21px;
    text-align: center;
    color: #74767d;;
}
.mylink:hover{
    color:var(--common_color);
}
 /*.mylist>.active>.mylink {*/
 /*           background-color: #C0C0C0;*/
 /*           color: green;*/
 /*       }*/
.menunm{
    font-family: 'poppins';
    font-size: 13px;
}
@media(max-width:365px){
   .menunm{
    font-family: 'poppins';
    font-size: 11px;
} 
    
}
.mylink i{
    font-size: 18px;
}
.mylink.active{
            color: var(--common_color);
        }
        .mylink.active .menunm{
            font-weight:600;
        }
</style>







