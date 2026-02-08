<?php
if (!in_array('106_y', $ValidasiAccess)) {
    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
} else {
?>
    <table id="TableRtrId" class="table table-hover table-sm" style="width: 100%;">
        <thead>
            <tr>
                <th>Doc No</th>
                <th>Retur Date</th>
                <th>Supplier</th>
                <th>Purchase No</th>
                <th class="text-right">Amount</th>
                <th>Note</th>
                <th class="text-center">Status</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $q1 = mysqli_query($koneksi, "SELECT
                                                tr_po_retur_hd.IdPoReturHd,
                                                tr_po_retur_hd.TglPoReturHd,
                                                tr_po_retur_hd.IdPoHd,
                                                tr_po_retur_hd.DppReturHd,
                                                tr_po_retur_hd.PpnReturHd,
                                                tr_po_retur_hd.PphReturHd,
                                                tr_po_retur_hd.CostReturHd,
                                                tr_po_retur_hd.GrandTotalRetur,
                                                tr_po_retur_hd.KetPoReturHd,
                                                tr_po_retur_hd.StatusPoReturHd,
                                                ms_supplier.NmSupplier
                                            FROM
                                                tr_po_retur_hd,
                                                tr_po_hd,
                                                ms_supplier
                                            WHERE
                                                tr_po_retur_hd.IdPoHd = tr_po_hd.IdPoHd AND
                                                tr_po_hd.IdProject = '" . $IdProject . "' AND
                                                tr_po_hd.IdSupplier = ms_supplier.IdSupplier
                                        ");
            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $IdPoReturHd = $data_q1['IdPoReturHd'];
                $TglPoReturHd = $data_q1['TglPoReturHd'];
                $IdPoHd = $data_q1['IdPoHd'];
                $DppReturHd = $data_q1['DppReturHd'];
                $PpnReturHd = $data_q1['PpnReturHd'];
                $PphReturHd = $data_q1['PphReturHd'];
                $CostReturHd = $data_q1['CostReturHd'];
                $GrandTotalRetur = $data_q1['GrandTotalRetur'];
                $KetPoReturHd = $data_q1['KetPoReturHd'];
                $NmSupplier = $data_q1['NmSupplier'];

                $StatusPoReturHd = $data_q1['StatusPoReturHd'];
                if ($StatusPoReturHd == 'a') {
                    $StatusPoReturHdKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                } else if ($StatusPoReturHd == 'b') {
                    $StatusPoReturHdKata = '<i class="fa-solid fa-lock text-warning"></i>  Submitted';
                } else if ($StatusPoReturHd == 'c') {
                    $StatusPoReturHdKata = '<i class="fa-solid fa-lock text-danger"></i>   Posted';
                } else if ($StatusPoReturHd == 'd') {
                    $StatusPoReturHdKata = '<i class="fa-solid fa-lock text-danger"></i>    Completed';
                }
            ?>
                <tr>
                    <td><?php echo $IdPoReturHd; ?></td>
                    <td><?php echo datetoindo($TglPoReturHd); ?></td>
                    <td><?php echo $NmSupplier; ?></td>
                    <td><?php echo $IdPoHd; ?></td>
                    <td class="text-right"><?php echo number_format($GrandTotalRetur, 2, ',', '.'); ?></td>
                    <td><?php echo $KetPoReturHd; ?></td>
                    <td class="text-center"><?php echo $StatusPoReturHdKata; ?></td>
                    <td class="text-center">
                        <a href="media?page=J202&<?php echo ('detail_1=' . $IdProject . '&detail_2=4&detail_3=' . $IdPoReturHd); ?>" class="btn btn-info btn-xs btn-solid">View & Setup</a>
                    </td>
                </tr>
            <?php
            }
            ?>
        </tbody>
    </table>

    <!-- Table properties -->
    <script>
        $(function() {
            $('#TableRtrId').DataTable({
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": true,
                "responsive": true,
                "order": [
                    [6, "desc"],
                    [0, "desc"]
                ],
            });
        });
    </script>
<?php
}
?>