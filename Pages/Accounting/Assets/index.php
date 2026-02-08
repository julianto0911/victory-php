<?php

if (!in_array('115_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else { 
    $TabWindow = $_GET['detail_1'];
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Assets</title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">

                    <div class="col-sm-6 ">
                        <h4>ACCOUNTING
                            <small class="text-muted">Assets</small><br>
                        </h4>

                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Accounting</a></li>
                            <li class="breadcrumb-item"><a href='?page=k000' style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item active">Assets</li>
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
                    //ASSET JOURNAL
                    include 'AssetJournal/Form_AddJournal.php';
                    include 'AssetJournal/Form_PostJournal.php';
                    include 'AssetJournal/Form_DelJournal.php';

                    //ASSET GROUP
                    include 'AssetGroup/Form_AddGroup.php';
                    include 'AssetGroup/Form_DelGroup.php';
                    include 'AssetGroup/Form_EditGroup.php';

                    ?>

                    <div class="col-sm-2">
                        <!--<a href="media?page=k201&<?php echo ('detail_1=' . $TabWindow); ?>" class="btn btn-outline-info btn-xs col-sm text-white"><i class="fa-solid fa-plus"></i> New Journal</a>-->
                    </div>

                </div>

                <br>

                <div id="view"><?php include "view_Assets.php"; ?></div>
            </div>

            <script src="Pages/Accounting/Assets/Ajax_assets.js"></script>
        </section>


    </body>

    </html>



<?php
}
