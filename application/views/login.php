<!DOCTYPE html>

<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Organization</title>

    <!-- manifest meta -->
    <meta name="apple-mobile-web-app-capable" content="">

    <link rel="icon" href="<?= base_url(); ?>Assets/images/Login.png" sizes="32x32" type="image/png">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

    <!-- style -->
    <link rel="stylesheet" id="style" href="<?= base_url('Assets/css/login_css.css'); ?>">

    <!-- fontawesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

    <style>
        .site-button {
            position: relative;
            z-index: 1;
            overflow: hidden;
            vertical-align: middle;
            font-family: "roboto";
            background: var(--common_color);
            color: #fff;
            padding: 10px 20px;
            display: inline-block;
            outline: none;
            cursor: pointer;
            outline: none;
            border-width: 0;
            border-style: solid;
            border-color: transparent;
            line-height: 1.42857;
            border-radius: 12px;
            font-weight: 400;
            text-align: center;
            text-decoration: none !important;
            box-shadow: 0 8px 17px 0 rgba(0, 0, 0, .2), 0 6px 20px 0 rgba(0, 0, 0, .15);
        }

        @media (min-width: 768px) {
            .logincard {
                background: white;
                padding: 20px;
                box-shadow: 0 8px 17px 0 rgba(0, 0, 0, .2), 0 6px 20px 0 rgba(0, 0, 0, .15);
                border-radius: 23px;
                border-left: 4px solid #ed1984;
                border-top: 4px solid #ed1984;
                border-bottom: 4px solid #1878af;
                border-right: 4px solid #1878af;
            }

            .loginbody {
                background-image: url("<?= base_url('Assets/images/loginbg2.avif'); ?>") !important;
                background-size: cover !important;
                background-position: bottom !important;
                background-repeat: no-repeat !important;
            }
        }

        .logonm {
            font-size: 23px;
            font-weight: 900;
            color: var(--common_color);
            font-family: 'Work Sans', sans-serif;
            line-height: 28px;
            text-transform: uppercase;
        }

        .form-control:focus {
            color: #212529;
            background-color: transparent !important;
            border-color: #86b7fe;
            outline: 0;
            box-shadow: none !important;
        }

        a {
            text-decoration: none
        }

        .modal-backdrop {
            background: black !important;
        }

        .mytitle {
            position: relative;
            display: inline-block;
            font-size: 16px;
            line-height: 30px;
            color: #ffffff;
            font-weight: 500;
            padding: 0 25px;
            background-color: var(--common_color);
        }

        .mytitle:before {
            position: absolute;
            top: 0;
            left: 100%;
            border-right: 20px solid transparent;
            border-top: 30px solid var(--common_color);
            content: "";
            border-top-color: var(--common_color);
        }

        .modal-body {
            position: relative
        }

        .modal-body:after {
            content: "";
            position: absolute;
            bottom: -13px;
            right: 46%;
            width: 25px;
            height: 25px;
            background: #fff;
            transform: rotate(45deg);
            z-index: 1;
        }

        .btn-close:focus {
            outline: 0;
            box-shadow: none !important;
            opacity: 1;
        }

        @media(max-width:556px) {
            .modal-content {
                width: 87%;
                margin: 0 auto;
            }
        }
    </style>
</head>
<!-- <div class="container-fluid loader-wrap">
        <div class="row h-100">
            <div class="col-10 col-md-6 col-lg-5 col-xl-3 mx-auto text-center align-self-center">
                <p class="mt-4"><span class="text-secondary">
                        <img src="<?= base_url(); ?>Assets/images/loader.svg" alt="" class="shadow bg-white"
                            style="border-radius:50%" /></span></p>
            </div>
        </div>
    </div> -->
<script>
    var base_path = "<?php echo base_url();?>";
</script>

