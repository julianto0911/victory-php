<?php
if (!in_array('141_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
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
                            <li class="breadcrumb-item"><a href="?page=h100&<?php echo ('detail_1=1'); ?>" style='text-decoration: none; color:aqua'>Onsite Request</a></li>
                            <li class="breadcrumb-item active">New</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <br><br><br><br><br>
                <div class="row text-center">
                    <div class="col-sm">
                        <h3>Click here to start a new QR code scan</h3>
                    </div>
                </div>

                <br>

                <div class="row text-center">
                    <div class="col-sm">
                        <?php
                        if (in_array('141_y', $ValidasiInput)) {
                            echo '
                                <a class="btn btn-app" href="TestKamera.php">
                                    <i class="fas fa-camera"></i> Open
                                </a>
                            ';
                        } else {
                            echo '
                                <a class="btn btn-app disabled">
                                    <i class="fas fa-camera"></i> Open
                                </a>
                            ';
                        }
                        ?>
                    </div>
                </div>



            </div>
        </section>
    </body>

    </html>


<?php
}
?>