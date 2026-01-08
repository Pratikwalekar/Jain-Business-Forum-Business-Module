<link href="https://cdn.datatables.net/2.1.5/css/dataTables.dataTables.min.css" rel="stylesheet">

<script src="https://cdn.datatables.net/2.1.5/js/dataTables.min.js"></script>


<style>
    .checkout_dt {
        margin-top: 30px !important;
    }

    .statement_table {
        float: left;
        width: 100%;
        background: #fff;
        margin-top: 80px;
        /* border: 1px solid #e5e5e5; */


    }

    @media (max-width: 778.98px) {
        .table-responsive-md {
            display: block;
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
    }

    .statement_body .table {
        margin-bottom: 0 !important;
        color: #242424;
    }

    .table {
        width: 100%;
        margin-bottom: 1rem;
        color: #212529;
    }

    table {
        border-collapse: collapse;
    }

    table {
        border-collapse: collapse;
        border-spacing: 0;
    }

    .statement_body .table thead th {
        vertical-align: bottom;
        border-bottom: 0 !important;
        font-size: 14px;
        font-weight: 500;
        color: #242424;
        font-family: 'Roboto', sans-serif;
        padding: 15px 20px;
    }


    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(0, 0, 0, .05);
    }


    .statement_body .table td,
    .table th {
        padding: 7px 20px !important;
        vertical-align: middle !important;
        border-top: 0 !important;
    }

    @media(min-width:767px) {

        .statement_body .table td,
        .table th {
            padding: 11px 20px !important;

        }

        .statement_table {
            padding: 20px !important;
        }
    }

    .pd {
        font-size: 13px;
        font-weight: 400;
        color: #888888;
        font-family: inherit;
        margin-bottom: 0;
        color: black;
    }

    p {

        margin: 0 0 1em;
        line-height: 1.4285em;

    }

    .cards {
        box-shadow: 2px 3px 6px 0 rgba(0, 0, 0, .2), 0 6px 20px 0 rgba(0, 0, 0, .15);
        border-radius: 10px;

    }

    .sc ::-webkit-scrollbar-thumb {
        background-color: #324d9d !important
    }

    .sc ::-webkit-scrollbar {
        -webkit-appearance: none;
        width: 5px;
        height: 7px !important;
    }

    .sc ::-webkit-scrollbar-track {
        background: rgba(0, 0, 0, .1);
        border-radius: 7px !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        color: white !important;

    }

    table thead {
        background: #ededed !important;
    }

    .arrows {
        font-size: 16px;
        font-family: 'Poppins';
        font-weight: bold;
    }

    .arrows i {
        border-radius: 50%;
        height: 25px;
        width: 25px;
        font-size: 18px;
        line-height: 25px;
        text-align: center;
        transition: 0.4s;
    }

    .arrows:hover i {
        background: #c0c0c0a1;
        border-radius: 50%;
        height: 25px;
        width: 25px;
        line-height: 25px;
        text-align: center;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0.5em 2px !important;
    }

    .dataTables_info {
        font-size: 14px !important;
        font-weight: 400 !important;
        font-family: 'Poppins' !important;
        margin-bottom: 0;
        color: black;
    }

    .page-item.active .page-link {
        z-index: 3;
        color: #fff;
        background-color: var(--common_color);
        border-color: var(--common_color);
    }

    .pagination {
        font-size: 14px;
    }

    .dataTables_filter label input {
        border-radius: 4px !important;
        padding: 5px 14px !important;
    }
</style>




