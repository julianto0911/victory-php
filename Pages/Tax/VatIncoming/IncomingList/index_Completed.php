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


$NilaiValidasiComp = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasiComp']));

if ($NilaiValidasiComp == 1) {
?>
    <div class="table-responsive">
        <table class="table table-sm table-hover" style="width: 100%;" id="TableVatInIdComp">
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
                /*
                        $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_tax_hd.IdTaxHd,
                                                    tr_tax_hd.NoFaktur,
                                                    tr_tax_hd.TglFaktur,
                                                    tr_tax_hd.IdTax,
                                                    tr_tax_hd.NoReferensi,
                                                    tr_tax_hd.NoDoc,
                                                    tr_tax_hd.Amount,
                                                    tr_tax_hd.KeluarMasuk,
                                                    tr_tax_hd.Dpp,
                                                    tr_tax_hd.TaxAllocate,
                                                    tr_tax_hd.StatusTaxHd
                                                FROM
                                                    tr_tax_hd,
                                                    ms_tax
                                                WHERE
                                                    tr_tax_hd.NoReferensi  like 'VUK/MPO/%' AND 
                                                    tr_tax_hd.IdTax =  ms_tax.IdTax AND
                                                    ms_tax.NmTax = 'PPN' AND
                                                    tr_tax_hd.TglFaktur >= '2024-10-01' AND
                                                    tr_tax_hd.StatusTaxHd = 'c'
                                                    OR
                                                    tr_tax_hd.NoReferensi  like 'VUK/MVB/%' AND 
                                                    tr_tax_hd.IdTax =  ms_tax.IdTax AND
                                                    ms_tax.NmTax = 'PPN' AND
                                                    tr_tax_hd.TglFaktur >= '2024-10-01' AND
                                                    tr_tax_hd.StatusTaxHd = 'c'
                                                    OR
                                                    tr_tax_hd.NoReferensi  like 'VUK/SPS/%' AND 
                                                    tr_tax_hd.IdTax =  ms_tax.IdTax AND
                                                    ms_tax.NmTax = 'PPN' AND
                                                    tr_tax_hd.TglFaktur >= '2024-10-01' AND
                                                    tr_tax_hd.StatusTaxHd = 'c'
                                                    OR
                                                    tr_tax_hd.NoReferensi  like 'VUK/SPU/%' AND 
                                                    tr_tax_hd.IdTax =  ms_tax.IdTax AND
                                                    ms_tax.NmTax = 'PPN' AND
                                                    tr_tax_hd.TglFaktur >= '2024-10-01' AND
                                                    tr_tax_hd.StatusTaxHd = 'c'
                                                    OR
                                                    tr_tax_hd.NoReferensi  like 'VUK/SBA/%' AND 
                                                    tr_tax_hd.IdTax =  ms_tax.IdTax AND
                                                    ms_tax.NmTax = 'PPN' AND
                                                    tr_tax_hd.TglFaktur >= '2024-10-01' AND
                                                    tr_tax_hd.StatusTaxHd = 'c'
                                                    OR
                                                    tr_tax_hd.NoReferensi  like 'VUK/SSA/%' AND 
                                                    tr_tax_hd.IdTax =  ms_tax.IdTax AND
                                                    ms_tax.NmTax = 'PPN' AND
                                                    tr_tax_hd.TglFaktur >= '2024-10-01' AND
                                                    tr_tax_hd.StatusTaxHd = 'c'
                                                    OR
                                                    tr_tax_hd.NoReferensi  like 'VUK/SMA/%' AND 
                                                    tr_tax_hd.IdTax =  ms_tax.IdTax AND
                                                    ms_tax.NmTax = 'PPN' AND
                                                    tr_tax_hd.TglFaktur >= '2024-10-01' AND
                                                    tr_tax_hd.StatusTaxHd = 'c'
                                            ");
                        
                        $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_tax_hd.IdTaxHd,
                                                    tr_tax_hd.NoFaktur,
                                                    tr_tax_hd.TglFaktur,
                                                    tr_tax_hd.IdTax,
                                                    tr_tax_hd.NoReferensi,
                                                    tr_tax_hd.NoDoc,
                                                    tr_tax_hd.Amount,
                                                    tr_tax_hd.KeluarMasuk,
                                                    tr_tax_hd.Dpp,
                                                    tr_tax_hd.TaxAllocate,
                                                    tr_tax_hd.StatusTaxHd
                                                FROM
                                                    tr_tax_hd,
                                                    ms_tax
                                                WHERE
                                                    tr_tax_hd.NoReferensi not like 'VUK/INV/%' AND 
                                                    tr_tax_hd.IdTax =  ms_tax.IdTax AND
                                                    ms_tax.NmTax = 'PPN' AND
                                                    tr_tax_hd.TglFaktur >= '2024-10-01' AND
                                                    tr_tax_hd.StatusTaxHd = 'c'
                                            ");
                        */
                $q1 = mysqli_query($koneksi, "
                                                    SELECT
                                                        tr_tax_hd.IdTaxHd,
                                                        tr_tax_hd.NoFaktur,
                                                        tr_tax_hd.TglFaktur,
                                                        tr_tax_hd.IdTax,
                                                        tr_tax_hd.NoReferensi,
                                                        tr_tax_hd.NoDoc,
                                                        tr_tax_hd.Amount,
                                                        tr_tax_hd.KeluarMasuk,
                                                        tr_tax_hd.Dpp,
                                                        tr_tax_hd.TaxAllocate,
                                                        tr_tax_hd.StatusTaxHd
                                                    FROM
                                                        tr_tax_hd
                                                        JOIN ms_tax ON tr_tax_hd.IdTax = ms_tax.IdTax
                                                    WHERE
                                                        tr_tax_hd.NoReferensi NOT LIKE 'VUK/INV/%'
                                                        AND ms_tax.NmTax = 'PPN'
                                                        AND tr_tax_hd.TglFaktur >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                                                        AND tr_tax_hd.StatusTaxHd = 'c'
                                                ");


                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $IdTaxHd = $data_q1['IdTaxHd'];
                    $NoFaktur = $data_q1['NoFaktur'];
                    $TglFaktur = $data_q1['TglFaktur'];
                    $IdTax = $data_q1['IdTax'];
                    $NoReferensi = $data_q1['NoReferensi']; //idpo
                    $ComInv = $data_q1['NoDoc'];
                    $NilaiPpn = $data_q1['Amount'];
                    $KeluarMasuk = $data_q1['KeluarMasuk'];
                    $Dpp  = $data_q1['Dpp'];
                    $TaxAllocate = $data_q1['TaxAllocate'];

                    $StatusTaxHd = $data_q1['StatusTaxHd'];
                    if ($StatusTaxHd == 'a') {
                        $StatusTaxKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                    } else if ($StatusTaxHd == 'b') {
                        $StatusTaxKata = '<i class="fa-solid fa-lock text-warning"></i>  Allocated';
                    } else if ($StatusTaxHd == 'c') {
                        $StatusTaxKata = '<i class="fa-solid fa-lock text-danger"></i>   Completed';
                    }

                    //PECAH NOMOR REFEERNSI
                    $TypeNoRef = substr($NoReferensi, 4, 3);


                    //Material MPO
                    if ($TypeNoRef == 'MPO') {
                        $TypeAsalTrans = '2000';

                        $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_po_hd.IdSupplier AS IdSupplier_General,
                                                            ms_supplier.NmSupplier AS NmSupplier_General,
                                                            ms_supplier.Npwp AS Npwp_General,
                                                            tr_po_hd.IdProject AS IdProject_General,
                                                            tr_project.NmProject AS NmProject_General
                                                        FROM
                                                            tr_po_hd,
                                                            ms_supplier,
                                                            tr_project
                                                        WHERE
                                                            tr_po_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                            tr_po_hd.IdPoHd = '$NoReferensi' AND
                                                            tr_po_hd.IdProject = tr_project.IdProject 
                                                    ");
                    }

                    //Manual Bills
                    else if ($TypeNoRef == 'MVB') {
                        $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_manualbill.IdSupplier AS IdSupplier_General,
                                                            ms_supplier.NmSupplier AS NmSupplier_General,
                                                            ms_supplier.Npwp AS Npwp_General,
                                                            tr_manualbill.IdProject AS IdProject_General,
                                                            tr_project.NmProject AS NmProject_General
                                                        FROM
                                                            tr_manualbill,
                                                            ms_supplier,
                                                            tr_project
                                                        WHERE
                                                            tr_manualbill.IdSupplier = ms_supplier.IdSupplier AND
                                                            tr_manualbill.IdMvb  = '$NoReferensi' AND
                                                            tr_manualbill.IdProject = tr_project.IdProject 
                                                    ");
                    }

                    //3000 subkon
                    else if ($TypeNoRef == 'SPS') {
                        $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_spk_subkon_hd.IdSupplier AS IdSupplier_General,
                                                            ms_supplier.NmSupplier AS NmSupplier_General,
                                                            ms_supplier.Npwp AS Npwp_General,
                                                            tr_spk_subkon_hd.IdProject AS IdProject_General,
                                                            tr_project.NmProject AS NmProject_General
                                                        FROM
                                                            tr_spk_subkon_hd,
                                                            ms_supplier,
                                                            tr_project
                                                        WHERE
                                                            tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                            tr_spk_subkon_hd.IdSpkSubkonHd  = '$NoReferensi' AND
                                                            tr_spk_subkon_hd.IdProject = tr_project.IdProject 
                                                    ");
                    }

                    //4000 Mandor
                    else if ($TypeNoRef == 'SPU') {
                        $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_spk_upah_hd.IdMandor AS IdSupplier_General,
                                                            ms_mandor.NmMandor AS NmSupplier_General,
                                                            ms_mandor.NoIdPengenal AS Npwp_General,
                                                            tr_spk_upah_hd.IdProject AS IdProject_General,
                                                            tr_project.NmProject AS NmProject_General
                                                        FROM
                                                            tr_spk_upah_hd,
                                                            ms_mandor,
                                                            tr_project
                                                        WHERE
                                                            tr_spk_upah_hd.IdMandor = ms_mandor.IdMandor AND
                                                            tr_spk_upah_hd.IdSpkUpahHd  = '$NoReferensi' AND
                                                            tr_spk_upah_hd.IdProject = tr_project.IdProject 
                                                    ");
                    }

                    //5000 beli alat
                    else if ($TypeNoRef == 'SBA') {
                        $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_spk_alatbeli_hd.IdSupplier AS IdSupplier_General,
                                                            ms_supplier.NmSupplier AS NmSupplier_General,
                                                            ms_supplier.Npwp AS Npwp_General,
                                                            tr_spk_alatbeli_hd.IdProject AS IdProject_General,
                                                            tr_project.NmProject AS NmProject_General
                                                        FROM
                                                            tr_spk_alatbeli_hd,
                                                            ms_supplier,
                                                            tr_project
                                                        WHERE
                                                            tr_spk_alatbeli_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                            tr_spk_alatbeli_hd.IdSpkAlatbeliHd  = '$NoReferensi' AND
                                                            tr_spk_alatbeli_hd.IdProject = tr_project.IdProject 
                                                    ");
                    }

                    //5000 sewa
                    else if ($TypeNoRef == 'SSA') {
                        $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_spk_finalsewaalat_hd.IdSupplier AS IdSupplier_General,
                                                            ms_supplier.NmSupplier AS NmSupplier_General,
                                                            ms_supplier.Npwp AS Npwp_General,
                                                            tr_spk_finalsewaalat_hd.IdProject AS IdProject_General,
                                                            tr_project.NmProject AS NmProject_General
                                                        FROM
                                                            tr_spk_finalsewaalat_hd,
                                                            ms_supplier,
                                                            tr_project
                                                        WHERE
                                                            tr_spk_finalsewaalat_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                            tr_spk_finalsewaalat_hd.IdSpkSewaHd  = '$NoReferensi' AND
                                                            tr_spk_finalsewaalat_hd.IdProject = tr_project.IdProject 
                                                    ");
                    }

                    //5000 maintain
                    else if ($TypeNoRef == 'SMA') {
                        $q2 = mysqli_query($koneksi, "SELECT
                                                                    tr_spk_maintainalat_hd.IdSupplier AS IdSupplier_General,
                                                                    ms_supplier.NmSupplier AS NmSupplier_General,
                                                                    ms_supplier.Npwp AS Npwp_General,
                                                                    tr_spk_maintainalat_hd.IdProject AS IdProject_General,
                                                                    tr_project.NmProject AS NmProject_General
                                                                FROM
                                                                    tr_spk_maintainalat_hd,
                                                                    ms_supplier,
                                                                    tr_project
                                                                WHERE
                                                                    tr_spk_maintainalat_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                                    tr_spk_maintainalat_hd.IdSpkMainAlatHd   = '$NoReferensi' AND
                                                                    tr_spk_maintainalat_hd.IdProject = tr_project.IdProject 
                                                            ");
                    }


                    //FETCJ DATA
                    $data_q2 = mysqli_fetch_assoc($q2);
                    $IdSupplier_General = $data_q2['IdSupplier_General'];
                    $NmSupplier_General = $data_q2['NmSupplier_General'];
                    $Npwp_General = $data_q2['Npwp_General'];
                    $IdProject_General = $data_q2['IdProject_General'];
                    $NmProject_General = $data_q2['NmProject_General'];


                    $PersenPpn = ($NilaiPpn / $Dpp) * 100;


                    if ($KeluarMasuk == 'i') {
                        $KeluarMasukKata = '<i class="fa-solid fa-bookmark text-success"></i>';
                    } else if ($KeluarMasuk == 'o') {
                        $KeluarMasukKata = '<i class="fa-solid fa-bookmark text-danger"></i>';
                    }



                ?>
                    <tr>
                        <td scope="row">
                            <?php echo $IdTaxHd; ?>
                        </td>
                        <td><?php echo $NoReferensi; ?></td>
                        <td><?php echo $IdSupplier_General . ' - ' . $NmSupplier_General; ?></td>
                        <td><?php echo $Npwp_General; ?></td>
                        <td><?php echo $ComInv; ?></td>
                        <td><?php echo $IdProject_General . ' - ' . $NmProject_General; ?></td>

                        <td><?php echo $NoFaktur; ?></td>
                        <td>
                            <quote hidden><?php echo $TglFaktur; ?></quote>
                            <?php echo datetoindo($TglFaktur); ?>
                        </td>
                        <td class="text-right"><?php echo number_format($Dpp, 2); ?></td>
                        <td class="text-right"><?php echo number_format($NilaiPpn, 2); ?></td>
                        <td class="text-right"><?php echo number_format($PersenPpn); ?></td>
                        <td><?php echo $TaxAllocate; ?></td>
                        <td><?php echo $StatusTaxKata; ?></td>
                        <td>
                            <?php
                            if (in_array('120_y', $ValidasiInput)) {
                                if ($TypeNoRef == 'MPO') {
                                    echo '<a href="media?page=J201&' . ("detail_1=" . $IdProject_General . "&detail_2=" . $NoReferensi . "&detail_3=Tax&detail_4=0&detail_5=4") . '" class="btn btn-outline-danger btn-xs"  target="_new"><i class="fa-solid fa-paper-plane"></i></a>';
                                } else if ($TypeNoRef == 'MVB') {
                                    echo '<a href="media?page=d241&' . ("detail_1=4&detail_2=" . $NoReferensi . "&detail_3=Tax") . '" class="btn btn-outline-danger btn-xs"  target="_new"><i class="fa-solid fa-paper-plane"></i></a>';
                                } else if ($TypeNoRef == 'SPS') {
                                    echo '<a href="media?page=s301&' . ("detail_1=" . $IdProject_General . "&detail_2=" . $NoReferensi . "&detail_3=Tax&detail_4=0&detail_5=4") . '" class="btn btn-outline-danger btn-xs"  target="_new"><i class="fa-solid fa-paper-plane"></i></a>';
                                } else if ($TypeNoRef == 'SPU') {
                                    echo '<a href="media?page=c268&' . ("detail_1=" . $IdProject_General . "&detail_2=" . $NoReferensi . "&detail_3=Tax&detail_4=0&detail_5=4") . '" class="btn btn-outline-danger btn-xs"  target="_new"><i class="fa-solid fa-paper-plane"></i></a>';
                                } else if ($TypeNoRef == 'SBA') {
                                    echo '<a href="media?page=c297&' . ("detail_1=" . $NoReferensi . "&detail_2=" . $IdProject_General . "&detail_3=Tax&detail_4=0&detail_5=4") . '" class="btn btn-outline-danger btn-xs" target="_new"><i class="fa-solid fa-paper-plane"></i></a>';
                                } else if ($TypeNoRef == 'SSA') {
                                    echo '<a href="media?page=C287&' . ("detail_1=" . $NoReferensi . "&detail_2=" . $IdProject_General . "&detail_3=Tax&detail_4=0&detail_5=4") . '" class="btn btn-outline-danger btn-xs" target="_new"><i class="fa-solid fa-paper-plane"></i></a>';
                                } else if ($TypeNoRef == 'SMA') {
                                    echo '<a href="media?page=c293&' . ("detail_1=" . $NoReferensi . "&detail_2=" . $IdProject_General . "&detail_3=Tax&detail_4=0&detail_5=4") . '" class="btn btn-outline-danger btn-xs" target="_new"><i class="fa-solid fa-paper-plane"></i></a>';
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
            $('#TableVatInIdComp').DataTable({
                "paging": false,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "pageLength": 10,
                "order": [
                    [0, "desc"],
                ],
                "language": {
                    "decimal": ",",
                    "thousands": "."
                },
                "buttons": ["copy", "csv", "excel", "pdf", "print"]
            }).buttons().container().appendTo('#TableVatInIdComp_wrapper .col-md-6:eq(0)');
        });
    </script>
<?php
}
?>