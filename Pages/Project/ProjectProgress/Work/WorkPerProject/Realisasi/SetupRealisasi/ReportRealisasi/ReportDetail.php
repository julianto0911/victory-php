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
    background-color: green;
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
        $IdTrPengajuanHd =  $_GET['detail_2'];
        $IdProjectBqHd =  $_GET['detail_3'];
        $IdSetupHd =  $_GET['detail_4'];
        $NmSetupHd =  $_GET['detail_5'];
        $IdTrRealisasiHd =  $var6['detail_6'];  


        //AMBIL DATA
        $q1 = mysqli_query($koneksi,"SELECT
                                        tr_project.NmProject,
                                        tr_project_realisasi_hd.TglAwal,
                                        tr_project_realisasi_hd.TglAkhir,
                                        tr_project_doc.KetTrProjectDoc
                                    FROM
                                        tr_project,
                                        tr_project_realisasi_hd,
                                        tr_project_doc
                                    WHERE
                                        tr_project.IdProject = '".$IdProjectDefault."' AND
                                        tr_project.IdProject =  tr_project_realisasi_hd.IdProject  AND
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
                        <title>Realisasi | <?php echo $IdTrRealisasiHd; ?></title>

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
                                <div class="corner-ribbon top-left sticky shadow">REALISASI</div>
                                
                                <!-- header -->
                                <div class="row">
                                    <div class="col-4">
                                        <img src="../../../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                                    </div>
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="col-12 text-right">
                                                <h3 class= "text-bold">LAPORAN REALISASI PEKERJAAN</h3>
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
                                                Realisasi Doc No :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $IdTrRealisasiHd; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Pengajuan Doc No :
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

                                                    $JumlahBobotStart = 0;
                                                    $JumlahBobotCurrent = 0;
                                                    $JumlahBobotEnd = 0;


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
                                                        $q101 = mysqli_query($koneksi,"SELECT
                                                                                            tr_project_realisasi_dt.BobotStart,
                                                                                            tr_project_realisasi_dt.PersenStart,
                                                                                            tr_project_realisasi_dt.BobotCurrent,
                                                                                            tr_project_realisasi_dt.PersenCurrent,
                                                                                            tr_project_realisasi_dt.BobotEnd,
                                                                                            tr_project_realisasi_dt.PersenEnd
                                                                                        FROM
                                                                                            tr_project_realisasi_dt,
                                                                                            tr_project_realisasi_hd
                                                                                        WHERE
                                                                                            tr_project_realisasi_dt.IdSetupDt = '".$IdSetupDt."' AND
                                                                                            tr_project_realisasi_dt.IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                                                                            tr_project_realisasi_dt.IdTrRealisasiHd = tr_project_realisasi_hd.IdTrRealisasiHd AND
                                                                                            tr_project_realisasi_hd.IdProject = '".$IdProjectDefault."' AND
                                                                                            tr_project_realisasi_hd.IdProjectBqHd = '".$IdProjectBqHd."'
                                                                                        ");
                                                        $data_q101 = mysqli_fetch_array($q101);
                                                            $BobotStart = $data_q101['BobotStart'];
                                                            $PersenStart = $data_q101['PersenStart'];
                                                            $BobotCurrent = $data_q101['BobotCurrent'];
                                                            $PersenCurrent =$data_q101['PersenCurrent'];
                                                            $BobotEnd = $data_q101['BobotEnd'];
                                                            $PersenEnd = $data_q101['PersenEnd'];

                                                            $JumlahBobotStart = $JumlahBobotStart + $BobotStart;
                                                            $JumlahBobotCurrent = $JumlahBobotCurrent + $BobotCurrent;
                                                            $JumlahBobotEnd = $JumlahBobotEnd + $BobotEnd;




                                                        

                                    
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
                                                                            <?php echo number_format($BobotStart,4,',','.'); ?>
                                                                        </div>
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($PersenStart,4,',','.'); ?>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right"  style="width: 16.25%;">
                                                                    <div class="row">
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($BobotCurrent,4,',','.'); ?>
                                                                        </div>
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($PersenCurrent,4,',','.'); ?>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right"  style="width: 16.25%;">
                                                                    <div class="row">
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($BobotEnd,4,',','.'); ?>
                                                                        </div>
                                                                        <div class="col-sm">
                                                                            <?php
                                                                                echo number_format($PersenEnd,4,',','.');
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
                                                                <?php echo number_format($JumlahBobotStart,4,',','.'); ?>
                                                            </div>
                                                            <div class="col-sm">
                                                                <?php //echo number_format($Jumlah_PersenBobotTerakhir_Start,4,',','.'); ?>
                                                            </div>
                                                        </div>
                                                    </th>
                                                    <th>
                                                        <div class="row text-right">
                                                            <div class="col-sm">
                                                                <?php echo number_format($JumlahBobotCurrent,4,',','.'); ?>
                                                            </div>
                                                            <div class="col-sm">
                                                                <?php //echo number_format($Jumlah_PersenBobotTerakhir_Curent,4,',','.'); ?>
                                                            </div>
                                                        </div>
                                                    </th>
                                                    <th>
                                                        <div class="row text-right">
                                                            <div class="col-sm">
                                                                <?php echo number_format($JumlahBobotEnd,4,',','.'); ?>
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

