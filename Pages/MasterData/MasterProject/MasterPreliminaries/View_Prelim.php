<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Untitled Document</title>
</head>

<body>
    <div class="row">
        <div class='col-sm'>
            <div class="card">
                <div class="card-body">
                    <table id="example2" class="table table-bordered table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Code</th>
                                <th>Expense Name</th>
                                <th>Budgeting Account</th>
                                <th>Accounting Account</th>
                                <th>Description</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">AutoLock</th>
                                <th class="text-center col-1">Action</th>
                            </tr>
                        </thead>

                        <body>
                            <?php
                            $no = 1; 
                            foreach ($preliminaries as $prem) {
                                $IdMsPrelim = $prem['id'];
                                $NmMsPrelim = $prem['name'];
                                $NmMsCoaProjectDt = $prem['coa_name'];
                                $KdMsCoaProjectDt = $prem['coa_code'];
                                $KetMsPrelim = $prem['description'];
                                $StatusMsPrelim = $prem['status'];
                                $KdCoaAcc = $prem['coa_detail_code'];

                                //echo 'LockMs = ' . $LockMs . '<br>';

                                if ($StatusMsPrelim == 'y') {
                                    $StatusMsPrelim_table = '<i class="fa-solid fa-square-check text-success"></i> Active';
                                } else {
                                    $StatusMsPrelim_table = '<i class="fa-solid fa-square-xmark text-danger"></i> Passive';
                                }

                                //mengmbil nama coa acc
                                if ($KdCoaAcc != '') {
                                    $NmCoaAcc = $prem['coa_detail_name'];
                                } else {
                                    $NmCoaAcc = false;
                                }


                                //cek apa data sudah pernah dipakai dalam tr_prelim_request_dt
                                $AdaTerpakai = $prem["total_usage"];  

                                if ($AdaTerpakai > 0) {
                                    $LockMsKata =  '<i class="fa-solid fa-lock text-danger"></i> Locked';
                                    $LockMsKataForm =  'LOCKED';
                                } else {
                                    $LockMsKata =  '<i class="fa-solid fa-lock-open text-success"></i> Open';
                                    $LockMsKataForm =  'OPEN';
                                }
                            ?>
                                <tr>
                                    <td><?php echo $no; ?></td>
                                    <td><?php echo $IdMsPrelim; ?></td>
                                    <td><?php echo $NmMsPrelim; ?></td>
                                    <td>
                                        <quote class="text-muted"><?php echo $KdMsCoaProjectDt; ?></quote><br><?php echo ucfirst(strtolower($NmMsCoaProjectDt)); ?>
                                    </td>
                                    <td>
                                        <quote class="text-muted"><?php echo $KdCoaAcc; ?></quote><br><?php echo $NmCoaAcc; ?>
                                    </td>
                                    <td><?php echo $KetMsPrelim; ?></td>
                                    <td class="text-center">
                                        <?php echo $StatusMsPrelim_table; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php echo $LockMsKata; ?>
                                    </td>
                                    <td class='text-center align-middle'>
                                        <div class="row">
                                            <?php
                                            if (in_array('15_y', $ValidasiInput)) {
                                            ?>
                                                <a data-toggle="modal" data-target="#Form_EditPrelim" onclick="EditPrelim(<?php echo $no; ?>);" class="btn btn-solid btn-default btn-xs col-sm-6 text-warning">BGT</a><br>
                                            <?php
                                            }
                                            if (in_array('15_y', $ValidasiPost)) {
                                            ?>
                                                <a data-toggle="modal" data-target="#Form_EditAcc" onclick="EditAcc(<?php echo $no; ?>);" class="btn btn-solid btn-default btn-xs col-sm-6 text-info">ACC</a><br>
                                            <?php
                                            }
                                            ?>

                                        </div>
                                        <div class="row">
                                            <?php
                                            if (in_array('15_y', $ValidasiInput) and $AdaTerpakai == 0) {
                                            ?>
                                                <a data-toggle="modal" data-target="#Form_DelPrelim" onclick="DelPrelim(<?php echo $no; ?>);" class="btn btn-solid btn-danger btn-xs col-sm-6">DEL</a>
                                            <?php
                                            } else {
                                                echo '<button class="btn btn-solid btn-danger btn-xs disabled col-sm-6">Del</button>';
                                            }
                                            ?>
                                        </div>
                                    </td>
                                </tr>

                                <input type="text" value="<?php echo $IdMsPrelim; ?>" id="IdMsPrelim_view-<?php echo $no; ?>" hidden>
                                <input type="text" value="<?php echo $NmMsPrelim; ?>" id="NmMsPrelim_view-<?php echo $no; ?>" hidden>
                                <input type="text" value="<?php echo $KdMsCoaProjectDt; ?>" id="KdMsCoaProjectDt_view-<?php echo $no; ?>" hidden>
                                <input type="text" value="<?php echo $KetMsPrelim; ?>" id="KetMsPrelim_view-<?php echo $no; ?>" hidden>
                                <input type="text" value="<?php echo $StatusMsPrelim; ?>" id="StatusMsPrelim_view-<?php echo $no; ?>" hidden>
                                <input type="text" value="<?php echo $KdCoaAcc; ?>" id="KdCoaAcc_view-<?php echo $no; ?>" hidden>
                                <input type="text" value="<?php echo $LockMsKataForm; ?>" id="LockMsKata_view-<?php echo $no; ?>" hidden>
                            <?php
                                $no++;
                            }
                            ?>
                        </body>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

