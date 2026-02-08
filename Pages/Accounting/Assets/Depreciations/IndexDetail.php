<?php
session_start();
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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DateTigaDigit.php');

date_default_timezone_set('Asia/Jakarta');


$IdAssetKat = $_POST['IdAssetKat'] ?? [];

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



    .table tfoot th,
    .table tfoot td {
        background-color: #1f2327 !important;
        /* beda dengan thead/tbody */
        color: #ffffff !important;
        font-weight: bold;
        border-top: 2px solid #666 !important;
    }
</style>
<?php


if (!empty($IdAssetKat)) {
    // ubah array jadi string '1','2','3'
    $inList = "'" . implode("','", $IdAssetKat) . "'";

    // jadikan format SQL
    $sqlIn = "IN($inList)";


    //start
    // ===== fungsi bantu selisih bulan =====
    function selisihBulan($tanggalAwal, $tanggalAkhir)
    {
        $start = new DateTime($tanggalAwal);
        $end   = new DateTime($tanggalAkhir);

        $diff  = $start->diff($end);
        $bulan = ($diff->y * 12) + $diff->m;

        $lastDayOfStartMonth = date('t', strtotime($tanggalAwal));
        $dayStart = (int)date('d', strtotime($tanggalAwal));

        if ($diff->d > 0 || $dayStart == $lastDayOfStartMonth) {
            $bulan++;
        }

        // koreksi khusus
        if ($dayStart == 1 && date('m', strtotime($tanggalAwal)) == 3) {
            if ($diff->d > 0) {
                $bulan--;
            }
        }

        return $bulan;
    }

    // ===== ambil semua periode depresiasi (header dinamis) =====
    $periode_list = [];
    $qPeriode = mysqli_query($koneksi, "SELECT Periode, StatusTrHd FROM tr_asset_penyusutan_hd ORDER BY Periode");
    while ($row = mysqli_fetch_assoc($qPeriode)) {
        $periode_list[] = [
            'Periode' => $row['Periode'],
            'StatusTrHd' => $row['StatusTrHd']
        ];
    }

    //ambil semua disposal
    $qDisposal = mysqli_query($koneksi, "SELECT
                                            IdAssetProject AS IdAssetProjectDisposal,
                                            TglDisposal
                                        FROM
                                            tr_asset_disposal_hd
                                        WHERE
                                            StatusDisposalHd = 'f'
                                        ");
    while ($rowDisposal = mysqli_fetch_assoc($qDisposal)) {
        $Disposal_list[] = [
            'IdAssetProjectDisposal' => $rowDisposal['IdAssetProjectDisposal'],
            'TglDisposal' => $rowDisposal['TglDisposal']
        ];
    }


?>
    <table class="table table-hover table-sm text-nowrap" id="assetTable" style="width:100%;">
        <thead>
            <tr>
                <th>No</th>
                <th>Category</th>
                <th>Asset Code</th>
                <th>Asset Name</th>
                <th>Type</th>
                <th>Op Unit</th>
                <th class="text-right">Qty</th>
                <th>Uom</th>
                <th>Acquisition Date</th>
                <th class="text-right">Acquisition Cost</th>
                <th class="text-right">Per 12-2024</th>
                <?php foreach ($periode_list as $p) { ?>
                    <th class="text-right">
                        <?php if ($p['StatusTrHd'] == 'a') {
                            echo "<i class='fa-solid fa-square-xmark text-danger'></i> " . $p['Periode'];
                        } else {
                            echo "<i class='fa-solid fa-square-check text-success'></i> " . $p['Periode'];
                        } ?>
                    </th>
                <?php } ?>
                <th class="text-right">Total Depreciation</th>
                <th class="text-right">Book Value</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            // siapkan array total per kolom
            $total_col = [
                'AcquisitionCost' => 0,
                'AkumSa' => 0,
                'Periode' => array_fill(0, count($periode_list), 0),
                'TotalDep' => 0,
                'BookValue' => 0
            ];

            $no = 1;

            $q1 = mysqli_query($koneksi, "SELECT 
                            IdAssetKat, 
                            NmAssetKat, 
                            g.UmurEkonomis AS TahunEkonomis
                        FROM 
                            ms_asset_kategori k
                        JOIN 
                            ms_asset_group g ON g.IdMsAssetGroup=k.IdMsAssetGroup
                        WHERE 
                            k.StatusAssetKat='y' AND IdAssetKat $sqlIn
                        ");

            while ($kat = mysqli_fetch_assoc($q1)) {
                $IdAssetKat = $kat['IdAssetKat'];
                $NmAssetKat = $kat['NmAssetKat'];
                $BulanEkonomis = $kat['TahunEkonomis'] * 12;

                $q2 = mysqli_query($koneksi, "SELECT 
                                hd.IdAssetProject,
                                hd.NmAsset, 
                                hd.TanggalPerolehan, 
                                hd.Qty, 
                                hd.HargaPerolehan, hd.Klasifikasi,
                                sat.NmMsItemSat, pr.NmProject,
                                hd.StatusAssetHd
                            FROM 
                                tr_asset_project_hd hd
                                JOIN ms_item_satuan sat ON sat.IdMsItemSat=hd.IdMsItemSat
                                JOIN tr_project pr ON pr.IdProject=hd.IdProject
                            WHERE 
                                hd.IdAssetKat='$IdAssetKat' AND hd.StatusAssetHd!='v' 
                            ");
                // 
                while ($row2 = mysqli_fetch_assoc($q2)) {
                    $KlasifikasiKata = ($row2['Klasifikasi'] == 'only') ? 'Single' : 'Group';
                    $HargaPerolehan = $row2['HargaPerolehan'];
                    $IdAssetProject = $row2['IdAssetProject'];
                    $StatusAssetHd = $row2['StatusAssetHd'];

                    $TanggalPerolehan_cek = $row2['TanggalPerolehan'];
                    $timestamp = strtotime($TanggalPerolehan_cek);

                    // cek apakah ini tanggal terakhir bulan
                    if (date("d", $timestamp) == date("t", $timestamp)) {
                        // jika ya, kurangi 1 hari
                        $TanggalPerolehan = date("Y-m-d", strtotime($TanggalPerolehan_cek . " -1 day"));
                    } else {
                        // jika bukan, tetap tanggal awal
                        $TanggalPerolehan = $TanggalPerolehan_cek;
                    }

                    $TglCutOff = '2024-12-31';
                    $Tglakhir = date('Y-m-d', strtotime('+' . ($BulanEkonomis - 1) . ' month', strtotime($TanggalPerolehan)));
                    $TglAkhirUmurEkonomis = date('Y-m-t', strtotime($Tglakhir));

                    // VARIABEL UNTUK BARIS NORMAL
                    $AkumSa = 0;
                    $TotalDep = 0;
                    $BookValue = 0;

                    // VARIABEL UNTUK BARIS DISPOSAL
                    $HargaPerolehanDisposed = 0;
                    $AkumSaDisposed = 0;
                    $TotalDepDispose = 0;
                    $BookValueDispose = 0;

                    // Hitung nilai untuk baris normal
                    if ($TanggalPerolehan > $TglCutOff) {
                        $AkumSa = 0;
                    } elseif ($TglAkhirUmurEkonomis <= $TglCutOff) {
                        $AkumSa = $HargaPerolehan;
                    } else {
                        $SelisihBulanCutoff = selisihBulan($TanggalPerolehan, $TglCutOff);
                        $NilaiPenyusutanSatuanSa = $HargaPerolehan / $BulanEkonomis;
                        $AkumSa = round($NilaiPenyusutanSatuanSa * $SelisihBulanCutoff, 2);
                    }

                    // Untuk baris disposal
                    if ($StatusAssetHd == 'x') {
                        $HargaPerolehanDisposed = 0 - $HargaPerolehan;
                        $AkumSaDisposed = 0;
                    }

                    // TAMPILKAN BARIS NORMAL (NON-DISPOSAL)
                    echo "<tr>";
                    echo "<td>" . ($no++) . "</td>";
                    echo "<td>" . strtoupper($NmAssetKat) . "</td>";
                    echo "<td>{$row2['IdAssetProject']}</td>";
                    echo "<td>" . substr($row2['NmAsset'], 0, 30) . "</td>";
                    echo "<td>$KlasifikasiKata</td>";
                    echo "<td>{$row2['NmProject']}</td>";
                    echo "<td class='text-right'>" . number_format($row2['Qty']) . "</td>";
                    echo "<td>{$row2['NmMsItemSat']}</td>";
                    echo "<td>" . DateTigaDigit($TanggalPerolehan) . "</td>";
                    echo "<td class='text-right'>" . number_format($HargaPerolehan, 2) . "</td>";
                    echo "<td class='text-right'>" . number_format($AkumSa, 2) . "</td>";

                    // Hitung depresiasi per periode untuk baris normal
                    $TotalDep = $AkumSa; // Reset TotalDep untuk perhitungan baru
                    $idx = 0;
                    foreach ($periode_list as $p) {
                        $Periode = $p['Periode'];
                        $BulanPeriode = substr($Periode, 0, 2);
                        $TahunPeriode = substr($Periode, 3, 4);
                        $TglAwalPeriode = $TahunPeriode . "-" . $BulanPeriode . "-01";
                        $TglAkhirPeriode = date('Y-m-t', strtotime($TglAwalPeriode));

                        if ($TanggalPerolehan <= $TglAkhirPeriode && $TglAkhirPeriode <= $TglAkhirUmurEkonomis) {
                            $NilaiPeny = round($HargaPerolehan / $BulanEkonomis, 2);
                        } else {
                            $NilaiPeny = 0;
                        }

                        $TotalDep += $NilaiPeny;
                        echo "<td class='text-right'>" . number_format($NilaiPeny, 2) . "</td>";

                        $total_col['Periode'][$idx] += $NilaiPeny;
                        $idx++;
                    }

                    $BookValue = $HargaPerolehan - $TotalDep;
                    echo "<td class='text-right'>" . number_format($TotalDep, 2) . "</td>";
                    echo "<td class='text-right'>" . number_format($BookValue, 2) . "</td>";
                    echo "</tr>";

                    // TAMBAHKAN KE TOTAL UNTUK BARIS NORMAL
                    $total_col['AcquisitionCost'] += $HargaPerolehan;
                    $total_col['AkumSa'] += $AkumSa;
                    $total_col['TotalDep'] += $TotalDep;
                    $total_col['BookValue'] += $BookValue;




                    // TAMPILKAN BARIS DISPOSAL JIKA ADA
                    if ($StatusAssetHd == 'x') {

                        foreach ($Disposal_list as $disposalAtas) {
                            if ($disposalAtas['IdAssetProjectDisposal'] == $IdAssetProject) {
                                $TglDisposalAtas = $disposalAtas['TglDisposal'];
                            }
                        }

                        $tanda = '';
                        echo "<tr class='text-danger'>";
                        echo "  <td>" . ($no) . "</td>";
                        echo "  <td>" . strtoupper($NmAssetKat) . "</td>";
                        echo "  <td>$tanda  {$row2['IdAssetProject']}</td>";
                        echo "  <td>" . substr($row2['NmAsset'], 0, 30) . "</td>";
                        echo "  <td>$KlasifikasiKata</td>";
                        echo "  <td>{$row2['NmProject']}</td>";
                        echo "  <td class='text-right'>" . number_format($row2['Qty']) . "</td>";
                        echo "  <td>{$row2['NmMsItemSat']}</td>";
                        echo "  <td>" . DateTigaDigit($TglDisposalAtas) . "</td>";
                        echo "  <td class='text-right'>" . number_format($HargaPerolehanDisposed, 2) . "</td>";
                        echo "  <td class='text-right'>" . number_format($AkumSaDisposed, 2) . "</td>";

                        // Hitung depresiasi per periode untuk disposal
                        $idx_disposal = 0;
                        foreach ($periode_list as $p) {
                            $Periode = $p['Periode'];
                            $BulanPeriode = substr($Periode, 0, 2);
                            $TahunPeriode = substr($Periode, 3, 4);
                            $TglAwalPeriode = $TahunPeriode . "-" . $BulanPeriode . "-01";
                            $TglAkhirPeriode = date('Y-m-t', strtotime($TglAwalPeriode));

                            $NilaiPenyDisposed = 0;

                            // Cek disposal date untuk setiap periode
                            foreach ($Disposal_list as $disposal) {
                                if ($disposal['IdAssetProjectDisposal'] == $IdAssetProject) {
                                    $TglDisposal = $disposal['TglDisposal'];

                                    if ($TglAkhirPeriode >= $TglDisposal) {
                                        if ($TanggalPerolehan <= $TglAkhirPeriode && $TglAkhirPeriode <= $TglAkhirUmurEkonomis) {
                                            $NilaiPenyDisposed = 0 - round($HargaPerolehan / $BulanEkonomis, 2);
                                        }
                                    }
                                    break;
                                }
                            }

                            $TotalDepDispose += $NilaiPenyDisposed;
                            echo "<td class='text-right'>" . number_format($NilaiPenyDisposed, 2) . "</td>";

                            // TAMBAHKAN KE TOTAL (nilai negatif untuk disposal)
                            $total_col['Periode'][$idx_disposal] += $NilaiPenyDisposed;
                            $idx_disposal++;
                        }

                        $BookValueDispose = 0 - ($BookValue);
                        echo "<td class='text-right'>" . number_format($TotalDepDispose, 2) . "</td>";
                        echo "<td class='text-right'>" . number_format($BookValueDispose, 2) . "</td>";
                        echo "</tr>";

                        // TAMBAHKAN KE TOTAL UNTUK BARIS DISPOSAL
                        $total_col['AcquisitionCost'] += $HargaPerolehanDisposed;
                        $total_col['AkumSa'] += $AkumSaDisposed;
                        $total_col['TotalDep'] += $TotalDepDispose;
                        $total_col['BookValue'] += $BookValueDispose;
                    }
                }
            }
            ?>

        </tbody>


        <tfoot>
            <tr>
                <th>TOTAL</th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th class="text-right"><?= number_format($total_col['AcquisitionCost'], 2) ?></th>
                <th class="text-right"><?= number_format($total_col['AkumSa'], 2) ?></th>
                <?php foreach ($total_col['Periode'] as $val) { ?>
                    <th class="text-right"><?= number_format($val, 2) ?></th>
                <?php } ?>
                <th class="text-right"><?= number_format($total_col['TotalDep'], 2) ?></th>
                <th class="text-right"><?= number_format($total_col['BookValue'], 2) ?></th>
            </tr>
        </tfoot>







    </table>

    <script>
        $(function() {
            $('#assetTable').DataTable({
                scrollX: true,
                scrollY: "400px", // tambahkan tinggi agar header bisa freeze saat scroll vertikal
                scrollCollapse: true,
                fixedColumns: {
                    leftColumns: 10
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
                dom: '<"d-flex justify-content-between align-items-center mb-2"Bf>rtip',
                buttons: ["copy", "csv", "excel", "pdf", "print"]
            });

        });
    </script>


<?php
}
