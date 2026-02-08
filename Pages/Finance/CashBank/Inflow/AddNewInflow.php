<?php
error_reporting(0);
if (!in_array('111_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $TabWindow = $_GET['detail_1'];
    $KeluarMasuk = $_GET['detail_2'];
    $IdNcbHd = $_GET['detail_3'];
    $TipeTransHd = $_GET['detail_4'];
    
    include 'Function/DatePendek.php';

?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>IN | <?php echo $IdNcbHd; ?></title>
        <script src="AdminLte3Library/plugins/jquery/jquery.min.js"></script>
        <script src="AdminLte3Library/plugins/moment/moment.min.js"></script>
        <script src="AdminLte3Library/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="AdminLte3Library/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4>Finance
                            <small class="text-muted">Cash & Bank</small>
                        </h4>
                        <div class="row">
                            <div class="badge badge-success text-xs col-sm-2">I N F L O W</div>
                            <div class="col-sm-6 text-bold">
                                <?php
                                echo '#' . $IdNcbHd;
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Home</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Finance</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=d230&<?php echo ('detail_1=1'); ?>"> Cash & Bank</a></li>
                            <li class="breadcrumb-item active"><?php echo $IdNcbHd; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <div id="pesan-sukses" class="callout callout-success"></div>

                <?php
                require_once 'Payment/FormPayment.php';
                require_once 'Payment/FormDelPayment.php';
                require_once 'Payment/FormPostPayment.php';

                //setting
                require_once 'Setting/Form_RubahBank.php';
                require_once 'Setting/Form_Reopen.php';
                require_once 'Setting/Form_ReopenComplete.php';
                ?>

                <form method="POST" action="Pages/Finance/CashBank/Inflow/SaveIndex.php" autocomplete="off">
                    <input type="text" value="<?php echo $IdNcbHd; ?>" id="IdNcbHd" readonly name="IdNcbHd" hidden>
                    <input type="text" value="<?php echo $TipeTransHd; ?>" id="TipeTransHd" readonly name="TipeTransHd" hidden>

                    <div id="view"><?php include "AddNewInflow_View.php"; ?></div>
                </form>

            </div>
            <script src="Pages/Finance/CashBank/Inflow/AjaxNewInflow.js"></script>
        </section>

    </body>

    </html>

<?php
}
?>