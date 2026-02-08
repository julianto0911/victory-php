<div class="card card-success card-outline collapsed-card">
    <div class="card-header border-0">
        <div class="d-flex justify-content-between">
            <h3 class="card-title">FINANCE 金融 </h3>
            <div class="card-tools">
                <?php
                $q1Cek = mysqli_query($koneksi, "SELECT
                                                    tr_prelim_payment.IdPrelimPayment,
                                                    tr_prelim_payment.IdPrelimHd,
                                                    tr_prelim_payment.TglPrelimPay,
                                                    tr_prelim_payment.TipePembayaran,
                                                    tr_prelim_payment.TotalTagihan,
                                                    tr_prelim_payment.StatusPrelimPay,
                                                    tr_prelim_payment.IdTaskHd
                                                FROM
                                                    tr_prelim_payment
                                                WHERE
                                                    tr_prelim_payment.IdProject = '" . $IdProject . "' AND
                                                    tr_prelim_payment.StatusPrelimPay not in ('d','w')
                                                ");
                                                
                $ada_q1Cek = mysqli_num_rows($q1Cek);

                if ($ada_q1Cek > 0) {
                    echo ' <span class = "badge badge-success text-sm">' . $ada_q1Cek . '</span> ';
                }
                ?>


                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                    <i class="fas fa-expand fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-plus fa-xs"></i>
                </button>
                <button type="button" class="btn btn-tool" data-card-widget="remove">
                    <i class="fas fa-times fa-xs"></i>
                </button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <?php
        if (!in_array('98_y', $ValidasiAccess)) {
            echo '<i class="fa-solid fa-eye-slash"></i> You dont have access to view this data !';
        } else {
            if (in_array('98_y', $ValidasiInput)) {
        ?>
                <div class="row">
                    <div class="col-sm-2">
                        <a data-toggle="modal" data-target="#Form_AddPay" onclick="AddPay();" class="btn btn-success btn-xs">Add Payment</a>
                    </div>
                </div>
            <?php
            }

            ?>
            <!-- view data -->
            <div class="row">
                <div class="col-sm">
                    <?php
                    /*
                    $q1 = mysqli_query($koneksi, "SELECT
                                                tr_prelim_payment.IdPrelimPayment,
                                                tr_prelim_payment.IdPrelimHd,
                                                tr_prelim_payment.TglPrelimPay,
                                                tr_prelim_payment.TipePembayaran,
                                                tr_prelim_payment.TotalTagihan,
                                                tr_prelim_payment.StatusPrelimPay,
                                                tr_prelim_payment.IdTaskHd
                                            FROM
                                                tr_prelim_payment
                                            WHERE
                                                tr_prelim_payment.IdProject = '" . $IdProject . "' AND
                                                tr_prelim_payment.StatusPrelimPay not in ('w') AND
                                                TglPrelimPay >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)
                                            ");
                    */
                    $q1 = mysqli_query($koneksi, "
    SELECT
        tr_prelim_payment.IdPrelimPayment,
        tr_prelim_payment.IdPrelimHd,
        tr_prelim_payment.TglPrelimPay,
        tr_prelim_payment.TipePembayaran,
        tr_prelim_payment.TotalTagihan,
        tr_prelim_payment.StatusPrelimPay,
        tr_prelim_payment.IdTaskHd
    FROM
        tr_prelim_payment
    WHERE
        tr_prelim_payment.IdProject = '" . $IdProject . "'
        AND (
            -- Kalau status w atau d, hanya 2 bulan terakhir
            (tr_prelim_payment.StatusPrelimPay IN ('w','d')
             AND tr_prelim_payment.TglPrelimPay >= DATE_SUB(CURDATE(), INTERVAL 2 MONTH))
            -- Kalau bukan w atau d, tampilkan semua
            OR (tr_prelim_payment.StatusPrelimPay NOT IN ('w','d'))
        )
");

                    $ada_q1 = mysqli_num_rows($q1);

                    if ($ada_q1 <= 0) {
                        echo "<br><i class='fa-solid fa-circle-info'></i> No Data Recorded";
                    } else {
                    ?>
                        <table class="table table-sm table-hover" id="TableFinance" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th style="width: 5%;">ID</th>
                                    <th style="width: 5%;">Task</th>
                                    <th style="width: 10%;">Date</th>
                                    <th style="width: 15%;">Doc no</th>
                                    <th style="width: 15%;">Desc</th>
                                    <th class="text-right">Amount</th>
                                    <th style="width: 20%;">Status</th>
                                    <th class="text-center" style="width: 10%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $No = 1;
                                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                    $IdPrelimPayment = $data_q1['IdPrelimPayment'];
                                    $IdPrelimHd = $data_q1['IdPrelimHd'];
                                    $TglPrelimPay  = $data_q1['TglPrelimPay'];
                                    $TipePembayaran = $data_q1['TipePembayaran'];
                                    $TotalPembayaran = $data_q1['TotalTagihan'];
                                    $StatusPrelimPay = $data_q1['StatusPrelimPay'];
                                    $IdTaskHdGeneral  = $data_q1['IdTaskHd'];

                                    if ($TipePembayaran == 1) {
                                        $TipePembayaranKata = 'Top Up';
                                    } else if ($TipePembayaran == 2) {
                                        $TipePembayaranKata = 'Reimbursement';
                                    }

                                    if ($StatusPrelimPay == 'a') {
                                        $StatusPrelimPayKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                                    } else if ($StatusPrelimPay == 'b') {
                                        $StatusPrelimPayKata = '<i class="fa-solid fa-lock text-warning"></i>  Waiting for approval';
                                    } else if ($StatusPrelimPay == 'c') {
                                        $StatusPrelimPayKata = '<i class="fa-solid fa-lock text-danger"></i>   Waiting for Payment';
                                    } else if ($StatusPrelimPay == 'd') {
                                        $StatusPrelimPayKata = '<i class="fa-solid fa-lock text-danger"></i>    Completed';
                                    }

                                ?>
                                    <tr>
                                        <td style="width: 5%;"><?php echo $IdPrelimPayment; ?></td>
                                        <td style="width: 5%;">
                                            <?php

                                            echo $IdTaskHdGeneral;

                                            if ($IdTaskHdGeneral == $IdTaskHd) {
                                                echo ' <i class="fa-solid fa-bell fa-beat text-warning"></i> ';
                                            }
                                            ?>
                                        </td>
                                        <td style="width: 10%;"><?php echo DateToIndo($TglPrelimPay); ?></td>
                                        <td style="width: 15%;"><?php echo $IdPrelimHd; ?></td>
                                        <td style="width: 15%;"><?php echo $TipePembayaranKata; ?></td>
                                        <td class="text-right"><?php echo number_format($TotalPembayaran, 0, ',', '.'); ?></td>
                                        <td class="text-left" style="width: 20%;"><?php echo $StatusPrelimPayKata; ?></td>
                                        <td class="text-center" style="width: 10%;">
                                            <?php
                                            if ($StatusPrelimPay == 'a') {
                                            ?>
                                                <div class="row">
                                                    <?php
                                                    if (in_array('98_y', $ValidasiInput)) {
                                                    ?>
                                                        <a class="btn btn-xs btn-danger col-sm" data-toggle="modal" data-target="#Form_DelPay" onclick="DelPay(<?php echo $No; ?>);">Del</a>
                                                    <?php
                                                    }

                                                    if (in_array('98_y', $ValidasiPost)) {
                                                    ?>
                                                        <a class="btn btn-xs bg-fuchsia col-sm" data-toggle="modal" data-target="#Form_PostPay" onclick="PostPay(<?php echo $No; ?>);">Post</a>
                                                    <?php
                                                    }
                                                    ?>
                                                </div>
                                                <?php
                                            } else if ($StatusPrelimPay == 'b') {
                                                if (in_array('98_y', $ValidasiApprove)) {
                                                ?>
                                                    <a data-toggle="modal" data-target="#Form_ApprovePay" onclick="ApprovePay(<?php echo $No; ?>);" class="btn btn-success btn-xs col-sm">Approve</a>
                                            <?php
                                                }
                                            }
                                            ?>
                                        </td>
                                    </tr>

                                    <input type="number" id="IdPayGeneral_View-<?php echo $No; ?>" value="<?php echo $IdPrelimPayment; ?>" hidden readonly>
                                    <input type="text" id="IdTaskGeneral_View-<?php echo $No; ?>" value="<?php echo $IdTaskHdGeneral; ?>" hidden readonly> <!-- task yang dikerjanan -->
                                    <input type="text" id="TotalTagihan_View-<?php echo $No; ?>" value="<?php echo number_format($TotalPembayaran, 0, ',', '.'); ?>" hidden readonly>
                                    <input type="text" id="NoTransaksiGeneral_view-<?php echo $No; ?>" value="<?php echo $IdPrelimHd; ?>" hidden readonly>
                                <?php
                                    $No++;
                                }
                                ?>
                            </tbody>
                        </table>
                    <?php
                    }
                    ?>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
</div>


<script>
    $(function() {
        $('#TableFinance').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": true,
            "responsive": true,
            "order": [
                [6, "desc"],
            ],
        });
    });
