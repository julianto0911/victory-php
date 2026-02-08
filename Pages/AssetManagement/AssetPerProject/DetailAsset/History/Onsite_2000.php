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
        $q3 = mysqli_query($koneksi, "SELECT
                                        tr_po_request_dt.IdBarang,
                                        ms_inventory_barang.NmBarang,
                                        ms_inventory_merek.NmMsMerek,
                                        tr_po_request_dt.StatusPoReq,
                                        tr_po_dt.QtyOrder,
                                        tr_po_dt.HargaSatuan,
                                        tr_po_dt.Subtotal,
                                        tr_po_hd.IdSupplier,
                                        ms_supplier.NmSupplier,
                                        tr_po_dt.IdPoHd
                                    FROM
                                        tr_po_request_dt
                                        JOIN ms_inventory_barang ON tr_po_request_dt.IdBarang = ms_inventory_barang.IdBarang
                                        JOIN ms_inventory_merek ON ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                        JOIN tr_po_dt ON tr_po_request_dt.IdPoReqDt = tr_po_dt.IdPoReqDt
                                        JOIN tr_po_hd ON tr_po_dt.IdPoHd = tr_po_hd.IdPoHd
                                        JOIN ms_supplier ON tr_po_hd.IdSupplier = ms_supplier.IdSupplier
                                    WHERE
                                        tr_po_request_dt.KetPoReq like '$DescHistory%' AND
                                        tr_po_request_dt.StatusPoReq in ('c','f','d')
                                ");
        $GT_2000 = 0;
        while ($data_q3 = mysqli_fetch_assoc($q3)) {
            $IdBarang = $data_q3['IdBarang'];
            $NmBarang = $data_q3['NmBarang'];
            $NmMsMerek = $data_q3['NmMsMerek'];
            $QtyOrder = $data_q3['QtyOrder'];
            $StatusPoReq = $data_q3['StatusPoReq'];
            $HargaSatuan =  $data_q3['HargaSatuan'];
            $Subtotal = $data_q3['Subtotal'];
            $NmSupplier  = $data_q3['NmSupplier'];
            $IdPoHd = $data_q3['IdPoHd'];

            $GT_2000 = $GT_2000 + $Subtotal;

            echo '
                    <tr>
                        <td>' . $IdBarang . '</td>
                        <td>' . $NmMsMerek . '<br>' . $NmBarang . '</td>
                        <td>' . $NmSupplier . '<br>' . $IdPoHd . '</td>
                        <td class="text-right">' . number_format($QtyOrder, 2) . '</td>
                        <td class="text-right">' . number_format($HargaSatuan, 2) . '</td>
                        <td class="text-right">' . number_format($Subtotal, 2) . '</td>
                    </tr>
                ';
        }
        ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="5">TOTAL COST</th>
            <th class="text-right"><?php echo number_format($GT_2000, 2); ?></th>
        </tr>
    </tfoot>
</table>