<div class="main-container container sc">



    <div class="col-12 cards py-3 px-2">

        <div class="main-heading bids_heading">
            <h2>Bloodgroup List</h2>
            <div class="line-shape1 d-md-none">
                <img src="<?=base_url()?>Assets/images/Dashboard/line.svg" alt="">
            </div>
        </div>


        <div class=" mx-auto row">

            <div class="responsive-search col-8 col-md-12 col-lg-12">
            <div class=" mx-auto row">

            <div class="responsive-search col-8 col-sm-6 col-xs-6 col-md-6 col-xl-6 col-lg-8">
                <div class="form-group">

                    <select class="rsp-search form-select" name="bloodgroup" id="searchbox">
                    <option value="0">--Select--</option>
                        
                    <option value="1">A+</option>

                        <option value="2">A-</option>
                        <option value="3">B+</option>
                        <option value="4">B-</option>
                        <option value="5">AB+</option>
                        <option value="6">AB-</option>
                        <option value="7">O+</option>
                        <option value="8">O-</option>
                    </select>
                    <div class="ms-panel-body">
                    <!-- <div class="main_row">
                    <div class="icon">
                            <i class="fa fa-file-excel-o icon_hover" onclick="exportToExcel()" style="color: #17179e;font-size: 20px;cursor:pointer"></i>
                            <i class="fa fa-file-pdf-o icon_hover" onclick="exportToPDF()" aria-hidden="true" style="color: red;font-size: 20px;padding-left: 6px;cursor:pointer"></i>
                            <i class="fa fa-print icon_hover" onclick="printReport()" aria-hidden="true" style="font-size: 20px;padding-left: 6px;cursor:pointer"></i>
                        </div>

                </div> -->
            </div>

            </div>
            </div>

            <div class="col-4 text-center col-md-2 mt-0 pt-0">
                <a href="javascript:void(0)" type="button" id="btn_save" style="padding: 6px 20px"
                    class="site-button">Search</a>
            </div>

        </div>


        
        <div class="row mt-3">





            <div class="col-12 col-md-12 col-xl-12 col-lg-12">


                <div class="statement_table   checkout_dt" style="margin-top:5px!important;padding:10px 2px!important"
                    id="detialview">
                    <div class="statement_body">

                        <div id="maintable">

                        </div>
                        <div class="table-responsive-md" style="overflow-y:hidden!important;">

                            <table class="display table  no-footer mt-3" id="example">
                                <thead style="background:#ededed!important;">
                                    <!-- <tr>
										  <th scope="col" style="background:#ededed!important"> Profile
                                          </th>
										  <th scope="col" style="background:#ededed!important" style="width:500px!important">Name</th>
										
                                          <th scope="col" style="background:#ededed!important">Mobile No</th>
										  <th scope="col" style="background:#ededed!important">Loction</th>
                                      
										</tr> -->
                                </thead>

                                <tbody id="tabledata">



                                </tbody>


                            </table>
                        </div>
                    </div>


                </div>
                                        

                <img src="Assets/img/loader.svg" alt="" id="loadershow" class="shadow bg-white"
                    style="position:absolute;top:65%;right:47%;bottom:0;border-radius:50%">



            </div>

            <p class="bottomclick" onclick="history.back()"><i class="fas fa-reply"></i> &nbsp;Back</p>


        </div>
    </div>


</div>
<!-- main page content ends -->


</main>
<!-- Page ends-->




<script>
var base_path = "<?php echo base_url();?>";
 $(document).ready(function(){
 $('#loadershow').hide();
     $('#detialview').hide();
         $("#btn_save").click(function(){
             $('#loadershow').show();
 
 
             //here we will run an ajax request
             var firmCategory = $('#searchbox').val(); 
 
        
 
             $.ajax({
 
                 url:base_path + "employee_controller/Firm_category/getdata",
                 
                 method: "POST",
 
                 data:{ 
                    'firmid': firmCategory,
                 
                 },
               
                 // dataType:'JSON',
 
                 beforeSend: function(){
                      $('#loadershow').show();
                  },
                  success: function(res){
    setTimeout(() => {
        $('#loadershow').hide();
    }, "1000");

   $('#Storedata').empty(); 
$('#maintable').empty(); 

$('#maintable').append('<div class="table-responsive-md" id="tabls" style="border-collapse: collapse;"><table id="Storedata" class="display table mt-3"></table></div>');

    console.log(res); // Log the raw response

    try {
        var data = JSON.parse(res);
        console.log(data); // Log the length of the data array
        $('#example').hide(); 
        $('#detialview').show();

        if (data && data.length > 0) {
            var dataSet6 = [];
            for (var i = 0; i < data.length; i++){
                console.log(data[i]['Id']);
                var id = data[i]['Id'];
                var abc = base_path + "Profile/getbyId/" + id;

                dataSet6[i] = [
                    '<div><a class="btn btn-default myview" href="'+abc+'">View</a></div>',
                    '<div class="pd">'+data[i]['firmName']+'</div>',
                    '<div class="pd">'+data[i]['ownerName']+'</div>',
                    '<div class="pd">'+data[i]['mobileNo']+'</div>',
                    '<div class="pd">'+data[i]['officeAddress']+'</div>',
                    '<div class="pd">'+data[i]['services']+'</div>'
                ];
            }

            var tableOne = $('#Storedata').DataTable({
                data: dataSet6,
                columns: [
                    { title: "" },
                    { title: "Firm Name" },
                    { title: "Owner Name" },
                    { title: "Mobile No" },
                    { title: "Location" },
                    { title: "Services", visible: false }
                ]
            });
        } else {
            $('#Storedata').empty();

            Swal.mixin({
                toast: true,
                icon: 'error',
                title: 'General Title',
                animation: false,
                position: 'center',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            }).fire({
                title: 'Sorry No Data Found',
                icon: 'error'
            });

            $('#detialview').hide();
        }
    } catch (error) {
        console.error('Error parsing JSON:', error);
        alert('An error occurred while processing the data');
    }
}

             });
 
         });
     });
 </script>
 
 
