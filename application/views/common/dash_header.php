<!doctype html>
<html lang="en">



<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="generator" content="">
    <title>Organization</title>

    <!-- manifest meta -->
    <meta name="apple-mobile-web-app-capable" content="">

    <link rel="icon" href="<?=base_url();?>Assets/images/Dashboard/image.png" sizes="32x32" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">

    <link href="<?=base_url();?>Assets/css/dash_style.css" rel="stylesheet" id="style">
    <link href="<?=base_url();?>Assets/css/navbar_css.css" rel="stylesheet">
    <link href="<?=base_url();?>Assets/css/all.min.css" rel="stylesheet">
    <link href="<?=base_url();?>Assets/css/style.css" rel="stylesheet" />
    <script src="<?=base_url();?>Assets/js/jquery-3.3.1.min.js"></script>
    <link href="<?=base_url();?>Assets/css/slink.css" rel="stylesheet">
    

    <link rel="stylesheet" href="<?php echo base_url(); ?>web_resources/dist/css/sweetalert.css">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.1/css/all.min.css"  />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" />

  
<style>
    body {
        font-family: "Roboto", sans-serif;
  font-weight: 700;
  font-style: normal;
}
</style>

   
    
  
   



    
   
    <!-- <script>

        var base_path = "https://www.appjainbusiness.padmamanisilver.com/";
    </script> -->


    <style>
        .sidebar-wrap .sidebar .nav .nav-item .nav-link:focus-visible {
            outline: none !important;

        }
    </style>
</head>

<!--  -->

