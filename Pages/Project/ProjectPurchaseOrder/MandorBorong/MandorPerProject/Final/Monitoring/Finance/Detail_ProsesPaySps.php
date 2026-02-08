<?php session_start(); ?>
<div id="Detail_Sps_div">  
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

    $IdProjectAccess = $_SESSION['IdProjectAccess'];
    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
            
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_FormSps'])); 
    
    if($NilaiValidasi_FormSps == 1){
        $TypeTrans_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['TypeTrans_FormSps'])); 
        $IdProject_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormSps'])); 
        $IdPayment_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['IdPayment_FormSps'])); //id payment
        $IdSpkUpahHd_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormSps'])); //id referensi
        $NmProject_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormSps'])); 
        $IdLawanTrans_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['IdLawanTrans_FormSps'])); 

        $TotalTagihan_FormSps = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormSps'])); 

        /*
        echo 'TypeTrans_FormSps = '.$TypeTrans_FormSps.'<br>';
        echo 'IdProject_FormSps = '.$IdProject_FormSps.'<br>';
        echo 'IdPayment_FormSps = '.$IdPayment_FormSps.'<br>';
        echo 'IdSpkUpahHd_FormSps = '.$IdSpkUpahHd_FormSps.'<br>';
        echo 'NmProject_FormSps = '.$NmProject_FormSps.'<br>';
        echo 'IdLawanTrans_FormSps = '.$IdLawanTrans_FormSps.'<br>';
        echo 'TotalTagihan_FormSps = '.$TotalTagihan_FormSps.'<br>';
        */
        

        

        ?>
            <div class="row">
                <div class="col-sm">
                    <label class="text-muted"> Nilai Tagihan</label>
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <input type="text" class="form-control form-control-sm text-right" id="GrandTotal_FormSps" readonly value="<?php echo $TotalTagihan_FormSps; ?>">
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
                                <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglBayar" id="TglBayar_FormSps" placeholder="Pilih tanggal"/>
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
                        <select class="form-control form-control-sm"  id="CashBank_FormSps" required>  
                            <option value="" selected disabled>Pilih</option>
                            <option value="kas">Kas</option>
                            <option value="bank">Bank</option>  
                        </select>
                    </div>
                </div>
            </div>

            
            <span id="DetailCashBankSps"></span> 
            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCashBankSps" style="display:none" />
               
        <?php

    }
?>

</div>

<input type="number" id="NilaiValidasi_FormSps" value="<?php echo $NilaiValidasi_FormSps; ?>" hidden>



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
            $('#CashBank_FormSps').change(function() {

                var CashBank_FormSps = $('#CashBank_FormSps').val();
                var IdProject_FormSps = $('#IdProject_FormSps').val();

                $("#loaderIcon-DetailCashBankSps").show();

                    $.ajax({
                        type: 'POST',
                        url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Finance/DetailCashBankSps.php',
                        data: 'CashBank_FormSps=' + CashBank_FormSps + '&IdProject_FormSps =' + IdProject_FormSps,
                        success: function(data) {
                            $("#DetailCashBankSps").html(data);
                            $("#loaderIcon-DetailCashBankSps").hide();
                    }
                });
            });
        });
    </script>