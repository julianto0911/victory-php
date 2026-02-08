<?php

if (!in_array('146_y', $ValidasiAccess)) {
    echo '
            <div class="error-content text-center">
            <br><br>
            <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
            <p>If you are team member of any project, Please contact your team leader immediately.</p>
            </div>
        ';
} else {
    $IdProjectDefault = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2'];

    include('Function/DatePendek.php');
    include('Function/TglBulanTahun.php');
    include('Function/TglFinger.php');
    include('Function/getPeriodePayroll.php');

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
                <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Projectssssssssssssssss</h3>
                <p>If you are team member of any project, Please contact your team leader immediately.</p>
            ';
    } else {
?>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Payroll Management</title>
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
                                PAYROLL
                                <small>Management</small><br>
                            </h4>

                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none;'><i class="fa-solid fa-house"></i></a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none;' href="media.php?page=a100">Payroll</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none;' href="media?page=a101&<?php echo ('detail_1=' . $IdProjectDefault); ?>"><?php echo $NmProject; ?></a></li>
                                <li class="breadcrumb-item active">Payroll Management</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <?php
                    //Schedule setting
                    require_once "Jadwal/Form_AddSlot.php";
                    require_once "Jadwal/Form_EditSlot.php";
                    require_once "Jadwal/Form_DelSlot.php";

                    //Shift assignment
                    require_once "ShiftAssign/Form_AddNewAssign.php";

                    //PAYROLL PROCESSING
                    require_once "PayrollProcessing/Form_AddNew.php";

                    //PAYROLL ADJUSTMENT
                    require_once "PayrollAdjustment/Form_AddAdj.php";

                    ?>

                    <div id="pesan-sukses" class="callout callout-success"></div>

                    <input type="text" id="IdProjectTransaksiDefault_view" value="<?php echo $IdProjectDefault; ?>" readonly hidden>
                    <input type="text" id="NmProjectTransaksiDefault_view" value="<?php echo $NmProject; ?>" readonly hidden>

                    <div id="view"><?php include "view_PayMan.php"; ?></div>
                </div>

                <script src="Pages/Payroll/PayrollPerProject/PayrollManagement/Ajax_PayMan.js"></script>
            </section>
        </body>

        </html>
<?php
    }
}
