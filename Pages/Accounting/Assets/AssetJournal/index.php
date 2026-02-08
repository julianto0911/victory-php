<?php
if (!in_array('118_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
    if (in_array('118_y', $ValidasiInput)) {
?>
        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <a data-toggle="modal" data-target="#Form_AddJournal" onclick="AddJournal();" class="btn btn-solid btn-xs btn-info col-sm-2">CREATE JOURNAL</a>
                </div>
            </div>
        </div>
    <?php
    }
    ?>

    <div class="row">
        <div class="col-sm">
            <table class="table table-sm table-hover" style="width: 100%;" id="TableId3">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Transaction ID</th>
                        <th class="text-right">Impact Qty</th>
                        <th class="text-right">Penyusutan</th>
                        <th>Journal</th>
                        <th>Status</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $No = 0;
                    $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_asset_penyusutan_hd.IdTrPenyusutanHd,
                                                    tr_asset_penyusutan_hd.Periode,
                                                    tr_asset_penyusutan_hd.AllTotal,
                                                    tr_asset_penyusutan_hd.StatusTrHd,
                                                    tr_asset_penyusutan_hd.QtyTotal
                                                FROM
                                                    tr_asset_penyusutan_hd
                                            ");
                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                        $IdTrPenyusutanHd = $data_q1['IdTrPenyusutanHd'];
                        $Periode = $data_q1['Periode'];
                        $AllTotal = $data_q1['AllTotal'];
                        $StatusTrHd = $data_q1['StatusTrHd'];
                        $QtyTotal  = $data_q1['QtyTotal'];

                        if ($StatusTrHd == 'a') {
                            $StatusKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                        } else if ($StatusTrHd == 'b') {
                            $StatusKata = '<i class="fa-solid fa-lock text-danger"></i>  Posted';

                            //mengambil no journl
                            $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_gl_hd.IdGlHd
                                                        FROM
                                                            tr_gl_hd
                                                        WHERE
                                                            tr_gl_hd.NoRef = '$IdTrPenyusutanHd'
                                                    ");
                            $data_q2 = mysqli_fetch_assoc($q2);
                            $IdGlHd = $data_q2['IdGlHd'];
                        }
                    ?>
                        <tr>
                            <td><?php echo $Periode; ?></td>
                            <td><?php echo $IdTrPenyusutanHd; ?></td>
                            <td class="text-right"><?php echo number_format($QtyTotal, 2, ',', '.'); ?></td>
                            <td class="text-right"><?php echo number_format($AllTotal, 2, ',', '.'); ?></td>
                            <td><?php echo $IdGlHd; ?></td>
                            <td><?php echo $StatusKata; ?></td>
                            <td class="text-right">
                                <?php
                                if ($StatusTrHd == 'a') {
                                ?>
                                    <a data-toggle="modal" data-target="#Form_DelJournal" onclick="DelJournal(<?php echo $No; ?>);" class="btn btn-danger btn-xs">Delete</a>
                                    <?php
                                    if (in_array('118_y', $ValidasiPost)) {
                                    ?>
                                        <a data-toggle="modal" data-target="#Form_PostJournal" onclick="PostJournal(<?php echo $No; ?>);" class="btn btn-success btn-xs">Posting</a>
                                <?php
                                    }
                                }
                                ?>
                            </td>
                        </tr>

                        <input type="text" id="IdTrPenyusutanHd_view-<?php echo $No; ?>" value="<?php echo $IdTrPenyusutanHd; ?>" hidden readonly>
                        <input type="text" id="Periode_view-<?php echo $No; ?>" value="<?php echo $Periode; ?>" hidden readonly>

                    <?php
                        $No++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- table properties -->
    <script>
        $(function() {
            $('#TableId3').DataTable({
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
            }).buttons().container().appendTo('#TableId3_wrapper .col-md-6:eq(0)');
        });
    </script>

    <!-- Add -->
    <script>
        function AddJournal() {
            $("#PesanError_AddJournal, #Loading_AddJournal, #BtnReset_AddJournal, #DetailId, #DetailPostId").hide();
            $("#ModalTitle_AddJournal").html("Add New Journal");
            $('#Form_AddJournal').modal({
                backdrop: 'static',
                keyboard: false
            });
        }
    </script>

    <!-- Posting -->
    <script>
        function PostJournal(No) {
            $("#PesanError_PostJournal, #BtnReset_PostJournal, #Loading_PostJournal, #DetailPostId, #DetailId").hide();
            $("#ModalTitle_PostJournal").html("Posting");
            $('#Form_PostJournal').modal({
                backdrop: 'static',
                keyboard: false
            });

            var IdTrPenyusutanHd_view = $("#IdTrPenyusutanHd_view-" + No).val();
            $("#IdTrPenyusutanHd_FormPost").val(IdTrPenyusutanHd_view).attr("readonly", "readonly");

            var Periode_view = $("#Periode_view-" + No).val();
            $("#Periode_FormPost").val(Periode_view).attr("readonly", "readonly");
        }
    </script>

    <!-- delete -->
    <script>
        function DelJournal(No) {
            $("#PesanError_DelJournal, #BtnReset_DelJournal, #Loading_DelJournal, #DetailPostId, #DetailId").hide();
            $("#ModalTitle_DelJournal").html("Delete");
            $('#Form_DelJournal').modal({
                backdrop: 'static',
                keyboard: false
            });

            var IdTrPenyusutanHd_view = $("#IdTrPenyusutanHd_view-" + No).val();
            $("#IdTrPenyusutanHd_FormDel").val(IdTrPenyusutanHd_view).attr("readonly", "readonly");

            var Periode_view = $("#Periode_view-" + No).val();
            $("#Periode_FormDel").val(Periode_view).attr("readonly", "readonly");
        }
    </script>
<?php
}
?>