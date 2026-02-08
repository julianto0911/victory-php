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


$NilaiValidasiOpen = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasiOpen']));

if ($NilaiValidasiOpen == 1) {
    // QUERY GABUNGAN
    $q1 = mysqli_query($koneksi, "
                                        SELECT
                                            t.IdTaxHd,
                                            t.NoFaktur,
                                            t.TglFaktur,
                                            t.IdTax,
                                            t.NoReferensi,
                                            t.NoDoc,
                                            t.Amount,
                                            t.KeluarMasuk,
                                            t.Dpp,
                                            t.TaxAllocate,
                                            t.StatusTaxHd,

                                            COALESCE(po.IdSupplier, mb.IdSupplier, sps.IdSupplier, spu.IdMandor, sba.IdSupplier, ssa.IdSupplier, sma.IdSupplier) AS IdSupplier_General,
                                            COALESCE(ms_po.NmSupplier, ms_mb.NmSupplier, ms_sps.NmSupplier, ms_mandor.NmMandor, ms_sba.NmSupplier, ms_ssa.NmSupplier, ms_sma.NmSupplier) AS NmSupplier_General,
                                            COALESCE(ms_po.Npwp, ms_mb.Npwp, ms_sps.Npwp, ms_mandor.NoIdPengenal, ms_sba.Npwp, ms_ssa.Npwp, ms_sma.Npwp) AS Npwp_General,
                                            COALESCE(pr_po.IdProject, pr_mb.IdProject, pr_sps.IdProject, pr_spu.IdProject, pr_sba.IdProject, pr_ssa.IdProject, pr_sma.IdProject) AS IdProject_General,
                                            COALESCE(pr_po.NmProject, pr_mb.NmProject, pr_sps.NmProject, pr_spu.NmProject, pr_sba.NmProject, pr_ssa.NmProject, pr_sma.NmProject) AS NmProject_General

                                        FROM tr_tax_hd t
                                        JOIN ms_tax tax ON t.IdTax = tax.IdTax

                                        LEFT JOIN tr_po_hd po 
                                            ON t.NoReferensi = po.IdPoHd
                                        LEFT JOIN ms_supplier ms_po ON po.IdSupplier = ms_po.IdSupplier
                                        LEFT JOIN tr_project pr_po ON po.IdProject = pr_po.IdProject

                                        LEFT JOIN tr_manualbill mb 
                                            ON t.NoReferensi = mb.IdMvb
                                        LEFT JOIN ms_supplier ms_mb ON mb.IdSupplier = ms_mb.IdSupplier
                                        LEFT JOIN tr_project pr_mb ON mb.IdProject = pr_mb.IdProject

                                        LEFT JOIN tr_spk_subkon_hd sps 
                                            ON t.NoReferensi = sps.IdSpkSubkonHd
                                        LEFT JOIN ms_supplier ms_sps ON sps.IdSupplier = ms_sps.IdSupplier
                                        LEFT JOIN tr_project pr_sps ON sps.IdProject = pr_sps.IdProject

                                        LEFT JOIN tr_spk_upah_hd spu 
                                            ON t.NoReferensi = spu.IdSpkUpahHd
                                        LEFT JOIN ms_mandor ms_mandor ON spu.IdMandor = ms_mandor.IdMandor
                                        LEFT JOIN tr_project pr_spu ON spu.IdProject = pr_spu.IdProject

                                        LEFT JOIN tr_spk_alatbeli_hd sba 
                                            ON t.NoReferensi = sba.IdSpkAlatbeliHd
                                        LEFT JOIN ms_supplier ms_sba ON sba.IdSupplier = ms_sba.IdSupplier
                                        LEFT JOIN tr_project pr_sba ON sba.IdProject = pr_sba.IdProject

                                        LEFT JOIN tr_spk_finalsewaalat_hd ssa 
                                            ON t.NoReferensi = ssa.IdSpkSewaHd
                                        LEFT JOIN ms_supplier ms_ssa ON ssa.IdSupplier = ms_ssa.IdSupplier
                                        LEFT JOIN tr_project pr_ssa ON ssa.IdProject = pr_ssa.IdProject

                                        LEFT JOIN tr_spk_maintainalat_hd sma 
                                            ON t.NoReferensi = sma.IdSpkMainAlatHd
                                        LEFT JOIN ms_supplier ms_sma ON sma.IdSupplier = ms_sma.IdSupplier
                                        LEFT JOIN tr_project pr_sma ON sma.IdProject = pr_sma.IdProject

                                        WHERE t.NoReferensi NOT LIKE 'VUK/INV/%'
                                        AND tax.NmTax = 'PPN'
                                        AND t.TglFaktur >= '2024-10-01'
                                        AND t.StatusTaxHd = 'a'
                                        ORDER BY t.IdTaxHd DESC
                                    ");

?>

    <div class="table-responsive">
        <table class="table table-sm table-hover" style="width: 100%;" id="TableVatInId">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Reference</th>
                    <th>Vendor</th>
                    <th>Npwp</th>
                    <th>Commercial Inv</th>
                    <th>Project</th>
                    <th>Tax Inv No</th>
                    <th>Tax Inv Date</th>
                    <th class="text-right">DPP</th>
                    <th class="text-right">PPN</th>
                    <th class="text-right">%</th>
                    <th>Allocate</th>
                    <th>Status</th>
                    <th class="text-right"></th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row = mysqli_fetch_assoc($q1)) {
                    $PersenPpn = ($row['Dpp'] > 0) ? ($row['Amount'] / $row['Dpp']) * 100 : 0;

                    if ($row['StatusTaxHd'] == 'a') {
                        $StatusTaxKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                    } elseif ($row['StatusTaxHd'] == 'b') {
                        $StatusTaxKata = '<i class="fa-solid fa-lock text-warning"></i> Allocated';
                    }

                    $TypeNoRef = substr($row['NoReferensi'], 4, 3);
                ?>
                    <tr>
                        <td><?php echo $row['IdTaxHd']; ?></td>
                        <td><?php echo $row['NoReferensi']; ?></td>
                        <td><?php echo $row['IdSupplier_General'] . ' - ' . $row['NmSupplier_General']; ?></td>
                        <td><?php echo $row['Npwp_General']; ?></td>
                        <td><?php echo $row['NoDoc']; ?></td>
                        <td><?php echo $row['IdProject_General'] . ' - ' . $row['NmProject_General']; ?></td>
                        <td><?php echo $row['NoFaktur']; ?></td>
                        <td>
                            <quote hidden><?php echo $row['TglFaktur']; ?></quote>
                            <?php echo datetoindo($row['TglFaktur']); ?>
                        </td>
                        <td class="text-right"><?php echo number_format($row['Dpp'], 2); ?></td>
                        <td class="text-right"><?php echo number_format($row['Amount'], 2); ?></td>
                        <td class="text-right"><?php echo number_format($PersenPpn); ?></td>
                        <td><?php echo $row['TaxAllocate']; ?></td>
                        <td><?php echo $StatusTaxKata; ?></td>
                        <td>
                            <?php
                            if (in_array('120_y', $ValidasiInput)) {
                                $params = '';
                                switch ($TypeNoRef) {
                                    case 'MPO':
                                        $params = "media?page=J201&" . ("detail_1={$row['IdProject_General']}&detail_2={$row['NoReferensi']}&detail_3=Tax&detail_4=0&detail_5=2");
                                        break;
                                    case 'MVB':
                                        $params = "media?page=d241&" . ("detail_1=2&detail_2={$row['NoReferensi']}&detail_3=Tax");
                                        break;
                                    case 'SPS':
                                        $params = "media?page=s301&" . ("detail_1={$row['IdProject_General']}&detail_2={$row['NoReferensi']}&detail_3=Tax&detail_4=0&detail_5=2");
                                        break;
                                    case 'SPU':
                                        $params = "media?page=c268&" . ("detail_1={$row['IdProject_General']}&detail_2={$row['NoReferensi']}&detail_3=Tax&detail_4=0&detail_5=2");
                                        break;
                                    case 'SBA':
                                        $params = "media?page=c297&" . ("detail_1={$row['NoReferensi']}&detail_2={$row['IdProject_General']}&detail_3=Tax&detail_4=0&detail_5=2");
                                        break;
                                    case 'SSA':
                                        $params = "media?page=C287&" . ("detail_1={$row['NoReferensi']}&detail_2={$row['IdProject_General']}&detail_3=Tax&detail_4=0&detail_5=2");
                                        break;
                                    case 'SMA':
                                        $params = "media?page=c293&" . ("detail_1={$row['NoReferensi']}&detail_2={$row['IdProject_General']}&detail_3=Tax&detail_4=0&detail_5=2");
                                        break;
                                }
                                if ($params) {
                                    echo '<a href="' . $params . '" class="btn btn-outline-danger btn-xs" target="_new"><i class="fa-solid fa-paper-plane"></i></a>';
                                }
                            }
                            ?>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        $(function() {
            $('#TableVatInId').DataTable({
                paging: false,
                lengthChange: true,
                searching: true,
                ordering: true,
                info: true,
                autoWidth: false,
                responsive: true,
                pageLength: 10,
                order: [
                    [0, "desc"]
                ],
                language: {
                    decimal: ",",
                    thousands: "."
                },
                buttons: ["copy", "csv", "excel", "pdf", "print"]
            }).buttons().container().appendTo('#TableVatInId_wrapper .col-md-6:eq(0)');
        });
    </script>

<?php
}
?>