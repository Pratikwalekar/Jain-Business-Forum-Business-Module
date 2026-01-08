</style>

<div class="main-container   container-fluid  home">
            <!-- balance -->
            <!-- <div class="row my-4 "> -->
           


            <!-- offers banner -->
            <!-- <div class="row mb-4">
                <div class="col-12 d-md-none" id="slick">
                    
                <div class="slider_content">
                
                        <div class="slider_items">
                            <img src="<?=base_url()?>Assets/images/flag.png" alt="dynamic_image" class="homesliderimg">
                        </div>
                        
                        <div class="slider_items">
                            <img src="<?=base_url()?>Assets/images/flag.png" alt="dynamic_image" class="homesliderimg">
                        </div>
                 </div>
                
            </div> -->
            <div class="row mb-4">
                <div class="col-12 d-md-none" id="slick">
                    
                <div class="slider_content">
                <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="<?=base_url()?>Assets/images/flag.png" class="d-block w-100" alt="..." class="homesliderimg" >
    </div>
    <!-- <div class="carousel-item">
      <img src="<?=base_url()?>Assets/images/flag.png" class="d-block w-100" alt="..." class="homesliderimg" >
    </div>
    <div class="carousel-item">
      <img src="<?=base_url()?>Assets/images/flag.png" class="d-block w-100" alt="..." class="homesliderimg" >
    </div> -->
    
  </div>
</div>
</div>

                
            </div>
           


    <div class="col-md-10 mx-auto d-none d-md-block">



      <div class="row topArea">


        <div class="text-end col-2">
          <img src="<?=base_url()?>Assets/images/dashboard/logo1.png" class="image_radius" style="border-radius: 50%;
    height: 70px;
    width: 70px;
    background:white;
    box-shadow: 0 8px 17px 0 rgba(0, 0, 0, .2), 0 6px 20px 0 rgba(0, 0, 0, .15);

    border: 4px solid white;">
        </div>


        <div class="col-9 col-9">
          <div class="mainInfoContainer pt-3">
            <div class="infos" style="text-transform: uppercase;
    color: white;
    font-weight: bold;
    font-size: 24px;">Jain Business Firm </div>
            <div class="infos" style="font-size: 19px;
    color: red;
    font-weight: bold;"></div>
          </div>
        </div>
      </div>


      <div class="row" style="justify-content: center;max-height: 304px;    height: 10px;">
        <div class="col-11 for_over" style="z-index: 1 !important;">
          <div class="cash_wrap">


          </div>
          <h5 style="text-align:center;font-weight:600;color:green;padding: 10px;" class="text-white">Cash Flow</h5>
          <div class="wrapFlex">
            <div class="col-4 records_data">
              <div class="data_rec" style="font-weight: 600;"><a
                  href="<?=base_url();?>employee_controller/Firm_category/firm_category">Member List</a>
              </div>
            </div>
            <div class="col-4 records_data">
              <div class="data_rec" style="font-weight: 600;"><a
                  href="<?=base_url()?>employee_controller/Reports/Report_main">Reports</a>
              </div>
            </div>
            <div class="col-4 records_data">
              <div class="data_rec" style="font-weight: 600;"><a
                  href="<?=base_url()?>employee_controller/Doctor_list/Doctor_list">Doctor List</a>
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>



    <div class="col-12 mx-auto">


      <div class="row">
        <div class="col-3" style="background:#23376c;display: flex;
    justify-content: start;
    align-items: center;    padding: 4px 2px 4px 7px;">
          <i class="fa fa-birthday-cake text-white"></i> &nbsp;&nbsp;<span class="text-white">Birthday</span>
        </div>
        <div class="col-9" style="background:#d5dadd;display: flex;
    justify-content: center;
    align-items: center;    padding: 4px;">
          <marquee scrollamount="10" scrolldelay="180" behavior="" direction="right" style="font-family: 'poppins';
    font-weight: 600;
    font-size: 15px;">
        <?php foreach ($birthday as $user) : ?>
        <h6><i class="fa-solid fa-cake-candles"></i>&nbsp;&nbsp;<?php echo $user->ownerName . " has a birthday today!"; ?></h6>
    <?php endforeach; ?>
          </marquee>
        </div>

      </div>

    </div>


    <div class="col-12 px-1 col-md-8 col-lg-6 mt-1 mx-auto ">





      <div class="card" style="border-radius:10px;">
        <div class="card-header "
          style="border-radius:10px 10px 0 0;background:#d5dadd;font-family: 'poppins';z-index: 1; font-weight: 800;padding: 10px 20px;color: var(--common_color);">
          <i class="fas fa-newspaper"></i> Latest News
        </div>
        <div class="card-body p-1">






          <!--                 <div class="holder">-->
          <!--<ul id="ticker01">-->


          <!--<marquee behavior="scroll" direction="up" scrollamount="3" height="200" >-->
          <!--    <a>-->
          <!--<p>hello</p>-->
          <!-- <p>hello hello hellohello</p> -->
          <!-- <p>hello hello</p> -->
          <!-- <p>hello hello</p> -->
          <!-- <p>hello hello</p> -->
          <!-- <p>hello hello</p> -->
          <!-- <p>hello hello</p>-->
          <!--   <p>hello hello</p>-->
          <!--     <p>hello hello</p>-->


          <!--</a>-->

          <!--</marquee> -->
          <marquee behavior="scroll" direction="up" scrollamount="3" height="300">



            <?php  
												$i=0;
												foreach($alldata as $rw=>$value){
                        //  <a href="'.base_url('employee_controller/Search_material/search_material_details/'.$value->materialId).'">
							  	
						 echo '<a href="'.base_url('employee_controller/Search_material/search_material_details/'.$value->materialId).'">

             <div class="d-flex py-2 gap-2 flex-wrap">
						 <div class="mx-2" style="color:var(--common_color);font-weight:600;"><p style="height: 25px;
             overflow: hidden;
             text-overflow: ellipsis;
             display: -webkit-box;
             -webkit-line-clamp: 1; 
             line-clamp: 1;
             -webkit-box-orient: vertical;">'.$value->materialdescription.'</p></div>
						 <div class="mx-2 ">'.$value->date.'</div>
             </div>
             
             </a>';
             $i++;
            }   
             ?>
             <?php  
												$i=0;
												foreach($job as $rw=>$value){
                        
						 echo '<a href="'.base_url('employee_controller/job_list/job_list_view/'.$value->jobpostId).'">

             <div class="d-flex py-2 gap-2 flex-wrap">
						 <div class="mx-2" style="color:var(--common_color);font-weight:600;"><p style="height: 25px;
             overflow: hidden;
             text-overflow: ellipsis;
             display: -webkit-box;
             -webkit-line-clamp: 1; 
             line-clamp: 1;
             -webkit-box-orient: vertical;">'.$value->jobdescription.'</p></div>
						 <div class="mx-2 ">'.$value->created_date.'</div>
             </div>
             
             </a>';
             $i++;
            }   
             ?>



            <!--</ul>-->
            <!--</div>-->
          </marquee>



        </div>
      </div>
    </div>




    <div class="col-11 col-md-8 col-lg-8 mt-3 mx-auto">


      <div class="row  mb-4 services">




        <div class="col-12 col-md-6 col-xl-3  mt-3">
          <a style="text-decoration:none" href="<?=base_url();?>employee_controller/Firm_category/firm_category">
            <div class="card card3">
              <div class="card-body py-4 px-1">

                <div class="col-auto text-center">

                  <div class="icons  text-white">
                    <i class="fas fa-user-tie" style="font-size: 30px;"></i>
                    <span class="">Member List</span>

                  </div>
                </div>

              </div>
            </div>
          </a>
        </div>




        <div class="col-12 col-md-6 col-xl-3  mt-3">
          <a style="text-decoration:none" href="<?=base_url();?>employee_controller/Employee_list/employee_list">
            <div class="card card5">
              <div class="card-body py-4 px-1">

                <div class="col-auto text-center">

                  <div class="icons  text-white">
                    <i class="fas fa-users" style="font-size: 30px;"></i>
                    <span class="">Employee List</span>
                  </div>
                </div>

              </div>
            </div>
          </a>
        </div>

        <div class="col-12 col-md-6 col-xl-3 mt-3">
          <a style="text-decoration:none" href="<?=base_url()?>employee_controller/Doctor_list/Doctor_list">
            <div class="card card2">
              <div class="card-body py-4 px-1">

                <div class="col-auto text-center">

                  <div class="icons  text-white">
                    <i class="fas fa-user-md" style="font-size: 30px;"></i>
                    <span class="">Doctor List</span>
                  </div>
                </div>

              </div>
            </div>
          </a>
        </div>

        <!-- <div class="col-12 col-md-6 col-xl-4 mt-3">

        </div> -->
        

        <div class="col-12 px-1 col-md-6 col-xl-3 mt-3 ">
          <a style="text-decoration:none" href="<?=base_url()?>employee_controller/Reports/Report_main">
            <div class="card card4">
              <div class="card-body py-4 px-1">

                <div class="col-auto text-center">

                  <div class="icons  text-white">
                    <i class="fa-solid fa-bars-progress " style="font-size: 30px;"></i>
                    <!-- <i class="fas fa-users"></i> -->
                    <span class="">Reports</span>
                  </div>
                </div>

              </div>
            </div>
          </a>
        </div>





      </div>
    </div>











  </div>
