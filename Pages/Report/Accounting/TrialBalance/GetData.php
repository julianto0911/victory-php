<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


// Ambil session
$UserId            = $_SESSION['UserId'];
$UserName          = $_SESSION['UserName'];
$IdUserLevel       = $_SESSION['IdUserLevel'];
$IdSysUserLoc      = $_SESSION['IdSysUserLoc'];
$IdMenu            = $_SESSION['IdMenu'];
$ValidasiAccess    = $_SESSION['ValidasiAccess'];
$ValidasiInput     = $_SESSION['ValidasiInput'];
$ValidasiPost      = $_SESSION['ValidasiPost'];
$ValidasiApprove   = $_SESSION['ValidasiApprove'];
$IdProjectAccess   = $_SESSION['IdProjectAccess'];
$MyIdDivision      = $_SESSION['MyIdDivision'];
$MyIdJabatan       = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');

// Ambil filter tanggal
$TglAwalFilterCek  = mysqli_real_escape_string($koneksi, trim($_POST['c_TglAwalFilter']));
$Pecah1            = explode("-", $TglAwalFilterCek);
$TglAwalFilter     = $Pecah1[1] . '-' . $Pecah1[0];

$TglAkhirFilterCek = mysqli_real_escape_string($koneksi, trim($_POST['c_TglAkhirFilter']));
$Pecah2            = explode("-", $TglAkhirFilterCek);
$TglAkhirFilter    = $Pecah2[1] . '-' . $Pecah2[0];

$TglAwal           = $TglAwalFilter . '-01';
$TglAkhir          = date('Y-m-t', strtotime("$TglAkhirFilter-01"));

