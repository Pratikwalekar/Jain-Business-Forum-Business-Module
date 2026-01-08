<main class="container-fluid pt-1 pb-0" style="min-height: 484px; padding-top: 90px; padding-bottom: 76px;">
 <div class="col-12 col-sm-10 deskcard shadow col-md-12 col-lg-11 col-xl-11 mx-auto align-self-center py-4 browse-section">
      
             
             <form id="Form" action="" method="post" enctype="multipart/form-data">
                        
             <div class="container">   
             
             <div class="main-heading bids_heading">
							<h2>Material Requisition</h2>
							<div class="line-shape1 d-md-none">
								<img src="<?=base_url()?>Assets/images/Dashboard/line.svg">
							</div>
						</div>
 
                        <input type="hidden" name="materialId" id="materialId" value="">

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




