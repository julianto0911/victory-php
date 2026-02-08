<?php session_start(); ?>
<div id="Detail_Utama_div">    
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
        $TypeTrans_Form = mysqli_real_escape_string($koneksi, trim($_POST['TypeTrans_Form'])); 
        $IdProject_Form = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_Form'])); 
        $IdTrans_Form = mysqli_real_escape_string($koneksi, trim($_POST['IdTrans_Form'])); 
        $NmProject_Form = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_Form'])); 
        $IdLawanTrans_Form = mysqli_real_escape_string($koneksi, trim($_POST['IdLawanTrans_Form'])); 

        //mengambil detail
        $q1 = mysqli_query($koneksi,"SELECT
                                        tr_po_hd.IdPaymentTerm,
                                        tr_po_hd.TermPaymentPersen,
                                        tr_po_hd.TermPaymentHari,
                                        tr_po_hd.GrandTotalPoHd,
                                        tr_po_hd.SisaTagihan,
                                        ms_payment_term.NmPaymentTerm
                                    FROM
                                        tr_po_hd,
                                        ms_payment_term
                                    WHERE
                                        tr_po_hd.IdPoHd = '".$IdTrans_Form."' AND
                                        tr_po_hd.IdProject  = '".$IdProject_Form."' AND
                                        tr_po_hd.IdSupplier  = '".$IdLawanTrans_Form."' AND
                                        tr_po_hd.IdPaymentTerm = ms_payment_term.IdPaymentTerm
                                    ");
        $data_q1 = mysqli_fetch_array($q1);

        $GrandTotalPoHd = $data_q1['GrandTotalPoHd'];
        $SisaTagihan = $data_q1['SisaTagihan'];

        //PAYMENT TERM
            $IdPaymentTerm = $data_q1['IdPaymentTerm'];
            $NmPaymentTerm = $data_q1['NmPaymentTerm'];
            $TermPaymentPersen = $data_q1['TermPaymentPersen'];
            $TermPaymentHari = $data_q1['TermPaymentHari'];


            if($IdPaymentTerm == 1){
                //tempo
                ?>
                    <div class="callout callout-info">
                        <p>Term payment untuk tagihan ini : <?php echo $NmPaymentTerm; ?>.</p>
                    </div>
                <?php
            }
            else if($IdPaymentTerm == 2){
                //cbd
                ?>
                    <div class="callout callout-info">
                        <p>
                            Payment Term : <?php echo $NmPaymentTerm; ?>.<br>
                            <quote class="text-muted">Bayarkan 100% dari nilai tagihan untuk transaksi ini.</quote>
                        </p>
                    </div>
                <?php
            }
            else if($IdPaymentTerm == 3){
                //pemb sebagian
                ?>
                    <div class="callout callout-info">
                        <p>
                            Payment Term : <?php echo $NmPaymentTerm; ?>.<br>
                            <quote class="text-muted">Uang muka (<?php echo $TermPaymentPersen; ?> %) sebesar Rp. <?php echo number_format((($GrandTotalPoHd*$TermPaymentPersen)/100), 0, ',', '.');?></quote><br>
                            <quote class="text-muted">Sisa tagihan dibayarkan <?php echo $TermPaymentHari; ?> hari setelah tanggal invoice</quote>
                        </p>
                    </div>
                <?php
            }

        //MENGECEK APA INV SUDAH DIPULOAD
            if($IdPaymentTerm == 2 or $IdPaymentTerm == 3 or $IdPaymentTerm == 1){
                $q2 = mysqli_query($koneksi,"SELECT
                                                IdTrUpload
                                            FROM
                                                tr_transaksi_upload
                                            WHERE
                                                TypeTransaksi = 'MPO' AND
                                                DocNumber = '".$IdTrans_Form."' AND
                                                IdProject = '".$IdProject_Form."' AND
                                                StatusTrUpload = 'y'
                                            ");
                $ada_q2 = mysqli_num_rows($q2);

                if($ada_q2 > 0){
                    $UploadInv = 'sudah';
                        ?>
                            <div class="callout callout-success">
                                <p>
                                    Invoce sudah diupload untuk transasi ini.<br>
                                    <quote class="text-muted">Anda sudah dapat membayar tagihan ini.</quote>
                                </p>
                            </div>
                        <?php
                }
                else {
                    ?>
                        <div class="callout callout-danger">
                            <p>
                                Belum ada invoice yang diupload untuk transaksi ini.<br>
                                <quote class="text-muted">Tagihan ini belum dapat di transfer.</quote>
                            </p>
                        </div>
                    <?php
                }
                
                
            }

        ?>
            <div class="row">
                <div class="col-sm">
                    Nilai Tagihan
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <input type="text" id="GrandTotal_Form" class="form-control form-control-sm text-right" value="<?php echo number_format($GrandTotalPoHd,0,',','.'); ?>" readonly>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    Sisa Tagihan
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <input type="text" id="SisaTagihan_Form" class="form-control form-control-sm text-right" value="<?php echo number_format($SisaTagihan,0,',','.'); ?>" readonly>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    Jumlah Yang Dibayarkan
                </div>
                <div class="col-sm">
                    <div class="form-group">
                        <?php
                            if($IdPaymentTerm == 2 or $IdPaymentTerm == 1 ){
                                //cbd
                                ?>
                                    <input type="text" id="JumlahPembayaran_Form" class="form-control form-control-sm text-right" value="<?php echo number_format($SisaTagihan,0,',','.'); ?>" readonly>
                                <?php
                            }
                            else if($IdPaymentTerm == 3){
                                //pembayaran dengan dp
                                if($SisaTagihan == $GrandTotalPoHd){
                                    ?>
                                        <input type="text" id="JumlahPembayaran_Form" class="form-control form-control-sm text-right" value="<?php echo number_format((($SisaTagihan*$TermPaymentPersen)/100),0,',','.'); ?>" readonly>
                                    <?php
                                }
                                else {
                                    ?>
                                        <input type="text" id="JumlahPembayaran_Form" class="form-control form-control-sm text-right" value="<?php echo number_format($SisaTagihan,0,',','.'); ?>" onfocus="this.value=''">
                                    <?php
                                }
                            }
                            
                        ?>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    Tanggal Pembayaran
                </div>
                <div class="col-sm">
                    <div class="form-group">
                            <div class="input-group date" id="TglBayar" data-target-input="nearest" >
                                <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglBayar" id="TglBayar_Form" placeholder="Pilih tanggal"/>
                                <div class="input-group-append" data-target="#TglBayar" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    Pembayaran Dari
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

            <input type="number" id="NilaiValidasi_Form" value="<?php echo $NilaiValidasi; ?>" hidden>
            <input type="text" id="UploadInv_Form" value="<?php echo $UploadInv; ?>" hidden>
        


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

<!-- format jumlah pembayaran -->
    <script type="text/javascript">
		var rupiah = document.getElementById('JumlahPembayaran_Form');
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