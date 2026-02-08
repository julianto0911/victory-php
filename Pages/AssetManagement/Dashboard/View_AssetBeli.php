<table id="AssetBeliTable" class="table table-sm table-hover" style="width: 100%;">
    <thead>
        <tr>
            <th>No</th>
            <th>Description</th>
            <th>Class</th>
            <th>Project</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php
        //include('Function/DatePendek.php');
        $no = 1;
        $q1 = mysqli_query($koneksi, "SELECT
                                                tr_asset_project.IdTrAsset,
                                                tr_asset_project.IdAssetProject,
                                                tr_asset_project.NmAsset,
                                                tr_asset_project.TanggalPerolehan,
                                                tr_asset_project.Klasifikasi,
                                                tr_project.NmProject,
                                                tr_asset_project.IdMsItemSat,
                                                tr_asset_project.Qty,
                                                tr_asset_project.IdProject,
                                                tr_asset_project.IdAssetKat AS IdKelompokAsset,
                                                ms_asset_kategori.KdCoaAktiva
                                            FROM
                                                tr_asset_project,
                                                tr_project,
                                                ms_asset_kategori
                                            WHERE
                                                tr_asset_project.StatusAssetProject = 'a' AND
                                                tr_asset_project.IdProject = tr_project.IdProject AND
                                                ms_asset_kategori.IdAssetKat = tr_asset_project.IdAssetKat
                                            GROUP BY
                                                tr_asset_project.IdAssetProject
                                            ");
        while ($data_q1 = mysqli_fetch_array($q1)) {
            $IdTrAsset  = $data_q1['IdTrAsset'];
            $IdAssetProject = $data_q1['IdAssetProject'];
            $NmAsset = $data_q1['NmAsset'];
            $IdMsItemSat = $data_q1['IdMsItemSat'];
            $TanggalPerolehan = $data_q1['TanggalPerolehan'];
            $Klasifikasi = $data_q1['Klasifikasi'];
            $NmProject = $data_q1['NmProject'];
            $Qty  = $data_q1['Qty'];
            $IdProject  = $data_q1['IdProject'];

            if ($Klasifikasi == 'assy') {
                $Klasifikasi_Kata =  "<span class='badge badge-warning text-xs'>ASSY</span>";
            } else if ($Klasifikasi == 'only') {
                $Klasifikasi_Kata = "<span class='badge badge-secondary text-xs'>ONLY</span>";
            }

            $IdKelompokAsset  = $data_q1['IdKelompokAsset'];
            $KdCoaAktiva  = $data_q1['KdCoaAktiva'];

        ?>
            <tr>
                <td><?php echo $no; ?></td>
                <td>
                    <?php echo $IdAssetProject; ?><br>
                    <?php echo $NmAsset; ?>
                </td>
                <td class="align-middle">
                    <?php echo $Klasifikasi_Kata; ?>
                </td>
                <td class="align-middle">
                    <?php echo $NmProject; ?>
                </td>
                <td class="align-middle">
                    <?php
                    if (in_array('51_y', $ValidasiInput)) {
                    ?>
                        <a data-toggle="modal" data-target="#Form_ProsesBeli" onclick="ProsesBeli(<?php echo $no; ?>);" class="btn btn-outline-danger btn-xs"><i class="fa-solid fa-paper-plane fa-xs"></i></a>
                    <?php
                    } else {
                    ?>
                        <a class="btn btn-outline-danger btn-xs disabled"><i class="fa-solid fa-paper-plane"></i></a>
                    <?php
                    }
                    ?>
                </td>
            </tr>

            <input type="number" value="<?php echo $IdTrAsset; ?>" id="IdTrAsset_view-<?php echo $no; ?>" readonly hidden>
            <input type="text" value="<?php echo $IdAssetProject; ?>" id="IdAssetProject_view-<?php echo $no; ?>" readonly hidden>
            <input type="text" value="<?php echo $NmAsset; ?>" id="NmAsset_view-<?php echo $no; ?>" readonly hidden>
            <input type="text" value="<?php echo $Klasifikasi; ?>" id="Klasifikasi_view-<?php echo $no; ?>" readonly hidden>
            <input type="text" value="<?php echo DatePendek($TanggalPerolehan); ?>" id="TanggalPerolehan_view-<?php echo $no; ?>" readonly hidden>
            <input type="number" value="<?php echo $IdMsItemSat; ?>" id="IdMsItemSat_view-<?php echo $no; ?>" readonly hidden>
            <input type="number" value="<?php echo $Qty; ?>" id="Qty_view-<?php echo $no; ?>" readonly hidden>
            <input type="text" value="<?php echo $NmProject; ?>" id="NmProject_view-<?php echo $no; ?>" readonly hidden>
            <input type="number" value="<?php echo $IdProject; ?>" id="IdProject_view-<?php echo $no; ?>" readonly hidden>

            <input type="text" value="<?php echo $IdKelompokAsset . ',' . $KdCoaAktiva; ?>" id="IdKelompokAsset_view-<?php echo $no; ?>" readonly hidden>

        <?php
            $no++;
        }
        ?>
    </tbody>
</table>



<!-- table Properties -->
<script>
    $(function() {
        $('#AssetBeliTable').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": true,
            "responsive": true,
        });
    });
</script>

<!-- ProsesBeli -->
<script>
    function ProsesBeli(no) {
        $("#PesanError_ProsesBeli, #BtnReset_ProsesBeli, #Loading_ProsesBeli, #ProsesBeli_Div").hide();
        $("#ModalTitle_ProsesBeli").html("Asset capitalization");
        $('#Form_ProsesBeli').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdTrAsset_view = $("#IdTrAsset_view-" + no).val();
        $("#IdTrAsset_FormProsesBeli").val(IdTrAsset_view).attr("readonly", "readonly");

        var IdAssetProject_view = $("#IdAssetProject_view-" + no).val();
        $("#IdAssetProject_FormProsesBeli").val(IdAssetProject_view).attr("readonly", "readonly");

        var NmAsset_view = $("#NmAsset_view-" + no).val();
        $("#NmAsset_FormProsesBeli").val(NmAsset_view);

        var Klasifikasi_view = $("#Klasifikasi_view-" + no).val();
        $("#Klasifikasi_FormProsesBeli").val(Klasifikasi_view).attr("readonly", "readonly");

        var TanggalPerolehan_view = $("#TanggalPerolehan_view-" + no).val();
        $("#TanggalPerolehan_FormProsesBeli").val(TanggalPerolehan_view);

        var IdMsItemSat_view = $("#IdMsItemSat_view-" + no).val();
        $("#IdMsItemSat_FormProsesBeli").val(IdMsItemSat_view);

        var Qty_view = $("#Qty_view-" + no).val();
        $("#Qty_FormProsesBeli").val(Qty_view);

        var NmProject_view = $("#NmProject_view-" + no).val();
        $("#NmProject_FormProsesBeli").val(NmProject_view).attr("readonly", "readonly");

        var IdProject_view = $("#IdProject_view-" + no).val();
        $("#IdProject_FormProsesBeli").val(IdProject_view).attr("readonly", "readonly");

        var NilaiValidasi_view = 0;
        $("#NilaiValidasi_FormProsesBeli").val(NilaiValidasi_view).attr("readonly", "readonly");


        var IdKelompokAsset_view = $("#IdKelompokAsset_view-" + no).val();
        $("#IdAssetKat_FormProsesBeli").val(IdKelompokAsset_view).select2();

    }
</script>