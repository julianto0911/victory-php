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
    $IdMvb = $_GET['detail_2'];
    $AsalTransaksi = $_GET['detail_3'];

    include('Function/DatePendek.php');


?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Manual Bills <?php echo $IdMvb; ?></title>
        <script src="/public/AdminLte3Library/plugins/jquery/jquery.min.js"></script>
        <script src="/public/AdminLte3Library/plugins/moment/moment.min.js"></script>
        <script src="/public/AdminLte3Library/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="/public/AdminLte3Library/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4>Finance
                            <small class="text-muted">Manual Bills</small>
                        </h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="media?page=dashboard" style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Finance</a></li>
                            <li class="breadcrumb-item"><a href="media?page=d200" style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=d240&<?php echo ('detail_1=1'); ?>"> Manual Bills</a></li>
                            <li class="breadcrumb-item active"><?php echo $IdMvb; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <div id="pesan-sukses" class="callout callout-success"></div>

                <?php
                //DOCUMENT
                require_once 'Dokumentasi/Form_AddDoc.php';
                require_once 'Dokumentasi/Form_DelDoc.php';
                //require_once 'Payment/FormPostPayment.php';

                //TAX
                require_once 'Tax/Form_AddTax.php';
                require_once 'Tax/Form_DelTax.php';
                require_once 'Tax/Form_EditTax.php';
                require_once 'Tax/Form_PostTax.php';

                //SETTING
                require_once 'Setting/Form_VoidMvb.php';

                //RETUR
                require_once 'Return/Form_AddReturn.php';
                require_once 'Return/Form_DelReturn.php';
                require_once 'Return/Form_PostReturn.php';

                ?>

                <form method="POST" action="Pages/Finance/ManualBills/List/DetailTransaksi/Save_Index.php" autocomplete="off">
                    <input type="text" value="<?php echo $TabWindow; ?>" id="TabWindow_Index" readonly name="TabWindow_Index" hidden>
                    <input type="text" value="<?php echo $IdMvb; ?>" id="IdMvb_Index" readonly name="IdMvb_Index" hidden>
                    <input type="text" value="<?php echo $AsalTransaksi; ?>" id="AsalTransaksi_Index" readonly name="AsalTransaksi_Index" hidden>

                    <div id="view"><?php include "View_DetailTransaksi.php"; ?></div>
                </form>

            </div>
            <script src="Pages/Finance/ManualBills/List/DetailTransaksi/Ajax_DetailTransaksi.js"></script>
        </section>

    </body>

    </html>

<?php
}
?>