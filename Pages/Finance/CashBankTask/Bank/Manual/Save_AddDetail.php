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
    $IdTrCashBankHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrCashBankHd_FormAddDetail'])); 
    $KeluarMasuk = mysqli_real_escape_string($koneksi, trim($_POST['KeluarMasuk_FormAddDetail'])); 

    //content
    $IdMsCashBank_FormAddDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdMsCashBank_FormAddDetail']));
    $TotalDt_FormAddDetail_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalDt_FormAddDetail']));
    $TotalDt_FormAddDetail = preg_replace('/\D/','',$TotalDt_FormAddDetail_Kotor);
    $NoRefDt_FormAddDetail = mysqli_real_escape_string($koneksi, trim($_POST['NoRefDt_FormAddDetail']));
    $KetDt_FormAddDetail = mysqli_real_escape_string($koneksi, trim($_POST['KetDt_FormAddDetail']));
    

    if($IdTrCashBankHd != '' AND $IdMsCashBank_FormAddDetail != 'undefined' AND  $TotalDt_FormAddDetail != 'undefined'  AND $NoRefDt_FormAddDetail != 'undefined'  AND $KetDt_FormAddDetail != 'undefined'  AND $IdMsCashBank_FormAddDetail != 'null'  AND $TotalDt_FormAddDetail != '' AND $NoRefDt_FormAddDetail != ''){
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
            //cek double 
            $q2 = mysqli_query($koneksi,"SELECT
                                            IdTrCashBankDt 
                                        FROM
                                            tr_cashbank_dt
                                        WHERE
                                            IdMsCashBank = '".$IdMsCashBank_FormAddDetail."' and
                                            IdTrCashBankHd  = '".$IdTrCashBankHd."'
                                        ");
            $ada_q2 = mysqli_num_rows($q2);

            if($ada_q2 ==0){
                $q2 = mysqli_query($koneksi,"INSERT INTO 
                                                tr_cashbank_dt
                                                (IdTrCashBankHd, IdMsCashBank, TotalDt, KetDt, NoRefDt)
                                                VALUES
                                                ('".$IdTrCashBankHd."','".$IdMsCashBank_FormAddDetail."','".$TotalDt_FormAddDetail."','".$KetDt_FormAddDetail."','".$NoRefDt_FormAddDetail."')
                
                                            ");

                if($q2){
                    ob_start();
                    include "View_ManualDetail.php";
                    
                    $html = ob_get_contents();
                    ob_end_clean();
                                
                    $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                Detail untuk '.$IdTrCashBankHd.' dengan nomor referensi '.$NoRefDt_FormAddDetail.' berhasil ditambahkan',
                                    'html' => $html
                                );
                }
                else{
                    $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                            tr_cashbank_dt
                                                        WHERE
                                                            IdTrCashBankHd = '".$IdTrCashBankHd."' AND
                                                            IdMsCashBank = '".$IdMsCashBank_FormAddDetail."' AND
                                                            TotalDt = '".$TotalDt_FormAddDetail."' AND
                                                            KetDt = '".$KetDt_FormAddDetail."' AND
                                                            NoRefDt = '".$NoRefDt_FormAddDetail."'
                                                    ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Sumber penerimaan sudah pernah diinput pada transaksi ini. !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Penambahan detail gagal karena status transaksi sudah berubah !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
        );
    }

    echo json_encode($response);

?>