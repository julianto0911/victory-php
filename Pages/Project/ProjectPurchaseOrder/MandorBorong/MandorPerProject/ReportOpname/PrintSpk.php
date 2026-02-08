<?php
session_start();
$UserId = $_SESSION['UserId'];
$UserName = $_SESSION['UserName'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$IdMenu = $_SESSION['IdMenu'];
$IdSysUserLoc = $_SESSION['IdSysUserLoc'];

$ValidasiAccess = $_SESSION['ValidasiAccess'];
$ValidasiInput = $_SESSION['ValidasiInput'];
$ValidasiPost = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision = $_SESSION['MyIdDivision'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');

if (!in_array('74_y', $ValidasiAccess)) {
    session_destroy();
    echo ("<script>window.location = '../../../../../../home?page=auth&0002';</script>");
    exit();
} else {
    include('../../../../../../Function/Terbilang.php');

    //memotong request url depan
    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    //echo 'var4 = '.$var4.'<br>';

    //memotong REQUEST_URI belakang
    $var2 = substr(($_SERVER['REQUEST_URI']), 35);
    //echo 'var2 = '.$var2.'<br>';

    //menggabungkan url
    $var5 = $var4 . $var2;
    //echo 'var5 = '.$var5.'<br>';	

    //untuk mendecode url yang di enrypsi
    $IdProjectDefault = $_GET['detail_1'];
    $IdSpkUpahHd = $_GET['detail_3'];
    $TabWindow = $_GET['detail_2'];
    $NmProject = $_GET['detail_4'];
    $AlmtProject = $_GET['detail_5'];

    //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
    //echo 'IdSpkUpahHd = '.$IdSpkUpahHd.'<br>';
    //echo 'NmProject = ' . $NmProject . '<br>';

    //mengambil data header
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_spk_upah_hd.IdMandor,
                                        ms_mandor.NmMandor,
                                        ms_mandor.NoHpMandor,
                                        tr_spk_upah_hd.NmPekerjaan,
                                        tr_spk_upah_hd.TglMulai,
                                        tr_spk_upah_hd.TglSelesai,
                                        tr_spk_upah_hd.KetSpkUpahHd,
                                        tr_spk_upah_hd.TotalSpk,
                                        tr_spk_upah_hd.Retensi,
                                        tr_spk_upah_hd.lastUpdateBy,
                                        tr_spk_upah_hd.lastUpdateDate,
                                        tr_spk_upah_hd.PostBy,
                                        tr_spk_upah_hd.PostDate,
                                        tr_spk_upah_hd.ApproveBy,
                                        tr_spk_upah_hd.ApproveDate,
                                        tr_spk_upah_hd.DppSpk,
                                        tr_spk_upah_hd.NilaiPpn,
                                        tr_spk_upah_hd.NilaiPph,
                                        tr_spk_upah_hd.IdPpn,
                                        tr_spk_upah_hd.IdPph
                                    FROM
                                        ms_mandor,
                                        tr_spk_upah_hd
                                    WHERE
                                        ms_mandor.IdMandor = tr_spk_upah_hd.IdMandor AND
                                        tr_spk_upah_hd.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                        tr_spk_upah_hd.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_spk_upah_hd.KdMsCoaProjectHd = 4 AND
                                        tr_spk_upah_hd.StatusSpkUpahHd  in('c','d','e') 
                                    ");

    $data_q1 = mysqli_fetch_array($q1);
    $NmMandor = $data_q1['NmMandor'];
    $IdMandor = $data_q1['IdMandor'];
    $NoHpMandor = $data_q1['NoHpMandor'];
    $NmPekerjaan = $data_q1['NmPekerjaan'];
    $TglMulai = $data_q1['TglMulai'];
    $TglSelesai = $data_q1['TglSelesai'];
    $KetSpkUpahHd = $data_q1['KetSpkUpahHd'];

    $TotalSpk = $data_q1['TotalSpk'];
    $Retensi = $data_q1['Retensi'];
    $NilaiRetensi = ceil(($TotalSpk * $Retensi) / 100);
    $TotalBesar = $TotalSpk - $NilaiRetensi;

    $lastUpdateBy = $data_q1['lastUpdateBy'];
    $lastUpdateDate = $data_q1['lastUpdateDate'];
    $PostBy = $data_q1['PostBy'];
    $PostDate = $data_q1['PostDate'];
    $ApproveBy = $data_q1['ApproveBy'];
    $ApproveDate = $data_q1['ApproveDate'];

    $DppSpk = $data_q1['DppSpk'];
    $NilaiPpn = $data_q1['NilaiPpn'];
    $NilaiPph = $data_q1['NilaiPph'];




    //pajak
    $IdPpn = $data_q1['IdPpn'];
    $qPpn = mysqli_query($koneksi, "SELECT
                                                    KetTax AS KetPpn
                                                FROM
                                                    ms_tax
                                                WHERE
                                                    ms_tax.IdTax = '" . $IdPpn . "'
                                                ");
    $data_qPpn = mysqli_fetch_array($qPpn);
    $KetPpn = $data_qPpn['KetPpn'];

    $IdPph = $data_q1['IdPph'];
    $qPph = mysqli_query($koneksi, "SELECT
                                        KetTax AS KetPph
                                    FROM
                                        ms_tax
                                    WHERE
                                        ms_tax.IdTax = '" . $IdPph . "'
                                    ");
    $data_qPph = mysqli_fetch_array($qPph);
    $KetPph = $data_qPph['KetPph'];




    //mengambil nama yang input
    $q6 = mysqli_query($koneksi, "SELECT
                                                UserName AS NamaYangInput,
                                                SignFile AS SignFileYangInput
                                            FROM
                                                ms_user
                                            WHERE
                                                UserId = '" . $PostBy . "' AND
                                                StatusUser = 'y'
                                        ");
    $data_q6 = mysqli_fetch_array($q6);
    $NamaYangInput = $data_q6['NamaYangInput'];
    $SignFileYangInput  = $data_q6['SignFileYangInput'];

    //mengambil nama
    $q4 = mysqli_query($koneksi, "SELECT
                                                UserName AS NamaYangPosting,
                                                SignFile AS SignFileYangPosting
                                            FROM
                                                ms_user
                                            WHERE
                                                UserId = '" . $PostBy . "' AND
                                                StatusUser = 'y'
                                        ");
    $data_q4 = mysqli_fetch_array($q4);
    $NamaYangPosting = $data_q4['NamaYangPosting'];
    $SignFileYangPosting  = $data_q4['SignFileYangPosting'];

    //mengambil nama
    $q5 = mysqli_query($koneksi, "SELECT
                                                UserName AS NamaYangApprove,
                                                SignFile AS SignFileYangApprove
                                            FROM
                                                ms_user
                                            WHERE
                                                UserId = '" . $ApproveBy . "' AND
                                                StatusUser = 'y'
                                        ");
    $data_q5 = mysqli_fetch_array($q5);
    $NamaYangApprove = $data_q5['NamaYangApprove'];
    $SignFileYangApprove = $data_q5['SignFileYangApprove'];

?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SPK | <?php echo $IdSpkUpahHd; ?></title>

        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <link rel="stylesheet" href="../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
        <link rel="stylesheet" href="../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
        <style>
            @media print {
                .table th {
                    background-color: #08204d !important;
                    -webkit-print-color-adjust: exact;
                }

                .invoice,
                col-12 {
                    page-break-after: always;
                    page-break-inside: avoid;
                    -webkit-column-break-inside: avoid;
                    break-inside: avoid;

                    display: block !important;
                }
            }
        </style>
        <!--
                        <style>
                            .card-header {
                                background-color: #08204d;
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
                                <h3 class="text-bold">SURAT PERINTAH KERJA</h3>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-5">

                            </div>
                            <div class="col-3 text-muted">
                                Document No
                            </div>
                            <div class="col-4 text-right">
                                <?php echo $IdSpkUpahHd; ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-5">

                            </div>
                            <div class="col-3 text-muted">
                                Pekerjaan
                            </div>
                            <div class="col-4 text-right">
                                <?php echo $NmPekerjaan; ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-5">

                            </div>
                            <div class="col-3 text-muted">
                                Tanggal Mulai
                            </div>
                            <div class="col-4 text-right">
                                <?php echo datetoindo($TglMulai); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-5">

                            </div>
                            <div class="col-3 text-muted">
                                Tanggal Selesai
                            </div>
                            <div class="col-4 text-right">
                                <?php echo datetoindo($TglSelesai); ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-5">

                            </div>
                            <div class="col-3 text-muted">
                                Retensi
                            </div>
                            <div class="col-4 text-right">
                                <?php echo $Retensi . ' %'; ?>
                            </div>
                        </div>

                    </div>
                </div>

                <br><br>

                <!-- header -->
                <div class="row invoice-info">
                    <div class="col-sm-4 invoice-col">
                        From
                        <address>
                            <strong>PT VICTORY UTAMA KARYA</strong><br>
                            Jl Prof Dr Latumeten No 33. Seasons City Unit SH/A No. 19 - 20. Jakarta Barat, 11320<br>
                            Phone: (021) 296-18073<br>
                            Email: office@victoryutamakarya.com
                        </address>
                    </div>
                    <div class="col-sm-4 invoice-col">
                        Mandor
                        <address>
                            <strong><?php echo $NmMandor . '(ID # ' . $IdMandor . ')'; ?></strong><br>
                            Mobile Phone : <?php echo $NoHpMandor; ?><br>
                        </address>
                    </div>
                    <div class="col-sm-4 invoice-col">
                        Project
                        <address>
                            <strong><?php echo $NmProject; ?></strong><br>
                            <?php echo $AlmtProject; ?>

                        </address>
                    </div>
                </div>

                <br>

                <?php
                $q4 = mysqli_query($koneksi, "SELECT
                                                    Max(RevisiKe) As MaxRev
                                                FROM
                                                    tr_spk_upah_hd
                                                WHERE
                                                    IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                    StatusSpkUpahHd = 'd'
                                            ");
                $data_q4 = mysqli_fetch_assoc($q4);
                $MaxRev = $data_q4['MaxRev'];
                ?>

                <!-- content -->
                <div class="row text-sm">
                    <div class="col-12">

                        <?php
                        //mengambil group pekerjaan
                        $q2 = mysqli_query($koneksi, "SELECT
                                                            KdPekerjaan,
                                                            NmGroup,
                                                            Urutan AS UrutanGroup
                                                        FROM
                                                            tr_spk_upah_group_dt
                                                        WHERE
                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                                        ORDER BY
                                                            Urutan
                                                        ");

                        while ($data_q2 = mysqli_fetch_assoc($q2)) {
                            $KdPekerjaan = $data_q2['KdPekerjaan'];
                            $NmGroup = $data_q2['NmGroup'];
                            $UrutanGroup = $data_q2['UrutanGroup'];

                        ?>
                            <tr>
                                <td colspan="7">
                                    <div class="callout callout-info">
                                        <h5 class="text-bold"><?php echo $UrutanGroup . '. ' . strtoupper($NmGroup); ?></h5>

                                        <p>
                                        <table class="table table-sm">
                                            <thead>
                                                <tr style="background-color: #08204d;" class="text-white">
                                                    <th>No</th>
                                                    <th>Item Pekerjaan</th>
                                                    <th>Unit</th>
                                                    <?php
                                                    for ($i = 0; $i < $MaxRev; $i++) {
                                                    ?>
                                                        <th>
                                                            <div class="row">
                                                                <?php
                                                                if ($i == 0) {
                                                                ?>
                                                                    <div class="col-sm text-center bg-danger">
                                                                        SPK INDUK
                                                                    </div>
                                                                <?php
                                                                } else {
                                                                ?>
                                                                    <div class="col-sm text-center bg-warning">
                                                                        SPK R-<?php echo $i; ?>
                                                                    </div>
                                                                <?php
                                                                }
                                                                ?>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm text-right">
                                                                    Vol
                                                                </div>
                                                                <div class="col-sm text-right">
                                                                    Unit Price
                                                                </div>
                                                                <div class="col-sm text-right">
                                                                    Subtotal
                                                                </div>
                                                            </div>
                                                        </th>
                                                    <?php
                                                    }
                                                    ?>

                                                    <th>
                                                        <div class="row">
                                                            <div class="col-sm text-center bg-success">
                                                                SPK AKHIR
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-sm text-right">
                                                                Vol
                                                            </div>
                                                            <div class="col-sm text-right">
                                                                Unit Price
                                                            </div>
                                                            <div class="col-sm text-right">
                                                                Subtotal
                                                            </div>
                                                        </div>
                                                    </th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php
                                                //mengambnil perkerjaan detail
                                                $Gt_Group = 0;

                                                $q7 = mysqli_query($koneksi, "SELECT
                                                                                    tr_spk_upah_dt.NmPekerjaan,
                                                                                    tr_spk_upah_dt.UraianPekerjaan,
                                                                                    tr_spk_upah_dt.UrutanDalamGroup,
                                                                                    ms_item_satuan.NmMsItemSat,
                                                                                    tr_spk_upah_dt.Volume,
                                                                                    tr_spk_upah_dt.HargaSatuan,
                                                                                    tr_spk_upah_dt.Subtotal,
                                                                                    tr_spk_upah_dt.IdSpkUpahDt
                                                                                FROM
                                                                                    tr_spk_upah_dt,
                                                                                    ms_item_satuan
                                                                                WHERE
                                                                                    tr_spk_upah_dt.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                    tr_spk_upah_dt.KdPekerjaan = '" . $KdPekerjaan . "' AND
                                                                                    tr_spk_upah_dt.StatusSpkUpahDt = 'b' AND
                                                                                    ms_item_satuan.IdMsItemSat = tr_spk_upah_dt.IdMsItemSat
                                                                                ORDER BY
                                                                                    tr_spk_upah_dt.UrutanDalamGroup
                                                                            ");

                                                while ($data_q7 = mysqli_fetch_assoc($q7)) {
                                                    $NmPekerjaan = $data_q7['NmPekerjaan'];
                                                    $UrutanDalamGroup = $data_q7['UrutanDalamGroup'];
                                                    $NmMsItemSat = $data_q7['NmMsItemSat'];
                                                    $UraianPekerjaan = $data_q7['UraianPekerjaan'];

                                                    $Volume = $data_q7['Volume'];
                                                    $HargaSatuan = $data_q7['HargaSatuan'];
                                                    $Subtotal = $data_q7['Subtotal'];

                                                    $Gt_Group = $Gt_Group + $Subtotal;

                                                    $IdSpkUpahDt = $data_q7['IdSpkUpahDt'];

                                                ?>

                                                    <tr>
                                                        <td><?php echo $UrutanDalamGroup; ?></td>
                                                        <td>
                                                            <?php echo ucfirst($NmPekerjaan); ?><br>
                                                            <quote class="text-muted"> <?php echo ucfirst($UraianPekerjaan); ?></quote>
                                                        </td>
                                                        <td><?php echo ucfirst($NmMsItemSat); ?></td>

                                                        <?php
                                                        for ($i = 0; $i < $MaxRev; $i++) {
                                                            //mengambil data dari tr_spk_subkon_rev_dt

                                                            $q10 = mysqli_query($koneksi, "SELECT
                                                                                tr_spk_upah_rev_dt.Volume AS VolLap_Rev,
                                                                                tr_spk_upah_rev_dt.HargaSatuan AS DppSatuan_Rev,
                                                                                tr_spk_upah_rev_dt.Subtotal AS SubTotalDpp_Rev,
                                                                                ms_item_satuan.NmMsItemSat AS NmMsItemSat_Rev
                                                                            FROM
                                                                                tr_spk_upah_rev_dt,
                                                                                ms_item_satuan
                                                                            WHERE
                                                                                tr_spk_upah_rev_dt.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                tr_spk_upah_rev_dt.Rev = '" . $i . "' AND
                                                                                tr_spk_upah_rev_dt.StatusSpkUpahDt = 'b' AND
                                                                                tr_spk_upah_rev_dt.IdSpkUpahDt = '" . $IdSpkUpahDt . "' AND
                                                                                tr_spk_upah_rev_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                                                            ");

                                                            $data_q10 = mysqli_fetch_assoc($q10);
                                                            $VolLap_Rev = $data_q10['VolLap_Rev'];
                                                            $DppSatuan_Rev = $data_q10['DppSatuan_Rev'];
                                                            $SubTotalDpp_Rev = $data_q10['SubTotalDpp_Rev'];
                                                            $NmMsItemSat_Rev  = $data_q10['NmMsItemSat_Rev'];


                                                        ?>
                                                            <?php
                                                            if ($i == 0) {
                                                                echo '<td>';
                                                            } else {
                                                                echo '<td class="align-bottom">';
                                                            }
                                                            ?>

                                                            <div class="row">
                                                                <div class="col-sm text-right">
                                                                    <?php echo number_format($VolLap_Rev, 2, ',', '.'); ?><br>
                                                                </div>
                                                                <div class="col-sm text-right">
                                                                    <?php echo number_format($DppSatuan_Rev, 2, ',', '.'); ?>
                                                                </div>
                                                                <div class="col-sm text-right">
                                                                    <?php echo number_format($SubTotalDpp_Rev, 2, ',', '.'); ?>
                                                                </div>
                                                            </div>
                                </td>
                            <?php
                                                        }
                            ?>

                            <td>
                                <div class="row">
                                    <div class="col-sm text-right">
                                        <?php echo number_format($Volume, 2, ',', '.'); ?><br>
                                    </div>
                                    <div class="col-sm text-right">
                                        <?php echo number_format($HargaSatuan, 2, ',', '.'); ?>
                                    </div>
                                    <div class="col-sm text-right">
                                        <?php echo number_format($Subtotal, 2, ',', '.'); ?>
                                    </div>
                                </div>
                            </td>

                            </tr>

                        <?php
                                                }
                        ?>

                        </tbody>
                        <foot>
                            <tr class="text-bold">
                                <td colspan="3">Group Total</td>
                                <?php
                                for ($k = 0; $k < $MaxRev; $k++) {

                                ?>
                                    <td class="text-right"></td>
                                <?php
                                }
                                ?>
                                <td class="text-right"><?php echo number_format($Gt_Group, 2, ',', '.'); ?></td>
                            </tr>
                        </foot>



                        </table>


                        </p>
                    </div>
                    </td>
                    </tr>


                <?php
                        }

                ?>

                </div>
        </div>


        <!-- footer -->
        <div class="row text-sm">
            <div class="col-12">
                <div class="callout callout-warning">
                    <table class="table table-sm">
                        <tr>
                            <td class="text-left">
                                Dasar Pengenaan Pajak <br>
                                <?php echo $KetPpn; ?> <br>
                                <?php echo $KetPph; ?> <br>
                                <b>GRAND TOTAL</b>
                            </td>
                            <?php
                            for ($i = 0; $i < $MaxRev; $i++) {
                                //mengambil data dari tr_spk_subkon_rev_hd
                                $q11 = mysqli_query($koneksi, "SELECT
                                                                            DppSpk AS TotalDpp_Rev,
                                                                            NilaiPpn AS TotalPpn_Rev,
                                                                            NilaiPph AS TotalPph_Rev,
                                                                            TotalSpk AS TotalSubkonHd_Rev
                                                                        FROM
                                                                            tr_spk_upah_rev_hd
                                                                        WHERE
                                                                            RevKe = '" . $i . "' AND
                                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                            IdProject = '" . $IdProjectDefault . "' AND
                                                                            StatusSpkUpahHd = 'b'
                                                                    ");
                                $data_q11 = mysqli_fetch_assoc($q11);
                                $TotalDpp_Rev = $data_q11['TotalDpp_Rev'];
                                $TotalPpn_Rev = $data_q11['TotalPpn_Rev'];
                                $TotalPph_Rev = $data_q11['TotalPph_Rev'];
                                $TotalSubkonHd_Rev = $data_q11['TotalSubkonHd_Rev'];

                            ?>

                                <td class="text-right">
                                    <?php echo number_format($TotalDpp_Rev, 2, ',', '.'); ?><br>
                                    <?php echo number_format($TotalPpn_Rev, 2, ',', '.'); ?><br>
                                    <?php echo number_format($TotalPph_Rev, 2, ',', '.'); ?><br>
                                    <b><?php echo number_format($TotalSubkonHd_Rev, 2, ',', '.'); ?></b>
                                </td>
                            <?php
                            }
                            ?>

                            <td class="text-right">
                                <?php echo number_format($DppSpk, 2, ',', '.'); ?><br>
                                <?php echo number_format($NilaiPpn, 2, ',', '.'); ?><br>
                                <?php echo number_format($NilaiPph, 2, ',', '.'); ?><br>
                                <b><?php echo number_format($TotalSpk, 2, ',', '.'); ?></b>
                            </td>
                        </tr>

                    </table>
                </div>
            </div>
        </div>

        <div class="row text-sm">
            <div class="col-6">
                <div class="row">
                    <div class="col-12">
                        <h6 class="text-bold">Comments or Special Instructions</h6>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        Harga yang tertera diatas belum termasuk retensi (Jika Ada).<br>
                        <?php echo $KetSpkUpahHd; ?>
                    </div>
                </div>
            </div>
        </div>
        
        </section>

        <br>

        <!-- term and cond -->
        <section class="invoice">
            <div class="row">
                <div class="col-12">
                    <b><u>Syarat dan Ketentuan Untuk Surat Perintah Kerja No <?php echo $IdSpkUpahHd; ?> : </u></b>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-12">
                    <?php
                    //mengambil term 
                    $noTerm = 1;
                    $q3 = mysqli_query($koneksi, "SELECT 
                                                                                ms_term_condition_dt.NmTermCondDt
                                                                            FROM
                                                                                tr_spk_upah_tc,
                                                                                ms_term_condition_dt
                                                                            WHERE
                                                                                tr_spk_upah_tc.IdTermCondDt = ms_term_condition_dt.IdTermCondDt AND
                                                                                tr_spk_upah_tc.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                tr_spk_upah_tc.StatusSpkUpahTc = 'b' 
                                                                            ");
                    while ($data_q3 = mysqli_fetch_array($q3)) {
                        $NmTermCondDt  = $data_q3['NmTermCondDt'];

                    ?>
                        <div class="row">
                            <div class="col-sm-1 text-right">
                                <?php echo $noTerm; ?>.
                            </div>
                            <div class="col-sm">
                                <?php echo $NmTermCondDt; ?>
                            </div>
                        </div>
                    <?php
                        $noTerm++;
                    }
                    ?>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-sm">
                    <b><i> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Surat Perintah Kerja (SPK) ini dinyatakan sah dan mengikat keduabelah pihak dan mulai berlaku setelah ditandatangani oleh para pihak. <br>
                            Dibuat dalam 2 (dua) rangkap yang masing - masing sah dan mengikat. </i></b>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-sm">
                    <div class="row">
                        <div class="col-sm">
                            Pemberi Tugas,
                            <br>
                            <br>
                            <img src="../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFileYangApprove; ?>" width="100px">
                            <br>
                            <br>
                            <b><?php echo $NamaYangApprove; ?></b><br><i>Operational Director</i>
                        </div>
                        <div class="col-sm">
                            <br>
                            <br>
                            <br>
                            <img src="../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFileYangPosting; ?>" width="100px">
                            <br>
                            <br>
                            <b><?php echo $NamaYangPosting; ?></b><br><i>Project Manager</i>
                        </div>

                        <div class="col-sm text-right">
                            Menyetujui,
                            <br>
                            <br>
                            <img src="../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFileYangInput; ?>" width="100px">
                            <br>
                            <br>
                            <b><?php echo $NamaYangInput ?></b><br><i>Quantity Surveyor</i>
                        </div>
                        <div class="col-sm text-right">
                            Penerima,
                            <br>
                            <br>
                            <br>
                            <br>
                            <br>
                            <b><?php echo $NmMandor; ?></b><br><i>Mandor</i>
                        </div>
                        <div class="col-sm text-right">
                            <img src="../../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdSpkUpahHd; ?>">
                            <br>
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
<?php
}
?>