<?php
ini_set('session.cookie_lifetime', 0);
session_start();
date_default_timezone_set('Asia/Jakarta');

?>

<link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/4.3.0/css/fixedColumns.dataTables.min.css">
<script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>

<style>
    /* TEMA UTAMA TABEL */
    .table {
        background-color: #343a40;
        color: #ffffff;
    }

    .table thead th {
        background-color: #23272b !important;
        color: #ffffff !important;
        border-color: #454d55 !important;
    }

    .table tbody td {
        background-color: #343a40 !important;
        color: #ffffff !important;
        border-color: #454d55 !important;
    }

    .table tbody tr:hover td {
        background-color: #3e444a !important;
    }

    /* FIXED COLUMNS KIRI - Pertahankan tema gelap */
    div.DTFC_LeftWrapper table {
        background-color: #23272b !important;
    }

    div.DTFC_LeftWrapper table thead th,
    div.DTFC_LeftWrapper table tbody td {
        background-color: #23272b !important;
        color: #ffffff !important;
        border-color: #454d55 !important;
    }

    div.DTFC_LeftWrapper table tbody tr:hover td {
        background-color: #2e3338 !important;
    }

    div.DTFC_LeftWrapper {
        background-color: #23272b !important;
        box-shadow: 2px 0 5px rgba(0, 0, 0, 0.3);
    }

    /* SCROLL AREA */
    .dataTables_scrollBody {
        background-color: #343a40 !important;
    }

    /* TEKS DAN ALIGNMENT */
    .text-right {
        text-align: right !important;
    }

    .text-center {
        text-align: center !important;
    }

    /* HEADER PROJECT - Tambahkan contrast */
    th.text-center {
        background-color: #1a1d20 !important;
    }

    /* Custom width for specific columns */
    #StockTableid th:nth-child(n+5),
    #StockTableid td:nth-child(n+5) {
        width: 500px;
        /* Adjust as needed */
        min-width: 100px;
    }
</style>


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

// Ambil tanggal filter
$TglFilter = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['c_TglFilter'])));
$IdProjectFilter = mysqli_real_escape_string($koneksi, trim($_POST['c_IdProjectFilter_Form']));
$IdOwnerFilter = mysqli_real_escape_string($koneksi, trim($_POST['c_IdOwnerFilter_Form']));



