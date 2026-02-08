<?php
if (!in_array('113_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    
    include('Function/DatePendek.php');
 
    $IdInvHd = isset($_GET['detail_1']) ? $_GET['detail_1'] : '';
    $AsalTransaksi = isset($_GET['detail_2']) ? $_GET['detail_2'] : '';
    $TabWindow = isset($_GET['detail_5']) ? $_GET['detail_5'] : '';

    //echo 'IdInvHd = ' . $IdInvHd . '<br>';
    //echo 'TabWindow = ' . $TabWindow . '<br>';

?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Sales Invoice <?php echo $IdInvHd; ?></title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4>Finance
                            <small class="text-muted">Sales Invoice</small>
                        </h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Finance</a></li>
                            <li class="breadcrumb-item"><a href='?page=d200' style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item"><a href='?page=d250' style='text-decoration: none; color:aqua'>Sales Invoice</a></li>
                            <li class="breadcrumb-item active"><?php echo $IdInvHd; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <?php
                include 'Form_AddRev.php';
                include 'Form_DelRev.php';
                include 'Form_PostRev.php';
                ?>


                <form method="POST" action="Pages/Finance/SalesInvoice/NewInv/Save_Index.php" autocomplete="off">
                    <div id="view"><?php include "NewInvoice_View.php"; ?></div>
                </form>
            </div>

            <script src="Pages/Finance/SalesInvoice/NewInv/Ajax_Inv.js"></script>
        </section>

    </body>

    </html>
<?php
}
