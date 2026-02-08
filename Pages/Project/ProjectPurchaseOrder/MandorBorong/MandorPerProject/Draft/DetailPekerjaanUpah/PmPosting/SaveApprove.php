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

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/NotifTelegramVuk.php');

date_default_timezone_set('Asia/Jakarta');


//Default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormPmApproval']));
$IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormPmApproval']));

//kontent
$IdPpn_FormConfTax = mysqli_real_escape_string($koneksi, trim($_POST['IdPpn_FormPmApproval']));
$IdPph_FormConfTax = mysqli_real_escape_string($koneksi, trim($_POST['IdPph_FormPmApproval']));
$MyIdDivision = mysqli_real_escape_string($koneksi, trim($_POST['MyIdDivision_FormPmApproval']));
$MyIdJabatan = mysqli_real_escape_string($koneksi, trim($_POST['MyIdJabatan_FormPmApproval']));

$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormPmApproval']));

$IdDivTujuanLapangan = 7; //Lapangan
$IdJabatanTujuanDirector = 5; //Director

$TypeTransaksi = substr($IdSpkUpahHd, 4, 3);
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormPmApproval']));

//teletrfa
$NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormPmApproval']));
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormPmApproval']));


if ($IdTaskHd != 0) {
    //cek task apa masih tersedia
    $q9 = mysqli_query($koneksi, "SELECT
                                        StatusTaskHd
                                    FROM
                                        tr_task_hd
                                    WHERE
                                        IdTaskHd = '" . $IdTaskHd . "' AND
                                        IdProject =  '" . $IdProjectDefault . "'         
                                ");
    $data_q9 = mysqli_fetch_assoc($q9);
    $StatusTaskHd = $data_q9['StatusTaskHd'];

    if ($StatusTaskHd == 'a') {
        //update task a --> c (tax selesai).
        $q8 = mysqli_query($koneksi, "UPDATE
                                            tr_task_hd
                                        SET
                                            StatusTaskHd = 'c',
                                            DoneBy = '" . $UserId . "',
                                            DoneDate = now()
                                        WHERE
                                            StatusTaskHd = 'a' AND
                                            IdTaskHd = '" . $IdTaskHd . "'
                                    ");


        if ($q8) {
            //Mengirim task ke direktur
            $q10 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_task_hd           
                                                        (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                        VALUES
                                                        ('" . $MyIdDivision . "', '" . $IdDivTujuanLapangan . "', '" . $IdProjectDefault . "', '" . $TypeTransaksi . "', '" . $IdSpkUpahHd . "', 'Please Approve or reject this transaction', 'a',  '" . $MyIdJabatan . "'  , '" . $IdJabatanTujuanDirector . "' , '" . $UserId . "', now())
                                                ");

            if ($q10) {
                //update tr_spk_upah_hd p --> q
                $q11 = mysqli_query($koneksi, "UPDATE 
                                                            tr_spk_upah_hd
                                                        SET
                                                            StatusSpkUpahHd = 'q',
                                                            PostBy = '" . $UserId . "',
                                                            PostDate = now()
                                                        WHERE
                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                            IdProject = '" . $IdProjectDefault . "' AND
                                                            StatusSpkUpahHd = 'p'
                                                    ");

                if ($q11) {
                    //selesai
                    /*
                    if ($TelegramNotif == 'y') {
                        //mengirim notif ke telegram
                        $Pesan = '🤖 [#' . $IdProjectDefault . '-' . $NmProjectDefault . '] Draft SPK no [' . $IdSpkUpahHd . '] telah di approve olah [' . $UserName . ']. Saat ini task sudah dikirim ke Operational Director.';

                        $data = [
                            'chat_id' => $chat_id_Vuk,
                            'text' => $Pesan,
                        ];
                        $responseTele = file_get_contents("https://api.telegram.org/bot$apiToken_Vuk/sendMessage?" . http_build_query($data));
                    }
                    */


                    ob_start();
                    include "../View_DetailPekerjaanUpah_0.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Draft SPK ini berhasil diapprove.',
                        'html' => $html
                    );
                } else {
                    //gagal q10
                    $gagal_q8 = mysqli_query($koneksi, "UPDATE
                                                                    tr_task_hd
                                                                SET
                                                                    StatusTaskHd = 'a',
                                                                    DoneBy = null,
                                                                    DoneDate = null
                                                                WHERE
                                                                    StatusTaskHd = 'c' AND
                                                                    IdTaskHd = '" . $IdTaskHd . "'
                                                            ");

                    $gagal_q10 = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_task_hd
                                                                    WHERE
                                                                        IdDiv_Asal = '" . $MyIdDivision . "' AND
                                                                        IdDiv_Tujuan = '" . $IdDivTujuanLapangan . "' AND
                                                                        IdProject = '" . $IdProjectDefault . "' AND
                                                                        TypeTransaksi = '" . $TypeTransaksi . "' AND
                                                                        NoTransaksi = '" . $IdSpkUpahHd . "' AND
                                                                        KetTaskHd = 'Please Approve or reject this transaction' AND
                                                                        StatusTaskHd = 'a' AND
                                                                        IdJabatan_Asal = '" . $MyIdJabatan . "' AND
                                                                        IdJabatan_Tujuan = '" . $IdJabatanTujuanDirector . "' AND
                                                                        InputBy = '" . $UserId . "'
                                                                ");

                    $gagal_q11 = mysqli_query($koneksi, "UPDATE 
                                                                    tr_spk_upah_hd
                                                                SET
                                                                    StatusSpkUpahHd = 'p',
                                                                    PostBy = null,
                                                                    PostDate = null
                                                                WHERE
                                                                    IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                    IdProject = '" . $IdProjectDefault . "' AND
                                                                    StatusSpkUpahHd = 'q'
                                                            ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Tax confirmation gagal, silahkan ulangi kembali !',
                    );
                }
            } else {
                //gagal q10
                $gagal_q8 = mysqli_query($koneksi, "UPDATE
                                                                tr_task_hd
                                                            SET
                                                                StatusTaskHd = 'a',
                                                                DoneBy = null,
                                                                DoneDate = null
                                                            WHERE
                                                                StatusTaskHd = 'c' AND
                                                                IdTaskHd = '" . $IdTaskHd . "'
                                                        ");

                $gagal_q10 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_task_hd
                                                                WHERE
                                                                    IdDiv_Asal = '" . $MyIdDivision . "' AND
                                                                    IdDiv_Tujuan = '" . $IdDivTujuanLapangan . "' AND
                                                                    IdProject = '" . $IdProjectDefault . "' AND
                                                                    TypeTransaksi = '" . $TypeTransaksi . "' AND
                                                                    NoTransaksi = '" . $IdSpkUpahHd . "' AND
                                                                    KetTaskHd = 'Please Approve or reject this transaction' AND
                                                                    StatusTaskHd = 'a' AND
                                                                    IdJabatan_Asal = '" . $MyIdJabatan . "' AND
                                                                    IdJabatan_Tujuan = '" . $IdJabatanTujuanDirector . "' AND
                                                                    InputBy = '" . $UserId . "'
                                                            ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Tax confirmation gagal, silahkan ulangi kembali !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Tax confirmation gagal, silahkan ulangi kembali !',
            );
        }
    } else {
        //task sudah tidak open
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Task nomor ' . $IdTaskHd . ' sudah tidak aktif lagi.. silahkan refresh browser dan kembali ke task list',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan proses transaksi ini melalui task yang tersedia pada my task !',
    );
}

echo json_encode($response);
