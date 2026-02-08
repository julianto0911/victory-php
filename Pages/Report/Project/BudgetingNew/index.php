<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Report | Budgeting</title>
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
                    <h5>REPORT
                        <small class="text-muted">Budgeting</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Report</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                        <li class="breadcrumb-item active">Budgeting</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php
            //45
            if (!in_array('45_y', $ValidasiAccess)) {
                echo '<div class="error-content text-center">';
                echo '<br><br>';
                echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
                echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
                echo '</div>';
            } else {
                $TabWindow = 0;
            ?>
                <div id="view"><?php include "View_Budgeting.php"; ?></div>
            <?php
            }
            ?>
        </div>
    </section>
</body>

</html>