<!-- table -->
<script>
    $(function() {
        $('#example2').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
        });
    });
</script>

<!-- edit budget -->
<script>
    function EditPrelim(no) {
        $("#PesanError_EditPrelim, #BtnReset_EditPrelim, #Loading_EditPrelim").hide();
        $("#ModalTitle_EditPrelim").html("Edit Budgeting Expense");
        $('#Form_EditPrelim').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdMsPrelim_view = $("#IdMsPrelim_view-" + no).val();
        $("#IdMsPrelim_FormAdd").val(IdMsPrelim_view).attr("readonly", "readonly");

        var NmMsPrelim_view = $("#NmMsPrelim_view-" + no).val();
        $("#NmMsPrelim_FormAdd").val(NmMsPrelim_view);

        var KdMsCoaProjectDt_view = $("#KdMsCoaProjectDt_view-" + no).val();
        $("#KdMsCoaProjectDt_FormAdd").val(KdMsCoaProjectDt_view).select2();

        var KetMsPrelim_view = $("#KetMsPrelim_view-" + no).val();
        $("#KetMsPrelim_FormAdd").val(KetMsPrelim_view);

        var StatusMsPrelim_view = $("#StatusMsPrelim_view-" + no).val();
        $("#StatusMsPrelim_FormAdd").val(StatusMsPrelim_view);

        var LockMsKata_view = $("#LockMsKata_view-" + no).val();
        $("#LockMsKata_FormAdd").val(LockMsKata_view).attr("readonly", "readonly");
    }
</script>

