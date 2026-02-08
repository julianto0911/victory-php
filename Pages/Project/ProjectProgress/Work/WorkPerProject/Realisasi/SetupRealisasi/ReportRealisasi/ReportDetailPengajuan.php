<?php session_start(); ?>
<style>
    .corner-ribbon {
        font-weight: bold;
        width: 200px;
        background: #e43;
        position: absolute;
        top: 25px;
        left: -50px;
        text-align: center;
        line-height: 100px;
        letter-spacing: 1px;
        color: #f0f0f0;
        transform: rotate(-45deg);
        -webkit-transform: rotate(-45deg);
    }


    /* Custom styles */

    .corner-ribbon.shadow {
    box-shadow: 0 0 3px rgba(0, 0, 0, .3);
    }


    /* Different positions */

    .corner-ribbon.top-left {
    top: -10px;
    left: -103px;
    transform: rotate(-45deg);
    -webkit-transform: rotate(-45deg);
    background-color: red;
    width: 256px;
    height: 75px;
    }

    .card {
    overflow: hidden;
    }
</style>
<?php
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];

    require_once '../../../../../../../../Library/dompdf/autoload.inc.php';
    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../Function/DatePendek.php');

    if(!in_array('35_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = '../../../../../../../../logout';</script>");
        exit();
    }
    else {
        date_default_timezone_set('Asia/Jakarta');
 
        $IdProjectDefault = $_GET['detail_1'];
        $IdTrPengajuanHd =  $_GET['detail_2'];
        $IdProjectBqHd =  $_GET['detail_3'];
        $IdSetupHd =  $_GET['detail_4'];
        $NmSetupHd =  $_GET['detail_5'];  

        //AMBIL DATA
        $q1 = mysqli_query($koneksi,"SELECT
                                        tr_project.NmProject,
                                        tr_project_pengajuanowner_hd.TglAwal,
                                        tr_project_pengajuanowner_hd.TglAkhir,
                                        tr_project_doc.KetTrProjectDoc
                                    FROM
                                        tr_project,
                                        tr_project_pengajuanowner_hd,
                                        tr_project_doc
                                    WHERE
                                        tr_project.IdProject = '".$IdProjectDefault."' AND
                                        tr_project.IdProject = tr_project_pengajuanowner_hd.IdProject  AND
                                        tr_project.IdProject = tr_project_doc.IdProject
                                    ");

        $data_q1 = mysqli_fetch_array($q1);
        $NmProject = $data_q1['NmProject'];
        $TglAwalPengajuanHd = $data_q1['TglAwal'];
        $TglAkhirPengajuanHd = $data_q1['TglAkhir'];
        $KetTrProjectDoc = $data_q1['KetTrProjectDoc'];

        ?>
            <!DOCTYPE html>
                <html lang="en">
                    <head>
                        <meta charset="utf-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1">
                        <title>Pengajuan | <?php echo $IdTrPengajuanHd; ?></title>

                        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
                        <link rel="stylesheet" href="../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
                        <link rel="stylesheet" href="../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
                        <link rel="stylesheet" href="../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
                        <script src="../../../../../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>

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
                            <section class="invoice" style="padding: 0.5em;">
                                <div class="corner-ribbon top-left sticky shadow text-sm">Pengajuan</div>

                                <div class="row">
                                    <div class="col-4">
                                        <img src="../../../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                                    </div>
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="col-12 text-right">
                                                <h3 class= "text-bold">PENGAJUAN KEMAJUAN PEKERJAAN</h3>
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
                                                Document No :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $IdTrPengajuanHd; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Periode :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo datetoindo($TglAwalPengajuanHd).' - '.datetoindo($TglAkhirPengajuanHd); ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Contract No :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $KetTrProjectDoc; ?>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Kelompok Pekerjaan :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo ucwords($NmSetupHd); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <br>

                                <!-- table pekerjaan -->
                                <div class="row">
                                    <div class="col-12 table-responsive">
                                        <table  class="table table-bordered table-hover table-sm text-sm" style="width: 100%;">
                                            <thead>
                                                <tr style="background-color: #08204d;" class="text-white">
                                                    <th>No</th>
                                                    <th>Pekerjaan</th>
                                                    <th>
                                                        <div class="row">
                                                            <div class="col-sm text-center bg-info">
                                                                BQ
                                                            </div>
                                                        </div>
                                                        <div class="row text-right">
                                                            <div class="col-sm">
                                                                Sat
                                                            </div> 
                                                            <div class="col-sm">
                                                                Qty
                                                            </div>  
                                                            <div class="col-sm">
                                                                Bobot
                                                            </div>                          
                                                        </div>
                                                    </th>
                                                    <th>
                                                        <div class="row">
                                                            <div class="col-sm text-center bg-secondary">
                                                                START
                                                            </div>
                                                        </div>
                                                        <div class="row text-right">
                                                            <div class="col-sm">
                                                                Bobot
                                                            </div>  
                                                            <div class="col-sm">
                                                                %
                                                            </div>                          
                                                        </div>
                                                    </th>
                                                    <th>
                                                        <div class="row">
                                                            <div class="col-sm text-center bg-success">
                                                                CURRENT
                                                            </div>
                                                        </div>
                                                        <div class="row text-right">
                                                            <div class="col-sm">
                                                                Bobot
                                                            </div>  
                                                            <div class="col-sm">
                                                                %
                                                            </div>                          
                                                        </div>
                                                    </th>
                                                    <th>
                                                        <div class="row">
                                                            <div class="col-sm text-center bg-warning">
                                                                END
                                                            </div>
                                                        </div>
                                                        <div class="row text-right">
                                                            <div class="col-sm">
                                                                Bobot
                                                            </div>  
                                                            <div class="col-sm">
                                                                %
                                                            </div>                          
                                                        </div>
                                                    </th>
                                                </tr>
                                            </thead>
                                                <tbody>
                                                <?php 
                                                    $JumlahQty = 0;
                                                    $JumlahBobot = 0;
                                                    $Jumlah_BobotTerakhir_Start = 0;
                                                    $Jumlah_PersenBobotTerakhir_Start = 0;
                                                    $Jumlah_BobotTerakhir_Curent= 0;
                                                    $Jumlah_PersenBobotTerakhir_Curent = 0;
                                                    $Jumlah_BobotTerakhir_End= 0;
                                                    $Jumlah_PersenBobotTerakhir_End = 0;


                                                    $NoDetail=1;
                                                    $q1 = mysqli_query($koneksi,"SELECT
                                                                                    tr_project_bq_setup_dt.IdSetupDt,
                                                                                    tr_project_bq_setup_dt.NmSetupDt,
                                                                                    tr_project_bq_setup_dt.KetSetupDt,
                                                                                    ms_item_satuan.NmMsItemSat,
                                                                                    tr_project_bq_setup_dt.QtySetupDt,
                                                                                    tr_project_bq_setup_dt.BobotSetupDt, 
                                                                                    tr_project_bq_setup_dt.IdSetupHd AS IdSetupHd_del,
                                                                                    tr_project_bq_setup_hd.NmSetupHd AS NmSetupHd_del,
                                                                                    tr_project_bq_setup_dt.IdMsItemSat
                                                                                FROM
                                                                                    tr_project_bq_setup_dt,
                                                                                    ms_item_satuan,
                                                                                    tr_project_bq_setup_hd
                                                                                WHERE
                                                                                    tr_project_bq_setup_dt.IdSetupHd = '".$IdSetupHd."' AND
                                                                                    tr_project_bq_setup_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat  AND
                                                                                    tr_project_bq_setup_dt.IdSetupHd = tr_project_bq_setup_hd.IdSetupHd
                                                                                ORDER BY
                                                                                    IdSetupDt
                                                                                ");
                                                    while($data_q1 = mysqli_fetch_array($q1)){
                                                        $IdSetupDt = $data_q1['IdSetupDt'];
                                                        $NmSetupDt = $data_q1['NmSetupDt'];
                                                        $KetSetupDt = $data_q1['KetSetupDt'];
                                                        $NmMsItemSat = $data_q1['NmMsItemSat'];
                                                        $QtySetupDt = $data_q1['QtySetupDt'];
                                                        $BobotSetupDt = $data_q1['BobotSetupDt'];

                                                        $IdSetupHd_del = $data_q1['IdSetupHd_del'];
                                                        $NmSetupHd_del = $data_q1['NmSetupHd_del'];

                                                        $JumlahQty = $JumlahQty+$QtySetupDt;
                                                        $JumlahBobot = $JumlahBobot + $BobotSetupDt;

                                                        $IdMsItemSat = $data_q1['IdMsItemSat'];

                                                        //mengganti string untuk keterangan rubah
                                                        $find = array("<div>","</div>");
                                                        $replace = array("");

                                                        $KetSetupDtRubah = str_replace($find,$replace,$KetSetupDt);



                                                        //START
                                                        $q101_1 = mysqli_query($koneksi,"SELECT
                                                                                            tr_project_progress_pengajuan_hd.IdTrPengajuanHd AS IdTrPengajuanIntern_Start
                                                                                        FROM
                                                                                            tr_project_progress_pengajuan_hd
                                                                                        WHERE
                                                                                            tr_project_progress_pengajuan_hd.IdTrPengajuanOwnerHd < '".$IdTrPengajuanHd."' 
                                                                                        ORDER BY 
                                                                                            tr_project_progress_pengajuan_hd.TglAwalPengajuanHd desc
                                                                                        LIMIT 1
                                                                                    ");
                                                        
                                                        $data_q101_1 = mysqli_fetch_array($q101_1);
                                                        $IdTrPengajuanIntern_Start = $data_q101_1['IdTrPengajuanIntern_Start'];


                                                        $q101 = mysqli_query($koneksi,"SELECT
                                                                                            PersenBobotTerakhir AS PersenBobotTerakhir_Start
                                                                                        FROM
                                                                                            tr_project_progress_pengajuan_dt
                                                                                        WHERE
                                                                                            IdSetupDt = '".$IdSetupDt."' AND
                                                                                            IdTrPengajuanHd = '".$IdTrPengajuanIntern_Start."' 
                                                                                        ");
                                                        $data_q101 = mysqli_fetch_array($q101);

                                                        $PersenBobotTerakhir_Start_cek = $data_q101['PersenBobotTerakhir_Start'];
                                                        

                                                        if($PersenBobotTerakhir_Start_cek ==''){
                                                            $PersenBobotTerakhir_Start = 0;
                                                        }
                                                        else {
                                                            $PersenBobotTerakhir_Start = $PersenBobotTerakhir_Start_cek;
                                                        }

                                                        $BobotTerakhir_Start = ($PersenBobotTerakhir_Start*$BobotSetupDt)/100;

                                                        $Jumlah_PersenBobotTerakhir_Start = $Jumlah_PersenBobotTerakhir_Start + $PersenBobotTerakhir_Start;
                                                        $Jumlah_BobotTerakhir_Start = $Jumlah_BobotTerakhir_Start + $BobotTerakhir_Start;
                                                    

                                                        //END
                                                        $q100_1 = mysqli_query($koneksi,"SELECT
                                                                                            tr_project_progress_pengajuan_hd.IdTrPengajuanHd AS IdTrPengajuanIntern_End
                                                                                        FROM
                                                                                            tr_project_progress_pengajuan_hd
                                                                                        WHERE
                                                                                            tr_project_progress_pengajuan_hd.IdTrPengajuanOwnerHd = '".$IdTrPengajuanHd."' 
                                                                                        ORDER BY 
                                                                                            tr_project_progress_pengajuan_hd.TglAkhirPengajuanHd DESC
                                                                                        LIMIT 1
                                                                                    ");
                                                        
                                                        $data_q100_1 = mysqli_fetch_array($q100_1);
                                                        $IdTrPengajuanIntern_End = $data_q100_1['IdTrPengajuanIntern_End'];


                                                        $q100 = mysqli_query($koneksi,"SELECT
                                                                                            PersenBobotTerakhir AS PersenBobotTerakhir_End
                                                                                        FROM
                                                                                            tr_project_progress_pengajuan_dt
                                                                                        WHERE
                                                                                            IdSetupDt = '".$IdSetupDt."' AND
                                                                                            IdTrPengajuanHd = '".$IdTrPengajuanIntern_End."' 
                                                                                    ");
                                                                                    
                                                        $data_q100 = mysqli_fetch_array($q100);
                                                        $PersenBobotTerakhir_End = $data_q100['PersenBobotTerakhir_End'];
                                                        $BobotTerakhir_End = ($PersenBobotTerakhir_End*$BobotSetupDt)/100;
                                                        $Jumlah_PersenBobotTerakhir_End = $Jumlah_PersenBobotTerakhir_End + $PersenBobotTerakhir_End;
                                                        $Jumlah_BobotTerakhir_End = $Jumlah_BobotTerakhir_End + $BobotTerakhir_End;


                                                        //CURENT 
                                                        $PersenBobotTerakhir_Curent_cek = $PersenBobotTerakhir_End - $PersenBobotTerakhir_Start;

                                                        if($PersenBobotTerakhir_Curent_cek < 0){
                                                            $PersenBobotTerakhir_Curent = 0;
                                                        }
                                                        else{
                                                            $PersenBobotTerakhir_Curent = $PersenBobotTerakhir_Curent_cek;
                                                        }

                                                        $BobotTerakhir_Curent = ($PersenBobotTerakhir_Curent*$BobotSetupDt)/100;
                                                        
                                                        
                                                        $Jumlah_PersenBobotTerakhir_Curent = $Jumlah_PersenBobotTerakhir_Curent + $PersenBobotTerakhir_Curent;
                                                        $Jumlah_BobotTerakhir_Curent = $Jumlah_BobotTerakhir_Curent + $BobotTerakhir_Curent;

                                                        

                                    
                                                        ?>
                                                            <tr>
                                                                <td><?php echo $NoDetail; ?></td>
                                                                <td style="width: 30%;">
                                                                    <b><?php echo $NmSetupDt; ?></b><br>
                                                                    <quote class="text-muted"><?php echo $KetSetupDt; ?></quote>
                                                                </td>
                                                                <td class="text-right" style="width: 16.25%;">
                                                                    <div class="row">
                                                                        <div class="col-sm">
                                                                            <?php echo $NmMsItemSat; ?>
                                                                        </div>
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($QtySetupDt,4,',','.'); ?>
                                                                        </div>
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($BobotSetupDt,4,',','.'); ?>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right"  style="width: 16.25%;">
                                                                    <div class="row">
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($BobotTerakhir_Start,4,',','.'); ?>
                                                                        </div>
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($PersenBobotTerakhir_Start,4,',','.'); ?>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right"  style="width: 16.25%;">
                                                                    <div class="row">
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($BobotTerakhir_Curent,4,',','.'); ?>
                                                                        </div>
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($PersenBobotTerakhir_Curent,4,',','.'); ?>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right"  style="width: 16.25%;">
                                                                    <div class="row">
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($BobotTerakhir_End,4,',','.'); ?>
                                                                        </div>
                                                                        <div class="col-sm">
                                                                            <?php
                                                                                echo number_format($PersenBobotTerakhir_End,4,',','.');
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>

                                                            
                                                        <?php
                                                        $NoDetail++;
                                                    }
                                                ?>
                                            </tbody>
                                            <foot>
                                                <tr style="background-color: #08204d;" class="text-white">
                                                    <th colspan="2"><?php echo strtoupper($NmSetupHd); ?></th>
                                                    <th>
                                                        <div class="row text-right">
                                                            <div class="col-sm">

                                                            </div>
                                                            <div class="col-sm">
                                                                <?php //echo number_format($JumlahQty,4,',','.'); ?>
                                                            </div>
                                                            <div class="col-sm">
                                                                <?php echo number_format($JumlahBobot,4,',','.'); ?>
                                                            </div>
                                                        </div>
                                                    </th>
                                                    <th>
                                                        <div class="row text-right">
                                                            <div class="col-sm">
                                                                <?php echo number_format($Jumlah_BobotTerakhir_Start,4,',','.'); ?>
                                                            </div>
                                                            <div class="col-sm">
                                                                <?php //echo number_format($Jumlah_PersenBobotTerakhir_Start,4,',','.'); ?>
                                                            </div>
                                                        </div>
                                                    </th>
                                                    <th>
                                                        <div class="row text-right">
                                                            <div class="col-sm">
                                                                <?php echo number_format($Jumlah_BobotTerakhir_Curent,4,',','.'); ?>
                                                            </div>
                                                            <div class="col-sm">
                                                                <?php //echo number_format($Jumlah_PersenBobotTerakhir_Curent,4,',','.'); ?>
                                                            </div>
                                                        </div>
                                                    </th>
                                                    <th>
                                                        <div class="row text-right">
                                                            <div class="col-sm">
                                                                <?php echo number_format($Jumlah_BobotTerakhir_End,4,',','.'); ?>
                                                            </div>
                                                            <div class="col-sm">
                                                                <?php //echo number_format($Jumlah_PersenBobotTerakhir_End,4,',','.'); ?>
                                                            </div>
                                                        </div>
                                                    </th>
                                                </tr>
                                            </foot>
                                        </table>
                                    </div>
                                </div>

                                <!-- barcode -->
                                <div class="row">
                                    <div class="col-sm text-right">
                                        <img src="../../../../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdTrPengajuanHd; ?>"><br>
                                        Print @ <?php echo date('l, d-m-Y  H:i:s'); ?> 
                                    </div>
                                </div>

                            </section>
                        </div>

                    </body>
                </html>














        <?php
       


    }
?>