</div>

<script>
          //index page code
     $(document).ready(function(){
      $('.slider_content').slick({
         dots:true,
         autoplay:true,
         arrows:false,
      });
       
     });

</script>

<script>
  jQuery.fn.liScroll = function (settings) {
    settings = jQuery.extend({
      travelocity: 0.03
    }, settings);
    return this.each(function () {
      var $strip = jQuery(this);
      $strip.addClass("newsticker")
      var stripHeight = 1;
      $strip.find("li").each(function (i) {
        stripHeight += jQuery(this, i).outerHeight(true); // thanks to Michael Haszprunar and Fabien Volpi
      });
      var $mask = $strip.wrap("<div class='mask'></div>");
      var $tickercontainer = $strip.parent().wrap("<div class='tickercontainer'></div>");
      var containerHeight = $strip.parent().parent().height(); //a.k.a. 'mask' width 	
      $strip.height(stripHeight);
      var totalTravel = stripHeight;
      var defTiming = totalTravel / settings.travelocity; // thanks to Scott Waye		
      function scrollnews(spazio, tempo) {
        $strip.animate({
          top: '-=' + spazio
        }, tempo, "linear", function () {
          $strip.css("top", containerHeight);
          scrollnews(totalTravel, defTiming);
        });
      }
      scrollnews(totalTravel, defTiming);
      $strip.hover(function () {
          jQuery(this).stop();
        },
        function () {
          var offset = jQuery(this).offset();
          var residualSpace = offset.top + stripHeight;
          var residualTime = residualSpace / settings.travelocity;
          scrollnews(residualSpace, residualTime);
        });
    });
  };

  $(function () {
    $("ul#ticker01").liScroll();
  });
</script>
<!-- <script>
const myCarousel = document.getElementById('myCarousel')

myCarousel.addEventListener('slide.bs.carousel', event => {
  // do something...
});
</script> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
