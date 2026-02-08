<?php
    if(!in_array('38_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
    else {
        //
        include 'Function/DatePendek.php';

        $IdMsBank = $_GET['detail_1'];
        $TypeCashBank = $_GET['detail_2'];
        //echo 'IdMsBank = '.$IdMsBank.'<br>';
        //echo 'TypeCashBank = '.$TypeCashBank.'<br>';

        if($TypeCashBank == 'bank'){
            $q1 = mysqli_query($koneksi,"SELECT
                                            NmMsBank AS NmLawanTransaksi,
                                            NoRekening AS NoRekLawanTransaksi,
                                            KetMsBank AS KetLawanTransaksi
                                        FROM
                                            ms_bank
                                        WHERE
                                            IdMsBank = '".$IdMsBank."'
                                        ");
        }
        else if($TypeCashBank == 'kas'){
            $q1 = mysqli_query($koneksi,"SELECT
                                            NmMsKas AS NmLawanTransaksi,
                                            PosisiKas AS NoRekLawanTransaksi,
                                            KetMsKas AS KetLawanTransaksi
                                        FROM
                                            ms_kas
                                        WHERE
                                            IdMsKas = '".$IdMsBank."'
                                        ");
        }

       
        $data_q1 = mysqli_fetch_array($q1);
        $NmMsBank = $data_q1['NmLawanTransaksi'];
        $NoRekening = $data_q1['NoRekLawanTransaksi'];
        $KetMsBank = $data_q1['KetLawanTransaksi'];


        ?>
            <!doctype html>
            <html>

            <head>
                <meta charset="utf-8">
                <title>CashBank | <?php echo $KetMsBank; ?></title>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
                <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
                
            </head>

            <body>
                <section class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm-6 ">
                                <h5><?php echo $KetMsBank; ?> <small><quote class="text-muted"># <?php echo $NoRekening; ?></quote></small></h5>
                            </div>
                            <div class="col-sm-6 text-right">
                                <h4>
                                    <small>Cash & Bank</small><br>
                                </h4>
                            </div>
                            <div class="col-sm-12">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Finance</a></li>
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=d120">Cash & Bank</a></li>
                                    <li class="breadcrumb-item active"><?php echo $KetMsBank; ?></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="content">
                    <div class="container-fluid">

                        <div class="row">  
                            <div class="col-sm-1">
                                <a onclick="location.href='media?page=d120'" class="btn bg-secondary btn-xs btn-block"><i class="fa-solid fa-backward"></i> Back</a>
                            </div>
                            
                            <?php 
                                require_once 'Form_PostBank.php';
                                require_once 'Form_ApproveBank.php';
                            ?>
                        </div>

                        <br>

                        <div id="pesan-sukses" class="callout callout-success"></div>

                        <input type = 'number' id='IdMsBank_view' value="<?php echo $IdMsBank; ?>" hidden>
                        
                        
                        <div id="view"><?php include "View_Bank.php"; ?></div>
                        
                    </div>

                    <script src="Pages/Finance/CashBankTask/Bank/Ajax_Bank.js"></script>


                    

                </section>
            </body>

            </html>

        <?php



    }
?>
