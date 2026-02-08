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
        $IdTrRealisasiHd =  $_GET['detail_2'];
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
                                <div class="corner-ribbon top-left sticky shadow">Realisasi</div>

                                <!-- header -->
                                <div class="row">
                                    <div class="col-4">
                                        <img src="../../../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                                    </div>
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="col-12 text-right">
                                                <h3 class= "text-bold">SUMMARY REALISASI PEKERJAAN</h3>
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
                                    </div>
                                </div>

                                <br>

                                <!-- table pekerjaan -->
                                <div class="row">
                                    <div class="col-12 table-responsive">
                                        <table id="example2" class="table table-bordered table-hover table-sm" style="width: 100%;">
                                            <thead>
                                                <tr style="background-color: #08204d;" class="text-white">
                                                    <th>No</th>
                                                    <th>Summary</th>
                                                    <th class="text-center">Bobot</th>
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
                                                    //AMBIL BOBOT DARI BQ
                                                    $NoClaim = 1;

                                                    //grandtotal
                                                    $Gt_Bobot = 0;
                                                    $Gt_Start = 0;
                                                    $Gt_Current = 0;
                                                    $Gt_End = 0;

                                                    $q11 = mysqli_query($koneksi,"SELECT
                                                                                        SUM(tr_project_bq_setup_dt.BobotSetupDt) AS TotalBobot_Bq,
                                                                                        tr_project_bq_setup_hd.NmSetupHd AS NmSetupHd_Bq,
                                                                                        tr_project_bq_setup_hd.IdSetupHd AS IdSetupHd_Bq
                                                                                    FROM
                                                                                        tr_project_bq_setup_dt,
                                                                                        tr_project_bq_setup_hd
                                                                                    WHERE
                                                                                        tr_project_bq_setup_dt.IdSetupHd = tr_project_bq_setup_hd.IdSetupHd AND
                                                                                        tr_project_bq_setup_hd.IdProjectBqHd = '".$IdProjectBqHd."'
                                                                                    GROUP BY
                                                                                        tr_project_bq_setup_hd.IdSetupHd
                                                                                ");

                                                    while($data_q11 = mysqli_fetch_array($q11)){
                                                        $TotalBobot_Bq = $data_q11['TotalBobot_Bq'];
                                                        $NmSetupHd_Bq = $data_q11['NmSetupHd_Bq'];
                                                        $IdSetupHd_Bq = $data_q11['IdSetupHd_Bq'];



                                                    //MENGGAMBIL BOBOT START

                                                        $q12 = mysqli_query($koneksi,"SELECT
                                                                                            SUM(tr_project_realisasi_dt.BobotStart) AS Bobot_Start,
                                                                                            SUM(tr_project_realisasi_dt.BobotCurrent) AS Bobot_Current,
                                                                                            SUM(tr_project_realisasi_dt.BobotEnd) AS Bobot_End
                                                                                        FROM
                                                                                            tr_project_realisasi_dt,
                                                                                            tr_project_realisasi_hd,
                                                                                            tr_project_bq_setup_dt
                                                                                        WHERE
                                                                                            tr_project_realisasi_dt.IdTrRealisasiHd = tr_project_realisasi_hd.IdTrRealisasiHd AND
                                                                                            tr_project_realisasi_dt.IdTrRealisasiHd = '".$IdTrRealisasiHd."' AND
                                                                                            tr_project_realisasi_hd.IdProject = '".$IdProjectDefault."' AND
                                                                                            tr_project_realisasi_dt.IdSetupDt = tr_project_bq_setup_dt.IdSetupDt AND
                                                                                            tr_project_bq_setup_dt.IdSetupHd = '".$IdSetupHd_Bq."'
                                                                                        GROUP BY
                                                                                            tr_project_bq_setup_dt.IdSetupHd
                                                                                    ");

                                                        $data_q12 = mysqli_fetch_array($q12);

                                                        //START
                                                            $Bobot_Start_cek = $data_q12['Bobot_Start'];

                                                            if($Bobot_Start_cek == ''){
                                                                $Bobot_Start = 0;
                                                            }
                                                            else{
                                                                $Bobot_Start = $Bobot_Start_cek;
                                                            }

                                                            $Persen_Start = ($Bobot_Start/$TotalBobot_Bq)*100;

                                                        //CURRENT
                                                            $Bobot_Current_cek = $data_q12['Bobot_Current'];
                                                            
                                                            if($Bobot_Current_cek <0){
                                                                $Bobot_Current = 0;
                                                            }
                                                            else {
                                                                $Bobot_Current = $Bobot_Current_cek;
                                                            }

                                                            $Persen_Current = ($Bobot_Current/$TotalBobot_Bq)*100; 

                                                         //END
                                                            $Bobot_End_cek = $data_q12['Bobot_End'];
                                                            
                                                            if($Bobot_End_cek <0){
                                                                $Bobot_End = 0;
                                                            }
                                                            else {
                                                                $Bobot_End = $Bobot_End_cek;
                                                            }

                                                            $Persen_End = ($Bobot_End/$TotalBobot_Bq)*100; 


                                                        //grandtotal
                                                            $Gt_Bobot = $Gt_Bobot + $TotalBobot_Bq;
                                                            
                                                            $Gt_Start = $Gt_Start + $Bobot_Start;
                                                            $GtPersen_Start = ($Gt_Start/$Gt_Bobot)*100;

                                                            $Gt_End = $Gt_End + $Bobot_End;
                                                            $GtPersen_End = ($Gt_End/$Gt_Bobot)*100;


                                                        ?>
                                                            <tr>
                                                                <td><?php echo $NoClaim; ?></td>
                                                                <td><?php echo $NmSetupHd_Bq; ?></td>
                                                                <td class="text-center"><?php echo $TotalBobot_Bq; ?></td>
                                                                <td>
                                                                    <div class="row text-right">
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($Bobot_Start,4,',','.'); ?>
                                                                        </div>
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($Persen_Start,4,',','.'); ?>
                                                                        </div>                           
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="row text-right">
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($Bobot_Current,4,',','.'); ?>
                                                                        </div>
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($Persen_Current,4,',','.'); ?>
                                                                        </div>                           
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="row text-right">
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($Bobot_End,4,',','.'); ?>
                                                                        </div>
                                                                        <div class="col-sm">
                                                                            <?php echo number_format($Persen_End,4,',','.'); ?>
                                                                        </div>                           
                                                                    </div>
                                                                </td>
                                                            </tr>

                                                    


                                                        <?php
                                                        $NoClaim++;
                                                    }

                                                    $Gt_Current= $Gt_End - $Gt_Start;
                                                    $GtPersen_Current = $GtPersen_End - $GtPersen_Start;
                                                ?>
                                            </tbody>
                                            <foot>
                                                <tr style="background-color: #08204d;" class="text-white">
                                                    <th colspan="2">Cumulative Progress Plan</th>
                                                    <th class="text-center"><?php echo number_format(($Gt_Bobot),4,',','.'); ?></th>
                                                    <th>
                                                        <div class="row text-right">
                                                            <div class="col-sm">
                                                                <?php echo number_format(($Gt_Start),4,',','.'); ?>
                                                            </div>
                                                            <div class="col-sm">
                                                                <?php echo number_format(($GtPersen_Start),4,',','.'); ?>
                                                            </div>                           
                                                        </div>
                                                    </th>
                                                    <th>
                                                        <div class="row text-right">
                                                            <div class="col-sm">
                                                                <?php echo number_format(($Gt_Current),4,',','.'); ?>
                                                            </div>
                                                            <div class="col-sm">
                                                                <?php echo number_format(($GtPersen_Current),4,',','.'); ?>
                                                            </div>                           
                                                        </div>
                                                    </th>
                                                    <th>
                                                        <div class="row text-right">
                                                            <div class="col-sm">
                                                                <?php echo number_format(($Gt_End),4,',','.'); ?>
                                                            </div>
                                                            <div class="col-sm">
                                                                <?php echo number_format(($GtPersen_End),4,',','.'); ?>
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