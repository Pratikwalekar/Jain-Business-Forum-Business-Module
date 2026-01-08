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
.choose{
  position: absolute;
    bottom: 27%;
    right: 47%;
    color: var(--commom_color);
    font-size: 20px;
    background:white;
    border-radius:50%;
    height:40px;
    width:40px;
    line-height:40px}
.proinfo h3{
  font-size: 18px;
    margin-bottom: 0px;
    font-family: 'Open Sans';
    font-weight: 600;
    font-family: 'Poppins';
    color:var(--common_color)!important;
}
.img_blockp .newbtn .bottom_right i{
  background: var(--common_color)!important;
}
.proinfo p{
  margin: 0;
    color: #676767;
    font-weight: 500;
    font-family: 'Poppins';
}
.card{ border-radius:3px;}
.cinfo .name{
  font-size: 16px;
    margin-bottom: 0px;
    font-family: 'Open Sans';
    font-weight: 600;
    font-family: 'Poppins';
    color:#181818;
}
.cinfo p{
  margin: 0;
    color: #676767;
    font-weight: 500;
    font-family: 'Poppins';
}
.address p{
  margin: 0;
    color: #676767;
    font-weight: 500;
    font-family: 'Poppins';
}
.pen i:hover {
  color:var(--common_color)!important;
  cursor: pointer;
}
.pencil i:hover{
  color:var(--common_color)!important;
  cursor: pointer;

}
</style>
      

        <div class="col-lg-7 main-container px-1 container-fluid sc">
           

<form id="Form"   method="post" enctype="multipart/form-data">
        <div class="col-12 card py-3 px-2">
        
         <div class="row">
          <div class="col-4 col-sm-4 col-md-6 col-lg-6 text-center">
          <div class="img_blockp">
          
          <label class="newbtn mt-0">


                                               <img class="col-12" src="<?php echo base_url('Assets/images/profile/') . $profile -> profile; ?>" id="imgpreview" class="img-thumbnail"  style=" cursor: pointer;
                            " />
                                 
                                 <input type="hidden" name="hiddenphoto" value=""  /> 
                                      
                          
<input type="hidden" name="Id" id="Id" value="19">
    <div class="text-center">

       <!-- <input type="file" class="form-control d-none form-control-sm" id="AttachFile" name="profile" onchange="loadProfile(event);"   >  -->

       <!-- <div class="bottom_right"><i class="fas fa-camera"></i></div> -->

</div>   
</label>
          </div>
          </div>



          <div class="col-8 col-sm-8 col-md-6 col-lg-6 proinfo px-2">
            <div class="d-flex justify-content-between">
            <h3 class="mb-2"><?= $profile->firmName; ?></h3>
            </div>
              <p>  <i class="fas fa-phone-volume"></i> &nbsp;<a style="color: #676767;" href="javascript:void(0)"><?= $profile->mobileNo; ?></a></p>
              <p><i class="fas fa-envelope"></i> &nbsp;<a style="color: #181818;" href="javascript:void(0)"><?= $profile->website; ?></a></p>
              <p><i class="fas fa-building"></i> &nbsp;<?= $profile->ownerName; ?></p>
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

         
       </div>



       <div class="col-12 d-flex justify-content-between cinfo px-2 " >
        <p class="col-6" >Company Name</p>
        <div class="col-6 name text-right"><?= $profile->firmName; ?></div>
         
       </div>
<!-- 
       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">CEO Name</p>
        <div class="col-6 name text-right">Sheetall thote</div>
         
       </div> -->
      

       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Office Address</p>
        <div class="col-6 name text-right"><?= $profile->officeAddress; ?></div>
         
       </div>

       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Office Mobile No.</p>
        <div class="col-6 name text-right"><a style="color: #181818;" href="javascript:void(0)"><?= $profile->officemobileNo; ?></a></div>
         
       </div>
       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Firm Type</p>
        <div class="col-6 name text-right"><?= $profile->businessName; ?></div>
         
       </div>

       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Firm Category</p>
        <div class="col-6 name text-right"><?= $profile->businesstypeName; ?></div>
         
       </div>

       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Website</p>
        <div class="col-6 name text-right"><a target="_blank" href="https://<?= $profile->website; ?>"><?= $profile->website; ?></a></div>
         
       </div>
       

