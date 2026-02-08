<?php
$q1 = mysqli_query($koneksi, "SELECT
                                    tr_asset_project.IdTrAsset
                                FROM
                                    tr_asset_project
                                WHERE
                                    StatusAssetProject = 'm'
                                ");
$ada_q1 = mysqli_num_rows($q1);

if ($ada_q1 > 0) {
?>
    <table id="TableManual" class="table table-hover table-sm" style="width: 100%;">
        <thead>
            <tr>
                <th>No</th>
                <th>Asset</th>
                <th>Categories</th>
                <th>owner</th>
                <th>Location</th>
                <th>Acquisition</th>
                <th class="text-right">Qty</th>
                <th class="text-center">Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $q2 = mysqli_query($koneksi, "SELECT
                                                        tr_asset_project.IdTrAsset,
                                                        tr_asset_project.IdAssetProject,
                                                        tr_asset_project.NmAsset,
                                                        tr_asset_project.TanggalPerolehan,
                                                        tr_asset_project.IdMsItemSat,
                                                        ms_item_satuan.NmMsItemSat,
                                                        tr_asset_project.Qty,
                                                        tr_asset_project.HargaPerolehan,
                                                        tr_asset_project.IdProject,
                                                        tr_project.NmProject,
                                                        tr_asset_project.StatusAssetProject,
                                                        ms_asset_kategori.NmAssetKat,
                                                        ms_assetgroup.NmAssetGroup,
                                                        tr_asset_project.IdAssetGroup,
                                                        tr_asset_project.IdAssetKat,
                                                        tr_asset_project.IdProjectLocation
                                                    FROM
                                                        tr_asset_project,
                                                        ms_item_satuan,
                                                        tr_project,
                                                        ms_asset_kategori,
                                                        ms_assetgroup
                                                    WHERE
                                                        tr_asset_project.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                                        tr_project.IdProject = tr_asset_project.IdProject AND
                                                        tr_asset_project.StatusAssetProject = 'm' AND
                                                        tr_asset_project.IdAssetKat = ms_asset_kategori.IdAssetKat AND
                                                        tr_asset_project.IdAssetGroup = ms_assetgroup.IdAssetGroup


                                                    ");
            while ($data_q2 = mysqli_fetch_array($q2)) {
                $IdTrAsset = $data_q2['IdTrAsset'];
                $IdAssetProject = $data_q2['IdAssetProject'];
                $NmAsset = $data_q2['NmAsset'];
                $TanggalPerolehan = $data_q2['TanggalPerolehan'];
                $HargaPerolehan = $data_q2['HargaPerolehan'];
                $Qty = $data_q2['Qty'];
                $NmMsItemSat = $data_q2['NmMsItemSat'];
                $NmProject = $data_q2['NmProject'];

                $StatusAssetProject = $data_q2['StatusAssetProject'];
                if ($StatusAssetProject == 'm') {
                    $StatusAssetProjectKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                }

                $NmAssetKat = $data_q2['NmAssetKat'];
                $NmAssetGroup = $data_q2['NmAssetGroup'];

                $IdAssetGroup = $data_q2['IdAssetGroup'];
                $IdAssetKat = $data_q2['IdAssetKat'];

                $IdMsItemSat = $data_q2['IdMsItemSat'];
                $IdProject = $data_q2['IdProject'];

                $IdProjectLocation = $data_q2['IdProjectLocation'];
                $q3 = mysqli_query($koneksi, "SELECT
                                                    NmProject AS NmProjectLocation
                                                FROM
                                                    tr_project
                                                WHERE
                                                    IdProject = '$IdProjectLocation'
                                            ");
                $data_q3 = mysqli_fetch_assoc($q3);
                $NmProjectLocation = $data_q3['NmProjectLocation'];


            ?>
                <tr>
                    <td class="align-middle"><?php echo $no; ?></td>
                    <td>
                        <?php echo $IdAssetProject; ?><br>
                        <quote class="text-muted"><?php echo $NmAsset; ?></quote>
                    </td>
                    <td>
                        <?php echo $NmAssetGroup; ?><br>
                        <quote class="text-muted"><?php echo $NmAssetKat; ?></quote>
                    </td>
                    <td class="">
                        <?php echo '#' . $IdProject . ' <br> ' . $NmProject; ?><br>
                    </td>
                    <td class="">
                        <?php echo '#' . $IdProjectLocation . ' <br> ' . $NmProjectLocation; ?><br>
                    </td>

                    <td>
                        Rp. <?php echo number_format($HargaPerolehan, 0, ',', '.'); ?><br>
                        <quote class="text-muted"><?php echo DateToIndo($TanggalPerolehan); ?></quote>
                    </td>
                    <td class="text-right">
                        <?php echo number_format($Qty, 0, ',', '.'); ?><br>
                        <quote class="text-muted"><?php echo $NmMsItemSat; ?></quote>
                    </td>
                    <td class="align-middle text-center">
                        <?php echo $StatusAssetProjectKata; ?><br>
                    </td>
                    <td class="align-middle text-right">
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-default" data-toggle="dropdown">Action</button>
                            <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown"><span class="sr-only">Toggle Dropdown</span></button>
                            <div class="dropdown-menu" role="menu">
                                <?php
                                if (in_array('52_y', $ValidasiInput)) {
                                ?>
                                    <a class="dropdown-item" data-toggle="modal" data-target="#Form_DelManual" onclick="DelManual(<?php echo $no; ?>);">Delete</a>
                                    <a class="dropdown-item" data-toggle="modal" data-target="#Form_EditManual" onclick="EditManual(<?php echo $no; ?>);">Edit</a>
                                <?php
                                }
                                if (in_array('52_y', $ValidasiPost)) {
                                ?>
                                    <a class="dropdown-item" data-toggle="modal" data-target="#Form_PostManual" onclick="PostManual(<?php echo $no; ?>);">Posting</a>
                                <?php
                                }
                                ?>


                            </div>
                        </div>
                    </td>
                </tr>

                <input type="number" id="IdTrAsset_view-<?php echo $no; ?>" value="<?php echo $IdTrAsset; ?>" hidden readonly>
                <input type="text" id="IdAssetProject_view-<?php echo $no; ?>" value="<?php echo $IdAssetProject; ?>" hidden readonly>
                <input type="text" id="NmAsset_view-<?php echo $no; ?>" value="<?php echo $NmAsset; ?>" hidden readonly>
                <input type="text" id="TanggalPerolehan_view-<?php echo $no; ?>" value="<?php echo DatePendek($TanggalPerolehan); ?>" hidden readonly>
                <input type="text" id="IdAssetGroup_view-<?php echo $no; ?>" value="<?php echo $IdAssetGroup; ?>" hidden readonly>
                <input type="text" id="IdAssetKat_view-<?php echo $no; ?>" value="<?php echo $IdAssetKat; ?>" hidden readonly>

                <input type="text" id="HargaPerolehan_view-<?php echo $no; ?>" value="Rp. <?php echo number_format($HargaPerolehan, 0, ',', '.'); ?>" hidden readonly>
                <input type="text" id="Qty_view-<?php echo $no; ?>" value="<?php echo number_format($Qty, 0, ',', '.'); ?>" hidden readonly>
                <input type="text" id="IdMsItemSat_view-<?php echo $no; ?>" value="<?php echo $IdMsItemSat; ?>" hidden readonly>

                <input type="number" id="IdProject_view-<?php echo $no; ?>" value="<?php echo $IdProject; ?>" hidden readonly>
                <input type="text" id="NmProject_view-<?php echo $no; ?>" value="<?php echo $NmProject; ?>" hidden readonly>

                <input type="text" id="IdProjectLocation_view-<?php echo $no; ?>" value="<?php echo $IdProjectLocation; ?>" hidden readonly>

            <?php
                $no++;
            }
            ?>

        </tbody>
    </table>
<?php
} else {
    echo '<i class="fa-solid fa-circle-info"></i> No Data';
}
?>

<!-- table properties -->
<script>
    $(function() {
        $('#TableManual').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
        });
    });
</script>

<!-- Posting -->
<script>
    function PostManual(no) {
        $("#PesanError_PostManual, #BtnReset_PostManual, #Loading_PostManual").hide();
        $("#ModalTitle_PostManual").html("Posting Asset Manual");
        $('#Form_PostManual').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdTrAsset_view = $("#IdTrAsset_view-" + no).val();
        $("#IdTrAsset_PostManual").val(IdTrAsset_view).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view-" + no).val();
        $("#IdAssetProject_PostManual").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view-" + no).val();
        $("#NmAsset_PostManual").val(NmAsset_view).attr("readonly", "readonly");

        var TanggalPerolehan_view = $("#TanggalPerolehan_view-" + no).val();
        $("#TanggalPerolehan_PostManual").val(TanggalPerolehan_view).attr("readonly", "readonly");

        var IdAssetGroup_view = $("#IdAssetGroup_view-" + no).val();
        $("#IdAssetGroup_PostManual").val(IdAssetGroup_view).attr("readonly", "readonly");

        var HargaPerolehan_view = $("#HargaPerolehan_view-" + no).val();
        $("#HargaPerolehan_PostManual").val(HargaPerolehan_view).attr("readonly", "readonly");

        var Qty_view = $("#Qty_view-" + no).val();
        $("#Qty_PostManual").val(Qty_view).attr("readonly", "readonly");

        var IdMsItemSat_view = $("#IdMsItemSat_view-" + no).val();
        $("#IdMsItemSat_PostManual").val(IdMsItemSat_view).attr("readonly", "readonly");

        var IdProject_view = $("#IdProject_view-" + no).val();
        $("#IdProject_PostManual").val(IdProject_view).attr("readonly", "readonly");

        var IdAssetKat_view = $("#IdAssetKat_view-" + no).val();
        $("#IdAssetKat_PostManual").val(IdAssetKat_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view-" + no).val();
        $("#NmProject_PostManual").val(NmProject_view).attr("readonly", "readonly");

        var IdProjectLocation_view = $("#IdProjectLocation_view-" + no).val();
        $("#IdProjectLocation_PostManual").val(IdProjectLocation_view).attr("readonly", "readonly");


    }
</script>

<!-- Delete -->
<script>
    function DelManual(no) {
        $("#PesanError_DelManual, #BtnReset_DelManual, #Loading_DelManual").hide();
        $("#ModalTitle_DelManual").html("Delete Asset Manual");
        $('#Form_DelManual').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdTrAsset_view = $("#IdTrAsset_view-" + no).val();
        $("#IdTrAsset_DelManual").val(IdTrAsset_view).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view-" + no).val();
        $("#IdAssetProject_DelManual").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view-" + no).val();
        $("#NmAsset_DelManual").val(NmAsset_view).attr("readonly", "readonly");

        var TanggalPerolehan_view = $("#TanggalPerolehan_view-" + no).val();
        $("#TanggalPerolehan_DelManual").val(TanggalPerolehan_view).attr("readonly", "readonly");

        var IdAssetGroup_view = $("#IdAssetGroup_view-" + no).val();
        $("#IdAssetGroup_DelManual").val(IdAssetGroup_view).attr("readonly", "readonly");

        var HargaPerolehan_view = $("#HargaPerolehan_view-" + no).val();
        $("#HargaPerolehan_DelManual").val(HargaPerolehan_view).attr("readonly", "readonly");

        var Qty_view = $("#Qty_view-" + no).val();
        $("#Qty_DelManual").val(Qty_view).attr("readonly", "readonly");

        var IdMsItemSat_view = $("#IdMsItemSat_view-" + no).val();
        $("#IdMsItemSat_DelManual").val(IdMsItemSat_view).attr("readonly", "readonly");

        var IdProject_view = $("#IdProject_view-" + no).val();
        $("#IdProject_DelManual").val(IdProject_view).attr("readonly", "readonly");

        var IdAssetKat_view = $("#IdAssetKat_view-" + no).val();
        $("#IdAssetKat_DelManual").val(IdAssetKat_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view-" + no).val();
        $("#NmProject_DelManual").val(NmProject_view).attr("readonly", "readonly");


    }
</script>

<!-- edit -->
<script>
    function EditManual(no) {
        $("#PesanError_EditManual, #BtnReset_EditManual, #Loading_EditManual").hide();
        $("#ModalTitle_EditManual").html("Edit Asset Manual");
        $('#Form_EditManual').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdTrAsset_view = $("#IdTrAsset_view-" + no).val();
        $("#IdTrAsset_EditManual").val(IdTrAsset_view).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view-" + no).val();
        $("#IdAssetProject_EditManual").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view-" + no).val();
        $("#NmAsset_EditManual").val(NmAsset_view);

        var TanggalPerolehan_view = $("#TanggalPerolehan_view-" + no).val();
        $("#TanggalPerolehan_EditManual").val(TanggalPerolehan_view);

        var IdAssetGroup_view = $("#IdAssetGroup_view-" + no).val();
        $("#IdAssetGroup_EditManual").val(IdAssetGroup_view).attr("readonly", "readonly");

        var HargaPerolehan_view = $("#HargaPerolehan_view-" + no).val();
        $("#HargaPerolehan_EditManual").val(HargaPerolehan_view);

        var Qty_view = $("#Qty_view-" + no).val();
        $("#Qty_EditManual").val(Qty_view);

        var IdMsItemSat_view = $("#IdMsItemSat_view-" + no).val();
        $("#IdMsItemSat_EditManual").val(IdMsItemSat_view).select2();

        var IdProject_view = $("#IdProject_view-" + no).val();
        $("#IdProject_EditManual").val(IdProject_view).select2();

        var IdAssetKat_view = $("#IdAssetKat_view-" + no).val();
        $("#IdAssetKat_EditManual").val(IdAssetKat_view).select2();

        var NmProject_view = $("#NmProject_view-" + no).val();
        $("#NmProject_EditManual").val(NmProject_view).attr("readonly", "readonly");

        var IdProjectLocation_view = $("#IdProjectLocation_view-" + no).val();
        $("#IdProjectLocation_EditManual").val(IdProjectLocation_view).select2();


    }
</script>