<div class="row">
    <div class="col-sm">
        <?php
        include 'View_Saldo.php'; //Saldo budget
        ?>
    </div>
</div>
<br>
<div class="row">
    <div class="col-sm-2">
        <?php
        if (in_array('9_y', $ValidasiInput)) {
            echo '<a data-toggle="modal" data-target="#Form_AddNewRequest" onclick="AddRequest();" class="btn btn-outline-success btn-xs col-sm"><i class="fa-solid fa-plus"></i> DO Request</a>';
        } else {
            echo '<a class="btn btn-outline-success btn-xs col-sm  disabled"><i class="fa-solid fa-plus"></i> DO Request</a>';
        }
        ?>
    </div>

    <div class="col-sm-2">
        <?php
        if (in_array('104_y', $ValidasiInput)) {
            echo '<a data-toggle="modal" data-target="#Form_AddPo" onclick="AddPo();" class="btn btn-outline-success btn-xs col-sm"><i class="fa-solid fa-plus"></i> Open New PO</a>';
        } else {
            echo '<a class="btn btn-outline-success btn-xs col-sm  disabled"><i class="fa-solid fa-plus"></i> Open New PO</a>';
        }
        ?>
    </div>

    <div class="col-sm-2">
        <?php
        if (in_array('106_y', $ValidasiInput)) {
            echo '<a data-toggle="modal" data-target="#Form_AddRtr" onclick="AddRtr();" class="btn btn-outline-danger btn-xs col-sm"><i class="fa-solid fa-minus"></i> PO Return</a>';
        } else {
            echo '<a class="btn btn-outline-danger btn-xs col-sm  disabled"><i class="fa-solid fa-plus"></i> PO Return</a>';
        }
        ?>
    </div>

    <div class="col-sm-2">
        <?php
        if (in_array('169_y', $ValidasiInput)) {
            echo '<a data-toggle="modal" data-target="#Form_AddSales" onclick="AddSales();" class="btn btn-outline-warning btn-xs col-sm"><i class="fa-solid fa-minus"></i> Sales</a>';
        } else {
            echo '<a class="btn btn-outline-warning btn-xs col-sm  disabled"><i class="fa-solid fa-minus"></i> Sales</a>';
        }
        ?>
    </div>

</div>

<br>

<div id="pesan-sukses" class="callout callout-success"></div>

<div class="row">
    <div class="col-sm">
        <?php
        include 'View_Transaksi1.php'; //DO List
        ?>
    </div>
</div>

<!-- add new Do request -->
<script>
    function AddRequest() {
        $("#PesanError_AddNewRequest, #Loading_AddNewRequest, #BtnReset_AddNewRequest, #Detail_Order_Controller_Div").hide();
        $("#ModalTitle_AddNewRequest").html("Add New Order");
        $('#Form_AddNewRequest').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_Default = $("#IdProject_Default").val();
        $("#IdProjectDefaultForm_1").val(IdProject_Default).attr("readonly", "readonly");

        var PakaiRapDefault = $("#PakaiRapDefault").val();
        $("#PakaiRapDefault_FormAddRequest").val(PakaiRapDefault).attr("readonly", "readonly");




    }
</script>

<!-- add new po -->
<script>
    function AddPo() {
        $("#PesanError_AddPo, #Loading_AddPo, #BtnReset_AddPo, #DetailPphId").hide();
        $("#ModalTitle_AddPo").html("Add New Purchase Order");
        $('#Form_AddPo').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_Default = $("#IdProject_Default").val();
        $("#IdProject_Default_Form").val(IdProject_Default).attr("readonly", "readonly");

        var PakaiRapDefault = $("#PakaiRapDefault").val();
        $("#PakaiRapDefault_Default_Form").val(PakaiRapDefault).attr("readonly", "readonly");

        //content
        var NmProject_Default = $("#NmProject_Default").val();
        $("#NmProject_Default_Form").val(NmProject_Default).attr("readonly", "readonly");

    }
</script>

<!-- add new retur -->
<script>
    function AddRtr() {
        $("#PesanError_AddRtr, #Loading_AddRtr, #BtnReset_AddRtr, #detailId").hide();
        $("#ModalTitle_AddRtr").html("CREATE PO RETURN");
        $('#Form_AddRtr').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_Default = $("#IdProject_Default").val();
        $("#IdProject_FormAddRtr").val(IdProject_Default).attr("readonly", "readonly");

        var PakaiRapDefault = $("#PakaiRapDefault").val();
        $("#PakaiRapDefault_FormAddRtr").val(PakaiRapDefault).attr("readonly", "readonly");

        //content
        var NmProject_Default = $("#NmProject_Default").val();
        $("#NmProject_FormAddRtr").val(NmProject_Default).attr("readonly", "readonly");
    }
</script>

<!-- Add kalender direct PO-->
<script>
    function AddTanggal() {
        $("#PesanError_AddTanggal, #Loading_AddTanggal, #BtnReset_AddTanggal").hide();
        $("#ModalTitle_AddTanggal").html("Direct PO New Date");
        $('#Form_AddTanggal').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_Default = $("#IdProject_Default").val();
        $("#IdProject_FormAddTanggal").val(IdProject_Default).attr("readonly", "readonly");

        var PakaiRapDefault = $("#PakaiRapDefault").val();
        $("#PakaiRapDefault_FormAddTanggal").val(PakaiRapDefault).attr("readonly", "readonly");

        //content
        var NmProject_Default = $("#NmProject_Default").val();
        $("#NmProject_FormAddTanggal").val(NmProject_Default).attr("readonly", "readonly");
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
        var IdProject_Default = $("#IdProject_Default").val();
        $("#IdProjectDefault_FormReim").val(IdProject_Default).attr("readonly", "readonly");

        var PakaiRapDefault = $("#PakaiRapDefault").val();
        $("#PakaiRapDefault_FormReim").val(PakaiRapDefault).attr("readonly", "readonly");

        //content
        var NmProject_Default = $("#NmProject_Default").val();
        $("#NmProjectDefault_FormReim").val(NmProject_Default).attr("readonly", "readonly");

    }
</script>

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
                [4, "desc"],
            ],
        });
    });
</script>

<!-- add new sales -->
<script>
    function AddSales() {
        $("#PesanError_AddSales, #Loading_AddSales, #BtnReset_AddSales").hide();
        $("#ModalTitle_AddSales").html("Create New Sales");
        $('#Form_AddSales').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProject_Default = $("#IdProject_Default").val();
        $("#IdProjectDefault_FormAddSales").val(IdProject_Default).attr("readonly", "readonly");

        var PakaiRapDefault = $("#PakaiRapDefault").val();
        $("#PakaiRapDefault_FormAddSales").val(PakaiRapDefault).attr("readonly", "readonly");

        //content
        var NmProject_Default = $("#NmProject_Default").val();
        $("#NmProjectDefault_FormAddSales").val(NmProject_Default).attr("readonly", "readonly");

    }
</script>