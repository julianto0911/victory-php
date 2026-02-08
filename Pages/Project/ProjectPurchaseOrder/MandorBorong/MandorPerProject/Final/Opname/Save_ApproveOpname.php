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

//notif
$NmProject_FormApprove =  mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormApprove']));
$TelegramNotif =  mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormApprove']));

//TO FINANCE MANAGER
$DivTujuanFin = 2; //finance division
$IdJabatanAll = 100; //All jabatan //userlevel
$TypeTransaksi = 'MSU';

//task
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

        if (isset($_POST['CheckDulu_FormApprove'])) {
            if ($IdProjectDefault != '' and $TabWindow != '' and $IdOpnameUpahHd_FormApprove != '' and $IdSpkUpahHd != '') {

                //mengecek status tr_opname_upah_hd == b
                $q1 = mysqli_query($koneksi, "SELECT
                                                                StatusOpnameUpahHd
                                                            FROM
                                                                tr_opname_upah_hd
                                                            WHERE
                                                                IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormApprove . "' AND
                                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                                        ");
                $data_q1 = mysqli_fetch_array($q1);
                $StatusOpnameUpahHd = $data_q1['StatusOpnameUpahHd'];

                if ($StatusOpnameUpahHd == 'b') {
                    //update status 
                    $q2 = mysqli_query($koneksi, "UPDATE
                                                                tr_opname_upah_hd
                                                            SET
                                                                StatusOpnameUpahHd = 'c',
                                                                ApproveBy = '" . $UserId . "',
                                                                ApproveDate = now()
                                                            WHERE
                                                                IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormApprove . "' AND
                                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' and
                                                                StatusOpnameUpahHd = 'b'  
                                                            ");
                    if ($q2) {
                        //menutup task
                        $q3 = mysqli_query($koneksi, "UPDATE
                                                                    tr_task_hd
                                                                SET
                                                                    StatusTaskHd = 'c',
                                                                    DoneBy = '" . $UserId . "',
                                                                    DoneDate = now()
                                                                WHERE
                                                                    StatusTaskHd = 'a' AND
                                                                    IdTaskHd  = '" . $IdTaskHd . "' AND
                                                                    NoTransaksi = '" . $IdSpkUpahHd . "'
                                                                ");

                        if ($q3) {
                            $IsiPerminataan =  'Mohon Bayarkan Opname No ' . strtoupper($IdOpnameUpahHd_FormApprove) . ' Sesuai Cop dan bukti transaksi yang ada.';
                            //mengirim task ke finance untuk request pembayaran
                            $q4 = mysqli_query($koneksi, "INSERT INTO
                                                                        tr_task_hd
                                                                            (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                                            VALUES
                                                                            ('" . $MyIdDivision . "', '" . $DivTujuanFin . "', '" . $IdProjectDefault . "', '" . $TypeTransaksi . "', '" . $IdSpkUpahHd . "', '" . $IsiPerminataan . "' , 'a', '" . $MyIdJabatan . "', '" . $IdJabatanAll . "', '" . $UserId . "', now())
                                                                    ");

                            if ($q4) {
                                /*
                                if ($TelegramNotif == 'y') {
                                    $Pesan = '🤖 [#' . $IdProjectDefault . '-' . $NmProject_FormApprove . '] Opname No [' . $IdOpnameUpahHd_FormApprove . '] untuk SPK upah No [' . $IdSpkUpahHd . '] sudah diapprove oleh [' . $UserName . ']. COP sudah terbentuk, Saat ini task sudah dikirim ke finance untuk pembayaran cop';

                                    $data = [
                                        'chat_id' => $chat_id_Vuk,
                                        'text' => $Pesan,
                                    ];
                                    $responseTele = file_get_contents("https://api.telegram.org/bot$apiToken_Vuk/sendMessage?" . http_build_query($data));
                                }
                                */

                                ob_start();
                                include "View_OpnameUpah.php";
                                $html = ob_get_contents();
                                ob_end_clean();

                                $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                            Opname No ' . $IdOpnameUpahHd_FormApprove . ' untuk SPK no ' . $IdSpkUpahHd . ' berhasil diapprove. COP sudah terbentuk, Saat ini task sudah dikirim ke finance untuk pembayaran cop ',
                                    'html' => $html
                                );
                            } else {
                                $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                                                tr_task_hd
                                                                            SET
                                                                                StatusTaskHd = 'a',
                                                                                DoneBy = null,
                                                                                DoneDate = null
                                                                            WHERE
                                                                                StatusTaskHd = 'c' AND
                                                                                IdTaskHd  = '" . $IdTaskHd . "' AND
                                                                                NoTransaksi = '" . $IdSpkUpahHd . "'
                                                                            ");

                                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                            tr_opname_upah_hd
                                                                        SET
                                                                            StatusOpnameUpahHd = 'b',
                                                                            ApproveBy = null,
                                                                            ApproveDate = null
                                                                        WHERE
                                                                            IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormApprove . "' AND
                                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' and
                                                                            StatusOpnameUpahHd = 'c'  
                                                                        ");
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal, Silahkan ulangi kembali 1!',
                                );
                            }
                        } else {
                            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                            tr_opname_upah_hd
                                                                        SET
                                                                            StatusOpnameUpahHd = 'b',
                                                                            ApproveBy = null,
                                                                            ApproveDate = null
                                                                        WHERE
                                                                            IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormApprove . "' AND
                                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' and
                                                                            StatusOpnameUpahHd = 'c'  
                                                                        ");
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal, Silahkan ulangi kembali 2!',
                            );
                        }
                    } else {
                        $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                            tr_opname_upah_hd
                                                                        SET
                                                                            StatusOpnameUpahHd = 'b',
                                                                            ApproveBy = null,
                                                                            ApproveDate = null
                                                                        WHERE
                                                                            IdOpnameUpahHd = '" . $IdOpnameUpahHd_FormApprove . "' AND
                                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' and
                                                                            StatusOpnameUpahHd = 'c'  
                                                                        ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Approval gagal, Silahkan ulangi kembali 3!',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status Opname sudah berubah, silahkan refresh browser dan ulangi kembali !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu !',
            );
        }
    } else {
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
