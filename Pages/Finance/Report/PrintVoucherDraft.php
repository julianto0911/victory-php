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

if (!in_array('87_y', $ValidasiAccess)) {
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

    echo '';

    //mengambil data
    if ($TypeVoucher == 1) {
        //external
        $q1 = mysqli_query($koneksi, "SELECT
                                        tr_finance_voucher_hd.DateVoucherHd,
                                        ms_supplier.NmSupplier,
                                        tr_finance_voucher_hd.IdSupplier,
                                        tr_cashbank_hd.TypeCashBank AS CashOrBank,
                                        tr_cashbank_hd.KeluarMasuk,
                                        tr_cashbank_hd.TglCashBank,
                                        tr_cashbank_hd.IdMasukDana AS IdSumberDana,
                                        tr_cashbank_hd.NoReferensi,
                                        tr_cashbank_hd.TotalCashBank,
                                        tr_cashbank_hd.IdTrCashBankHd,
                                        tr_finance_voucher_hd.DoneBy AS PaidBy,
                                        tr_finance_voucher_hd.DoneDate AS PaidDate,
                                        tr_finance_voucher_hd.InputBy AS CreateBy,
                                        tr_finance_voucher_hd.InputDate AS CreateDate
                                    FROM
                                        tr_finance_voucher_hd,
                                        ms_supplier,
                                        tr_cashbank_hd
                                    WHERE
                                        tr_finance_voucher_hd.IdVoucherHd = '" . $IdVoucherHd . "' AND
                                        tr_finance_voucher_hd.IdSupplier = ms_supplier.IdSupplier AND
                                        tr_finance_voucher_hd.IdVoucherHd = tr_cashbank_hd.IdReferensi
                                    ");
    } else if ($TypeVoucher == 2) {
        //internal
        $q1 = mysqli_query($koneksi, "SELECT
                                            tr_finance_voucher_hd.DateVoucherHd,
                                            tr_finance_voucher_hd.IdSupplier,
                                            tr_finance_voucher_hd.InputBy AS CreateBy,
                                            tr_finance_voucher_hd.InputDate AS CreateDate
                                        FROM
                                            tr_finance_voucher_hd
                                        WHERE
                                            tr_finance_voucher_hd.IdVoucherHd = '" . $IdVoucherHd . "'
                                    ");
    }

    $data_q1 = mysqli_fetch_assoc($q1);
    $DateVoucherHd = $data_q1['DateVoucherHd'];

    $IdSupplierCek = $data_q1['IdSupplier'];
    if ($TypeVoucher == 1) {
        $NmSupplier = $data_q1['NmSupplier'];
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
    }

    //voucher create by
    $CreateBy = $data_q1['CreateBy'];
    $CreateDate = $data_q1['CreateDate'];

    $VouCreate = mysqli_query($koneksi, "SELECT
                                                UserName AS NamaYangCreateVou,
                                                SignFile AS SignYangCreateVou
                                            FROM
                                                ms_user
                                            WHERE
                                                UserId = '" . $CreateBy . "' 
                                        ");
    $data_VouCreate = mysqli_fetch_array($VouCreate);
    $NamaYangCreateVou = $data_VouCreate['NamaYangCreateVou'];
    $SignYangCreateVou = $data_VouCreate['SignYangCreateVou'];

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
                                <h3 class="text-bold">DRAFT VOUCHER</h3>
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
                    </div>
                </div>

                <br>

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
                                TOTAL AMOUNT
                            </td>
                            <td class="text-right">
                                <?php echo number_format($Gt_inv, 2, ',', '.'); ?>
                            </td>
                        </tr>
                        <tr class="text-right">
                            <td colspan="5">
                                <i><?php echo ucwords(terbilang($Gt_inv)); ?> Rupiah</i>
                            </td>
                        </tr>
                    </foot>
                </table>


                <br><br>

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
                                            <img src="../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangCreateVou; ?>" width="100px">
                                            <br>
                                            <b><?php echo $NamaYangCreateVou; ?></b><br><i><?php echo $CreateDate; ?></i>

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