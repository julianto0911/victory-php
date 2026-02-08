<?php

if (!in_array('11_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $IdProject = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2'];
    $IdTaskHd = $_GET['detail_5'];

    if (!in_array($IdProject, $IdProjectAccess)) {
        echo '<div class="error-content text-center">';
        echo '<br><br>';
        echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
        echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
        echo '</div>';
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


?>
        <!doctype html>
        <html>

        <head>
            <meta charset="utf-8">
            <title>Logistics | <?php echo $NmProject; ?></title>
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
                                <small>LOGISTICS</small><br>
                            </h4>

                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Project</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=c226">Logistics</a></li>
                                <li class="breadcrumb-item active"><?php echo $NmProject; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div id="pesan-sukses" class="callout callout-success"></div>

                    <?php
                    //MATERIAL TRANSFER
                    require_once 'TransferMaterial/Form_AddTransfer.php';

                    //PENERIMAAN PO
                    require_once 'PenerimaanMaterial/Form_DelPm.php';

                    //PERSEDIAAN
                    require_once 'TransaksiPersediaan/Form_AddPersediaan.php';

                    ?>

                    <div class="row">
                        <div class="col-sm-1">
                            <?php
                            if (in_array('29_y', $ValidasiInput)) {
                            ?>
                                <a href="media?page=c221&<?php echo ('detail_1=' . $IdProject . '&detail_2=1&detail_5=0'); ?>" class="btn btn-outline-success btn-xs col-sm text-white"><i class="fa-solid fa-plus"></i> Purchase</a>
                            <?php
                            } else {
                            ?>
                                <a class="btn btn-outline-success btn-xs col-sm text-white disabled"><i class="fa-solid fa-plus"></i> Purchase</a>
                            <?php
                            }
                            ?>
                        </div>
                        <div class="col-sm-1">
                            <?php
                            if (in_array('30_y', $ValidasiInput)) {
                                echo '<a href="media?page=c228&' . ('detail_1=' . $IdProject . '&detail_2=2&detail_5=0') . '" class="btn btn-outline-danger btn-xs col-sm text-white"> <i class="fa-solid fa-minus"></i> Pemakaians</a>';
                            } else {
                                echo '<a class="btn btn-outline-danger btn-xs col-sm text-white disabled"><i class="fa-solid fa-minus"></i> Pemakaian</a>';
                            }
                            ?>
                        </div>
                        <div class="col-sm-1">
                            <?php
                            if (in_array('108_y', $ValidasiInput)) {
                                echo '<a href="media?page=c239&' . ('detail_1=' . $IdProject . '&detail_2=3&detail_5=0') . '" class="btn btn-outline-danger btn-xs col-sm text-white"> <i class="fa-solid fa-plus"></i> Return</a>';
                            } else {
                                echo '<a class="btn btn-outline-danger btn-xs col-sm text-white disabled"><i class="fa-solid fa-plus"></i> Return</a>';
                            }
                            ?>
                        </div>

                        <div class="col-sm-1">
                            <a href="media?page=#&<?php echo ('detail_1=' . $IdProject . '&detail_2=2&detail_5=0'); ?>" class="btn btn-outline-danger btn-xs col-sm text-white disabled"> <i class="fa-solid fa-minus"></i> Peminjaman</a>
                        </div>
                        <div class="col-sm-1">
                            <?php
                            if (in_array('75_y', $ValidasiInput)) {
                                echo '<a data-toggle="modal" data-target="#Form_AddTransfer" onclick="AddTransfer();" class="btn btn-outline-warning btn-xs col-sm text-white"><i class="fa-solid fa-right-left"></i> Req Transfer</a>';
                            } else {
                                echo '<a class="btn btn-outline-warning btn-xs col-sm text-white disabled"><i class="fa-solid fa-right-left"></i> Req Transfer</a>';
                            }
                            ?>
                        </div>
                        <div class="col-sm-1">
                            <?php
                            if (in_array('158_y', $ValidasiInput)) {
                                echo '<a data-toggle="modal" data-target="#Form_AddPersediaan" onclick="AddPersediaan();" class="btn btn-outline-warning btn-xs col-sm text-white"><i class="fa-solid fa-cart-plus"></i> Persediaan</a>';
                            } else {
                                echo '<a class="btn btn-outline-warning btn-xs col-sm text-white disabled"><i class="fa-solid fa-cart-plus"></i> Persediaan</a>';
                            }
                            ?>
                        </div>
                        <div class="col-sm-1">
                            <?php
                            if (in_array('129_y', $ValidasiInput)) {
                                echo '<a href="media?page=c303&' . ('detail_1=' . $IdProject . '&detail_2=6&detail_5=0') . '" class="btn btn-outline-success btn-xs col-sm text-white"><i class="fa-solid fa-plus"></i> Alat</a>';
                            } else {
                                echo '<a class="btn btn-outline-success btn-xs col-sm text-white disabled"><i class="fa-solid fa-plus"></i> Alat</a>';
                            }
                            ?>
                        </div>


                    </div>
                </div>

                <br>

                <div id="view"><?php include "View_Logistik.php"; ?></div>

                <input type="number" id="IdProject_view" value="<?php echo $IdProject; ?>" readonly hidden>
                <input type="text" id="NmProject_view" value="<?php echo $NmProject; ?>" readonly hidden>
                <input type="number" id="IdDiv_Pengirim_view" value="<?php echo $MyIdDivision; ?>" readonly hidden>
                <input type="number" id="MyIdJabatan_view" value="<?php echo $MyIdJabatan; ?>" readonly hidden>
                <input type="number" id="IdTaskHdInduk_view" value="<?php echo $IdTaskHd; ?>" readonly hidden>
                </div>

                <script src="Pages/Project/ProjectLogistik/LogistikPerProject/Ajax_Logistik.js"></script>
            </section>

            <!-- TRANSFER  barang -->
            <script>
                function AddTransfer() {
                    $("#PesanError_AddTransfer, #BtnReset_AddTransfer, #Loading_AddTransfer").hide();
                    $("#ModalTitle_AddTransfer").html("Create New Material Request");
                    $('#Form_AddTransfer').modal({
                        backdrop: 'static',
                        keyboard: false
                    })

                    var IdProject_view = $("#IdProject_view").val();
                    $("#IdProjectAsal_FormAddTransfer").val(IdProject_view).attr("readonly", "readonly");

                    var NmProject_view = $("#NmProject_view").val();
                    $("#NmProjectAsal_FormAddTransfer").val(NmProject_view).attr("readonly", "readonly");
                }
            </script>

            <!-- ADD PERSERDIAAN -->
            <script>
                function AddPersediaan() {
                    $("#PesanError_AddPersediaan, #BtnReset_AddPersediaan, #Loading_AddPersediaan").hide();
                    $("#ModalTitle_AddPersediaan").html("Persediaan");
                    $('#Form_AddPersediaan').modal({
                        backdrop: 'static',
                        keyboard: false
                    })

                    var IdProject_view = $("#IdProject_view").val();
                    $("#IdProject_FormAddPersediaan").val(IdProject_view).attr("readonly", "readonly");

                    var NmProject_view = $("#NmProject_view").val();
                    $("#NmProject_FormAddPersediaan").val(NmProject_view).attr("readonly", "readonly");
                }
            </script>



        </tbody>
<?php
    }
}
