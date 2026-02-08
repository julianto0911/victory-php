<?php
    if(!in_array('38_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
    else {
        
        include 'Function/DatePendek.php';

        $IdTrCashBankHd = $_GET['detail_1'];
        //echo 'IdTrCashBankHd = '.$IdTrCashBankHd.'<br>';

        //mengambil detail transaksi
        $q1 = mysqli_query($koneksi,"SELECT
                                        tr_cashbank_hd.StatusCashBank,
                                        tr_cashbank_hd.IdMasukDana,
                                        tr_cashbank_hd.TypeCashBank,
                                        tr_cashbank_hd.KeluarMasuk,
                                        tr_cashbank_hd.IdLawanTransaksi,
                                        ms_cashbank_manual_lawantransaksi.NmManualCashbank AS NmLawanTransaksi,
                                        tr_cashbank_hd.TglCashBank,
                                        tr_cashbank_hd.IdProject AS IdProjectDba,
                                        tr_cashbank_hd.KetHd
                                    FROM
                                        tr_cashbank_hd,
                                        ms_cashbank_manual_lawantransaksi
                                    WHERE
                                        tr_cashbank_hd.IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                        tr_cashbank_hd.IdLawanTransaksi = ms_cashbank_manual_lawantransaksi.IdManualCashbank
                                    ");
        
        $data_q1 = mysqli_fetch_array($q1);
        $StatusCashBank = $data_q1['StatusCashBank'];
        $IdMasukDana = $data_q1['IdMasukDana'];
        $TypeCashBank = $data_q1['TypeCashBank'];
        $NmLawanTransaksi = $data_q1['NmLawanTransaksi'];
        $IdLawanTransaksi = $data_q1['IdLawanTransaksi'];
        $KeluarMasuk  = $data_q1['KeluarMasuk'];
        $TglCashBank = $data_q1['TglCashBank'];
        $IdProjectDba  = $data_q1['IdProjectDba'];
        $KetHd = $data_q1['KetHd'];

        $a = ('detail_1='.$IdMasukDana);

        if($StatusCashBank != 'm'){
            echo"<script>window.alert ('Status cashbank sudah berubah, anda akan diarahkan ke halaman transaksi list'); document.location.href='media?page=d121&$a'; </script>";
        }

        //mengaambil nama kas/bank
            if($TypeCashBank == 'bank'){
                $q2 = mysqli_query($koneksi,"SELECT
                                                KetMsBank AS KetMasukDana,
                                                NmMsBank AS NmMasukDana
                                            FROM
                                                ms_bank
                                            where
                                                IdMsBank = '".$IdMasukDana."'
                                            ");
            
            }
            else if($TypeCashBank == 'kas'){
                $q2 = mysqli_query($koneksi,"SELECT
                                                KetMsKas AS KetMasukDana,
                                                NmMsKas AS NmMasukDana
                                            FROM
                                                ms_kas
                                            where
                                                IdMsKas = '".$IdMasukDana."'
                                            ");
            
            }


            $data_q2 = mysqli_fetch_array($q2);
            $KetMasukDana = $data_q2['KetMasukDana'];
            $NmMasukDana = $data_q2['NmMasukDana'];

        //ket header
            if($KeluarMasuk == 'i' AND $TypeCashBank =='bank'){
                $NmHeader = 'Penerimaan Bank';
            }
            else if($KeluarMasuk == 'o' AND $TypeCashBank =='bank'){
                $NmHeader = 'Pengeluaran Bank';
            }
            else if($KeluarMasuk == 'i' AND $TypeCashBank =='kas'){
                $NmHeader = 'Penerimaan Kas';
            }
            else if($KeluarMasuk == 'o' AND $TypeCashBank =='kas'){
                $NmHeader = 'Pengeluaran Kas';
            }


       


        

        ?>
            <!doctype html>
            <html>

            <head>
                <meta charset="utf-8">
                <title>CB | <?php echo $IdTrCashBankHd; ?></title>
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
                                <h6><?php echo $IdTrCashBankHd; ?></h6>
                            </div>
                            <div class="col-sm-6 text-right">
                                <h4><?php echo strtoupper($NmHeader); ?>
                                    <small></small>
                                </h4>
                            </div>
                            <div class="col-sm-12">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Finance</a></li>
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=d120">Cash & Bank</a></li>
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=d121&<?php echo ('detail_1='.$IdMasukDana.'&detail_2='.$TypeCashBank); ?>"><?php echo $KetMasukDana; ?></a></li>
                                    <li class="breadcrumb-item active"><?php echo $IdTrCashBankHd; ?></li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="content">
                    <div class="container-fluid">
                        <div id="pesan-sukses" class="callout callout-success"></div>
                            <?php 
                                require_once 'Form_AddDetail.php'; 
                                require_once 'Form_DelDetail.php'; 
                            ?>

                        <form method="post" action="Pages/Finance/CashBankTask/Bank/Manual/Save_SubmitDetail.php"  autocomplete="off">
                           
                            <!-- header button -->
                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="row">
                                        <div class="col-sm">
                                            <a onclick="location.href='media?page=d121&<?php echo ('detail_1='.$IdMasukDana.'&detail_2='.$TypeCashBank); ?>'" class="btn btn-secondary btn-xs col-12"><i class="fa-solid fa-backward"></i> Back to List</a>
                                        </div>
                                        <div class="col-sm">
                                            <input type="submit" name="BtnSubmitManual" value="Submit" class='btn btn-outline-info btn-xs col-12' onclick="return confirm('Submit Data ?');"/>
                                        </div>
                                    </div>
                                   
                                    
                                    
                                    
                                </div>

                                <div class="col-sm-1">
                                    <a data-toggle="modal" data-target="#Form_AddDetail" onclick="AddDetail();" class="btn btn-outline-warning btn-xs col-12">Add Detail</a>
                                </div>
                                <div class="col-sm">

                                </div>
                                <div class="col-sm-1">
                                    <input type="submit" name="BtnToPosting" value="Book To System" class='btn btn-outline-success btn-xs col-12' onclick="return confirm('Dengan book to system, anda akan mengirimkan transaksi ini untuk diposing, Lanjutkann ?');"/>
                                </div>
                                <div class="col-sm-1">
                                    <input type="submit" name="BtnDelTransManual" value="Delete Transaksi" class='btn btn-outline-danger btn-xs col-12' onclick="return confirm('Apakah anda yakin akan menghapus transaksi ini ?');"/>
                                </div>
                            </div>
                            
                            <br>
                            <!-- default -->
                            <input type = 'text' id='IdTrCashBankHd_view'  name='IdTrCashBankHd_view' value="<?php echo $IdTrCashBankHd; ?>" hidden>

                            <!-- kontent -->
                            <input type = 'text' id='KeluarMasuk_view'  name='KeluarMasuk_view' value="<?php echo $KeluarMasuk; ?>" hidden>
                            <input type = 'text' id='NmHeader_view'  name='NmHeader_view' value="<?php echo $NmHeader; ?>" hidden>
                            <input type = 'text' id='KetMasukDana_view'  name='KetMasukDana_view' value="<?php echo $KetMasukDana; ?>" hidden>
                            <input type = 'text' id='IdMasukDana_view'  name='IdMasukDana_view' value="<?php echo $IdMasukDana; ?>" hidden>
                            <input type = 'text' id='TypeCashBank_view'  name='TypeCashBank_view' value="<?php echo $TypeCashBank; ?>" hidden>
                            

                            <!-- Content -->
                            <div class="row">
                                <div class="col-sm-3">
                                    <?php 
                                        include "View_ManualHeader.php"; 
                                    ?>
                                </div>
                                <div class="col-sm">
                                    <div id="view"><?php include "View_ManualDetail.php"; ?></div>
                                </div>
                            </div>

                        </form>
                    </div>

                    <script src="Pages/Finance/CashBankTask/Bank/Manual/Ajax_Manual.js"></script>
                </section>

        <?php
    }
?>

<!-- ADD Draft button -->
    <script>
        function AddDetail() {
            $("#PesanError_AddDetail, #Loading_AddDetail, #BtnReset_AddDetail, #DetailAddDetailDiv").hide();
            $("#ModalTitle_AddDetail").html("Add Detail Transaction");

            var IdTrCashBankHd_view = $("#IdTrCashBankHd_view").val(); //default
            $("#IdTrCashBankHd_FormAddDetail").val(IdTrCashBankHd_view).attr("readonly","readonly");

            var KeluarMasuk_view = $("#KeluarMasuk_view").val();
            $("#KeluarMasuk_FormAddDetail").val(KeluarMasuk_view).attr("readonly","readonly");

            var NmHeader_view = $("#NmHeader_view").val();
            $("#NmHeader_FormAddDetail").val(NmHeader_view).attr("readonly","readonly");

            var KetMasukDana_view = $("#KetMasukDana_view").val();
            $("#KetMasukDana_FormAddDetail").val(KetMasukDana_view).attr("readonly","readonly");

                                
        }
    </script>