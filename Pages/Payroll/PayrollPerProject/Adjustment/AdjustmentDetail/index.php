<?php

if (!in_array('150_y', $ValidasiAccess)) {
    echo '
        <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
        </div>
    ';
} else {
    $IdProjectDefault = $_GET['detail_1'];
    $IdHd = $_GET['detail_2'];
    $AsalBack = $_GET['detail_3'];

    $q1 = mysqli_query($koneksi, "SELECT 
                                    tr_project.NmProject,
                                    tr_project.AlmtProject,
                                    tr_project_setting.TelegramNotif
                                FROM 
                                    tr_project,
                                    tr_project_setting
                                WHERE 
                                    tr_project.IdProject = tr_project_setting.IdProject AND
                                    tr_project.IdProject = '" . $IdProjectDefault . "'
                                ");

    $data_q1 = mysqli_fetch_array($q1);

    $NmProject = $data_q1['NmProject'];
    $AlmtProject = $data_q1['AlmtProject'];
    $TelegramNotif = $data_q1['TelegramNotif'];

    if (!in_array($IdProjectDefault, $IdProjectAccess)) {
        echo '
                <div class="error-content text-center">
                <br><br>
                <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Projects</h3>
                <p>If you are team member of any project, Please contact your team leader immediately.</p>
            ';
    } else {



?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Adjustment ID <?php echo $IdHd; ?></title>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        </head>

        <body>
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6 ">
                            <?php echo $NmProject; ?><br>
                            <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                        </div>
                        <div class="col-sm-6 text-right">
                            <h4>
                                Payroll
                                <small>Adjustment</small>
                            </h4>
                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none;'><i class="fa-solid fa-house"></i></a></li>
                                <li class="breadcrumb-item">Payroll</li>
                                <li class="breadcrumb-item"><?php echo $NmProject; ?></li>
                                <li class="breadcrumb-item">Adjustment</li>
                                <li class="breadcrumb-item active"><?php echo $IdHd; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <?php
                    require_once "Hujan/Form_AddHujan.php";
                    require_once "Hujan/Form_EditHujan.php";
                    require_once "Hujan/Form_DelHujan.php";
                    ?>


                    <!--<div id="pesan-sukses" class="callout callout-success"></div>-->

                    <form method="POST" action="Pages/Payroll/PayrollPerProject/Adjustment/AdjustmentDetail/Save_all.php" autocomplete="off" id="formTransaksi">
                        <input type="number" id="IdProjectDefault_view" value="<?php echo $IdProjectDefault; ?>" readonly hidden name="IdProjectDefault_view">
                        <input type="text" id="NmProjectDefault_view" value="<?php echo $NmProject; ?>" readonly hidden name="NmProjectDefault_view">
                        <input type="number" id="IdHd_view" value="<?php echo $IdHd; ?>" readonly hidden name="IdHd_view">
                        <input type="text" id="AsalBack_view" value="<?php echo $AsalBack; ?>" readonly hidden name="AsalBack_view">


                        <div id="view">
                            <?php include "view_AdjustmentDetail.php"; ?>
                        </div>
                    </form>
                </div>

                <script src="Pages/Payroll/PayrollPerProject/Adjustment/AdjustmentDetail/Ajax_AdjDetail.js"></script>
            </section>


        </body>


<?php
    }
}
