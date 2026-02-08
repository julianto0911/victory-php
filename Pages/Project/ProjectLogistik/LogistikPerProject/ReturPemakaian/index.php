<?php
if (!in_array('108_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
    if (in_array($IdProjects, $IdProjectAccess)) {
        echo '<i class="fa-solid fa-eye-low-vision"></i> You can not access this project';
    } else {
?>
        <table class="table table-sm table-hover" style="width: 100%;" id="TableId">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Input Date</th>
                    <th>Item Code</th>
                    <th>Item Brand</th>
                    <th>Item Name</th>
                    <th>Return Note</th>
                    <th>Status</th>
                    <th class="col-sm-1 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q1 = mysqli_query($koneksi, "SELECT
                                            tr_retur_pemakaian_hd.IdReturPemakaianHd,
                                            tr_retur_pemakaian_hd.TglRetur,
                                            tr_retur_pemakaian_hd.IdBarang,
                                            tr_retur_pemakaian_hd.KetRetur,
                                            tr_retur_pemakaian_hd.StatusRetur,
                                            ms_inventory_barang.NmBarang,
                                            ms_inventory_merek.NmMsMerek
                                        FROM
                                            tr_retur_pemakaian_hd,
                                            ms_inventory_barang,
                                            ms_inventory_merek
                                        WHERE
                                            tr_retur_pemakaian_hd.IdProject = '$IdProject' AND
                                            ms_inventory_barang.IdBarang = tr_retur_pemakaian_hd.IdBarang AND
                                            ms_inventory_merek.IdMsMerek = ms_inventory_barang.IdMsMerek
                                    ");
                $No = 1;

                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $IdReturPemakaianHd = $data_q1['IdReturPemakaianHd'];
                    $TglRetur = $data_q1['TglRetur'];
                    $IdBarang = $data_q1['IdBarang'];
                    $NmBarang = $data_q1['NmBarang'];
                    $KetRetur = $data_q1['KetRetur'];
                    $StatusRetur = $data_q1['StatusRetur'];
                    $NmMsMerek = $data_q1['NmMsMerek'];

                    if ($StatusRetur == 'a') {
                        $StatusKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                    } else if ($StatusRetur == 'b') {
                        $StatusKata = '<i class="fa-solid fa-lock text-warning"></i> Submited';
                    } else if ($StatusRetur == 'c') {
                        $StatusKata = '<i class="fa-solid fa-lock text-danger"></i> Completed';
                    }

                ?>
                    <tr>
                        <td><?php echo $No; ?></td>
                        <td><?php echo datetoindo($TglRetur); ?></td>
                        <td><?php echo $IdBarang; ?></td>
                        <td><?php echo $NmMsMerek; ?></td>
                        <td><?php echo $NmBarang; ?></td>
                        <td><?php echo $KetRetur; ?></td>
                        <td><?php echo $StatusKata; ?></td>
                        <td>
                            <a href="media?page=c229&<?php echo ('detail_1=' . $IdProject . '&detail_2=3&detail_5=0&detail_6=' . $IdReturPemakaianHd); ?>" class="btn btn-info btn-xs col-sm">Monitoring</a>
                        </td>
                    </tr>
                <?php
                    $No++;
                }
                ?>
            </tbody>
        </table>

        <script>
            $(function() {
                $('#TableId').DataTable({
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": true,
                    "responsive": true,
                    "order": [
                        [0, "desc"],
                        [1, "asc"]
                    ],
                });
            });
        </script>
<?php
    }
}
?>