<body class="body-scroll" id="body" data-page="index">

    <!-- loader section -->
    <div class="container-fluid loader-wrap">
        <div class="row h-100">
            <div class="col-10 col-md-6 col-lg-5 col-xl-3 mx-auto text-center align-self-center">
                <p class="mt-4"><span class="text-secondary"> 
                  <img src="<?=base_url();?>Assets/images/Dashboard/loader.svg" alt="" class="shadow bg-white" style="border-radius:50%"></span></p>
              
            </div>
        </div>
    </div>
    <!-- loader section ends -->

    <!-- Sidebar main menu -->
    <div class="sidebar-wrap  sidebar-overlay">
        <!-- Add pushcontent or fullmenu instead overlay -->
        <div class="closemenu text-muted">Close Menu</div>
        <div class="sidebar ">
            <!-- user information -->
            <div class="row my-3">
                <div class="col-12 profile-sidebar">
                    <div class="clearfix"></div>
                    <div class="circle small one"></div>
                    <div class="circle small two"></div>
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                        viewBox="0 0 194.287 141.794" class="menubg">
                        <defs>
                            <linearGradient id="linear-gradient" x1="0.5" x2="0.5" y2="1"
                                gradientUnits="objectBoundingBox">
                                <stop offset="0" stop-color="#09b2fd" />
                                <stop offset="1" stop-color="#6b00e5" />
                            </linearGradient>
                        </defs>
                        <path id="menubg"
                            d="M672.935,207.064c-19.639,1.079-25.462-3.121-41.258,10.881s-24.433,41.037-49.5,34.15-14.406-16.743-50.307-29.667-32.464-19.812-16.308-41.711S500.472,130.777,531.872,117s63.631,21.369,93.913,15.363,37.084-25.959,56.686-19.794,4.27,32.859,6.213,44.729,9.5,16.186,9.5,26.113S692.573,205.985,672.935,207.064Z"
                            transform="translate(-503.892 -111.404)" fill="rgb(56 88 226 / 49%)" />
                    </svg>

                    <div class="row mt-3">
                        <div class="col-auto">




                            <figure class="avatar avatar-80 rounded-20 bg-white shadow-sm">
                                <a href="<?=base_url();?>employee_controller/Profile/profile" style="color:white;">
                                    <img id="firmphoto" class="firmphoto" name="imgpreview1"
                                        src="<?php echo base_url('Assets/images/profile/') . $profile_photo; ?>"
                                        alt="user" style="cursor: pointer; height:100px; width:80px;" />
                            </figure>
                            </a>
                        </div>

                        <div class="col px-0 align-self-center">
                            <a href="<?=base_url();?>employee_controller/Profile/profile" style="color:white;">
                            
                            <?php if (isset($user)) { ?>    
                                  <h5><?php echo $user->firmName; ?></h5>
                                  <h6 class="mb-2"><a class="text-white" href="javascript:void(0)"><?=$user->mobileNo;?></a></h6>

                        <?php } else { ?>
                            <p>No user data available.</p>
                        <?php } ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- user emnu navigation -->
            <div class="row">
                <div class="col-12">



                    <ul class="nav nav-pills ">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page"
                                href="<?=base_url();?>employee_controller/Firms/dashboard">
                                <div class="avatar avatar-40 icon"><i class="fas fa-home"></i></div>
                                <div class="col">Home</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link " aria-current="page"
                                href="<?=base_url();?>employee_controller/Profile/profile">
                                <div class="avatar avatar-40 icon"><i class="fas fa-user"></i></div>
                                <div class="col">Profile</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a>
                        </li>

                        <li class="nav-item dropdown-btn">
                            <a class="nav-link " href="javascript:void(0)" id="jobpost" tabindex="-1">
                                <div class="avatar avatar-40 icon"><i class="fas fa-briefcase"></i></div>
                                <div class="col">Job Post</div>
                                <div class="arrow"><i class="fas fa-angle-down"></i></div>
                            </a>

                            <div id="jobpostmenu">

                                <ul class="nav nav-pills ">
                                    <li class="nav-item mb-0">
                                        <a class="nav-link" aria-current="page"
                                            href="<?=base_url();?>employee_controller/Add_job/add_job"
                                            style="padding-left: 35px;">
                                            <div class="avatar avatar-40 icon"><i class="fas fa-clipboard"></i></div>
                                            <div class="col">Add Job Post</div>
                                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                        </a>
                                    </li>

                                    <li class="nav-item mb-0">
                                        <a class="nav-link" aria-current="page"
                                            href="<?=base_url();?>employee_controller/Job_details/job_details"
                                            style="padding-left: 35px;">
                                            <div class="avatar avatar-40 icon"><i class="fas fa-edit"></i></div>
                                            <div class="col">Modify job Post</div>
                                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                        </a>
                                    </li>


                                </ul>
                            </div>


                        </li>


                        <li class="nav-item">
                            <a class="nav-link " href="javascript:void(0)" id="materialpost" tabindex="-1">
                                <div class="avatar avatar-40 icon"><i class="fas fa-newspaper"></i></div>
                                <div class="col">Material </div>
                                <div class="arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div id="materialpostmenu">

                                <ul class="nav nav-pills ">
                                    <li class="nav-item mb-0">
                                        <a class="nav-link " aria-current="page"
                                            href="<?=base_url();?>employee_controller/Material/materials"
                                            style="padding-left: 35px;">
                                            <div class="avatar avatar-40 icon"><i class="fas fa-clipboard"></i></div>
                                            <div class="col">Add Material</div>
                                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                        </a>
                                    </li>

                                    <li class="nav-item mb-0">
                                        <a class="nav-link " aria-current="page"
                                            href="<?=base_url();?>employee_controller/Material_details/material_details"
                                            style="padding-left: 35px;">
                                            <div class="avatar avatar-40 icon"><i class="fas fa-edit"></i></div>
                                            <div class="col">Modify Material</div>
                                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                                        </a>
                                    </li>
                                </ul>
                            </div>

                        </li>


                        <li class="nav-item">
                            <a class="nav-link " href="<?=base_url();?>employee_controller/Search/search"
                                tabindex="-1">
                                <div class="avatar avatar-40 icon"><i class="fas fa-search"></i></div>
                                <div class="col">Search </div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a>
                        </li>





                        <li class="nav-item">
                            <a class="nav-link " href="<?=base_url()?>employee_controller/Help_desk/Help_desk"
                                tabindex="-1">
                                <div class="avatar avatar-40 icon"><i class="fas fa-hands-helping"></i></div>
                                <div class="col">Help Desk </div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link " href="<?=base_url()?>employee_controller/Login/logout"
                                tabindex="-1">
                                <div class="avatar avatar-40 icon"><i class="fas fa-sign-out-alt"></i></div>
                                <div class="col">Logout</div>
                                <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                            </a>
                        </li>
                    </ul>


                </div>
            </div>
        </div>
    </div>
    <!-- Sidebar main menu ends -->

    <!-- Begin page -->
    <main class="">

        <!-- Header -->
        <header class="header position-fixed">
            <div class="row">
                <div class="col-auto">
                    <a href="javascript:void(0)" target="_self" class="btn btn-light btn-44 menu-btn">
                        <i class="fas fa-bars" style="line-height: 40px!important;color:var(--common_color)"></i>
                    </a>
                </div>

                <div class="col text-center text-md-end d-none d-md-block d-md-flex loginnm">
                <?php if (isset($user)) { ?>    
                <p>Welcome ,<span><?php echo $user->firmName; ?></span>
                        
                        <?php } else { ?>
                            <p>Jain Business Forum</p>
                        <?php } ?>
                    </span>
                    </p>
                </div>
                <div class="col text-center text-md-end">
                    <div class="logo-small">
                        <img src="<?=base_url();?>Assets/images/logo1.png" alt="" />
                    </div>
                </div>
                <div class="col-auto d-md-none">
                    <a href="javascript:void(0)" target="_self" class="btn btn-light btn-44"
                        style="    visibility: hidden;">
                        <i class="fas fa-bell icon" style="line-height: 40px!important;"></i>
                        <span class="count-indicator"></span>
                    </a>
                </div>
            </div>
        </header>
        <!-- Header ends -->

        <script>
            $(document).ready(function () {
                $('#jobpostmenu').hide();
                $('#jobpost').click(function () {
                    $('#jobpostmenu').slideToggle();

                })

                $('#materialpostmenu').hide();
                $('#materialpost').click(function () {
                    $('#materialpostmenu').slideToggle();

                })
            })

        </script>

        <!---->



        
          