</script>

<!-- add payment -->
<script>
    function AddPay() {
        $("#PesanError_AddPay, #BtnReset_AddPay, #Loading_AddPay, #DetailPay_Div").hide();
        $("#ModalTitle_AddPay").html("Add Payment");
        $('#Form_AddPay').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProjectDefault_FormAddPay").val(IdProject_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHd_FormAddPay").val(IdTaskHdInduk_view).attr("readonly", "readonly");

        var NoTransaksiGeneral_view = $("#NoTransaksiGeneral_view").val();
        $("#NoTransaksi_FormAddPay").val(NoTransaksiGeneral_view).attr("readonly", "readonly");


        //content
        var NmProject_view = $("#NmProject_view").val();
        $("#NmProjectDefault_FormAddPay").val(NmProject_view).attr("readonly", "readonly");
    }
</script>

<!-- Delete payment -->
<script>
    function DelPay(id) {
        $("#PesanError_DelPay, #BtnReset_DelPay, #Loading_DelPay").hide();
        $("#ModalTitle_DelPay").html("Delete Payment");
        $('#Form_DelPay').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProjectDefault_FormDelPay").val(IdProject_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val(); //induk
        $("#IdTaskHdDefault_FormDelPay").val(IdTaskHdInduk_view).attr("readonly", "readonly");

        var NoTransaksiGeneral_view = $("#NoTransaksiGeneral_view-" + id).val();
        $("#NoTransaksi_FormDelPay").val(NoTransaksiGeneral_view).attr("readonly", "readonly");


        //content
        var IdPayGeneral_View = $("#IdPayGeneral_View-" + id).val();
        $("#IdPayGeneral_FormDelPay").val(IdPayGeneral_View).attr("readonly", "readonly");

        var TotalTagihan_View = $("#TotalTagihan_View-" + id).val();
        $("#TotalTagihan_FormDelPay").val(TotalTagihan_View).attr("readonly", "readonly");

        var IdTaskGeneral_View = $("#IdTaskGeneral_View-" + id).val(); //tak yang dikerhajan
        $("#IdTaskGeneral_FormDelPay").val(IdTaskGeneral_View).attr("readonly", "readonly");
    }
