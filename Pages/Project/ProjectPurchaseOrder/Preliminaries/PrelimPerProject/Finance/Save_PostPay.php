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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormPostPay']));
$AsalTransaksi = 'Finance';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdDefault_FormPostPay'])); //induk
$NoTransaksi  = mysqli_real_escape_string($koneksi, trim($_POST['NoTransaksi_FormPostPay']));

//konten
$IdPayGeneral_FormPostPay = mysqli_real_escape_string($koneksi, trim($_POST['IdPayGeneral_FormPostPay']));
$TotalTagihan_FormPostPay = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormPostPay']));
$IdTaskGeneral_FormPostPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskGeneral_FormPostPay'])); //id task dari form

//tele
$Tele = mysqli_query($koneksi, "SELECT
                                        TelegramNotif,
                                        ApiToken,
                                        ChatId
                                    FROM
                                        tr_project_setting
                                    WHERE
                                        IdProject = '" . $IdProject . "'
                                    ");
$DataTele = mysqli_fetch_assoc($Tele);
$TelegramNotif = $DataTele['TelegramNotif'];

$ApiToken = $DataTele['ApiToken'];
$ChatId = $DataTele['ChatId'];


if ($IdTaskHd == $IdTaskGeneral_FormPostPay) {
    if ($IdProject != '' and  $NoTransaksi != '' and $AsalTransaksi != '' and $IdTaskHd != '' and $IdPayGeneral_FormPostPay != '') {
        //MENGECEK APA TASK MASIH ADA
        $q00 = mysqli_query($koneksi, "SELECT
                                                StatusTaskHd
                                            FROM
                                                tr_task_hd
                                            WHERE
                                                IdTaskHd = '" . $IdTaskHd . "'
                                            ");
        $data_q00 = mysqli_fetch_assoc($q00);
        $StatusTaskHd = $data_q00['StatusTaskHd'];

        if ($StatusTaskHd == 'b') {
            //cek status tr_subkon_payment == b
            $q1 = mysqli_query($koneksi, "SELECT
                                                StatusPrelimPay AS StatusPayCek
                                            FROM
                                                tr_prelim_payment
                                            WHERE
                                                IdPrelimHd = '" . $NoTransaksi . "' AND
                                                IdPrelimPayment  = '" . $IdPayGeneral_FormPostPay . "'
                                            ");
            $data_q1 = mysqli_fetch_array($q1);
            $StatusPayCek = $data_q1['StatusPayCek'];

            if ($StatusPayCek == 'a') {
                //update tr_subkon_payment
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_prelim_payment
                                                SET
                                                    StatusPrelimPay = 'b',
                                                    PostBy = '" . $UserId . "',
                                                    PostDate = now()
                                                WHERE
                                                    IdPrelimHd = '" . $NoTransaksi . "' AND
                                                    IdPrelimPayment  = '" . $IdPayGeneral_FormPostPay . "'  AND
                                                    StatusPrelimPay = 'a'
                                                ");

                if ($q2) {
                    //all done
                    /*
                    if ($TelegramNotif == 'y') {
                        $Pesan = '🤖 Pengajuan Pembayaran kasbon atas SPK Subkon No [' . $IdDraftHd . '] telah diposting oleh [' . $UserName . ']. Saat ini pembayaran sedang menunggu Approval.';

                        $data = [
                            'chat_id' => $ChatId,
                            'text' => $Pesan,
                        ];
                        $responseTele = file_get_contents("https://api.telegram.org/bot$ApiToken/sendMessage?" . http_build_query($data));
                    }
                        */

                    ob_start();
                    include "../View_Prelim.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Pembayaran kasbon atas SPK Subkon No ' . $IdDraftHd . ' sebesar ' . $TotalTagihan_FormPostPay . ' berhasil diposting',
                        'html' => $html
                    );
                } else {
                    $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                tr_prelim_payment                                        
                                                            SET
                                                                StatusPrelimPay = 'a',
                                                                PostBy = null,
                                                                PostDate = null
                                                            WHERE
                                                                IdPrelimHd = '" . $NoTransaksi . "' AND
                                                                IdPrelimPayment = '" . $IdPayGeneral_FormPostPay . "'  AND
                                                                StatusPrelimPay = 'b'
                                                            ");

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Posting gagal karena silahkan ulangi kembali !(Q2)',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Posting gagal karena status sudah berubah !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Posting gagal karena task sudah tidak tersedia !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan lakukan posting untuk task No ' . $IdTaskHd,
    );
}


echo json_encode($response);
