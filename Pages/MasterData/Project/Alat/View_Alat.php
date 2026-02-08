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
                    <table id="AlatTableId" class="table table-bordered table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Alat</th>
                                <th>Nama Alat</th>
                                <th>Satuan</th>
                                <th>Budgeting Acc</th>
                                <th>Accunting Acc</th>
                                <th>Keterangan</th>
                                <th>Status</th>
                                <th style="width: 2%;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no = 1;
                                $q1 = mysqli_query($koneksi,"SELECT
                                                                ms_alat.IdMsAlat,
                                                                ms_alat.NmMsAlat,
                                                                ms_item_satuan.NmMsItemSat,
                                                                ms_alat.KdMsCoaProjectDt,
                                                                ms_alat.KdCoaDetail,
                                                                ms_coa_project_dt.NmMsCoaProjectDt,
                                                                ms_alat.KetAlat,
                                                                ms_alat.StatusMsAlat,
                                                                ms_alat.OpenLockAlat,
                                                                ms_alat.IdMsItemSat
                                                            FROM
                                                                ms_alat,
                                                                ms_item_satuan,
                                                                ms_coa_project_dt
                                                            WHERE
                                                                ms_alat.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                                                ms_coa_project_dt.KdMsCoaProjectDt = ms_alat.KdMsCoaProjectDt
                                                            ");

                                while($data_q1 = mysqli_fetch_array($q1)){
                                    $IdMsAlat = $data_q1['IdMsAlat'];
                                    $NmMsAlat = $data_q1['NmMsAlat'];
                                    $NmMsItemSat = $data_q1['NmMsItemSat'];
                                    $KdMsCoaProjectDt = $data_q1['KdMsCoaProjectDt'];
                                    $NmMsCoaProjectDt = $data_q1['NmMsCoaProjectDt'];
                                    $KetAlat  = $data_q1['KetAlat'];
                                    $KdCoaDetail = $data_q1['KdCoaDetail'];
                                    $IdMsItemSat = $data_q1['IdMsItemSat'];

                                    $StatusMsAlat  = $data_q1['StatusMsAlat'];
                                    if($StatusMsAlat == 'y'){
                                        $StatusMsAlat_Table = '<span class="badge badge-success text-xs col-12">Active</span>';
                                    }
                                    else {
                                        $StatusMsAlat_Table  = '<span class="badge badge-danger text-xs col-12">Passive</span>';
                                    }

                                    $OpenLockAlat  = $data_q1['OpenLockAlat'];
                                    if($OpenLockAlat == 'o'){
                                        $OpenLockAlat_Table = '<i class="fa-solid fa-lock-open text-success"></i> &nbsp; Open';
                                    }
                                    else {
                                        $OpenLockAlat_Table = '<i class="fa-solid fa-lock text-danger"></i> &nbsp; Locked';
                                    }

                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td><?php echo $IdMsAlat; ?></td>
                                            <td><?php echo $NmMsAlat; ?></td>
                                            <td><?php echo $NmMsItemSat; ?></td>
                                            <td>
                                                <?php echo $KdMsCoaProjectDt; ?><br>
                                                <quote class="text-muted"><?php echo $NmMsCoaProjectDt; ?></quote>
                                            </td>
                                            <td></td>
                                            <td><?php echo $KetAlat; ?></td>
                                            <td>
                                                <?php echo $StatusMsAlat_Table; ?><br>
                                                <?php echo $OpenLockAlat_Table; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-default">Action</button>
                                                    <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown"><span class="sr-only">Toggle Dropdown</span></button>
                                                    <div class="dropdown-menu" role="menu">
                                                        <a class="dropdown-item" data-toggle="modal" data-target="#Form_EditAlat" onclick="EditAlat(<?php echo $no; ?>);" class="btn btn-warning btn-xs">Edit</a>
                                                        <a class="dropdown-item" data-toggle="modal" data-target="#Form_DelAlat" onclick="DelAlat(<?php echo $no; ?>);" class="btn btn-danger btn-xs">Del</a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                        <input type="text" id="IdMsAlat_view-<?php echo $no; ?>" value="<?php echo $IdMsAlat; ?>" hidden>
                                        <input type="text" id="NmMsAlat_view-<?php echo $no; ?>" value="<?php echo $NmMsAlat; ?>" hidden>
                                        <input type="number" id="IdMsItemSat_view-<?php echo $no; ?>" value="<?php echo $IdMsItemSat; ?>" hidden>
                                        <input type="number" id="KdMsCoaProjectDt_view-<?php echo $no; ?>" value="<?php echo $KdMsCoaProjectDt; ?>" hidden>
                                        <input type="number" id="KdCoaDetail_view-<?php echo $no; ?>" value="<?php echo $KdCoaDetail; ?>" hidden>
                                        <input type="text" id="KetAlat_view-<?php echo $no; ?>" value="<?php echo $KetAlat; ?>" hidden>
                                        <input type="text" id="StatusMsAlat_view-<?php echo $no; ?>" value="<?php echo $StatusMsAlat; ?>" hidden>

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
</body>
</html>


<!-- table properties -->
    <script>
        $(function() {
            $('#AlatTableId').DataTable({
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

<!-- edit -->
    <script>
        function EditAlat(no) {
            $("#PesanError_EditAlat, #BtnReset_EditAlat, #Loading_EditAlat").hide();
            $("#ModalTitle_EditAlat").html("Edit Alat");

            var IdMsAlat_view = $("#IdMsAlat_view-" + no).val();
            $("#IdMsAlat_FormEdit").val(IdMsAlat_view).attr("readonly","readonly");

            var NmMsAlat_view = $("#NmMsAlat_view-" + no).val();
            $("#NmMsAlat_FormEdit").val(NmMsAlat_view);
            
            var IdMsItemSat_view = $("#IdMsItemSat_view-" + no).val();
			$("#IdMsItemSat_FormEdit").val(IdMsItemSat_view).select2();

            var KdMsCoaProjectDt_view = $("#KdMsCoaProjectDt_view-" + no).val();
			$("#KdMsCoaProjectDt_FormEdit").val(KdMsCoaProjectDt_view).select2();

            var KdCoaDetail_view = $("#KdCoaDetail_view-" + no).val();
			$("#KdCoaDetail_FormEdit").val(KdCoaDetail_view).select2();

            var KetAlat_view = $("#KetAlat_view-" + no).val();
            $("#KetAlat_FormEdit").summernote("code", KetAlat_view);

            var StatusMsAlat_view = $("#StatusMsAlat_view-" + no).val();
            $("#StatusMsAlat_FormEdit").val(StatusMsAlat_view)

        }
    </script>

<!-- edit -->
    <script>
        function DelAlat(no) {
            $("#PesanError_DelAlat, #BtnReset_DelAlat, #Loading_DelAlat").hide();
            $("#ModalTitle_DelAlat").html("Delete Alat");

            var IdMsAlat_view = $("#IdMsAlat_view-" + no).val();
            $("#IdMsAlat_FormDel").val(IdMsAlat_view).attr("readonly","readonly");

            var NmMsAlat_view = $("#NmMsAlat_view-" + no).val();
            $("#NmMsAlat_FormDel").val(NmMsAlat_view).attr("readonly","readonly");
            
            var IdMsItemSat_view = $("#IdMsItemSat_view-" + no).val();
			$("#IdMsItemSat_FormDel").val(IdMsItemSat_view).attr("readonly","readonly");

            var KdMsCoaProjectDt_view = $("#KdMsCoaProjectDt_view-" + no).val();
			$("#KdMsCoaProjectDt_FormDel").val(KdMsCoaProjectDt_view).attr("readonly","readonly");

            var KdCoaDetail_view = $("#KdCoaDetail_view-" + no).val();
			$("#KdCoaDetail_FormDel").val(KdCoaDetail_view).attr("readonly","readonly");

            var KetAlat_view = $("#KetAlat_view-" + no).val();
            $("#KetAlat_FormDel").summernote("code", KetAlat_view).attr("readonly","readonly");

            var StatusMsAlat_view = $("#StatusMsAlat_view-" + no).val();
            $("#StatusMsAlat_FormDel").val(StatusMsAlat_view).attr("readonly","readonly");

        }
    </script>