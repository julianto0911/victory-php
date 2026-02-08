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
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_DefaultFormPost'])); 
    $IdSpkSubkonHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormPost'])); 
    $TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormPost'])); 
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdDefault_FormPost'])); 

    //header //pakai hanya install saja
    $IdOpnameUpahHd_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormPost'])); 
    $TotalInstall_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['TotalInstall_FormPost'])); 
    $TotalOpname_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['TotalOpname_FormPost']));  
    $TotalSupply_FormPost = 0;

    //hutang ,mandior
    $GrandTotalHutangMandor_FormPost = mysqli_real_escape_string($koneksi, trim($_POST['GrandTotalHutangMandor_FormPost']));
    
    //TO PM
    $DivTujuanPm = 6; //lapangan proyek
    $IdJabatanTujuanPm = 2; //manager //userlevel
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


    if($IdProjectDefault != '' AND $IdSpkSubkonHd != '' AND $TabWindow != '' AND $TotalInstall_FormPost != 'undefined' AND $TotalOpname_FormPost != 'undefined'  AND $GrandTotalHutangMandor_FormPost != 'undefined'){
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

        if($StatusSpkUpahHd == 'b' or $StatusSpkUpahHd == 'c'){
            //update status tr_spk_subkon_hd b --> c
            $q2 = mysqli_query($koneksi,"UPDATE 
                                                tr_spk_subkon_hd
                                            SET
                                                StatusSubkonHd = 'c'
                                            WHERE
                                                StatusSubkonHd = 'b' AND
                                                IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                IdProject = '".$IdProjectDefault."' AND
                                                KdMsCoaProjectHd = 3 
                                            ");
            
            if($q2){
                //cek status tr_opname_upah_hd == a
                $q3 = mysqli_query($koneksi,"SELECT
                                                StatusOpnameSubkonHd
                                            FROM
                                                tr_opname_subkon_hd
                                            WHERE
                                                IdOpnameSubkonHd = '".$IdOpnameUpahHd_FormPost."' AND
                                                IdSpkSubkonHd = '".$IdSpkSubkonHd."'
                                            ");

                $data_q3 = mysqli_fetch_array($q3);
                $StatusOpnameUpahHd = $data_q3['StatusOpnameSubkonHd'];

                if($StatusOpnameUpahHd == 'a'){
                    //update
                    $q4 = mysqli_query($koneksi,"UPDATE
                                                    tr_opname_subkon_hd
                                                SET
                                                    StatusOpnameSubkonHd = 'd',
                                                    InputBy = '".$UserId."',
                                                    InputDate = now(),
                                                    TotalInstall = '".$TotalInstall_FormPost."',
                                                    TotalSupply  = '".$TotalSupply_FormPost."',
                                                    TotalOpname  = '".$TotalOpname_FormPost."',
                                                    TotalPotongCn = '".$GrandTotalHutangMandor_FormPost."'
                                                WHERE
                                                    IdOpnameSubkonHd = '".$IdOpnameUpahHd_FormPost."' AND
                                                    IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                    StatusOpnameSubkonHd = 'a'                
                                            ");

                    if($q4){
                        //mengirim task QS --> PM
                        $q5 = mysqli_query($koneksi,"INSERT INTO
                                                            tr_task_hd
                                                            (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                            VALUES
                                                            ('".$MyIdDivision."', '".$DivTujuanPm."', '".$IdProjectDefault."', '".$TypeTransaksi."', '".$IdSpkSubkonHd."', 'Setujui atau tolak Opname subkon ini', 'a', '".$MyIdJabatan."', '".$IdJabatanTujuanPm."', '".$UserId."', now())
                                                    ");

                        if($q5){
                            //jika task ada, maka tutup
                            if($IdTaskHd != 0){
                                $q6 = mysqli_query($koneksi,"UPDATE
                                                                tr_task_hd
                                                            SET
                                                                StatusTaskHd = 'c',
                                                                DoneBy = '".$UserId."',
                                                                DoneDate = now()
                                                            WHERE
                                                                StatusTaskHd = 'a' AND
                                                                IdTaskHd = '".$IdTaskHd."'
                                                        ");
                            }
                            else {
                                $q6 = true;
                            }

                            if($q6){
                                if($TelegramNotif == 'y'){
                                    $Pesan = '🤖 Ada Opname subkon untuk SPK No ['.$IdSpkSubkonHd.'] telah disubmit oleh ['.$UserName.']. Saat ini task sudah ada di PM.';
    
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
                                                    Opname SPK Subkon No '.$IdOpnameUpahHd_FormPost.' Untuk SPK No '.$IdSpkSubkonHd.' berhasil diposting.',
                                    'html' => $html
                                );
                            }
                            else {
                                //gagal q6
                                $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                tr_opname_subkon_hd
                                                            SET
                                                                StatusOpnameSubkonHd = 'a',
                                                                TotalInstall = null,
                                                                TotalSupply  = null,
                                                                TotalSupply  = null,
                                                                TotalPotongCn = null
                                                            WHERE
                                                                IdOpnameSubkonHd = '".$IdOpnameUpahHd_FormPost."' AND
                                                                IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                StatusOpnameSubkonHd = 'd'                
                                                        ");

                                $gagal_q2 = mysqli_query($koneksi,"UPDATE 
                                                                        tr_spk_subkon_hd
                                                                    SET
                                                                        StatusSubkonHd = 'b'
                                                                    WHERE
                                                                        StatusSpkUpahHd = 'c' AND
                                                                        IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                        IdProject = '".$IdProjectDefault."' AND
                                                                        KdMsCoaProjectHd = 3
                                                                    ");

                                if($IdTaskHd != 0){
                                    $q6 = mysqli_query($koneksi,"UPDATE
                                                                    tr_task_hd
                                                                SET
                                                                    StatusTaskHd = 'a',
                                                                    DoneBy = '".$UserId."',
                                                                    DoneDate = now()
                                                                WHERE
                                                                    StatusTaskHd = 'c' AND
                                                                    IdTaskHd = '".$IdTaskHd."'
                                                            ");
                                }

                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !(Q5)',
                                );
                            }

                        }
                        else {
                            $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                tr_opname_subkon_hd
                                                            SET
                                                                StatusOpnameSubkonHd = 'a',
                                                                TotalInstall = null,
                                                                TotalSupply  = null,
                                                                TotalSupply  = null,
                                                                TotalPotongCn = null
                                                            WHERE
                                                                IdOpnameSubkonHd = '".$IdOpnameUpahHd_FormPost."' AND
                                                                IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                StatusOpnameSubkonHd = 'd'                
                                                        ");

                            $gagal_q2 = mysqli_query($koneksi,"UPDATE 
                                                                    tr_spk_subkon_hd
                                                                SET
                                                                    StatusSubkonHd = 'b'
                                                                WHERE
                                                                    StatusSpkUpahHd = 'c' AND
                                                                    IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                    IdProject = '".$IdProjectDefault."' AND
                                                                    KdMsCoaProjectHd = 3
                                                                ");
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !(Q5)',
                            );
                        }
                    }
                    else {
                        $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                tr_opname_subkon_hd
                                                            SET
                                                                StatusOpnameSubkonHd = 'a',
                                                                TotalInstall = null,
                                                                TotalSupply  = null,
                                                                TotalSupply  = null,
                                                                TotalPotongCn = null
                                                            WHERE
                                                                IdOpnameSubkonHd = '".$IdOpnameUpahHd_FormPost."' AND
                                                                IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                StatusOpnameSubkonHd = 'd'                
                                                        ");

                        $gagal_q2 = mysqli_query($koneksi,"UPDATE 
                                                                tr_spk_subkon_hd
                                                            SET
                                                                StatusSubkonHd = 'b'
                                                            WHERE
                                                                StatusSpkUpahHd = 'c' AND
                                                                IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                                                IdProject = '".$IdProjectDefault."' AND
                                                                KdMsCoaProjectHd = 3
                                                            ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !(Q4)',
                        );
                    }
                }
                else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status opname no '.$IdOpnameUpahHd_FormPost.' sudah berubah. Silahkan ulangi kembali !',
                    );
                }
            }
            else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali !(Q2)',
                );
            }
        }
        else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal disubmit karena status sudah berubah !',
            );
        }        
    }
    else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan buka isi semua detail dan isi data yang diperlukan !',
        );
    }
    

    echo json_encode($response);
?>