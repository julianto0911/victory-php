<?php session_start(); ?>
<div id="Detail_Utama_I_Inv_div">    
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
    

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi'])); 
    
    if($NilaiValidasi == 1){
        $TypeTrans_I_Inv_Form = mysqli_real_escape_string($koneksi, trim($_POST['TypeTrans_I_Inv_Form'])); 
        $IdTrans_I_Inv_Form = mysqli_real_escape_string($koneksi, trim($_POST['IdTrans_I_Inv_Form'])); 
        $IdProject_I_Inv_Form = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_I_Inv_Form'])); 
        $NmProject_I_Inv_Form = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_I_Inv_Form'])); 
        $IdLawanTrans_I_Inv_Form1 = mysqli_real_escape_string($koneksi, trim($_POST['IdLawanTrans_I_Inv_Form1'])); 

        $q1 = mysqli_query($koneksi,"SELECT
                                        TotalInv,
                                        SisaTagihan
                                    FROM
                                        tr_finance_invoicing
                                    WHERE
                                        IdInv = '".$IdTrans_I_Inv_Form."' AND
                                        IdProject = '".$IdProject_I_Inv_Form."' AND 
                                        StatusInv = 'c'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $TotalInv = $data_q1['TotalInv'];
        $SisaTagihan = $data_q1['SisaTagihan'];

        ?>
            <div class="row">
                <div class="col-sm">
                    Nilai Incoice
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <input type="text" id="TotalInv_FormOT" class="form-control form-control-sm text-right" value="<?php echo number_format($TotalInv,0,',','.'); ?>" readonly>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    Sisa Tagihan
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <input type="text" id="SisaTagihan_FormOT" class="form-control form-control-sm text-right" value="<?php echo number_format($SisaTagihan,0,',','.'); ?>" readonly>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    Jumlah Terima Pembayaran
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <input type="text" id="JumlahPembayaran_FormOT" class="form-control form-control-sm text-right" value="<?php echo number_format($SisaTagihan,0,',','.'); ?>"  onfocus="this.value=''">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    Tanggal Terima Pembayaran
                </div>
                <div class="col-sm">
                    <div class="form-group">
                            <div class="input-group date" id="TglTerima" data-target-input="nearest" >
                                <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglTerima" id="TglTerima_FormOT" placeholder="Pilih tanggal"/>
                                <div class="input-group-append" data-target="#TglTerima" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    Penerimman Ke
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <select class="form-control form-control-sm"  id="CashBank" required>  
                            <option value="" selected disabled>Pilih</option>
                            <option value="kas">Kas</option>
                            <option value="bank">Bank</option>  
                        </select>
                    </div>
                </div>
            </div>

            <span id="DetailCashBank"></span> 
            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCashBank" style="display:none" />


            <input type="number" id="NilaiValidasi_FormOT" value="<?php echo $NilaiValidasi; ?>" hidden>
            








            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
            <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
            <script>
                $('#TglTerima').datetimepicker({
                    format: 'DD-MM-YYYY',
                    autoclose: true,
                    todayHighlight: true
                });
            </script>

            <!-- kas bank -->
                <script type="text/javascript">
                    $(document).ready(function() {
                        $('#CashBank').change(function() {

                            var CashBank = $('#CashBank').val();

                            $("#loaderIcon-DetailCashBank").show();

                            $.ajax({
                                type: 'POST',
                                url: 'Pages/Finance/CashBankTask/DetailCashBank.php',
                                data: 'CashBank=' + CashBank,
                                success: function(data) {

                                    $("#DetailCashBank").html(data);
                                    $("#loaderIcon-DetailCashBank").hide();
                                }
                            });
                        });
                    });
                </script>

            <!-- Qty format number -->
                <script type="text/javascript">
                    var rupiah = document.getElementById('JumlahPembayaran_FormOT');
                    rupiah.addEventListener('keyup', function(e){
                        // tambahkan 'Rp.' pada saat form di ketik
                        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
                        rupiah.value = formatRupiah(this.value, '');
                    });

                    /* Fungsi formatRupiah */
                    function formatRupiah(angka, prefix){
                        var number_string = angka.replace(/[^,\d]/g, '').toString(),
                        split   		= number_string.split(','),
                        sisa     		= split[0].length % 3,
                        rupiah     		= split[0].substr(0, sisa),
                        ribuan     		= split[0].substr(sisa).match(/\d{3}/gi);

                        // tambahkan titik jika yang di input sudah menjadi angka ribuan
                        if(ribuan){
                            separator = sisa ? '.' : '';
                            rupiah += separator + ribuan.join('.');
                        }

                        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                        return prefix == undefined ? rupiah : (rupiah ? '' + rupiah : '');
                    }
                </script>

        <?php
    }
?>
</div>

    
    