<?php

if (!in_array('115_y', $ValidasiInput)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    include('Function/DatePendek.php');
 
    $TabWindow = $_GET['detail_1'];
    $IdGlHd = $_GET['detail_2'];

?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Journal <?php echo $IdGlHd; ?></title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">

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
                        <h4>ACCOUNTING
                            <small class="text-muted">Manual Journal</small>
                        </h4>
                        <div class="row">
                            <div class="col-sm-6 text-bold">
                                <?php
                                echo '#' . $IdGlHd;
                                ?>
                            </div>
                        </div>

                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Accounting</a></li>
                            <li class="breadcrumb-item"><a href='?page=k000' style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=k100&<?php echo ('detail_1=1'); ?>"> Manual Journal</a></li>
                            <li class="breadcrumb-item active"><?php echo $IdGlHd; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <div id="pesan-sukses" class="callout callout-success"></div>

                <?php
                require_once 'Setting/Form_VoidMj.php';
                require_once 'Duplicate/Form_Duplikat.php';
                ?>

                <form method="POST" action="Pages/Accounting/ManualJournal/SaveIndex.php" autocomplete="off">
                    <input type="text" value="<?php echo $TabWindow; ?>" id="TabWindow" name="TabWindow" readonly hidden>
                    <input type="text" value="<?php echo $IdGlHd; ?>" id="IdGlHd" name="IdGlHd" readonly hidden>

                    <div id="view"><?php include "AddNewJournal_view.php"; ?></div>
                </form>

            </div>
            <script src="Pages/Accounting/ManualJournal/Ajax_ManualJournal.js"></script>
        </section>
    </body>

    </html>
<?php
}
