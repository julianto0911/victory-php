<?php session_start(); ?>
<div id="DetailAddDetailDiv">
<?php
    //mengambil session login
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];

    include('../../../../../Connection/DbaConnection.php');
    include('../../../../../Library/inc.session.php');
    include('../../../../../Function/DateToIndo.php');
    include('../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../Function/Enkripsi/function.php');
    include('../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi'])); 

    if($NilaiValidasi == 1){
        $KeluarMasuk_FormAddDetail = mysqli_real_escape_string($koneksi, trim($_POST['KeluarMasuk_FormAddDetail'])); 

            if($KeluarMasuk_FormAddDetail == 'o'){
                echo '<div class="card border border-danger">';
            }
            else{
                echo '<div class="card border border-success">';
            }
            ?>
            
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <?php 
                                    if($KeluarMasuk_FormAddDetail == 'i'){
                                        ?>
                                            <label for="IdMsCashBank_FormAddDetail" class="text-muted small">Terima Dari</label>
                                        <?php
                                    }
                                    else if($KeluarMasuk_FormAddDetail == 'o'){
                                        ?>
                                            <label for="IdMsCashBank_FormAddDetail" class="text-muted small">Keluar untuk</label>
                                        <?php
                                    }
                                ?>
                                
                                <select class="form-control select2"  id="IdMsCashBank_FormAddDetail" required>  
                                    <option value="" hidden selected disabled></option>
                                        <?php
                                            $q1 = mysqli_query($koneksi, "SELECT IdMsCashBank, NmMsCashBank FROM ms_cashbank WHERE AktifMsCashBank = 'y' AND KeluarMasukMsCashBank = '".$KeluarMasuk_FormAddDetail."' ORDER BY NmMsCashBank");
                                                while ($data_q1 = mysqli_fetch_array($q1)) {
                                                    $IdMsCashBank = $data_q1['IdMsCashBank'];
                                                    $NmMsCashBank = $data_q1['NmMsCashBank'];
            
                                                    echo "<option value=" . $IdMsCashBank . ">" .$NmMsCashBank. "</option>";
                                                }
                                        ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <label class="text-muted small">Amount</label>
                                <input type="text" class="form-control" id="TotalDt_FormAddDetail" spellcheck="false">
                            </div>
                        </div>
                        <div class="col-sm">
                            <div class="form-group">
                                <label class="text-muted small">No Referensi</label>
                                <input type="text" class="form-control" id="NoRefDt_FormAddDetail" spellcheck="false">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm">
                            <div class="form-group">
                                <label class="text-muted small">Keterangan</label>
                                <textarea class="form-control form-control-sm" id="KetDt_FormAddDetail" placeholder="Optional" spellcheck="false" rows="4"></textarea>
                            </div>
                        </div>
                    </div>





                </div>
            </div>


        <?php
    }
?>
<!-- select2 -->
    <script>
        $(function() {
            $('.select2').select2({
            })
        })
    </script>

<!-- TotalDt_FormAddDetail -->
    <script type="text/javascript">
		var rupiah = document.getElementById('TotalDt_FormAddDetail');
		rupiah.addEventListener('keyup', function(e){
			// tambahkan 'Rp.' pada saat form di ketik
			// gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
			rupiah.value = formatRupiah(this.value, 'Rp. ');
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
			return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
		}
	</script>

<!-- disable space -->
    <script>
        $("input#NoRefDt_FormAddDetail").on({
        keydown: function(e) {
            if (e.which === 32)
            return false;
        },
        change: function() {
            this.value = this.value.replace(/\s/g, "");
        }
        })
    </script>

</div>

    