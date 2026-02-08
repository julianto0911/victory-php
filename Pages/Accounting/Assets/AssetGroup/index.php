<?php
if (!in_array('116_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {

    if (in_array('116_y', $ValidasiInput)) {
?>
        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <a data-toggle="modal" data-target="#Form_AddGroup" onclick="AddGroup();" class="btn btn-solid btn-xs btn-info col-sm-2">Add New</a>
                </div>
            </div>
        </div>
    <?php
    }
    ?>

    <div class="row">
        <div class="col-sm">
            <table class="table table-sm table-hover" style="width: 100%;" id="TableId1">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Group Name</th>
                        <th>Aktiva</th>
                        <th>Biaya Penyusutan</th>
                        <th>Akumulasi Penyusutan</th>
                        <th>Asset Group</th>
                        <th>Description</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $NoGroup = 0;
                    $q1 = mysqli_query($koneksi, "SELECT
                                                    ms_asset_kategori.IdAssetKat,
                                                    ms_asset_kategori.NmAssetKat,
                                                    ms_asset_kategori.KetAssetKat,
                                                    ms_asset_kategori.StatusAssetKat,
                                                    ms_asset_kategori.KdCoaAktiva,
                                                    ms_asset_kategori.KdCoaBiaya,
                                                    ms_asset_kategori.KdCoaAkum,
                                                    ms_asset_group.NmMsAssetGroup,
                                                    ms_asset_kategori.IdMsAssetGroup
                                                FROM
                                                    ms_asset_kategori,
                                                    ms_asset_group
                                                WHERE
                                                    ms_asset_group.IdMsAssetGroup = ms_asset_kategori.IdMsAssetGroup
                                            ");

                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                        $IdAssetKat = $data_q1['IdAssetKat'];
                        $NmAssetKat = $data_q1['NmAssetKat'];
                        $KetAssetKat = $data_q1['KetAssetKat'];

                        $NmMsAssetGroup = $data_q1['NmMsAssetGroup'];
                        $IdMsAssetGroup = $data_q1['IdMsAssetGroup'];

                        $StatusAssetKat = $data_q1['StatusAssetKat'];



                        $KdCoaAktiva = $data_q1['KdCoaAktiva'];
                        $q2 = mysqli_query($koneksi, "SELECT
                                                        NmCoaDetail AS NmCoaAktiva
                                                    FROM
                                                        mscoa4_detail
                                                    WHERE
                                                        KdCoaDetail = '$KdCoaAktiva'
                                                ");
                        $data_q2 = mysqli_fetch_assoc($q2);
                        $NmCoaAktiva = $data_q2['NmCoaAktiva'];

                        $KdCoaBiaya = $data_q1['KdCoaBiaya'];
                        $q3 = mysqli_query($koneksi, "SELECT
                                                        NmCoaDetail AS NmCoaBiaya
                                                    FROM
                                                        mscoa4_detail
                                                    WHERE
                                                        KdCoaDetail = '$KdCoaBiaya'
                                                ");
                        $data_q3 = mysqli_fetch_assoc($q3);
                        $NmCoaBiaya = $data_q3['NmCoaBiaya'];

                        $KdCoaAkum = $data_q1['KdCoaAkum'];
                        $q4 = mysqli_query($koneksi, "SELECT
                                                        NmCoaDetail AS NmCoaAkum
                                                    FROM
                                                        mscoa4_detail
                                                    WHERE
                                                        KdCoaDetail = '$KdCoaAkum'
                                                ");
                        $data_q4 = mysqli_fetch_assoc($q4);
                        $NmCoaAkum = $data_q4['NmCoaAkum'];

                        //cek apa kode asssetg ini sudah ada di table penyusutran tr_asset_penyusutan_dt
                        $q5 = mysqli_query($koneksi, "SELECT
                                                        IdTrPenyusutanDt
                                                    FROM
                                                        tr_asset_penyusutan_dt
                                                    WHERE
                                                        IdAssetKat = '$IdAssetKat'
                                                ");
                        $ada_q5 = mysqli_num_rows($q5);

                        if ($ada_q5 == 0) {
                            if ($StatusAssetKat == 'y') {
                                $StatusKata = '<i class="fa-solid fa-square-check text-success"></i> Active';
                            } else {
                                $StatusKata = '<i class="fa-solid fa-square-xmark text-warning"></i> Inactive';
                            }
                        } else {
                            $StatusKata = ' <i class="fa-solid fa-lock text-danger"></i> Locked';
                        }







                    ?>
                        <tr>
                            <td><?php echo $IdAssetKat; ?></td>
                            <td><?php echo $NmAssetKat; ?></td>
                            <td><?php echo $KdCoaAktiva . ' <br> ' . $NmCoaAktiva; ?></td>
                            <td><?php echo $KdCoaBiaya . ' <br> ' . $NmCoaBiaya; ?></td>
                            <td><?php echo $KdCoaAkum . ' <br> ' . $NmCoaAkum; ?></td>
                            <td><?php echo $NmMsAssetGroup; ?></td>
                            <td><?php echo $KetAssetKat; ?></td>
                            <td><?php echo $StatusKata; ?></td>
                            <td class="text-center">
                                <a data-toggle="modal" data-target="#Form_DelGroup" onclick="DelGroup(<?php echo $NoGroup; ?>);" class="btn btn-danger btn-xs">Del</a>
                                <a data-toggle="modal" data-target="#Form_EditGroup" onclick="EditGroup(<?php echo $NoGroup; ?>);" class="btn btn-warning btn-xs">Edit</a>
                            </td>
                        </tr>

                        <input type="number" id="IdAssetKat_view-<?php echo $NoGroup; ?>" value="<?php echo $IdAssetKat; ?>" hidden readonly>
                        <input type="text" id="NmAssetKat_view-<?php echo $NoGroup; ?>" value="<?php echo $NmAssetKat; ?>" hidden readonly>
                        <input type="text" id="KdCoaAktiva_view-<?php echo $NoGroup; ?>" value="<?php echo $KdCoaAktiva; ?>" hidden readonly>
                        <input type="text" id="KdCoaBiaya_view-<?php echo $NoGroup; ?>" value="<?php echo $KdCoaBiaya; ?>" hidden readonly>
                        <input type="text" id="KdCoaAkum_view-<?php echo $NoGroup; ?>" value="<?php echo $KdCoaAkum; ?>" hidden readonly>
                        <input type="text" id="IdMsAssetGroup_view-<?php echo $NoGroup; ?>" value="<?php echo $IdMsAssetGroup; ?>" hidden readonly>
                        <input type="text" id="KetAssetKat_view-<?php echo $NoGroup; ?>" value="<?php echo $KetAssetKat; ?>" hidden readonly>
                        <input type="text" id="StatusAssetKat_view-<?php echo $NoGroup; ?>" value="<?php echo $StatusAssetKat; ?>" hidden readonly>



                    <?php
                        $NoGroup++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- table properties -->
    <script>
        $(function() {
            $('#TableId1').DataTable({
                "paging": false,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": false,
                "autoWidth": true,
                "responsive": true,
                "pageLength": 10,
                "order": [
                    [0, "asc"],
                ],
                "language": {
                    "decimal": ",",
                    "thousands": "."
                },
                "buttons": ["copy", "csv", "excel", "pdf", "print"]
            }).buttons().container().appendTo('#TableId1_wrapper .col-md-6:eq(0)');
        });
    </script>


    <!-- add group -->
    <script>
        function AddGroup() {
            $("#PesanError_AddGroup, #Loading_AddGroup, #BtnReset_AddGroup").hide();
            $("#ModalTitle_AddGroup").html("Add New Asset Group");
            $('#Form_AddGroup').modal({
                backdrop: 'static',
                keyboard: false
            });
        }
    </script>


    <!-- delete group -->
    <script>
        function DelGroup(id) {
            $("#PesanError_DelGroup, #Loading_DelGroup, #BtnReset_DelGroup").hide();
            $("#ModalTitle_DelGroup").html("Delete Asset Group");
            $('#Form_DelGroup').modal({
                backdrop: 'static',
                keyboard: false
            });


            var IdAssetKat_view = $("#IdAssetKat_view-" + id).val();
            $("#IdAssetKat_FormDel").val(IdAssetKat_view).attr("readonly", "readonly");

            var NmAssetKat_view = $("#NmAssetKat_view-" + id).val();
            $("#NmAssetKat_FormDel").val(NmAssetKat_view).attr("readonly", "readonly");

            var KdCoaBiaya_view = $("#KdCoaBiaya_view-" + id).val();
            $("#KdCoaBiaya_FormDel").val(KdCoaBiaya_view).attr("readonly", "readonly");

            var KdCoaAktiva_view = $("#KdCoaAktiva_view-" + id).val();
            $("#KdCoaAktiva_FormDel").val(KdCoaAktiva_view).attr("readonly", "readonly");

            var KdCoaAkum_view = $("#KdCoaAkum_view-" + id).val();
            $("#KdCoaAkum_FormDel").val(KdCoaAkum_view).attr("readonly", "readonly");

            var IdMsAssetGroup_view = $("#IdMsAssetGroup_view-" + id).val();
            $("#IdMsAssetGroup_FormDel").val(IdMsAssetGroup_view).attr("readonly", "readonly");

            var KetAssetKat_view = $("#KetAssetKat_view-" + id).val();
            $("#KetAssetKat_FormDel").val(KetAssetKat_view).attr("readonly", "readonly");
        }
    </script>


    <!-- edit group -->
    <script>
        function EditGroup(id) {
            $("#PesanError_EditGroup, #Loading_EditGroup, #BtnReset_EditGroup").hide();
            $("#ModalTitle_EditGroup").html("Edit Asset Group");
            $('#Form_EditGroup').modal({
                backdrop: 'static',
                keyboard: false
            });

            var IdAssetKat_view = $("#IdAssetKat_view-" + id).val();
            $("#IdAssetKat_FormEdit").val(IdAssetKat_view).attr("readonly", "readonly");

            var NmAssetKat_view = $("#NmAssetKat_view-" + id).val();
            $("#NmAssetKat_FormEdit").val(NmAssetKat_view);

            var KdCoaBiaya_view = $("#KdCoaBiaya_view-" + id).val();
            $("#KdCoaBiaya_FormEdit").val(KdCoaBiaya_view).select2();

            var KdCoaAktiva_view = $("#KdCoaAktiva_view-" + id).val();
            $("#KdCoaAktiva_FormEdit").val(KdCoaAktiva_view).select2();

            var KdCoaAkum_view = $("#KdCoaAkum_view-" + id).val();
            $("#KdCoaAkum_FormEdit").val(KdCoaAkum_view).select2();

            var IdMsAssetGroup_view = $("#IdMsAssetGroup_view-" + id).val();
            $("#IdMsAssetGroup_FormEdit").val(IdMsAssetGroup_view).select2();

            var KetAssetKat_view = $("#KetAssetKat_view-" + id).val();
            $("#KetAssetKat_FormEdit").val(KetAssetKat_view);

            var StatusAssetKat_view = $("#StatusAssetKat_view-" + id).val();
            $("#StatusAssetKat_FormEdit").val(StatusAssetKat_view);
        }
    </script>

<?php
}
?>