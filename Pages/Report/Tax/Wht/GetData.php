<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


//mengambil session login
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
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/DateTigaDigit.php');
include('../../../../Function/MixFuncAll.php');

$IdTaxFilter = mysqli_real_escape_string($koneksi, trim($_POST['c_IdTaxFilter']));
$PeriodeFilter = mysqli_real_escape_string($koneksi, trim($_POST['c_PeriodeFilter']));

$NamaFile = 'WhtTransList_' . $PeriodeFilter;

if ($IdTaxFilter && $PeriodeFilter) {

    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_tax_hd.IdTaxHd,
                                        tr_tax_hd.TglFaktur,
                                        tr_tax_hd.NoFaktur,
                                        tr_tax_hd.NoDoc AS NoInv,
                                        tr_tax_hd.NoReferensi AS NoPoSpk,
                                        ms_tax.KetTax,
                                        tr_tax_hd.Dpp AS NilaiDpp,
                                        tr_tax_hd.Amount AS NilaiPph,
                                        tr_finance_invtagihan.IdSupplier,
                                        tr_finance_invtagihan.IdProject,
                                        tr_project.NmProject,
                                        IFNULL(ms_supplier.NmSupplier, ms_mandor.NmMandor) AS NmSupplier,
                                        IFNULL(ms_supplier.Npwp, ms_mandor.NoIdPengenal) AS NoPajak,
                                        IF(ms_supplier.NmSupplier IS NOT NULL, 'NPWP', 'NIK') AS TaxDoc
                                    FROM
                                        tr_tax_hd
                                        JOIN ms_tax ON tr_tax_hd.IdTax = ms_tax.IdTax
                                        JOIN tr_finance_invtagihan ON tr_tax_hd.NoReferensi = tr_finance_invtagihan.IdTransaksi AND tr_tax_hd.NoDoc = tr_finance_invtagihan.InvNo AND tr_finance_invtagihan.StatusFinInvTag IN ('c','y')
                                        LEFT JOIN ms_supplier ON tr_finance_invtagihan.IdSupplier = ms_supplier.IdSupplier AND tr_finance_invtagihan.IdSupplier REGEXP '^[0-9]+$'
                                        LEFT JOIN ms_mandor ON tr_finance_invtagihan.IdSupplier = ms_mandor.IdMandor AND NOT tr_finance_invtagihan.IdSupplier REGEXP '^[0-9]+$'
                                        JOIN tr_project ON tr_finance_invtagihan.IdProject = tr_project.IdProject
                                    WHERE
                                        tr_tax_hd.TglFaktur like '$PeriodeFilter%' AND
                                        tr_tax_hd.IdTax like '$IdTaxFilter' AND
                                        tr_tax_hd.StatusTaxHd = 'b' AND
                                        ms_tax.NmTax = 'PPH' AND
                                        ms_tax.IdTax != '101' 
                                    GROUP BY
                                        tr_tax_hd.IdTaxHd
                                ");

    $ada_q1 = mysqli_num_rows($q1);

    if ($ada_q1 == 0) {
        echo 'No Data Recorded';
    } else {
        echo '  <div class="card">';
        echo '      <div class="card-body">';
        echo '          <div class="table-responsive">';
        echo '              <table class="table table-sm table-hover text-nowrap " id="TableIdWht">';
        echo '                  <thead>';
        echo '                      <tr>';
        echo '                          <th>ID</th>';
        echo '                          <th>Tax</th>';
        echo '                          <th>Date</th>';
        echo '                          <th>Project ID</th>';
        echo '                          <th>Project Name</th>';
        echo '                          <th>Vendor ID</th>';
        echo '                          <th>Vendor Name</th>';
        echo '                          <th>NPWP/NIK</th>';
        echo '                          <th>Bupot</th>';
        echo '                          <th>Inv No</th>';
        echo '                          <th>PO/SPK</th>';
        echo '                          <th class="text-right">Tax Base</th>';
        echo '                          <th class="text-right">Tax Amount</th>';
        echo '                      </tr>';
        echo '                  </thead>';
        echo '                  <tbody>';

        $Gt_Dpp = 0;
        $Gt_Pph = 0;
        while ($data_q1 = mysqli_fetch_assoc($q1)) {
            $IdTaxHd = $data_q1['IdTaxHd'];
            $TglFaktur = $data_q1['TglFaktur'];
            $NoFaktur = $data_q1['NoFaktur'];
            $NoInv = $data_q1['NoInv'];
            $NoPoSpk  = $data_q1['NoPoSpk'];
            $KetTax = $data_q1['KetTax'];

            $NilaiDpp = ($data_q1['NilaiDpp']);
            $NilaiPph = (0 - $data_q1['NilaiPph']);

            $IdSupplier = $data_q1['IdSupplier'];
            $NmSupplier = $data_q1['NmSupplier'];
            
            $IdProject = $data_q1['IdProject'];
            $NmProject = $data_q1['NmProject'];

            $NoPajak = $data_q1['NoPajak'];

            $Gt_Dpp = $Gt_Dpp + $NilaiDpp;
            $Gt_Pph = $Gt_Pph + $NilaiPph;

            echo "
                    <tr>
                        <td>$IdTaxHd</td>
                        <td>$KetTax</td>
                        <td data-order='$TglFaktur' data-search='$TglFaktur'>" . DateTigaDigit($TglFaktur) . "</td>
                        <td>$IdProject</td>
                        <td>$NmProject</td>
                        <td>$IdSupplier</td>
                        <td>$NmSupplier</td>
                        <td>$NoPajak</td>
                        <td>$NoFaktur</td>
                        <td>$NoInv</td>
                        <td>$NoPoSpk</td>
                        <td class ='text-right'>" . number_format($NilaiDpp) . "</td>
                        <td class ='text-right'>" . number_format($NilaiPph) . "</td>
                    </tr>
            ";
        }

        echo '                  </tbody>';

        echo '                  <tfoot>';
        echo '                      <tr>';
        echo '                          <th></th>';
        echo '                          <th></th>';
        echo '                          <th></th>';
        echo '                          <th></th>';
        echo '                          <th></th>';
        echo '                          <th></th>';
        echo '                          <th></th>';
        echo '                          <th></th>';
        echo '                          <th></th>';
        echo '                          <th></th>';
        echo '                          <th></th>';
        echo '                          <th class="text-right">' . number_format(($Gt_Dpp)) . '</th>';
        echo '                          <th class="text-right">' . number_format(($Gt_Pph)) . '</th>';
        echo '                      </tr>';
        echo '                  </tfoot>';

        echo '              </table>';
        echo '          </div>';
        echo '      </div>';
        echo '  </div>';
    }
}

?>

<!-- table prop -->
<script>
    $(function() {

        var namaFile = "<?= $NamaFile ?>";

        $("#TableIdWht").DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": false,
            "order": [
                [0, "asc"],
                [1, "asc"]
            ],
            buttons: [{
                    extend: "copy",
                    className: "btn-xs mr-2",
                    footer: true
                },
                {
                    extend: "csv",
                    className: "btn-xs mr-2",
                    title: namaFile,
                    footer: true
                },
                {
                    extend: "excel",
                    className: "btn-xs mr-2",
                    title: namaFile,
                    footer: true
                },
                {
                    extend: "pdf",
                    className: "btn-xs mr-2",
                    title: namaFile,
                    footer: true
                },
                {
                    extend: "print",
                    className: "btn-xs mr-2",
                    title: namaFile,
                    footer: true
                }
            ]
        }).buttons().container().appendTo('#TableIdWht_wrapper .col-md-6:eq(0)');

        $("#loaderIcon-Broker").hide();
    });
</script>