</div>


<!-- Personal Information -->
<div class="col-12 card py-3 mt-2 px-2">
<div class="col-12 d-flex justify-content-between proinfo px-2 py-1" style="border-bottom:1px solid #b5adad;">
        <h3><i class="fas fa-user"></i>&nbsp;Personal Information</h3>
        <div>
        <p  style="color: green;">Verified <i class="fas fa-certificate"></i></p>

        </div> 

         
       </div>

       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Owner Name</p>
        <div class="col-6 name text-right"><?= $profile->ownerName; ?></div>
       </div>
       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Birthdate</p>
        <div class="col-6 name text-right"><?= $profile->birthdate; ?></div>
         
       </div>

       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Blood Group</p>
        <div class="col-6 name text-right"><?= $profile->bloodgroup; ?></div>
         
       </div>

       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6"> Address</p>
        <div class="col-6 name text-right"><?= $profile->residenceAddress; ?></div>
         
       </div>

       <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6"> Mobile No.</p>
        <div class="col-6 name text-right"><a style="color: #181818;" href="javascript:void(0)"><?= $profile->mobileNo; ?></a></div>
         
       </div>
     

       

      

</div>


<div class="col-12 card py-3 mt-2 px-2">
       
       <div class="col-12 d-flex justify-content-between proinfo px-2 " style="border-bottom:1px solid #b5adad;">
         <h3><i class="fas fa-street-view"></i>&nbsp;Firm Description</h3>
       
       </div>
       <div class="address py-1 px-2">
         <p class="col-12">
          <!-- <i class="fas fa-map-marker-alt"></i> -->
           &nbsp;
           <?= $profile->farmdescription; ?>        </p>
      
   
        
                        </div>
       
        </div>



         <!-- ******second box******** -->
 <div class="col-12 card shadow proinfo mt-3">
        
        <div class="card-header d-flex justify-content-between py-2">
           <h3> <i class="fas fa-users-cog"></i>&nbsp; Services</h3>
           <!-- <div> <a  id="btn_save1" name="btn_save1"   href="javascript:void(0)" class="site-button px-2 py-1 " style="font-size:13px">Save</a></div> -->
        </div>
         
        <div class="card-body p-2">
        <div class="col-12">
            <div class="row">
            <div class="col-12 col-lg-12 col-xl-12 col-md-12 col-sm-12">
										<div class="form-group">
											<!-- <label class="label15">Address <span class="text-danger">*</span></label> -->
											<div class="smm_input5">
                                            <!-- <textarea  readonly class="note-input" style="height:165px;" id="services" name="services"> Dairy and dairy product wholesalers and retialers we take bulk orders of all products </textarea> -->
                                        <p>    <?= $profile->services; ?></p>
														
											</div>
											
										</div>															
									</div>


                
                    
            </div>
            
        </div>
        </div>
    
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
            <div class="col-12 col-lg-12 col-xl-12 col-md-12 col-sm-12">
           

        <label class="w-100 ">
                                                <img class="col-12" src="<?php echo base_url('Assets/images/broch/') . $profile->visitingCard; ?>" id="imgpreview4"  style=" cursor: pointer;
                                    height: 170px!important;
                                   width: 100%!important;border-radius:5px" />
                                 
                                 <input type="hidden" name="hiddenphoto2" value="1688881211.jpg"  /> 
                                      

    <div class="text-center">
       <!-- <input type="file" class="form-control d-none form-control-sm" id="AttachFile2" name="UserPhoto4" onchange="loadFile(event);"   >  -->

       <!-- <div class="choose"><i class="fas fa-camera"></i></div> -->

</div>   
</label>
													
									</div>


                
                    
            </div>
            
        </div>
        </div>
    
</div>
<p class="bottomclick" onclick="history.back()"><i class="fas fa-reply"></i> &nbsp;Back</p>

     <!-- ******second box******** -->
     
        </div>
</div>
                        </form>
        </div>


    </main>



</script>