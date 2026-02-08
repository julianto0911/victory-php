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
$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../Connection/DbaConnection.php');
include('../../../Library/inc.session.php');
include('../../../Function/DateToIndo.php');
include('../../../Function/TglMysql_Vuk.php');
include('../../../Function/Enkripsi/function.php');
include('../../../Function/DatePendek.php');
include('../../../Function/CompressImage.php');
include('../../../Function/Terbilang.php');

// Ensure base path constants exist (fallbacks for standalone access)
if (!defined('ADMINLTE3_BASE_PATH')) {
    define('ADMINLTE3_BASE_PATH', 'public/AdminLte3Library');
}
if (!defined('IMAGES_BASE_PATH')) {
    define('IMAGES_BASE_PATH', 'public/images');
}

if (!in_array('96_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
<?php
} else { 
    $IdVoucherHd = $_GET['detail_1'];
    $TypeVoucher = $_GET['detail_2'];

    //echo 'IdVoucherHd = ' . $IdVoucherHd . '<br>';
    //echo 'TypeVoucher = ' . $TypeVoucher . '<br>';

    //mengambil data
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_finance_voucher_hd.DateVoucherHd,
                                        tr_finance_voucher_hd.IdSupplier,
                                        tr_cashbank_hd.TypeCashBank AS CashOrBank,
                                        tr_cashbank_hd.KeluarMasuk,
                                        tr_cashbank_hd.TglCashBank,
                                        tr_cashbank_hd.IdMasukDana AS IdSumberDana,
                                        tr_cashbank_hd.NoReferensi,
                                        tr_cashbank_hd.TotalCashBank,
                                        tr_cashbank_hd.IdTrCashBankHd,
                                        tr_finance_voucher_hd.DoneBy AS FinAppBy,
                                        tr_finance_voucher_hd.DoneDate AS FinAppDate
                                    FROM
                                        tr_finance_voucher_hd,
                                        tr_cashbank_hd
                                    WHERE
                                        tr_finance_voucher_hd.IdVoucherHd = '" . $IdVoucherHd . "' AND
                                        tr_finance_voucher_hd.IdVoucherHd = tr_cashbank_hd.IdReferensi
                                    ");


    $data_q1 = mysqli_fetch_assoc($q1);
    $DateVoucherHd = $data_q1['DateVoucherHd'];


    //supplier things
    $IdSupplierCek = $data_q1['IdSupplier'];
    if ($TypeVoucher == 1) {
        $q22 = mysqli_query($koneksi, "SELECT
                                            NmSupplier
                                        FROM
                                            ms_supplier
                                        WHERE
                                            IdSupplier = '" . $IdSupplierCek . "'
                                    ");
        $data_q22 = mysqli_fetch_assoc($q22);
        $NmSupplier = $data_q22['NmSupplier'];
        $IdSupplier = $IdSupplierCek;
    } else if ($TypeVoucher == 2) {
        //intern
        $Pecah = explode(",", $IdSupplierCek);
        $IdSumber = $Pecah[0];
        $IdSumberDetail = $Pecah[1];

        if ($IdSumber == 'cash') {
            $q21 = mysqli_query($koneksi, "SELECT
                                    NmMsKas AS NmPayee
                                FROM
                                    ms_kas
                                WHERE
                                    IdMsKas = '" . $IdSumberDetail . "'
                                ");
        } else {
            $q21 = mysqli_query($koneksi, "SELECT
                                    NmMsBank AS NmPayee
                                FROM
                                    ms_bank
                                WHERE
                                    IdMsBank = '" . $IdSumberDetail . "'
                                ");
        }
        $data_q21 = mysqli_fetch_assoc($q21);
        $NmPayee = $data_q21['NmPayee'];

        $NmSupplier = $NmPayee;
        $IdSupplier = $IdSupplierCek;
    } else if ($TypeVoucher == 3) {
        $NmSupplier = 'Mix';
        $IdSupplier = '';
    }



    $CashOrBank = $data_q1['CashOrBank'];
    $KeluarMasuk  = $data_q1['KeluarMasuk'];
    $IdSumberDana   = $data_q1['IdSumberDana'];

    $IdTrCashBankHd  = $data_q1['IdTrCashBankHd'];

    //mengambil bank cost code 10
    $q4 = mysqli_query($koneksi, "SELECT
                                        TotalDt AS BiayaBank
                                    FROM
                                        tr_cashbank_dt
                                    WHERE
                                        IdTrCashBankHd = '" . $IdTrCashBankHd . "' AND
                                        IdMsCashBank = 10
                                    ");
    $data_q4 = mysqli_fetch_assoc($q4);
    $BiayaBank = $data_q4['BiayaBank'];


    if ($KeluarMasuk == 'i') {
        $KeluarMasukKata = 'IN';
    } else {
        $KeluarMasukKata = 'OUT';

        //keluar dana dari
        if ($CashOrBank == 'bank') {
            //mengmabil darta dari ms_bank
            $q2 = mysqli_query($koneksi, "SELECT
                                                KetMsBank AS Ket_SumberDana,
                                                NmMsBank AS NmBank_SumberDana,
                                                NoRekening AS NoRekening_SumberDana
                                            FROM
                                                ms_bank
                                            WHERE
                                                IdMsBank = '" . $IdSumberDana . "'
                                            ");
        } else if ($CashOrBank == 'kas') {
            //mengmabil darta dari ms_bank
            $q2 = mysqli_query($koneksi, "SELECT
                                                NmMsKas AS Ket_SumberDana,
                                                NmMsKas AS NmBank_SumberDana,
                                                IdProject AS NoRekening_SumberDana
                                            FROM
                                                ms_kas
                                            WHERE
                                                IdMsKas = '" . $IdSumberDana . "'
                                            ");
        }

        $data_q2 = mysqli_fetch_assoc($q2);
        $Ket_SumberDana = $data_q2['Ket_SumberDana'];
        $NmBank_SumberDana = $data_q2['NmBank_SumberDana'];
        $NoRekening_SumberDana = $data_q2['NoRekening_SumberDana'];
    }

    $TglCashBank = $data_q1['TglCashBank'];
    $TotalCashBank = $data_q1['TotalCashBank'];
    $NoReferensi = $data_q1['NoReferensi'];



    $FinAppBy = $data_q1['FinAppBy'];
    $FinAppDate = $data_q1['FinAppDate'];






?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Voucher | <?php echo $IdVoucherHd; ?></title>

        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <link rel="stylesheet" href="../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
        <link rel="stylesheet" href="../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
        <link rel="stylesheet" href="../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
        <script src="../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>

        <style>
            @media print {
                .table th {
                    background-color: #08204d !important;
                    -webkit-print-color-adjust: exact;
                }
            }
        </style>

        <!-- kertas print -->
        <style media="print">
            @page {
                size: auto;
            }
        </style>
    </head>

    <body>
        <div class="wrapper">
            <section class="invoice">
                <div class="row">
                    <div class="col-4">
                        <img src="../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                    </div>

                    <div class="col-8">
                        <div class="row">
                            <div class="col-12 text-right">
                                <h3 class="text-bold">PAYMENT VOUCHER</h3>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">

                            </div>
                            <div class="col-3 text-muted">
                                Voucher No :
                            </div>
                            <div class="col-6 text-right">
                                <?php echo $IdVoucherHd; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">

                            </div>
                            <div class="col-3 text-muted">
                                Voucher Date :
                            </div>
                            <div class="col-6 text-right">
                                <?php echo datetoindo($DateVoucherHd); ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">

                            </div>
                            <div class="col-3 text-muted">
                                Payee :
                            </div>
                            <div class="col-6 text-right">
                                <?php echo '#' . $IdSupplier . ' - ' . $NmSupplier; ?>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-3">

                            </div>
                            <div class="col-3 text-muted">
                                Payment Method :
                            </div>
                            <div class="col-6 text-right">
                                <?php echo strtoupper($CashOrBank) . ' - ' . $KeluarMasukKata; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">

                            </div>

                            <div class="col-9 text-right">
                                <?php echo $Ket_SumberDana . ' #' . $NoRekening_SumberDana; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">

                            </div>
                            <div class="col-3 text-muted">
                                Reference numbers :
                            </div>
                            <div class="col-6 text-right">
                                <?php echo $NoReferensi; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">

                            </div>
                            <div class="col-3 text-muted">
                                Payment Date :
                            </div>
                            <div class="col-6 text-right">
                                <?php echo datetoindo($TglCashBank); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <br>

                <?php
                if ($TypeVoucher == 1 or $TypeVoucher == 2) {
                ?>
                    <table class="table  text-sm" style="width: 100%;">
                        <thead>
                            <tr style="background-color: #08204d;" class="text-white">
                                <th>No</th>
                                <th>Inv Date</th>
                                <th>Inv No</th>
                                <th>Project</th>
                                <th class="text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $Gt_inv = 0;
                            $q3 = mysqli_query($koneksi, "SELECT
                                                                    tr_finance_invtagihan.InvNo,
                                                                    tr_finance_invtagihan.InvDate,
                                                                    tr_project.NmProject,
                                                                    tr_finance_invtagihan.TotalInv
                                                                FROM
                                                                    tr_finance_invtagihan,
                                                                    tr_project
                                                                WHERE
                                                                    tr_finance_invtagihan.IdVoucherHd = '" . $IdVoucherHd . "' AND
                                                                    tr_finance_invtagihan.IdSupplier = '" . $IdSupplier . "' AND
                                                                    tr_finance_invtagihan.IdProject = tr_project.IdProject
                                                                ");
                            while ($data_q3 = mysqli_fetch_assoc($q3)) {
                                $InvNo = $data_q3['InvNo'];
                                $InvDate = $data_q3['InvDate'];
                                $NmProject  = $data_q3['NmProject'];
                                $TotalInv  = $data_q3['TotalInv'];

                                $Gt_inv = $Gt_inv + $TotalInv;
                            ?>
                                <tr>
                                    <td><?php echo $no; ?></td>
                                    <td><?php echo datetoindo($InvDate); ?></td>
                                    <td><?php echo $InvNo; ?></td>
                                    <td><?php echo $NmProject; ?></td>
                                    <td class="text-right"><?php echo number_format($TotalInv, 2, ',', '.'); ?></td>
                                </tr>
                            <?php
                                $no++;
                            }
                            ?>
                        </tbody>
                        <foot>
                            <tr class="text-bold">
                                <td colspan="3"></td>
                                <td class="">
                                    TOTAL AMOUNT <br>
                                    BANK COSTS <br>
                                    TOTAL PAYMENT <br>
                                </td>
                                <td class="text-right">
                                    <?php echo number_format($Gt_inv, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($BiayaBank, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($TotalCashBank, 2, ',', '.'); ?> <br>
                                </td>
                            </tr>
                            <tr class="text-center">
                                <td colspan="5">
                                    <i><?php echo terbilang($TotalCashBank); ?></i>
                                </td>
                            </tr>
                        </foot>
                    </table>
                <?php
                }

                //PRELIM AUTO VOUCHER
                else if ($TypeVoucher == 3) {
                ?>
                    <table class="table text-sm table-sm" style="width: 100%;">
                        <thead>
                            <tr style="background-color: #08204d;" class="text-white">
                                <th>No</th>
                                <th>Code</th>
                                <th>Group</th>
                                <th>Description</th>
                                <th>Payee</th>
                                <th>Account</th>
                                <th class="text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $q23 = mysqli_query($koneksi, "SELECT
                                                                tr_finance_invtagihan.IdTransaksi
                                                            FROM
                                                                tr_finance_invtagihan
                                                            WHERE
                                                                tr_finance_invtagihan.IdVoucherHd = '" . $IdVoucherHd . "' AND
                                                                tr_finance_invtagihan.StatusFinInvTag = 'd'
                                                        ");
                            $data_q23 = mysqli_fetch_assoc($q23);
                            $IdTransaksi = $data_q23['IdTransaksi'];

                            $Pecah23 = explode("/", $IdTransaksi);
                            $IdPrelimTgl = $Pecah23[1];

                            //echo 'IdPrelimTgl = '.$IdPrelimTgl.'<br>';

                            $q24 = mysqli_query($koneksi, "SELECT
                                                                tr_prelim_request_dt.IdMsPrelim,
                                                                tr_prelim_request_dt.JumlahKeluar,
                                                                ms_project_prelim.NmMsPrelim,
                                                                ms_project_prelim.KdCoaDetail AS KdCoaAcc,
                                                                mscoa4_detail.NmCoaDetail AS NmCoaAcc,
                                                                tr_prelim_1.NmPenerima,
                                                                tr_prelim_request_dt.KetPrelimReq
                                                            FROM
                                                                tr_prelim,
                                                                tr_prelim_1,
                                                                tr_prelim_request_dt,
                                                                ms_project_prelim,
                                                                mscoa4_detail
                                                            WHERE
                                                                tr_prelim.IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                                tr_prelim.IdPrelimTgl = tr_prelim_1.IdPrelimTgl AND
                                                                tr_prelim_1.IdPrelim1 = tr_prelim_request_dt.IdPrelim1 AND
                                                                tr_prelim.StatusTrPrelim in('f','g','h') AND
                                                                tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim AND
                                                                ms_project_prelim.KdCoaDetail = mscoa4_detail.KdCoaDetail AND
                                                                tr_prelim_request_dt.StatusPrelimReq = 'a'
                                                        ");
                            $no = 1;
                            $Gt_inv = 0;
                            while ($data_q24 = mysqli_fetch_assoc($q24)) {
                                $IdMsPrelim = $data_q24['IdMsPrelim'];
                                $JumlahKeluar = $data_q24['JumlahKeluar'];
                                $NmMsPrelim  = $data_q24['NmMsPrelim'];
                                $KdCoaAcc  = $data_q24['KdCoaAcc'];
                                $NmCoaAcc = $data_q24['NmCoaAcc'];
                                $NmPenerima = $data_q24['NmPenerima'];
                                $KetPrelimReq= $data_q24['KetPrelimReq'];

                                $Gt_inv = $Gt_inv + $JumlahKeluar;

                            ?>
                                <tr>
                                    <td><?php echo $no; ?></td>
                                    <td><?php echo $IdMsPrelim; ?></td>
                                    <td><?php echo $NmMsPrelim; ?></td>
                                    <td><?php echo $KetPrelimReq; ?></td>
                                    <td><?php echo $NmPenerima; ?></td>
                                    <td><?php echo $KdCoaAcc . ' - ' . $NmCoaAcc; ?></td>
                                    <td class="text-right"><?php echo number_format($JumlahKeluar, 2, ',', '.'); ?></td>
                                </tr>
                            <?php
                                $no++;
                            }
                            ?>
                        </tbody>
                        <foot>
                            <tr class="text-bold">
                                <td colspan="5">TOTAL AMOUNT</td>
                                <td class="text-right">
                                    <?php echo number_format($Gt_inv, 2, ',', '.'); ?>
                                </td>
                            </tr>
                            <tr class="text-right">
                                <td colspan="6">
                                    <i><?php echo terbilang($TotalCashBank); ?></i>
                                </td>
                            </tr>
                        </foot>


                    </table>
                <?php
                }
                ?>

                <br>
                <br>

                <?php
                //mengambil pihak-pihak terkait
                //YANTI
                $q5 = mysqli_query($koneksi, "SELECT
                                                    tr_prelim.InputBy AS CreateBy,
                                                    tr_prelim.InputDate AS CreateDate
                                                FROM
                                                    tr_prelim
                                                WHERE
                                                    tr_prelim.IdPrelimTgl = '$IdPrelimTgl'
                                            ");
                $data_q5 = mysqli_fetch_assoc($q5);
                $CreateBy = $data_q5['CreateBy'];
                $CreateDate = $data_q5['CreateDate'];

                $v1 = mysqli_query($koneksi, "SELECT
                                                    UserName AS NamaYangCreate,
                                                    SignFile AS SignYangCreate
                                                FROM
                                                    ms_user
                                                WHERE
                                                    UserId = '" . $CreateBy . "' 
                                            ");
                $data_v1 = mysqli_fetch_array($v1);
                $NamaYangCreate = $data_v1['NamaYangCreate'];
                $SignYangCreate = $data_v1['SignYangCreate'];

                //FINANCE APPROVE
                $v2 = mysqli_query($koneksi, "SELECT
                                                    UserName AS NamaFinAppr,
                                                    SignFile AS SignFinAppr
                                                FROM
                                                    ms_user
                                                WHERE
                                                    UserId = '" . $FinAppBy . "' 
                                            ");
                $data_v2 = mysqli_fetch_array($v2);
                $NamaFinAppr = $data_v2['NamaFinAppr'];
                $SignFinAppr = $data_v2['SignFinAppr'];






                ?>

                <!-- table tandatangan -->
                <div class="row">
                    <div class="col-sm">
                        <div class="row">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <td style="width: 33%;">
                                            Created By,
                                            <br>
                                            <br>
                                            <img src="../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangCreate; ?>" width="100px" height="100px">
                                            <br>
                                            <b><?php echo ucwords($NamaYangCreate); ?></b><br><i><?php echo $CreateDate; ?></i>
                                        </td>

                                        <td style="width: 33%;">
                                            Approve By,
                                            <br>
                                            <br>
                                            <img src="../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFinAppr; ?>" width="100px" height="100px">
                                            <br>
                                            <b><?php echo ucwords($NamaFinAppr); ?></b><br><i><?php echo $FinAppDate; ?></i>
                                        </td>

                                        <td style="width: 33%;">
                                            Finance By,
                                            <br>
                                            <br>
                                            <br>
                                            <br>
                                            <br>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="width: 33%;">
                                            Received By,
                                            <br>
                                            <br>
                                            <br>
                                            <br>
                                            <br>
                                        </td>
                                        <td style="width: 33%;">
                                            Director,
                                            <br>
                                            <br>
                                            <br>
                                            <br>
                                            <br>
                                        </td>
                                        <td style="width: 33%;">
                                            <div class=" text-center">
                                                <img src="../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdVoucherHd; ?>"><br>
                                                Print @ <?php echo date('l, d-m-Y  H:i:s'); ?>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </body>

<?php
}
?>