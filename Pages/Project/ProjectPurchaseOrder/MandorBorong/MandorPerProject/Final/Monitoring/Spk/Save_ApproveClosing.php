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

    include('../../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../../Function/DatePendek.php');
    include('../../../../../../../../../Function/CompressImage.php');
    include '../../../../../../../../../Function/NotifTelegramVuk.php';
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_CloseSpkForm'])); 
    $IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_CloseSpkForm'])); 
    $AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_CloseSpkForm'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_CloseSpkForm'])); 
    $IdDiv_Pengirim = mysqli_real_escape_string($koneksi, trim($_POST['IdDivPengirim_CloseSpkForm'])); 

    //kontent
    $IdMandor_CloseSpkForm = mysqli_real_escape_string($koneksi, trim($_POST['IdMandor_CloseSpkForm'])); 

    //tele
    $NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_CloseSpkForm']));
    $TelegramNotif_CloseSpkForm = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_CloseSpkForm']));


    if($IdProjectDefault != '' AND $IdSpkUpahHd != '' AND $AsalTransaksi != '' AND $IdMandor_CloseSpkForm != ''){
        //cek status  tr_spk_upah_hd ==  e
        $q1 = mysqli_query($koneksi,"SELECT
                                        StatusSpkUpahHd 
                                    from
                                        tr_spk_upah_hd
                                    where
                                        IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                        IdMandor =  '".$IdMandor_CloseSpkForm."' AND
                                        KdMsCoaProjectHd = 4 AND
                                        IdProject = '".$IdProjectDefault."'
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusSpkUpahHd = $data_q1['StatusSpkUpahHd'];
        
        if($StatusSpkUpahHd == 'e'){
            //mengubah status  tr_spk_upah_hd
            $q2 = mysqli_query($koneksi,"UPDATE 
                                            tr_spk_upah_hd
                                        SET
                                            CloseApproveBy = '".$UserId."',
                                            CloseApproveDate = now(),
                                            StatusSpkUpahHd = 'z'
                                        WHERE
                                            IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                            IdMandor =  '".$IdMandor_CloseSpkForm."' AND
                                            KdMsCoaProjectHd = '4'  AND 
                                            StatusSpkUpahHd = 'e' AND
                                            IdProject = '".$IdProjectDefault."'
                                        ");
            if($q2){
                //mengubah status tr_opname_upah_hd 
                $q3 = mysqli_query($koneksi,"UPDATE
                                                tr_opname_upah_hd
                                            SET
                                                StatusOpnameUpahHd = 'z'
                                            WHERE
                                                IdSpkUpahHd = '".$IdSpkUpahHd."' and
                                                StatusOpnameUpahHd = 'c'
                                            ");

                if($q3){
                    if($TelegramNotif_CloseSpkForm == 'y'){
                         //mengirim notif ke telegram
                        $Pesan = '🤖 [#'.$IdProjectDefault.'-'.$NmProjectDefault.'] SPK Upah No ['.$IdSpkUpahHd.'] sudah ditutup oleh ['.$UserName.']. Transaksi ini hanya dapat dilihat via report.';

                        $data = [
                            'chat_id' => $chat_id_Vuk,
                            'text' => $Pesan,
                        ];
                        $responseTele = file_get_contents("https://api.telegram.org/bot$apiToken_Vuk/sendMessage?" . http_build_query($data));

                    }

                    ob_start();
                    include "../View_MonitoringUpah.php";
                    $html = ob_get_contents();
                    ob_end_clean();
        
                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                    Closing Approval SPK Upah No '.$IdSpkUpahHd.' berhasil.',
                        'html' => $html
                    );
                }
                else {
                    $gagal_q2 = mysqli_query($koneksi,"UPDATE 
                                                        tr_spk_upah_hd
                                                    SET
                                                        CloseApproveBy = null,
                                                        CloseApproveDate = null,
                                                        StatusSpkUpahHd = 'e'
                                                    WHERE
                                                        IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                        IdMandor =  '".$IdMandor_CloseSpkForm."' AND
                                                        KdMsCoaProjectHd = '4'  AND 
                                                        StatusSpkUpahHd = 'z' AND
                                                        IdProject = '".$IdProjectDefault."'
                                                    ");
                                        
                    $gagal_q3 = mysqli_query($koneksi,"UPDATE
                                                            tr_opname_upah_hd
                                                        SET
                                                            StatusOpnameUpahHd = 'c'
                                                        WHERE
                                                            IdSpkUpahHd = '".$IdSpkUpahHd."' and
                                                            StatusOpnameUpahHd = 'z'
                                                        ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
                    );
                }
            }
            else {
                $gagal_q2 = mysqli_query($koneksi,"UPDATE 
                                                        tr_spk_upah_hd
                                                    SET
                                                        CloseApproveBy = null,
                                                        CloseApproveDate = null,
                                                        StatusSpkUpahHd = 'e'
                                                    WHERE
                                                        IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                        IdMandor =  '".$IdMandor_CloseSpkForm."' AND
                                                        KdMsCoaProjectHd = '4'  AND 
                                                        StatusSpkUpahHd = 'z' AND
                                                        IdProject = '".$IdProjectDefault."'
                                                    ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval closing SPK gagal karena status transaksi ini sudah berubah !',
            );
        }
    }
    else{
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
        );
    }

    echo json_encode($response);

?>