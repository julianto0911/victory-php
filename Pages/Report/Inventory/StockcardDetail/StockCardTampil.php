<?php
if (isset($_POST['BttnSearchStockCard'])) {
    include('Function/TglMysql_Vuk.php');

    $IdBarang = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang']));
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));
    $TglAkhirFilter_FormAdd = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglAkhirFilter_FormAdd'])));

    //MENGAMBIL DETAIL UNTUK DITAMPILKAN DI FILTER
    if ($IdBarang == '%') {
        $Barang_FilterTampil = 'Semua Record';
    } else {
        $q1 = mysqli_query($koneksi, "SELECT 
                                                ms_inventory_barang.NmBarang,
                                                ms_inventory_merek.NmMsMerek
                                            FROM 
                                                ms_inventory_barang,
                                                ms_inventory_merek
                                            WHERE 
                                                ms_inventory_barang.StatusBarang = 'y' AND
                                                ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                                ms_inventory_barang.IdBarang = '" . $IdBarang . "'
                                           
                                        ");

        $data_q1 = mysqli_fetch_array($q1);
        $NmBarang = $data_q1['NmBarang'];
        $NmMsMerek = $data_q1['NmMsMerek'];

        $Barang_FilterTampil = '<quote class="text-warning">(' . $IdBarang . ')</quote> ' . strtoupper($NmMsMerek) . ' - ' . $NmBarang . '';
    }

    if ($IdProject == '%') {
        $Project_FilterTampil = 'Semua Record';
    } else {
        $q1 = mysqli_query($koneksi, "SELECT 
                                            NmProject,
                                            AlmtProject
                                        FROM 
                                            tr_project
                                        WHERE 
                                            IdProject = '" . $IdProject . "'
                                    ");

        $data_q1 = mysqli_fetch_array($q1);
        $NmProject = $data_q1['NmProject'];
        $AlmtProject = $data_q1['AlmtProject'];

        $Project_FilterTampil = '<quote class="text-warning">(' . $NmProject . ')</quote> ' . $AlmtProject . '';
    }



?>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-sm">
                    FILTER : <br>
                    <div class="row">
                        <div class="col-1">
                            <li>Barang
                        </div>
                        <div class="col-sm">
                            : <?php echo $Barang_FilterTampil; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-1">
                            <li>Project
                        </div>
                        <div class="col-sm">
                            : <?php echo $Project_FilterTampil; ?></li>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-1">
                            <li>Periode
                        </div>
                        <div class="col-sm">
                            : <?php echo 'First record date until ' . datetoindo($TglAkhirFilter_FormAdd); ?></li>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-sm">
                    <table class="table table-sm table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Date</th>
                                <th>Description</th>
                                <th class="text-center">Satuan</th>
                                <th>Note</th>
                                <th class="text-right">Stock In</th>
                                <th class="text-right">Stock Out</th>
                                <th class="text-right">Cogs</th>
                                <th class="text-right">Total</th>
                                <th class="text-right">Doc No</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            //TRANSAKSI
                            $GrandTotalCogs = 0;
                            $GrandTotalStockIn = 0;
                            $GrandTotalStockOut = 0;

                            $q2 = mysqli_query($koneksi, "SELECT
                                                                rpt_stockcard.TglRecord,
                                                                rpt_stockcard.IdStockcard,
                                                                rpt_stockcard.DocNo,
                                                                rpt_stockcard.KeluarMasuk,
                                                                rpt_stockcard.Qty,
                                                                rpt_stockcard.Hpp,
                                                                ms_item_satuan.NmMsItemSat
                                                            FROM
                                                                rpt_stockcard,
                                                                ms_item_satuan,
                                                                ms_inventory_barang
                                                            WHERE
                                                                rpt_stockcard.IdBarang = '" . $IdBarang . "' AND
                                                                rpt_stockcard.IdProject = '" . $IdProject . "' AND
                                                                rpt_stockcard.IdBarang = ms_inventory_barang.IdBarang AND
                                                                ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                                                rpt_stockcard.TglRecord <= '" . $TglAkhirFilter_FormAdd . "'
                                                            ORDER BY
                                                                rpt_stockcard.IdStockcard
                                                            ");

                            while ($data_q2 = mysqli_fetch_array($q2)) {
                                $IdStockcard = $data_q2['IdStockcard'];
                                $TglRecord = $data_q2['TglRecord'];
                                $DocNo = $data_q2['DocNo'];
                                $Qty = $data_q2['Qty'];
                                $Hpp = $data_q2['Hpp'];
                                $NmMsItemSat = $data_q2['NmMsItemSat'];
                                $KeluarMasuk = $data_q2['KeluarMasuk'];

                                $TypeDocCheck = substr($DocNo, 0, 3);
                                
                                //echo '$IdStockcard = '.$IdStockcard.'<br>';
                                //echo '$TypeDocCheck = '.$TypeDocCheck.'<br>';
                                 
                                
                                if($TypeDocCheck != 'VUK'){
                                    //setup lama
                                    $TypeDoc = substr($DocNo, 0, 3);
                                }
                                else{
                                    $TypeDoc = substr($DocNo, 4, 3);
                                }
                                
                                //echo '$TypeDoc = '.$TypeDoc.'<br>';
                                //echo '<br>';
                                
                                
                                
                                if ($TypeDoc == 'SOP') {
                                    $NmTypeDoc = '<i class="fa-solid fa-circle-minus text-danger"></i> <quote class="">Pemakaian</quote>';
                                } else if ($TypeDoc == 'GRN') {
                                    //ambil no po
                                    $q3 = mysqli_query($koneksi, "SELECT
                                                                        tr_gr_hd.IdPoHd,
                                                                        ms_supplier.NmSupplier
                                                                    FROM
                                                                        tr_gr_hd,
                                                                        tr_po_hd,
                                                                        ms_supplier
                                                                    WHERE
                                                                        tr_gr_hd.IdGrHd = '$DocNo' AND
                                                                        tr_gr_hd.IdPoHd = tr_po_hd.IdPoHd AND
                                                                        tr_po_hd.IdSupplier = ms_supplier.IdSupplier
                                                                    ");
                                    $data_q3 = mysqli_fetch_assoc($q3);
                                    $IdPoHd = $data_q3['IdPoHd'];
                                    $NmSupplier = $data_q3['NmSupplier'];

                                    $NmTypeDoc = '<i class="fa-solid fa-circle-plus text-success"></i> <quote class="">Penerimaan Pembelian ' . $IdPoHd . '</quote>';
                                } else if ($TypeDoc == 'MAC') {
                                    //echo 'KeluarMasuk = ' . $KeluarMasuk;
                                    if ($KeluarMasuk == 'i') {
                                        //cabang
                                        $q3 = mysqli_query($koneksi, "SELECT
                                                                            tr_project.NmProject AS NmProjectMac
                                                                        FROM
                                                                            tr_mac_hd,
                                                                            tr_project
                                                                        WHERE
                                                                            tr_mac_hd.IdMacHd = '$DocNo' AND
                                                                            tr_project.IdProject = tr_mac_hd.IdProjectTujuan
                                                                        ");
                                        $data_q3 = mysqli_fetch_assoc($q3);
                                        $NmProjectMac = $data_q3['NmProjectMac'];

                                        $NmTypeDoc = '<i class="fa-solid fa-circle-plus text-success"></i> <quote class="">Mutasi Barang dari ' . $NmProjectMac . '</quote>';
                                    } else if ($KeluarMasuk == 'o') {
                                        //cabang
                                        $q3 = mysqli_query($koneksi, "SELECT
                                                                            tr_project.NmProject AS NmProjectMac
                                                                        FROM
                                                                            tr_mac_hd,
                                                                            tr_project
                                                                        WHERE
                                                                            tr_mac_hd.IdMacHd = '$DocNo' AND
                                                                            tr_project.IdProject = tr_mac_hd.IdProjectAsal
                                                                        ");
                                        $data_q3 = mysqli_fetch_assoc($q3);
                                        $NmProjectMac = $data_q3['NmProjectMac'];

                                        $NmTypeDoc = '<i class="fa-solid fa-circle-minus text-danger"></i> <quote class="">Mutasi Barang ke ' . $NmProjectMac . '</quote>';
                                    }
                                } else if ($TypeDoc == 'RPL') {
                                    $NmTypeDoc = '<i class="fa-solid fa-circle-plus text-success"></i> <quote class="">Retur Pemakaian</quote>';
                                } else if ($TypeDoc == 'DPO') {
                                    $NmTypeDoc = '<i class="fa-solid fa-circle-plus text-success"></i> <quote class="">Pembelian Langsung Proyek</quote>';
                                } else if ($TypeDoc == 'MPR') {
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
                                } else {
                                    $NmTypeDoc = 'not identified';
                                }

                                $TotalCogs = $Hpp * $Qty;
                                $GrandTotalCogs = $GrandTotalCogs + $TotalCogs;
                                
                                
                                if($Qty != 0){
                                    ?>
                                        <tr>
                                            <td><?php echo $IdStockcard; ?></td>
                                            <td><?php echo datetoindo($TglRecord); ?></td>
                                            <td><?php echo $NmTypeDoc; ?></td>
                                            <td class="text-center"><?php echo $NmMsItemSat; ?></td>
                                            <td>
                                                <?php 
                                                    if($TypeDoc == 'GRN'){
                                                        echo $NmSupplier; 
                                                    }
                                                ?>
                                            </td>
                                            <td class="text-right">
                                                <?php
                                                if ($KeluarMasuk == 'i') {
                                                    $GrandTotalStockIn = $GrandTotalStockIn + $Qty;
                                                    echo number_format($Qty, 2, ',', '.');
                                                } else {
                                                    echo '-';
                                                }
                                                ?>
                                            </td>
                                            <td class="text-right">
                                                <?php
                                                if ($KeluarMasuk == 'o') {
                                                    $GrandTotalStockOut = $GrandTotalStockOut + $Qty;
                                                    echo number_format($Qty, 2, ',', '.');
                                                } else {
                                                    echo '-';
                                                }
                                                ?>
                                            </td>
                                            <td class="text-right"><?php echo number_format($Hpp, 2, ',', '.'); ?></td>
                                            <td class="text-right"><?php echo number_format($TotalCogs, 2, ',', '.'); ?></td>
                                            <td class="text-right"><?php echo $DocNo; ?></td>
                                        </tr>
                                    <?php
                                }
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5">SALDO AKHIR</th>
                                <th class="text-right"><?php echo number_format($GrandTotalStockIn + $GrandTotalStockOut, 2, ',', '.'); ?></th>
                                <th class="text-right"></th>
                                <th></th>
                                <th class="text-right"><?php echo number_format($GrandTotalCogs, 2, ',', '.'); ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>


<?php

}
?>