<!-- Begin page content -->
<main class="container-fluid h-100  ">

    <div class="d-flex justify-content-end p-3" style="gap: 10px;align-items: center;">

        <a href="<?=base_url();?>Project/QRcode" style="border: 2px solid #23376c;
    padding: 2px 14px;
    border-radius: 5px;
    font-weight: 100;
    color: white;
    font-family: 'Open Sans';
    box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
    background: #23376c;">Pay Now</a>


        <a href="<?=base_url();?>Assets/JBFapp.apk" download>
            <img src="<?=base_url();?>Assets/images/Play_store_logo.png" alt=""
                style="height: 40px; padding-right: 10px;cursor:pointer"></a>
    </div>



    <div class="row h-100">
        <div class="col-11 col-sm-11 mx-auto">

        </div>

        <div class="col-10 col-md-6 col-lg-5 d-block d-md-none col-xl-3 mx-auto text-center align-self-center">
            <img src="<?=base_url();?>Assets/images/Login.png" alt="" style="width: 120px;margin-top:10px" />

            <p class=" logonm mb-0"> Jain Business </p>
            <p class=" logonm mb-0">Forum , Sangli</p>



        </div>

        <div class="logincard col-11 col-sm-8 col-md-6 col-lg-5 col-xl-4 mx-auto align-self-center py-4">

            <div class="">
                <img src="<?=base_url();?>Assets/images/Login.png" class="d-none d-md-block mx-auto"
                    style="width: 120px;" /></span></p>

                <h1 class="mb-4 text-center"
                    style="color: #404447;font-family: 'Segoe UI',Arial,sans-serif!important;font-weight: 400;font-size: 31px;">
                    Login to your Account</h1>

                <form id="Form" action="<?= site_url('employee_controller/auth/login') ?>" method="POST"
                    autocomplete="on">

                    <div class="text-center " style="color:red;font-size:16px;font-weight: bold;" id="errorLogin">
                    </div>

                    <div class="form-group form-floating mb-2 is-valid">

                        <input type="number" onKeyPress="if(this.value.length==10) return false;" class="form-control"
                            value="
                   " id="mobileNo" placeholder="mobileNo" name="mobileNo" maxlength="10"
                            onkeypress="return isNumberKey(event,this)">
                        <label class="form-control-label"
                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"
                            for="mobileNo">Mobile No</label>
                    </div>

                    <p style="color:red;font-size:14px;" id="errormobileNo"></p>

                    <div class="form-group form-floating is-invalid mb-2">
                        <input type="password" class="form-control " id="password" name="password"
                            placeholder="Password">

                        <label class="form-control-label" for="password">Password</label>
                        <div id="toggle_pwd" class="fa fa-fw fa-eye field-icon toggle-password" style="color:black">
                        </div>

                    </div>
                    <p id="errorpassword" style="color:red;font-size:14px;"></p>

                    <p class="mb-3 text-end">
                        <a href="javascript:void(0)" style="color:var(--common_color);" class="" data-bs-toggle="modal"
                            data-bs-target="#myModal">
                            <b>Forgot your password?</b>
                        </a>
                    </p>
            </div>
            <div class="col-11 col-sm-11 mt-auto mx-auto py-lg-0 py-4">
                <div class="row ">
                    <div class="col-6 col-md-6 col-xl-6 mx-auto d-grid">

                        <a id="btn_save" name="btn_save" href="javascript:void(0)" class="site-button">Login</a>

                    </div>
                </div>

                <a href="<?=base_url();?>Project/registration">
                    <p class="bottomclick" style="">New Registration Click Here</p>
                </a>

            </div>
            </form>
        </div>
    </div>




    <!-- The Modal -->
    <div class="modal fade" id="myModal">
        <div class="modal-dialog  modal-dialog-centered modal-dialog modal-sm">
            <div class="modal-content" style="border-radius:10px!important">



                <!-- Modal body -->
                <div class="modal-body">

                    <button type="button" class="btn-close float-end" data-bs-dismiss="modal" style="
    margin-top: -10px;
    margin-right: -6px;
"></button>

                    <div style="    display: flex;
    justify-content: center;
    flex-direction: column;
    align-items: center;">
                        <p class="mytitle mb-2" style="text-align:center;">Contact to Admin</p>

                        <p style="font-family: 'Open Sans';
    color: var(--common_color);
    font-weight: 600;"><i class="fas fa-phone-alt"></i> 9021266532</p>

                    </div>
                </div>
            </div>
        </div>
    </div>
</main>


<script src="<?php echo base_url();?>Assets/js/CreateJs/jquery.min.js"></script>

<script src="<?php echo base_url();?>Assets/js/jquery.min.js"></script>
<script src="<?php echo base_url();?>Assets/js/CreateJs/login.js"></script>

<script type="text/javascript">
   $(function () {
       $("#toggle_pwd").click(function () {
           $(this).toggleClass("fa-eye fa-eye-slash");
          var type = $(this).hasClass("fa-eye-slash") ? "text" : "password";
           $("#password").attr("type", type);
       });
   });


   
</script>

</body>

</html>