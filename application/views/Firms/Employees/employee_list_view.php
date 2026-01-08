<div class=" col-lg-7 main-container px-1 container-fluid sc">

  <form id="Form" method="post"
    action="<?= base_url('edit_material/' . (isset($material->materialId) ? 'updateMaterial' : 'insertMaterial')) ?>"
    enctype="multipart/form-data">


    <div class="col-12 card py-3 px-2">

      <div class="row">
        <div class="col-4 text-center">
          <div class="img_blockp">

            <label class="newbtn mt-2">

              <img class="col-12" src="" style="" id="imgpreview">




              <div class="text-center">

                <!-- <input type="file" class="form-control d-none form-control-sm" id="AttachFile" name="profile" onchange="loadProfile(event);"   >  -->

                <!-- <div class="bottom_right"><i class="fas fa-camera"></i></div> -->

              </div>
            </label>
          </div>
        </div>

        <input type="hidden" id="Id" value="3" ?="">

        <div class="col-8 proinfo px-2 mt-4">
          <div class="">
            <h3 class="mb-2"><?php echo $list->studentName; ?></h3>

          </div>
          <p> <i class="fas fa-phone-volume"></i> &nbsp;<a style="color: #181818;"
              href="javascript:void(0)"><?php echo $list->mobileNo; ?></a></p>
          <p><i class="fas fa-envelope"></i> &nbsp;<a style="color: #181818;"
              href="javascript:void(0)"><?php echo $list->email; ?></a></p>

        </div>
      </div>

    </div>


    <div class="col-12 card py-3 mt-2 px-2">

      <div class="col-12 d-flex justify-content-between proinfo px-2 py-1" style="border-bottom:1px solid #b5adad;">
        <h3><i class="fas fa-building"></i>&nbsp;Employee Information</h3>
        <div>
          <p style="color: green;">Verified <i class="fas fa-certificate"></i></p>

        </div>


      </div>
      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Blood Group</p>
        <div class="col-6 name text-right"><?php echo $list->bloodgroup; ?></div>
      </div>

      <!-- <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Gender</p>
        <div class="col-6 name text-right" style="border:none!important;" id="gender"><?php echo $list->gender; ?></div>
      </div> -->

      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Job Description</p>
        <div class="col-6 name text-right">
          <p style="	height: 29px;
		overflow: hidden;
		text-overflow: ellipsis;
		display: -webkit-box;
		-webkit-line-clamp: 1; 
		line-clamp: 2;
		-webkit-box-orient: vertical;"><?php 
    if($list->jobdescription == "" ){
      echo "Job is not discribed";
    }else{
    echo $list->jobdescription; 
    }?></p>
        </div>
      </div>
      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Experience</p>
        <div class="col-6 name text-right"><?php echo $list->experienceName; ?></div>
      </div>
      <div class="col-12 d-flex justify-content-between cinfo px-2 ">
        <p class="col-6">Resume</p>
        <div class="col-6 name text-right">
          <a class="download" href="/" style="font-size:15px;" download="1588008883.jpg">&nbsp;Download <i
              class="fa fa-download" target="_blank" aria-hidden="true"></i></a>
        </div>

      </div>

    </div>


    <div class="col-12 card py-3 mt-2 px-2">

      <div class="col-12 d-flex justify-content-between proinfo px-2 " style="border-bottom:1px solid #b5adad;">
        <h3><i class="fas fa-street-view"></i>&nbsp; Address</h3>
      </div>

      <div class="address py-1 px-2">
        <p><i class="fas fa-map-marker-alt"></i> &nbsp;
          <?php echo $list->address; ?></p>
      </div>
    </div>


  </form>
  <div class="pt-3 pb-2 px-3 ms-3 text-center"><a href="<?=base_url()?>employee_controller/Firms/dashboard"
      class="bottomclick mb-0"><i class="fas fa-reply"></i> &nbsp;<span class="bgback">Back</span></a></div>
</div>