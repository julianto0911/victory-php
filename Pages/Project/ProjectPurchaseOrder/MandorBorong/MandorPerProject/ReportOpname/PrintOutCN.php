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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/Terbilang.php');


//memotong request url depan
$IdProject = $_GET['detail_1'];
$IdSpkUpahHd = $_GET['detail_2'];
$IdOpnameUpahHd = $var6['detail_3'];
$TabWindow = $var6['detail_4'];

//echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
//echo 'IdSpkUpahHd = '.$IdSpkUpahHd.'<br>';
//echo 'IdOpnameUpahHd = '.$IdOpnameUpahHd.'<br>';
//echo 'TabWindow = '.$TabWindow.'<br>';

//mengambil data header
$q2 = mysqli_query($koneksi, "SELECT
                                        tr_opname_upah_hd.TglMulaiOpname,
                                        tr_opname_upah_hd.TglSelesaiOpname,
                                        ms_mandor.NmMandor,
                                        tr_spk_upah_hd.NmPekerjaan,
                                        tr_project.NmProject,
                                        tr_opname_upah_hd.InputBy,
                                        tr_opname_upah_hd.PostBy,
                                        tr_opname_upah_hd.ApproveBy,
                                        tr_opname_upah_hd.TglDoc,
                                        tr_opname_upah_hd.TotalPotongCn
                                    from
                                        tr_opname_upah_hd,
                                        tr_spk_upah_hd,
                                        ms_mandor,
                                        tr_project
                                    WHERE
                                        tr_opname_upah_hd.IdOpnameUpahHd = '" . $IdOpnameUpahHd . "' AND
                                        tr_opname_upah_hd.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                        tr_opname_upah_hd.StatusOpnameUpahHd = 'c' AND
                                        tr_opname_upah_hd.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                        tr_spk_upah_hd.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_spk_upah_hd.KdMsCoaProjectHd = 4 AND
                                        tr_spk_upah_hd.IdMandor = ms_mandor.IdMandor AND
                                        tr_spk_upah_hd.IdProject = tr_project.IdProject 

                                    ");

$data_q2 = mysqli_fetch_array($q2);
$TglMulaiOpname = $data_q2['TglMulaiOpname'];
$TglSelesaiOpname = $data_q2['TglSelesaiOpname'];
$NmMandor = $data_q2['NmMandor'];
$NmPekerjaan = $data_q2['NmPekerjaan'];
$NmProject = $data_q2['NmProject'];
$TglDoc = $data_q2['TglDoc'];

$InputBy = $data_q2['InputBy'];
$PostBy = $data_q2['PostBy'];
$ApproveBy = $data_q2['ApproveBy'];

$TotalPotongCn = $data_q2['TotalPotongCn'];

//mengambil NamaYangInput
$q5 = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangInput,
                                            SignFile AS SignYangInput
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $InputBy . "' 
                                    ");
$data_q5 = mysqli_fetch_array($q5);
$NamaYangInput = $data_q5['NamaYangInput'];
$SignYangInput = $data_q5['SignYangInput'];

//mengambil NamaYangPosting
$q6 = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangPosting,
                                            SignFile AS SignYangPosting
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $PostBy . "' 
                                    ");
$data_q6 = mysqli_fetch_array($q6);
$NamaYangPosting = $data_q6['NamaYangPosting'];
$SignYangPosting = $data_q6['SignYangPosting'];



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CN | <?php echo $IdSpkUpahHd; ?></title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
    <script src="../../../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>
    <style>
        @media print {
            .table th {
                background-color: #08204d !important;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>

    <!-- kertas print
                        <style media="print">
                            @page {
                                size: auto;
                            }
                        </style>
                        -->
</head>

<body>
    <div class="wrapper">
        <section class="invoice">
            <div class="row">
                <div class="col-4">
                    <img src="../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                </div>
                <div class="col-8">
                    <div class="row">
                        <div class="col-12 text-right">
                            <h3 class="text-bold">OPNAME REPORT</h3>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Project :
                        </div>
                        <div class="col-6 text-right">
                            <?php echo $NmProject; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Opname Doc No :
                        </div>
                        <div class="col-6 text-right">
                            <?php echo $IdOpnameUpahHd; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            SPK Doc No :
                        </div>
                        <div class="col-6 text-right">
                            <?php echo $IdSpkUpahHd; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Tanggal Opname :
                        </div>
                        <div class="col-6 text-right">
                            <?php echo datetoindo($TglDoc); ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Periode Pekerjaan :
                        </div>
                        <div class="col-6 text-right">
                            <?php echo datetoindo($TglMulaiOpname) . ' - ' . datetoindo($TglSelesaiOpname); ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Mandor :
                        </div>
                        <div class="col-6 text-right">
                            <?php echo $NmMandor; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-3">

                        </div>
                        <div class="col-3 text-muted">
                            Pekerjaan :
                        </div>
                        <div class="col-6 text-right">
                            <?php echo $NmPekerjaan; ?>
                        </div>
                    </div>
                </div>

            </div>

            <br>

            <div class="row">
                <div class="col-12 table-responsive">
                    <table class="table table-sm table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>SPK</th>
                                <th class="text-right">Jumlah Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $NoUrutBayar = 1;
                            $q214 = mysqli_query($koneksi, "SELECT
                                                                            tr_upah_cn_pay.IdSpkUpahHd as IdSpkUpahHd_Cn,
                                                                            tr_upah_cn_pay.JumlahBayar AS JumlahBayar_Cn
                                                                        FROM
                                                                            tr_upah_cn_pay
                                                                        WHERE
                                                                            tr_upah_cn_pay.NoTransaksi = '$IdOpnameUpahHd'
                                                                        ");

                            while ($data_q214 = mysqli_fetch_assoc($q214)) {
                                $IdSpkUpahHd_Cn = $data_q214['IdSpkUpahHd_Cn'];
                                $JumlahBayar_Cn = $data_q214['JumlahBayar_Cn'];


                                echo "
                                                        <tr>
                                                            <td>$NoUrutBayar</td>
                                                            <td>$IdSpkUpahHd_Cn</td>
                                                            <td class='text-right'>" . number_format($JumlahBayar_Cn, 2) . "</td>
                                                        </tr>
                                                        ";
                                $NoUrutBayar++;
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2">TOTAL CREDIT NOTE</th>
                                <th class='text-right'><?php echo number_format($TotalPotongCn, 2); ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <br>

            <div class="row">
                <div class="col-sm">
                    <div class="row">
                        <div class="col-sm">
                            Diajukan Oleh,
                            <br>
                            <br>
                            <br>
                            <br>
                            <br>
                            <b><?php echo $NmMandor; ?></b><br><i>Mandor</i>
                        </div>
                        <div class="col-sm">
                            Diinput Oleh,
                            <br>
                            <br>
                            <img src="../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangInput; ?>" width="150px">
                            <br>
                            <b><?php echo $NamaYangInput; ?></b><br><i>Quantity Surveyor</i>
                        </div>

                        <div class="col-sm text-right">
                            Diperiksa Oleh,
                            <br>
                            <br>
                            <img src="../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangPosting; ?>" width="150px">
                            <br>
                            <b><?php echo $NamaYangPosting ?></b><br><i>Project Manager</i>
                        </div>

                        <div class="col-sm text-right">
                            <img src="../../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdSpkUpahHd; ?>"><br>
                            Print @ <br><?php echo date('l, d-m-Y  H:i:s'); ?>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>

    <!--
                        <script>
                            window.addEventListener("load", window.print());
                        </script>
                        -->
</body>

</html>