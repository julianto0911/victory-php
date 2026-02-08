<div class="row">
    <div class="col-sm-5">
    </div>

    <div class="col-sm-3 text-right">
        <?php
        $noDel = 1;
        $q1 = mysqli_query($koneksi, "SELECT
                                            IdAssetFoto,
                                            Foto
                                        FROM
                                            tr_asset_project_foto
                                        WHERE
                                            IdAssetProject = '" . $IdAssetProject . "'
                                        ");
        while ($data_q1 = mysqli_fetch_array($q1)) {
            $IdAssetFoto = $data_q1['IdAssetFoto'];
            $Foto = $data_q1['Foto'];

        ?>
            <a data-toggle="modal" data-target="#Form_DelPic" onclick="DelPic(<?php echo $noDel; ?>);" class="btn btn-danger btn-xs">D#<?php echo $noDel; ?></a>
            <input type="number" id="IdAssetFoto_view-<?php echo $noDel; ?>" value="<?php echo $IdAssetFoto; ?>" hidden readonly>
            <input type="text" id="Foto_view-<?php echo $noDel; ?>" value="<?php echo $Foto; ?>" hidden readonly>
        <?php
            $noDel++;
        }
        ?>
    </div>
    <div class="col-sm-2 text-right">
        <?php
        if (in_array('53_y', $ValidasiInput)) {
        ?>
            <a data-toggle="modal" data-target="#Form_AddPic" onclick="AddPic();" class="btn btn-primary btn-xs col-12">Add Photo</a>
        <?php
        } else {
        ?>
            <a class="btn btn-primary btn-xs col-12 disabled">Add Photo</a>
        <?php
        }
        ?>

    </div>
    <div class="col-sm-2 text-right">
        <?php
        if ($StatusAssetHd == 'a') {
            if (in_array('53_y', $ValidasiInput)) {
        ?>
                <a data-toggle="modal" data-target="#Form_EditOver" onclick="EditOver();" class="btn btn-warning btn-xs col-12">Edit Overview</a>
            <?php
            } else {
            ?>
                <a class="btn btn-warning btn-xs col-12 disabled">Edit Overview</a>
            <?php
            }
        } else {
            ?>
            <a class="btn btn-warning btn-xs col-12 disabled">Edit Overview</a>
        <?php
        }
        ?>

    </div>
</div>


<div class="row">
    <div class="col-sm-2">
        <label class="text-muted">Asset Code </label>
    </div>
    <div class="col-sm">
        : <?php echo $IdAssetProject; ?>
    </div>
</div>

<div class="row">
    <div class="col-sm-2">
        <label class="text-muted">Asset Name </label>
    </div>
    <div class="col-sm">
        : <?php echo $NmAsset; ?>
    </div>
</div>

<div class="row">
    <div class="col-sm-2">
        <label class="text-muted">Owner </label>
    </div>
    <div class="col-sm">
        : <?php echo $NmProjectDetail; ?>
    </div>
</div>

<div class="row">
    <div class="col-sm-2">
        <label class="text-muted">Acquisition Date</label>
    </div>
    <div class="col-sm">
        : <?php echo datetoindo($TanggalPerolehan); ?>
    </div>
</div>

<div class="row">
    <div class="col-sm-2">
        <label class="text-muted">Quantity </label>
    </div>
    <div class="col-sm">
        : <?php echo $Qty . ' ' . $NmMsItemSat; ?>
    </div>
</div>

<div class="row">
    <div class="col-sm-2">
        <label class="text-muted">Group </label>
    </div>
    <div class="col-sm">
        : <?php echo $Klasifikasi; ?>
    </div>
</div>

<div class="row">
    <div class="col-sm-2">
        <label class="text-muted">Acquisition Cost</label>
    </div>
    <div class="col-sm">
        : <?php echo number_format($HargaPerolehan, 0, ',', '.'); ?>
    </div>
</div>

<br>

<div class="row">
    <div class="col-sm">
        <?php
        if ($Klasifikasi == 'assy') {
        ?>
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Asset Name</th>
                        <th>Acquisition Date</th>
                        <th class="text-right">Qty</th>
                        <th class="text-right">Acquisition Cost</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q1 = mysqli_query($koneksi, "SELECT
                                                                IdTrAsset AS IdTrAsset_bawah,
                                                                NmAsset AS NmAsset_bawah,
                                                                Qty AS Qty_bawah,
                                                                HargaPerolehan AS HargaPerolehan_bawah,
                                                                TanggalPerolehan AS TglPerolehan_bawah
                                                            FROM
                                                                tr_asset_project
                                                            WHERE
                                                                IdAssetProject = '" . $ParentCode . "' AND
                                                                Klasifikasi = 'assy'
                                                            ");
                    while ($data_q1 = mysqli_fetch_array($q1)) {
                        $IdTrAsset_bawah = $data_q1['IdTrAsset_bawah'];
                        $NmAsset_bawah = $data_q1['NmAsset_bawah'];
                        $Qty_bawah = 1;
                        $HargaPerolehan_bawah = $data_q1['HargaPerolehan_bawah'];
                        $TglPerolehan_bawah = $data_q1['TglPerolehan_bawah'];
                    ?>
                        <tr>
                            <td><?php echo $IdTrAsset_bawah; ?></td>
                            <td><?php echo $NmAsset_bawah; ?></td>
                            <td><?php echo datetoindo($TglPerolehan_bawah); ?></td>
                            <td class="text-right"><?php echo number_format($Qty_bawah, 0, ',', '.'); ?></td>
                            <td class="text-right"><?php echo number_format($HargaPerolehan_bawah, 0, ',', '.'); ?></td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4">TOTAL ACQUISATION COST</th>
                        <th class="text-right">Rp. <?php echo number_format($HargaPerolehan, 0, ',', '.'); ?></th>
                    </tr>
                </tfoot>




            </table>
        <?php
        }


        ?>
    </div>
</div>

<input type="text" id="NmAsset_view" value="<?php echo $NmAsset; ?>" hidden readonly>

<!-- edit spec -->
<script>
    function EditOver() {
        $("#PesanError_EditOver, #Loading_EditOver, #BtnReset_EditOver").hide();
        $("#ModalTitle_EditOver").html("Edit Overview Data");

        var IdProjectDefault = $("#IdProjectDefault").val();
        $("#IdProjectDefault_FormEditOver").val(IdProjectDefault).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormEditOver").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormEditOver").val(NmAsset_view);

    }
</script>

<!-- add picture -->
<script>
    function AddPic() {
        $("#PesanError_AddPic, #Loading_AddPic, #BtnReset_AddPic").hide();
        $("#ModalTitle_AddPic").html("Add New Photo");

        var IdProjectDefault = $("#IdProjectDefault").val();
        $("#IdProjectDefault_FormAddPic").val(IdProjectDefault).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormAddPic").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormAddPic").val(NmAsset_view).attr("readonly", "readonly");
    }
</script>

<!-- Del picture -->
<script>
    function DelPic(noDel) {
        $("#PesanError_DelPic, #Loading_DelPic, #BtnReset_DelPic").hide();
        $("#ModalTitle_DelPic").html("Delete New Photo");

        var IdProjectDefault = $("#IdProjectDefault").val();
        $("#IdProjectDefault_FormDelPic").val(IdProjectDefault).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormDelPic").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormDelPic").val(NmAsset_view).attr("readonly", "readonly");

        var IdAssetFoto_view = $("#IdAssetFoto_view-" + noDel).val();
        $("#IdAssetFoto_FormDelPic").val(IdAssetFoto_view).attr("readonly", "readonly");

        var Foto_view = $("#Foto_view-" + noDel).val();
        $("#Foto_FormDelPic").val(Foto_view).attr("readonly", "readonly");


    }
</script>