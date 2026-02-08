<?php
$q1 = mysqli_query($koneksi, "SELECT
                                    IdAssetSpec,
                                    BrandName,
                                    Model,
                                    Color,
                                    Dimensi,
                                    BahanBakar,
                                    KetAssetSpec,
                                    NoUnit,
                                    NoRangka,
                                    NoMesin,
                                    NoPol
                                FROM
                                    tr_asset_project_spec
                                WHERE
                                    IdAssetProject = '" . $IdAssetProject . "'
                                ");
$ada_spec = mysqli_num_rows($q1);

if ($ada_spec == 0) {
?>
    <br><br>
    There is no specification recorded for this asset code. <br><br>
    <?php
    if (in_array('53_y', $ValidasiInput)) {
    ?>
        <a data-toggle="modal" data-target="#Form_AddSpec" onclick="AddSpec();" class="btn btn-primary btn-xs col-3">Add Specification</a>
    <?php
    } else {
    ?>
        <a class="btn btn-primary btn-xs col-3 disabled">Add Specification</a>
    <?php
    }
} else {
    $data_q1 = mysqli_fetch_array($q1);
    $BrandName = $data_q1['BrandName'];
    $Model = $data_q1['Model'];
    $Color = $data_q1['Color'];
    $Dimensi = $data_q1['Dimensi'];
    $BahanBakar = $data_q1['BahanBakar'];
    $KetAssetSpec = $data_q1['KetAssetSpec'];
    $IdAssetSpec = $data_q1['IdAssetSpec'];

    $NoUnit = $data_q1['NoUnit'];
    $NoRangka = $data_q1['NoRangka'];
    $NoMesin = $data_q1['NoMesin'];

    $NoPol = $data_q1['NoPol'];

    ?>
    <div class="row">
        <div class="col-sm text-right">
            <?php
            if (in_array('53_y', $ValidasiInput)) {
            ?>
                <a data-toggle="modal" data-target="#Form_EditSpec" onclick="EditSpec();" class="btn btn-warning btn-xs col-2">Edit Specification</a>
            <?php
            } else {
            ?>
                <a class="btn btn-warning btn-xs col-2 disabled">Edit Specification</a>
            <?php
            }
            ?>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-2">
            <label class="text-muted">Brand Name </label>
        </div>
        <div class="col-sm">
            : <?php echo $BrandName; ?>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-2">
            <label class="text-muted">Model / Type </label>
        </div>
        <div class="col-sm">
            : <?php echo $Model; ?>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-2">
            <label class="text-muted">Color </label>
        </div>
        <div class="col-sm">
            : <?php echo $Color; ?>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-2">
            <label class="text-muted">Dimension </label>
        </div>
        <div class="col-sm">
            : <?php echo $Dimensi; ?>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-2">
            <label class="text-muted">Power Source</label>
        </div>
        <div class="col-sm">
            : <?php echo $BahanBakar; ?>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-2">
            <label class="text-muted">Number plate</label>
        </div>
        <div class="col-sm">
            : <?php echo $NoPol; ?>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-2">
            <label class="text-muted">VIN</label>
        </div>
        <div class="col-sm">
            : <?php echo $NoUnit; ?>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-2">
            <label class="text-muted">Chassis No</label>
        </div>
        <div class="col-sm">
            : <?php echo $NoRangka; ?>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-2">
            <label class="text-muted">Engine No</label>
        </div>
        <div class="col-sm">
            : <?php echo $NoMesin; ?>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-2">
            <label class="text-muted">Description</label>
        </div>
        <div class="col-sm">
            : <?php echo $KetAssetSpec; ?>
        </div>
    </div>

    <input type="text" id="BrandName_view" value="<?php echo $BrandName; ?>" hidden>
    <input type="text" id="Model_view" value="<?php echo $Model; ?>" hidden>
    <input type="text" id="Color_view" value="<?php echo $Color; ?>" hidden>
    <input type="text" id="Dimensi_view" value="<?php echo $Dimensi; ?>" hidden>
    <input type="text" id="BahanBakar_view" value="<?php echo $BahanBakar; ?>" hidden>
    <input type="text" id="KetAssetSpec_view" value="<?php echo $KetAssetSpec; ?>" hidden>
    <input type="text" id="IdAssetSpec_view" value="<?php echo $IdAssetSpec; ?>" hidden>
    <input type="text" id="NoUnitSpec_view" value="<?php echo $NoUnit; ?>" hidden>
    <input type="text" id="NoRangkaSpec_view" value="<?php echo $NoRangka; ?>" hidden>
    <input type="text" id="NoMesinSpec_view" value="<?php echo $NoMesin; ?>" hidden>
    <input type="text" id="NoPol_view" value="<?php echo $NoPol; ?>" hidden>

<?php
}
?>

<!-- add spec -->
<script>
    function AddSpec() {
        $("#PesanError_AddSpec, #Loading_AddSpec, #BtnReset_AddSpec").hide();
        $("#ModalTitle_AddSpec").html("Add New Spec");

        var IdProjectDefault = $("#IdProjectDefault").val();
        $("#IdProjectDefault_FormAddSpec").val(IdProjectDefault).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormAddSpec").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormAddSpec").val(NmAsset_view).attr("readonly", "readonly");

    }
</script>

<!-- edit spec -->
<script>
    function EditSpec() {
        $("#PesanError_EditSpec, #Loading_EditSpec, #BtnReset_EditSpec").hide();
        $("#ModalTitle_EditSpec").html("Edit Spec Data");

        var IdProjectDefault = $("#IdProjectDefault").val();
        $("#IdProjectDefault_FormEditSpec").val(IdProjectDefault).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view").val();
        $("#IdAssetProject_FormEditSpec").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view").val();
        $("#NmAsset_FormEditSpec").val(NmAsset_view).attr("readonly", "readonly");

        var IdAssetSpec_view = $("#IdAssetSpec_view").val();
        $("#IdAssetSpec_FormEditSpec").val(IdAssetSpec_view).attr("readonly", "readonly");

        var BrandName_view = $("#BrandName_view").val();
        $("#Brand_FormEditSpec").val(BrandName_view);

        var Model_view = $("#Model_view").val();
        $("#Model_FormEditSpec").val(Model_view);

        var Color_view = $("#Color_view").val();
        $("#Color_FormEditSpec").val(Color_view);

        var Dimensi_view = $("#Dimensi_view").val();
        $("#Dimensi_FormEditSpec").val(Dimensi_view);

        var BahanBakar_view = $("#BahanBakar_view").val();
        $("#BahanBakar_FormEditSpec").val(BahanBakar_view);

        var KetAssetSpec_view = $("#KetAssetSpec_view").val();
        $("#KetAssetSpec_FormEditSpec").val(KetAssetSpec_view);

        var NoUnitSpec_view = $("#NoUnitSpec_view").val();
        $("#NoUnit_FormEditSpec").val(NoUnitSpec_view);

        var NoRangkaSpec_view = $("#NoRangkaSpec_view").val();
        $("#NoRangka_FormEditSpec").val(NoRangkaSpec_view);

        var NoMesinSpec_view = $("#NoMesinSpec_view").val();
        $("#NoMesin_FormEditSpec").val(NoMesinSpec_view);

        var NoPol_view = $("#NoPol_view").val();
        $("#NoPol_FormEditSpec").val(NoPol_view);

    }
</script>