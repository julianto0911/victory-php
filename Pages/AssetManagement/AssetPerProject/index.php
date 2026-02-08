<?php
if (!in_array('41_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    
    include 'Function/DatePendek.php';
 
?>

    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Asset</title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm">
                        <h5>ASSET CONTROLS
                            <small class="text-muted">Assets List</small>
                        </h5>
                    </div>
                    <div class="col-sm">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Asset Management</a></li>
                            <li class="breadcrumb-item"><a href="media?page=h200" style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item active">Assets List</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm">

                    </div>
                </div>

                <br>

                <div id="pesan-sukses" class="callout callout-success"></div>

                <input type='number' id='IdProjectDefault' value="<?php echo $IdProject; ?>" hidden>


                <div id="view"><?php include "View_AssetPerProject.php"; ?></div>

            </div>

            <script src="Pages/AssetManagement/AssetPerProject/AjaxPerProject.js"></script>
        </section>
    </body>

    </html>
<?php
}
?>