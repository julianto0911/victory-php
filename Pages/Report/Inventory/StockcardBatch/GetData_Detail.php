<table class="table table-sm table-hover" style="width: 100%;" id="TableProp-<?php echo $IdOwner; ?>">
    <thead>
        <tr>
            <th>ID</th>
            <th>Date</th>
            <th>Description</th>
            <th>Batch</th>
            <th class="text-center">Satuan</th>
            <th>Note</th>
            <th class="text-right">Stock In</th>
            <th class="text-right">Stock Out</th>
            <th class="text-right">Balance</th>
            <th class="text-right">Cogs</th>
            <th class="text-right">Total</th>
            <th class="text-right">Doc No</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $GrandTotalCogs = 0;
        $GrandTotalStockIn = 0;
        $GrandTotalStockOut = 0;

        $q20 = mysqli_query($koneksi, "SELECT
                                            rpt_stockcard.IdStockcard,
                                            rpt_stockcard.TglRecord,
                                            rpt_stockcard.DocNo,
                                            rpt_stockcard.KeluarMasuk,
                                            rpt_stockcard.Qty,
                                            rpt_stockcard.Hpp,
                                            ms_item_satuan.NmMsItemSat,
                                            rpt_stockcard.BatchId
                                        FROM
                                            rpt_stockcard
                                            JOIN ms_inventory_barang ON rpt_stockcard.IdBarang = ms_inventory_barang.IdBarang
                                            JOIN ms_item_satuan ON ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                        WHERE
                                            rpt_stockcard.IdOwner = $IdOwner AND
                                            rpt_stockcard.IdBarang = '$IdBarang' AND
                                            rpt_stockcard.TglRecord <= '$TglFilter' AND
                                            rpt_stockcard.IdProject = '$IdProjectFilter'
                                        ORDER BY
                                            rpt_stockcard.IdStockcard
                                    ");

        $Saldo = 0; // inisialisasi di atas while
        while ($data_q20 = mysqli_fetch_assoc($q20)) {
            $IdStockcard = $data_q20['IdStockcard'];
            $TglRecord = $data_q20['TglRecord'];
            $DocNo = $data_q20['DocNo'];
            $Qty = fixFloat4($data_q20['Qty']);
            $Hpp = $data_q20['Hpp'];
            $NmMsItemSat = $data_q20['NmMsItemSat'];
            $KeluarMasuk = $data_q20['KeluarMasuk'];
            $BatchId = $data_q20['BatchId'];

            if ($KeluarMasuk == 'i') {
                $Qty_In = $Qty;
                $Qty_Out = '0';
                $GrandTotalStockIn = $GrandTotalStockIn + $Qty;
                $BatchIdShow = $IdStockcard;
                $Saldo += $Qty_In; // tambah ke saldo
            } else if ($KeluarMasuk == 'o') {
                $Qty_In = '0';
                $Qty_Out = $Qty;
                $GrandTotalStockOut = $GrandTotalStockOut + $Qty;
                $BatchIdShow = $BatchId;
                $Saldo += $Qty_Out; // kurangi dari saldo
            }
            $TotalCogs = $Hpp * $Qty;

            //desc
            //MENELUARNAG BARANG
            if (strpos($DocNo, 'SOP') !== false) {
                $NmTypeDoc = '<i class="fa-solid fa-circle-minus text-danger"></i> <quote class="">Pemakaian</quote>';

                $q3 = mysqli_query($koneksi, "SELECT
                                                KetStockOut 
                                            FROM
                                                tr_stockout_dt
                                            WHERE
                                                IdProjectStockOut = '$DocNo' AND
                                                IdBarang = '$IdBarang'
                                            ");
                $data_q3 = mysqli_fetch_assoc($q3);
                $NmSupplier = $data_q3['KetStockOut'];
                //echo 'NmSupplier = ' . $NmSupplier . '<br>';
            }

            //PENERIMAAN BARANG
            else  if (strpos($DocNo, 'GRN') !== false) {
                //ambil no po
                $q3 = mysqli_query($koneksi, "SELECT
                                                    tr_gr_hd.IdPoHd,
                                                    ms_supplier.NmSupplier
                                                FROM
                                                    tr_gr_hd
                                                    JOIN tr_po_hd ON tr_gr_hd.IdPoHd = tr_po_hd.IdPoHd
                                                    JOIN ms_supplier ON tr_po_hd.IdSupplier = ms_supplier.IdSupplier
                                                WHERE
                                                    tr_gr_hd.IdGrHd = '$DocNo' 
                                                ");
                $data_q3 = mysqli_fetch_assoc($q3);
                $IdPoHd = $data_q3['IdPoHd'];
                $NmSupplier = $data_q3['NmSupplier'];

                if ($Qty > 0) {
                    $NmTypeDoc = '<i class="fa-solid fa-circle-plus text-success"></i> <quote class="">Penerimaan Pembelian ' . $IdPoHd . '</quote>';
                } else {
                    $NmTypeDoc = '<i class="fa-solid fa-circle-minus text-danger"></i> <quote class="">Revoke Penerimaan Pembelian ' . $IdPoHd . '</quote>';
                }
            }

            //MUTASI ANTAR CABANG
            else  if (strpos($DocNo, 'MAC') !== false) {
                if ($KeluarMasuk == 'i' || $KeluarMasuk == 'o') {
                    // Tentukan kolom project mana yang dipakai
                    $kolomProject = ($KeluarMasuk == 'i') ? 'IdProjectTujuan' : 'IdProjectAsal';
                    $iconClass    = ($KeluarMasuk == 'i') ? 'fa-circle-plus text-success' : 'fa-circle-minus text-danger';
                    $arahMutasi   = ($KeluarMasuk == 'i') ? 'dari' : 'ke';

                    // Query tunggal dengan JOIN
                    $sql = "SELECT 
                                p.NmProject AS NmProjectMac
                            FROM 
                                tr_mac_hd m
                            JOIN 
                                tr_project p ON p.IdProject = m.$kolomProject
                            WHERE 
                                m.IdMacHd = '$DocNo'
                        ";
                    $q3 = mysqli_query($koneksi, $sql);
                    $data_q3 = mysqli_fetch_assoc($q3);

                    $NmProjectMac = $data_q3['NmProjectMac'] ?? '-';
                    $NmTypeDoc = sprintf(
                        '<i class="fa-solid %s"></i> <quote>Mutasi Barang %s %s</quote>',
                        $iconClass,
                        $arahMutasi,
                        htmlspecialchars($NmProjectMac, ENT_QUOTES)
                    );
                }

                $q3 = mysqli_query($koneksi, "SELECT
                                                    KetMac
                                                from
                                                    tr_mac_hd
                                                WHERE
                                                    IdMacHd = '$DocNo' 
                                            ");
                $data_q3 = mysqli_fetch_assoc($q3);
                $NmSupplier = $data_q3['KetMac'];
            }

            //RETUR PEMAKAIAN
            else  if (strpos($DocNo, 'RPL') !== false) {
                $NmTypeDoc = '<i class="fa-solid fa-circle-plus text-success"></i> <quote class="">Retur Pemakaian</quote>';

                $q3 = mysqli_query($koneksi, "SELECT
                                                    KetRetur
                                                from
                                                    tr_retur_pemakaian_hd
                                                WHERE
                                                    IdReturPemakaianHd = '$DocNo' AND
                                                    IdProject = '$IdOwner'
                                            ");
                $data_q3 = mysqli_fetch_assoc($q3);
                $NmSupplier = $data_q3['KetRetur'];
            }

            //DIRETC PO
            else  if (strpos($DocNo, 'DPO') !== false) {
                $NmTypeDoc = '<i class="fa-solid fa-circle-plus text-success"></i> <quote class="">Pembelian Langsung Proyek</quote>';
                $parts = explode('/', $DocNo);
                $partIdProject = $parts[2];
                $partIdDpo3 = $parts[3];

                $q3 = mysqli_query($koneksi, "SELECT
                                                 tr_dpo_1.IdDpo1
                                            FROM
                                                tr_dpo_3
                                                JOIN tr_dpo_2 ON tr_dpo_3.IdDpo2 = tr_dpo_2.IdDpo2
                                                JOIN tr_dpo_1 ON tr_dpo_2.IdDpo1 = tr_dpo_1.IdDpo1
                                            WHERE
                                                tr_dpo_3.IdDpo3 = '$partIdDpo3'
                                            ");
                $data_q3 = mysqli_fetch_assoc($q3);
                $IdDpo1 = $data_q3['IdDpo1'];

                $NmSupplier = 'DPO Project #' . $partIdProject . ' - Id Date ' . $IdDpo1 . ' - Detail Id ' . $partIdDpo3;
            }

            //PO RETUR
            else  if (strpos($DocNo, 'MPR') !== false) {
                //ambil no po
                $q3 = mysqli_query($koneksi, "SELECT
                                                    IdPoHd
                                                FROM
                                                    tr_po_retur_hd
                                                WHERE
                                                    IdPoReturHd = '$DocNo'
                                                ");
                $data_q3 = mysqli_fetch_assoc($q3);
                $IdPoHd = $data_q3['IdPoHd'];

                $NmTypeDoc = '<i class="fa-solid fa-circle-minus text-danger"></i> <quote class="">Retur Pembelian ' . $IdPoHd . '</quote>';

                $q33 = mysqli_query($koneksi, "SELECT
                                                    KetPoReturHd
                                                FROM
                                                    tr_po_retur_hd
                                                WHERE
                                                    IdPoReturHd = '$DocNo'
                                            ");
                $data_q33 = mysqli_fetch_assoc($q33);
                $NmSupplier = $data_q33['KetPoReturHd'];
            }

            //TRANSAKSI PERSEDIAAN
            else  if (strpos($DocNo, 'IPR') !== false) {
                $NmTypeDoc = '<i class="fa-solid fa-circle-plus text-success"></i> <quote class="">Transaksi Persediaan</quote>';

                $q3 = mysqli_query($koneksi, "SELECT
                                                    tr_persediaan_dt.KetPersDt
                                                from
                                                    tr_persediaan_dt
                                                    JOIN tr_persediaan_hd ON tr_persediaan_hd.IdHd = tr_persediaan_dt.IdHd
                                                WHERE
                                                    tr_persediaan_hd.IdPersHd = '$DocNo' AND
                                                    tr_persediaan_dt.IdBarang = '$IdBarang'
                                            ");

                $data_q3 = mysqli_fetch_assoc($q3);
                $NmSupplier = $data_q3['KetPersDt'];
            }

            //MATERIAL SALES
            else  if (strpos($DocNo, 'INV') !== false) {
                $NmTypeDoc = '<i class="fa-solid fa-circle-minus text-danger"></i> <quote class="">Sales</quote>';
                $q3 = mysqli_query($koneksi, "SELECT
                                                    tr_material_sales_hd.IdCustomer,
                                                    ms_customer.NmCustomer
                                                from
                                                    tr_material_sales_hd
                                                    JOIN ms_customer ON tr_material_sales_hd.IdCustomer = ms_customer.IdCustomer
                                                WHERE
                                                    tr_material_sales_hd.IdSalesHd = '$DocNo' 
                                            ");

                $data_q3 = mysqli_fetch_assoc($q3);
                $IdCustomer = $data_q3['IdCustomer'];
                $NmCustomer = $data_q3['NmCustomer'];

                $NmSupplier = $IdCustomer . " - " . $NmCustomer;
            }

            //OTHERS
            else {
                $NmTypeDoc = 'not identified';
                $NmSupplier = '';
            }

            $GrandTotalCogs = $GrandTotalCogs + $TotalCogs;

            if ($Qty != 0) {
                echo "
                    <tr>
                        <td>$IdStockcard</td>
                        <td>" . DateTigaDigit($TglRecord) . "</td>
                        <td>$NmTypeDoc</td>
                        <td>$BatchIdShow</td>
                        <td class='text-center'>$NmMsItemSat</td>
                        <td>$NmSupplier</td>
                        <td class='text-right'>" . fmtQty4($Qty_In) . "</td>
                        <td class='text-right'>" . fmtQty4($Qty_Out) . "</td>
                        <td class='text-right'>" . fmtQty4($Saldo) . "</td> 
                        <td class='text-right'>" . fmtQty2($Hpp) . "</td>
                        <td class='text-right'>" . fmtQty2($TotalCogs) . "</td>
                        <td class='text-right'>$DocNo</td>
                    </tr>
                ";
            }
        }
        ?>
    </tbody>
    <tfoot>
        <tr>
            <th></th>
            <th></th>
            <th>CLOSING BALANCE</th>
            <th></th>
            <th></th>
            <th></th>
            <th class="text-right"><?php echo fmtQty4($GrandTotalStockIn + $GrandTotalStockOut); ?></th>
            <th class="text-right"></th>
            <th></th>
            <th></th>
            <th class="text-right"><?php echo fmtQty2($GrandTotalCogs); ?></th>
            <th></th>
        </tr>
    </tfoot>
</table>

<script>
    $(function() {
        $("#TableProp-<?php echo $IdOwner; ?>").DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": false,
            buttons: [{
                    extend: "copy",
                    className: "btn-xs mr-2"
                },
                {
                    extend: "csv",
                    className: "btn-xs mr-2"
                },
                {
                    extend: "excel",
                    className: "btn-xs mr-2"
                },
                {
                    extend: "pdf",
                    className: "btn-xs mr-2"
                },
                {
                    extend: "print",
                    className: "btn-xs mr-2"
                }
            ]
        }).buttons().container().appendTo('#TableProp-<?php echo $IdOwner; ?>_wrapper .col-md-6:eq(0)');

        $("#loaderIcon-Broker").hide();
    });
</script>