if ($TglAwalFilterCek != '' && $TglAkhirFilterCek != '') {
?>

<script>
    $("#loaderIcon-Broker").show();
</script>

<div id="ResultId">
    <div class="card">
        <div class="card-body">
            <table class="table table-sm table-hover" style="width: 100%;" id="TrialTableid">
                <thead>
                    <tr>
                        <th></th>
                        <th>COA <br>Account</th>
                        <th>COA <br>Description</th>
                        <th class="text-right">Balance As Of <br><?php echo DateToIndo($TglAwal); ?></th>
                        <th class="text-right">Activity <br> Debit </th>
                        <th class="text-right">Activity <br> Credit </th>
                        <th class="text-right">Balance As Of <br><?php echo DateToIndo($TglAkhir); ?></th>
                    </tr>
                </thead>
                <tbody>
                <?php
                // Query tunggal untuk ambil semua saldo & aktivitas
                $sql = "
                        SELECT 
                            c.KdCoaDetail,
                            c.NmCoaDetail,
                            -- Saldo awal Debit
                            SUM(CASE WHEN h.TglGlHd < '$TglAwal' AND d.Posisi = 'D' THEN d.NilaiDt ELSE 0 END) AS SA_Debit,
                            -- Saldo awal Credit
                            SUM(CASE WHEN h.TglGlHd < '$TglAwal' AND d.Posisi = 'C' THEN d.NilaiDt ELSE 0 END) AS SA_Credit,
                            -- Aktivitas Debit
                            SUM(CASE WHEN h.TglGlHd >= '$TglAwal' AND h.TglGlHd <= '$TglAkhir' AND d.Posisi = 'D' THEN d.NilaiDt ELSE 0 END) AS Activity_Debit,
                            -- Aktivitas Credit
                            SUM(CASE WHEN h.TglGlHd >= '$TglAwal' AND h.TglGlHd <= '$TglAkhir' AND d.Posisi = 'C' THEN d.NilaiDt ELSE 0 END) AS Activity_Credit
                        FROM mscoa4_detail c
                        LEFT JOIN tr_gl_dt d ON c.KdCoaDetail = d.KdCoaDetail
                        LEFT JOIN tr_gl_hd h 
                            ON d.IdGlHd = h.IdGLHd 
                            AND h.StatusGlHd = 'c'
                        WHERE c.StatusCoaDetail = 'y'
                        GROUP BY c.KdCoaDetail, c.NmCoaDetail
                        ORDER BY c.KdCoaDetail
                    ";

                
                $result = mysqli_query($koneksi, $sql);

                $No = 1;
                $Gt_TotalSa = $Gt_SumActivityDebt = $Gt_SumActivityCredit = $Gt_LastBalance = 0;

                while ($row = mysqli_fetch_assoc($result)) {
                    $Total_SA        = $row['SA_Debit'] - $row['SA_Credit'];
                    $SumActivityDebt = $row['Activity_Debit'];
                    $SumActivityCredit = $row['Activity_Credit'];
                    $ClosingBalance  = ($SumActivityDebt - $SumActivityCredit) + $Total_SA;

                    $Gt_TotalSa         += $Total_SA;
                    $Gt_SumActivityDebt  += $SumActivityDebt;
                    $Gt_SumActivityCredit += $SumActivityCredit;
                    $Gt_LastBalance      += $ClosingBalance;

                    echo "<tr>
                        <td>{$No}</td>
                        <td>{$row['KdCoaDetail']}</td>
                        <td>{$row['NmCoaDetail']}</td>
                        <td class='text-right'>" . number_format($Total_SA, 2) . "</td>
                        <td class='text-right'>" . number_format($SumActivityDebt,2) . "</td>
                        <td class='text-right'>" . number_format($SumActivityCredit, 2) . "</td>
                        <td class='text-right'>" . number_format($ClosingBalance, 2) . "</td>
                    </tr>";
                    $No++;
                }
                ?>
                </tbody>
                <tbody>
                    <tr>
                        <th></th>
                        <th></th>
                        <th>Totals</th>
                        <th class="text-right"><?php echo number_format($Gt_TotalSa, 2); ?></th>
                        <th class="text-right"><?php echo number_format($Gt_SumActivityDebt, 2); ?></th>
                        <th class="text-right"><?php echo number_format($Gt_SumActivityCredit, 2); ?></th>
                        <th class="text-right"><?php echo number_format($Gt_LastBalance, 2); ?></th>
                    </tr>
                </tbody>
            </table>

            <!--
            <script>
                $(function() {
                    
                    $('#TrialTableid').DataTable({
                        "paging": false,
                        "lengthChange": true,
                        "searching": true,
                        "ordering": true,
                        "info": false,
                        "autoWidth": true,
                        "responsive": true,
                        "order": [1, "asc"],
                        "buttons": ["copy", "csv", "excel", "pdf", "print"]
                    }).buttons().container().appendTo('#TrialTableid_wrapper .col-md-6:eq(0)');

                    $("#loaderIcon-Broker").hide();
                });
            </script>
            -->
            
            <script>
                $('#TrialTableid').DataTable({
                    "paging": false,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": false,
                    "autoWidth": true,
                    "responsive": true,
                    "order": [1, "asc"],
                    "language": {
                        "decimal": ",",
                        "thousands": "."
                    },
                    dom: 'Bfrtip',
                    buttons: [
                        {
                            extend: 'excelHtml5',
                            text: 'Excel',
                            title: 'Trial Balance',   // judul file / sheet
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'pdfHtml5',
                            text: 'PDF',
                            title: 'Trial Balance',   // judul file / sheet
                            exportOptions: {
                                columns: ':visible'
                            },
                            customize: function (doc) {
                                // Set rata kanan untuk semua isi tabel di PDF
                                var objLayout = {};
                                objLayout['hLineWidth'] = function(i) { return 0.5; };
                                objLayout['vLineWidth'] = function(i) { return 0.5; };
                                objLayout['hLineColor'] = function(i) { return '#aaa'; };
                                objLayout['vLineColor'] = function(i) { return '#aaa'; };
                                objLayout['paddingLeft'] = function(i) { return 4; };
                                objLayout['paddingRight'] = function(i) { return 4; };
                                doc.content[1].layout = objLayout;
                
                                // Biar angka kolom tetap rata kanan
                                var rowCount = doc.content[1].table.body.length;
                                for (var i = 1; i < rowCount; i++) {
                                    // mulai dari kolom ke-3 (saldo dll) sampai akhir → rata kanan
                                    for (var j = 3; j < doc.content[1].table.body[i].length; j++) {
                                        doc.content[1].table.body[i][j].alignment = 'right';
                                    }
                                }
                                // Header juga rata kanan di kolom angka
                                for (var j = 3; j < doc.content[1].table.body[0].length; j++) {
                                    doc.content[1].table.body[0][j].alignment = 'right';
                                }
                            }
                        },
                        {
                            extend: 'print',
                            text: 'Print',
                            title: 'Trial Balance',   // judul file / sheet
                            exportOptions: {
                                columns: ':visible'
                            },
                            customize: function (win) {
                                $(win.document.body).find('table')
                                    .addClass('compact')
                                    .css('font-size', '12px');
                                // Set semua kolom angka jadi rata kanan
                                $(win.document.body).find('table td:nth-child(n+4), table th:nth-child(n+4)')
                                    .css('text-align', 'right');
                            }
                        }
                    ]
                });

                
                $("#loaderIcon-Broker").hide();
            </script>
        </div>
    </div>
</div>
<?php
}
?>
