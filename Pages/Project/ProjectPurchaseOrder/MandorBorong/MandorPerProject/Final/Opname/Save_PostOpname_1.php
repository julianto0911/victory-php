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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_DefaultFormPost_1'])); 
    $IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormPost_1'])); 
    $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormPost_1'])); 

    //header
    $IdOpnameUpahHd_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormPost_1'])); 
    $LihatDetailPekerjaanPost = mysqli_real_escape_string($koneksi, trim($_POST['LihatDetailPekerjaanPost_1'])); 
    
    
    //notif
    $NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormPost_1']));
    $TelegramNotif_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormPost_1']));

    //TO OD
    $DivTujuanOd = 7; //lapangan HO
    $IdJabatanOd = 5; //Director //userlevel
    $TypeTransaksi = 'SOU'; // halaman opname projectside
    $IdTaskHd_FormPost  = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormPost_1']));

    //hanya proses dari task
    if($IdTaskHd_FormPost != 0){
        //cek task apa masih tersedia
        $q9 = mysqli_query($koneksi,"SELECT
                                        StatusTaskHd
                                    FROM
                                        tr_task_hd
                                    WHERE
                                        IdTaskHd = '".$IdTaskHd_FormPost."' AND
                                        IdProject =  '".$IdProjectDefault."'         
                                ");
        $data_q9 = mysqli_fetch_assoc($q9);
        $StatusTaskHd = $data_q9['StatusTaskHd'];

        if($StatusTaskHd == 'a'){
            if(isset($_POST['CheckDulu_FormApprove'])){
                if($IdOpnameUpahHd_FormPost != '' AND $IdSpkUpahHd != ''){
                    //mengecek status tr_opname_upah_hd == d
                    $q1 = mysqli_query($koneksi,"SELECT
                                                    StatusOpnameUpahHd
                                                FROM
                                                    tr_opname_upah_hd
                                                WHERE
                                                    IdOpnameUpahHd = '".$IdOpnameUpahHd_FormPost."' AND
                                                    IdSpkUpahHd = '".$IdSpkUpahHd."' 
                                                ");

                    $data_q1 = mysqli_fetch_array($q1);
                    $StatusOpnameUpahHd = $data_q1['StatusOpnameUpahHd'];

                    if($StatusOpnameUpahHd == 'd'){
                        //update tr_opname_upah_hd d --> b
                        $q2 = mysqli_query($koneksi,"UPDATE
                                                            tr_opname_upah_hd
                                                        SET
                                                            StatusOpnameUpahHd = 'b',
                                                            PostBy = '".$UserId."', 
                                                            PostDate = now()
                                                        WHERE
                                                            StatusOpnameUpahHd = 'd' AND
                                                            IdOpnameUpahHd = '".$IdOpnameUpahHd_FormPost."' AND
                                                            IdSpkUpahHd = '".$IdSpkUpahHd."' 
                                                    ");
                        if($q2){
                            //menutup task
                            $q3 = mysqli_query($koneksi,"UPDATE
                                                                tr_task_hd
                                                            SET
                                                                StatusTaskHd = 'c',
                                                                DoneBy = '".$UserId."',
                                                                DoneDate = now()
                                                            WHERE
                                                                StatusTaskHd = 'a' AND
                                                                IdTaskHd  = '".$IdTaskHd_FormPost."' AND
                                                                NoTransaksi = '".$IdSpkUpahHd."'
                                                        ");
                            if($q3){
                                //mengirim task ke PM --> OD
                                $q4 = mysqli_query($koneksi,"INSERT INTO
                                                                tr_task_hd
                                                                    (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                                    VALUES
                                                                    ('".$MyIdDivision."', '".$DivTujuanOd."', '".$IdProjectDefault."', '".$TypeTransaksi."', '".$IdSpkUpahHd."', 'Silahkan Setujui atau tolak Opname mandor ini', 'a', '".$MyIdJabatan."', '".$IdJabatanOd."', '".$UserId."', now())
                                                            ");
                                if($q4){
                                    if($TelegramNotif_FormPost == 'y'){
                                        $Pesan = '🤖 [#'.$IdProjectDefault.'-'.$NmProjectDefault.'] Opname No ['.$IdOpnameUpahHd_FormPost.'] untuk SPK upah No ['.$IdSpkUpahHd.'] telah diapprove oleh ['.$UserName.']. Saat ini opname sedang menunggu Approval dari OD';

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
                                                        Opname SPK Upah No '.$IdOpnameUpahHd_FormPost.' Untuk SPK No '.$IdSpkUpahHd.' berhasil diapprove. Saat ini opname ini sedang menunggu approval OD',
                                        'html' => $html
                                    );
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
                                                                        IdTaskHd  = '".$IdTaskHd_FormPost."' AND
                                                                        NoTransaksi = '".$IdSpkUpahHd."'
                                                                ");

                                    $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                        tr_opname_upah_hd
                                                                    SET
                                                                        StatusOpnameUpahHd = 'b',
                                                                        PostBy = '".$UserId."', 
                                                                        PostDate = now()
                                                                    WHERE
                                                                        StatusOpnameUpahHd = 'd' AND
                                                                        IdOpnameUpahHd = '".$IdOpnameUpahHd_FormPost."' AND
                                                                        IdSpkUpahHd = '".$IdSpkUpahHd."' 
                                                                ");
                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal, Silahkan ulangi kembali!',
                                    );
                                }
                            }
                            else {
                                $gagal_q2 = mysqli_query($koneksi,"UPDATE
                                                                        tr_opname_upah_hd
                                                                    SET
                                                                        StatusOpnameUpahHd = 'b',
                                                                        PostBy = '".$UserId."', 
                                                                        PostDate = now()
                                                                    WHERE
                                                                        StatusOpnameUpahHd = 'd' AND
                                                                        IdOpnameUpahHd = '".$IdOpnameUpahHd_FormPost."' AND
                                                                        IdSpkUpahHd = '".$IdSpkUpahHd."' 
                                                                ");
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal, Silahkan ulangi kembali!',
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
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu !',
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
        else{
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Task nomor '.$IdTaskHd_FormPost.' sudah tidak aktif lagi.. silahkan refresh browser dan kembali ke task list',
            );
        }
    }
    else{
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan proses transaksi ini melalui task yang tersedia pada my task !',
        );
    }

    echo json_encode($response);
?>