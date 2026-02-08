<div class="card card-warning card-outline collapsed-card">
    <div class="card-header border-0">
        <div class="d-flex justify-content-between">
            <h3 class="card-title">TOP UP & REIMBURSEMENTS 充值 & 报销</h3>
            <div class="card-tools">
                <?php
                $q1Header = mysqli_query($koneksi, "SELECT 
                                                        IdPrelimReqHd,
                                                        TglReim,
                                                        TotalReim,
                                                        StatusPrelimReqHd,
                                                        Tipe,
                                                        Keterangan,
                                                        IdTaskHd AS IdTaskHd_DetailReim
                                                    FROM
                                                        tr_prelim_request_hd
                                                    WHERE
                                                        IdProject = '" . $IdProject . "' AND
                                                        KdMsCoaProjectHd = 1 AND
                                                        StatusPrelimReqHd not in ('e','w')
                                                    ");
                $DataQ1Header = mysqli_num_rows($q1Header);
                if ($DataQ1Header > 0) {
                    echo ' <span class = "badge badge-warning text-sm">' . $DataQ1Header . '</span> ';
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
        if (!in_array('99_y', $ValidasiAccess)) {
            echo '<i class="fa-solid fa-eye-slash"></i> You dont have access to view this data !';
        } else {
            /*
            $q1 = mysqli_query($koneksi, "SELECT 
                                            IdPrelimReqHd,
                                            TglReim,
                                            TotalReim,
                                            StatusPrelimReqHd,
                                            Tipe,
                                            Keterangan,
                                            IdTaskHd AS IdTaskHd_DetailReim
                                        FROM
                                            tr_prelim_request_hd
                                        WHERE
                                            IdProject = '" . $IdProject . "' AND
                                            KdMsCoaProjectHd = 1 AND
                                            StatusPrelimReqHd not in ('w')  AND
                                            TglReim >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)
                                        ");
            */
            $q1 = mysqli_query($koneksi, "
    SELECT 
        IdPrelimReqHd,
        TglReim,
        TotalReim,
        StatusPrelimReqHd,
        Tipe,
        Keterangan,
        IdTaskHd AS IdTaskHd_DetailReim
    FROM
        tr_prelim_request_hd
    WHERE
        IdProject = '" . $IdProject . "'
        AND KdMsCoaProjectHd = 1
        AND (
            (StatusPrelimReqHd NOT IN ('w','e'))
            OR
            (StatusPrelimReqHd IN ('w','e') AND TglReim >= DATE_SUB(CURDATE(), INTERVAL 2 MONTH))
        )
");

            

            $adaQ1 = mysqli_num_rows($q1);

            if ($adaQ1 <= 0) {
                echo "<i class='fa-solid fa-circle-info'></i> No Data Recorded";
            } else {
        ?>
                <table id="TableReimId" class="table table-sm table-hover" style="width:100%;">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 5%;">Task</th>
                            <th style="width: 10%;">Req date</th>
                            <th style="width: 15%;">Description</th>
                            <th style="width: 15%;">Doc No</th>
                            <th class="text-right">Amount</th>
                            <th style="width: 20%;">Status</th>
                            <th class="text-center" style="width: 10%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($data_q1 = mysqli_fetch_array($q1)) {
                            $IdPrelimReqHd = $data_q1['IdPrelimReqHd'];
                            $TglReim = $data_q1['TglReim'];
                            $TotalReim  = $data_q1['TotalReim'];
                            $StatusPrelimReqHd  = $data_q1['StatusPrelimReqHd'];
                            $Keterangan = $data_q1['Keterangan'];
                            $IdTaskHd_DetailReim = $data_q1['IdTaskHd_DetailReim'];

                            if ($StatusPrelimReqHd == 'a') {
                                $StatusPrelimReqHd_Table = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                            } else if ($StatusPrelimReqHd == 'h') {
                                $StatusPrelimReqHd_Table = '<i class="fa-solid fa-lock-open text-success"></i>  Menunggu Response PM';
                            } else if ($StatusPrelimReqHd == 'j') {
                                $StatusPrelimReqHd_Table = '<i class="fa-solid fa-lock-open text-success"></i>   Menunggu Response OD';
                            } else if ($StatusPrelimReqHd == 'b') {
                                $StatusPrelimReqHd_Table = '<i class="fa-solid fa-lock text-warning"></i>    Diproses Finance';
                            } else if ($StatusPrelimReqHd == 'e') {
                                $StatusPrelimReqHd_Table = '<i class="fa-solid fa-lock text-danger"></i>     Completed';
                            }

                            $Tipe  = $data_q1['Tipe'];
                            if ($Tipe == 1) {
                                $NmTipe = 'TOP UP';
                            } else {
                                $NmTipe = 'REIMBURSE';
                            }

                        ?>
                            <tr>
                                <td style="width: 5%;"><?php echo $no; ?></td>
                                <td style="width: 5%;">
                                    <?php


                                    echo $IdTaskHd_DetailReim;
                                    if ($IdTaskHd_DetailReim == $IdTaskHd) {
                                        echo ' <i class="fa-solid fa-bell fa-beat text-warning"></i> ';
                                    }

                                    ?>

                                </td>
                                <td style="width: 10%;"><?php echo datetoindo($TglReim); ?></td>
                                <td style="width: 15%;"><?php echo $NmTipe; ?></td>
                                <td style="width: 15%;"><?php echo $IdPrelimReqHd; ?></td>
                                <td class="text-right"><?php echo number_format($TotalReim, 0, ',', '.'); ?></td>
                                <td class="text-left" style="width: 20%;"><?php echo $StatusPrelimReqHd_Table; ?></td>
                                <td class="text-center" style="width: 10%;">
                                    <?php
                                    if ($StatusPrelimReqHd == 'a') {
                                    ?>
                                        <!-- button action -->
                                        <div class="btn-group btn-group-sm col-sm">
                                            <button type="button" class="btn btn-default" data-toggle="dropdown">Action</button>
                                            <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown"><span class="sr-only">Toggle Dropdown</span></button>
                                            <div class="dropdown-menu bg-dark" role="menu">
                                                <a class="dropdown-item" data-toggle="modal" data-target="#Form_ViewReim" onclick="ViewReim(<?php echo $no; ?>);">View</a>
                                                <?php
                                                if (in_array('99_y', $ValidasiInput)) {
                                                ?>
                                                    <a class="dropdown-item" data-toggle="modal" data-target="#Form_DelReim" onclick="DelReim(<?php echo $no; ?>);">Del</a>
                                                    <a class="dropdown-item" data-toggle="modal" data-target="#Form_SumbitReim" onclick="SubmitReim(<?php echo $no; ?>);">Submit</a>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <?php
                                    } else if ($StatusPrelimReqHd == 'h') {
                                        if (in_array('99_y', $ValidasiPost)) {
                                        ?>
                                            <a class="btn bg-fuchsia btn-xs col-sm" data-toggle="modal" data-target="#Form_ResponPm" onclick="ResponPm(<?php echo $no; ?>);">PM Response</a>
                                        <?php
                                        }
                                    } else if ($StatusPrelimReqHd == 'j') {
                                        if (in_array('99_y', $ValidasiApprove)) {
                                        ?>
                                            <a class="btn btn-success btn-xs col-sm" data-toggle="modal" data-target="#Form_ResponOd" onclick="ResponOd(<?php echo $no; ?>);">OD Response</a>
                                        <?php
                                        }
                                    } else if ($StatusPrelimReqHd == 'b') {
                                        ?>
                                        <a class="btn btn-info btn-xs col-sm" data-toggle="modal" data-target="#Form_ViewReim" onclick="ViewReim(<?php echo $no; ?>);">View</a>
                                    <?php
                                    } else if ($StatusPrelimReqHd == 'e') {
                                    ?>
                                        <a class="btn btn-info btn-xs col-sm" data-toggle="modal" data-target="#Form_ViewReim" onclick="ViewReim(<?php echo $no; ?>);">View</a>
                                    <?php
                                    }


                                    ?>

                                </td>
                            </tr>

                            <input type="text" id="IdPrelimReqHd_ViewReim-<?php echo $no; ?>" value="<?php echo $IdPrelimReqHd; ?>" hidden readonly>
                            <input type="text" id="TglReim_ViewReim-<?php echo $no; ?>" value="<?php echo datetoindo($TglReim); ?>" hidden readonly>
                            <input type="text" id="TotalReim_ViewReim-<?php echo $no; ?>" value="<?php echo number_format($TotalReim, 0, ',', '.'); ?>" hidden readonly>
                            <input type="text" id="Tipe_ViewReim-<?php echo $no; ?>" value="<?php echo $Tipe; ?>" hidden readonly>
                            <input type="text" id="Keterangan_ViewReim-<?php echo $no; ?>" value="<?php echo $Keterangan; ?>" hidden readonly>
                            <input type="text" id="IdTaskHdDetail_ViewReim-<?php echo $no; ?>" value="<?php echo $IdTaskHd_DetailReim; ?>" hidden readonly>
                            <input type="text" id="NmTipe_ViewReim-<?php echo $no; ?>" value="<?php echo $NmTipe; ?>" hidden readonly>

                        <?php
                            $no++;
                        }

                        ?>
                    </tbody>
                </table>

        <?php
            }
        }
        ?>

    </div>
</div>

<!-- table properties -->
<script>
    $(function() {
        $('#TableReimId').DataTable({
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

<!-- Delete Reimburse -->
<script>
    function DelReim(no) {
        $("#PesanError_DelReim, #BtnReset_DelReim, #Loading_DelReim, #Detail_SubmitReim_id").hide();
        $("#ModalTitle_DelReim").html("Delete Reimbursement / Topup Request");
        $('#Form_DelReim').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProjectDefault_FormDelReim").val(IdProject_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHdInduk_FormDelReim").val(IdTaskHdInduk_view).attr("readonly", "readonly");


        //content
        var IdPrelimReqHd_ViewReim = $("#IdPrelimReqHd_ViewReim-" + no).val();
        $("#IdPrelimReqHd_FormDelReim").val(IdPrelimReqHd_ViewReim).attr("readonly", "readonly");

        var TglReim_ViewReim = $("#TglReim_ViewReim-" + no).val();
        $("#TglReim_FormDelReim").val(TglReim_ViewReim).attr("readonly", "readonly");

        var TotalReim_ViewReim = $("#TotalReim_ViewReim-" + no).val();
        $("#TotalReim_FormDelReim").val(TotalReim_ViewReim).attr("readonly", "readonly");

        var Tipe_ViewReim = $("#Tipe_ViewReim-" + no).val();
        $("#Tipe_FormDelReim").val(Tipe_ViewReim).attr("readonly", "readonly");

        var Keterangan_ViewReim = $("#Keterangan_ViewReim-" + no).val();
        $("#Keterangan_FormDelReim").val(Keterangan_ViewReim).attr("readonly", "readonly");

    }
</script>

<!-- view Reimburse -->
<script>
    function ViewReim(no) {
        $("#PesanError_ViewReim, #BtnReset_ViewReim, #Loading_ViewReim, #Detail_SubmitReim_id").hide();
        $("#ModalTitle_ViewReim").html("View Reimbursement & Top up");
        $('#Form_ViewReim').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdProject_view = $("#IdProject_view").val();
        $("#IdProjectDefault_FormViewReim").val(IdProject_view).attr("readonly", "readonly");

        var KdMsCoaProjectHd_viewPrelim = $("#KdMsCoaProjectHd_viewPrelim").val();
        $("#KdMsCoaProjectHd_FormViewReim").val(KdMsCoaProjectHd_viewPrelim).attr("readonly", "readonly");

        var IdPrelimReqHd_ViewReim = $("#IdPrelimReqHd_ViewReim-" + no).val();
        $("#IdPrelimReqHd_FormViewReim").val(IdPrelimReqHd_ViewReim).attr("readonly", "readonly");

        var TglReim_ViewReim = $("#TglReim_ViewReim-" + no).val();
        $("#TglReim_FormViewReim").val(TglReim_ViewReim).attr("readonly", "readonly");

        var TotalReim_ViewReim = $("#TotalReim_ViewReim-" + no).val();
        $("#TotalReim_FormViewReim").val(TotalReim_ViewReim).attr("readonly", "readonly");

        var Tipe_ViewReim = $("#Tipe_ViewReim-" + no).val();
        $("#Tipe_FormViewReim").val(Tipe_ViewReim).attr("readonly", "readonly");

        var Keterangan_ViewReim = $("#Keterangan_ViewReim-" + no).val();
        $("#Keterangan_FormViewReim").val(Keterangan_ViewReim).attr("readonly", "readonly");

    }
</script>

<!-- Submit Reimburse -->
<script>
    function SubmitReim(no) {
        $("#PesanError_SubmitReim, #BtnReset_SubmitReim, #Loading_SubmitReim, #Detail_SubmitReim_id").hide();
        $("#ModalTitle_SubmitReim").html("Sumbit Data");
        $('#Form_SubmitReim').modal({
            backdrop: 'static',
            keyboard: false
        })

        //defaualt
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProjectDefault_FormSubmitReim").val(IdProject_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHdInduk_FormSubmitReim").val(IdTaskHdInduk_view).attr("readonly", "readonly");


        //kontent
        var IdPrelimReqHd_ViewReim = $("#IdPrelimReqHd_ViewReim-" + no).val();
        $("#IdPrelimReqHd_FormSubmitReim").val(IdPrelimReqHd_ViewReim).attr("readonly", "readonly");

        var TglReim_ViewReim = $("#TglReim_ViewReim-" + no).val();
        $("#TglReim_FormSubmitReim").val(TglReim_ViewReim).attr("readonly", "readonly");

        var TotalReim_ViewReim = $("#TotalReim_ViewReim-" + no).val();
        $("#TotalReim_FormSubmitReim").val(TotalReim_ViewReim).attr("readonly", "readonly");

        var Tipe_ViewReim = $("#Tipe_ViewReim-" + no).val();
        $("#Tipe_FormSubmitReim").val(Tipe_ViewReim).attr("readonly", "readonly");

        var Keterangan_ViewReim = $("#Keterangan_ViewReim-" + no).val();
        $("#Keterangan_FormSubmitReim").val(Keterangan_ViewReim).attr("readonly", "readonly");

        var NmTipe_ViewReim = $("#NmTipe_ViewReim-" + no).val();
        $("#NmTipe_FormSubmitReim").val(NmTipe_ViewReim).attr("readonly", "readonly");

    }
</script>

<!-- Respon PM -->
<script>
    function ResponPm(no) {
        $("#PesanError_ResponPm, #BtnReset_ResponPm, #Loading_ResponPm, #Detail_SubmitReim_id").hide();
        $("#ModalTitle_ResponPm").html("PM Response");
        $('#Form_ResponPm').modal({
            backdrop: 'static',
            keyboard: false
        })

        //defaualt
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProjectDefault_FormResponPm").val(IdProject_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHdInduk_FormResponPm").val(IdTaskHdInduk_view).attr("readonly", "readonly");


        //kontent
        var IdPrelimReqHd_ViewReim = $("#IdPrelimReqHd_ViewReim-" + no).val();
        $("#IdPrelimReqHd_FormResponPm").val(IdPrelimReqHd_ViewReim).attr("readonly", "readonly");

        var TglReim_ViewReim = $("#TglReim_ViewReim-" + no).val();
        $("#TglReim_FormResponPm").val(TglReim_ViewReim).attr("readonly", "readonly");

        var TotalReim_ViewReim = $("#TotalReim_ViewReim-" + no).val();
        $("#TotalReim_FormResponPm").val(TotalReim_ViewReim).attr("readonly", "readonly");

        var Tipe_ViewReim = $("#Tipe_ViewReim-" + no).val();
        $("#Tipe_FormResponPm").val(Tipe_ViewReim).attr("readonly", "readonly");

        var Keterangan_ViewReim = $("#Keterangan_ViewReim-" + no).val();
        $("#Keterangan_FormResponPm").val(Keterangan_ViewReim).attr("readonly", "readonly");

        var IdTaskHdDetail_ViewReim = $("#IdTaskHdDetail_ViewReim-" + no).val();
        $("#IdTaskHdDetail_FormResponPm").val(IdTaskHdDetail_ViewReim).attr("readonly", "readonly");

        var NmTipe_ViewReim = $("#NmTipe_ViewReim-" + no).val();
        $("#NmTipe_FormResponPm").val(NmTipe_ViewReim).attr("readonly", "readonly");



    }
</script>

<!-- Respon OD -->
<script>
    function ResponOd(no) {
        $("#PesanError_ResponOd, #BtnReset_ResponOd, #Loading_ResponOd, #Detail_SubmitReim_id").hide();
        $("#ModalTitle_ResponOd").html("OD Response");
        $('#Form_ResponOd').modal({
            backdrop: 'static',
            keyboard: false
        })

        //defaualt
        var IdProject_view = $("#IdProject_view").val();
        $("#IdProjectDefault_FormResponOd").val(IdProject_view).attr("readonly", "readonly");

        var IdTaskHdInduk_view = $("#IdTaskHdInduk_view").val();
        $("#IdTaskHdInduk_FormResponOd").val(IdTaskHdInduk_view).attr("readonly", "readonly");


        //kontent
        var IdPrelimReqHd_ViewReim = $("#IdPrelimReqHd_ViewReim-" + no).val();
        $("#IdPrelimReqHd_FormResponOd").val(IdPrelimReqHd_ViewReim).attr("readonly", "readonly");

        var TglReim_ViewReim = $("#TglReim_ViewReim-" + no).val();
        $("#TglReim_FormResponOd").val(TglReim_ViewReim).attr("readonly", "readonly");

        var TotalReim_ViewReim = $("#TotalReim_ViewReim-" + no).val();
        $("#TotalReim_FormResponOd").val(TotalReim_ViewReim).attr("readonly", "readonly");

        var Tipe_ViewReim = $("#Tipe_ViewReim-" + no).val();
        $("#Tipe_FormResponOd").val(Tipe_ViewReim).attr("readonly", "readonly");

        var Keterangan_ViewReim = $("#Keterangan_ViewReim-" + no).val();
        $("#Keterangan_FormResponOd").val(Keterangan_ViewReim).attr("readonly", "readonly");

        var IdTaskHdDetail_ViewReim = $("#IdTaskHdDetail_ViewReim-" + no).val();
        $("#IdTaskHdDetail_FormResponOd").val(IdTaskHdDetail_ViewReim).attr("readonly", "readonly");



    }
</script>