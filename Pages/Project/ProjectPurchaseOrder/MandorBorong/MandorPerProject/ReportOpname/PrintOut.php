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
        $var4 = substr(($_SERVER['REQUEST_URI']),0,25);
        //echo 'var4 = '.$var4.'<br>';
        
        //memotong REQUEST_URI belakang
        $var2 = substr(($_SERVER['REQUEST_URI']),35);
        //echo 'var2 = '.$var2.'<br>';
        
        //menggabungkan url
        $var5 = $var4.$var2;
        //echo 'var5 = '.$var5.'<br>';	
        
        //untuk mendecode url yang di enrypsi
        $IdProjectDefault = $_GET['detail_1'];
        $IdSpkUpahHd = $_GET['detail_2'];
        $IdOpnameUpahHd = $_GET['detail_3'];
        $TabWindow = $_GET['detail_4'];
        
        //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
        //echo 'IdSpkUpahHd = '.$IdSpkUpahHd.'<br>';
        //echo 'IdOpnameUpahHd = '.$IdOpnameUpahHd.'<br>';
        //echo 'TabWindow = '.$TabWindow.'<br>';

        //mengambil data header
        $q2 = mysqli_query($koneksi,"SELECT
                                        tr_opname_upah_hd.TglMulaiOpname,
                                        tr_opname_upah_hd.TglSelesaiOpname,
                                        ms_mandor.NmMandor,
                                        tr_spk_upah_hd.NmPekerjaan,
                                        tr_project.NmProject,
                                        tr_opname_upah_hd.InputBy,
                                        tr_opname_upah_hd.PostBy,
                                        tr_opname_upah_hd.ApproveBy,
                                        tr_opname_upah_hd.ApproveDate,
                                        tr_opname_upah_hd.TglDoc,
                                        tr_spk_upah_hd.TglMulai AS TglMulai_Project,
                                        tr_spk_upah_hd.TglSelesai AS TglSelesai_Project,
                                        ms_mandor.NoHpMandor,
                                        tr_spk_upah_hd.IdMandor,
                                        tr_project.AlmtProject,
                                        tr_opname_upah_hd.TotalOpname AS TotalDppSpkUpah,
                                        tr_spk_upah_hd.TotalSpk,
                                        tr_spk_upah_hd.DppSpk
                                    from
                                        tr_opname_upah_hd,
                                        tr_spk_upah_hd,
                                        ms_mandor,
                                        tr_project
                                    WHERE
                                        tr_opname_upah_hd.IdOpnameUpahHd = '".$IdOpnameUpahHd."' AND
                                        tr_opname_upah_hd.IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                        tr_opname_upah_hd.StatusOpnameUpahHd = 'c' AND
                                        tr_opname_upah_hd.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                        tr_spk_upah_hd.IdProject = '".$IdProjectDefault."' AND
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
        $ApproveDate = $data_q2['ApproveDate']; 

        $TglMulai_Project = $data_q2['TglMulai_Project']; 
        $TglSelesai_Project = $data_q2['TglSelesai_Project']; 

        $NoHpMandor = $data_q2['NoHpMandor']; 
        $IdMandor = $data_q2['IdMandor'];

        $TotalSpk = $data_q2['TotalSpk'];

        $AlmtProject = $data_q2['AlmtProject'];

        $DppSpk = $data_q2['DppSpk'];

        $TotalDppSpkUpah = $data_q2['TotalDppSpkUpah'];


        //mengambil NamaYangInput
        $q5 = mysqli_query($koneksi,"SELECT
                                            UserName AS NamaYangInput,
                                            SignFile AS SignYangInput
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '".$InputBy."' 
                                    ");
        $data_q5 = mysqli_fetch_array($q5);                                
        $NamaYangInput = $data_q5['NamaYangInput'];
        $SignYangInput = $data_q5['SignYangInput'];

        //mengambil NamaYangPosting
        $q6 = mysqli_query($koneksi,"SELECT
                                            UserName AS NamaYangPosting,
                                            SignFile AS SignYangPosting
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '".$PostBy."' 
                                    ");
        $data_q6 = mysqli_fetch_array($q6);                                
        $NamaYangPosting = $data_q6['NamaYangPosting'];
        $SignYangPosting = $data_q6['SignYangPosting'];

        //mengambil NamaYangApprove
        $q7 = mysqli_query($koneksi,"SELECT
                                            UserName AS NamaYangApprove,
                                            SignFile AS SignYangApprove
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '".$ApproveBy."' 
                                    ");
        $data_q7 = mysqli_fetch_array($q7);                                
        $NamaYangApprove = $data_q7['NamaYangApprove'];
        $SignYangApprove = $data_q7['SignYangApprove'];
                                        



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
                        <script src="../../../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>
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
                                        <img src="../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                                    </div>
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="col-12 text-right">
                                                <h3 class= "text-bold">OPNAME REPORT</h3>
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
                                                <?php echo datetoindo($TglDoc) ;?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Periode Pekerjaan :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo datetoindo($TglMulaiOpname).' - '.datetoindo($TglSelesaiOpname); ?>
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
                                
                                <!-- table pekerjaan -->
                                <div class="row">
                                    <div class="col-12 table-responsive">
                                        <table  class="table table-hover text-sm" style="width: 100%;">
                                            <thead>
                                                <tr style="background-color: #08204d;" class="text-white">
                                                    <th>No</th>
                                                    <th>Pekerjaan</th>
                                                    <th colspan="2" class="text-center">Unit</th>
                                                    <th class="text-right">SPK</th>
                                                    <th class="text-right">Last</th>
                                                    <th class="text-right">Opname</th>
                                                    <th class="text-right">Current</th>
                                                    <th class="text-right">Sisa</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    //mengambil data
                                                    //Grandtotal
                                                    $gt_spk = 0;
                                                    $gt_last = 0;
                                                    $gt_opname = 0;
                                                    $gt_current = 0;
                                                    $gt_sisa = 0;

                                                    $no=1;
                                                    $q1 = mysqli_query($koneksi,"SELECT
                                                                                    tr_opname_upah_dt.IdOpnameUpahDt,
                                                                                    tr_spk_upah_dt.KdPekerjaan,
                                                                                    tr_spk_upah_dt.NmPekerjaan,
                                                                                    ms_item_satuan.NmMsItemSat,
                                                                                    tr_spk_upah_dt.Volume,
                                                                                    tr_spk_upah_dt.HargaSatuan,
                                                                                    tr_spk_upah_dt.IdSpkUpahDt,
                                                                                    tr_opname_upah_dt.OpnameVolume,
                                                                                    tr_spk_upah_hd.Retensi,
                                                                                    tr_spk_upah_dt.KdMsCoaProjectDt,
                                                                                    ms_coa_project_dt.NmMsCoaProjectDt,
                                                                                    tr_spk_upah_hd.TotalSpk,
                                                                                    tr_spk_upah_dt.UraianPekerjaan,
                                                                                    tr_spk_upah_group_dt.NmGroup
                                                                                FROM
                                                                                    tr_opname_upah_dt,
                                                                                    tr_spk_upah_dt,
                                                                                    ms_item_satuan,
                                                                                    tr_spk_upah_hd,
                                                                                    ms_coa_project_dt,
                                                                                    tr_spk_upah_group_dt
                                                                                WHERE
                                                                                    tr_opname_upah_dt.IdOpnameUpahHd = '".$IdOpnameUpahHd."' AND
                                                                                    tr_spk_upah_dt.IdSpkUpahDt = tr_opname_upah_dt.IdSpkUpahDt AND
                                                                                    tr_spk_upah_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat  AND
                                                                                    tr_spk_upah_dt.StatusSpkUpahDt = 'b' AND
                                                                                    tr_spk_upah_dt.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                                                                    tr_spk_upah_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                                                    tr_spk_upah_group_dt.KdPekerjaan = tr_spk_upah_dt.KdPekerjaan
                                                                                ORDER BY
                                                                                    tr_opname_upah_dt.IdOpnameUpahDt
                                                                                ");

                                                    while($data_q1 = mysqli_fetch_array($q1)){
                                                        $IdOpnameUpahDt = $data_q1['IdOpnameUpahDt'];
                                                        $KdPekerjaan = $data_q1['KdPekerjaan'];
                                                        $NmPekerjaan = $data_q1['NmPekerjaan'];
                                                        $NmMsItemSat = $data_q1['NmMsItemSat']; 
                                                        $VolSpk = $data_q1['Volume'];
                                                        $IdSpkUpahDt = $data_q1['IdSpkUpahDt'];
                                                        $VolOpname =  $data_q1['OpnameVolume'];
                                                        $HargaSatuan =  $data_q1['HargaSatuan']; 
                                                        $KdMsCoaProjectDt  =  $data_q1['KdMsCoaProjectDt']; 
                                                        $NmMsCoaProjectDt =  $data_q1['NmMsCoaProjectDt']; 
                                                        $TotalSpk =  $data_q1['TotalSpk']; 
                                                        $NmGroup= $data_q1['NmGroup'];

                                                        $UraianPekerjaan =  $data_q1['UraianPekerjaan']; 

                                                        //mengambil last vol
                                                        $q2 =  mysqli_query($koneksi,"SELECT
                                                                                    SUM(tr_opname_upah_dt.OpnameVolume) AS LastVol
                                                                                FROM
                                                                                    tr_opname_upah_dt,
                                                                                    tr_spk_upah_dt
                                                                                WHERE
                                                                                    tr_opname_upah_dt.IdSpkUpahDt = '".$IdSpkUpahDt."' AND
                                                                                    tr_opname_upah_dt.IdSpkUpahDt =  tr_spk_upah_dt.IdSpkUpahDt AND
                                                                                    tr_spk_upah_dt.IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                                                    tr_opname_upah_dt.IdOpnameUpahHd < '".$IdOpnameUpahHd."' 

                                                                            ");
                                                                            
                                                        $data_q2 = mysqli_fetch_array($q2);
                                                        $LastVol_cek = $data_q2['LastVol'];

                                                        if($LastVol_cek){
                                                        $LastVol = $LastVol_cek;
                                                        }
                                                        else {
                                                        $LastVol = 0;
                                                        }

                                                        $MaxVol = $VolSpk-$LastVol;


                                                        $VolSisa = $VolSpk-$LastVol-$VolOpname;

                                                        $SubtotalSpk = ($VolSpk*$HargaSatuan);
                                                        $SubtotalLast = ($LastVol*$HargaSatuan);
                                                        $SubtotalOpname = ($VolOpname*$HargaSatuan);
                                                        
                                                        //CURRENT
                                                        $CurrentVol = $LastVol+$VolOpname;
                                                        $CurrentSubtotal = $SubtotalLast + $SubtotalOpname;

                                                        $SubtotalSisa = $SubtotalSpk-$CurrentSubtotal;
                                                    
                                                        //PROGFRESS
                                                        $ProgLast = ($LastVol/$VolSpk)*100;
                                                        $ProgOpname = ($VolOpname/$VolSpk)*100;
                                                        $ProgCurrent = ($CurrentVol/$VolSpk)*100;
                                                        $ProgSisa = 100-$ProgCurrent;

                                                        

                                                        //HEADER
                                                        $Retensi = $data_q1['Retensi'];
                                                        $gt_spk = $TotalSpk;
                                                        $gt_last = $gt_last + $SubtotalLast;
                                                        $gt_opname = $TotalDppSpkUpah;
                                                        $gt_current = $gt_last + $gt_opname;
                                                        $gt_sisa = $DppSpk - $gt_current;

                                                        
                                                        

                                                            ?>
                                                                <tr>
                                                                    <td><?php echo $no; ?></td>
                                                                    <td>
                                                                        <quote class="text-bold"><?php echo strtoupper($NmGroup); ?></quote><br>
                                                                        <?php echo $NmPekerjaan; ?><br>
                                                                        <quote class="text-muted"><?php echo $UraianPekerjaan; ?></quote>
                                                                    </td>
                                                                    <td class="text-right">
                                                                        <?php echo $NmMsItemSat; ?><br>                                            
                                                                        <?php echo number_format($HargaSatuan,2,',','.'); ?><br>
                                                                        
                                                                    </td>
                                                                    <td>
                                                                        Volume<br>
                                                                        Subtotal<br>
                                                                        Progress %
                                                                    </td>
                                                                    <td class="text-right">
                                                                        <?php echo number_format($VolSpk,2,',','.'); ?><br>
                                                                        <?php echo number_format($SubtotalSpk,2,',','.'); ?><br>
                                                                        <quote >100
                                                                    </td>
                                                                    <td class="text-right">
                                                                        <?php echo number_format($LastVol,2,',','.'); ?><br>
                                                                        <?php echo number_format($SubtotalLast,2,',','.'); ?><br>
                                                                        <?php echo number_format($ProgLast,2,',','.'); ?>
                                                                    </td>
                                                                    <td class="text-right">
                                                                        <?php echo number_format($VolOpname,2,',','.'); ?><br>
                                                                        <?php echo number_format($SubtotalOpname,2,',','.'); ?><br>
                                                                        <?php echo number_format($ProgOpname,2,',','.'); ?>
                                                                    </td>
                                                                    <td class="text-right">
                                                                        <?php echo number_format($CurrentVol,2,',','.'); ?><br>
                                                                        <?php echo number_format($CurrentSubtotal,2,',','.'); ?><br>
                                                                        <?php echo number_format($ProgCurrent,2,',','.'); ?>
                                                                    </td>
                                                                    <td class="text-right">
                                                                    <?php echo number_format($VolSisa,2,',','.'); ?><br>
                                                                    <?php echo number_format($SubtotalSisa,2,',','.'); ?><br>
                                                                    <?php echo number_format($ProgSisa,2,',','.'); ?>
                                                                    </td>
                                                                </tr>
                                                            <?php
                                                        $no++;
                                                    }

                                                    $gt_retensi_spk = ($Retensi*$DppSpk)/100;
                                                    $gt_TotalBesar_spk = $DppSpk - $gt_retensi_spk;

                                                    $gt_retensi_last = ($Retensi*$gt_last)/100;
                                                    $gt_TotalBesar_last = $gt_last - $gt_retensi_last;

                                                    $gt_retensi_opname = (($Retensi*$gt_opname)/100);
                                                    $gt_TotalBesar_opname = $gt_opname - $gt_retensi_opname;

                                                    $gt_retensi_current = (($Retensi*$gt_current)/100);
                                                    $gt_TotalBesar_current = $gt_current - $gt_retensi_current;

                                                    $gt_retensi_sisa = $gt_retensi_spk - $gt_retensi_current;
                                                    $gt_TotalBesar_sisa = $gt_sisa - $gt_retensi_sisa;

                                                   
                                                    $ProgressYangDiakui = ($gt_opname/$DppSpk)*100;

                                                ?>

                                            </tbody>
                                            <foot>
                                                <tr class="text-bold">
                                                    <td colspan="4" class="text-right">
                                                        Total<br>
                                                        <?php echo $Retensi; ?> % Retensi<br>
                                                        TOTAL BESAR
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo number_format($DppSpk,2,',','.'); ?><br>
                                                        <?php echo number_format($gt_retensi_spk,2,',','.'); ?><br>
                                                        <?php echo number_format($gt_TotalBesar_spk,2,',','.'); ?>
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo number_format($gt_last,2,',','.'); ?><br>
                                                        <?php echo number_format($gt_retensi_last,2,',','.'); ?><br>
                                                        <?php echo number_format($gt_TotalBesar_last,2,',','.'); ?>
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo number_format($gt_opname,2,',','.'); ?><br>
                                                        <?php echo number_format($gt_retensi_opname,2,',','.'); ?><br>
                                                        <?php echo number_format($gt_TotalBesar_opname,2,',','.'); ?>
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo number_format($gt_current,2,',','.'); ?><br>
                                                        <?php echo number_format($gt_retensi_current,2,',','.'); ?><br>
                                                        <?php echo number_format($gt_TotalBesar_current,2,',','.'); ?>
                                                    </td>
                                                    <td class="text-right">
                                                        <?php echo number_format($gt_sisa,2,',','.'); ?><br>
                                                        <?php echo number_format($gt_retensi_sisa,2,',','.'); ?><br>
                                                        <?php echo number_format($gt_TotalBesar_sisa,2,',','.'); ?>
                                                    </td>
                                                <tr>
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
                                                <br>
                                                <b><?php echo $NmMandor; ?></b><br><i>Mandor</i>
                                            </div>
                                            <div class="col-sm">
                                                Diinput Oleh, 
                                                <br>
                                                <br>
                                                <img src="../../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangInput; ?>" width="150px">
                                                <br>
                                                <br>
                                                <b><?php echo $NamaYangInput; ?></b><br><i>Quantity Surveyor</i>
                                            </div>
                                            
                                            <div class="col-sm text-right">
                                                Diperiksa Oleh,
                                                <br>
                                                <br>
                                                <img src="../../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangPosting; ?>" width="150px">
                                                <br>
                                                <br>

                                                <b><?php echo $NamaYangPosting ?></b><br><i>Project Manager</i>
                                            </div>
                                            <div class="col-sm text-right">
                                                Disetujui Oleh,
                                                <br>
                                                <br>
                                                <img src="../../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangApprove; ?>" width="150px">
                                                <br>
                                                <br>

                                                <b><?php echo $NamaYangApprove; ?></b><br><i>Operational Director</i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-sm">
                                        Print @ <?php echo date('l, d-m-Y  H:i:s'); ?> 
                                    </div>
                                    <div class="col-sm text-right">
                                        <img src="../../../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdSpkUpahHd; ?>">
                                        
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
