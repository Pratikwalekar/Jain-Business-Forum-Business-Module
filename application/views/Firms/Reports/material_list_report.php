<head>
    <title>User Report</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.1/css/all.min.css"  />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" />

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.2/css/buttons.dataTables.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            color: #343a40;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #007bff;
        }
        .table {
            border-radius: 5px;
            overflow: hidden;
        }
        .table thead th {
            background-color: #007bff;
            color: white;
        }
        .table tbody tr:hover {
            background-color: #e9ecef;
        }
        .btn-custom {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
            margin: 5px;
            text-decoration: none;
        }
        .btn-custom:hover {
            background-color: #0056b3;
        }
        .btn-group {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <h1>Material Report</h1>

    <div class="row">
        <div class="col-12">
           
            <div class="statement_table checkout_dt" style="margin-top: 5px!important; padding: 10px!important" id="detialview">
                <div class="statement_body">
                    <div class="table-responsive-md">
                        <table class="display table no-footer mt-3" id="example">
                            <colgroup>
                                <col span="5">
                                <col span="1" style="visibility: collapse">
                            </colgroup>
                            <thead>
                                <tr>
                                    <th scope="col">Id</th>
                                    <th scope="col">Material Discription</th>
                                    <th scope="col">Owner</th>
                                    <!-- <th scope="col">Created Date</th> -->
                                    <th scope="col">Mobile No.</th>
                                    <th scope="col">Location</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php  
                                     $counter = 1;
                                    foreach($alldata as $value){
                                       
                                        echo "<tr>";
                                        echo '<td><div class="user_dt_trans"><p>'.$counter.'</p></div></td>';
                                        echo '<td><div class="user_dt_trans"><p>'.$value->materialdescription.'</p></div></td>';
                                        echo '<td><div class="user_dt_trans"><p>'.$value->firmName.'</p></div></td>';
                                        // echo '<td><div class="user_dt_trans"><p>'.$value->created_date.'</p></div></td>';
                                        echo '<td><div class="user_dt_trans"><p>'.$value->mobileNo.'</p></div></td>';
                                        echo '<td><div class="user_dt_trans"><p>'.$value->officeAddress.'</p></div></td>';
                                        echo "</tr>"; 
                                        $counter++;
                                    }
                                ?>

                            </tbody>
                        </table>
                        <div class="btn-group">
                
                <a href="<?=base_url();?>employee_controller/Reports/Report_main" class="btn-custom">
                    <i class="fas fa-reply"></i> Back
                </a>
            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.2/js/dataTables.buttons.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.2/js/buttons.html5.min.js"></script>



    <script>
       $(document).ready(function() {
        // Initialize DataTable with button options
        var table = $('#example').DataTable({
            dom: 'Bfrtip',
            buttons: [
                // Custom PDF button with 'Employee Report' title
                {
                    extend: 'pdfHtml5',
                    text: 'PDF',
                    title: 'Material Report',  // Set the PDF title to "Employee Report"
                    className: 'btn-custom',   // You can apply your custom button style
                    exportOptions: {
                        columns: ':visible',  // Export only visible columns
                    }
                },
                {
                    extend: 'excelHtml5',
                    text: 'Excel',
                    title: 'Material Report',  // Set the Excel file title to "Employee Report"
                    className: 'btn-custom',
                    exportOptions: {
                        columns: ':visible',
                    }
                },
                {
                    extend: 'csvHtml5',
                    text: 'CSV',
                    className: 'btn-custom',
                    exportOptions: {
                        columns: ':visible',
                    }
                },
                {
                    extend: 'copyHtml5',
                    text: 'Clipboard',
                    className: 'btn-custom',
                    exportOptions: {
                        columns: ':visible',
                    }
                }
            ]
        });

        // Bind custom buttons to DataTable actions
    });
    </script>
</body>
