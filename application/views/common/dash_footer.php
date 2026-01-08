<script>
    //index page code
    $(document).ready(function () {
        $('.slider_content').slick({
            dots: true,
            autoplay: true,
            arrows: false,
        });

    });
</script>

<!-- ***************  text scrolling verticaliy********* -->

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
                stripHeight += jQuery(this, i).outerHeight(
                true); // thanks to Michael Haszprunar and Fabien Volpi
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



<style>
    .myfooter .nav-item .myfooticon {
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

    .myfooter .nav-item {
        height: 66px;
        padding: 16px 0px;
        /* padding-bottom: 14px; */
        line-height: 54px;
    }

    .myfooter .nav-item .mylink {
        font-size: 14px;
    }

    .mylink {
        flex-direction: column;
        line-height: 21px;
        text-align: center;
        color: #74767d;
        ;
    }

    .mylink:hover {
        color: var(--common_color);
    }

    /*.mylist>.active>.mylink {*/
    /*           background-color: #C0C0C0;*/
    /*           color: green;*/
    /*       }*/
    .menunm {
        font-family: 'poppins';
        font-size: 13px;
    }

    @media(max-width:365px) {
        .menunm {
            font-family: 'poppins';
            font-size: 11px;
        }

    }

    .mylink i {
        font-size: 18px;
    }

    .mylink.active {
        color: var(--common_color);
    }

    .mylink.active .menunm {
        font-weight: 600;
    }
</style>
<!-- Footer -->
<footer class="footer myfooter">
    <div class="container">
        <div class="d-flex justify-content-between mylist ">
            <div class="nav-item">
                <a id="homeLink" class="mylink d-flex justify-content-center" 
                    href="<?=base_url();?>employee_controller/Firms/dashboard">
                    <div><i class="fas fa-home"></i></div>
                    <div class="menunm">Home</div>
                </a>
            </div>

            <div class="nav-item" style="padding-left: 10px;">
                <a id="requirementLink" class="mylink d-flex justify-content-center" 
                    href="<?=base_url();?>employee_controller/Material/materials">
                    <div><i class="fas fa-briefcase"></i></div>
                    <div class="menunm">Requirement</div>
                </a>
            </div>

            <div class="nav-item">
                <a id="searchLink" class="mylink myfooticon text-white" 
                   href="<?=base_url();?>employee_controller/Search/search"><i class="fas fa-search"></i></a>
            </div>

            <div class="nav-item" style="padding-right: 10px;">
                <a id="jobRequirementLink" class="mylink d-flex justify-content-center" 
                    href="<?=base_url();?>employee_controller/Add_job/add_job">
                    <div><i class="fas fa-newspaper"></i></div>
                    <div class="menunm">Job Requirement</div>
                </a>
            </div>

            <div class="nav-item">
                <a id="logoutLink" class="mylink d-flex justify-content-center" 
                    href="<?=base_url()?>employee_controller/Login/logout">
                    <div><i class="fas fa-sign-out-alt"></i></div>
                    <div class="menunm">Logout</div>
                </a>
            </div>
        </div>
    </div>
</footer>

<!-- Your scripts here -->
<script src="<?=base_url()?>Assets/js/jquery.min.js"></script>
<script src="<?=base_url()?>Assets/js/CreateJs/semantic.js"></script>
<script src="<?=base_url()?>Assets/js/CreateJs/sw.js"></script>
<script src="<?=base_url()?>Assets/js/datatables.min.js"> </script>
<script src="<?=base_url()?>Assets/js/main.js"></script>
<script src="<?=base_url()?>Assets/js/slink.js"></script>

<!-- JavaScript to highlight the active link -->
<script>
    $(document).ready(function() {
        const currentUrl = window.location.href;

        // Check each link to see if it matches the current URL
        if (currentUrl.includes("employee_controller/Firms/dashboard")) {
            $('#homeLink').addClass('active');
        } else if (currentUrl.includes("employee_controller/Material/materials")) {
            $('#requirementLink').addClass('active');
        } else if (currentUrl.includes("employee_controller/Search/search")) {
            $('#searchLink').addClass('active');
        } else if (currentUrl.includes("employee_controller/Add_job/add_job")) {
            $('#jobRequirementLink').addClass('active');
        } else if (currentUrl.includes("Login/logout")) {
            $('#logoutLink').addClass('active');
        }
    });
</script>
<!-- <footer class="footer myfooter">
    <div class="container">
        <div class="d-flex justify-content-between mylist ">






            <div class="nav-item">
                <a class="mylink   d-flex justify-content-center active" 
                    href="<?=base_url();?>employee_controller/Firms/dashboard">
                    <div><i class="fas fa-home"></i></div>
                    <div class="menunm">Home</div>
                </a>
            </div>



            <div class="nav-item" style="padding-left: 10px;">
                <a class="mylink  d-flex justify-content-center  "
                    href="<?=base_url();?>employee_controller/Material/materials">
                    <div><i class="fas fa-briefcase"></i></div>
                    <div class="menunm">Requirement</div>

                </a></div>



            <div class="nav-item">
                <a class="mylink myfooticon text-white" href="<?=base_url();?>employee_controller/Search/search"><i
                        class="fas fa-search"></i></a>
            </div>

            <div class="nav-item" style="padding-right: 10px;">
                <a class="mylink d-flex justify-content-center "
                    href="<?=base_url();?>employee_controller/Add_job/add_job">
                    <div><i class="fas fa-newspaper"></i></div>
                    <div class="menunm"> Job Requirement</div>

                </a></div>
            <div class="nav-item">
                <a class="mylink d-flex justify-content-center " href="<?=base_url()?>employee_controller/Login/logout">
                    <div><i class="fas fa-sign-out-alt"></i></div>
                    <div class="menunm">Logout</div>

                </a></div>



        </div>

    </div>
</footer>
<script src="<?=base_url()?>Assets/js/jquery.min.js"></script>

<script src="<?=base_url()?>Assets/js/CreateJs/semantic.js"></script>

<script src="<?=base_url()?>Assets/js/CreateJs/sw.js"></script>


<script src="https://www.appjainbusiness.padmamanisilver.com/web_resources/dist/js/jquery.min.js"></script>

<script src="https://www.appjainbusiness.padmamanisilver.com/Assets/css/semantic.min.js"></script>
<script src="https://www.appjainbusiness.padmamanisilver.com/Assets/js/sw.js"></script>

 





</body>

</html>




<script src="<?=base_url()?>Assets/js/datatables.min.js"> </script>


<script src="<?=base_url()?>Assets/js/main.js"></script>

<script src="<?=base_url()?>Assets/js/slink.js"></script> -->