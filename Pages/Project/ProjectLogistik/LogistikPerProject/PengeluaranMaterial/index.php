<?php
if (!in_array('30_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
    $no = 1;
    $q1 = mysqli_query($koneksi, "SELECT
                                    tr_stockout_hd.IdProjectStockOut,
                                    tr_stockout_hd.TglStockOut,
                                    tr_stockout_hd.KetHeader,
                                    tr_stockout_hd.StatusStockOut,
                                    tr_stockout_hd.IdEmployee,
                                    payroll_ms_employee.NmEmployee
                                FROM
                                    tr_stockout_hd,
                                    payroll_ms_employee
                                WHERE
                                    tr_stockout_hd.StatusStockOut in ('a','b','c') AND
                                    tr_stockout_hd.IdProject = '" . $IdProject . "'  AND
                                    payroll_ms_employee.IdEmployee = tr_stockout_hd.IdEmployee
                            ");
    $adaq1 = mysqli_num_rows($q1);

    if (in_array($IdProjects, $IdProjectAccess)) {
        echo '<i class="fa-solid fa-eye-low-vision"></i> You can not access this project';
    } else {

        if ($adaq1 == 0) {
            echo 'No Data Found';
        } else {
?>
            <table id="PengeluaranId" class="table table-sm table-hover" style="width: 100%;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Doc No</th>
                        <th>Input Date</th>
                        <th>Pic</th>
                        <th>Descriptions</th>
                        <th>Status</th>
                        <th class="col-sm-1 text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                        $IdProjectStockOut = $data_q1['IdProjectStockOut'];
                        $TglStockOut = $data_q1['TglStockOut'];
                        $KetHeader = $data_q1['KetHeader'];
                        $IdEmployee = $data_q1['IdEmployee'];
                        $NmEmployee = $data_q1['NmEmployee'];

                        $StatusStockOut = $data_q1['StatusStockOut'];
                        if ($StatusStockOut == 'a') {
                            $StatusStockOutKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                        } else if ($StatusStockOut == 'b') {
                            $StatusStockOutKata = '<i class="fa-solid fa-lock text-warning"></i>  Submitted';
                        } else if ($StatusStockOut == 'c') {
                            $StatusStockOutKata = '<i class="fa-solid fa-lock text-danger"></i>   Completed';
                        }

                    ?>
                        <tr>
                            <td><?php echo $no; ?></td>
                            <td><?php echo $IdProjectStockOut; ?></td>
                            <td><?php echo datetoindo($TglStockOut); ?></td>
                            <td><?php echo $IdEmployee . ' - ' . $NmEmployee; ?></td>
                            <td><?php echo $KetHeader; ?></td>
                            <td><?php echo $StatusStockOutKata; ?></td>
                            <td>
                                <a href="media?page=c222&<?php echo ('detail_1=' . $IdProject . '&detail_2=2&detail_5=0&detail_6=' . $IdProjectStockOut); ?>" class="btn btn-info btn-xs col-sm">Monitoring</a>
                            </td>
                        </tr>
                    <?php
                        $no++;
                    }
                    ?>
                </tbody>
            </table>

            <script>
                $(function() {
                    $('#PengeluaranId').DataTable({
                        "paging": true,
                        "lengthChange": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": true,
                        "responsive": true,
                        "order": [
                            [5, "desc"],
                            [1, "desc"]
                        ],
                    });
                });
            </script>
<?php
        }
    }
}
