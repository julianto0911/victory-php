<?php

if (!in_array('141_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $TabWindow = $_GET['detail_1'];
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
                        <h5>ASSET MANAGEMENT
                            <small class="text-muted">Onsite Request</small>
                        </h5>
                    </div>
                    <div class="col-sm">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Asset Management</a></li>
                            <li class="breadcrumb-item"><a href="?page=h200" style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item active">Onsite Request</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <div id="pesan-sukses" class="callout callout-success"></div>

                <div class="row">
                    <div class="col-sm">
                        <a href="media?page=h103" class="btn btn-primary">New Request</a>
                    </div>
                    <?php
                    require_once 'Form_Proses.php';
                    ?>
                </div>

                <br>

                <div id="view"><?php include "View_OnsiteRequest.php"; ?></div>

            </div>

            <script src="Pages/AssetManagement/OnSiteRequest/Ajax_OnsiteRequest.js"></script>

        </section>
    </body>

    </html>

<?php
}
?>