if ($TglFilter != '--') {

    // Ambil daftar project
    $projectList = [];
    $qProject = mysqli_query($koneksi, "SELECT IdProject, NmProject
                                        FROM tr_project
                                        WHERE 
                                            IdProject IS NOT NULL AND 
                                            StatusProject = 'a' AND 
                                            IdProject != '14' AND
                                            IdProject like '$IdProjectFilter'
                                    ");
    while ($row = mysqli_fetch_assoc($qProject)) {
        $projectList[] = $row;
    }

    // Ambil list barang yang qty > 0 hingga tanggal filter
    $qBarang = mysqli_query($koneksi, "SELECT 
                                            sc.IdBarang,
                                            mb.NmBarang,
                                            mm.NmMsMerek
                                        FROM 
                                            rpt_stockcard sc
                                            JOIN ms_inventory_barang mb ON sc.IdBarang = mb.IdBarang
                                            JOIN ms_inventory_merek mm ON mb.IdMsMerek = mm.IdMsMerek
                                        WHERE 
                                            sc.TglRecord <= '$TglFilter' AND
                                            sc.IdProject like '$IdProjectFilter' AND
                                            sc.IdOwner  like '$IdOwnerFilter'
                                        GROUP BY 
                                            sc.IdBarang
                                        HAVING 
                                            SUM(sc.Qty) > 0
                                ");

    // Ambil semua qty dan hpp dalam satu query, group by Barang & Project
    $stockMap = [];
    $qStock = mysqli_query($koneksi, "SELECT 
                                        IdBarang,
                                        IdProject,
                                        SUM(Qty) AS TotalQty,
                                        SUM(Qty * Hpp) AS TotalHpp
                                    FROM 
                                        rpt_stockcard
                                    WHERE 
                                        TglRecord <= '$TglFilter' AND
                                        IdProject like '$IdProjectFilter' AND
                                        IdOwner  like '$IdOwnerFilter'
                                    GROUP BY 
                                        IdBarang, IdProject
                                ");
    while ($row = mysqli_fetch_assoc($qStock)) {
        $stockMap[$row['IdBarang']][$row['IdProject']] = [
            'TotalQty' => $row['TotalQty'],
            'TotalHpp' => $row['TotalHpp']
        ];
    }
?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover text-nowrap table-bordered" style="width: 100%;" id="StockTableid">
                    <thead>
                        <tr>
                            <th rowspan="2" class="align-middle">No</th>
                            <th rowspan="2" class="align-middle">Item Code</th>
                            <th rowspan="2" class="align-middle">Brand</th>
                            <th rowspan="2" class="align-middle">Item Name</th>
                            <?php foreach ($projectList as $project): ?>
                                <th colspan="2" class="text-center"><?= $project['IdProject'] ?> - <?= ucwords($project['NmProject']) ?></th>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <?php foreach ($projectList as $project): ?>
                                <th class="text-right">On Hand</th>
                                <th class="text-right">Cogs</th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $GrandTotalQty = [];
                        $GrandTotalHpp = [];
                        $TotalSeluruhHpp = 0;
                        $no = 1;

                        while ($barang = mysqli_fetch_assoc($qBarang)): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $barang['IdBarang'] ?></td>
                                <td><?= $barang['NmMsMerek'] ?></td>
                                <td><?= $barang['NmBarang'] ?></td>
                                <?php foreach ($projectList as $project):
                                    $qty = $stockMap[$barang['IdBarang']][$project['IdProject']]['TotalQty'] ?? 0;
                                    $hpp = $stockMap[$barang['IdBarang']][$project['IdProject']]['TotalHpp'] ?? 0;

                                    $GrandTotalQty[$project['IdProject']] = ($GrandTotalQty[$project['IdProject']] ?? 0) + $qty;
                                    $GrandTotalHpp[$project['IdProject']] = ($GrandTotalHpp[$project['IdProject']] ?? 0) + $hpp;
                                    $TotalSeluruhHpp += $hpp;
                                ?>
                                    <td class="text-right"><?= number_format($qty, 2) ?></td>
                                    <td class="text-right"><?= number_format($hpp, 2) ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endwhile; ?>

                        <!-- TOTAL -->
                        <tr class="text-bold">
                            <th class="bg-primary"></th>
                            <td>TOTAL</td>
                            <th class="bg-primary"></th>
                            <td><?= number_format($TotalSeluruhHpp, 2) ?></td>
                            <?php foreach ($projectList as $project): ?>
                                <td class="text-right"><?= number_format($GrandTotalQty[$project['IdProject']] ?? 0, 2) ?></td>
                                <td class="text-right"><?= number_format($GrandTotalHpp[$project['IdProject']] ?? 0, 2) ?></td>
                            <?php endforeach; ?>
                        </tr>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!--
    <script>
        $(function() {
            $('#StockTableid').DataTable({
                scrollX: true,
                scrollY: "600px", // tambahkan tinggi agar header bisa freeze saat scroll vertikal
                scrollCollapse: true,
                fixedColumns: {
                    leftColumns: 4
                },
                fixedHeader: {
                    header: true
                },
                paging: false,
                lengthChange: false,
                searching: true,
                ordering: false,
                info: true,
                autoWidth: false,
                responsive: false,
                order: [1, "asc"],
                dom: 'Bfrtip',
                buttons: ["copy", "csv", "excel", "pdf", "print"]
            });

            $("#loaderIcon-Broker").hide();
        });
    </script>
    -->

    <script>
        $(function() {
            var table = $('#StockTableid').DataTable({
                scrollX: true,
                scrollY: "600px",
                scrollCollapse: true,
                fixedColumns: {
                    leftColumns: 4
                },
                fixedHeader: {
                    header: true
                },
                paging: false,
                lengthChange: false,
                searching: true,
                ordering: false,
                info: true,
                autoWidth: false,
                responsive: false,
                order: [1, "asc"],
                dom: '<"top d-flex justify-content-between align-items-center mb-2"Bf>rtip',
                buttons: [{
                        extend: 'copy',
                        className: 'btn btn-secondary btn-xs mr-1'
                    },
                    {
                        extend: 'csv',
                        className: 'btn btn-secondary btn-xs mr-1'
                    },
                    {
                        extend: 'excel',
                        className: 'btn btn-secondary btn-xs mr-1'
                    },
                    {
                        extend: 'pdf',
                        className: 'btn btn-secondary btn-xs mr-1'
                    },
                    {
                        extend: 'print',
                        className: 'btn btn-secondary btn-xs mr-1'
                    }
                ]

            });

            $("#loaderIcon-Broker").hide();
        });
    </script>

<?php }

?>