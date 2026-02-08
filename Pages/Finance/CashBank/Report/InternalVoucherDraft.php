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

error_reporting(0);

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/CompressImage.php');
include('../../../../Function/Terbilang.php');

$IdIntTrans = $_GET['detail_1'];

$q1 = mysqli_query($koneksi, "SELECT
                                    tr_internaltransfer.TglIntTrans,
                                    tr_internaltransfer.CashBankAsal,
                                    tr_internaltransfer.CashBankAsalDetail,
                                    tr_internaltransfer.CashBankTujuan,
                                    tr_internaltransfer.CashBankTujuanDetail,
                                    tr_internaltransfer.JumlahIntTrans,
                                    tr_internaltransfer.KdCoaCost,
                                    tr_internaltransfer.JumlahCost,
                                    tr_internaltransfer.BebanBiayaKe,
                                    tr_internaltransfer.KetIntTrans,
                                    tr_internaltransfer.StatusIntTrans,
                                    tr_internaltransfer.IdMsVoucher,
                                    tr_internaltransfer.LastUpdateBy,
                                    tr_internaltransfer.LastUpdateDate,
                                    tr_internaltransfer.PostBy,
                                    tr_internaltransfer.PostDate,
                                    tr_internaltransfer.ReceivedBy,
                                    tr_internaltransfer.ReceivedDate,
                                    tr_internaltransfer.TglRecIntTrans
                                FROM
                                    tr_internaltransfer
                                WHERE
                                    tr_internaltransfer.IdIntTrans  = '$IdIntTrans' AND
                                    tr_internaltransfer.StatusIntTrans in ('b','c','d','e') 
                            ");
$data_q1 = mysqli_fetch_assoc($q1);
$TglIntTrans = $data_q1['TglIntTrans'];
$JumlahIntTrans = $data_q1['JumlahIntTrans'];
$KetIntTrans = $data_q1['KetIntTrans'];
$StatusIntTrans = $data_q1['StatusIntTrans'];
$IdMsVoucher = $data_q1['IdMsVoucher'];

$CashBankAsal = $data_q1['CashBankAsal'];
$CashBankAsalDetail = $data_q1['CashBankAsalDetail'];

$CashBankTujuan = $data_q1['CashBankTujuan'];
$CashBankTujuanDetail = $data_q1['CashBankTujuanDetail'];

$KdCoaCost = $data_q1['KdCoaCost'];
$JumlahCost = $data_q1['JumlahCost'];
$BebanBiayaKe = $data_q1['BebanBiayaKe'];

//received
$TglRecIntTrans = $data_q1['TglRecIntTrans'];



if ($CashBankAsal == 'cash') {
    $q11 = mysqli_query($koneksi, "SELECT IdMsKas, NmMsKas FROM ms_kas WHERE IdMsKas = '$CashBankAsalDetail'");
    $data_q11 = mysqli_fetch_assoc($q11);
    $IdMsKasAsal = $data_q11['IdMsKas'];
    $NmMsKasAsal = $data_q11['NmMsKas'];

    $MunculAsal = $NmMsKasAsal;
    $MunculKetAsal = '';
} else {
    $q11 = mysqli_query($koneksi, "SELECT IdMsBank, NmMsBank, KetMsBank, NoRekening FROM ms_bank WHERE IdMsBank = '$CashBankAsalDetail'");
    $data_q11 = mysqli_fetch_assoc($q11);
    $IdMsBankAsal = $data_q11['IdMsBank'];
    $NmMsBankAsal = $data_q11['NmMsBank'];
    $KetMsBankAsal = $data_q11['KetMsBank'];
    $NoRekeningAsal = $data_q11['NoRekening'];

    $MunculAsal = $NmMsBankAsal . ' - ' . $NoRekeningAsal;
    $MunculKetAsal = $KetMsBankAsal;
}



if ($CashBankTujuan == 'cash') {
    $q12 = mysqli_query($koneksi, "SELECT IdMsKas, NmMsKas FROM ms_kas WHERE IdMsKas = '$CashBankTujuanDetail'");
    $data_q12 = mysqli_fetch_assoc($q12);
    $IdMsKasTujuan = $data_q12['IdMsKas'];
    $NmMsKasTujuan = $data_q12['NmMsKas'];

    $MunculTujuan = $NmMsKasTujuan;
    $MunculKetTujuan = '';
} else {
    $q12 = mysqli_query($koneksi, "SELECT IdMsBank, NmMsBank, KetMsBank, NoRekening FROM ms_bank WHERE IdMsBank = '$CashBankTujuanDetail'");
    $data_q12 = mysqli_fetch_assoc($q12);
    $IdMsBankTujuan  = $data_q12['IdMsBank'];
    $NmMsBankTujuan  = $data_q12['NmMsBank'];
    $KetMsBankTujuan  = $data_q12['KetMsBank'];
    $NoRekeningTujuan  = $data_q12['NoRekening'];

    $MunculTujuan  = $NmMsBankTujuan . ' - ' . $NoRekeningTujuan;
    $MunculKetTujuan = $KetMsBankTujuan;
}


//submit
$LastUpdateBy = $data_q1['LastUpdateBy'];
$SubmitDate = $data_q1['LastUpdateDate'];
$VouCreate = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangCreateVou,
                                            SignFile AS SignYangCreateVou
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $LastUpdateBy . "'
                                    ");
$data_VouCreate = mysqli_fetch_array($VouCreate);
$NamaYangSubmit = $data_VouCreate['NamaYangCreateVou'];
$SignYangSubmit = $data_VouCreate['SignYangCreateVou'];



$PostBy = $data_q1['PostBy'];
$PostDate = $data_q1['PostDate'];
$PostVou = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangPost,
                                            SignFile AS SignYangPost
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $PostBy . "'
                                    ");
$data_PostVou = mysqli_fetch_array($PostVou);
$NamaYangPost = $data_PostVou['NamaYangPost'];
$SignYangPost = $data_PostVou['SignYangPost'];



$ReceivedBy = $data_q1['ReceivedBy'];
$ReceivedDate = $data_q1['ReceivedDate'];
$RecVou = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangReceived,
                                            SignFile AS SignYangReceived
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $ReceivedBy . "'
                                    ");
$data_RecVou = mysqli_fetch_array($RecVou);
$NamaYangReceived = $data_RecVou['NamaYangReceived'];
$SignYangReceived = $data_RecVou['SignYangReceived'];



//echo 'IdIntTrans = ' . $IdIntTrans . '<br>';



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Draft | <?php echo $IdIntTrans; ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../../../../AdminLte3Library/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../../../AdminLte3Library/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="../../../../AdminLte3Library/plugins/fontawesome-free/css/all.min.css">
    <script src="../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>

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

<tbody>
    <div class="wrapper">
        <section class="invoice">
            <!-- header -->
            <div class="row">
                <div class="col-4">
                    <img src="../../../../Image/Tools/VukLogo.png" width="100%">
                </div>
                <div class="col-8">
                    <div class="row">
                        <div class="col-12 text-right">
                            <h3 class="text-bold">INTERNAL TRANSFER</h3>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Status
                        </div>
                        <div class="col-6 text-right">
                            <?php
                            if ($StatusIntTrans == 'b') {
                                echo 'Draft';
                            } else if ($StatusIntTrans == 'c') {
                                echo 'Draft Posted';
                            } else if ($StatusIntTrans == 'e') {
                                echo 'Voucher Issued';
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
                            <?php echo $IdIntTrans; ?>
                        </div>
                    </div>

                    <?php
                    if ($StatusIntTrans != 'a' and $StatusIntTrans != 'b' and $StatusIntTrans != 'c') {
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
                            Send Date
                        </div>
                        <div class="col-6 text-right">
                            <?php echo datetoindo($TglIntTrans); ?>
                        </div>
                    </div>





                </div>

            </div>

            <br>

            <!-- content -->
            <div class="row">
                <div class="col-sm">
                    <div class="row text-bold">
                        <div class="col-sm">
                            Transfer From
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm">
                            <?php echo strtoupper($CashBankAsal); ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm">
                            <?php echo $MunculAsal; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm">
                            <?php echo $MunculKetAsal; ?>
                        </div>
                    </div>
                </div>

                <div class="col-sm">
                    <div class="row text-bold">
                        <div class="col-sm">
                            Transfer To
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm">
                            <?php echo strtoupper($CashBankTujuan); ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm">
                            <?php echo $MunculTujuan; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm">
                            <?php echo $MunculKetTujuan; ?>
                        </div>
                    </div>
                </div>
            </div>

            <br>

            <div class="row text-bold">
                <div class="col-sm">
                    Transaction Detail
                </div>
            </div>

            <div class="row">
                <div class="col-sm-3">
                    Transfer Amount (IDR)
                </div>
                <div class="col-sm">
                    : <?php echo number_format($JumlahIntTrans, 2, ',', '.'); ?>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-3">
                    Description
                </div>
                <div class="col-sm">
                    : <?php echo $KetIntTrans; ?>
                </div>
            </div>





            <?php
            if ($StatusIntTrans == 'e') {
                if ($JumlahCost > 0) {
                    $q13 = mysqli_query($koneksi, "SELECT
                                                        NmCoaDetail AS NmCoaCost
                                                    from
                                                        mscoa4_detail
                                                    where
                                                        KdCoaDetail = '$KdCoaCost'
                    
                                                ");
                    $data_q13 = mysqli_fetch_assoc($q13);
                    $NmCoaCost = $data_q13['NmCoaCost'];
                }

            ?>
                <br>
                <div class="row text-bold">
                    <div class="col-sm">
                        Received Detail
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-3">
                        Received Date
                    </div>
                    <div class="col-sm">
                        : <?php echo datetoindo($TglRecIntTrans); ?>
                    </div>
                </div>

                <?php
                if ($JumlahCost > 0) {
                ?>
                    <div class="row">
                        <div class="col-sm-3">
                            Other Cost
                        </div>
                        <div class="col-sm">
                            : <?php echo $KdCoaCost . ' - ' . $NmCoaCost; ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3">
                            Cost Amount (IDR)
                        </div>
                        <div class="col-sm">
                            : <?php echo number_format($JumlahCost, 2, ',', '.'); ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-3">
                            Cost will debt to
                        </div>
                        <div class="col-sm">
                            :
                            <?php
                            if ($BebanBiayaKe == 'asal') {
                                echo 'Sumber Dana';
                            } else {
                                echo 'Tujuan Dana';
                            }
                            ?>
                        </div>
                    </div>
                <?php
                }


                //Journal
                ?>
                <br>
                <table class="table table-sm text-sm" style="width: 100%;">
                    <thead>
                        <tr style="background-color: #08204d;" class="text-white">
                            <th colspan="4" class="text-center">VOUCHER JOURNAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q200 = mysqli_query($koneksi, "SELECT
                                                            tr_gl_hd.IdGlHd,
                                                            tr_gl_hd.TglGlHd,
                                                            tr_gl_hd.KetGlHd,
                                                            tr_gl_hd.StatusGlHd
                                                        FROM
                                                            tr_gl_hd
                                                        WHERE
                                                            tr_gl_hd.NoRef = '$IdIntTrans'
                                                        ");

                        while ($data_q200 = mysqli_fetch_assoc($q200)) {
                            $IdGlHd = $data_q200['IdGlHd'];
                            $TglGlHd = $data_q200['TglGlHd'];
                            $KetGlHd = $data_q200['KetGlHd'];
                            $StatusGlHd = $data_q200['StatusGlHd'];



                        ?>
                            <tr class="text-bold">
                                <td><?php echo $IdGlHd; ?></td>
                                <td><?php echo datetoindo($TglGlHd); ?></td>
                                <td><?php echo $KetGlHd; ?></td>
                            </tr>

                            <?php
                            $q30 = mysqli_query($koneksi, "SELECT
                                                                    tr_gl_dt.IdGlDt,
                                                                    tr_gl_dt.KdCoaDetail,
                                                                    mscoa4_detail.NmCoaDetail,
                                                                    tr_gl_dt.Posisi,
                                                                    tr_gl_dt.NilaiDt
                                                                FROM
                                                                    tr_gl_dt,
                                                                    mscoa4_detail
                                                                WHERE
                                                                    tr_gl_dt.IdGlHd = '$IdGlHd' AND
                                                                    mscoa4_detail.KdCoaDetail = tr_gl_dt.KdCoaDetail
                                                            ");

                            while ($data_q30 = mysqli_fetch_assoc($q30)) {
                                $IdGlDt = $data_q30['IdGlDt'];
                                $KdCoaDetail = $data_q30['KdCoaDetail'];
                                $NmCoaDetail = $data_q30['NmCoaDetail'];
                                $Posisi = $data_q30['Posisi'];
                                $NilaiDt = $data_q30['NilaiDt'];

                                if ($Posisi == 'D') {
                                    $PosisiKata = '<span class="badge badge-success text-sm">Dr</span>';
                                } else {
                                    $PosisiKata = '<span class="badge badge-danger text-sm">Cr</span>';
                                }
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $IdGlDt; ?></td>
                                    <td><?php echo  $KdCoaDetail . ' - ' . $NmCoaDetail; ?></td>
                                    <td><?php echo $PosisiKata; ?></td>
                                    <td class="text-right"><?php echo number_format($NilaiDt, 2, ',', '.'); ?></td>
                                </tr>


                            <?php
                            }
                            ?>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>


            <?php
            }
            ?>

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
                                    if ($StatusIntTrans == 'b') {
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
                                    } else if ($StatusIntTrans == 'c' or $StatusIntTrans == 'd' or $StatusIntTrans == 'e') {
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
                                    if ($StatusIntTrans == 'b' or $StatusIntTrans == 'c' or $StatusIntTrans == 'd') {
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
                                    } else if ($StatusIntTrans == 'e') {
                                    ?>
                                        <td style="width: 33%;">
                                            Received By,
                                            <div class="row">
                                                <div class="col-sm">
                                                    <br>

                                                    <img src="../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangReceived; ?>" width="100px" height="100px">
                                                    <br>
                                                    <b><?php echo ucwords($NamaYangReceived); ?></b><br><i><?php echo $ReceivedDate; ?></i>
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
                                                <img src="../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdIntTrans; ?>"><br>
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
    </div>
</tbody>

</html>