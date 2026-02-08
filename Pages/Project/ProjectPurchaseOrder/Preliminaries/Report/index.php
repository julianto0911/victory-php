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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/CompressImage.php');
include('../../../../../Function/Terbilang.php');

//memotong request url depan
$var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
//echo 'var4 = '.$var4.'<br>';

//memotong REQUEST_URI belakang
$var2 = substr(($_SERVER['REQUEST_URI']), 35);
//echo 'var2 = '.$var2.'<br>';
 

$IdPrelimTgl = $_GET['detail_1'];
$IdProject = $_GET['detail_2'];
$TglDoc = $_GET['detail_3'];

//echo 'IdPrelimTgl = ' . $IdPrelimTgl . '<br>';
//echo 'IdProject = ' . $IdProject . '<br>';
//echo 'TglDoc = ' . $TglDoc . '<br>';


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Voucher | <?php echo $IdVoucherHd; ?></title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
    <script src="../../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>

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
                    <img src="../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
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


        </section>
    </div>
</body>

</html>