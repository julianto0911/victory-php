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

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');
    include '../../../../../../../Function/NotifTelegramVuk.php';
    
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormPostCreditNote'])); 
    $IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormPostCreditNote'])); 

    //Isi
    $IdUpahCnDt_FormPostCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['IdUpahCnDt_FormPostCreditNote'])); 
    $IdMandorCreditNote_FormPostCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['IdMandorCreditNote_FormPostCreditNote'])); 
    $NmMandorCreditNote_FormPostCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['NmMandorCreditNote_FormPostCreditNote'])); 
    $TotalUpahCnDt_FormPostCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['TotalUpahCnDt_FormPostCreditNote'])); 

    //notif
    $NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormPostCreditNote'])); 
    $TelegramNotif_FormPostCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormPostCreditNote'])); 

    $AlasanTolak_FormApproveCreditNote_asal = mysqli_real_escape_string($koneksi, trim($_POST['AlasanTolak_FormApproveCreditNote'])); 
    $AlasanTolak_FormApproveCreditNote = '[REJECT ]'.$AlasanTolak_FormApproveCreditNote_asal;

    //task
    $IdTaskHd_FormPostCreditNote =  mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormPostCreditNote']));
    $IdDivTujuanTax = '2'; //lapangan ho
    $IdJabatanTax = '100'; //director
    $TypeTransaksi = 'MSU'; // monitoring upah 

    //proses harus melalu task
    if($IdTaskHd_FormPostCreditNote != 0){
        //cek task apa masih tersedia
        $q9 = mysqli_query($koneksi,"SELECT
                                            StatusTaskHd
                                        FROM
                                            tr_task_hd
                                        WHERE
                                            IdTaskHd = '".$IdTaskHd_FormPostCreditNote."' AND
                                            IdProject =  '".$IdProjectDefault."'         
                                    ");
        $data_q9 = mysqli_fetch_assoc($q9);
        $StatusTaskHd = $data_q9['StatusTaskHd'];

        if($StatusTaskHd == 'a'){
            if($AlasanTolak_FormApproveCreditNote_asal != ''){
                if($IdProjectDefault != '' AND $IdSpkUpahHd != '' AND $IdUpahCnDt_FormPostCreditNote != '' AND $IdMandorCreditNote_FormPostCreditNote != '' AND $NmMandorCreditNote_FormPostCreditNote != ''  AND $TotalUpahCnDt_FormPostCreditNote != ''){
                    // /cek status
                    $q1 = mysqli_query($koneksi,"SELECT
                                                        StatusUpahCnDt
                                                    FROM
                                                        tr_upah_cn_dt
                                                    WHERE
                                                        IdUpahCnDt  = '".$IdUpahCnDt_FormPostCreditNote."' AND
                                                        IdSpkUpahHd = '".$IdSpkUpahHd."'       
                                                ");
                    $data_q1 = mysqli_fetch_array($q1);
                    $StatusUpahCnDt = $data_q1['StatusUpahCnDt'];

                    if($StatusUpahCnDt == 'd'){
                        //close task OD
                            $q3 = mysqli_query($koneksi,"UPDATE
                                                                tr_task_hd
                                                            SET
                                                                StatusTaskHd = 'c',
                                                                DoneBy = '".$UserId."',
                                                                DoneDate = now()
                                                            WHERE
                                                                StatusTaskHd = 'a' AND
                                                                IdTaskHd = '".$IdTaskHd_FormPostCreditNote."' AND
                                                                NoTransaksi = '".$IdSpkUpahHd."'
                                                        ");

                            if($q3){
                                //update tr_upah_cn_dt d --> b
                                $q2 = mysqli_query($koneksi,"DELETE FROM
                                                                    tr_upah_cn_dt
                                                                WHERE
                                                                    IdUpahCnDt = '".$IdUpahCnDt_FormPostCreditNote."' AND
                                                                    IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                                    StatusUpahCnDt = 'd'
                                                                ");

                                if($q2){
                                    //menguirim task OD --> Tax
                                    $q4 = mysqli_query($koneksi,"INSERT INTO
                                                                    tr_task_dt
                                                                        (IdTaskHd, KetTaskDt)
                                                                        VALUES
                                                                        ('".$IdTaskHd_FormPostCreditNote."', '".$AlasanTolak_FormApproveCreditNote."')
                                                                    ");

                                    if($q4){
                                        if($TelegramNotif_FormPostCreditNote == 'y'){
                                            //mengirim notif ke telegram
                                            $Pesan = '🤖 [#'.$IdProjectDefault.'-'.$NmProjectDefault.'] Pengajuan Kasbon mandor ['.$NmMandorCreditNote_FormPostCreditNote.'] untuk SPK Upah No ['.$IdSpkUpahHd.'] dengan ID CN No ['.$IdUpahCnDt_FormPostCreditNote.'] telah di setujui oleh ['.$UserName.']. Saat ini kasbon sudah dihapus';
                        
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
                                                        Credit Note No '.$IdUpahCnDt_FormPostCreditNote.' untuk SPK Upah No '.$IdSpkUpahHd.' dengan nama mandor '.$NmMandorCreditNote_FormPostCreditNote.' berhasil direject. Saat ini pengajuan kasbon ini berhasil dihapus.',
                                            'html' => $html
                                        );



                                    }
                                    else {
                                        $gagal_q2 = mysqli_query($koneksi,"DELETE FROM
                                                                                tr_upah_cn_dt
                                                                            WHERE
                                                                                IdUpahCnDt = '".$IdUpahCnDt_FormPostCreditNote."' AND
                                                                                IdSpkUpahHd = '".$IdSpkUpahHd."' AND
                                                                                StatusUpahCnDt = 'd'
                                                                            ");

                                        $gagal_q3 = mysqli_query($koneksi,"UPDATE
                                                                            tr_task_hd
                                                                        SET
                                                                            StatusTaskHd = 'a',
                                                                            DoneBy = null,
                                                                            DoneDate = null
                                                                        WHERE
                                                                            StatusTaskHd = 'c' AND
                                                                            IdTaskHd = '".$IdTaskHd_FormPostCreditNote."' AND
                                                                            NoTransaksi = '".$IdSpkUpahHd."'
                                                                    ");

                                        $response = array(
                                            'status' => 'gagal',
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal, silahkan ulangi kembali !',
                                        );
                                    }
                                }
                                else {
                                    $gagal_q3 = mysqli_query($koneksi,"UPDATE
                                                                            tr_task_hd
                                                                        SET
                                                                            StatusTaskHd = 'a',
                                                                            DoneBy = null,
                                                                            DoneDate = null
                                                                        WHERE
                                                                            StatusTaskHd = 'c' AND
                                                                            IdTaskHd = '".$IdTaskHd_FormPostCreditNote."' AND
                                                                            NoTransaksi = '".$IdSpkUpahHd."'
                                                                    ");

                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal, silahkan ulangi kembali !',
                                    );
                                }
                            }
                            else {
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal, silahkan ulangi kembali !',
                                );
                            }
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal, Status sudah berubah !',
                        );
                    }
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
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
        else{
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