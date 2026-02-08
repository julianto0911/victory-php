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
                    <div class="row">
                        <div class="col-sm">
                            <table class="table table-sm table-hover" style="width: 100%;" id="TableTransferId">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Date</th>
                                        <th>Employee ID</th>
                                        <th>Employee Name</th>
                                        <th>Description</th>
                                        <th>Notes</th>
                                        <th>Status</th>
                                        <th>Rejection</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                        payroll_tr_transfer.IdTrTransfer,
                                                                        payroll_tr_transfer.TglTrTransfer,
                                                                        payroll_tr_transfer.IdEmployee,
                                                                        payroll_ms_employee.NmEmployee,
                                                                        payroll_tr_transfer.TransferType,
                                                                        payroll_tr_transfer.IdTujuan,
                                                                        payroll_tr_transfer.CatTrTransaksi,
                                                                        payroll_tr_transfer.StatusTrTransaksi,
                                                                        payroll_tr_transfer.AlasanRejectPm,
                                                                        payroll_tr_transfer.AlasanRejectOd
                                                                    FROM
                                                                        payroll_tr_transfer,
                                                                        payroll_ms_employee
                                                                    WHERE
                                                                        payroll_tr_transfer.IdProjectAsal = '" . $IdProjectDefault . "' AND
                                                                        payroll_tr_transfer.IdEmployee = payroll_ms_employee.IdEmployee  
                                                                ");

                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdTrTransfer = $data_q1['IdTrTransfer'];
                                        $TglTrTransfer = $data_q1['TglTrTransfer'];

                                        $IdEmployee = $data_q1['IdEmployee'];
                                        $NmEmployee = $data_q1['NmEmployee'];

                                        $CatTrTransaksi = $data_q1['CatTrTransaksi'];

                                        $StatusTrTransaksi = $data_q1['StatusTrTransaksi'];
                                        if ($StatusTrTransaksi == 'A') {
                                            $StatusKata = '<quote><i class="fa-solid fa-lock-open text-success"></i> Open</quote>';
                                        } else if ($StatusTrTransaksi == 'D') {
                                            $StatusKata = '<quote><i class="fa-solid fa-lock-open text-warning"></i>   Waiting For PM Posting</quote>';
                                        } else if ($StatusTrTransaksi == 'B') {
                                            $StatusKata = '<quote><i class="fa-solid fa-lock-open text-warning"></i>     Waiting For HR Manager Approval</quote>';
                                        } else if ($StatusTrTransaksi == 'C') {
                                            $StatusKata = '<quote><i class="fa-solid fa-lock text-danger"></i>      Completed</quote>';
                                        }


                                        $TransferType = $data_q1['TransferType'];
                                        $IdTujuan = $data_q1['IdTujuan'];
                                        if ($TransferType == 1) {
                                            //mutasi cabang
                                            $q2 = mysqli_query($koneksi, "SELECT
                                                                                NmProject AS NmTujuan
                                                                            FROM
                                                                                tr_project
                                                                            WHERE
                                                                                IdProject = '" . $IdTujuan . "'
                                                                        ");
                                        }
                                        $data_q2 = mysqli_fetch_assoc($q2);
                                        $NmTujuan = $data_q2['NmTujuan'];

                                        $AlasanRejectPm = $data_q1['AlasanRejectPm'];
                                        $AlasanRejectOd = $data_q1['AlasanRejectOd'];



                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td><?php echo datetoindo($TglTrTransfer); ?></td>
                                            <td><?php echo $IdEmployee; ?></td>
                                            <td><?php echo $NmEmployee; ?></td>
                                            <td>
                                                <?php
                                                if ($TransferType == '1') {
                                                    echo 'Mutasi Cabang Ke #' . $IdTujuan . '-' . $NmTujuan;
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo $CatTrTransaksi; ?></td>
                                            <td><?php echo $StatusKata; ?></td>
                                            <td>
                                                <?php
                                                if ($AlasanRejectPm != '') {
                                                    echo '<i class="fa-regular fa-lightbulb text-danger"></i> PM : ' . ucfirst(strtolower($AlasanRejectPm));
                                                }
                                                if ($AlasanRejectOd != '') {
                                                    echo '<i class="fa-regular fa-lightbulb text-danger"></i> HR : ' . ucfirst(strtolower($AlasanRejectOd));
                                                }

                                                ?>
                                            </td>
                                            <td>
                                                <a data-toggle="modal" data-target="#Form_View" onclick="ViewTransfer(<?php echo $no; ?>);" class="btn btn-info btn-xs">View</a>
                                                <?php
                                                if ($StatusTrTransaksi == 'A' and  in_array('102_y', $ValidasiInput)) {
                                                ?>
                                                    <a data-toggle="modal" data-target="#Form_Del" onclick="DelTransfer(<?php echo $no; ?>);" class="btn btn-danger btn-xs">Del</a>
                                                    <a data-toggle="modal" data-target="#Form_Edit" onclick="EditTransfer(<?php echo $no; ?>);" class="btn btn-warning btn-xs">Edit</a>
                                                    <a data-toggle="modal" data-target="#Form_Submit" onclick="SumbitTransfer(<?php echo $no; ?>);" class="btn btn-primary btn-xs">Submit</a>
                                                    <?php
                                                }
                                                if ($StatusTrTransaksi == 'D') {
                                                    if (in_array('102_y', $ValidasiInput)) {
                                                    ?>
                                                        <a data-toggle="modal" data-target="#Form_Unsubmit" onclick="UnsubmitTransfer(<?php echo $no; ?>);" class="btn btn-outline-info btn-xs">UnSubmit</a>
                                                    <?php
                                                    }
                                                    if (in_array('102_y', $ValidasiPost)) {
                                                    ?>
                                                        <a data-toggle="modal" data-target="#Form_Post" onclick="PostTransfer(<?php echo $no; ?>);" class="btn bg-fuchsia btn-xs">Posting</a>
                                                    <?php
                                                    }
                                                    ?>
                                                <?php
                                                }
                                                if ($StatusTrTransaksi == 'B' and in_array('102_y', $ValidasiApprove)) {
                                                ?>
                                                    <a data-toggle="modal" data-target="#Form_Approve" onclick="ApproveTransfer(<?php echo $no; ?>);" class="btn btn-success btn-xs">Approve</a>
                                                    <?php
                                                    ?>
                                                <?php
                                                }

                                                ?>
                                            </td>
                                        </tr>

                                        <input type="text" id="IdEmployee_view-<?php echo $no; ?>" value="<?php echo $IdEmployee; ?>"  readonly hidden>
                                        <input type="text" id="TransferType_view-<?php echo $no; ?>" value="<?php echo $TransferType; ?>" hidden readonly>
                                        <input type="text" id="IdTujuan_view-<?php echo $no; ?>" value="<?php echo $IdTujuan; ?>" hidden readonly>
                                        <input type="text" id="CatTrTransaksi_view-<?php echo $no; ?>" value="<?php echo $CatTrTransaksi; ?>" hidden readonly>
                                        <input type="text" id="IdTrTransfer_view-<?php echo $no; ?>" value="<?php echo $IdTrTransfer; ?>" hidden readonly>
                                        <input type="text" id="TglTrTransfer_view-<?php echo $no; ?>" value="<?php echo DatePendek($TglTrTransfer); ?>" hidden readonly>
                                        <input type="text" id="IdTujuan_view-<?php echo $no; ?>" value="<?php echo $IdTujuan; ?>" hidden readonly>


                                    <?php

                                        $no++;
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

<!-- table -->
<script>
    $(function() {
        $('#TableTransferId').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
            "order": [
                [6, "desc"],
                [4, "asc"]
            ],
        });
    });
