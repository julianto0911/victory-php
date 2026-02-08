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

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');

if (in_array('8999_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
<?php
} else {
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
    $IdSpkSubkonHd = $_GET['detail_2'];
    $TabWindow = $_GET['detail_3'];
    $NmProject = $_GET['detail_4'];

    //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
    //echo 'IdSpkSubkonHd = '.$IdSpkSubkonHd.'<br>';
    //echo 'TabWindow = '.$TabWindow.'<br>';
    //echo 'NmProject = '.$NmProject.'<br>';

    //MENGAMBIL data header
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_spk_subkon_hd.ApproveBy,
                                        tr_project.AlmtProject,
                                        tr_spk_subkon_hd.TglSpkSubkonHd,
                                        tr_spk_subkon_hd.IdSupplier,
                                        ms_supplier.NmSupplier,
                                        tr_spk_subkon_hd.NmPekerjaanSubkonHd,
                                        tr_spk_subkon_hd.TglMulaiSubkonHd,
                                        tr_spk_subkon_hd.TglSelesaiSubkonHd,
                                        ms_supplier.AlmtSupplier,
                                        ms_supplier.OfficeTelp,
                                        ms_supplier.EmailVendor,
                                        tr_spk_subkon_hd.TotalDpp,
                                        tr_spk_subkon_hd.TotalPpn,
                                        tr_spk_subkon_hd.TotalPph,
                                        tr_spk_subkon_hd.TotalSubkonHd,
                                        tr_spk_subkon_hd.KetSubkonHd
                                    FROM
                                        tr_spk_subkon_hd,
                                        tr_project,
                                        ms_supplier
                                    WHERE
                                        tr_spk_subkon_hd.IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                        tr_spk_subkon_hd.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_spk_subkon_hd.IdProject =  tr_project.IdProject AND
                                        tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier

                                    ");

    $data_q1 = mysqli_fetch_array($q1);
    $ApproveBy = $data_q1['ApproveBy'];
    $AlmtProject = $data_q1['AlmtProject'];
    $TglSpkSubkonHd = $data_q1['TglSpkSubkonHd'];
    $IdSupplier = $data_q1['IdSupplier'];
    $NmSupplier = $data_q1['NmSupplier'];
    $NmPekerjaanSubkonHd = $data_q1['NmPekerjaanSubkonHd'];
    $TglMulaiSubkonHd = $data_q1['TglMulaiSubkonHd'];
    $TglSelesaiSubkonHd = $data_q1['TglSelesaiSubkonHd'];

    $AlmtSupplier = $data_q1['AlmtSupplier'];
    $OfficeTelp = $data_q1['OfficeTelp'];
    $EmailVendor   = $data_q1['EmailVendor'];

    $TotalDpp = $data_q1['TotalDpp'];
    $TotalPpn = $data_q1['TotalPpn'];
    $TotalPph = $data_q1['TotalPph'];
    $TotalSubkonHd = $data_q1['TotalSubkonHd'];

    $KetSubkonHd = $data_q1['KetSubkonHd'];




    //mengambil NamaYangApprove
    $q5 = mysqli_query($koneksi, "SELECT
                                        UserName AS NamaYangApprove,
                                        SignFile
                                    FROM
                                        ms_user
                                    WHERE
                                        UserId = '" . $ApproveBy . "' AND
                                        StatusUser = 'y'
                                ");
    $data_q5 = mysqli_fetch_array($q5);
    $NamaYangApprove = $data_q5['NamaYangApprove'];
    $SignFile = $data_q5['SignFile'];





?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SPS | <?php echo $IdSpkSubkonHd; ?></title>

        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <link rel="stylesheet" href="../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
        <link rel="stylesheet" href="../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
        <link rel="stylesheet" href="../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
        <script src="../../../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>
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
                    <div class="col-12">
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
                                    <div class="col-3">

                                    </div>
                                    <div class="col-3 text-muted">
                                        Type :
                                    </div>
                                    <div class="col-6 text-right">
                                        SPK SubKontraktor
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">

                                    </div>
                                    <div class="col-3 text-muted">
                                        No Document :
                                    </div>
                                    <div class="col-6 text-right">
                                        <?php echo $IdSpkSubkonHd; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">

                                    </div>
                                    <div class="col-3 text-muted">
                                        Tanggal Document :
                                    </div>
                                    <div class="col-6 text-right">
                                        <?php echo datetoindo($TglSpkSubkonHd); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">

                                    </div>
                                    <div class="col-3 text-muted">
                                        Pekerjaan :
                                    </div>
                                    <div class="col-6 text-right">
                                        <?php echo $NmPekerjaanSubkonHd; ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">

                                    </div>
                                    <div class="col-3 text-muted">
                                        Awal Pekerjaan :
                                    </div>
                                    <div class="col-6 text-right">
                                        <?php echo datetoindo($TglMulaiSubkonHd); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">

                                    </div>
                                    <div class="col-3 text-muted">
                                        Selesai Pekerjaan :
                                    </div>
                                    <div class="col-6 text-right">
                                        <?php echo datetoindo($TglSelesaiSubkonHd); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <br><br>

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
                        To
                        <address>
                            <strong><?php echo $NmSupplier; ?></strong><br>
                            <?php echo $AlmtSupplier; ?><br>
                            <?php echo $OfficeTelp; ?><br>
                            <?php echo $EmailVendor; ?>
                        </address>
                    </div>
                    <div class="col-sm-4 invoice-col">
                        Project
                        <address>
                            <strong><?php echo $NmProject; ?></strong><br>
                            <?php echo $AlmtProject; ?><br>
                        </address>
                    </div>
                </div>

                <br>

                <?php
                $q4 = mysqli_query($koneksi, "SELECT
                                                    Max(Rev) As MaxRev
                                                FROM
                                                    tr_spk_subkon_hd
                                                WHERE
                                                    IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                                    StatusSubkonHd in ('c','b')
                                            ");
                $data_q4 = mysqli_fetch_assoc($q4);
                $MaxRev = $data_q4['MaxRev'];

                //echo 'MaxRev = ' . $MaxRev . '<br>';

                ?>

                <div class="row">
                    <div class="col-12 table-responsive">
                        <table class="table table-sm" style="width: 100%;">
                            <thead>
                                <tr style="background-color: #08204d;" class="text-white">
                                    <th>No</th>
                                    <th>Description</th>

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
                                $no = 1;
                                $Gt_Supply = 0;
                                $Gt_Install = 0;

                                $q2 = mysqli_query($koneksi, "SELECT
                                                                    tr_spk_subkon_dt.IdSpkSubkonDt,
                                                                    tr_spk_subkon_dt.KdPekerjaanSubkonDt,
                                                                    tr_spk_subkon_dt.NmPekerjaanSubkonDt,
                                                                    tr_spk_subkon_dt.UraianSubkonDt,
                                                                    tr_spk_subkon_dt.TypePekerjaan,
                                                                    tr_spk_subkon_dt.VolSubkonDt,
                                                                    tr_spk_subkon_dt.VolLap,
                                                                    ms_item_satuan.NmMsItemSat,
                                                                    tr_spk_subkon_dt.DppSatuan,
                                                                    tr_spk_subkon_dt.AllTotalSubkonDt,
                                                                    tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt,
                                                                    tr_spk_subkon_dt.IdPpn AS IdPpnDba,
                                                                    tr_spk_subkon_dt.NilaiPpn AS NilaiPpnDba,
                                                                    tr_spk_subkon_dt.IdPph AS IdPphDba,
                                                                    tr_spk_subkon_dt.NilaiPph AS NilaiPphDba,
                                                                    tr_spk_subkon_hd.Retensi,
                                                                    tr_spk_subkon_dt.TypePekerjaan,
                                                                    Urutan
                                                                FROM
                                                                    tr_spk_subkon_dt,
                                                                    ms_item_satuan,
                                                                    tr_spk_subkon_hd
                                                                WHERE
                                                                    tr_spk_subkon_dt.IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                                                    tr_spk_subkon_dt.IdMsSatuanSubkonDt = ms_item_satuan.IdMsItemSat AND
                                                                    tr_spk_subkon_hd.IdSpkSubkonHd = tr_spk_subkon_dt.IdSpkSubkonHd AND
                                                                    tr_spk_subkon_hd.IdProject = '" . $IdProjectDefault . "' AND
                                                                    tr_spk_subkon_hd.StatusSubkonHd in('c','b')
                                                                ORDER BY
                                                                    tr_spk_subkon_dt.TypePekerjaan ASC,
                                                                    tr_spk_subkon_dt.Urutan ASC
                                                            ");

                                while ($data_q2 = mysqli_fetch_array($q2)) {
                                    $IdSpkSubkonDt = $data_q2['IdSpkSubkonDt'];
                                    $KdPekerjaanSubkonDt = $data_q2['KdPekerjaanSubkonDt'];
                                    $NmPekerjaanSubkonDt = $data_q2['NmPekerjaanSubkonDt'];
                                    $UraianSubkonDt = $data_q2['UraianSubkonDt'];

                                    $TypePekerjaan = $data_q2['TypePekerjaan'];
                                    $NmMsItemSat = $data_q2['NmMsItemSat'];
                                    $VolSubkonDt = $data_q2['VolSubkonDt'];
                                    $VolLap = $data_q2['VolLap'];
                                    $Retensi = $data_q2['Retensi'];

                                    $DppSatuan = $data_q2['DppSatuan'];
                                    $SubtotalDpp = $data_q2['AllTotalSubkonDt'];

                                    $KdMsCoaProjectDtSubkonDt = $data_q2['KdMsCoaProjectDtSubkonDt'];
                                    //$NmMsCoaProjectDt = $data_q2['NmMsCoaProjectDt'];

                                    $IdPpnDba = $data_q2['IdPpnDba'];
                                    $NilaiPpnDba = $data_q2['NilaiPpnDba'];

                                    $IdPphDba = $data_q2['IdPphDba'];
                                    $NilaiPphDba = $data_q2['NilaiPphDba'];

                                    $TypePekerjaan = $data_q2['TypePekerjaan'];
                                    $Urutan = $data_q2['Urutan'];


                                ?>
                                    <tr>
                                        <td><?php echo $Urutan; ?></td>
                                        <td class= 'col-sm-7'>
                                            <b><?php echo strtoupper($TypePekerjaan); ?></b><br>
                                            <?php echo strtoupper(strtolower($KdPekerjaanSubkonDt)) . ' - ' . ucwords($NmPekerjaanSubkonDt); ?>
                                            <br><br>
                                            <?php echo $UraianSubkonDt; ?>
                                        </td>

                                        <?php
                                        for ($i = 0; $i < $MaxRev; $i++) {
                                            //mengambil data dari tr_spk_subkon_rev_dt
                                            $q10 = mysqli_query($koneksi, "SELECT
                                                                                tr_spk_subkon_rev_dt.VolLap AS VolLap_Rev,
                                                                                tr_spk_subkon_rev_dt.DppSatuan AS DppSatuan_Rev,
                                                                                tr_spk_subkon_rev_dt.AllTotalSubkonDt AS SubTotalDpp_Rev,
                                                                                ms_item_satuan.NmMsItemSat AS NmMsItemSat_Rev
                                                                            FROM
                                                                                tr_spk_subkon_rev_dt,
                                                                                ms_item_satuan
                                                                            WHERE
                                                                                tr_spk_subkon_rev_dt.IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                                                                tr_spk_subkon_rev_dt.Rev = '" . $i . "' AND
                                                                                tr_spk_subkon_rev_dt.StatusSubkonDt = 'b' AND
                                                                                tr_spk_subkon_rev_dt.IdSpkSubkonDt = '" . $IdSpkSubkonDt . "' AND
                                                                                tr_spk_subkon_rev_dt.IdMsSatuanSubkonDt = ms_item_satuan.IdMsItemSat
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
                                                    <quote class="text-muted"><?php echo $NmMsItemSat_Rev; ?></quote>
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
                                                    <?php echo number_format($VolLap, 2, ',', '.'); ?><br>
                                                    <quote class="text-muted"><?php echo $NmMsItemSat; ?></quote>
                                                </div>
                                                <div class="col-sm text-right">
                                                    <?php echo number_format($DppSatuan, 2, ',', '.'); ?>
                                                </div>
                                                <div class="col-sm text-right">
                                                    <?php echo number_format($SubtotalDpp, 2, ',', '.'); ?>
                                                </div>
                                            </div>
                                        </td>

                                    </tr>
                                <?php
                                    $no++;
                                }

                                //mengambil koef 
                                $qppn = mysqli_query($koneksi, "SELECT
                                                                    KetTax AS KetPpn,
                                                                    KoefDpp
                                                                FROM
                                                                    ms_tax
                                                                WHERE
                                                                    IdTax = '$IdPpnDba'
                                                            ");
                                $data_qppn = mysqli_fetch_assoc($qppn);
                                $KetPpn = $data_qppn['KetPpn'];
                                $KoefDpp = $data_qppn['KoefDpp'];

                                $TotalDppLain = round($TotalDpp * $KoefDpp);

                                ?>
                            </tbody>

                            <foot>
                                <tr style="background-color: white;" class="text-bold">
                                    <td colspan="2" class="text-left">
                                        DPP Full<br>
                                        DPP Atas PPN<br>
                                        <?php echo $KetPpn; ?> <br>
                                        PPH <br>
                                        <b>GRAND TOTAL</b>
                                    </td>

                                    <?php
                                    for ($i = 0; $i < $MaxRev; $i++) {
                                        //mengambil data dari tr_spk_subkon_rev_hd
                                        $q11 = mysqli_query($koneksi, "SELECT
                                                                            TotalDpp AS TotalDpp_Rev,
                                                                            TotalPpn AS TotalPpn_Rev,
                                                                            TotalPph AS TotalPph_Rev,
                                                                            TotalSubkonHd AS TotalSubkonHd_Rev
                                                                        FROM
                                                                            tr_spk_subkon_rev_hd
                                                                        WHERE
                                                                            RevKe = '" . $i . "' AND
                                                                            IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                                                            IdProject = '" . $IdProjectDefault . "' AND
                                                                            StatusSubkonHd = 'b'
                                                                    ");
                                        $data_q11 = mysqli_fetch_assoc($q11);
                                        $TotalDpp_Rev = $data_q11['TotalDpp_Rev'];
                                        $TotalPpn_Rev = $data_q11['TotalPpn_Rev'];
                                        $TotalPph_Rev = $data_q11['TotalPph_Rev'];
                                        $TotalSubkonHd_Rev = $data_q11['TotalSubkonHd_Rev'];

                                        $TotalDppLain_Rev = $TotalDpp_Rev * $KoefDpp;

                                    ?>

                                        <td class="text-right">
                                            <?php echo number_format($TotalDpp_Rev, 2, ',', '.'); ?><br>
                                            <?php echo number_format($TotalDppLain_Rev, 2, ',', '.'); ?><br>
                                            <?php echo number_format($TotalPpn_Rev, 2, ',', '.'); ?><br>
                                            <?php echo number_format($TotalPph_Rev, 2, ',', '.'); ?><br>
                                            <b><?php echo number_format($TotalSubkonHd_Rev, 2, ',', '.'); ?></b>
                                        </td>
                                    <?php
                                    }
                                    ?>

                                    <td class="text-right">
                                        <?php echo number_format($TotalDpp, 2, ',', '.'); ?><br>
                                        <?php echo number_format($TotalDppLain, 2, ',', '.'); ?><br>
                                        <?php echo number_format($TotalPpn, 2, ',', '.'); ?><br>
                                        <?php echo number_format($TotalPph, 2, ',', '.'); ?><br>
                                        <b><?php echo number_format($TotalSubkonHd, 2, ',', '.'); ?></b>
                                    </td>
                                </tr>
                            </foot>

                        </table>
                    </div>
                </div>

                <br>

                <div class="row">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-bold">Comments or Special Instructions</h6>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <?php echo $KetSubkonHd; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <br> <br>

                <div class="row">

                    <div class="col-sm text-center">
                        Pemberi Kerja,<br>
                        <b>PT Victory Utama Karya</b>
                        <br>
                        <img src="../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFile; ?>" width="100px">
                        <br>
                        <b><?php echo $NamaYangApprove; ?></b><br><i>Operational Director</i>
                    </div>

                    <div class="col-sm text-center">
                        Penerima Kerja,<br>
                        <b><?php echo $NmSupplier; ?></b>
                        <br>
                        <br>
                        <br>
                        <br>
                        <b> &nbsp;</b><br><i>SubContractor</i>
                    </div>

                </div>

            </section>

            <!-- term and cond -->
            <section class="invoice">
                <div class="row">
                    <div class="col-12">
                        <b><u>Syarat dan Ketentuan Untuk Surat Perintah Kerja No <?php echo $IdSpkSubkonHd; ?> : </u></b>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-12">
                        <?php
                        $no = 1;
                        $q9 = mysqli_query($koneksi, "SELECT
                                                                            ms_term_condition_dt.NmTermCondDt
                                                                        FROM
                                                                            ms_term_condition_dt,
                                                                            tr_spk_subkon_tc
                                                                        WHERE
                                                                            ms_term_condition_dt.IdTermCondDt  = tr_spk_subkon_tc.IdTermCondDt AND
                                                                            tr_spk_subkon_tc.IdSpkSubkonHd = '" . $IdSpkSubkonHd . "'
                                            
                                                                        ");
                        while ($data_q9 = mysqli_fetch_array($q9)) {
                            $NmTermCondDt = $data_q9['NmTermCondDt'];
                        ?>
                            <div class="row">
                                <div class="col-sm-1">
                                    <?php echo $no; ?>
                                </div>
                                <div class="col-sm">
                                    <?php echo $NmTermCondDt; ?>
                                </div>

                            </div>
                        <?php
                            $no++;
                        }
                        ?>

                    </div>
                </div>
            </section>
        </div>
    </body>

    </html>

<?php
}

?>