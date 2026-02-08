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
        $PembayaranKotorSaatIni = $_GET['detail_5'];
        $NmProject = $_GET['detail_6'];
        $NmPekerjaan = $_GET['detail_7'];
        $NmMandor = $_GET['detail_8'];
        $NoIdPengenal = $_GET['detail_9'];
        $FotoIdMandor = $var6['detail_10'];

        ?>
            <!DOCTYPE html>
                <html lang="en">
                    <head>
                        <meta charset="utf-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1">
                        <title>Kwitansi | <?php echo $IdOpnameUpahHd; ?></title>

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
                                    <div class="col-3 text-center align-midle">
                                        <!--<img src="../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="80%">-->
                                    </div>
                                    <div class="col-6">
                                        <!--
                                        <h3 class="text-bold">PT VICTORY UTAMA KARYA</h3>
                                        Jl. Prof Dr Latumeten No 33. Seasons City Unit SH/A No. 19 - 20. <br>
                                        Jakarta Barat, 11320 <br>
                                        Phone: (021) 296-18073 <br>
                                        office@victoryutamakarya.com
                                        -->
                                    </div>
                                    <div class="col-3">
                                        <div class="col-12 text-right">
                                            <br>
                                            <h4 class= "text-bold">
                                                <u>KWITANSI</u><br>
                                                <i>RECEIPT</i>
                                            </h4>

                                            <h5>RCP-<?php echo $IdOpnameUpahHd; ?></h5>
                                        </div>
                                    </div>
                                </div>

                                <br>
                                <br>

                                <table class="table no-border">
                                    <tr>
                                        <td class="col-4">
                                            Telah terima dari<br>
                                            <i>Received from</i>
                                            <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                                        </td>
                                        <td class="align-bottom">
                                            PT Victory Utama Karya
                                            <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="col-4">
                                            Sejumlah uang<br>
                                            <i>Amount received</i>
                                            <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                                        </td>
                                        <td class="align-bottom">
                                            # <?php echo ucwords(terbilang($PembayaranKotorSaatIni)); ?> Rupiah
                                            <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="col-4">
                                            Untuk Pembayaran<br>
                                            <i>In Payment Of</i>
                                            <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                                        </td>
                                        <td class="align-bottom">
                                            Progres Proyek <?php echo $NmProject; ?> Untuk Pekerjaan <?php echo $NmPekerjaan; ?>, <br>
                                            Nomor SPK <?php echo $IdSpkUpahHd; ?> &  Nomor Opname <?php echo $IdOpnameUpahHd; ?>.
                                            <hr style="width:100%;text-align:left;margin-left:0;color:gray;background-color:gray; margin-top:0">
                                        </td>
                                    </tr>
                                </table>

                                <div class="row">
                                    <div class="col-sm">

                                    </div>
                                    <div class="col-sm-5 text-right">
                                        <br>
                                        , &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                                        &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
                                        <hr style="width:100%;text-align:left;margin-right:0;color:gray;background-color:gray; margin-top:0">
                                    </div>                             
                                </div>

                                <br><br>

                                <div class="row">
                                    <div class="col-sm-5 text-center align-bottom">
                                        <div class="card">
                                            <div class="card-body border border-info text-bold text-lg">
                                                <?php echo 'Rp. '.number_format($PembayaranKotorSaatIni,2,',','.'); ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm">

                                    </div>
                                    <div class="col-sm-5 text-center">
                                        materai <br>
                                        10.000
                                    </div>
                                </div>
                                
                                <div class="row">                  
                                    <div class="col-sm">

                                    </div>
                                    <div class="col-sm-5 text-center">
                                        <?php echo ucwords($NmMandor); ?>
                                        <hr style="width:100%;text-align:left;margin-right:0;color:gray;background-color:gray; margin-top:0; margin-bottom:0">
                                        NIK : <?php echo $NoIdPengenal; ?>
                                    </div>
                                </div>

                                <br><br><br><br>

                                <div class="row">
                                    <div class="col-sm-12 text-center">
                                        <img src="../../../../../../UploadFile/MasterData/Upah/MasterTukang/IdPengenal/<?php echo $FotoIdMandor; ?>" width="70%"/>
                                    </div>
                                </div>

                            </section>
                        </div>                
                    </body>
                </html>
