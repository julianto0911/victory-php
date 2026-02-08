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
    include('../../../../../../../Function/CompressImage.php');
    
    
    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_DefaultFormResponPm'])); 
    $IdSpkSubkonHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormResponPm'])); 
    $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormResponPm'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdDefault_FormResponPm'])); 

    //header
    $IdOpnameUpahHd_FormResponPm = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormResponPm'])); 

    //validasi buka switch
    $ValidasiBuka_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['ValidasiBuka_FormPost'])); 

    //TASK to OD
    $IdDivTujuanOd = 7; //lapangan HO
    $IdJabatanTujuanOd = 5; //Director //userlevel
    $TypeTransaksi = 'SOS';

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

        if($IdTaskHd != 0){
            if($ValidasiBuka_FormPost == 1){
                if($IdTaskHd != 0){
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

                    if($StatusTaskHd == 'a'){
                        //cek status tr_spk_subkon_hd == b
                        $q1 = mysqli_query($koneksi,"SELECT
                                                        StatusSubkonHd 
                                                    FROM
                                                        tr_spk_subkon_hd
                                                    WHERE
                                                        IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                        IdProject = '".$IdProjectDefault."' AND
                                                        KdMsCoaProjectHd = 3
                                                    ");
                        $data_q1 = mysqli_fetch_array($q1);
                        $StatusSpkUpahHd = $data_q1['StatusSubkonHd'];

                        if($StatusSpkUpahHd == 'c'){
                            //MENUTUP TASK LAMA
                            $q2 = mysqli_query($koneksi,"UPDATE
                                                            tr_task_hd
                                                        SET
                                                            StatusTaskHd = 'c',
                                                            DoneBy = '".$UserId."',
                                                            DoneDate = now()
                                                        WHERE
                                                            StatusTaskHd = 'a' AND
                                                            IdTaskHd = '".$IdTaskHd."'
                                                    ");
                            if($q2){
                                //TASK  PM --> OD
                                    $q4 = mysqli_query($koneksi,"INSERT INTO
                                                                        tr_task_hd
                                                                        (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                                        VALUES
                                                                        ('".$MyIdDivision."', '".$IdDivTujuanOd."', '".$IdProjectDefault."', '".$TypeTransaksi."', '".$IdSpkSubkonHd."', 'Tolak atau Setujui Opname ini', 'a', '".$MyIdJabatan."', '".$IdJabatanTujuanOd."', '".$UserId."', now())
                                                                    ");
                                    if($q4){
                                            //update  tr_subkon_opname_hd d --> a
                                            $q200 = mysqli_query($koneksi,"UPDATE
                                                                            tr_opname_subkon_hd
                                                                        SET
                                                                            StatusOpnameSubkonHd = 'b',
                                                                            PostBy = '".$UserId."',
                                                                            PostDate = now()
                                                                        WHERE
                                                                            IdOpnameSubkonHd = '".$IdOpnameUpahHd_FormResponPm."' AND
                                                                            IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                            StatusOpnameSubkonHd = 'd'                
                                                                    ");
                                            if($q200){
                                                if($TelegramNotif == 'y'){
                                                    $Pesan = '🤖 Opname subkon untuk SPK No ['.$IdSpkSubkonHd.'] dengan nomor opname ['.$IdOpnameUpahHd_FormResponPm.'] telah diapprove oleh ['.$UserName.']. Task saat ini sudah berada di OD.';
                    
                                                    $data = [
                                                    'chat_id' => $ChatId,
                                                    'text' => $Pesan,
                                                    ];
                                                    $responseTele = file_get_contents("https://api.telegram.org/bot$ApiToken/sendMessage?" . http_build_query($data));
                                                }
                    
                                                ob_start();
                                                include "View_OpnameSubkon.php";
                                                $html = ob_get_contents();
                                                ob_end_clean();
                                            
                                                $response = array(
                                                    'status' => 'sukses',
                                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                                                                    Opname SPK Subkon No '.$IdOpnameUpahHd_FormResponPm.' Untuk SPK No '.$IdSpkSubkonHd.' berhasil diapprove.',
                                                    'html' => $html
                                                );
                                            }
                                            else {
                                                //gagal q200
                                                $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                                tr_task_hd
                                                                            SET
                                                                                StatusTaskHd = 'a',
                                                                                DoneBy = null,
                                                                                DoneDate = null
                                                                            WHERE
                                                                                StatusTaskHd = 'c' AND
                                                                                IdTaskHd = '".$IdTaskHd."'
                                                                        ");
                                                $gagal_q3 = mysqli_query($koneksi,"DELETE FROM
                                                                                        tr_task_dt
                                                                                    WHERE
                                                                                        IdTaskHd = '".$IdTaskHd."' AND
                                                                                        KetTaskDt = '".$AlasanTolak_Kata."'
                                                                                    ");
                                                $gagal_q4 = mysqli_query($koneksi,"DELETE FROM
                                                                                            tr_task_hd
                                                                                        WHERE
                                                                                            IdDiv_Asal = '".$MyIdDivision."' AND
                                                                                            IdDiv_Tujuan = '".$IdDivTujuanQs."' AND
                                                                                            IdProject = '".$IdProjectDefault."' AND
                                                                                            TypeTransaksi = '".$TypeTransaksi."' AND
                                                                                            NoTransaksi = '".$IdSpkSubkonHd."' AND
                                                                                            KetTaskHd = 'Opname Tolakan dari PM' AND
                                                                                            StatusTaskHd = 'a' AND
                                                                                            IdJabatan_Asal = '".$MyIdJabatan."' AND
                                                                                            IdJabatan_Tujuan = '".$IdJabatanTujuanQs."' AND
                                                                                            InputBy = '".$UserId."'
                                                                                    ");

                                                $gagal_q100 = mysqli_query($koneksi,"UPDATE 
                                                                                        tr_spk_subkon_hd
                                                                                    SET
                                                                                        StatusSubkonHd = 'c'
                                                                                    WHERE
                                                                                        StatusSubkonHd = 'b' AND
                                                                                        IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                                        IdProject = '".$IdProjectDefault."' AND
                                                                                        KdMsCoaProjectHd = 3 
                                                                                    ");

                                                $response = array(
                                                    'status' => 'gagal',
                                                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q200) !',
                                                );
                                            }
                                        
                                        
                                    }
                                    else {
                                        //gagal q4
                                        $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                        tr_task_hd
                                                                    SET
                                                                        StatusTaskHd = 'a',
                                                                        DoneBy = null,
                                                                        DoneDate = null
                                                                    WHERE
                                                                        StatusTaskHd = 'c' AND
                                                                        IdTaskHd = '".$IdTaskHd."'
                                                                ");
                                        $response = array(
                                            'status' => 'gagal',
                                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q4) !',
                                        );
                                    }
                                
                               
                            }
                            else {
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Transaksi gagal, silahkan ulangi kembali (Q2) !',
                                );
                            }
                        }
                        else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal diposting karena status sudah berubah !',
                            );
                        }
                    }
                    else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Respon untuk task ini gagal karena status task sudah close. Silahkan refesh browser anda !',
                        );
                    }
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan proses transaksi ini melalui task yang tersedia pada my task !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan buka dan teliti dulu detail peklerjaan !',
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