</script>

<!-- edit -->
<script>
    function EditTransfer(id) {
        $("#PesanError_Edit, #Loading_Edit, #BtnReset_Edit, #AddDetail2Div").hide();
        $("#ModalTitle_Edit").html("Edit Transfer");
        $('#Form_Edit').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormEdit").val(IdProjectDefault_view).attr("readonly", "readonly");

        //contetn
        var IdTrTransfer_view = $("#IdTrTransfer_view-" + id).val();
        $("#IdTrTransfer_FormEdit").val(IdTrTransfer_view);

        var IdEmployee_view = $("#IdEmployee_view-" + id).val();
        $("#IdEmployee_FormEdit").val(IdEmployee_view).attr("readonly", "readonly");

        var CatTrTransaksi_view = $("#CatTrTransaksi_view-" + id).val();
        $("#KetTransfer_FormEdit").val(CatTrTransaksi_view);

        var TglTrTransfer_view = $("#TglTrTransfer_view-" + id).val();
        $("#TglTrTransfer_FormEdit").val(TglTrTransfer_view);





    }
</script>

<!-- delete -->
<script>
    function DelTransfer(id) {
        $("#PesanError_Del, #Loading_Del, #BtnReset_Del, #DetailDelDiv").hide();
        $("#ModalTitle_Del").html("Delete Transfer");
        $('#Form_Del').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormDel").val(IdProjectDefault_view).attr("readonly", "readonly");

        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormDel").val(NmProjectDefault_view).attr("readonly", "readonly");



        //contetn
        var IdTrTransfer_view = $("#IdTrTransfer_view-" + id).val();
        $("#IdTrTransfer_FormDel").val(IdTrTransfer_view).attr("readonly", "readonly");

        var IdEmployee_view = $("#IdEmployee_view-" + id).val();
        $("#IdEmployee_FormDel").val(IdEmployee_view).attr("readonly", "readonly");

        var CatTrTransaksi_view = $("#CatTrTransaksi_view-" + id).val();
        $("#KetTransfer_FormDel").val(CatTrTransaksi_view).attr("readonly", "readonly");

        var TglTrTransfer_view = $("#TglTrTransfer_view-" + id).val();
        $("#TglTrTransfer_FormDel").val(TglTrTransfer_view).attr("readonly", "readonly");

        var TransferType_view = $("#TransferType_view-" + id).val();
        $("#TransferType_FormDel").val(TransferType_view).attr("readonly", "readonly");

        var IdTujuan_view = $("#IdTujuan_view-" + id).val();
        $("#IdTujuan_FormDel").val(IdTujuan_view).attr("readonly", "readonly");

    }
