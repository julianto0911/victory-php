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
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormApprovePay']));
$AsalTransaksi = 'Finance';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdDefault_FormApprovePay'])); //induk
$NoTransaksi  = mysqli_real_escape_string($koneksi, trim($_POST['NoTransaksi_FormApprovePay']));

//konten
$IdPayGeneral_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdPayGeneral_FormApprovePay']));
$TotalTagihan_FormApprovePayKotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormApprovePay']));
$TotalTagihan_FormApprovePay = preg_replace('/\D/', '', $TotalTagihan_FormApprovePayKotor);
$IdTaskGeneral_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskGeneral_FormApprovePay'])); //id task dari form
$IdOpnameGeneral_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameGeneral_FormApprovePay']));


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

//echo 'TipePembayaranGeneral_FormApprovePay = '.$TipePembayaranGeneral_FormApprovePay;


if ($IdTaskHd == $IdTaskGeneral_FormApprovePay) {
    if ($IdProject != ''  and $AsalTransaksi != '' and $IdTaskHd != '' and $IdPayGeneral_FormApprovePay != '') {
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
                                                IdPrelimPayment  = '" . $IdPayGeneral_FormApprovePay . "'        
                                            ");
            $data_q1 = mysqli_fetch_array($q1);
            $StatusPayCek = $data_q1['StatusPayCek'];

            if ($StatusPayCek == 'b') {
                //update tr_subkon_payment
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_prelim_payment                                        
                                                SET
                                                    StatusPrelimPay = 'c'
                                                WHERE
                                                    IdPrelimHd = '" . $NoTransaksi . "' AND
                                                    IdPrelimPayment  = '" . $IdPayGeneral_FormApprovePay . "'  AND
                                                    StatusPrelimPay = 'b'
                                                ");

                if ($q2) {
                    //tr_finance_invtagihan a --> b
                    $q3 = mysqli_query($koneksi, "UPDATE
                                                    tr_finance_invtagihan
                                                SET
                                                    StatusFinInvTag = 'b',
                                                    ApproveBy = '" . $UserId . "',
                                                    ApproveDate = now()
                                                WHERE
                                                    StatusFinInvTag = 'a' AND
                                                    IdTransaksi = '" . $NoTransaksi . "' AND
                                                    InvNo = 'PPO' AND
                                                    TotalInv = '" . $TotalTagihan_FormApprovePay . "' 
                                                ");

                    if ($q3) {
                        //all done
                        /*
                        if ($TelegramNotif == 'y') {
                            $Pesan = '🤖 Pengajuan Pembayaran Prelim No [' . $NoTransaksi . '] telah diapprove oleh [' . $UserName . '].';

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
                                Pembayaran Prelim No ' . $NoTransaksi . ' sebesar ' . $TotalTagihan_FormApprovePay . ' berhasil diapprove',
                            'html' => $html
                        );
                    } else {
                        $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                tr_prelim_payment                                        
                                                            SET
                                                                StatusPrelimPay = 'b',
                                                                ApproveBy = null,
                                                                ApproveDate = null
                                                            WHERE
                                                                IdPrelimHd = '" . $NoTransaksi . "' AND
                                                                IdPrelimPayment = '" . $IdPayGeneral_FormApprovePay . "'  AND
                                                                StatusPrelimPay = 'c'
                                                            ");

                        $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                            tr_finance_invtagihan
                                                        SET
                                                            StatusFinInvTag = 'a'
                                                        WHERE
                                                            StatusFinInvTag = 'b' AND
                                                            IdTransaksi = '" . $NoTransaksi . "' AND
                                                            InvNo = 'PPO' AND
                                                            TotalInv = '" . $TotalTagihan_FormApprovePay . "'
                                                        ");



                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Posting gagal karena silahkan ulangi kembali !(Q3)',
                        );
                    }
                } else {
                    $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                tr_prelim_payment                                        
                                                            SET
                                                                StatusPrelimPay = 'b'
                                                            WHERE
                                                                IdPrelimHd = '" . $NoTransaksi . "' AND
                                                                IdPrelimPayment = '" . $IdPayGeneral_FormApprovePay . "'  AND
                                                                StatusPrelimPay = 'c'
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
