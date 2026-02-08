<?php 
// Include database connection and required files FIRST (before using decode() function)
// Use __DIR__ to get absolute path from this file's location
// Use require_once/include_once to prevent redeclaration errors
require_once(__DIR__ . '/../../../../Connection/DbaConnection.php');
require_once(__DIR__ . '/../../../../Library/inc.session.php'); 
require_once(__DIR__ . '/../../../../Function/DatePendek.php');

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

?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>OUT <?php echo $IdNcbHd; ?></title>
        <script src="AdminLte3Library/plugins/jquery/jquery.min.js"></script>
        <script src="AdminLte3Library/plugins/moment/moment.min.js"></script>
        <script src="AdminLte3Library/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="AdminLte3Library/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">

        <style>
            blockquote.quote-info {
                border-left: 3px solid #17a2b8;
                padding-left: 1rem;
                margin: 1rem 0;
            }

            blockquote.quote-danger {
                border-left: 3px solid #17a2b8;
                padding-left: 1rem;
                margin: 1rem 0;
            }
        </style>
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
                            <div class="badge badge-danger text-xs col-sm-2">O U T F L O W</div>
                            <div class="col-sm-6 text-bold">
                                <?php
                                echo '#' . $IdNcbHd;
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none;'>Finance</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=d230&<?php echo ('detail_1=2'); ?>"> Cash & Bank</a></li>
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
                require_once 'views/forms/payment_forms.php';

                //setting
                require_once 'views/forms/setting_forms.php';
                ?>

                <form method="POST" action="Pages/Finance/CashBank/Outflow/controllers/OutflowController.php" autocomplete="off">
                    <input type="text" value="<?php echo $IdNcbHd; ?>" id="IdNcbHd" readonly name="IdNcbHd" hidden>
                    <input type="text" value="<?php echo $TipeTransHd; ?>" id="TipeTransHd" readonly name="TipeTransHd" hidden>


                    <div id="view"><?php include "views/detail.php"; ?></div>
                </form>

            </div>
            <script src="Pages/Finance/CashBank/Outflow/assets/js/outflow.js"></script>
        </section>



    </body>

    </html>
<?php
}
?>