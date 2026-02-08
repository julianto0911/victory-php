<?php session_start(); ?>
<div id="Detail_Spa_div">  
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

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/Enkripsi/function.php');
            
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_FormSpa'])); 
    
    if($NilaiValidasi_FormSpa == 1){
        $TypeTrans_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['TypeTrans_FormSpa'])); 
        $IdProject_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormSpa'])); 
        $IdSpkAlatHd_Spa_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkAlatHd_Spa_FormSpa'])); 
        $NmProject_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormSpa'])); 
        $IdLawanTrans_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['IdLawanTrans_FormSpa'])); 

        $TotalDibayar_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['TotalDibayar_FormSpa'])); 
        $JumlahPembayaran_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['JumlahPembayaran_FormSpa'])); 
        $SisaPembayaran_FormSpa = mysqli_real_escape_string($koneksi, trim($_POST['SisaPembayaran_FormSpa'])); 

        //MENGAMBIL DOCUMENT YANG SUDAH DIPUPLAD
        $q1 = mysqli_query($koneksi,"SELECT
                                        tr_transaksi_upload.IdTrUpload,
                                        tr_transaksi_upload.NmFile,
                                        ms_project_documentations.NmMsDoc
                                    FROM
                                        tr_transaksi_upload,
                                        ms_project_documentations
                                    WHERE
                                        tr_transaksi_upload.DocNumber = '".$IdSpkAlatHd_Spa_FormSpa."' AND
                                        ms_project_documentations.IdMsDoc = tr_transaksi_upload.IdMsDoc AND
                                        tr_transaksi_upload.TypeTransaksi = 'SPA' AND
                                        tr_transaksi_upload.IdProject = '".$IdProject_FormSpa."'
                                    ");
        $ada_q1 = mysqli_num_rows($q1);

        if($ada_q1 == 0){
            ?>
                <div class="callout callout-danger">
                    <p>
                        Belum ada document yang diupload untuk transaksi ini.<br>
                        <quote class="text-muted">Tagihan ini belum dapat di bayar, Silahkan infokan ke PIC alat</quote>
                    </p>
                </div>
            <?php
        }
        else{
            $UploadInv_FormSpa = 'sudah';
            ?>
                <div class="callout callout-success">
                    <p>
                        Document sudah diupload untuk transasi ini.<br>
                        <?php
                            while($data_q1 = mysqli_fetch_array($q1)){
                                $NmFile = $data_q1['NmFile'];
                                $NmMsDoc = $data_q1['NmMsDoc'];
                                ?>
                                    <a href="UploadFile/Project/Alat/<?php echo $IdProject_FormSpa; ?>/<?php echo $NmFile; ?>" class="text-info" target="_blank"><i class="fa-solid fa-paperclip"></i> <?php echo $NmMsDoc;?></a><br>
                                <?php
                            }
                        ?>
                    </p>
                </div>
            <?php
        }



        //MENGAMBIL DETAIL KJURS DARI 
        $q2 = mysqli_query($koneksi,"SELECT
                                        tr_spk_alat_hd.KursCurrency,
                                        sys_currency.NmCurrency
                                    FROM
                                        tr_spk_alat_hd,
                                        sys_currency
                                    WHERE
                                        tr_spk_alat_hd.IdSpkAlatHd = '".$IdSpkAlatHd_Spa_FormSpa."' AND
                                        tr_spk_alat_hd.StatusSpkAlatHd = 'f' AND
                                        tr_spk_alat_hd.IdProject = '".$IdProject_FormSpa."' AND
                                        tr_spk_alat_hd.IdCurrency = sys_currency.IdCurrency
                                    ");
        $data_q2 = mysqli_fetch_array($q2);
        $NmCurrency = $data_q2['NmCurrency'];
        $KursCurrency = $data_q2['KursCurrency'];

        if($KursCurrency > 0){
            ?>
                <div class="callout callout-info">
                    <p>
                        Transaksi ini menggunakan mata uang <?php echo $NmCurrency; ?>.<br>
                        Kurs yang berlaku adalah Rp. <?php echo number_format($KursCurrency,2,',','.'); ?><br>
                        <i class="text-warning">Transaksi cash bank ini otomatis akan diconvert dalam IDR.</i> 
                    </p>
                </div>
            <?php

            $TotalDibayar_FormSpa_Kurs = preg_replace('/\D/','',$TotalDibayar_FormSpa);
            $TotalDibayar_FormSpa = number_format(($TotalDibayar_FormSpa_Kurs*$KursCurrency),0,',','.');

            $SisaPembayaran_FormSpa_Kurs = preg_replace('/\D/','',$SisaPembayaran_FormSpa);
            $SisaPembayaran_FormSpa = number_format(($SisaPembayaran_FormSpa_Kurs*$KursCurrency),0,',','.');

            $JumlahPembayaran_FormSpa_Kurs = preg_replace('/\D/','',$JumlahPembayaran_FormSpa);
            $JumlahPembayaran_FormSpa = number_format(($JumlahPembayaran_FormSpa_Kurs*$KursCurrency),0,',','.');


        }

        ?>

        <div class="row">
            <div class="col-sm">
                <label class="text-muted">
                    Nilai Tagihan &nbsp; &nbsp; <br>
                        <?php
                            if($KursCurrency > 0){
                                ?>
                                    <quote class="text-warning float-right text-sm">
                                        <?php
                                            echo $NmCurrency.' &nbsp; '.number_format($TotalDibayar_FormSpa_Kurs,2,',','.');
                                        ?>
                                    </quote>
                                <?php
                            }
                        ?>
                </label> 
            </div>
            <div class="col-sm">
                <div class="form-group">

                    <input type="text" id="GrandTotal_FormSpa" class="form-control form-control-sm text-right" value="<?php echo $TotalDibayar_FormSpa; ?>" readonly>
                   
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <label class="text-muted">Sisa Tagihan</label> 
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <input type="text" id="SisaTagihan_FormSpa" class="form-control form-control-sm text-right" value="<?php echo $SisaPembayaran_FormSpa; ?>" readonly>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <label class="text-muted">Jumlah Pembayaran</label> 
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <input type="text" id="JumlahPembayaran_FormSpa" class="form-control form-control-sm text-right" value="<?php echo $JumlahPembayaran_FormSpa; ?>" readonly>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm">
                <label class="text-muted">Tanggal Pembayaran</label>
            </div>
            <div class="col-sm">
                <div class="form-group">
                        <div class="input-group date" id="TglBayar" data-target-input="nearest" >
                            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglBayar" id="TglBayar_FormSpa" placeholder="Pilih tanggal"/>
                            <div class="input-group-append" data-target="#TglBayar" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                            </div>
                        </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm">
                <label class="text-muted">Pembayaran Dari</label>
            </div>
            <div class="col-sm">
                <div class="form-group">
                    <select class="form-control form-control-sm"  id="CashBank_FormSpa" required>  
                        <option value="" selected disabled>Pilih</option>
                        <option value="kas">Kas</option>
                        <option value="bank">Bank</option>  
                    </select>
                </div>
            </div>
        </div>

        <span id="DetailCashBankSpa"></span> 
        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCashBankSpa" style="display:none" />

        <br>


        <div class="row">
            <div class="col-sm">
                <div class="form-group">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="CheckDuluReject" value="true" required>
                        <label class="form-check-label" for="CheckDuluReject">
                            <i class="fa-solid fa-triangle-exclamation text-warning"></i> <quote class="text-warning"> Transaksi yang ditolak akan kembali ke Pic Alat</quote>
                        </label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="CheckDuluProses" value="true" required>
                        <label class="form-check-label" for="CheckDuluProses">
                            <i class="fa-solid fa-triangle-exclamation text-fuchsia"></i> <quote class="text-fuchsia"> Transaksi yang diproses akan menuju kas/bank</quote>
                        </label>
                    </div>
                </div>
            </div>
        </div>
        





        

        <input type="number" id="NilaiValidasi_FormSpa" value="<?php echo $NilaiValidasi_FormSpa; ?>" hidden>
        <input type="text" id="UploadInv_FormSpa" value="<?php echo $UploadInv_FormSpa; ?>" hidden>
        <input type="text" id="TypeTrans_FormSpa" value="<?php echo $TypeTrans_FormSpa; ?>" hidden>
        
        


        <?php
    }
?>

<!-- datetime propertis -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <script>
        $('#TglBayar').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
    </script>

<!-- kas bank -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#CashBank_FormSpa').change(function() {

                var CashBank_FormSpa = $('#CashBank_FormSpa').val();

                $("#loaderIcon-DetailCashBankSpa").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Spa/DetailCashBankSpa.php',
                        data: 'CashBank_FormSpa=' + CashBank_FormSpa,
                        success: function(data) {
                            $("#DetailCashBankSpa").html(data);
                            $("#loaderIcon-DetailCashBankSpa").hide();
                    }
                });
            });
        });
    </script>