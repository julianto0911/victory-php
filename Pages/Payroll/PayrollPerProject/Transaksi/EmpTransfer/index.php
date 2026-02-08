<?php

if (!in_array('102_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
    <?php
} else {
    include "Function/DatePendek.php";

    $IdProjectDefault = $_GET['detail_1'];

    //echo 'IdProjectDefault = ' . $IdProjectDefault;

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
    ?>
        <!doctype html>
        <html>

        <head>
            <meta charset="utf-8">
            <title>Transaction | <?php echo $NmProject; ?></title>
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
                                PAYROLL
                                <small>Transaction</small><br>
                            </h4>

                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none;'><i class="fa-solid fa-house"></i></a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none;' href="media.php?page=a100">Payroll</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none;' href="media?page=a101&<?php echo ('detail_1=' . $IdProjectDefault); ?>"><?php echo $NmProject; ?></a></li>
                                <li class="breadcrumb-item active">Employee Transfer</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <div class="row">

                        <div class="col-sm-2">
                            <button type="button" class="btn btn-block btn-info btn-sm" id="Btn_Add" data-toggle="modal" data-target="#Form_Add" onclick="AddTransfer();">Add New Transfer</button>
                        </div>

                        <?php
                        require_once 'Form_Add.php';
                        require_once 'Form_Edit.php';
                        require_once 'Form_Del.php';
                        require_once 'Form_Submit.php';
                        require_once 'Form_View.php';
                        require_once 'Form_Unsubmit.php';
                        require_once 'Form_Post.php';
                        require_once 'Form_Approve.php';
                        ?>

                    </div>

                    <br>

                    <div id="pesan-sukses" class="callout callout-success"></div>

                    <div id="view"><?php include "View_EmpTransfer.php"; ?></div>

                </div>

                <!-- default value -->
                <input type="number" id="IdProjectDefault_view" value="<?php echo $IdProjectDefault; ?>" hidden readonly>
                <input type="text" id="NmProjectDefault_view" value="<?php echo $NmProject; ?>" readonly hidden>
                <input type="text" id="TglToday_view" value="<?php echo date('d-m-Y'); ?>" hidden readonly>

                <script src="Pages/Payroll/PayrollPerProject/Transaksi/EmpTransfer/Ajax_EmpTransfer.js"></script>

            </section>


            <!-- add new -->
            <script>
                function AddTransfer() {
                    $("#PesanError_Add, #Loading_Add, #BtnReset_Add, #AddDetail1Div, #AddDetail2Div").hide();
                    $("#ModalTitle_Add").html("Add New Transfer");
                    $('#Form_Add').modal({
                        backdrop: 'static',
                        keyboard: false
                    });

                    var IdProjectDefault_view = $("#IdProjectDefault_view").val();
                    $("#IdProjectDefault_FormAdd").val(IdProjectDefault_view).attr("readonly", "readonly");

                    var TglToday_view = $("#TglToday_view").val();
                    $("#TglTrTransfer_FormAdd").val(TglToday_view);

                }
            </script>

    <?php
    }
}
