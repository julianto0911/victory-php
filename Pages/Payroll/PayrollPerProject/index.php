<?php


if (!in_array('77_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
    <?php
} else {
    $IdProjectDefault = $_GET['detail_1'];


    //cek project
    if (!in_array($IdProjectDefault, $IdProjectAccess)) {
    ?>
        <div class="error-content text-center">
            <br><br>
            <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You are not a member of this project.</h3>
            <p>If you are team member of any project, Please contact your team leader immediately.</p>
        </div>
    <?php
    } else {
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

        //menambil jumlah data status pending == a
        $q1 = mysqli_query($koneksi, "SELECT
                                                    IdEmployee
                                                FROM
                                                    payroll_ms_employee
                                                WHERE
                                                    StatusInputan in ('a') AND
                                                    IdProject = '" . $IdProjectDefault . "' 
                                            ");
        $JumlahImportMasterData = mysqli_num_rows($q1);

        //menambil jumlah data status pending == b
        $q2 = mysqli_query($koneksi, "SELECT
                                                    IdEmployee
                                                FROM
                                                    payroll_ms_employee
                                                WHERE
                                                    StatusInputan in ('b') AND
                                                    IdProject = '" . $IdProjectDefault . "' 
                                            ");
        $JumlahPendingMasterData = mysqli_num_rows($q2);

        //menambil jumlah data status pending == c
        $q3 = mysqli_query($koneksi, "SELECT
                                                    IdEmployee
                                                FROM
                                                    payroll_ms_employee
                                                WHERE
                                                    StatusInputan in ('c') AND
                                                    IdProject = '" . $IdProjectDefault . "' 
                                            ");
        $JumlahApproveMasterData = mysqli_num_rows($q3);



    ?>
        <!doctype html>
        <html>

        <head>
            <meta charset="utf-8">
            <title>Payroll | <?php echo $NmProject; ?></title>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
            <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
        </head>

        <tbody>
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6 ">
                            <?php echo $NmProject; ?><br>
                            <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                        </div>
                        <div class="col-sm-6 text-right">
                            <h4>
                                <small>PAYROLL</small><br>
                            </h4>

                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none;'><i class="fa-solid fa-house"></i></a></li>
                                <li class="breadcrumb-item"><a href='?page=a100' style='text-decoration: none;'>Payroll</a></li>
                                <li class="breadcrumb-item active"><?php echo $NmProject; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div id="pesan-sukses" class="callout callout-success"></div>

                    <br>

                    <div class="row">
                        <!-- MASTER DATA -->
                        <div class="col-sm-3">

                            <!-- <Master Employee -->
                            <div class="col-sm-12">
                                <div class="small-box bg-info">
                                    <!--
                                    <div class="overlay dark">
                                        <i class="fas fa-3x fa-sync-alt"></i>
                                    </div>
                                    -->
                                    <div class="inner">
                                        <h5>Employee Master</h5>
                                        <div class="row">
                                            <div class="col-sm">
                                                Draft :
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($JumlahImportMasterData, 0, ',', '.'); ?>
                                            </div>
                                        </div>
                                        <div class="row ">
                                            <div class="col-sm">
                                                Approved :
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($JumlahPendingMasterData, 0, ',', '.'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="icon ">
                                        <i class="fa-solid fa-user-check"></i>
                                    </div>
                                    <a href="media?page=a102&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=0'); ?>" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>

                            <!-- Self registation -->
                            <div class="col-sm-12">
                                <div class="small-box bg-info">
                                    <div class="inner">
                                        <h5>Employee Self Registration</h5>
                                        <div class="row">
                                            <div class="col-sm">
                                                &nbsp;
                                            </div>
                                            <div class="col-sm">
                                                &nbsp;
                                            </div>
                                        </div>
                                        <div class="row ">
                                            <div class="col-sm">
                                                &nbsp;
                                            </div>
                                            <div class="col-sm">
                                                &nbsp;
                                            </div>
                                        </div>
                                    </div>
                                    <div class="icon ">
                                        <i class="fa-solid fa-user-plus"></i>
                                    </div>
                                    <a href="media?page=a300&<?php echo ('detail_1=' . $IdProjectDefault); ?>" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                        </div>


                        <!-- TRANSAKSI -->
                        <div class="col-sm-3">
                            <!-- EMPLOYEE TRANSFER -->
                            <div class="col-sm-12">
                                <div class="small-box bg-warning">
                                    <div class="inner">
                                        <h5>Employee Transfer</h5>
                                        <div class="row">
                                            <div class="col-sm">
                                                New draft :
                                            </div>
                                            <div class="col-sm">
                                            </div>
                                        </div>
                                        <div class="row ">
                                            <div class="col-sm">
                                                Waiting Approval :
                                            </div>
                                            <div class="col-sm">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="icon ">
                                        <i class="fa-solid fa-people-arrows"></i>
                                    </div>
                                    <a href="media?page=a210&<?php echo ('detail_1=' . $IdProjectDefault); ?>" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>

                            <!-- LEMBUR REQUEST -->
                            <div class="col-sm-12">
                                <div class="small-box bg-warning">
                                    <div class="inner">
                                        <h5>Overtime Request</h5>
                                        <div class="row">
                                            <div class="col-sm">
                                                New draft :
                                            </div>
                                            <div class="col-sm">
                                            </div>
                                        </div>
                                        <div class="row ">
                                            <div class="col-sm">
                                                Waiting Approval :
                                            </div>
                                            <div class="col-sm">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="icon ">
                                        <i class="fa-solid fa-user-clock"></i>
                                    </div>
                                    <a href="?page=a200&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=2'); ?>" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                        </div>

                        <!-- PERHITUNGAN PERNGGAJINA -->
                        <div class="col-sm-3">

                            <!-- Loan  -->
                            <div class="col-sm-12">
                                <div class="small-box bg-success">
                                    <div class="inner">
                                        <h5>Loan Management </h5>
                                        <div class="row">
                                            <div class="col-sm">
                                                &nbsp;
                                            </div>
                                            <div class="col-sm">
                                                &nbsp;
                                            </div>
                                        </div>
                                        <div class="row ">
                                            <div class="col-sm">
                                                &nbsp;
                                            </div>
                                            <div class="col-sm">
                                                &nbsp;
                                            </div>
                                        </div>
                                    </div>
                                    <div class="icon">
                                        <i class="fa-solid fa-wallet"></i>
                                    </div>
                                    <a href="media?page=a700&<?php echo ('detail_1=' . $IdProjectDefault); ?>" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>

                            <!-- payroll management -->
                            <div class="col-sm-12">
                                <div class="small-box bg-success">
                                    <div class="inner">
                                        <h5>Payroll Management</h5>
                                        <div class="row">
                                            <div class="col-sm">
                                                &nbsp;
                                            </div>
                                            <div class="col-sm">
                                                &nbsp;
                                            </div>
                                        </div>
                                        <div class="row ">
                                            <div class="col-sm">
                                                &nbsp;
                                            </div>
                                            <div class="col-sm">
                                                &nbsp;
                                            </div>
                                        </div>
                                    </div>
                                    <div class="icon ">
                                        <i class="fa-solid fa-hand-holding-dollar"></i>
                                    </div>
                                    <a href="?page=a400&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=1'); ?>" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>

                        </div>

                        <!-- ABSENSI -->
                        <div class="col-sm-3">

                            <div class="col-sm-12">
                                <div class="small-box bg-danger">
                                    <div class="inner">
                                        <h5>Attendance</h5>
                                        <div class="row">
                                            <div class="col-sm">
                                                New draft :
                                            </div>
                                            <div class="col-sm">
                                            </div>
                                        </div>
                                        <div class="row ">
                                            <div class="col-sm">
                                                Waiting Approval :
                                            </div>
                                            <div class="col-sm">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="icon ">
                                        <i class="fa-solid fa-clock"></i>
                                    </div>
                                    <a href="media?page=a500&<?php echo ('detail_1=' . $IdProjectDefault); ?>" class="small-box-footer">View All <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <input type="number" id="IdProjectDefault" value="<?php echo $IdProjectDefault; ?>" readonly hidden>

                <script src="Pages/Payroll/PayrollPerProject/AjaxPayroll.js"></script>

            </section>

        </tbody>
<?php
    }
}
?>