<?php
    session_start();

    //reject OD opname
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/DatePendek.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include '../../../../../../../Function/NotifTelegramVuk.php';
    
    date_default_timezone_set('Asia/Jakarta');
    

    //defalult
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefaultForm']));
    $IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormApprove']));
    $AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormApprove']));
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormApprove']));
    $TabWindow =  mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault']));

    //konten
    $IdOpnameUpahHd_FormApprove =  mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormApprove']));

    $AlasanPenolakanApproval = mysqli_real_escape_string($koneksi, trim($_POST['AlasanPenolakanApproval']));

    //notif
    $NmProject_FormApprove =  mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormApprove']));
    $TelegramNotif =  mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormApprove']));


    //hanya proses dari task
    if($IdTaskHd != 0){
        //cek task apa masih tersedia
        $q9 = mysqli_query($koneksi,"SELECT
                                        StatusTaskHd
                                    FROM
                                        tr_task_hd
                                    WHERE
                                        IdTaskHd = '".$IdTaskHd."' AND
                                        IdProject =  '".$IdProjectDefault."'         
                                ");
        $data_q9 = mysqli_fetch_assoc($q9);
        $StatusTaskHd = $data_q9['StatusTaskHd'];

        if($StatusTaskHd == 'a'){
            if(isset($_POST['CheckDulu_FormApprove'])){
                if($IdProjectDefault != '' AND $TabWindow != '' AND $IdOpnameUpahHd_FormApprove != '' AND $IdSpkUpahHd != ''){
                    if($AlasanPenolakanApproval != ''){
                        $AlasanPenolakanApproval_insert = '[REJECT] '.$AlasanPenolakanApproval;

                        //mengecek status tr_opname_upah_hd == b
                        $q1 = mysqli_query($koneksi,"SELECT
                                                            StatusOpnameUpahHd
                                                        FROM
                                                            tr_opname_upah_hd
                                                        WHERE
                                                            IdOpnameUpahHd = '".$IdOpnameUpahHd_FormApprove."' AND
                                                            IdSpkUpahHd = '".$IdSpkUpahHd."'
                                                    ");
                        $data_q1 = mysqli_fetch_array($q1);
                        $StatusOpnameUpahHd = $data_q1['StatusOpnameUpahHd'];

                        if($StatusOpnameUpahHd == 'b'){
                            //menutup task
                            $q3 = mysqli_query($koneksi,"UPDATE
                                                            tr_task_hd
                                                        SET
                                                            StatusTaskHd = 'c',
                                                            DoneBy = '".$UserId."',
                                                            DoneDate = now()
                                                        WHERE
                                                            StatusTaskHd = 'a' AND
                                                            IdTaskHd  = '".$IdTaskHd."' AND
                                                            NoTransaksi = '".$IdSpkUpahHd."'
                                                        ");

                            if($q3){
                                //membuat tr_task_dt
                                $q4 = mysqli_query($koneksi,"INSERT INTO
                                                                tr_task_dt
                                                                    (IdTaskHd, KetTaskDt)
                                                                    VALUES
                                                                    ('".$IdTaskHd."', '".$AlasanPenolakanApproval_insert."')
                                                            ");

                                if($q4){
                                    //update status  tr_opname_upah_hd  b --> a
                                    $q2 = mysqli_query($koneksi,"UPDATE
                                                                    tr_opname_upah_hd
                                                                SET
                                                                    StatusOpnameUpahHd = 'a',
                                                                    ApproveBy = null,
                                                                    ApproveDate = null
                                                                WHERE
                                                                    IdOpnameUpahHd = '".$IdOpnameUpahHd_FormApprove."' AND
                                                                    IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                                    StatusOpnameUpahHd = 'b'  
                                                                ");
                                                                
                                    if($q2){
                                        if($TelegramNotif == 'y'){
                                            $Pesan = '🤖 [#'.$IdProjectDefault.'-'.$NmProject_FormApprove.'] Opname No ['.$IdOpnameUpahHd_FormApprove.'] untuk SPK upah No ['.$IdSpkUpahHd.'] Ditolak oleh ['.$UserName.']. Saat ini transaksi sudah kembali ke project Qs untuk dihapus/diperbaiki';
                    
                                            $data = [
                                                'chat_id' => $chat_id_Vuk,
                                                'text' => $Pesan,
                                            ];
                                            $responseTele = file_get_contents("https://api.telegram.org/bot$apiToken_Vuk/sendMessage?" . http_build_query($data));
                                        }
            
            
                                        ob_start();
                                        include "View_OpnameUpah.php";
                                        $html = ob_get_contents();
                                        ob_end_clean();
                                                
                                        $response = array(
                                            'status' => 'sukses',
                                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                        Opname No '.$IdOpnameUpahHd_FormApprove.' untuk SPK no '.$IdSpkUpahHd.' berhasil direject. Saat ini transaksi sudah kembali ke project Qs untuk dihapus/diperbaiki',
                                            'html' => $html
                                        );

                                    }
                                    else {
                                        $gagal_q4 = mysqli_query($koneksi,"DELETE FROM  
                                                                                tr_task_dt
                                                                                WHERE
                                                                                IdTaskHd = '".$IdTaskHd."' AND
                                                                                KetTaskDt = '".$AlasanPenolakanApproval_insert."'
                                                                        ");

                                        $gagal_q3 =  mysqli_query($koneksi,"UPDATE
                                                                                tr_task_hd
                                                                            SET
                                                                                StatusTaskHd = 'a',
                                                                                DoneBy = null,
                                                                                DoneDate = null
                                                                            WHERE
                                                                                StatusTaskHd = 'c' AND
                                                                                IdTaskHd  = '".$IdTaskHd."' AND
                                                                                NoTransaksi = '".$IdSpkUpahHd."'
                                                                            ");
                                        $response = array(
                                            'status' => 'gagal',
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Reject gagal, Silahkan ulangi kembali !',
                                        );
                                    }
                                }
                                else {
                                    $gagal_q3 =  mysqli_query($koneksi,"UPDATE
                                                                            tr_task_hd
                                                                        SET
                                                                            StatusTaskHd = 'a',
                                                                            DoneBy = null,
                                                                            DoneDate = null
                                                                        WHERE
                                                                            StatusTaskHd = 'c' AND
                                                                            IdTaskHd  = '".$IdTaskHd."' AND
                                                                            NoTransaksi = '".$IdSpkUpahHd."'
                                                                        ");
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Reject gagal, Silahkan ulangi kembali !',
                                    );
                                }
                            }
                            else {
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Reject gagal, Silahkan ulangi kembali !',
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
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Alasan penolakan harus diisi !',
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
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Task nomor '.$IdTaskHd.' sudah tidak aktif lagi.. silahkan refresh browser dan kembali ke task list',
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan proses transaksi ini melalui task yang tersedia pada my task !',
        );
    }
    
    echo json_encode($response);
    
?>