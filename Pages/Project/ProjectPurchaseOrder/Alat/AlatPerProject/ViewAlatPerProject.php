<div class="row">
    <div class="col-sm">
        <?php
        //echo 'PakaiRap = ' . $PakaiRap . '<br>';
        include 'View_Saldo.php';
        ?>
    </div>
</div>

<br>

<div class="row">

    <?php
    echo '<div class="col-sm-1">';
    if (in_array('28_y', $ValidasiInput)) {
        echo '<a data-toggle="modal" data-target="#Form_AddReqAlat" onclick="AddReqAlat();" class="btn btn-primary btn-block btn-xs col-sm" id="Btn_AddReqAlat">Drop Order</a>';
    }
    echo '</div>';


    echo '<div class="col-sm-1">';
    if (in_array('152_y', $ValidasiInput)) {
        echo '<a data-toggle="modal" data-target="#Form_AddSpkRtr" onclick="AddSpkRtr();" class="btn btn-danger btn-block btn-xs col-sm">Create Return</a>';
    } else {
        echo '<a class="btn btn-danger btn-block btn-xs col-sm disabled">Create Return</a>';
    }
    echo '</div>';
    ?>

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

<!-- DROP ORDER -->
<script>
    function AddReqAlat() {
        $("#PesanError_AddReqAlat, #Loading_AddReqAlat, #BtnReset_AddReqAlat").hide();
        $("#ModalTitle_AddReqAlat").html("Add New Request");
        $('#Form_AddReqAlat').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdProject_Default = $("#IdProject_Default").val();
        $("#IdProject_Default_FormAddReqAlat").val(IdProject_Default).attr("readonly", "readonly");

        var NmProject_Default = $("#NmProject_Default").val();
        $("#NmProject_Default_FormAddReqAlat").val(NmProject_Default).attr("readonly", "readonly");

        var PakaiRapDefault = $("#PakaiRapDefault").val();
        $("#PakaiRapDefault_FormAddReqAlat").val(PakaiRapDefault).attr("readonly", "readonly");

        //tele
        var TelegramNotif_Default = $("#TelegramNotif_Default").val();
        $("#TelegramNotif_FormAddReqAlat").val(TelegramNotif_Default).attr("readonly", "readonly");
    }
</script>


<!-- add new RETUR-->
<script>
    function AddSpkRtr() {
        $("#PesanError_AddSpkRtr, #BtnReset_AddSpkRtr, #Loading_AddSpkRtr, #Detail1Id").hide();
        $("#ModalTitle_AddSpkRtr").html("Add New Data");

        //last oke
        $('#Form_AddSpkRtr').modal({
            backdrop: 'static',
            keyboard: false
        }).on('shown.bs.modal', function() {
            $('#BtnClose_AddSpkRtr').focus();
        });

        //Default
        var IdProject_Default = $("#IdProject_Default").val();
        $("#IdProjectDefault_FormAddSpkRtr").val(IdProject_Default).attr("readonly", "readonly");

        var PakaiRapDefault = $("#PakaiRapDefault").val();
        $("#PakaiRapDefault_FormAddSpkRtr").val(PakaiRapDefault).attr("readonly", "readonly");

        var NmProject_Default = $("#NmProject_Default").val();
        $("#NmProjectDefault_FormAddSpkRtr").val(NmProject_Default).attr("readonly", "readonly");

        //condent

    }
</script>