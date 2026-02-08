<?php
include 'Function/DatePendek.php';

if (!in_array('41_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Asset Management</title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm">
                        <h5>ASSET CONTROLS
                            <small class="text-muted">Dashboard</small>
                        </h5>
                    </div>
                    <div class="col-sm">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Asset Management</a></li>
                            <li class="breadcrumb-item"><a href="?page=h200" style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item active">Asset List</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <div id="pesan-sukses" class="callout callout-success"></div>

                <div class="row">

                    <div class="col-sm-2">
                        <?php
                        if (in_array('52_y', $ValidasiAccess) and in_array('52_y', $ValidasiInput)) {
                            echo '<button type="button" class="btn btn-block bg-gradient-primary btn-xs" id="Btn_AddAsset" data-toggle="modal" data-target="#Form_AddAsset">Add New Asset</button>';
                        } else {
                            echo '<button type="button" class="btn btn-block bg-gradient-primary btn-xs disabled">Add New Asset</button>';
                        }
                        ?>
                    </div>


                    <div class="col-sm">

                    </div>

                    <div class="col-sm-1 text-right">
                        <a href="media?page=h001" class="btn btn-outline-info btn-xs col-sm" target="_blank"> Asset List</a>
                    </div>




                    <?php
                    require_once 'Form_ProsesBeli.php';

                    //manual asset
                    require_once 'ManualAsset/Form_AddAsset.php';
                    require_once 'ManualAsset/Form_PostManual.php';
                    require_once 'ManualAsset/Form_DelManual.php';
                    require_once 'ManualAsset/Form_EditManual.php';
                    ?>

                </div>

                <br>

                <div id="view"><?php include "View_Asset.php"; ?></div>

            </div>

            <script src="Pages/AssetManagement/Dashboard/Asset.js"></script>

        </section>
    </body>

    </html>

<?php
}
?>