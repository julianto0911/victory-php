<?php
ini_set('session.cookie_lifetime', 0);
session_start();
date_default_timezone_set('Asia/Jakarta');

?>

<link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/4.3.0/css/fixedColumns.dataTables.min.css">
<script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>

<?php
// Ambil session user
$UserId = $_SESSION['UserId'];
$UserName = $_SESSION['UserName'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$IdSysUserLoc = $_SESSION['IdSysUserLoc'];
$IdMenu = $_SESSION['IdMenu'];
$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput = $_SESSION['ValidasiInput'];
$ValidasiPost = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];
$MyIdDivision = $_SESSION['MyIdDivision'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/MixFuncAll.php');

// Ambil tanggal filter
$TglAwal = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['c_TglFilterStart'])));
$TglAkhir = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['c_TglFilterEnd'])));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['c_IdProjectFilter_Form']));
$IdOwnerFilter = mysqli_real_escape_string($koneksi, trim($_POST['c_IdOwnerFilter_Form']));

if ($TglAwal != '--' && $TglAkhir != '--') {
    $sql = "SELECT 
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
            FROM 
                rpt_stockcard sc
                JOIN  ms_inventory_barang b ON sc.IdBarang = b.IdBarang
                JOIN ms_inventory_merek m ON b.IdMsMerek = m.IdMsMerek
                JOIN ms_item_satuan s ON b.IdMsItemSat = s.IdMsItemSat
            WHERE 
                sc.IdProject like '$IdProject' AND
                sc.IdOwner like '$IdOwnerFilter'
            GROUP BY 
                sc.IdBarang, b.NmBarang, m.NmMsMerek, s.NmMsItemSat
            ORDER BY 
                b.NmBarang
        ";

    $res = mysqli_query($koneksi, $sql);

    // Grand Total
    $gt_qty_open = $gt_qty_rec = $gt_qty_isu = $gt_qty_end = 0;
    $gt_hpp_open = $gt_hpp_rec = $gt_hpp_isu = $gt_hpp_end = 0;


?>
    <div class="card">
        <div class="card-body">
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
                        <th class='text-right'>Qty</th>
                        <th class='text-right'>Value</th>
                        <th class='text-right'>Qty</th>
                        <th class='text-right'>Value</th>
                        <th class='text-right'>Qty</th>
                        <th class='text-right'>Value</th>
                        <th class='text-right'>Qty</th>
                        <th class='text-right'>Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($res)) {

                        $Open_p = fixFloat4($row['Qty_Open']);
                        $Rec_p = fixFloat4($row['Qty_Rec']);
                        $Isu_p = fixFloat4($row['Qty_Isu']);
                        $Qty_End = $Open_p + $Rec_p + $Isu_p;

                        $Hpp_Open_p = fixFloat2($row['Hpp_Open']);
                        $Hpp_Rec_p = fixFloat2($row['Hpp_Rec']);
                        $Hpp_Isu_p = fixFloat2($row['Hpp_Isu']);
                        $Hpp_End = $Hpp_Open_p + $Hpp_Rec_p + $Hpp_Isu_p;

                        // Totals
                        $gt_qty_open += $Open_p;
                        $gt_qty_rec  += $Rec_p;
                        $gt_qty_isu  += $Isu_p;
                        $gt_qty_end  += $Qty_End;

                        $gt_hpp_open += $Hpp_Open_p;
                        $gt_hpp_rec  += $Hpp_Rec_p;
                        $gt_hpp_isu  += $Hpp_Isu_p;
                        $gt_hpp_end  += $Hpp_End;

                        //perbandingan
                        if ($Open_p == 0 && $Rec_p == 0 && $Isu_p == 0 && $Qty_End == 0) {
                            $Lanjut = false;
                        } else {
                            $Lanjut = true;
                        }

                        if ($Lanjut) {
                    ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['IdBarang']; ?></td>
                                <td><?= $row['NmMsMerek']; ?></td>
                                <td><?= $row['NmBarang']; ?></td>
                                <td><?= $row['NmMsItemSat']; ?></td>
                                <td class="text-right"><?= fmtQty4($Open_p); ?></td>
                                <td class="text-right"><?= fmtQty2($Hpp_Open_p); ?></td>
                                <td class="text-right"><?= fmtQty4($Rec_p); ?></td>
                                <td class="text-right"><?= fmtQty2($Hpp_Rec_p); ?></td>
                                <td class="text-right"><?= fmtQty4($Isu_p); ?></td>
                                <td class="text-right"><?= fmtQty2($Hpp_Isu_p); ?></td>
                                <td class="text-right"><?= fmtQty4($Qty_End); ?></td>
                                <td class="text-right"><?= fmtQty2($Hpp_End); ?></td>
                            </tr>
                    <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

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
                scrollY: '500px',
                scrollCollapse: true,
                fixedHeader: true
            });

            $("#loaderIcon-Broker").hide();
        });
    </script>
    -->

    <script>
        $(function() {
            $("#exampleTablePeriodik").DataTable({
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
            }).buttons().container().appendTo('#exampleTablePeriodik_wrapper .col-md-6:eq(0)');

            $("#loaderIcon-Broker").hide();
        });
    </script>


<?php
}
