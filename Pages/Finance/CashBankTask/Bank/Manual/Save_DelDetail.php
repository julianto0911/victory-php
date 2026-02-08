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
    $IdTrCashBankHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrCashBankHd_FormDelDetail'])); 

    //content
    $NmMsCashBank_FormDelDetail = mysqli_real_escape_string($koneksi, trim($_POST['NmMsCashBank_FormDelDetail']));
    $NoRefDt_FormDelDetail = mysqli_real_escape_string($koneksi, trim($_POST['NoRefDt_FormDelDetail']));
    $IdTrCashBankDt_FormDelDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdTrCashBankDt_FormDelDetail']));
    $KeluarMasuk = mysqli_real_escape_string($koneksi, trim($_POST['KeluarMasuk_FormDelDetail']));

    //mengecek apa status tr_cashbank_hd masih  M
        $q1 = mysqli_query($koneksi,"SELECT
                                        StatusCashBank
                                    FROM
                                        tr_cashbank_hd
                                    WHERE
                                        IdTrCashBankHd = '".$IdTrCashBankHd."'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusCashBank = $data_q1['StatusCashBank'];

        if($StatusCashBank == 'm'){
            $q2 = mysqli_query($koneksi,"DELETE FROM
                                            tr_cashbank_dt
                                        WHERE
                                            IdTrCashBankDt = '".$IdTrCashBankDt_FormDelDetail."' AND
                                            IdTrCashBankHd = '".$IdTrCashBankHd."'
                                        ");
            if($q2){
                ob_start();
                include "View_ManualDetail.php";
                    
                $html = ob_get_contents();
                ob_end_clean();
                                
                $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                            <quote class="text-warning">'.$NmMsCashBank_FormDelDetail.' </quote> dengan nomor referensi <quote class="text-warning"> Rp. '.number_format($NoRefDt_FormDelDetail).' </quote> berhasil dihapus dari detail transaksi ini',
                                'html' => $html
                            );
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete detail gagal, silahkan ulangi kembali !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete detail transaski gagal karena status sudah berubah !',
            );
        }
    
        echo json_encode($response);
    
    ?>