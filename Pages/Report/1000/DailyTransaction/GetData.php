<?php
ini_set('session.cookie_lifetime', 0);
session_start();
date_default_timezone_set('Asia/Jakarta');

?>


<link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/4.3.0/css/fixedColumns.dataTables.min.css">
<script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>

<!--
<link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-fixedcolumns/css/fixedColumns.dataTables.min.css">
<script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/datatables-fixedcolumns/js/dataTables.fixedColumns.min.js"></script>
-->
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
include('../../../../Function/DateTigaDigit.php');

// Ambil tanggal filter
$TglFilterAwal = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['c_TglFilterAwal'])));
$TglFilterAkhir = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['c_TglFilterAkhir'])));
$IdProjectFilter = mysqli_real_escape_string($koneksi, trim($_POST['c_IdProjectFilter']));

if ($TglFilterAwal != '--' && $TglFilterAkhir != '--' && $IdProjectFilter) {

    // Ambil daftar project
    $projectList = [];
    $qProject = mysqli_query($koneksi, "
        SELECT IdProject, NmProject
        FROM tr_project
        WHERE 
            IdProject IS NOT NULL 
            AND StatusProject = 'a' 
            AND IdProject != '14' 
            AND IdProject LIKE '$IdProjectFilter'
    ");
    while ($row = mysqli_fetch_assoc($qProject)) {
        $projectList[] = $row;
    }

    // Ambil data stock
    $stockMap = [];
    $qStock = mysqli_query($koneksi, "
        SELECT 
            IdPrelimTgl,
            TglDoc,
            IdProject,
            TotalRupiahPengajuan AS TotalDaily,
            StatusTrPrelim AS StatusDaily,
            IdTaskHd AS IdTaskHdDetailKalender
        FROM tr_prelim
        WHERE 
            TglDoc BETWEEN '$TglFilterAwal' AND '$TglFilterAkhir'
            AND IdProject LIKE '$IdProjectFilter'
        GROUP BY TglDoc, IdProject
        ORDER BY TglDoc ASC
    ");
    while ($row = mysqli_fetch_assoc($qStock)) {
        $stockMap[$row['TglDoc']][$row['IdProject']] = [
            'TotalDaily'  => $row['TotalDaily'],
            'StatusDaily' => $row['StatusDaily'],
            'IdPrelimTgl' => $row['IdPrelimTgl'],
            'IdTaskHdDetailKalender' => $row['IdTaskHdDetailKalender']
        ];
    }

    // Ambil semua tanggal unik
    $allDates = array_keys($stockMap);
    sort($allDates);
?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover text-nowrap table-bordered" style="width: 100%;" id="StockTableid">
                    <thead>
                        <tr>
                            <th rowspan="2" class="align-middle">No</th>
                            <th rowspan="2" class="align-middle">Date</th>
                            <?php foreach ($projectList as $project): ?>
                                <th colspan="4" class="text-center"><?= $project['IdProject'] ?> - <?= ucwords($project['NmProject']) ?></th>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <?php foreach ($projectList as $project): ?>
                                <th class="text-right">Amount</th>
                                <th class="text-center">Status</th>
                                <th class="text-center" style="width:100px">Detail</th>
                                <th class="text-center">Voucher</th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $GrandTotalHpp = [];
                        $TotalSeluruhHpp = 0;

                        foreach ($allDates as $tgl) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . DateToIndo($tgl) . "</td>";

                            foreach ($projectList as $project) {
                                $idP = $project['IdProject'];
                                $amount = isset($stockMap[$tgl][$idP]['TotalDaily']) ? $stockMap[$tgl][$idP]['TotalDaily'] : 0;
                                $status = isset($stockMap[$tgl][$idP]['StatusDaily']) ? $stockMap[$tgl][$idP]['StatusDaily'] : '-';

                                // Status mapping
                                $statusMap = [
                                    'a' => '<i class="fa-solid fa-lock-open text-success"></i> Open',
                                    'b' => '<i class="fa-solid fa-lock text-success"></i> Menunggu Approval PM',
                                    'c' => '<i class="fa-solid fa-lock-open text-success"></i>  Menunggu Approval OD',
                                    'd' => '<i class="fa-solid fa-lock-open text-warning"></i>   Menunggu Validasi Finance',
                                    'e' => '<i class="fa-solid fa-lock text-warning"></i>     Menunggu Posting Finance Mgr',
                                    'f' => '<i class="fa-solid fa-lock text-success"></i>      Menunggu Reimburse',
                                    'g' => '<i class="fa-solid fa-lock text-warning"></i>       Dalam proses reimburse',
                                    'h' => '<i class="fa-solid fa-lock text-danger"></i>        Completed',
                                    'w' => '<i class="fa-solid fa-ban text-danger"></i>         Expired'
                                ];
                                $status_Kata = isset($statusMap[$status]) ? $statusMap[$status] : '';

                                $idPrelimTgl = isset($stockMap[$tgl][$idP]['IdPrelimTgl']) ? $stockMap[$tgl][$idP]['IdPrelimTgl'] : '';
                                $idTaskHdDetailKalender = isset($stockMap[$tgl][$idP]['IdTaskHdDetailKalender']) ? $stockMap[$tgl][$idP]['IdTaskHdDetailKalender'] : '';

                                $a = (
                                    'detail_1=' . $idP .
                                        '&detail_2=' . $tgl .
                                        '&detail_3=' . $idPrelimTgl .
                                        '&detail_4=0' .
                                        '&detail_5=' . $idTaskHdDetailKalender
                                );
                                $LinkDetail = "<a href='media?page=c234&$a' class='' target='_new'>Detail</a>";

                                // Default voucher kosong
                                $DetailVoucher = '-';

                                // Voucher hanya untuk status tertentu
                                if (in_array($status, ['f', 'g', 'h'])) {
                                    $IdPrelimFilter = 'IdPrelimTgl/' . $idPrelimTgl;
                                    $q23 = mysqli_query($koneksi, "
                                                            SELECT IdVoucherHd
                                                            FROM tr_finance_invtagihan
                                                            WHERE IdTransaksi = '$IdPrelimFilter' AND StatusFinInvTag != 'v'
                                                        ");
                                    if ($data_q23 = mysqli_fetch_assoc($q23)) {
                                        $IdVoucherHd = $data_q23['IdVoucherHd'];
                                        $a1 = ('detail_1=' . $IdVoucherHd . '&detail_2=3');
                                        $DetailVoucher = "<a class='' href='Pages/Finance/Report/PrintVoucher.php?$a1' target='_new'>$IdVoucherHd</a>";
                                    }
                                }

                                // Hitung total per project
                                if (!isset($GrandTotalHpp[$idP])) {
                                    $GrandTotalHpp[$idP] = 0;
                                }
                                $GrandTotalHpp[$idP] += $amount;
                                $TotalSeluruhHpp += $amount;

                                echo "<td class='text-right'>" . number_format($amount, 2) . "</td>";
                                echo "<td class='text-center'>{$status_Kata}</td>";
                                echo "<td class='text-center'>{$LinkDetail}</td>";
                                echo "<td class='text-center'>{$DetailVoucher}</td>";
                            }
                            echo "</tr>";
                        }
                        ?>
                        <tr class="text-bold">
                            <td></td>
                            <td>TOTAL</td>
                            <?php foreach ($projectList as $project): ?>
                                <td class="text-right"><?= number_format($GrandTotalHpp[$project['IdProject']], 2) ?></td>
                                <td class="text-center">-</td>
                                <td class="text-center">-</td>
                                <td class="text-center">-</td>
                            <?php endforeach; ?>
                        </tr>
                    </tbody>
                </table>

                <script>
                    $(function() {
                        $('#StockTableid').DataTable({
                            scrollX: true,
                            scrollY: "600px",
                            scrollCollapse: true,
                            fixedColumns: {
                                leftColumns: 2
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
            </div>
        </div>
    </div>
<?php
} // end if filter
?>