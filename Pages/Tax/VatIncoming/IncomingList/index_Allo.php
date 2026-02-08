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


$NilaiValidasiAlo = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasiAlo']));

if ($NilaiValidasiAlo == 1) {
?>
    <div class="table-responsive">
        <table class="table table-sm table-hover" style="width: 100%;" id="TableVatInIdAllo">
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
                    <th class="text-right">DPP Full</th>
                    <th class="text-right">DPP Lain</th>
                    <th class="text-right">PPN</th>
                    <th class="text-right">%</th>
                    <th>Allocate</th>
                    <th>Status</th>
                    <th class="text-right"></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "
                            SELECT 
                                t.IdTaxHd, t.NoFaktur, t.TglFaktur, t.NoReferensi, t.NoDoc AS ComInv,
                                t.Amount AS NilaiPpn, t.KeluarMasuk, t.Dpp, t.DppNilaiLain, t.TaxAllocate,
                                t.StatusTaxHd,
                                -- Mapping status langsung di SQL
                                CASE 
                                    WHEN t.StatusTaxHd = 'a' THEN '<i class=\"fa-solid fa-lock-open text-success\"></i> Open'
                                    WHEN t.StatusTaxHd = 'b' THEN '<i class=\"fa-solid fa-lock text-warning\"></i> Allocated'
                                END AS StatusTaxKata,
                                -- Mapping KeluarMasuk
                                CASE 
                                    WHEN t.KeluarMasuk = 'i' THEN '<i class=\"fa-solid fa-bookmark text-success\"></i>'
                                    WHEN t.KeluarMasuk = 'o' THEN '<i class=\"fa-solid fa-bookmark text-danger\"></i>'
                                END AS KeluarMasukKata,
                                -- Persentase langsung dihitung
                                ROUND((t.Amount / NULLIF(t.DppNilaiLain,0)) * 100, 2) AS PersenPpn,
                                
                                -- Ambil supplier/project tergantung tipe referensi
                                COALESCE(supp.IdSupplier, mandor.IdMandor) AS IdSupplier_General,
                                COALESCE(supp.NmSupplier, mandor.NmMandor) AS NmSupplier_General,
                                COALESCE(supp.Npwp, mandor.NoIdPengenal) AS Npwp_General,
                                proj.IdProject AS IdProject_General,
                                proj.NmProject AS NmProject_General
                                
                            FROM tr_tax_hd t
                            JOIN ms_tax tx ON t.IdTax = tx.IdTax
                            LEFT JOIN tr_po_hd po 
                                ON t.NoReferensi = po.IdPoHd AND SUBSTRING(t.NoReferensi,5,3) = 'MPO'
                            LEFT JOIN tr_manualbill mvb
                                ON t.NoReferensi = mvb.IdMvb AND SUBSTRING(t.NoReferensi,5,3) = 'MVB'
                            LEFT JOIN tr_spk_subkon_hd sps
                                ON t.NoReferensi = sps.IdSpkSubkonHd AND SUBSTRING(t.NoReferensi,5,3) = 'SPS'
                            LEFT JOIN tr_spk_upah_hd spu
                                ON t.NoReferensi = spu.IdSpkUpahHd AND SUBSTRING(t.NoReferensi,5,3) = 'SPU'
                            LEFT JOIN tr_spk_alatbeli_hd sba
                                ON t.NoReferensi = sba.IdSpkAlatbeliHd AND SUBSTRING(t.NoReferensi,5,3) = 'SBA'
                            LEFT JOIN tr_spk_finalsewaalat_hd ssa
                                ON t.NoReferensi = ssa.IdSpkSewaHd AND SUBSTRING(t.NoReferensi,5,3) = 'SSA'
                            LEFT JOIN tr_spk_maintainalat_hd sma
                                ON t.NoReferensi = sma.IdSpkMainAlatHd AND SUBSTRING(t.NoReferensi,5,3) = 'SMA'

                            LEFT JOIN ms_supplier supp 
                                ON supp.IdSupplier IN (
                                    po.IdSupplier, mvb.IdSupplier, sps.IdSupplier, sba.IdSupplier, ssa.IdSupplier, sma.IdSupplier
                                )
                            LEFT JOIN ms_mandor mandor 
                                ON mandor.IdMandor = spu.IdMandor

                            LEFT JOIN tr_project proj 
                                ON proj.IdProject IN (
                                    po.IdProject, mvb.IdProject, sps.IdProject, spu.IdProject, sba.IdProject, ssa.IdProject, sma.IdProject
                                )
                            WHERE 
                                tx.NmTax = 'PPN'
                                AND t.TglFaktur >= '2024-10-01'
                                AND t.StatusTaxHd = 'b'
                                AND t.NoReferensi NOT LIKE 'VUK/INV/%'
                            ORDER BY t.IdTaxHd DESC
                        ";

                $q1 = mysqli_query($koneksi, $sql);

                while ($row = mysqli_fetch_assoc($q1)):
                ?>
                    <tr>
                        <td><?= $row['IdTaxHd'] ?></td>
                        <td><?= $row['NoReferensi'] ?></td>
                        <td><?= $row['IdSupplier_General'] . ' - ' . $row['NmSupplier_General'] ?></td>
                        <td><?= $row['Npwp_General'] ?></td>
                        <td><?= $row['ComInv'] ?></td>
                        <td><?= $row['IdProject_General'] . ' - ' . $row['NmProject_General'] ?></td>
                        <td><?= $row['NoFaktur'] ?></td>
                        <td>
                            <quote hidden><?= $row['TglFaktur'] ?></quote>
                            <?= datetoindo($row['TglFaktur']) ?>
                        </td>
                        <td class="text-right"><?= number_format($row['Dpp'], 2) ?></td>
                        <td class="text-right"><?= number_format($row['DppNilaiLain'], 2) ?></td>
                        <td class="text-right"><?= number_format($row['NilaiPpn'], 2) ?></td>
                        <td class="text-right"><?= number_format($row['PersenPpn'], 2) ?></td>
                        <td><?= $row['TaxAllocate'] ?></td>
                        <td><?= $row['StatusTaxKata'] ?></td>
                        <td>
                            <?php if (in_array('120_y', $ValidasiInput)): ?>
                                <?php
                                $TypeNoRef = substr($row['NoReferensi'], 4, 3);
                                $btnLink = [
                                    'MPO' => "media?page=J201&" . ("detail_1={$row['IdProject_General']}&detail_2={$row['NoReferensi']}&detail_3=Tax&detail_4=0&detail_5=3"),
                                    'MVB' => "media?page=d241&" . ("detail_1=3&detail_2={$row['NoReferensi']}&detail_3=Tax"),
                                    'SPS' => "media?page=s301&" . ("detail_1={$row['IdProject_General']}&detail_2={$row['NoReferensi']}&detail_3=Tax&detail_4=0&detail_5=3"),
                                    'SPU' => "media?page=c268&" . ("detail_1={$row['IdProject_General']}&detail_2={$row['NoReferensi']}&detail_3=Tax&detail_4=0&detail_5=3"),
                                    'SBA' => "media?page=c297&" . ("detail_1={$row['NoReferensi']}&detail_2={$row['IdProject_General']}&detail_3=Tax&detail_4=0&detail_5=3"),
                                    'SSA' => "media?page=C287&" . ("detail_1={$row['NoReferensi']}&detail_2={$row['IdProject_General']}&detail_3=Tax&detail_4=0&detail_5=3"),
                                    'SMA' => "media?page=c293&" . ("detail_1={$row['NoReferensi']}&detail_2={$row['IdProject_General']}&detail_3=Tax&detail_4=0&detail_5=3")
                                ];
                                if (isset($btnLink[$TypeNoRef])) {
                                    echo '<a target="_blank" href="' . $btnLink[$TypeNoRef] . '" class="btn btn-outline-danger btn-xs" target="_new"><i class="fa-solid fa-paper-plane"></i></a>';
                                }
                                ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script>
        $(function() {
            $('#TableVatInIdAllo').DataTable({
                paging: false,
                searching: true,
                ordering: true,
                info: true,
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
            }).buttons().container().appendTo('#TableVatInIdAllo_wrapper .col-md-6:eq(0)');
        });
    </script>
<?php
}
?>