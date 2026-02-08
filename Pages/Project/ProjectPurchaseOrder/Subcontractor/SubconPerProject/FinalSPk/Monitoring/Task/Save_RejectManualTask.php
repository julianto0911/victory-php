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

    $IdProjectAccess = $_SESSION['IdProjectAccess'];
    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;
    
    include('../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../Function/DatePendek.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormRejectTask'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonHd_FormRejectTask'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormRejectTask'])); 

    //content
    $IdTaskHapus_FormRejectTask = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHapus_FormRejectTask'])); 
    $AlasanPenolakan_FormRejectTask = mysqli_real_escape_string($koneksi, trim($_POST['AlasanPenolakan_FormRejectTask'])); 

    //tele
    $Tele = mysqli_query($koneksi, "SELECT
                                        TelegramNotif,
                                        ApiToken,
                                        ChatId
                                    FROM
                                        tr_project_setting
                                    WHERE
                                        IdProject = '".$IdProjectDefault."'
                                    ");
    $DataTele = mysqli_fetch_assoc($Tele);
    $TelegramNotif = $DataTele['TelegramNotif'];
    
    $ApiToken = $DataTele['ApiToken'];
    $ChatId = $DataTele['ChatId'];


    if($AlasanPenolakan_FormRejectTask != ''){
        $AlasanPenolakan_Kata = '[REJECT] '.$AlasanPenolakan_FormRejectTask;

        if($IdTaskHd == $IdTaskHapus_FormRejectTask){
            //menutup task
            $q1 = mysqli_query($koneksi,"UPDATE
                                                tr_task_hd
                                            SET
                                                StatusTaskHd = 'c',
                                                DoneBy = '".$UserId."',
                                                DoneDate = now()
                                            WHERE
                                                StatusTaskHd = 'a' AND
                                                IdTaskHd = '".$IdTaskHd."'
                                        ");
            if($q1){
                $q2 = mysqli_query($koneksi,"INSERT INTO
                                                    tr_task_dt
                                                    (IdTaskHd, KetTaskDt)
                                                    VALUES
                                                    ('".$IdTaskHd."', '".$AlasanPenolakan_Kata."')
                                                ");

                if($q2){
                    if($TelegramNotif == 'y'){
                        $Pesan = '🤖 SPK Subkon No ['.$IdDraftHd.'] dengan Task No ['.$IdTaskHapus_FormRejectTask.'] telah di tolak olah ['.$UserName.'] dengan alasan ['.$AlasanPenolakan_FormRejectTask.']. ';
    
                        $data = [
                        'chat_id' => $ChatId,
                        'text' => $Pesan,
                        ];
                        $responseTele = file_get_contents("https://api.telegram.org/bot$ApiToken/sendMessage?" . http_build_query($data));
                    }

                    ob_start();
                    include "../View_MonitoringSubkon.php";
                    $html = ob_get_contents();
                    ob_end_clean();
            
                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                    Anda telah berhasil menolak task ini.  Notifikasi telah dikirim via telegram.',
                        'html' => $html
                    );


                }
                else {
                    $gagal_q1 = mysqli_query($koneksi,"UPDATE
                                                            tr_task_hd
                                                        SET
                                                            StatusTaskHd = 'a',
                                                            DoneBy = '".$UserId."',
                                                            DoneDate = now()
                                                        WHERE
                                                            StatusTaskHd = 'c' AND
                                                            IdTaskHd = '".$IdTaskHd."'
                                                        ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, Silahkan ulangi kembali(Q2)',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, Silahkan ulangi kembali',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Anda sedang berada dalam task no '.$IdTaskHd.' Anda tidak bisa menolak task no '.$IdTaskHapus_FormDelTask,
            );
        }
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Alasan penolakan harus diisi !',
        );
    }

    echo json_encode($response);

?>


