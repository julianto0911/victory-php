<?php

if (!in_array('154_y', $ValidasiAccess)) {
    echo '
        <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
        </div>
    ';
} else {
    $IdProjectDefault = $_GET['detail_1'];

    $q1 = mysqli_query($koneksi, "SELECT 
                                    tr_project.NmProject,
                                    tr_project.AlmtProject,
                                    ms_payrollocal_setting.ZonaWaktu,
                                    ms_payrollocal_setting.UmurBarcode,
                                    ms_payrollocal_setting.TbmRefreshQr AS UmurBarcodeTbm,
                                    ms_payrollocal_setting.BarcodeAutoRefresh
                                FROM 
                                    tr_project
                                    JOIN ms_payrollocal_setting ON tr_project.IdProject = ms_payrollocal_setting.IdProject  AND ms_payrollocal_setting.StatusLocalSetting = 'Y'
                                WHERE 
                                    tr_project.IdProject = '" . $IdProjectDefault . "' 
                                ");

    $data_q1 = mysqli_fetch_array($q1);
    $NmProject = $data_q1['NmProject'];
    $AlmtProject = $data_q1['AlmtProject'];
    $TelegramNotif = $data_q1['TelegramNotif'];
    $TglHariIni = date('Y-m-d');
    $ZonaWaktu = $data_q1['ZonaWaktu'];
    date_default_timezone_set($ZonaWaktu);

    $UmurBarcode = $data_q1['UmurBarcode'];
    $UmurBarcodeTbm = $data_q1['UmurBarcodeTbm'];
    $BarcodeAutoRefresh = $data_q1['BarcodeAutoRefresh'];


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
            <title>Attendance</title>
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
                                Attendance
                                <span class="badge badge-danger">BETA TEST</span>
                            </h4>

                        </div>
                        <!--
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none;'><i class="fa-solid fa-house"></i></a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none;' href="media.php?page=a100">Payroll</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none;' href="media?page=a101&<?php echo ('detail_1=' . $IdProjectDefault); ?>"><?php echo $NmProject; ?></a></li>
                                <li class="breadcrumb-item active">Attendance</li>
                            </ol>
                        </div>
                        -->
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <?php
                    require_once "Adjustment/Form_AddAdj.php";
                    ?>

                    <div id="pesan-sukses" class="callout callout-success"></div>

                    <input type="text" id="IdProjectTransaksiDefault_view" value="<?php echo $IdProjectDefault; ?>" readonly hidden>
                    <input type="text" id="NmProjectTransaksiDefault_view" value="<?php echo $NmProject; ?>" readonly hidden>
                    <input type="text" id="TglHariIni_view" value="<?php echo $TglHariIni; ?>" readonly hidden>
                    <input type="text" id="TglHariIniKata_view" value="<?php echo datetigadigit($TglHariIni); ?>" readonly hidden>
                    <input type="hidden" id="TimeZoneServer" value="<?php echo $ZonaWaktu; ?>">
                    <input type="hidden" id="UmurBarcode" value="<?php echo $UmurBarcode; ?>">

                    <input type="hidden" id="UmurBarcodeTbm" value="<?php echo $UmurBarcodeTbm; ?>">
                    <input type="hidden" id="BarcodeAutoRefresh" value="<?php echo $BarcodeAutoRefresh; ?>">


                    <div id="view"><?php include "view_attendance.php"; ?></div>
                </div>

                <script src="Pages/Payroll/PayrollPerProject/Attendance/AjaxAttendance.js"></script>

            </section>
        </body>

        </html>
<?php
    }
}
