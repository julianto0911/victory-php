<?php
$q1 = mysqli_query($koneksi, "SELECT
                                    tr_asset_project_acc.IdAssetProject,
                                    tr_asset_project_acc.KdCoaDetail,
                                    tr_asset_project_acc.IdMsAssetGroup,
                                    ms_asset_group.NmMsAssetGroup,
                                    mscoa4_detail.NmCoaDetail
                                FROM
                                    tr_asset_project_acc,
                                    ms_asset_group,
                                    mscoa4_detail
                                WHERE
                                    tr_asset_project_acc.IdAssetProject = '" . $IdAssetProject . "'  AND
                                    tr_asset_project_acc.IdMsAssetGroup = ms_asset_group.IdMsAssetGroup AND
                                    tr_asset_project_acc.KdCoaDetail = mscoa4_detail.KdCoaDetail




                                ");
$ada_acc = mysqli_num_rows($q1);

if ($ada_acc == 0) {
?>
    <br><br>
    There is no accounting data recorded for this asset code. <br><br>
    <?php
    if (in_array('53_y', $ValidasiPost)) {
    ?>
        <a data-toggle="modal" data-target="#Form_AddAcc" onclick="AddAcc();" class="btn btn-primary btn-xs col-3">Add Accounting Data</a>
    <?php
    } else {
    ?>
        <a class="btn btn-primary btn-xs col-3 disabled">Add Accounting Data</a>
    <?php
    }
} else {
    $data_q1 = mysqli_fetch_array($q1);
    $NmMsAssetGroup = $data_q1['NmMsAssetGroup'];
    $KdCoaDetail = $data_q1['KdCoaDetail'];
    $NmCoaDetail = $data_q1['NmCoaDetail'];
    $IdMsAssetGroup = $data_q1['IdMsAssetGroup'];

    ?>
    <div class="row">
        <div class="col-sm text-right">
            <?php
            if ($StatusAssetHd == 'a') {
            ?>
                <a data-toggle="modal" data-target="#Form_EditAcc" onclick="EditAcc();" class="btn btn-warning btn-xs col-2">Edit Acc Data</a>
            <?php
            } else {
            ?>
                <a class="btn btn-warning btn-xs col-2 disabled">Edit Acc Data</a>
            <?php
            }
            ?>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-2">
            <label class="text-muted">Asset group </label>
        </div>
        <div class="col-sm">
            : <?php echo $NmMsAssetGroup; ?>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-2">
            <label class="text-muted">COA </label>
        </div>
        <div class="col-sm">
            : <?php echo $KdCoaDetail . ' - ' . $NmCoaDetail; ?>
        </div>
    </div>


    <input type="number" id="IdMsAssetGroup_viewAcc" value="<?php echo $IdMsAssetGroup; ?>" hidden>
    <input type="number" id="KdCoaDetail_viewAcc" value="<?php echo $KdCoaDetail; ?>" hidden>

<?php

}




?>

<!-- AddAcc -->
<script>
    function AddAcc() {
        $("#PesanError_AddAcc, #Loading_AddAcc, #BtnReset_AddAcc").hide();
        $("#ModalTitle_AddAcc").html("Add Accounting Data");

        var IdProjectDefault = $("#IdProjectDefault").val();
        $("#IdProjectDefault_FormAddAcc").val(IdProjectDefault).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormAddAcc").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormAddAcc").val(NmAsset_view).attr("readonly", "readonly");

    }
</script>

<!-- AddAcc -->
<script>
    function EditAcc() {
        $("#PesanError_EditAcc, #Loading_EditAcc, #BtnReset_EditAcc").hide();
        $("#ModalTitle_EditAcc").html("Edit Accounting Data");

        var IdProjectDefault = $("#IdProjectDefault").val();
        $("#IdProjectDefault_FormEditAcc").val(IdProjectDefault).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormEditAcc").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormEditAcc").val(NmAsset_view).attr("readonly", "readonly");

        var IdMsAssetGroup_viewAcc = $("#IdMsAssetGroup_viewAcc").val();
        $("#IdMsAssetGroup_FormEditAcc").val(IdMsAssetGroup_viewAcc).select2();

        var KdCoaDetail_viewAcc = $("#KdCoaDetail_viewAcc").val();
        $("#KdCoaDetail_FormEditAcc").val(KdCoaDetail_viewAcc).select2();

    }
</script>