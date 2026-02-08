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
    include('../../../../../../../../Function/CompressImage.php');
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormApprovePay'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdDefault_FormApprovePay'])); 
    $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormApprovePay'])); 
    $AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksiDefault_FormApprovePay'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHdDefault_FormApprovePay'])); 

    //konten
    $IdPayGeneral_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdPayGeneral_FormApprovePay'])); 
    $TotalTagihan_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormApprovePay'])); 
    $IdTaskGeneral_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskGeneral_FormApprovePay'])); //id task dari form

    //alasan
    $AlasanTolak_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['AlasanTolak_FormApprovePay']));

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



    if($AlasanTolak_FormApprovePay != ''){
        $AlasanTolak_Kata = '[REJECT ]'.$AlasanTolak_FormApprovePay;

        if($IdTaskHd == $IdTaskGeneral_FormApprovePay){
            if($IdProjectDefault != '' AND  $IdDraftHd != '' AND $AsalTransaksi != '' AND $IdTaskHd != '' AND $IdPayGeneral_FormApprovePay != ''){
                //MENGECEK APA TASK MASIH ADA
                $q00 = mysqli_query($koneksi,"SELECT
                                                    StatusTaskHd
                                                FROM
                                                    tr_task_hd
                                                WHERE
                                                    IdTaskHd = '".$IdTaskHd."'
                                                ");
                $data_q00 = mysqli_fetch_assoc($q00);
                $StatusTaskHd = $data_q00['StatusTaskHd'];
                        
                if($StatusTaskHd == 'b'){
                    //cek status tr_subkon_payment == b
                    $q1 = mysqli_query($koneksi,"SELECT
                                                    StatusSubPay AS StatusPayCek
                                                FROM
                                                    tr_subkon_payment
                                                WHERE
                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                    IdSubkonPayment = '".$IdPayGeneral_FormApprovePay."'        
                                                ");
                    $data_q1 = mysqli_fetch_array($q1);
                    $StatusPayCek = $data_q1['StatusPayCek'];

                    if($StatusPayCek == 'b'){
                        //MENGISI KETERNGANA REJECT
                        $q3 = mysqli_query($koneksi,"INSERT INTO
                                                            tr_task_dt
                                                            (IdTaskHd, KetTaskDt)
                                                            VALUES
                                                            ('".$IdTaskHd."', '".$AlasanTolak_Kata."')
                                                        ");
                        if($q3){
                            //update tr_subkon_payment
                            $q2 = mysqli_query($koneksi,"UPDATE
                                                            tr_subkon_payment                                        
                                                        SET
                                                            StatusSubPay = 'a'
                                                        WHERE
                                                            IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                            IdSubkonPayment = '".$IdPayGeneral_FormApprovePay."'  AND
                                                            StatusSubPay = 'b'
                                                        ");

                            if($q2){
                                //all done
                                if($TelegramNotif == 'y'){
                                    $Pesan = '🤖 Pengajuan Pembayaran kasbon atas SPK Subkon No ['.$IdDraftHd.'] telah ditolak oleh ['.$UserName.']. Saat ini transaksi sudah kembali ke finance untuk dihapus/diperbaiki.';
                            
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
                                                Pengajuan Pembayaran Credit note atas SPK Subkon No '.$IdDraftHd.' sebesar '.$TotalTagihan_FormApprovePay.' berhasil ditolak.',
                                    'html' => $html
                                );

                            }
                            else {
                                //gagal q2
                                $gagal_q3 = mysqli_query($koneksi,"DELETE FROM
                                                                            tr_task_dt
                                                                        WHERE
                                                                            IdTaskHd = '".$IdTaskHd."' AND
                                                                            KetTaskDt = '".$AlasanTolak_Kata."'
                                                                        ");
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal Silahkan ulangi kembali !(Q2)',
                                );                                 
                            }
                        }
                        else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal Silahkan ulangi kembali !',
                            );
                        }
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal karena status sudah berubah !',
                        );
                    }
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal karena task sudah tidak tersedia. Silahkan refresh browser anda!',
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan lakukan posting untuk task No '.$IdTaskHd,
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