</script>

<!-- post payment -->
<script>
    function PostPay(id) {
        $("#PesanError_PostPay, #BtnReset_PostPay, #Loading_PostPay").hide();
        $("#ModalTitle_PostPay").html("Posting Payment");
        $('#Form_PostPay').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProjectDefault_FormPostPay").val(IdProject_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val(); //induk
        $("#IdTaskHdDefault_FormPostPay").val(IdTaskHdInduk_view).attr("readonly", "readonly");

        var NoTransaksiGeneral_view = $("#NoTransaksiGeneral_view-" + id).val();
        $("#NoTransaksi_FormPostPay").val(NoTransaksiGeneral_view).attr("readonly", "readonly");


        //content
        var IdPayGeneral_View = $("#IdPayGeneral_View-" + id).val();
        $("#IdPayGeneral_FormPostPay").val(IdPayGeneral_View).attr("readonly", "readonly");

        var IdTaskGeneral_View = $("#IdTaskGeneral_View-" + id).val();
        $("#IdTaskGeneral_FormPostPay").val(IdTaskGeneral_View).attr("readonly", "readonly");

        var TotalTagihan_View = $("#TotalTagihan_View-" + id).val();
        $("#TotalTagihan_FormPostPay").val(TotalTagihan_View).attr("readonly", "readonly");

    }
</script>

<!-- Approve satuan payment -->
<script>
    function ApprovePay(id) {
        $("#PesanError_ApprovePay, #BtnReset_ApprovePay, #Loading_ApprovePay").hide();
        $("#ModalTitle_ApprovePay").html("Approval Payment");
        $('#Form_ApprovePay').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProjectDefault_FormApprovePay").val(IdProject_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val(); //induk
        $("#IdTaskHdDefault_FormApprovePay").val(IdTaskHdInduk_view).attr("readonly", "readonly");

        var NoTransaksiGeneral_view = $("#NoTransaksiGeneral_view-" + id).val();
        $("#NoTransaksi_FormApprovePay").val(NoTransaksiGeneral_view).attr("readonly", "readonly");


        //content
        var IdPayGeneral_View = $("#IdPayGeneral_View-" + id).val();
        $("#IdPayGeneral_FormApprovePay").val(IdPayGeneral_View).attr("readonly", "readonly");

        var IdTaskGeneral_View = $("#IdTaskGeneral_View-" + id).val();
        $("#IdTaskGeneral_FormApprovePay").val(IdTaskGeneral_View).attr("readonly", "readonly");

        var TotalTagihan_View = $("#TotalTagihan_View-" + id).val();
        $("#TotalTagihan_FormApprovePay").val(TotalTagihan_View).attr("readonly", "readonly");
    }
</script>