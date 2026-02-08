<?php

if (!in_array('73_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Menu</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
    <?php
} else { 

    $IdProject = $_GET['detail_1'];
    $NoTransaksi = $_GET['detail_2'];
    $AsalTransaksi = $_GET['detail_3'];
    $IdTaskHd = $_GET['detail_5'];

    //echo 'IdProject = ' . $IdProject . '<br>';
    //echo 'NoTransaksi = ' . $NoTransaksi . '<br>';
    //echo 'AsalTransaksi = ' . $AsalTransaksi . '<br>';
    //echo 'IdTaskHd = ' . $IdTaskHd . '<br>';

    if ($IdTaskHd != 0) {
        //cek task apa sudah close
        $q20 = mysqli_query($koneksi, "SELECT
                                        IdTaskHd AS IdTaskHdCek,
                                        KetTaskHd AS KetTaskAwal,
                                        NoTransaksi AS NoTransaksiAwal
                                    from
                                        tr_task_hd
                                    where
                                        IdTaskHd = '" . $IdTaskHd . "' AND
                                        StatusTaskHd != 'c'            
                                    ");
        $ada_q20 = mysqli_num_rows($q20);

        $data_q20 = mysqli_fetch_assoc($q20);
        $IdTaskHdCek = $data_q20['IdTaskHdCek'];
        $KetTaskAwal = $data_q20['KetTaskAwal'];
        $NoTransaksiAwal  = $data_q20['NoTransaksiAwal'];

        //echo 'NoTransaksiAwal = ' . $NoTransaksiAwal . '<br>';


        if ($ada_q20 == 0) {
            //task sudah ditutp
            echo "<script>window.alert ('Task ini sudah tidak aktif'); document.location.href='media?page=f001';</script>";
        }
    }

    //cek project
    if (!in_array($IdProject, $IdProjectAccess)) {
    ?>
        <div class="error-content text-center">
            <br><br>
            <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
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
                                                tr_project.IdProject = '" . $IdProject . "'
                                    ");


        $data_q1 = mysqli_fetch_array($q1);

        $NmProject = $data_q1['NmProject'];
        $AlmtProject = $data_q1['AlmtProject'];
        $TelegramNotif = $data_q1['TelegramNotif'];

        //MENGAMBIL DIVISI PENGIRIM TASK
        $q3 = mysqli_query($koneksi, "SELECT
                                        IdDivision AS IdDiv_Pengirim
                                    FROM
                                        ms_user
                                    WHERE
                                        UserId = '" . $UserId . "'
                                    ");
        $data_q3 = mysqli_fetch_array($q3);
        $IdDiv_Pengirim = $data_q3['IdDiv_Pengirim'];


        $TglTerakhir = date('Y-m-d', strtotime("-360 day", strtotime(date("Y-m-d"))));


    ?>
        <!doctype html>
        <html>

        <head>
            <meta charset="utf-8">
            <title>Project | Prelim</title>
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
                            <i class="fa-solid fa-house-flag"></i> <?php echo $NmProject; ?><br>
                            <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                        </div>
                        <div class="col-sm-6 text-right">
                            <h4>
                                <small>1000 - PRELIMINARIS</small><br>
                            </h4>

                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Transaction</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=c232">Preliminaries</a></li>
                                <li class="breadcrumb-item active"><?php echo $NmProject; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div id="pesan-sukses" class="callout callout-success"></div>

                    <div class="row">

                        <div class="col-sm-2">
                            <?php
                            if ($AsalTransaksi == 'Finance' and $IdTaskHd != 0) {
                            ?>
                                <a onclick="location.href='media?page=f001&<?php echo ('detail_1=' . $IdTaskHd . '&detail_2=Preliminaries&detail_3=' . $NoTransaksi); ?>&BackFromTask=y'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to Task List</a>
                                <br><br>
                            <?php
                            } else if ($AsalTransaksi == 'FinanceApproval' and $IdTaskHd != 0) {
                            ?>
                                <a onclick="location.href='media?page=d210&<?php echo ('detail_1=' . $IdTaskHd . '&detail_2=Preliminaries&detail_3=' . $NoTransaksi); ?>&BackFromTask=y'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to Task List</a>
                                <br><br>
                            <?php
                            } else {
                            ?>
                                <!--<button type="button" onclick="self.close()" class="btn btn-outline-danger btn-solid btn-xs col-sm">Close Window </button>-->
                                <a onclick="location.href='media?page=c232'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back</a>
                            <?php


                            }
                            ?>
                        </div>


                        <?php
                        if (in_array('96_y', $ValidasiInput)) {
                        ?>
                            <div class="col-sm-2">
                                <button type="button" class="btn btn-block btn-info btn-xs" id="Btn_AddTanggal" data-toggle="modal" data-target="#Form_AddTanggal" onclick="AddTanggal();">Add New Date</button>
                            </div>
                            <div class="col-sm-2">
                                <a data-toggle="modal" data-target="#Form_ReqTopUp" onclick="ReqTopUp();" class="btn btn-warning btn-xs col-sm">Req Top Up</a>
                            </div>
                            <div class="col-sm-2">
                                <a data-toggle="modal" data-target="#Form_AddReim" onclick="AddReim();" class="btn btn-block btn-warning btn-xs">Reimbursement</a>
                            </div>
                        <?php
                        } else {
                        ?>
                            <div class="col-sm-2">
                                <button type="button" class="btn btn-block btn-info btn-xs disabled">Add New Date</button>
                            </div>
                            <div class="col-sm-2">
                                <button class="btn btn-warning btn-xs col-sm disabled">Req Top Up</button>
                            </div>
                            <div class="col-sm-2">
                                <button class="btn btn-block btn-warning btn-xs disabled">Reimbursement</button>
                            </div>
                        <?php
                        }
                        ?>

                        <?php
                        require_once 'Form_AddTanggal.php';

                        //task
                        require_once 'Task/Form_AddTask.php';
                        require_once 'Task/Form_DelTask.php';
                        require_once 'Task/Form_RejectTaskManual.php';

                        //finance
                        require_once 'Finance/Form_AddPay.php';
                        require_once 'Finance/Form_DelPay.php';
                        require_once 'Finance/Form_PostingPay.php';
                        require_once 'Finance/Form_ApprovePay.php';

                        //Reimburse
                        require_once 'Reimburse/Form_ReqTopUp.php';
                        require_once 'Reimburse/Form_DelReim.php';
                        require_once 'Reimburse/Form_ViewReim.php';
                        require_once 'Reimburse/Form_SubmitReim.php';
                        require_once 'Reimburse/Form_ResponPm.php';
                        require_once 'Reimburse/Form_ResponOd.php';

                        //Kalender
                        require_once 'Form_SubmitKalender.php';
                        require_once 'Form_DelKalender.php';

                        //real reimburse
                        require_once 'Reimburse/Form_AddReim.php';

                        ?>
                    </div>

                    <br>

                    <div id="view"><?php include "View_Prelim.php"; ?></div>

                    <input type="number" id="IdProject_view" value="<?php echo $IdProject; ?>" hidden readonly>
                    <input type="text" id="NmProject_view" value="<?php echo $NmProject; ?>" hidden readonly>
                    <input type="number" id="IdDiv_Pengirim_view" value="<?php echo $MyIdDivision; ?>" hidden readonly>
                    <input type="number" id="MyIdJabatan_view" value="<?php echo $MyIdJabatan; ?>" hidden readonly>
                    <input type="number" id="IdTaskHdInduk_view" value="<?php echo $IdTaskHd; ?>" hidden readonly>
                </div>

                <script src="Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Ajax_Prelim.js"></script>

            </section>

        </tbody>


<?php
    }
}
?>

<!-- add new date -->
<script>
    function AddTanggal() {
        $("#PesanError_AddTanggal, #Loading_AddTanggal, #BtnReset_AddTanggal").hide();
        $("#ModalTitle_AddTanggal").html("Add New Date");
        $('#Form_AddTanggal').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdProject_view = $("#IdProject_view").val();
        $("#IdProject_FormAddTanggal").val(IdProject_view).attr("readonly", "readonly");

    }
</script>

<!-- request Topup -->
<script>
    function ReqTopUp() {
        $("#PesanError_ReqTopUp, #Loading_ReqTopUp, #BtnReset_ReqTopUp").hide();
        $("#ModalTitle_ReqTopUp").html("Request Top Up Petty Cash");
        $('#Form_ReqTopUp').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProject_FormReqTopUp").val(IdProject_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHdInduk_FormReqTopUp").val(IdTaskHdInduk_view).attr("readonly", "readonly");


    }
</script>

<!-- add Reimburse -->
<script>
    function AddReim() {
        $("#PesanError_AddReim, #BtnReset_AddReim, #Loading_AddReim, #Detail_Reim_id").hide();
        $("#ModalTitle_AddReim").html("Pengajuan Reimbursement");
        $('#Form_AddReim').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProjectDefault_FormReim").val(IdProject_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHdInduk_FormReim").val(IdTaskHdInduk_view).attr("readonly", "readonly");

        //content
        var NmProject_view = $("#NmProject_view").val();
        $("#NmProjectDefault_FormReim").val(NmProject_view).attr("readonly", "readonly");

    }
</script>