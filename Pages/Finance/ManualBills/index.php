<?php
error_reporting(0);
if (!in_array('112_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $TabWindow = $_GET['detail_1'];
    include('Function/DatePendek.php');
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manual Bills</title>
        <script src="/public/AdminLte3Library/plugins/jquery/jquery.min.js"></script>
        <script src="/public/AdminLte3Library/plugins/moment/moment.min.js"></script>
        <script src="/public/AdminLte3Library/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="/public/AdminLte3Library/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">

                    <div class="col-sm-6 ">
                        <h4>FINANCE
                            <small class="text-muted">Manual Bills</small><br>
                        </h4>

                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Finance</a></li>
                            <li class="breadcrumb-item"><a href='?page=d200' style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item active">Manual Bills</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <div id="pesan-sukses" class="callout callout-success"></div>

                <div class="row">
                    <?php
                    include 'Pages/Finance/ManualBills/List/Form_AddNew.php';
                    //include 'Pages/Finance/ManualBills/List/Form_EditMvb.php';
                    //include 'Pages/Finance/ManualBills/List/Form_DelMvb.php';
                    //include 'Pages/Finance/ManualBills/List/Form_SubmitMvb.php';
                    //include 'Pages/Finance/ManualBills/List/Form_UnSubmitMvb.php';
                    ?>

                    <div class="col-sm-2">
                        <a data-toggle="modal" data-target="#Form_AddNew" class="btn btn-outline-info btn-xs col-sm text-white" id="Btn_AddNew"> <i class="fa-solid fa-plus"></i> Add New Transaction</a>
                    </div>
                </div>

                <br>

                <div id="view"><?php include "View_ManualBills.php"; ?></div>
            </div>

            <script src="Pages/Finance/ManualBills/AjaxManualBills.js"></script>
        </section>


    </body>

    </html>



<?php
}
