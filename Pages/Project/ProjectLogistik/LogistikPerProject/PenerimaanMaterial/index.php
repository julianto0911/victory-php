<?php
if (!in_array('29_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
    $no = 1;
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_gr_hd.IdGrHd,
                                        ms_supplier.NmSupplier,
                                        tr_gr_hd.TglGrHd,
                                        tr_gr_hd.StatusGrHd,
                                        tr_gr_hd.IdPoHd,
                                        tr_gr_hd.IdSupplier,
                                        tr_po_hd.IdProject AS IdProjectAsalPo,
                                        tr_project.NmProject AS NmProjectAsalPo
                                    FROM
                                        tr_gr_hd,
                                        ms_supplier,
                                        tr_po_hd,
                                        tr_project
                                    WHERE
                                        tr_gr_hd.StatusGrHd in ('a','b','c','e','v') AND
                                        tr_gr_hd.IdProject = '" . $IdProject . "' AND
                                        tr_gr_hd.IdSupplier = ms_supplier.IdSupplier AND
                                        tr_gr_hd.StatusGrHd != 'c' AND
                                        tr_gr_hd.IdPoHd = tr_po_hd.IdPoHd AND
                                        tr_project.IdProject = tr_po_hd.IdProject
                                ");
    $adaq1 = mysqli_num_rows($q1);

    if ($adaq1 == 0) {
        echo 'No Data Found';
    } else {
?>
        <table class="table table-sm table-sm" style="width: 100%;" id="TableTerimaId">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Input Date</th>
                    <th>Document Date</th>
                    <th>PO Number</th>
                    <th>PO Origin</th>
                    <th>Vendor/Suppliers</th>
                    <th>Status</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($data_q1 = mysqli_fetch_array($q1)) {
                    $IdGrHd = $data_q1['IdGrHd'];
                    $NmSupplier = $data_q1['NmSupplier'];
                    $TglGrHd = $data_q1['TglGrHd'];
                    $StatusGrHd = $data_q1['StatusGrHd'];
                    $IdPoHd = $data_q1['IdPoHd'];
                    $IdSupplier = $data_q1['IdSupplier'];

                    $IdProjectAsalPo = $data_q1['IdProjectAsalPo'];
                    $NmProjectAsalPo = $data_q1['NmProjectAsalPo'];

                    if ($StatusGrHd == 'a') {
                        $StatusTampil = '<i class="fa-solid fa-lock-open text-info"></i> Menunggu Submit';
                    } else if ($StatusGrHd == 'e') {
                        $StatusTampil = '<i class="fa-solid fa-lock text-warning"></i>  Menunggu Posting';
                    } else if ($StatusGrHd == 'b') {
                        $StatusTampil = '<i class="fa-solid fa-lock text-warning"></i>   Menunggu Matching';
                    } else if ($StatusGrHd == 'c') {
                        $StatusTampil = '<i class="fa-solid fa-lock text-danger"></i>    Completed';
                    } else if ($StatusGrHd == 'v') {
                        $StatusTampil = '<i class="fa-solid fa-lock text-danger"></i>     Revoke';
                    }
                ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td>
                            <quote hidden><?php echo $TglGrHd; ?> </quote>
                            <?php echo datetoindo($TglGrHd); ?>
                        </td>
                        <td><?php echo $IdGrHd; ?></td>
                        <td><?php echo $IdPoHd; ?></td>
                        <td><?php echo $IdProjectAsalPo . '-' . $NmProjectAsalPo; ?></td>
                        <td><?php echo $NmSupplier; ?></td>
                        <td><?php echo $StatusTampil; ?></td>
                        <td>
                            <div class="row">
                                <?php
                                if ($StatusGrHd == 'a') {
                                    if (in_array('29_y', $ValidasiInput)) {
                                        echo '<a data-toggle="modal" data-target="#Form_DelPm" onclick="DelPm(' . $no . ')" class="btn btn-danger btn-xs col-sm">Del</a>';
                                    }
                                }
                                ?>

                                <a href="media?page=c227&<?php echo ('detail_1=' . $IdProject . '&detail_2=1&detail_5=0&detail_6=' . $IdGrHd); ?>" class="btn btn-info btn-xs col-sm">Monitoring</a>
                            </div>
                        </td>
                    </tr>

                    <input type="text" id="IdGrHd_View-<?php echo $no; ?>" value="<?php echo $IdGrHd; ?>" readonly hidden>
                    <input type="text" id="NmSupplier_View-<?php echo $no; ?>" value="<?php echo $NmSupplier; ?>" readonly hidden>
                    <input type="text" id="IdSupplier_View-<?php echo $no; ?>" value="<?php echo $IdSupplier; ?>" readonly hidden>
                <?php
                    $no++;
                }
                ?>
            </tbody>
        </table>

        <!-- table properties -->
        <script>
            $(function() {
                $('#TableTerimaId').DataTable({
                    "paging": false,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": false,
                    "autoWidth": true,
                    "responsive": true,
                    "order": [
                        [6, "desc"],
                        [1, "desc"]
                    ],
                });
            });
        </script>

        <!-- Delete PM -->
        <script>
            function DelPm(no) {
                $("#PesanError_DelPm, #BtnReset_DelPm, #Loading_DelPm, #Detail_View_div").hide();
                $("#ModalTitle_DelPm").html("Delete Penerimaan Barang");
                $('#Form_DelPm').modal({
                    backdrop: 'static',
                    keyboard: false
                })

                var IdGrHd_View = $("#IdGrHd_View-" + no).val();
                $("#IdGrHd_FormDelPm").val(IdGrHd_View).attr("readonly", "readonly");

                var IdProject_view = $("#IdProject_view").val();
                $("#IdProject_FormDelPm").val(IdProject_view).attr("readonly", "readonly");

                var NmSupplier_View = $("#NmSupplier_View-" + no).val();
                $("#NmSupplier_FormDelPm").val(NmSupplier_View).attr("readonly", "readonly");

                var IdSupplier_View = $("#IdSupplier_View-" + no).val();
                $("#IdSupplier_FormDelPm").val(IdSupplier_View).attr("readonly", "readonly");



            }
        </script>

<?php
    }
}
?>