<!-- delete -->
<script>
    function DelPrelim(no) {
        $("#PesanError_DelPrelim, #BtnReset_DelPrelim, #Loading_DelPrelim").hide();
        $("#ModalTitle_DelPrelim").html("Delete Preliminaries");
        $('#Form_DelPrelim').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdMsPrelim_view = $("#IdMsPrelim_view-" + no).val();
        $("#IdMsPrelim_FormDel").val(IdMsPrelim_view).attr("readonly", "readonly");

        var NmMsPrelim_view = $("#NmMsPrelim_view-" + no).val();
        $("#NmMsPrelim_FormDel").val(NmMsPrelim_view).attr("readonly", "readonly");

        var KdMsCoaProjectDt_view = $("#KdMsCoaProjectDt_view-" + no).val();
        $("#KdMsCoaProjectDt_FormDel").val(KdMsCoaProjectDt_view).removeAttr("readonly");

        var KetMsPrelim_view = $("#KetMsPrelim_view-" + no).val();
        $("#KetMsPrelim_FormDel").val(KetMsPrelim_view).attr("readonly", "readonly");

        var StatusMsPrelim_view = $("#StatusMsPrelim_view-" + no).val();
        $("#StatusMsPrelim_FormDel").val(StatusMsPrelim_view).attr("readonly", "readonly");

        var LockMsKata_view = $("#LockMsKata_view-" + no).val();
        $("#LockMsKata_FormDel").val(LockMsKata_view).attr("readonly", "readonly");

        var KdCoaAcc_view = $("#KdCoaAcc_view-" + no).val();
        $("#KdCoaAcc_FormDel").val(KdCoaAcc_view).removeAttr("readonly");
    }
</script>

<!-- edit Accounting -->
<script>
    function EditAcc(no) {
        $("#PesanError_EditAcc, #BtnReset_EditAcc, #Loading_EditAcc").hide();
        $("#ModalTitle_EditAcc").html("Edit Accounting Account");
        $('#Form_EditAcc').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdMsPrelim_view = $("#IdMsPrelim_view-" + no).val();
        $("#IdMsPrelim_FormAcc").val(IdMsPrelim_view).attr("readonly", "readonly");

        var NmMsPrelim_view = $("#NmMsPrelim_view-" + no).val();
        $("#NmMsPrelim_FormAcc").val(NmMsPrelim_view).attr("readonly", "readonly");

        var KetMsPrelim_view = $("#KetMsPrelim_view-" + no).val();
        $("#KetMsPrelim_FormAcc").val(KetMsPrelim_view).attr("readonly", "readonly");

        var StatusMsPrelim_view = $("#StatusMsPrelim_view-" + no).val();
        $("#StatusMsPrelim_FormAcc").val(StatusMsPrelim_view).attr("readonly", "readonly");

        var KdCoaAcc_view = $("#KdCoaAcc_view-" + no).val();
        $("#KdCoaAcc_FormAcc").val(KdCoaAcc_view).select2();

        var LockMsKata_view = $("#LockMsKata_view-" + no).val();
        $("#LockMsKata_FormAcc").val(LockMsKata_view).attr("readonly", "readonly");
    }
</script>

<!-- Lock -->
<script>
    function LockPrelim(no) {
        $("#PesanError_LockPrelim, #BtnReset_LockPrelim, #Loading_LockPrelim").hide();
        $("#ModalTitle_LockPrelim").html("Lock Data");
        $('#Form_LockPrelim').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdMsPrelim_view = $("#IdMsPrelim_view-" + no).val();
        $("#IdMsPrelim_FormLock").val(IdMsPrelim_view).attr("readonly", "readonly");

        var NmMsPrelim_view = $("#NmMsPrelim_view-" + no).val();
        $("#NmMsPrelim_FormLock").val(NmMsPrelim_view).attr("readonly", "readonly");

        var KetMsPrelim_view = $("#KetMsPrelim_view-" + no).val();
        $("#KetMsPrelim_FormLock").val(KetMsPrelim_view).attr("readonly", "readonly");

        var StatusMsPrelim_view = $("#StatusMsPrelim_view-" + no).val();
        $("#StatusMsPrelim_FormLock").val(StatusMsPrelim_view).attr("readonly", "readonly");

        var KdCoaAcc_view = $("#KdCoaAcc_view-" + no).val();
        $("#KdCoaAcc_FormLock").val(KdCoaAcc_view).removeAttr("readonly");

        var KdMsCoaProjectDt_view = $("#KdMsCoaProjectDt_view-" + no).val();
        $("#KdMsCoaProjectDt_FormLock").val(KdMsCoaProjectDt_view).removeAttr("readonly");
    }
</script>