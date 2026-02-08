<table class="table table-sm table-hover" style="width: 100%;">
    <thead>
        <tr>
            <th>Code</th>
            <th>Items</th>
            <th>Vendor</th>
            <th class="text-right">Qty</th>
            <th class="text-right">Unit Price</th>
            <th class="text-right">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php

        $q100 = mysqli_query($koneksi, "SELECT
                                            tr_alat_req_dt.IdAlatReqDt,
                                            ms_supplier.NmSupplier,
                                            tr_spk_maintainalat_dt.IdSpkMainALatHd,
                                            tr_spk_maintainalat_dt.IdMainAlatDt,
                                            tr_spk_maintainalat_dt.UraianMainAlatDt,
                                            tr_spk_maintainalat_dt.Qty,
                                            tr_spk_maintainalat_dt.DppSatuan,
                                            tr_spk_maintainalat_dt.TotalDpp
                                        FROM
                                            tr_alat_req_dt
                                            JOIN tr_spk_maintainalat_hd ON tr_alat_req_dt.IdAlatReqDt = tr_spk_maintainalat_hd.IdAlatReqDt
                                            JOIN tr_spk_maintainalat_dt ON tr_spk_maintainalat_hd.IdSpkMainALatHd = tr_spk_maintainalat_dt.IdSpkMainALatHd
                                            JOIN ms_supplier ON tr_spk_maintainalat_hd.IdSupplier = ms_supplier.IdSupplier
                                        WHERE
                                            tr_alat_req_dt.KetAlatReqDt like '$DescHistory%' AND
                                            tr_alat_req_dt.TypeProses = 'M' AND
                                            tr_alat_req_dt.StatusAlatReqDt = 'c'
                                    ");
        $GT_5000 = 0;
        while ($data_q100 = mysqli_fetch_assoc($q100)) {
            $IdAlatReqDt = $data_q100['IdAlatReqDt'];
            $NmSupplier = $data_q100['NmSupplier'];
            $IdSpkMainALatHd  = $data_q100['IdSpkMainALatHd'];
            $IdMainAlatDt = $data_q100['IdMainAlatDt'];
            $UraianMainAlatDt = $data_q100['UraianMainAlatDt'];
            $Qty = $data_q100['Qty'];
            $DppSatuan = $data_q100['DppSatuan'];
            $TotalDpp = $data_q100['TotalDpp'];

            $GT_5000 = $GT_5000 + $TotalDpp;

            //echo 'IdAlatReqDt = ' . $IdAlatReqDt . '<br>';

            echo '
                    <tr>
                        <td>' . $IdMainAlatDt . '</td>
                        <td>' . $UraianMainAlatDt . '</td>
                        <td>' . $NmSupplier . '<br>' . $IdSpkMainALatHd . '</td>
                        <td class="text-right">' . number_format($Qty, 2) . '</td>
                        <td class="text-right">' . number_format($DppSatuan, 2) . '</td>
                        <td class="text-right">' . number_format($TotalDpp, 2) . '</td>
                    </tr>
                ';
        }
        ?>
    </tbody>

    <tfoot>
        <tr>
            <th colspan="5">TOTAL COST</th>
            <th class="text-right"><?php echo number_format($GT_5000, 2); ?></th>
        </tr>
    </tfoot>

</table>