</script>

<!-- sumbit -->
<script>
    function SumbitTransfer(id) {
        $("#PesanError_Submit, #Loading_Submit, #BtnReset_Submit, #DetailDelDiv").hide();
        $("#ModalTitle_Submit").html("Submit Transfer Transaction");
        $('#Form_Submit').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormSubmit").val(IdProjectDefault_view).attr("readonly", "readonly");

        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormSubmit").val(NmProjectDefault_view).attr("readonly", "readonly");



        //contetn
        var IdTrTransfer_view = $("#IdTrTransfer_view-" + id).val();
        $("#IdTrTransfer_FormSubmit").val(IdTrTransfer_view).attr("readonly", "readonly");

        var IdEmployee_view = $("#IdEmployee_view-" + id).val();
        $("#IdEmployee_FormSubmit").val(IdEmployee_view).attr("readonly", "readonly");

        var CatTrTransaksi_view = $("#CatTrTransaksi_view-" + id).val();
        $("#KetTransfer_FormSubmit").val(CatTrTransaksi_view).attr("readonly", "readonly");

        var TglTrTransfer_view = $("#TglTrTransfer_view-" + id).val();
        $("#TglTrTransfer_FormSubmit").val(TglTrTransfer_view).attr("readonly", "readonly");

        var TransferType_view = $("#TransferType_view-" + id).val();
        $("#TransferType_FormSubmit").val(TransferType_view).attr("readonly", "readonly");

        var IdTujuan_view = $("#IdTujuan_view-" + id).val();
        $("#IdTujuan_FormSubmit").val(IdTujuan_view).attr("readonly", "readonly");

    }
</script>

<!-- view -->
<script>
    function ViewTransfer(id) {
        $("#PesanError_View, #Loading_View, #BtnReset_View, #DetailDelDiv").hide();
        $("#ModalTitle_View").html("View Transfer Transaction");
        $('#Form_View').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormView").val(IdProjectDefault_view).attr("readonly", "readonly");

        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormView").val(NmProjectDefault_view).attr("readonly", "readonly");



        //contetn
        var IdTrTransfer_view = $("#IdTrTransfer_view-" + id).val();
        $("#IdTrTransfer_FormView").val(IdTrTransfer_view).attr("readonly", "readonly");

        var IdEmployee_view = $("#IdEmployee_view-" + id).val();
        $("#IdEmployee_FormView").val(IdEmployee_view).attr("readonly", "readonly");

        var CatTrTransaksi_view = $("#CatTrTransaksi_view-" + id).val();
        $("#KetTransfer_FormView").val(CatTrTransaksi_view).attr("readonly", "readonly");

        var TglTrTransfer_view = $("#TglTrTransfer_view-" + id).val();
        $("#TglTrTransfer_FormView").val(TglTrTransfer_view).attr("readonly", "readonly");

        var TransferType_view = $("#TransferType_view-" + id).val();
        $("#TransferType_FormView").val(TransferType_view).attr("readonly", "readonly");

        var IdTujuan_view = $("#IdTujuan_view-" + id).val();
        $("#IdTujuan_FormView").val(IdTujuan_view).attr("readonly", "readonly");

    }
</script>

