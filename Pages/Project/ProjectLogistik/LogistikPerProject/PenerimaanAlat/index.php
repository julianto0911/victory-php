<?php
if (!in_array('129_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
    $no = 1;
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_gr_alat_hd.IdGrAlatHd,
                                        ms_supplier.NmSupplier,
                                        tr_gr_alat_hd.TglGrAlatHd,
                                        tr_gr_alat_hd.StatusGrAlatHd,
                                        tr_gr_alat_hd.IdPoHd,
                                        tr_gr_alat_hd.IdSupplier,
                                        tr_gr_alat_hd.LastUpdateBy
                                    FROM
                                        tr_gr_alat_hd,
                                        ms_supplier
                                    WHERE
                                        tr_gr_alat_hd.IdProject = '" . $IdProject . "' AND
                                        tr_gr_alat_hd.IdSupplier = ms_supplier.IdSupplier 
                                ");
    $adaq1 = mysqli_num_rows($q1);

    if ($adaq1 == 0) {
        echo 'No Data Found';
    } else {
?>
        <table class="table table-sm table-sm" style="width: 100%;" id="TableTerimaAlatId">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Input Date</th>
                    <th>Document Date</th>
                    <th>PO Number</th>
                    <th>Vendor/Suppliers</th>
                    <th>Status</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($data_q1 = mysqli_fetch_array($q1)) {
                    $IdGrHd = $data_q1['IdGrAlatHd'];
                    $NmSupplier = $data_q1['NmSupplier'];
                    $TglGrHd = $data_q1['TglGrAlatHd'];
                    $StatusGrHd = $data_q1['StatusGrAlatHd'];
                    $IdPoHd = $data_q1['IdPoHd'];
                    $IdSupplier = $data_q1['IdSupplier'];
                    $LastUpdateBy = $data_q1['LastUpdateBy'];



                    if ($StatusGrHd == 'a') {
                        $StatusTampil = '<i class="fa-solid fa-lock-open text-info"></i> Open By ' . $LastUpdateBy;
                    } else if ($StatusGrHd == 'b') {
                        $StatusTampil = '<i class="fa-solid fa-lock text-warning"></i>  Saved';
                    } else if ($StatusGrHd == 'c') {
                        $StatusTampil = '<i class="fa-solid fa-lock text-warning"></i>   Submitted';
                    } else if ($StatusGrHd == 'd') {
                        $StatusTampil = '<i class="fa-solid fa-lock text-warning"></i>    Waiting for matching';
                    } else if ($StatusGrHd == 'e') {
                        $StatusTampil = '<i class="fa-solid fa-lock text-danger"></i>     Completed';
                    } else if ($StatusGrHd == 'v') {
                        $StatusTampil = '<i class="fa-solid fa-ban text-danger"></i>      Revoke';
                    }
                ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo datetoindo($TglGrHd); ?></td>
                        <td><?php echo $IdGrHd; ?></td>
                        <td><?php echo $IdPoHd; ?></td>
                        <td><?php echo $NmSupplier; ?></td>
                        <td><?php echo $StatusTampil; ?></td>
                        <td>
                            <div class="row">
                                <?php
                                if ($StatusGrHd == 'a') {
                                    if (in_array('129_y', $ValidasiInput)) {
                                        echo '<a data-toggle="modal" data-target="#Form_DelPm" onclick="DelPm(' . $no . ')" class="btn btn-danger btn-xs col-sm">Del</a>';
                                    }
                                }
                                ?>

                                <a href="media?page=c320&<?php echo ('detail_1=' . $IdProject . '&detail_2=6&detail_5=0&detail_6=' . $IdGrHd); ?>" class="btn btn-info btn-xs col-sm">Monitoring</a>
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


        <script>
            $(function() {
                $('#TableTerimaAlatId').DataTable({
                    "paging": false,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": false,
                    "autoWidth": true,
                    "responsive": true,
                    "order": [
                        [5, "desc"],
                        [1, "asc"]
                    ],
                });
            });
        </script>


<?php
    }
}
