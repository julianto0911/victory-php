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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddTask'])); 
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonHd_FormAddTask'])); 
    $AsalTransaksi = 'ho';

    //content
    $IdDivTujuan_FormAddTask = mysqli_real_escape_string($koneksi, trim($_POST['IdDivTujuan_FormAddTask'])); 
    $KetTask_FormAddTask = mysqli_real_escape_string($koneksi, trim($_POST['KetTask_FormAddTask'])); 
    $IdDiv_Pengirim = mysqli_real_escape_string($koneksi, trim($_POST['IdDivPengirim_FormAddTask'])); 
    $IdJabatanTujuan  = mysqli_real_escape_string($koneksi, trim($_POST['IdJabatanTujuan'])); 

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

    $TypeTransaksi = 'SP1';

    if($IdDivison_FormAddTask != 'null' and $KetTask_FormAddTask != '' and $IdDivTujuan_FormAddTask != 'null'){

        $q1 = mysqli_query($koneksi,"INSERT INTO 
                                        tr_task_hd
                                        (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate, ManualTask)
                                        VALUES
                                        ('".$IdDiv_Pengirim."','".$IdDivTujuan_FormAddTask."','".$IdProjectDefault."','".$TypeTransaksi."','".$IdDraftHd."','".$KetTask_FormAddTask."','a','".$MyIdJabatan."','".$IdJabatanTujuan."','".$UserId."',now(), 'y')
                                    ");
        
        if($q1){
            if($TelegramNotif == 'y'){
                //mengambil nama divisi 
                $q_div_asal = mysqli_query($koneksi,"SELECT
                                                        NmDivision AS NmDivisiAsal
                                                    FROM
                                                        sys_division
                                                    WHERE
                                                        IdDivison = '".$IdDiv_Pengirim."'
                                                    ");
                $data_q_div_asal = mysqli_fetch_array($q_div_asal);
                $NmDivisiAsal = $data_q_div_asal['NmDivisiAsal'];

                //mengambil nama divisi 
                $q_div_tujuan = mysqli_query($koneksi,"SELECT
                                                        NmDivision AS NmDivisiTujuan
                                                    FROM
                                                        sys_division
                                                    WHERE
                                                        IdDivison = '".$IdDivTujuan_FormAddTask."'
                                                    ");

                                                    
                $data_q_div_tujuan = mysqli_fetch_array($q_div_tujuan);
                $NmDivisiTujuan = $data_q_div_tujuan['NmDivisiTujuan'];


                if($TelegramNotif == 'y'){
                    $Pesan = '🤖 Ada task baru untuk transaksi SPK subkon No ['.$IdDraftHd.'] yang dikirimkan oleh ['.$UserName.'] dari divisi ['.$NmDivisiAsal.'] kepada divisi ['.$NmDivisiTujuan.']. ';
        
                    $data = [
                    'chat_id' => $ChatId,
                    'text' => $Pesan,
                    ];
                    $responseTele = file_get_contents("https://api.telegram.org/bot$ApiToken/sendMessage?" . http_build_query($data));
                }

            }


            ob_start();
            include "../View_MonitoringSubkon.php";
            $html = ob_get_contents();
                    ob_end_clean();
                            
            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ '.date("Y-m-d H:i:s").' : <br>
                            Task berhasil dikirimkan',
                'html' => $html
            );
        }
        else {
            $gagal_q1 = mysqli_query($koneksi,"DELETE FROM
                                                        tr_task_hd
                                                    WHERE
                                                        IdDiv_Asal = '".$IdDiv_Pengirim."' AND
                                                        IdDiv_Tujuan = '".$IdDivTujuan_FormAddTask."' AND
                                                        TypeTransaksi = '".$TypeTransaksi."' AND
                                                        StatusTaskHd = 'a' AND
                                                        InputBy = '".$UserId."'
                                                ");
            
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> transaksi gagal, silahkan ulangi kembali !',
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