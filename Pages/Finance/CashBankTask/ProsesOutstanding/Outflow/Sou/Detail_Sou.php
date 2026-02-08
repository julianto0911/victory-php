<?php session_start(); ?>
<div id="Detail_Sou_div">  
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
    

    $NilaiValidasi_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_FormSou'])); 
    
    if($NilaiValidasi_FormSou == 1){
        $TypeTrans_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['TypeTrans_FormSou'])); 
        $IdProject_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormSou'])); 
        $IdSpkAlatHd_Spa_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkAlatHd_Spa_FormSou'])); 
        $NmProject_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormSou'])); 
        $IdLawanTrans_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['IdLawanTrans_FormSou'])); 

        $TotalDibayar_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['TotalDibayar_FormSou'])); 
        $JumlahPembayaran_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['JumlahPembayaran_FormSou'])); 
        $SisaPembayaran_FormSou = mysqli_real_escape_string($koneksi, trim($_POST['SisaPembayaran_FormSou'])); 

        ?>
            <div class="row">
                <div class="col-sm">
                    <label class="text-muted">
                        Nilai Tagihan 
                    </label> 
                </div>
                <div class="col-sm">
                    <div class="form-group">

                        <input type="text" id="GrandTotal_FormSou" class="form-control form-control-sm text-right" value="<?php echo $TotalDibayar_FormSou; ?>" readonly>
                    
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-sm">
                    <label class="text-muted">
                        Jumlah Pembayaran 
                    </label> 
                </div>
                <div class="col-sm">
                    <div class="form-group">

                        <input type="text" id="JumlahPembayaran_FormSou" class="form-control form-control-sm text-right" value="<?php echo $JumlahPembayaran_FormSou; ?>" readonly>
                    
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
                                <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglBayar" id="TglBayar_FormSou" placeholder="Pilih tanggal"/>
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
                        <select class="form-control form-control-sm"  id="CashBank_FormSou" required>  
                            <option value="" selected disabled>Pilih</option>
                            <option value="kas">Kas</option>
                            <option value="bank">Bank</option>  
                        </select>
                    </div>
                </div>
            </div>

            <span id="DetailCashBankSou"></span> 
            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCashBankSou" style="display:none" />

            <br>




            <input type="text" id="SisaTagihan_FormSou" value="<?php echo $SisaPembayaran_FormSou; ?>" readonly hidden>
            <input type="number" id="NilaiValidasi_FormSou" value="<?php echo $NilaiValidasi_FormSou; ?>" hidden>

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
            $('#CashBank_FormSou').change(function() {

                var CashBank_FormSou = $('#CashBank_FormSou').val();

                $("#loaderIcon-DetailCashBankSou").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Sou/DetailCashBankSou.php',
                        data: 'CashBank_FormSou=' + CashBank_FormSou,
                        success: function(data) {
                            $("#DetailCashBankSou").html(data);
                            $("#loaderIcon-DetailCashBankSou").hide();
                    }
                });
            });
        });
    </script>