<!-- Unsumbit -->
<script>
    function UnsubmitTransfer(id) {
        $("#PesanError_Unsubmit, #Loading_Unsubmit, #BtnReset_Unsubmit, #DetailDelDiv").hide();
        $("#ModalTitle_Unsubmit").html("Unsubmit Transfer Transaction");
        $('#Form_Unsubmit').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormUnsubmit").val(IdProjectDefault_view).attr("readonly", "readonly");

        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormUnsubmit").val(NmProjectDefault_view).attr("readonly", "readonly");



        //contetn
        var IdTrTransfer_view = $("#IdTrTransfer_view-" + id).val();
        $("#IdTrTransfer_FormUnsubmit").val(IdTrTransfer_view).attr("readonly", "readonly");

        var IdEmployee_view = $("#IdEmployee_view-" + id).val();
        $("#IdEmployee_FormUnsubmit").val(IdEmployee_view).attr("readonly", "readonly");

        var CatTrTransaksi_view = $("#CatTrTransaksi_view-" + id).val();
        $("#KetTransfer_FormUnsubmit").val(CatTrTransaksi_view).attr("readonly", "readonly");

        var TglTrTransfer_view = $("#TglTrTransfer_view-" + id).val();
        $("#TglTrTransfer_FormUnsubmit").val(TglTrTransfer_view).attr("readonly", "readonly");

        var TransferType_view = $("#TransferType_view-" + id).val();
        $("#TransferType_FormUnsubmit").val(TransferType_view).attr("readonly", "readonly");

        var IdTujuan_view = $("#IdTujuan_view-" + id).val();
        $("#IdTujuan_FormUnsubmit").val(IdTujuan_view).attr("readonly", "readonly");

    }
</script>

<!-- PM Posting -->
<script>
    function PostTransfer(id) {
        $("#PesanError_Post, #Loading_Post, #BtnReset_Post, #DetailDelDiv").hide();
        $("#ModalTitle_Post").html("Posting Transfer Transaction");
        $('#Form_Post').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormPost").val(IdProjectDefault_view).attr("readonly", "readonly");

        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormPost").val(NmProjectDefault_view).attr("readonly", "readonly");


        //contetn
        var IdTrTransfer_view = $("#IdTrTransfer_view-" + id).val();
        $("#IdTrTransfer_FormPost").val(IdTrTransfer_view).attr("readonly", "readonly");

        var IdEmployee_view = $("#IdEmployee_view-" + id).val();
        $("#IdEmployee_FormPost").val(IdEmployee_view).attr("readonly", "readonly");

        var CatTrTransaksi_view = $("#CatTrTransaksi_view-" + id).val();
        $("#KetTransfer_FormPost").val(CatTrTransaksi_view).attr("readonly", "readonly");

        var TglTrTransfer_view = $("#TglTrTransfer_view-" + id).val();
        $("#TglTrTransfer_FormPost").val(TglTrTransfer_view).attr("readonly", "readonly");

        var TransferType_view = $("#TransferType_view-" + id).val();
        $("#TransferType_FormPost").val(TransferType_view).attr("readonly", "readonly");

        var IdTujuan_view = $("#IdTujuan_view-" + id).val();
        $("#IdTujuan_FormPost").val(IdTujuan_view).attr("readonly", "readonly");

    }
</script>

<!-- HR Approval -->
<script>
    function ApproveTransfer(id) {
        $("#PesanError_Approve, #Loading_Approve, #BtnReset_Approve, #DetailDelDiv").hide();
        $("#ModalTitle_Approve").html("Approval Transfer Transaction");
        $('#Form_Approve').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormApprove").val(IdProjectDefault_view).attr("readonly", "readonly");

        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormApprove").val(NmProjectDefault_view).attr("readonly", "readonly");


        //contetn
        var IdTrTransfer_view = $("#IdTrTransfer_view-" + id).val();
        $("#IdTrTransfer_FormApprove").val(IdTrTransfer_view).attr("readonly", "readonly");

        var IdEmployee_view = $("#IdEmployee_view-" + id).val();
        $("#IdEmployee_FormApprove").val(IdEmployee_view).attr("readonly", "readonly");

        var CatTrTransaksi_view = $("#CatTrTransaksi_view-" + id).val();
        $("#KetTransfer_FormApprove").val(CatTrTransaksi_view).attr("readonly", "readonly");

        var TglTrTransfer_view = $("#TglTrTransfer_view-" + id).val();
        $("#TglTrTransfer_FormApprove").val(TglTrTransfer_view).attr("readonly", "readonly");

        var TransferType_view = $("#TransferType_view-" + id).val();
        $("#TransferType_FormApprove").val(TransferType_view).attr("readonly", "readonly");

        var IdTujuan_view = $("#IdTujuan_view-" + id).val();
        $("#IdTujuan_FormApprove").val(IdTujuan_view).attr("readonly", "readonly");

    }
</script>