<!-- <script>
    var base_path = "<?php echo base_url(); ?>";

    $(document).ready(function () {
        $('#loadershow').hide();
        $('#detialview').hide();

        $("#btn_save").click(function () {
            $('#loadershow').show();

            // Run AJAX request
            var bloodgroup = $('#searchbox').val();
            console.log(bloodgroup);

            $.ajax({
                url: base_path + "employee_controller/Firm_category/getdata_blood",
                method: "POST",
                data: {
                    'bloodgroup': bloodgroup
                },
                dataType: 'json', 
                beforeSend: function () {
                    $('#loadershow').show();
                },
                success: function (res) {
                    $('#loadershow').hide();
                    $('#Storedata').empty();
                    $('#maintable').empty();

                    console.log("AJAX Response:", res);

                    // Check if response is an array and has at least one object
                    if (Array.isArray(res) && res.length > 0) {
                        $('#maintable').append(
                            '<div class="table-responsive-md" id="tabls" style="border-collapse: collapse;"><table id="Storedata" class="display table mt-3"></table></div>'
                            );
                            

                        var dataSet6 = res.map(function (item) {
                            var viewUrl = base_path +
                                "employee_controller/Employee_list/employee_profile/" +
                                item.Id;
                            return [
                                '<div><a class="btn btn-default myview" href="' +
                                viewUrl + '">View</a></div>',
                                // '<div class="pd">' + item.firmName + '</div>',
                                '<div class="pd">' + item.ownerName + '</div>',
                                '<div class="pd">' + item.mobileNo + '</div>',
                                '<div class="pd">' + item.officeAddress +
                                '</div>',
                                '<div class="pd">' + item.bloodgroup + '</div>',

                                '<div class="pd">' + item.bloodgroup + '</div>'
                            ];
                        });

                        // Initialize or reinitialize DataTable
                        if ($.fn.DataTable.isDataTable('#Storedata')) {
                            $('#Storedata').DataTable().clear().destroy();
                        }

                        $('#Storedata').DataTable({
                            data: dataSet6,
                            columns: [{
                                    title: ""
                                },
                                // {
                                //     title: "Firm Name"
                                // },
                                {
                                    title: "Owner Name"
                                },
                                {
                                    title: "Mobile No"
                                },
                                {
                                    title: "Address"
                                },
                                {
                                    title: "Bloodgroup"
                                },
                               
                                {
                                    title: "Services",
                                    visible: false
                                }
                            ]
                        });

                        $('#detialview').show();
                    } else {
                        // Handle empty data case
                        $('#Storedata').empty();
                        Swal.fire({
                            title: 'Sorry No Data Found',
                            icon: 'error',
                            timer: 3000,
                            position: 'center',
                            showConfirmButton: false
                        });
                        $('#detialview').hide();
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.error("AJAX Error:", textStatus, errorThrown);
                    $('#loadershow').hide();
                    Swal.mixin({
                        toast: true,
                        icon: 'error',
                        title: 'General Title',
                        animation: false,
                        position: 'center',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal
                            .stopTimer);
                            toast.addEventListener('mouseleave', Swal
                                .resumeTimer);
                        }
                    }).fire({
                        title: 'Sorry No Data Found',
                        icon: 'error'
                    });
                }
            });
        });
    });
</script>
<script>

$(document).ready(function() {
    // Initialize DataTable with buttons
    var table = $('#example').DataTable({
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                title: 'Business Details',
                exportOptions: {
                    modifier: {
                        page: 'all' // Export all pages
                    },
                    columns: [1, 2]
                }
            },
            {
                extend: 'pdfHtml5',
                title: 'Business Details',
                exportOptions: {
                    modifier: {
                        page: 'all' // Export all pages
                    },
                    columns: [1, 2]
                }
            },
            {
                extend: 'print',
                title: 'Business Details',
                exportOptions: {
                    modifier: {
                        page: 'all' // Print all pages
                    },
                    columns: [1, 2]
                },
                customize: function (win) {
                    // Center the title by applying CSS styles
                    $(win.document.body).css('text-align', 'center');

                    // Optionally, you can also adjust the table's layout
                    $(win.document.body).find('thead').addClass('compact').css({
                        'margin': '0 auto', // Center the table on the page
                        'text-align': 'center'
                    });

                    // Optionally, you can style the header specifically
                    $(win.document.body).find('h1').css({
                        'text-align': 'center', // Center the title heading
                        'font-size': '18pt',    // Optional: increase title size
                    });
                }
            }
        ]
    });
    
    // Logging the table instance for debugging
    console.log(table); // Check if this logs the DataTable instance correctly

    // Function to trigger Excel export
    window.exportToExcel = function() {
        table.button(0).trigger(); // Trigger Excel export
    };

    // Function to trigger PDF export
    window.exportToPDF = function() {
        table.button(1).trigger(); // Trigger PDF export
    };

    // Function to trigger Print
    window.printReport = function() {
        table.button(2).trigger(); // Trigger Print
    };
});

</script> -->