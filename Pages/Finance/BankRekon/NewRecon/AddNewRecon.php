<?php

if (!in_array('124_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else { 
    $IdTrRekonHd = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2'];

?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Reconcile | <?php echo $IdTrRekonHd; ?></title>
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
                            <small class="text-muted">Reconcile</small>
                        </h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none;'>Finance</a></li>
                            <li class="breadcrumb-item"><a href='?page=d200' style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item"><a href='?page=d253' style='text-decoration: none; color:aqua'>Reconcile</a></li>
                            <li class="breadcrumb-item active"><?php echo $IdTrRekonHd; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <!-- Overlay loading -->
                <div id="loadingOverlay1" style="
                                                display: none;
                                                position: fixed;
                                                z-index: 9999;
                                                top: 0; left: 0;
                                                width: 100%; height: 100%;
                                                background-color: rgba(0,0,0,0.5);
                                                text-align: center;
                                                color: white;
                                                font-size: 1.5em;
                                                padding-top: 20%;
                                            ">
                    <div>Processing... Please Wait</div>
                </div>

                <?php
                require("Form_UploadRekor.php");
                require("Form_ArrangeRekor.php");
                require("Form_FinalRekor.php");
                require("Form_ResetRekor.php");
                require("Form_VoidRekon.php");

                //Manual Rekon
                require("Form_ManualRekon.php");
                require("Form_CancelRekon.php");
                require("Form_ManualManyStateToOneGl.php");
                require("Form_MasukVoid.php");
                require("Form_CancelVoid.php");
                require("Form_MasukVoidStat.php");

                ?>

                <div id="pesan-sukses" class="callout callout-success"></div>

                <form method="POST" action="Pages/Finance/BankRekon/NewRecon/Save_ArrangeRekor.php" autocomplete="off" id="formTransaksi1">
                    <input type="text" value="<?php echo $IdTrRekonHd; ?>" id="IdTrRekonHd" readonly name="IdTrRekonHd" hidden>

                    <div id="view"><?php include "AddNewRecon_View.php"; ?></div>
                </form>

            </div>

            <script src="Pages/Finance/BankRekon/NewRecon/AjaxNewRecon.js"></script>
        </section>



    </body>

    </html>



<?php
}
