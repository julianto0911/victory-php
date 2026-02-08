<?php
if (isset($_POST['BttnSearchStockCard'])) {
    include('Function/TglMysql_Vuk.php');

    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));
    $TglAwal   = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglAwalFilter_FormAdd'])));
    $TglAkhir  = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglAkhirFilter_FormAdd'])));

    // Ambil info project
    if ($IdProject == '%') {
        $Project_FilterTampil = 'Semua Record';
    } else {
        $q1 = mysqli_query($koneksi, "SELECT NmProject, AlmtProject 
                                      FROM tr_project 
                                      WHERE IdProject = '$IdProject'");
        $data_q1 = mysqli_fetch_array($q1);
        $Project_FilterTampil = '<quote class="text-warning">(' . $data_q1['NmProject'] . ')</quote> ' . $data_q1['AlmtProject'];
    }

    // Query
    $sql = "
        SELECT 
            sc.IdBarang,
            b.NmBarang,
            m.NmMsMerek,
            s.NmMsItemSat,

            SUM(CASE WHEN sc.TglRecord < '$TglAwal' THEN sc.Qty ELSE 0 END) AS Qty_Open,
            SUM(CASE WHEN sc.TglRecord < '$TglAwal' THEN sc.Qty*sc.Hpp ELSE 0 END) AS Hpp_Open,

            SUM(CASE WHEN sc.TglRecord BETWEEN '$TglAwal' AND '$TglAkhir' AND sc.KeluarMasuk='i' THEN sc.Qty ELSE 0 END) AS Qty_Rec,
            SUM(CASE WHEN sc.TglRecord BETWEEN '$TglAwal' AND '$TglAkhir' AND sc.KeluarMasuk='i' THEN sc.Qty*sc.Hpp ELSE 0 END) AS Hpp_Rec,

            SUM(CASE WHEN sc.TglRecord BETWEEN '$TglAwal' AND '$TglAkhir' AND sc.KeluarMasuk='o' THEN sc.Qty ELSE 0 END) AS Qty_Isu,
            SUM(CASE WHEN sc.TglRecord BETWEEN '$TglAwal' AND '$TglAkhir' AND sc.KeluarMasuk='o' THEN sc.Qty*sc.Hpp ELSE 0 END) AS Hpp_Isu
        FROM rpt_stockcard sc
        JOIN ms_inventory_barang b ON sc.IdBarang = b.IdBarang
        JOIN ms_inventory_merek m ON b.IdMsMerek = m.IdMsMerek
        JOIN ms_item_satuan s ON b.IdMsItemSat = s.IdMsItemSat
        WHERE sc.IdProject = '$IdProject'
        GROUP BY sc.IdBarang, b.NmBarang, m.NmMsMerek, s.NmMsItemSat
        ORDER BY b.NmBarang
    ";

    $res = mysqli_query($koneksi, $sql);

    // Grand Total
    $gt_qty_open = $gt_qty_rec = $gt_qty_isu = $gt_qty_end = 0;
    $gt_hpp_open = $gt_hpp_rec = $gt_hpp_isu = $gt_hpp_end = 0;
?>
<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                FILTER : <br>
                <div class="row">
                    <div class="col-1"><li>Project</div>
                    <div class="col-sm">: <?= $Project_FilterTampil; ?></li></div>
                </div>
                <div class="row">
                    <div class="col-1"><li>Periode</div>
                    <div class="col-sm">: <?= datetoindo($TglAwal) . ' - ' . datetoindo($TglAkhir); ?></li></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
<div class="card-body">
    
    <div class="row">
    <div class="col-sm">
        <table id="exampleTablePeriodik" class="table table-sm table-hover table-bordered" style="width:100%">
            <thead>
                <tr>
                    <th rowspan="2">No</th>
                    <th rowspan="2">Item Code</th>
                    <th rowspan="2">Brand</th>
                    <th rowspan="2">Item Name</th>
                    <th rowspan="2">Unit</th>
                    <th colspan="2" class="text-center">OPENING BALANCE</th>
                    <th colspan="2" class="text-center">RECEIVED</th>
                    <th colspan="2" class="text-center">ISSUED</th>
                    <th colspan="2" class="text-center">ENDING BALANCE</th>
                </tr>
                <tr>
                    <th class='text-right'>Qty</th><th class='text-right'>Value</th>
                    <th class='text-right'>Qty</th><th class='text-right'>Value</th>
                    <th class='text-right'>Qty</th><th class='text-right'>Value</th>
                    <th class='text-right'>Qty</th><th class='text-right'>Value</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($res)) {
                $Qty_End = $row['Qty_Open'] + $row['Qty_Rec'] + $row['Qty_Isu'];
                $Hpp_End = $row['Hpp_Open'] + $row['Hpp_Rec'] + $row['Hpp_Isu'];

                // Totals
                $gt_qty_open += $row['Qty_Open'];
                $gt_qty_rec  += $row['Qty_Rec'];
                $gt_qty_isu  += $row['Qty_Isu'];
                $gt_qty_end  += $Qty_End;

                $gt_hpp_open += $row['Hpp_Open'];
                $gt_hpp_rec  += $row['Hpp_Rec'];
                $gt_hpp_isu  += $row['Hpp_Isu'];
                $gt_hpp_end  += $Hpp_End;
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['IdBarang']; ?></td>
                <td><?= $row['NmMsMerek']; ?></td>
                <td><?= $row['NmBarang']; ?></td>
                <td><?= $row['NmMsItemSat']; ?></td>
                <td class="text-right"><?= number_format($row['Qty_Open'],2); ?></td>
                <td class="text-right"><?= number_format($row['Hpp_Open'],2); ?></td>
                <td class="text-right"><?= number_format($row['Qty_Rec'],2); ?></td>
                <td class="text-right"><?= number_format($row['Hpp_Rec'],2); ?></td>
                <td class="text-right"><?= number_format($row['Qty_Isu'],2); ?></td>
                <td class="text-right"><?= number_format($row['Hpp_Isu'],2); ?></td>
                <td class="text-right"><?= number_format($Qty_End,2); ?></td>
                <td class="text-right"><?= number_format($Hpp_End,2); ?></td>
            </tr>
            <?php } ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5">TOTAL</th>
                    <th class="text-right"><?= number_format($gt_qty_open,2); ?></th>
                    <th class="text-right"><?= number_format($gt_hpp_open,2); ?></th>
                    <th class="text-right"><?= number_format($gt_qty_rec,2); ?></th>
                    <th class="text-right"><?= number_format($gt_hpp_rec,2); ?></th>
                    <th class="text-right"><?= number_format($gt_qty_isu,2); ?></th>
                    <th class="text-right"><?= number_format($gt_hpp_isu,2); ?></th>
                    <th class="text-right"><?= number_format($gt_qty_end,2); ?></th>
                    <th class="text-right"><?= number_format($gt_hpp_end,2); ?></th>
                </tr>
            </tfoot>
        </table>
    </div>
    </div>
</div>
</div>

<?php } ?>

<!--
<script>
$(function() {
    $('#exampleTablePeriodik').DataTable({
        paging: false,
        searching: true,
        ordering: true,
        info: true,
        autoWidth: true,
        responsive: true,
        dom: 'Bfrtip',
        buttons: ["copy", "csv", "excel", "pdf", "print"],
        fixedHeader: true
    });
});
</script>
-->

<script>
$(function() {
    $('#exampleTablePeriodik').DataTable({
        paging: false,
        searching: true,
        ordering: true,
        info: true,
        autoWidth: true,
        responsive: true,
        dom: 'Bfrtip',
        buttons: ["copy", "csv", "excel", "pdf", "print"],
        scrollY: '500px',
        scrollCollapse: true,
        fixedHeader: true
    });
});
</script>
