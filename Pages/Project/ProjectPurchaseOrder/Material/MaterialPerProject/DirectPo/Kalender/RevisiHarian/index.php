<?php
$q1 = mysqli_query($koneksi, "SELECT
                                    tr_dpo_1.TglDpo1 AS TglDoc_Rev,
                                    tr_dpo_2.IdDpo2  AS IdPrelim1_Rev,
                                    tr_dpo_2.IdSupplier AS IdPenerima_Rev,
                                    tr_dpo_2.AlasanDikembalikan AS AlasanDikembalikan_Rev,
                                    ms_supplier.NmSupplier AS NmPenerima_Rev
                                FROM
                                    tr_dpo_1,
                                    tr_dpo_2,
                                    ms_supplier
                                WHERE
                                    tr_dpo_1.IdDpo1 = tr_dpo_2.IdDpo1 AND
                                    tr_dpo_2.StatusDpo2 = 'x' AND
                                    tr_dpo_1.IdProject = '" . $IdProject . "' AND
                                    ms_supplier.IdSupplier = tr_dpo_2.IdSupplier
                                ");

$AdaQ1 = mysqli_num_rows($q1);

if ($AdaQ1 == 0) {
    echo 'No Data';
} else {
?>
    <table class="table table-sm table-hover" style="width: 100%;">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>ID Bukti</th>
                <th>Vendor</th>
                <th>Alasan</th>
                <th class="col-sm-1 text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $No = 1;
            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $TglDoc_Rev = $data_q1['TglDoc_Rev'];
                $IdPrelim1_Rev = $data_q1['IdPrelim1_Rev'];
                $NmPenerima_Rev = $data_q1['NmPenerima_Rev'];
                $AlasanDikembalikan_Rev = $data_q1['AlasanDikembalikan_Rev'];
            ?>
                <tr>
                    <td><?php echo $No; ?></td>
                    <td><?php echo datetoindo($TglDoc_Rev); ?></td>
                    <td><?php echo $IdPrelim1_Rev; ?></td>
                    <td><?php echo $NmPenerima_Rev; ?></td>
                    <td><?php echo $AlasanDikembalikan_Rev; ?></td>
                    <td class="col-sm-1"><a href="media?page=J302&<?php echo ('detail_1=' . $IdProject . '&detail_3=' . $IdPrelim1_Rev . '&detail_4=' . $IdTaskHd . '&detail_6=5&detail_7=1'); ?>" class="btn btn-outline-info btn-xs col-sm">View</a></td>
                </tr>
            <?php
                $No++;
            }
            ?>
        </tbody>
    </table>
<?php
}
