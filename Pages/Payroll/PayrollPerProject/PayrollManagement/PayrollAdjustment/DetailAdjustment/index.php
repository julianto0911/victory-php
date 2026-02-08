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
    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    $var2 = substr(($_SERVER['REQUEST_URI']), 35);
    $var5 = $var4 . $var2;

    $IdProjectDefault = $_GET['detail_1'];
    $IdHd = $_GET['detail_2'];
    $AsalBack = $_GET['detail_3'];

    include('Function/TglBulanTahun.php');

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
                                <li class="breadcrumb-item"><a style='text-decoration: none;' href="media.php?page=a100">Payroll</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none;' href="media?page=a101&<?php echo ('detail_1=' . $IdProjectDefault); ?>"><?php echo $NmProject; ?></a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none;' href="media?page=a400&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=5'); ?>">Payroll Management</a></li>
                                <li class="breadcrumb-item active"><?php echo $IdHd; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <?php
                    require_once('Form_AddKategori.php');
                    require_once('Form_AddDetail.php');
                    require_once('Form_DelDetail.php');
                    require_once('Form_DelAllDetail.php');


                    require_once('Form_DelAdj.php');
                    require_once('Form_SubmitAdj.php');
                    require_once('Form_UnsubmitAdj.php');
                    require_once('Form_PostAdj.php');
                    ?>

                    <input type="number" id="IdProjectDefault_view" value="<?php echo $IdProjectDefault; ?>" readonly hidden>
                    <input type="text" id="NmProjectDefault_view" value="<?php echo $NmProject; ?>" readonly hidden>
                    <input type="number" id="IdHd_view" value="<?php echo $IdHd; ?>" readonly hidden>
                    <input type="text" id="AsalBack_view" value="<?php echo $AsalBack; ?>" readonly hidden>


                    <div id="view"><?php include "view_AdjustmentDetail.php"; ?></div>
                </div>

                <script src="Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollAdjustment/DetailAdjustment/Ajax_DetailAdj.js"></script>
            </section>

        </body>

        </html>
<?php
    }
}
