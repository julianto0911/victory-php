<?php
    session_start();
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
    include('../../../../../../../../../Function/DatePendek.php');
    include('../../../../../../../../../Function/Enkripsi/function.php');
    include '../../../../../../../../../Function/NotifTelegramVuk.php';
    
    date_default_timezone_set('Asia/Jakarta');
    

    //defalult
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefaultForm']));
    $IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormApprove']));
    $AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormApprove']));
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormApprove']));
    $TabWindow =  mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault']));

    //konten
    $IdOpnameUpahHd_FormApprove =  mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormApprove']));

    //notif
    $NmProject_FormApprove =  mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormApprove']));
    $TelegramNotif =  mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormApprove']));

    if(isset($_POST['CheckDulu_FormApprove'])){
        if($IdProjectDefault != '' AND $TabWindow != '' AND $IdOpnameUpahHd_FormApprove != '' AND $IdSpkUpahHd != ''){
                
                //mengecek status tr_opname_upah_hd == b
                    $q1 = mysqli_query($koneksi,"SELECT
                                                        StatusOpnameUpahHd,
                                                        TotalOpname,
                                                        TotalPotongCn
                                                    FROM
                                                        tr_opname_upah_hd
                                                    WHERE
                                                        IdOpnameUpahHd = '".$IdOpnameUpahHd_FormApprove."' AND
                                                        IdSpkUpahHd = '".$IdSpkUpahHd."'
                                                ");
                    $data_q1 = mysqli_fetch_array($q1);
                    $StatusOpnameUpahHd = $data_q1['StatusOpnameUpahHd'];
                    $TotalOpname = $data_q1['TotalOpname'];
                    $TotalPotongCn = $data_q1['TotalPotongCn'];
                    $SisaTagihan = $TotalOpname - $TotalPotongCn;

                    if($StatusOpnameUpahHd == 'b'){
                        //update status 
                        $q2 = mysqli_query($koneksi,"UPDATE
                                                        tr_opname_upah_hd
                                                    SET
                                                        StatusOpnameUpahHd = 'c',
                                                        ApproveBy = '".$UserId."',
                                                        ApproveDate = now()
                                                    WHERE
                                                        IdOpnameUpahHd = '".$IdOpnameUpahHd_FormApprove."' AND
                                                        IdSpkUpahHd = '".$IdSpkUpahHd."' and
                                                        StatusOpnameUpahHd = 'b'  
                                                    ");
                        if($q2){
                            if($TelegramNotif == 'y'){
                                $Pesan = '🤖 [#'.$IdProjectDefault.'-'.$NmProject_FormApprove.'] Opname No ['.$IdOpnameUpahHd_FormApprove.'] untuk SPK upah No ['.$IdSpkUpahHd.'] sudah diapprove oleh ['.$UserName.'].';
        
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
                                            Opname No '.$IdOpnameUpahHd_FormApprove.' untuk SPK no '.$IdSpkUpahHd.' berhasil diapprove. ',
                                'html' => $html
                            );
                        }
                        else {
                            $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                    tr_opname_upah_hd
                                                                SET
                                                                    StatusOpnameUpahHd = 'b',
                                                                    ApproveBy = null,
                                                                    ApproveDate = null
                                                                WHERE
                                                                    IdOpnameUpahHd = '".$IdOpnameUpahHd_FormApprove."' AND
                                                                    IdSpkUpahHd = '".$IdSpkUpahHd."' and
                                                                    StatusOpnameUpahHd = 'c'  
                                                                ");
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal, Silahkan ulangi kembali !',
                            );                         
                        }

                        
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status Opname sudah berubah, silahkan refresh browser dan ulangi kembali !',
                        );
                    }
                
                
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu !',
        );
    }
    

    echo json_encode($response);
    

?>