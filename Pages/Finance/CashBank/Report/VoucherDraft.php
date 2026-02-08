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
 

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../includes/init.php'); // For IMAGES_BASE_PATH constant
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/CompressImage.php');
include('../../../../Function/Terbilang.php');
 

$IdNcbHd = $_GET['detail_1'];
//echo 'IdNcbHd = ' . $IdNcbHd . '<br>';

$q1 = mysqli_query($koneksi, "SELECT
                                    tr_ncb_hd.TglNcbHd,
                                    tr_ncb_hd.CashBank,
                                    tr_ncb_hd.IdCashBankDetail,
                                    tr_ncb_hd.TotalNcbHd,
                                    tr_ncb_hd.InputBy,
                                    tr_ncb_hd.InputDate,
                                    tr_ncb_hd.StatusNcbHd,
                                    tr_ncb_hd.IdMsVoucher,
                                    tr_ncb_hd.PostBy,
                                    tr_ncb_hd.PostDate,
                                    tr_ncb_hd.IdSupplier,
                                    tr_ncb_hd.TipeTransHd,
                                    tr_ncb_hd.KeluarMasuk,
                                    tr_ncb_hd.InternalMemo
                                FROM
                                    tr_ncb_hd
                                WHERE
                                    tr_ncb_hd.IdNcbHd  = '$IdNcbHd' AND
                                    tr_ncb_hd.StatusNcbHd in ('b','c','d','e')
                            ");


$data_q1 = mysqli_fetch_assoc($q1);
$TglNcbHd = $data_q1['TglNcbHd'];
$CashBank = $data_q1['CashBank'];
$IdCashBankDetail = $data_q1['IdCashBankDetail'];
$TotalNcbHd  = $data_q1['TotalNcbHd'];
$StatusNcbHd  = $data_q1['StatusNcbHd'];
$IdMsVoucher  = $data_q1['IdMsVoucher'];
$IdSupplier = $data_q1['IdSupplier'];
$TipeTransHd  = $data_q1['TipeTransHd'];

$KeluarMasuk  = $data_q1['KeluarMasuk'];
$InternalMemo = $data_q1['InternalMemo'];



// Initialize payment-related variables
$NilaiPembulatanPay = 0;
$NilaiKursPay = 0;
$KetCoa_Pembulatan = '';
$KetCoa_SelisihKurs = '';
$BiayaBankPay = 0;
$TotalBayarPay = 0;
$TglBayarPay = '';
$NoReffPay = '';
$FotoBuktiPay = '';
$InputPayBy = '';
$PostPayBy = '';
$NamaYangInputPay = '';
$SignYangInputPay = '';
$NamaYangPostPay = '';
$SignYangPostPay = '';

if ($KeluarMasuk == 'K') {
    if ($TipeTransHd == 'I') {
        $IdSupplierPecah = explode(",", $IdSupplier);
        $IdCb = $IdSupplierPecah[0];
        $IdCbDetail = $IdSupplierPecah[1];

        //echo 'IdCb = ' . $IdCb . '<br>';
        //echo 'IdCbDetail = ' . $IdCbDetail . '<br>';

        if ($IdCb == 'bank') {
            $q4 = mysqli_query($koneksi, "SELECT NmMsBank, KetMsBank, NoRekening FROM ms_bank WHERE IdMsBank = '$IdCbDetail'");
            $data_q4 = mysqli_fetch_array($q4);
            $NmMsBank = $data_q4['NmMsBank'];
            $KetMsBank = $data_q4['KetMsBank'];
            $NoRekening = $data_q4['NoRekening'];

            $NmSupplier = $NmMsBank . ' - ' . $NoRekening;
        } else if ($IdCb == 'cash') {
            $q4 = mysqli_query($koneksi, "SELECT  NmMsKas FROM ms_kas WHERE IdMsKas = '$IdCbDetail'");
            $data_q4 = mysqli_fetch_array($q4);
            $NmSupplier = $data_q4['NmMsKas'];
        }
    } else {
        if (is_numeric($IdSupplier)) {
            //echo 'Num';
            $q30 = mysqli_query($koneksi, "SELECT
                                        NmSupplier
                                    FROM
                                        ms_supplier
                                    WHERE
                                        IdSupplier = '$IdSupplier'
                                    ");
        } else {
            //echo 'mix';
            $q30 = mysqli_query($koneksi, "SELECT
                                        NmMandor AS NmSupplier
                                    FROM
                                        ms_mandor
                                    WHERE
                                        IdMandor = '$IdSupplier'
                                    ");
        }

        $data_q30 = mysqli_fetch_assoc($q30);
        $NmSupplier = $data_q30['NmSupplier'];
    }
} else if ($KeluarMasuk == 'M') {
    if (!ctype_digit($IdSupplier)) {
        $q30 = mysqli_query($koneksi, "SELECT
                                            NmCustomer AS NmSupplier
                                        FROM
                                            ms_customer
                                        WHERE
                                            IdCustomer = '$IdSupplier'
                                        ");
    }
    else {
        $q30 = mysqli_query($koneksi, "SELECT
                                            NmSupplier AS NmSupplier
                                        FROM
                                            ms_supplier
                                        WHERE
                                            IdSupplier = '$IdSupplier'
                                        ");
    }

    $data_q30 = mysqli_fetch_assoc($q30);
    $NmSupplier = $data_q30['NmSupplier'];
}



if ($CashBank == 'bank') {
    $q20 = mysqli_query($koneksi, "SELECT NmMsBank, KetMsBank, NoRekening FROM ms_bank WHERE IdMsBank = '$IdCashBankDetail'");
    $data_q20 = mysqli_fetch_array($q20);
    $NmMsBank = $data_q20['NmMsBank'];
    $KetMsBank = $data_q20['KetMsBank'];
    $NoRekening = $data_q20['NoRekening'];

    $NmCashBankDetail = $NmMsBank . ' <br> ' . $NoRekening;
} else if ($CashBank == 'kas') {
    $q20 = mysqli_query($koneksi, "SELECT  NmMsKas FROM ms_kas WHERE IdMsKas = '$IdCashBankDetail'");
    $data_q20 = mysqli_fetch_array($q20);
    $NmCashBankDetail = $data_q20['NmMsKas'];
}

//Pembuat
$SubmitBy  = $data_q1['InputBy'];
$SubmitDate  = $data_q1['InputDate'];
$VouCreate = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangCreateVou,
                                            SignFile AS SignYangCreateVou
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $SubmitBy . "'
                                    ");
$data_VouCreate = mysqli_fetch_array($VouCreate);
$NamaYangSubmit = $data_VouCreate['NamaYangCreateVou'];
$SignYangSubmit = $data_VouCreate['SignYangCreateVou'];

//Posting
$PostBy  = $data_q1['PostBy'];
$PostDate  = $data_q1['PostDate'];
$PostVou = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangPost,
                                            SignFile AS SignYangPost
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $PostBy . "'
                                    ");
$data_PostVou = mysqli_fetch_array($PostVou);
$NamaYangPost = isset($data_PostVou['NamaYangPost']) ? $data_PostVou['NamaYangPost'] : '';
$SignYangPost = isset($data_PostVou['SignYangPost']) ? $data_PostVou['SignYangPost'] : '';




if ($StatusNcbHd == 'e') {
    $q40 = mysqli_query($koneksi, "SELECT
                                        tr_ncb_payment.TglBayar AS TglBayarPay,
                                        tr_ncb_payment.InputBy AS InputPayBy,
                                        tr_ncb_payment.InputDate AS InputPayDate,
                                        tr_ncb_payment.PostBy  AS PostPayBy,
                                        tr_ncb_payment.PostDate  AS PostPayDate,
                                        tr_ncb_payment.NoReff AS NoReffPay,
                                        tr_ncb_payment.FotoBukti AS FotoBuktiPay,
                                        tr_ncb_payment.TypeKurs AS TypeKursPay,
                                        tr_ncb_payment.NilaiKurs AS NilaiKursPay,
                                        tr_ncb_payment.TypePembulatan AS TypePembulatanPay,
                                        tr_ncb_payment.NilaiPembulatan AS NilaiPembulatanPay,
                                        tr_ncb_payment.BiayaBank AS BiayaBankPay,
                                        tr_ncb_payment.TotalBayar AS TotalBayarPay
                                    FROM
                                        tr_ncb_payment
                                    WHERE
                                        tr_ncb_payment.IdNcbHd = '$IdNcbHd' AND
                                        tr_ncb_payment.StatusNcbPayment = 'b' 
                                ");
    $data_q40 = mysqli_fetch_assoc($q40);
    
    // Check if payment data exists
    if ($data_q40) {
        $TglBayarPay = isset($data_q40['TglBayarPay']) ? $data_q40['TglBayarPay'] : '';
        $InputPayBy = isset($data_q40['InputPayBy']) ? $data_q40['InputPayBy'] : '';
        $InputPayDate = isset($data_q40['InputPayDate']) ? $data_q40['InputPayDate'] : '';
        $PostPayBy = isset($data_q40['PostPayBy']) ? $data_q40['PostPayBy'] : '';
        $PostPayDate = isset($data_q40['PostPayDate']) ? $data_q40['PostPayDate'] : '';
        $NoReffPay  = isset($data_q40['NoReffPay']) ? $data_q40['NoReffPay'] : '';
        $FotoBuktiPay   = isset($data_q40['FotoBuktiPay']) ? $data_q40['FotoBuktiPay'] : '';

        //bank cost
        $BiayaBankPay   = isset($data_q40['BiayaBankPay']) ? $data_q40['BiayaBankPay'] : 0;
        $KetCoa_BiayaBank = '60004000 - Bank Charges 银行收费';

        $TotalBayarPay  = isset($data_q40['TotalBayarPay']) ? $data_q40['TotalBayarPay'] : 0;

        //selisih kurs
        $TypeKursPay   = isset($data_q40['TypeKursPay']) ? $data_q40['TypeKursPay'] : '';
        $NilaiKursPayCek   = isset($data_q40['NilaiKursPay']) ? $data_q40['NilaiKursPay'] : 0;
        if ($TypeKursPay == 'Gain') {
            $NilaiKursPay = $NilaiKursPayCek;
            $KetCoa_SelisihKurs = '70001004 - Realised Gain 收益变动';
        } else  if ($TypeKursPay == 'Loss') {
            $NilaiKursPay = 0 - $NilaiKursPayCek;
            $KetCoa_SelisihKurs = '60004002 - Realised Loss 已变现亏损';
        } else {
            $NilaiKursPay = 0;
        }

        //pembulatan
        $KetCoa_Pembulatan = '60004005 - Miscellaneous Expens 杂项开支';
        $NilaiPembulatanPayCek   = isset($data_q40['NilaiPembulatanPay']) ? $data_q40['NilaiPembulatanPay'] : 0;
        $TypePembulatanPay   = isset($data_q40['TypePembulatanPay']) ? $data_q40['TypePembulatanPay'] : '';
        if ($TypePembulatanPay == 'Plus') {
            $NilaiPembulatanPay = $NilaiPembulatanPayCek;
        } else if ($TypePembulatanPay == 'Minus') {
            $NilaiPembulatanPay = 0 - $NilaiPembulatanPayCek;
        } else {
            $NilaiPembulatanPay = 0;
        }
        
        // Get user information for payment input and post (only if we have payment data)
        if (!empty($InputPayBy)) {
            $PayInput = mysqli_query($koneksi, "SELECT
                                                    UserName AS NamaYangInputPay,
                                                    SignFile AS SignYangInputPay
                                                FROM
                                                    ms_user
                                                WHERE
                                                    UserId = '" . mysqli_real_escape_string($koneksi, $InputPayBy) . "'
                                                ");
            $data_PayInput = mysqli_fetch_array($PayInput);
            $NamaYangInputPay = isset($data_PayInput['NamaYangInputPay']) ? $data_PayInput['NamaYangInputPay'] : '';
            $SignYangInputPay = isset($data_PayInput['SignYangInputPay']) ? $data_PayInput['SignYangInputPay'] : '';
        } else {
            $NamaYangInputPay = '';
            $SignYangInputPay = '';
        }
        
        if (!empty($PostPayBy)) {
            $PayPost = mysqli_query($koneksi, "SELECT
                                                    UserName AS NamaYangPostPay,
                                                    SignFile AS SignYangPostPay
                                                FROM
                                                    ms_user
                                                WHERE
                                                    UserId = '" . mysqli_real_escape_string($koneksi, $PostPayBy) . "'
                                                ");
            $data_PayPost = mysqli_fetch_array($PayPost);
            $NamaYangPostPay = isset($data_PayPost['NamaYangPostPay']) ? $data_PayPost['NamaYangPostPay'] : '';
            $SignYangPostPay = isset($data_PayPost['SignYangPostPay']) ? $data_PayPost['SignYangPostPay'] : '';
        } else {
            $NamaYangPostPay = '';
            $SignYangPostPay = '';
        }
    } else {
        // No payment data found - keep default values (already initialized above)
        $NamaYangInputPay = '';
        $SignYangInputPay = '';
        $NamaYangPostPay = '';
        $SignYangPostPay = '';
    }
} else {
    // Initialize payment variables when status is not 'e' (completed)
    $NilaiPembulatanPay = 0;
    $NilaiKursPay = 0;
    $KetCoa_Pembulatan = '';
    $KetCoa_SelisihKurs = '';
    $BiayaBankPay = 0;
    $TotalBayarPay = 0;
    $TglBayarPay = '';
    $NoReffPay = '';
    $FotoBuktiPay = '';
    $NamaYangInputPay = '';
    $SignYangInputPay = '';
    $NamaYangPostPay = '';
    $SignYangPostPay = '';
}



//echo 'StatusNcbHd = ' . $StatusNcbHd . '<br>';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Draft | <?php echo $IdNcbHd; ?></title>
    <link rel="icon" type="image/png" href="../../../../public/images/VukLogo.png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../../../../public/AdminLte3Library/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../../../public/AdminLte3Library/dist/css/adminlte.min.css">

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

            <!-- header -->
            <div class="row">
                <div class="col-4">
                    <img src="../../../../public/images/VukLogo.png" width="100%">
                </div>
                <div class="col-8">
                    <div class="row">
                        <div class="col-12 text-right">
                            <?php
                            if ($StatusNcbHd == 'b') {
                                if ($KeluarMasuk == 'K') {
                                    echo '<h3 class="text-bold">PAYMENT VOUCHER DRAFT</h3>';
                                } else {
                                    echo '<h3 class="text-bold">RECEIPT VOUCHER DRAFT</h3>';
                                }
                            } else if ($StatusNcbHd == 'c' or $StatusNcbHd == 'd' or $StatusNcbHd == 'e') {
                                if ($KeluarMasuk == 'K') {
                                    echo '<h3 class="text-bold">PAYMENT VOUCHER</h3>';
                                } else {
                                    echo '<h3 class="text-bold">RECEIPT VOUCHER</h3>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Transaction No
                        </div>
                        <div class="col-6 text-right">
                            <?php echo $IdNcbHd; ?>
                        </div>
                    </div>

                    <?php
                    if ($StatusNcbHd != 'a' and $StatusNcbHd != 'b') {
                    ?>
                        <div class="row">
                            <div class="col-3">

                            </div>
                            <div class="col-3 text-muted">
                                Voucher No
                            </div>
                            <div class="col-6 text-right">
                                <?php echo $IdMsVoucher; ?>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Create Date
                        </div>
                        <div class="col-6 text-right">
                            <?php echo datetoindo($TglNcbHd); ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            <?php
                            if ($KeluarMasuk == 'K') {
                                echo 'Vendor';
                            } else if ($KeluarMasuk == 'M') {
                                echo 'Customer';
                            }
                            ?>
                        </div>
                        <div class="col-6 text-right">
                            <?php echo $NmSupplier; ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            <?php
                            if ($KeluarMasuk == 'K') {
                                echo 'Source of Fund';
                            } else if ($KeluarMasuk == 'M') {
                                echo 'Kas/Bank Inflow';
                            }
                            ?>
                        </div>
                        <div class="col-6 text-right">
                            <?php echo $NmCashBankDetail; ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Internal Memo
                        </div>
                        <div class="col-6 text-right">
                            <?php echo $InternalMemo; ?>
                        </div>
                    </div>

                    <?php
                    if ($StatusNcbHd == 'e') {
                    ?>

                        <div class="row">
                            <div class="col-3">

                            </div>
                            <div class="col-3 text-muted">
                                Pay Date
                            </div>
                            <div class="col-6 text-right">
                                <?php echo datetoindo($TglBayarPay); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-3">

                            </div>
                            <div class="col-3 text-muted">
                                Pay Reference
                            </div>
                            <div class="col-6 text-right">
                                <?php echo $NoReffPay; ?>
                            </div>
                        </div>


                    <?php
                    }
                    ?>

                </div>

            </div>

            <br>

            <!-- content -->
            <div class="row">
                <div class="col-sm">
                    <table class="table table-sm text-sm" style="width: 100%;">
                        <thead>
                            <tr style="background-color: #08204d;" class="text-white">
                                <th>ID</th>
                                <th>Inv No</th>
                                <th>Inv Date</th>
                                <th>Coa</th>
                                <th>Project</th>
                                <th>Description</th>
                                <th class="text-right">Inv Amount</th>
                                <th class="text-right">Paid Amount</th>
                                <th class="text-right">Balace Amount</th>
                                <th class="text-right">This Voucher</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $No = 1;
                            $q1 = mysqli_query($koneksi, "SELECT 
                                                                tr_ncb_dt.TipeTrans,
                                                                tr_ncb_dt.NoDetailTrans,
                                                                tr_ncb_dt.e_InvDate,
                                                                tr_ncb_dt.e_amount,
                                                                tr_ncb_dt.e_IdProject,
                                                                tr_ncb_dt.e_KetNcbDt,
                                                                tr_ncb_dt.KdCoaDetail,
                                                                mscoa4_detail.NmCoaDetail
                                                            FROM
                                                                tr_ncb_dt,
                                                                mscoa4_detail
                                                            WHERE
                                                                tr_ncb_dt.IdNcbHd = '$IdNcbHd' AND
                                                                tr_ncb_dt.e_amount != 0 AND
                                                                mscoa4_detail.KdCoaDetail = tr_ncb_dt.KdCoaDetail
                                                        ");

                            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                $TipeTrans = $data_q1['TipeTrans'];
                                $NoDetailTrans = $data_q1['NoDetailTrans'];
                                $KdCoaDetail  = $data_q1['KdCoaDetail'];
                                $CurrentPayment = $data_q1['e_amount'];
                                $KetNcbDt = $data_q1['e_KetNcbDt'];
                                $NmCoaDetail = $data_q1['NmCoaDetail'];


                                $q7 = mysqli_query($koneksi, "SELECT 
                                                                        SUM(e_amount) AS TotalPaid
                                                                    FROM
                                                                        tr_ncb_dt
                                                                    WHERE
                                                                        NoDetailTrans = '$NoDetailTrans' AND
                                                                        IdNcbHd != '$IdNcbHd'
                                                                    ");
                                $data_q7 = mysqli_fetch_assoc($q7);
                                $TotalPaid_cek = $data_q7['TotalPaid'];

                                if ($TotalPaid_cek > 0) {
                                    $TotalPaid =  $TotalPaid_cek;
                                } else {
                                    $TotalPaid = 0;
                                }



                                if ($KeluarMasuk == 'K') {
                                    if ($TipeTrans == 'V') {
                                        //dari table tr_finance_invtagihan
                                        $q2 = mysqli_query($koneksi, "SELECT
                                                                            tr_finance_invtagihan.InvNo,
                                                                            tr_finance_invtagihan.InvDate,
                                                                            tr_finance_invtagihan.IdProject AS IdProjectDetail,
                                                                            tr_finance_invtagihan.TotalInv
                                                                        FROM
                                                                            tr_finance_invtagihan,
                                                                            tr_project
                                                                        WHERE
                                                                            tr_finance_invtagihan.IdFinInvTag = '$NoDetailTrans' AND
                                                                            tr_finance_invtagihan.IdProject = tr_project.IdProject
                                                                            
                                                                    ");

                                        $data_q2 = mysqli_fetch_assoc($q2);
                                        $InvNo = $data_q2['InvNo'];
                                        $InvDate = $data_q2['InvDate'];
                                        $IdProjectDetail = $data_q2['IdProjectDetail'];
                                        $TotalInv = $data_q2['TotalInv'];
                                    } else if ($TipeTrans == 'E') {
                                        //expenses
                                        $InvNo = $NoDetailTrans;
                                        $InvDate = $data_q1['e_InvDate'];
                                        $IdProjectDetail = $data_q1['e_IdProject'];

                                        $NmSupplier = 'Expenses ';
                                        $TotalInv = 0;
                                    }
                                } else if ($KeluarMasuk == 'M') {
                                    if ($TipeTrans == 'C' or $TipeTrans == 'V') {
                                        $q2 = mysqli_query($koneksi, "SELECT
                                                                        tr_invoice_inflow.InvNo,
                                                                        tr_invoice_inflow.InvDate,
                                                                        tr_invoice_inflow.IdProject AS IdProjectDetail,
                                                                        tr_invoice_inflow.Amount AS TotalInv
                                                                    FROM
                                                                        tr_invoice_inflow,
                                                                        tr_project
                                                                    WHERE
                                                                        tr_invoice_inflow.IdInvInf  = '$NoDetailTrans' AND
                                                                        tr_invoice_inflow.IdProject = tr_project.IdProject
                                                                ");

                                        $data_q2 = mysqli_fetch_assoc($q2);
                                        $InvNo = $data_q2['InvNo'];
                                        $InvDate = $data_q2['InvDate'];
                                        $IdProjectDetail = $data_q2['IdProjectDetail'];
                                        $TotalInv = $data_q2['TotalInv'];
                                    } else if ($TipeTrans == 'O') {
                                        $InvNo = $NoDetailTrans;
                                        $InvDate = $data_q1['e_InvDate'];
                                        $IdProjectDetail = $data_q1['e_IdProject'];
                                    }
                                }


                                //mengambil nama project
                                $q3 = mysqli_query($koneksi, "SELECT
                                                                    tr_project.NmProject AS NmProjectDetail
                                                                FROM
                                                                    tr_project
                                                                WHERE
                                                                    tr_project.IdProject = '$IdProjectDetail'
                                                            ");
                                $data_q3 = mysqli_fetch_assoc($q3);
                                $NmProjectDetail = $data_q3['NmProjectDetail'];


                                $TotalInv = $CurrentPayment;
                                $TotalBalance = 0;
                                $TotalPaid = 0;



                                //echo 'NoDetailTrans = ' . $NoDetailTrans . '<br>';

                            ?>
                                <tr>
                                    <td scope="row"><?php echo $No; ?></td>
                                    <td><?php echo $InvNo; ?></td>
                                    <td><?php echo datetoindo($InvDate); ?></td>
                                    <td>
                                        <?php echo $KdCoaDetail; ?><br>
                                        <quote class="text-muted"><?php echo $NmCoaDetail; ?></quote>
                                    </td>
                                    <td>
                                        <?php echo '#' . $IdProjectDetail; ?><br>
                                        <qupte class="text-muted"><?php echo $NmProjectDetail; ?></qupte>
                                    </td>
                                    <td><?php echo $KetNcbDt; ?></td>
                                    <td class="text-right"><?php echo number_format($TotalInv, 2, ',', '.'); ?></td>
                                    <td class="text-right">
                                        <?php echo number_format($TotalPaid, 2, ',', '.'); ?>
                                    </td>
                                    <td class="text-right"><?php echo number_format($TotalBalance, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($CurrentPayment, 2, ',', '.'); ?></td>
                                </tr>
                            <?php
                                $No++;
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <?php
                            if ($NilaiKursPay != 0 or $NilaiKursPay != '' or $NilaiPembulatanPay != 0 or $NilaiPembulatanPay != '') {
                            ?>
                                <tr class="">
                                    <td colspan="4" class="text-right"></td>
                                    <td colspan="2" class="text-left">Amount </td>
                                    <td colspan="3"></td>
                                    <td class="text-right"><?php echo number_format($TotalNcbHd, 2, ',', '.'); ?></td>
                                </tr>
                            <?php
                            }
                            if ($BiayaBankPay > 0) {
                            ?>
                                <tr class="">
                                    <td colspan="4" class="text-right"></td>
                                    <td colspan="2" class="text-left">Bank Cost </td>
                                    <td colspan="3" class="text-left"><?php echo $KetCoa_BiayaBank; ?></td>
                                    <td class="text-right"><?php echo number_format($BiayaBankPay, 2, ',', '.'); ?></td>
                                </tr>
                            <?php
                            }
                            if ($NilaiKursPay != 0 or $NilaiKursPay != '') {

                            ?>
                                <tr class="">
                                    <td colspan="4" class="text-right"></td>
                                    <td colspan="2" class="text-left">Selisih Kurs </td>
                                    <td colspan="3" class="text-left"><?php echo $KetCoa_SelisihKurs; ?></td>
                                    <td class="text-right"><?php echo number_format($NilaiKursPay, 2, ',', '.'); ?></td>
                                </tr>
                            <?php
                            }
                            if ($NilaiPembulatanPay != 0 or $NilaiPembulatanPay != '') {
                            ?>
                                <tr class="">
                                    <td colspan="4" class="text-right"></td>
                                    <td colspan="2" class="text-left">Misc </td>
                                    <td colspan="3" class="text-left"><?php echo $KetCoa_Pembulatan; ?></td>
                                    <td class="text-right"><?php echo number_format($NilaiPembulatanPay, 2, ',', '.'); ?></td>
                                </tr>
                            <?php
                            }
                            ?>


                            <tr style="background-color: #08204d;" class="text-white">
                                <th colspan="4" class="text-right"></th>
                                <th colspan="2" class="text-left">TOTAL (Rp.)</th>
                                <th colspan="3" class="text-right"></th>



                                <?php
                                //draft
                                if ($StatusNcbHd == 'b') {

                                    if ($KeluarMasuk == 'K') {
                                        //out
                                        echo '<th class="text-right">' . number_format($TotalNcbHd, 2, ',', '.') . '</th>';
                                    } else {
                                        //in
                                        echo '<th class="text-right">' . number_format($TotalNcbHd, 2, ',', '.') . '</th>';
                                    }
                                }

                                //voucher release
                                else if ($StatusNcbHd == 'c') {
                                    if ($KeluarMasuk == 'K') {
                                        //out
                                        echo '<th class="text-right">' . number_format($TotalNcbHd, 2, ',', '.') . '</th>';
                                    } else {
                                        //in
                                        echo '<th class="text-right">' . number_format($TotalNcbHd, 2, ',', '.') . '</th>';
                                    }
                                }

                                //voucher on payment
                                else if ($StatusNcbHd == 'd') {
                                    if ($KeluarMasuk == 'K') {
                                        //out
                                        echo '<th class="text-right">' . number_format($TotalNcbHd, 2, ',', '.') . '</th>';
                                    } else {
                                        //in
                                        echo '<th class="text-right">' . number_format($TotalNcbHd, 2, ',', '.') . '</th>';
                                    }
                                }

                                //voucher paid
                                else if ($StatusNcbHd == 'e') {
                                    if ($KeluarMasuk == 'K') {
                                        //out
                                        echo '<th class="text-right">' . number_format($TotalBayarPay, 2, ',', '.') . '</th>';
                                    } else {
                                        //in
                                        echo '<th class="text-right">' . number_format($TotalNcbHd, 2, ',', '.') . '</th>';
                                    }
                                }
                                ?>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="text-center">

                <?php
                //draft
                if ($StatusNcbHd == 'b') {

                    if ($KeluarMasuk == 'K') {
                        //out
                        echo "<i>" . Terbilang($TotalNcbHd) . " Rupiah</i>";
                    } else {
                        //in
                        echo "<i>" . Terbilang($TotalNcbHd) . " Rupiah</i>";
                    }
                }

                //voucher release
                else if ($StatusNcbHd == 'c') {
                    if ($KeluarMasuk == 'K') {
                        //out
                        echo "<i>" . Terbilang($TotalNcbHd) . " Rupiah</i>";
                    } else {
                        //in
                        echo "<i>" . Terbilang($TotalNcbHd) . " Rupiah</i>";
                    }
                }

                //voucher on payment
                else if ($StatusNcbHd == 'd') {
                    if ($KeluarMasuk == 'K') {
                        //out
                        echo "<i>" . Terbilang($TotalNcbHd) . " Rupiah</i>";
                    } else {
                        //in
                        echo "<i>" . Terbilang($TotalNcbHd) . " Rupiah</i>";
                    }
                }

                //voucher paid
                else if ($StatusNcbHd == 'e') {
                    if ($KeluarMasuk == 'K') {
                        //out
                        echo "<i>" . Terbilang($TotalBayarPay) . " Rupiah</i>";
                    } else {
                        //in
                        echo "<i>" . Terbilang($TotalNcbHd) . " Rupiah</i>";
                    }
                }

                ?>
            </div>

            <br>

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
                                        <img src="../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangSubmit; ?>" width="100px" height="100px">
                                        <br>
                                        <b><?php echo ucwords($NamaYangSubmit); ?></b><br><i><?php echo $SubmitDate; ?></i>
                                    </td>
                                    <?php
                                    if ($StatusNcbHd == 'b') {
                                    ?>
                                        <td style="width: 33%;">
                                            Approve By,
                                            <br>
                                            <br>
                                            <br>
                                            <br>
                                            <br>
                                        </td>
                                    <?php
                                    } else if ($StatusNcbHd == 'c' or $StatusNcbHd == 'd' or $StatusNcbHd == 'e') {
                                    ?>
                                        <td style="width: 33%;">
                                            Approve By,
                                            <br>
                                            <br>
                                            <img src="../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangPost; ?>" width="100px" height="100px">
                                            <br>
                                            <b><?php echo ucwords($NamaYangPost); ?></b><br><i><?php echo $PostDate; ?></i>
                                        </td>
                                    <?php
                                    }
                                    ?>


                                    <?php
                                    if ($StatusNcbHd == 'b' or $StatusNcbHd == 'c' or $StatusNcbHd == 'd') {
                                    ?>
                                        <td style="width: 33%;">
                                            Finance By,
                                            <br>
                                            <br>
                                            <br>
                                            <br>
                                            <br>
                                        </td>
                                    <?php
                                    } else if ($StatusNcbHd == 'e') {
                                    ?>
                                        <td style="width: 33%;">
                                            Finance,
                                            <div class="row">
                                                <div class="col-sm">
                                                    Input By,
                                                    <br>

                                                    <img src="../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangInputPay; ?>" width="100px" height="100px">
                                                    <br>
                                                    <b><?php echo ucwords($NamaYangInputPay); ?></b><br><i><?php echo $InputPayDate; ?></i>
                                                </div>
                                                <div class="col-sm">
                                                    Post By,
                                                    <br>

                                                    <img src="../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangPostPay; ?>" width="100px" height="100px">
                                                    <br>
                                                    <b><?php echo ucwords($NamaYangPostPay); ?></b><br><i><?php echo $PostPayDate; ?></i>
                                                </div>
                                            </div>
                                        </td>
                                    <?php
                                    }
                                    ?>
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
                                            <?php
                                            if ($StatusNcbHd == 'b') {
                                            ?>
                                                <img src="../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdNcbHd; ?>"><br>
                                                Print @ <?php echo date('l, d-m-Y  H:i:s'); ?>
                                            <?php
                                            } else {
                                            ?>
                                                <img src="../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdMsVoucher; ?>"><br>
                                                Print @ <?php echo date('l, d-m-Y  H:i:s'); ?>
                                            <?php
                                            }
                                            ?>

                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </section>




        <!-- BUKTI TRANSFER -->
        <?php
        if ($StatusNcbHd == 'e') {
            $fileType = pathinfo($FotoBuktiPay, PATHINFO_EXTENSION);
        ?>
            <section class="invoice">
                <div class="row">
                    <div class="col-sm">
                        <?php
                        if ($fileType == 'pdf') {
                        ?>
                            <embed type="application/pdf"
                                src="../../../../UploadFile/Finance/BuktiTransfer/<?php echo $FotoBuktiPay; ?>"
                                style="min-height:100vh;width:100%"
                                full-frame="" internalinstanceid="21">
                            </embed>


                        <?php
                        } else {
                        ?>
                            <img src="../../../../UploadFile/Finance/BuktiTransfer/<?php echo $FotoBuktiPay; ?>" width="100%">
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </section>
        <?php
        }
        ?>
    </div>
</body>

</html>