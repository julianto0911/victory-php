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

    include('../../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../../Function/DatePendek.php');
    include('../../../../../../../../../Function/CompressImage.php');

if(!in_array('87_y',$ValidasiAccess)){
    ?>
        <div class="error-content text-center">
            <br><br>
            <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>            
            <p>If you are team member of any project, Please contact your team leader immediately.</p>
        </div>   
    <?php            
} 
else {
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
    $IdOpnameSubkonHd = $_GET['detail_3'];
    $TabWindow = $_GET['detail_4'];

    //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
    //echo 'IdSpkSubkonHd = '.$IdSpkSubkonHd.'<br>';
    //echo 'IdOpnameUpahHd = '.$IdOpnameUpahHd.'<br>';
    //echo 'TabWindow = '.$TabWindow.'<br>';

    $q2 = mysqli_query($koneksi, "SELECT
                                        tr_project.NmProject,
                                        tr_opname_subkon_hd.TglDoc,
                                        tr_opname_subkon_hd.TglMulaiOpname,
                                        tr_opname_subkon_hd.TglSelesaiOpname,
                                        ms_supplier.NmSupplier,
                                        tr_spk_subkon_hd.NmPekerjaanSubkonHd,
                                        tr_opname_subkon_hd.InputBy,
                                        tr_opname_subkon_hd.PostBy,
                                        tr_opname_subkon_hd.ApproveBy,
                                        tr_spk_subkon_hd.TglMulaiSubkonHd,
                                        tr_spk_subkon_hd.TglSelesaiSubkonHd,
                                        ms_supplier.AlmtSupplier,
                                        ms_supplier.OfficeTelp,
                                        ms_supplier.Pic,
                                        ms_supplier.PicContact,
                                        tr_project.AlmtProject,
                                        tr_opname_subkon_hd.ApproveDate AS OpnameApproveDate,
                                        tr_spk_subkon_hd.TotalDpp,
                                        tr_spk_subkon_hd.Retensi,
                                        tr_spk_subkon_hd.TotalPpn,
                                        tr_spk_subkon_hd.TotalPph
                                    FROM
                                        tr_opname_subkon_hd,
                                        tr_spk_subkon_hd,
                                        tr_project,
                                        ms_supplier
                                    WHERE
                                        tr_opname_subkon_hd.IdSpkSubkonHd = '" . $IdSpkSubkonHd . "' AND
                                        tr_opname_subkon_hd.IdOpnameSubkonHd  = '" . $IdOpnameSubkonHd . "' AND
                                        tr_opname_subkon_hd.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd AND
                                        tr_spk_subkon_hd.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_spk_subkon_hd.IdProject = tr_project.IdProject AND
                                        tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier 
                                    ");

    $data_q2 = mysqli_fetch_array($q2);
    $NmProject = $data_q2['NmProject'];
    $AlmtProject  = $data_q2['AlmtProject'];
    $TglDoc = $data_q2['TglDoc'];
    $TglMulaiOpname = $data_q2['TglMulaiOpname'];
    $TglSelesaiOpname = $data_q2['TglSelesaiOpname'];
    $NmPekerjaanSubkonHd  = $data_q2['NmPekerjaanSubkonHd'];

    $NmSupplier = $data_q2['NmSupplier'];
    $AlmtSupplier = $data_q2['AlmtSupplier'];
    $OfficeTelp = $data_q2['OfficeTelp'];
    $Pic = $data_q2['Pic'];
    $PicContact = $data_q2['PicContact'];

    $TglMulaiSubkonHd  = $data_q2['TglMulaiSubkonHd'];
    $TglSelesaiSubkonHd  = $data_q2['TglSelesaiSubkonHd'];

    $InputBy  = $data_q2['InputBy'];
    $PostBy  = $data_q2['PostBy'];
    $ApproveBy  = $data_q2['ApproveBy'];
    $OpnameApproveDate  = $data_q2['OpnameApproveDate'];

    $Retensi = $data_q2['Retensi'];
    $TotalDpp = $data_q2['TotalDpp'];
    $TotalPpn = $data_q2['TotalPpn'];
    $TotalPph = $data_q2['TotalPph'];

    //peralihan
    $TotalDppHd = $TotalDpp;


    //mengambil NamaYangInput
    $q5 = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangInput,
                                            SignFile AS SignFileYangInput
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $InputBy . "' 
                                    ");
    $data_q5 = mysqli_fetch_array($q5);
    $NamaYangInput = $data_q5['NamaYangInput'];
    $SignYangInput = $data_q5['SignFileYangInput'];

    //mengambil NamaYangPosting
    $q6 = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangPosting,
                                            SignFile AS SignFileYangPosting
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $PostBy . "' 
                                    ");
    $data_q6 = mysqli_fetch_array($q6);
    $NamaYangPosting = $data_q6['NamaYangPosting'];
    $SignYangPosting = $data_q6['SignFileYangPosting'];

    //mengambil NamaYangApprove
    $q7 = mysqli_query($koneksi, "SELECT
                                            UserName AS NamaYangApprove,
                                            SignFile AS SignFileYangApprove
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '" . $ApproveBy . "' 
                                    ");
    $data_q7 = mysqli_fetch_array($q7);
    $NamaYangApprove = $data_q7['NamaYangApprove'];
    $SignYangApprove = $data_q7['SignFileYangApprove'];




?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>OP | <?php echo $IdOpnameSubkonHd; ?></title>

        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
        <link rel="stylesheet" href="../../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
        <link rel="stylesheet" href="../../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
        <link rel="stylesheet" href="../../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
        <script src="../../../../../../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>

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
                        <img src="../../../../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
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
                                <?php echo $IdOpnameSubkonHd; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3">

                            </div>
                            <div class="col-3 text-muted">
                                SPK Doc No :
                            </div>
                            <div class="col-6 text-right">
                                <?php echo $IdSpkSubkonHd; ?>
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
                                Sub Kontraktor :
                            </div>
                            <div class="col-6 text-right">
                                <?php echo $NmSupplier; ?>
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
                                Periode Opname :
                            </div>
                            <div class="col-6 text-right">
                                <?php echo datetoindo($TglMulaiOpname) . ' - ' . datetoindo($TglSelesaiOpname); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <br>

                <!-- table pekerjaan -->


                <table class="table  text-sm" style="width: 100%;">
                    <thead>
                        <tr style="background-color: #08204d;" class="text-white">
                            <th>No</th>
                            <th colspan="2">Pekerjaan</th>
                            <th class="text-right">Surat Perintah Kerja</th>
                            <th class="text-right">Sampai Periode Lalu</th>
                            <th class="text-right">Opname saat ini</th>
                            <th class="text-right">Sampai Periode terakhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        //mengambil data
                        $no = 1;

                        $Gt_SubtotalDpp_Last = 0;
                        $Gt_SubtotalDpp_Opname = 0;

                        //pajak
                        $Gt_NilaiPpn_Last = 0;
                        $Gt_NilaiPph_Last = 0;

                        $Gt_NilaiPpn_Opname = 0;
                        $Gt_NilaiPph_Opname = 0;

                        $q1 = mysqli_query($koneksi, "SELECT
                                                                                    tr_opname_subkon_dt.IdOpnameSubkonDt,
                                                                                    tr_spk_subkon_dt.KdPekerjaanSubkonDt,
                                                                                    tr_spk_subkon_dt.NmPekerjaanSubkonDt,
                                                                                    ms_item_satuan.NmMsItemSat,
                                                                                    tr_spk_subkon_dt.VolLap AS VolSubkonDt,
                                                                                    tr_spk_subkon_dt.DppSatuan,
                                                                                    tr_spk_subkon_dt.IdSpkSubkonDt,
                                                                                    tr_opname_subkon_dt.OpnameVolumeInstall,
                                                                                    tr_spk_subkon_dt.UraianSubkonDt,
                                                                                    tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt,
                                                                                    tr_spk_subkon_dt.TypePekerjaan,
                                                                                    tr_spk_subkon_dt.AllTotalSubkonDt,
                                                                                    tr_spk_subkon_dt.NilaiPpn,
                                                                                    tr_spk_subkon_dt.NilaiPph,
                                                                                    tr_spk_subkon_dt.Urutan,
                                                                                    tr_spk_subkon_dt.IdPpn,
                                                                                    tr_spk_subkon_dt.IdPph
                                                                                FROM
                                                                                    tr_opname_subkon_dt,
                                                                                    tr_spk_subkon_dt,
                                                                                    ms_item_satuan,
                                                                                    tr_spk_subkon_hd
                                                                                WHERE
                                                                                    tr_opname_subkon_dt.IdOpnameSubkonHd = '" . $IdOpnameSubkonHd . "' AND
                                                                                    tr_spk_subkon_dt.IdSpkSubkonDt = tr_opname_subkon_dt.IdSpkSubkonDt AND
                                                                                    tr_spk_subkon_dt.IdMsSatuanSubkonDt = ms_item_satuan.IdMsItemSat  AND
                                                                                    tr_spk_subkon_dt.StatusSubkonDt = 'b' AND
                                                                                    tr_spk_subkon_dt.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd
                                                                                ORDER BY
                                                                                    tr_spk_subkon_dt.TypePekerjaan,
                                                                                    tr_spk_subkon_dt.Urutan
                                                                                ");

                        while ($data_q1 = mysqli_fetch_array($q1)) {
                            $IdOpnameSubkonDt = $data_q1['IdOpnameSubkonDt'];
                            $KdPekerjaanSubkonDt = $data_q1['KdPekerjaanSubkonDt'];
                            $NmPekerjaanSubkonDt = $data_q1['NmPekerjaanSubkonDt'];
                            $NmMsItemSat = $data_q1['NmMsItemSat'];
                            $IdSpkSubkonDt = $data_q1['IdSpkSubkonDt'];
                            $UraianSubkonDt  = $data_q1['UraianSubkonDt'];

                            $TypePekerjaan = $data_q1['TypePekerjaan'];
                            $KdMsCoaProjectDt  = $data_q1['KdMsCoaProjectDtSubkonDt'];

                            //spk
                            $Vol_Spk = $data_q1['VolSubkonDt'];
                            $DppSatuan_Spk = $data_q1['DppSatuan'];
                            $SubtotalDpp_Spk = $data_q1['AllTotalSubkonDt'];
                            $Progress_Spk = 100;

                            //pajak SPK
                            $NilaiPpn_Spk = $data_q1['NilaiPpn'];
                            $NilaiPph_Spk = $data_q1['NilaiPph'];

                            $Urutan  = $data_q1['Urutan'];

                            //last
                            $q2 =  mysqli_query($koneksi, "SELECT
                                                                                            SUM(tr_opname_subkon_dt.OpnameVolumeInstall) AS LastVolInstall
                                                                                        FROM
                                                                                            tr_opname_subkon_dt,
                                                                                            tr_spk_subkon_dt
                                                                                        WHERE
                                                                                            tr_opname_subkon_dt.IdSpkSubkonDt = '" . $IdSpkSubkonDt . "' AND
                                                                                            tr_opname_subkon_dt.IdSpkSubkonDt =  tr_spk_subkon_dt.IdSpkSubkonDt AND
                                                                                            tr_spk_subkon_dt.IdSpkSubkonHd = '" . $IdSpkSubkonHd . "'  AND 
                                                                                            tr_opname_subkon_dt.IdOpnameSubkonHd != '" . $IdOpnameSubkonHd . "'
                                                                                    ");
                            $data_q2 = mysqli_fetch_array($q2);
                            $Vol_Last_cek = $data_q2['LastVolInstall'];

                            if ($Vol_Last_cek) {
                                $Vol_Last = $Vol_Last_cek;
                                $Progress_Last = ($Vol_Last / $Vol_Spk) * 100;
                            } else {
                                $Vol_Last = 0;
                                $Progress_Last = 0;
                            }

                            $SubtotalDpp_Last = $Vol_Last * $DppSatuan_Spk;
                            $Gt_SubtotalDpp_Last = $Gt_SubtotalDpp_Last + $SubtotalDpp_Last;

                            //pajak Last
                            $NilaiPpn_Last = ($Progress_Last * $NilaiPpn_Spk) / 100;
                            $NilaiPph_Last = ($Progress_Last * $NilaiPph_Spk) / 100;
                            $Gt_NilaiPpn_Last = $Gt_NilaiPpn_Last + $NilaiPpn_Last;
                            $Gt_NilaiPph_Last = $Gt_NilaiPph_Last + $NilaiPph_Last;



                            //opname
                            $Vol_Opname_cek = $data_q1['OpnameVolumeInstall'];
                            if($Vol_Opname_cek){
                                $Vol_Opname = $Vol_Opname_cek;
                                $Progress_Opname = ($Vol_Opname/$Vol_Spk)*100;
                            }
                            else {
                                $Vol_Opname = 0;
                                $Progress_Opname = 0;
                            }
                                                                    
                            $SubtotalDpp_Opname = ($Vol_Opname * $DppSatuan_Spk);
                            $Gt_SubtotalDpp_Opname = round($Gt_SubtotalDpp_Opname + $SubtotalDpp_Opname); //ini rubah round
                            
                            

                            //pajak Opname
                            $NilaiPpn_Opname = ($Progress_Opname * $NilaiPpn_Spk) / 100;
                            $NilaiPph_Opname = ($Progress_Opname * $NilaiPph_Spk) / 100;
                            $Gt_NilaiPpn_Opname = $Gt_NilaiPpn_Opname + $NilaiPpn_Opname;
                            $Gt_NilaiPph_Opname = $Gt_NilaiPph_Opname + $NilaiPph_Opname;


                            //current
                            $Vol_Current = $Vol_Last + $Vol_Opname;
                            $SubtotalDpp_Current = $SubtotalDpp_Last + $SubtotalDpp_Opname;
                            $Progress_Current = $Progress_Last + $Progress_Opname;
                            $Gt_SubtotalDpp_Current = $Gt_SubtotalDpp_Last + $Gt_SubtotalDpp_Opname;

                            //pajak Current
                            $NilaiPpn_Current = $NilaiPpn_Last + $NilaiPpn_Opname;
                            $NilaiPph_Current = $NilaiPph_Last + $NilaiPph_Opname;

                            //jenis Pajak
                            $IdPpn = $data_q1['IdPpn'];
                            $qPpn = mysqli_query($koneksi,"SELECT
                                                                KetTax AS KetPpn
                                                            FROM
                                                                ms_tax
                                                            WHERE
                                                                ms_tax.IdTax = '".$IdPpn."'
                                                            ");
                            $data_qPpn = mysqli_fetch_array($qPpn);
                            $KetPpn = $data_qPpn['KetPpn'];

                            $IdPph = $data_q1['IdPph'];
                            $qPph = mysqli_query($koneksi,"SELECT
                                                                KetTax AS KetPph
                                                            FROM
                                                                ms_tax
                                                            WHERE
                                                                ms_tax.IdTax = '".$IdPph."'
                                                            ");
                            $data_qPph = mysqli_fetch_array($qPph);
                            $KetPph = $data_qPph['KetPph'];




                        ?>
                            <tr>
                                <td><?php echo $Urutan; ?></td>
                                <td>
                                    <quote class="text-bold">- <?php echo strtoupper($TypePekerjaan); ?> - </quote><br>
                                    <b><?php echo $KdPekerjaanSubkonDt . ' - ' . $NmPekerjaanSubkonDt; ?></b><br><br>
                                    <quote class=""><i><?php echo $UraianSubkonDt; ?></i></quote>
                                </td>
                                <td class="text-right">
                                    vol<br>
                                    <quote class="text-muted">Unit Price</quote><br>
                                    Subtotal(DPP)<br>
                                    Progress<br>
                                    <br>
                                    <quote class="text-success"><?php echo $KetPpn; ?></quote><br>
                                    <quote class="text-danger"><?php echo $KetPph; ?></quote>
                                </td>


                                <!-- spk -->
                                <td class="text-right">
                                    <?php echo $Vol_Spk; ?><br>
                                    <quote class="text-muted"><?php echo number_format($DppSatuan_Spk, 2, ',', '.'); ?></quote><br>
                                    <?php echo number_format($SubtotalDpp_Spk, 2, ',', '.'); ?><br>
                                    <?php echo $Progress_Spk; ?> % <br>
                                    <br>
                                    <quote class="text-success"><?php echo number_format($NilaiPpn_Spk, 2, ',', '.'); ?></quote><br>
                                    <quote class="text-danger"><?php echo number_format($NilaiPph_Spk, 2, ',', '.'); ?></quote>
                                </td>


                                <!-- Last -->
                                <td class="text-right">
                                    <?php echo $Vol_Last; ?><br>
                                    <quote class="text-muted"><?php echo number_format($DppSatuan_Spk, 2, ',', '.'); ?></quote><br>
                                    <?php echo number_format($SubtotalDpp_Last, 2, ',', '.'); ?><br>
                                    <?php echo $Progress_Last; ?> %<br>
                                    <br>
                                    <quote class="text-success"><?php echo number_format($NilaiPpn_Last, 2, ',', '.'); ?></quote><br>
                                    <quote class="text-danger"><?php echo number_format($NilaiPph_Last, 2, ',', '.'); ?></quote>
                                </td>

                                <!-- Opname -->
                                <td class="text-right">
                                    <?php echo $Vol_Opname; ?><br>
                                    <quote class="text-muted"><?php echo number_format($DppSatuan_Spk, 2, ',', '.'); ?></quote><br>
                                    <?php echo number_format($SubtotalDpp_Opname, 2, ',', '.'); ?><br>
                                    <?php echo $Progress_Opname; ?> %<br>
                                    <br>
                                    <quote class="text-success"><?php echo number_format($NilaiPpn_Opname, 2, ',', '.'); ?></quote><br>
                                    <quote class="text-danger"><?php echo number_format($NilaiPph_Opname, 2, ',', '.'); ?></quote>
                                </td>

                                <!-- current -->
                                <td class="text-right">
                                    <?php echo $Vol_Current; ?><br>
                                    <?php echo number_format($DppSatuan_Spk, 2, ',', '.'); ?><br>
                                    <?php echo number_format($SubtotalDpp_Current, 2, ',', '.'); ?><br>
                                    <?php echo $Progress_Current; ?> %<br>
                                    <br>
                                    <quote class="text-success"><?php echo number_format($NilaiPpn_Current, 2, ',', '.'); ?></quote><br>
                                    <quote class="text-danger"><?php echo number_format($NilaiPph_Current, 2, ',', '.'); ?></quote>
                                </td>






                            </tr>
                        <?php
                            $no++;
                        }

                        $gt_Progress_Last =  ($Gt_SubtotalDpp_Last / $TotalDppHd) * 100;
                        $gt_Progress_Opname =  ($Gt_SubtotalDpp_Opname / $TotalDppHd) * 100;
                        $gt_Progress_Current = $gt_Progress_Last + $gt_Progress_Opname;

                        $Gt_SubtotalDpp_Current = $Gt_SubtotalDpp_Last + $Gt_SubtotalDpp_Opname;

                        //gt Pajak
                        $Gt_NilaiPpn_Current = $Gt_NilaiPpn_Last + $Gt_NilaiPpn_Opname;
                        $Gt_NilaiPph_Current = $Gt_NilaiPph_Last + $Gt_NilaiPph_Opname;

                        ?>
                    </tbody>

                    <foot>
                        <tr class="text-bold">
                            
                            <td colspan="3" class="text-left">
                                TOTAL (DPP)<br>
                                PROGRESS <br>
                                <br>
                                <quote class="text-success">PPN</quote><br>
                                <quote class="text-danger">PPh</quote>
                            </td>

                            <!-- SPK -->
                            <td class='text-right'>
                                <?php echo number_format($TotalDppHd, 2, ',', '.'); ?><br>
                                <?php echo $Progress_Spk; ?> %<br>
                                <br>
                                <quote class="text-success"><?php echo number_format($TotalPpn, 2, ',', '.'); ?></quote><br>
                                <quote class="text-danger"><?php echo number_format($TotalPph, 2, ',', '.'); ?></quote>
                            </td>

                            <!-- Last -->
                            <td class='text-right'>
                                <?php echo number_format($Gt_SubtotalDpp_Last, 2, ',', '.'); ?><br>
                                <?php echo $gt_Progress_Last; ?> %<br>
                                <br>
                                <quote class="text-success"><?php echo number_format($Gt_NilaiPpn_Last, 2, ',', '.'); ?></quote><br>
                                <quote class="text-danger"><?php echo number_format($Gt_NilaiPph_Last, 2, ',', '.'); ?></quote>
                            </td>

                            <!-- Opname -->
                            <td class='text-right'>
                                <?php echo number_format($Gt_SubtotalDpp_Opname, 2, ',', '.'); ?><br>
                                <?php echo $gt_Progress_Opname; ?> % <br>
                                <br>
                                <quote class="text-success"><?php echo number_format($Gt_NilaiPpn_Opname, 2, ',', '.'); ?></quote><br>
                                <quote class="text-danger"><?php echo number_format($Gt_NilaiPph_Opname, 2, ',', '.'); ?></quote>
                            </td>

                            <!-- Currnct -->
                            <td class='text-right'>
                                <?php echo number_format($Gt_SubtotalDpp_Current, 2, ',', '.'); ?><br>
                                <?php echo $gt_Progress_Current; ?> %<br>
                                <br>
                                <quote class="text-success"><?php echo number_format($Gt_NilaiPpn_Current, 2, ',', '.'); ?></quote><br>
                                <quote class="text-danger"><?php echo number_format($Gt_NilaiPph_Current, 2, ',', '.'); ?></quote>
                            </td>
                        </tr>

                    </foot>
                </table>

                <br>

                <!-- table tandatangan -->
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

                                <b><?php echo $NmSupplier; ?></b><br><i>Sub kontraktor</i>
                            </div>
                            <div class="col-sm">
                                Diinput Oleh,
                                <br>
                                <br>
                                <img src="../../../../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangInput; ?>" width="100px">
                                <br>
                                <b><?php echo $NamaYangInput; ?></b><br><i>Quantity Surveyor</i>
                            </div>

                            <div class="col-sm">
                                Diperiksa Oleh,
                                <br>
                                <br>
                                <img src="../../../../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangPosting; ?>" width="100px">
                                <br>
                                <b><?php echo $NamaYangPosting ?></b><br><i>Project Manager</i>
                            </div>
                            <div class="col-sm">
                                Disetujui Oleh,
                                <br>
                                <br>
                                <img src="../../../../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangApprove; ?>" width="100px">
                                <br>
                                <b><?php echo $NamaYangApprove; ?></b><br><i>Operational Director</i>
                            </div>
                            <div class="col-sm-2 text-right">
                                <img src="../../../../../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdOpnameSubkonHd; ?>"><br>
                                Print @ <?php echo date('l, d-m-Y  H:i:s'); ?>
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