<?php
error_reporting(0);
if (!in_array('123_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $TabWindow = $_GET['detail_1'];
    $IdIntTrans = $_GET['detail_2'];

    include('Function/DatePendek.php');

    //echo 'TabWindow = ' . $TabWindow . '<br>';
    //echo 'IdIntTrans = ' . $IdIntTrans . '<br>';

?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Internal Transfer <?php echo $IdIntTrans; ?></title>
        <script src="AdminLte3Library/plugins/jquery/jquery.min.js"></script>
        <script src="AdminLte3Library/plugins/moment/moment.min.js"></script>
        <script src="AdminLte3Library/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="AdminLte3Library/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    </head>
    <tbody>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">

                    <div class="col-sm-6 ">
                        <h4>FINANCE
                            <small class="text-muted">Cash & Bank</small><br>
                        </h4>

                        <div class="row">
                            <div class="badge badge-warning text-xs col-sm-2">INTERNAL FLOW</div>
                            <div class="col-sm-6 text-bold">
                                <?php
                                echo '#' . $IdIntTrans;
                                ?>
                            </div>
                        </div>

                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Finance</a></li>
                            <li class="breadcrumb-item"><a href='?page=d200' style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=d230&<?php echo ('detail_1=5'); ?>"> Cash & Bank</a></li>
                            <li class="breadcrumb-item active"><?php echo $IdIntTrans; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <div id="pesan-sukses" class="callout callout-success"></div>

                <form method="POST" action="Pages/Finance/CashBank/InternalFlow/SaveIndex.php" autocomplete="off">
                    <input type="text" value="<?php echo $IdIntTrans; ?>" id="IdIntTrans" readonly name="IdIntTrans" hidden>
                    <div id="view"><?php include "ViewTransfer.php"; ?></div>
                </form>

            </div>

            <script src="Pages/Finance/CashBank/InternalFlow/AjaxTransfer.js"></script>
        </section>


    </tbody>

    </html>

<?php


}
