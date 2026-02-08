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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/DateTigaDigit.php');
include('../../../../../Function/MixFuncAll.php');

$Keywords_Form = mysqli_real_escape_string($koneksi, trim($_POST['c_Keywords']));
$TglAwal_Form = mysqli_real_escape_string($koneksi, trim($_POST['c_TglAwal']));
$TglAkhir_Form = mysqli_real_escape_string($koneksi, trim($_POST['c_TglAkhir']));
$TabSet = mysqli_real_escape_string($koneksi, trim($_POST['c_TabSet']));

// ubah format YYYY-MM-DD → DDMMYYYY
$TglAwalNama  = date("dmY", strtotime($TglAwal_Form));
$TglAkhirNama = date("dmY", strtotime($TglAkhir_Form));

$NamaFile = 'Purchase_1000_' . $TglAwalNama . '_' . $TglAkhirNama;
/*
cat :
tr_prelim               == h, g, f
tr_prelim_1             == a
tr_prelim_request_dt    == a
*/

if ($Keywords_Form or ($TglAwal_Form and $TglAkhir_Form)) {
    if ($Keywords_Form == '') {
        $Keywords = '%';
    } else {
        $Keywords = '%' . $Keywords_Form . '%';
    }

    if ($TglAwal_Form != '') {
        $TglAwal =  TglMysql_Vuk($TglAwal_Form);
    } else {
        $TglAwal = '1990-01-01';
    }

    if ($TglAkhir_Form != '') {
        $TglAkhir =  TglMysql_Vuk($TglAkhir_Form);
    } else {
        $TglAkhir = '3000-12-31';
    }
    $qAll = mysqli_query($koneksi, "SELECT
                                        tr_prelim.IdPrelimTgl,
                                        tr_prelim.TglDoc AS TglPrelim,
                                        tr_prelim.IdProject,
                                        tr_project.NmProject,
                                        tr_prelim_1.NmPenerima,
                                        tr_prelim_request_dt.IdMsPrelim AS IdBiaya,
                                        ms_project_prelim.NmMsPrelim AS NmBiaya,
                                        tr_prelim_request_dt.KetPrelimReq,
                                        tr_prelim_request_dt.NilaiDpp,
                                        tr_prelim_request_dt.NilaiPpn,
                                        tr_prelim_request_dt.NilaiPph,
                                        tr_prelim.IdPrelimReqHd,
                                        mscoa4_detail.NmCoaDetail AS NmCoaAcc,
                                        ms_project_prelim.KdCoaDetail AS KdCoaAcc,
                                        ms_project_prelim.KdMsCoaProjectDt AS KdCoaBudget,
                                        ms_coa_project_dt.NmMsCoaProjectDt AS NmCoaBudget,
                                        tr_cashbank_hd.IdReferensi AS KdVoucher
                                    FROM
                                        tr_prelim
                                        JOIN tr_project ON tr_prelim.IdProject = tr_project.IdProject
                                        JOIN tr_prelim_1 ON tr_prelim.IdPrelimTgl = tr_prelim_1.IdPrelimTgl
                                        JOIN tr_prelim_request_dt ON tr_prelim_1.IdPrelim1 =tr_prelim_request_dt.IdPrelim1
                                        JOIN ms_project_prelim ON tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim
                                        JOIN mscoa4_detail ON ms_project_prelim.KdCoaDetail = mscoa4_detail.KdCoaDetail
                                        JOIN ms_coa_project_dt ON ms_project_prelim.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt
                                        JOIN tr_cashbank_hd ON tr_cashbank_hd.NoReferensi = TRIM(CONCAT('IdPrelimTgl/', tr_prelim.IdPrelimTgl))
                                    WHERE
                                        tr_prelim.TglDoc BETWEEN '$TglAwal' AND '$TglAkhir' AND
                                        tr_prelim.IdPrelimReqHd LIKE '$Keywords' AND
                                        tr_prelim.StatusTrPrelim in ('f', 'g', 'h') AND
                                        tr_prelim_1.StatusPrelim1 = 'a' AND
                                        tr_prelim_request_dt.StatusPrelimReq = 'a'
                                ");


    $ada_qAll = mysqli_num_rows($qAll);

    if ($ada_qAll == 0) {
        echo 'No Data Recorded';
    } else {
        echo '  <div class="card">';
        echo '      <div class="card-body">';
        echo '          <div class="table-responsive">';
        echo '              <table class="table table-sm table-hover text-nowrap " id="TableIdPurchase' . $TabSet . '">';
        echo '                  <thead>';
        echo '                      <tr>';
        echo '                          <th>Date</th>';
        echo '                          <th>Project ID</th>';
        echo '                          <th>Project Name</th>';
        echo '                          <th>Vendor</th>';
        echo '                          <th>Expense Code</th>';
        echo '                          <th>Expense Name</th>';
        echo '                          <th>Expense Desc</th>';

        echo '                          <th>Coa Acc</th>';
        echo '                          <th>Coa Acc Name</th>';

        echo '                          <th>Coa Budget</th>';
        echo '                          <th>Coa Budget Name</th>';

        echo '                          <th>Reimburse No</th>';
        echo '                          <th>Voucher No</th>';

        echo '                          <th class="text-right">Tax Base</th>';
        echo '                          <th class="text-right">PPN</th>';
        echo '                          <th class="text-right">PPH</th>';
        echo '                          <th class="text-right">Total</th>';
        echo '                      </tr>';
        echo '                  </thead>';
        echo '                  <tbody>';



        while ($data_qAll = mysqli_fetch_assoc($qAll)) {
            $IdPrelimTgl = $data_qAll['IdPrelimTgl'];
            $TglPrelim = $data_qAll['TglPrelim'];
            $IdProject = $data_qAll['IdProject'];
            $NmProject = $data_qAll['NmProject'];
            $NmPenerima = ucfirst(strtolower($data_qAll['NmPenerima']));
            $IdBiaya = $data_qAll['IdBiaya'];
            $NmBiaya  = ucfirst(strtolower($data_qAll['NmBiaya']));
            $KetPrelimReq = ucfirst(strtolower($data_qAll['KetPrelimReq']));

            $NilaiDpp = $data_qAll['NilaiDpp'];
            $NilaiPpn = $data_qAll['NilaiPpn'];
            $NilaiPph = $data_qAll['NilaiPph'];

            $RowSubtotal = $NilaiDpp + $NilaiPpn + $NilaiPph;

            $IdPrelimReqHd = $data_qAll['IdPrelimReqHd'] ?? '-';
            $KdCoaAcc = $data_qAll['KdCoaAcc'];
            $NmCoaAcc = ucfirst(strtolower($data_qAll['NmCoaAcc']));
            $KdCoaBudget = $data_qAll['KdCoaBudget'];
            $NmCoaBudget = ucfirst(strtolower($data_qAll['NmCoaBudget']));

            $KdVoucher =  $data_qAll['KdVoucher'];


            echo "
                                    <tr>
                                        <td data-order='$TglPrelim' data-search='$TglPrelim'>" . DateTigaDigit($TglPrelim) . "</td>
                                        <td>$IdProject</td>
                                        <td>$NmProject</td>
                                        <td>$NmPenerima</td>
                                        <td>$IdBiaya</td>
                                        <td>$NmBiaya</td>
                                        <td>$KetPrelimReq</td>

                                        <td>$KdCoaAcc</td>
                                        <td>$NmCoaAcc</td>
                                        <td>$KdCoaBudget</td>
                                        <td>$NmCoaBudget</td>

                                        <td>$IdPrelimReqHd</td>
                                        <td>$KdVoucher</td>

                                        <td class ='text-right'>" . fmtQty2($NilaiDpp) . "</td>
                                        <td class ='text-right'>" . fmtQty2($NilaiPpn) . "</td>
                                        <td class ='text-right'>" . fmtQty2($NilaiPph) . "</td>
                                        <td class ='text-right'>" . fmtQty2($RowSubtotal) . "</td>
                                    </tr>
            ";
        }

        echo '                  </tbody>';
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

        $("#TableIdPurchase<?php echo $TabSet; ?>").DataTable({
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
                    className: "btn-xs mr-2"
                },
                {
                    extend: "csv",
                    className: "btn-xs mr-2",
                    title: namaFile
                },
                {
                    extend: "excel",
                    className: "btn-xs mr-2",
                    title: namaFile
                },
                {
                    extend: "pdf",
                    className: "btn-xs mr-2",
                    title: namaFile
                },
                {
                    extend: "print",
                    className: "btn-xs mr-2",
                    title: namaFile
                }
            ]
        }).buttons().container().appendTo('#TableIdPurchase<?php echo $TabSet; ?>_wrapper .col-md-6:eq(0)');

        $("#loaderIcon-Broker<?php echo $TabSet; ?>").hide();
    });
</script>