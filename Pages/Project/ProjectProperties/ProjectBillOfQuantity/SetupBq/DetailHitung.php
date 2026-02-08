<?php session_start(); ?>
<div id="HitungDiv">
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

    include('../../../../../Connection/DbaConnection.php');
    include('../../../../../Library/inc.session.php');
    include('../../../../../Function/DateToIndo.php');
    include('../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../Function/Enkripsi/function.php');
    include('../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormHitungBobot'])); 
    $IdProjectBqHd = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectBqHd_FormHitungBobot'])); 
    $NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi'])); 

    if($NilaiValidasi == 1){    
        //mengambil gt all
        $GtAll = 0;
        $q1 = mysqli_query($koneksi,"SELECT
                                            QtySetupDt AS QtySetupDt_atas,
                                            HargaSatuanDt AS HargaSatuanDt_atas
                                        FROM
                                            tr_project_bq_setup_hd,
                                            tr_project_bq_setup_dt
                                        WHERE
                                            tr_project_bq_setup_hd.IdSetupHd = tr_project_bq_setup_dt.IdSetupHd and
                                            tr_project_bq_setup_hd.IdProjectBqHd = '".$IdProjectBqHd."'
                                    ");

        while($data_q1 = mysqli_fetch_array($q1)){
            $QtySetupDt_atas = $data_q1['QtySetupDt_atas'];
            $HargaSatuanDt_atas = $data_q1['HargaSatuanDt_atas'];
            $Subtotal_atas = $QtySetupDt_atas * $HargaSatuanDt_atas;

            $GtAll = $GtAll + $Subtotal_atas;

           
        }

        ?>
            <div class="row">
                <div class="col-sm">
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="CheckDulu_FormHitungBobot" value="true" required>
                                <label class="form-check-label" for="CheckDulu_FormHitungBobot">
                                    <i class="fa-solid fa-triangle-exclamation text-warning"></i> 
                                        <quote class="text-warning"> PERHATIAN : <br> 
                                            Jumlah Grand Total Bill of Quantity ini adalah <quote class="text-bold text-lg text-lime">Rp. <?php echo number_format($GtAll,0,',','.'); ?></quote><br>
                                            Jika sudah benar, Silahkan Click Proses, maka system akan otomatis menghitung bobot setiap pekerjaan.<br>
                                            Jika belum sesuai, Silahkan Click Cancel, lalu cek kembali semua isi detail dari Bq ini.
                                            Perhitungan BQ ini dapat dilakukan berkali-kali sebelum di posting
                                        </quote>
                                </label>
                        </div>
                    </div>
                </div>
            </div>

            <input type="number" value="<?php echo $GtAll; ?>" id="GtAll_FormHitungBobot" hidden>
            <input type="number" value="<?php echo $NilaiValidasi; ?>" id="NilaiVal" hidden>
        <?php
    }
    else {
        ?>
            <input type="number" value="<?php echo $NilaiValidasi; ?>" id="NilaiVal" hidden>
        <?php
    }
   
?>
</div>