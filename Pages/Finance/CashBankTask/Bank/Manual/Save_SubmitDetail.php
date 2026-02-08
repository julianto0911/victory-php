<?php
    session_start();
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
    

    //default
    $IdMsBank = mysqli_real_escape_string($koneksi, trim($_POST['IdMasukDana_view'])); 
    $TypeCashBank = mysqli_real_escape_string($koneksi, trim($_POST['TypeCashBank_view'])); 


    //konten
    $IdTrCashBankHd_ManualHeader = mysqli_real_escape_string($koneksi, trim($_POST['IdTrCashBankHd_ManualHeader'])); 
    $TglCashBank_ManualHeader = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglCashBank_ManualHeader']))); 
    $IdProject_ManualHeader = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_ManualHeader'])); 
    $IdLawanTransaksi_ManualHeader = mysqli_real_escape_string($koneksi, trim($_POST['IdLawanTransaksi_ManualHeader'])); 
    $KetHd_ManualHeader = mysqli_real_escape_string($koneksi, trim($_POST['KetHd_ManualHeader'])); 
    $TotalCashBank_FormAddDetail = mysqli_real_escape_string($koneksi, trim($_POST['TotalCashBank_FormAddDetail'])); 

    $a = ('detail_1='.$IdMsBank.'&detail_2='.$TypeCashBank);
    
    //cek status
    $q1 = mysqli_query($koneksi,"SELECT
                                    StatusCashBank
                                FROM
                                    tr_cashbank_hd
                                WHERE
                                    IdTrCashBankHd = '".$IdTrCashBankHd_ManualHeader."'
                                ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusCashBank = $data_q1['StatusCashBank'];

    if($StatusCashBank == 'm'){
        //SUMBIT FORM
            if(isset($_POST['BtnSubmitManual'])){
                $q2 = mysqli_query($koneksi,"UPDATE
                                                tr_cashbank_hd
                                            SET
                                                TglCashBank = '".$TglCashBank_ManualHeader."',
                                                TotalCashBank = '".$TotalCashBank_FormAddDetail."',
                                                KetHd = '".$KetHd_ManualHeader."',
                                                IdProject = '".$IdProject_ManualHeader."',
                                                IdLawanTransaksi = '".$IdLawanTransaksi_ManualHeader."',
                                                LastUpdateBy = '".$UserId."',
                                                LastUpdateDate = now()
                                            WHERE
                                                IdTrCashBankHd  = '".$IdTrCashBankHd_ManualHeader."' AND
                                                TypeCashBank = '".$TypeCashBank."' AND
                                                IdMasukDana = '".$IdMsBank."' AND
                                                StatusCashBank = 'm'
                                            ");


            

                if($q2){
                    echo"<script>window.alert ('Submit data berhasil.'); document.location.href='../../../../../media?page=d121&$a'; </script>";
                }
                else{
                    echo"<script>window.alert ('Transaksi gagal, silahkan ulangi kembali !'); window.history.go(-1)</script>";
                }
            }

        //HAPUS TRANSAKSI
            if(isset($_POST['BtnDelTransManual'])){
                $q3 = mysqli_query($koneksi,"DELETE FROM
                                                tr_cashbank_dt
                                            WHERE
                                                IdTrCashBankHd = '".$IdTrCashBankHd_ManualHeader."'
                                            ");

                $q4 = mysqli_query($koneksi,"DELETE FROM
                                                tr_cashbank_hd
                                            WHERE
                                                IdTrCashBankHd = '".$IdTrCashBankHd_ManualHeader."' AND
                                                StatusCashBank = 'm' AND
                                                IdLawanTransaksi = '".$IdLawanTransaksi_ManualHeader."' AND
                                                IdProject = '".$IdProject_ManualHeader."'
                                            ");
                if($q3 and $q4){
                    echo"<script>window.alert ('Transaksi berhasil dihapus.'); document.location.href='../../../../../media?page=d121&$a'; </script>";
                }
                else{
                    echo"<script>window.alert ('Transaksi gagal, silahkan ulangi kembali !'); window.history.go(-1)</script>";
                }
            }

        //AJUKAN POSTING
            if(isset($_POST['BtnToPosting'])){
               //cek dulu detail ada isinya
                $q5 = mysqli_query($koneksi,"SELECT
                                                IdTrCashBankDt
                                            FROM
                                                tr_cashbank_dt
                                            WHERE
                                                IdTrCashBankHd = '".$IdTrCashBankHd_ManualHeader."'
                                            ");
                $ada_q5 = mysqli_num_rows($q5);
                
                if($ada_q5 > 0){
                    //cek grand toral harus sama
                    $q6 = mysqli_query($koneksi,"SELECT
                                                    TotalCashBank AS Gt_Dba
                                                FROM
                                                    tr_cashbank_hd
                                                WHERE
                                                    IdTrCashBankHd = '".$IdTrCashBankHd_ManualHeader."' AND
                                                    StatusCashBank = 'm' AND
                                                    IdLawanTransaksi = '".$IdLawanTransaksi_ManualHeader."' AND
                                                    IdProject = '".$IdProject_ManualHeader."' 
                                                ");
                    $data_q6 = mysqli_fetch_array($q6);
                    $Gt_Dba = $data_q6['Gt_Dba'];

                    if($Gt_Dba == $TotalCashBank_FormAddDetail){
                        //update statuus
                        $q7 = mysqli_query($koneksi,"UPDATE
                                                        tr_cashbank_hd
                                                    SET
                                                        StatusCashBank = 'a'
                                                    WHERE
                                                        IdTrCashBankHd = '".$IdTrCashBankHd_ManualHeader."' AND
                                                        StatusCashBank = 'm' AND
                                                        IdLawanTransaksi = '".$IdLawanTransaksi_ManualHeader."' AND
                                                        IdProject = '".$IdProject_ManualHeader."' 
                                                    ");
                        if($q7){
                            echo"<script>window.alert ('Book to system berhasil.'); document.location.href='../../../../../media?page=d121&$a'; </script>";
                        }
                        else {
                            $gagal_q7 = mysqli_query($koneksi,"UPDATE
                                                            tr_cashbank_hd
                                                        SET
                                                            StatusCashBank = 'm'
                                                        WHERE
                                                            IdTrCashBankHd = '".$IdTrCashBankHd_ManualHeader."' AND
                                                            StatusCashBank = 'a' AND
                                                            IdLawanTransaksi = '".$IdLawanTransaksi_ManualHeader."' AND
                                                            IdProject = '".$IdProject_ManualHeader."' 
                                                    ");
                            echo"<script>window.alert ('Book to system gagal, Silahkan ualangi kembali !'); window.history.go(-1)</script>";
                        }
                    }
                    else {
                        echo"<script>window.alert ('Perubahan terakhir belum disubmit, Silahkan submit dulu sebelum book to system !'); window.history.go(-1)</script>";
                    }
                }
                else {
                    echo"<script>window.alert ('Book to System tidak dapat dilakukan karena Transaksi ini belum memiliki detail !'); window.history.go(-1)</script>";
                }
            }
    }
    else{
        echo"<script>window.alert ('Status Transaksi ini sudah berubah, anda akan diarahkan ke halaman Cash Bank list'); document.location.href='../../../../../media?page=d121&$a'; </script>";
    }
    
?>