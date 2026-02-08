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

$TotalTagihan_FormApprovePayKotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormApprovePay']));
$TotalTagihan_FormApprovePay = preg_replace('/\D/', '', $TotalTagihan_FormApprovePayKotor);

$IdTaskGeneral_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskGeneral_FormApprovePay'])); //id task dari form
$IdOpnameGeneral_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameGeneral_FormApprovePay']));

//dp
$TipePembayaranGeneral_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TipePembayaranGeneral_FormApprovePay']));

//tax
$TagihanPpnGeneral_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TagihanPpnGeneral_FormApprovePay']));

//tele
$Tele = mysqli_query($koneksi, "SELECT
                                        TelegramNotif,
                                        ApiToken,
                                        ChatId
                                    FROM
                                        tr_project_setting
                                    WHERE
                                        IdProject = '" . $IdProjectDefault . "'
                                    ");
$DataTele = mysqli_fetch_assoc($Tele);
$TelegramNotif = $DataTele['TelegramNotif'];

$ApiToken = $DataTele['ApiToken'];
$ChatId = $DataTele['ChatId'];

//echo 'TipePembayaranGeneral_FormApprovePay = '.$TipePembayaranGeneral_FormApprovePay;


if ($IdTaskHd == $IdTaskGeneral_FormApprovePay) {
    if ($IdProjectDefault != '' and  $IdDraftHd != '' and $AsalTransaksi != '' and $IdTaskHd != '' and $IdPayGeneral_FormApprovePay != '') {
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
                                                StatusSubPay AS StatusPayCek
                                            FROM
                                                tr_subkon_payment
                                            WHERE
                                                IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                IdSubkonPayment = '" . $IdPayGeneral_FormApprovePay . "'
                                            ");
            $data_q1 = mysqli_fetch_array($q1);
            $StatusPayCek = $data_q1['StatusPayCek'];

            if ($StatusPayCek == 'b') {
                //update tr_subkon_payment
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_subkon_payment
                                                SET
                                                    StatusSubPay = 'c'
                                                WHERE
                                                    IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                    IdSubkonPayment = '" . $IdPayGeneral_FormApprovePay . "'  AND
                                                    StatusSubPay = 'b'
                                                ");

                if ($q2) {
                    //if ($TipePembayaranGeneral_FormApprovePay != '3') { //kasbon
                        //merubah tr_finance_invtagihan a --> b
                        $q3 = mysqli_query($koneksi, "UPDATE
                                                            tr_finance_invtagihan
                                                        SET
                                                            StatusFinInvTag = 'b',
                                                            ApproveBy = '" . $UserId . "',
                                                            ApproveDate = now()
                                                        WHERE
                                                            StatusFinInvTag = 'a' AND
                                                            IdTransaksi = '" . $IdDraftHd . "' AND
                                                            TotalInv = '" . $TotalTagihan_FormApprovePay . "'
                                                            OR
                                                            StatusFinInvTag = 'a' AND
                                                            IdTransaksi = '" . $IdOpnameGeneral_FormApprovePay . "' AND
                                                            TotalInv = '" . $TotalTagihan_FormApprovePay . "'
                                                        ");
                        if ($q3) {
                            $Lanjut = true;
                        } else {
                            $Lanjut = false;
                        }
                        
                        
                    /*
                    } else {
                        $Lanjut = true;
                    }
                    */

                    //echo '$Lanjut = '.$Lanjut;


                    if ($Lanjut) {
                        //all done
                        if ($TagihanPpnGeneral_FormApprovePay > 0) {
                            $q4 = true;

                            if ($q4) {
                                $BerhasilQ4 = true;
                            } else {
                                $BerhasilQ4 = false;
                            }
                        } else {
                            $BerhasilQ4 = true;
                        }

                        //echo '$BerhasilQ4 = '.$BerhasilQ4;
                        if ($BerhasilQ4 == true) {
                            //menuju auto jurnal
                            include 'AccJournal/JournalFromAddPay.php';
                        } else {
                            //gagal q4
                            /*
                                $gagal_q4 = mysqli_query($koneksi,"UPDATE
                                                                        tr_tax_hd
                                                                    SET
                                                                        StatusTaxHd = 'a',
                                                                        PostingBy = null,
                                                                        PostingDate = null
                                                                    WHERE
                                                                        IdTaskHd = '".$IdTaskHd."' AND
                                                                        NoReferensi = '".$IdDraftHd."' AND
                                                                        StatusTaxHd = 'b' AND
                                                                        Amount = '".$TagihanPpnGeneral_FormApprovePay."' 
                                                                    ");
                                */

                            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                tr_subkon_payment                                        
                                                            SET
                                                                StatusSubPay = 'b'
                                                            WHERE
                                                                IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                IdSubkonPayment = '" . $IdPayGeneral_FormApprovePay . "'  AND
                                                                StatusSubPay = 'c'
                                                            ");

                            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                StatusFinInvTag = 'a',
                                                                ApproveBy = null,
                                                                ApproveDate = null
                                                            FROM
                                                                tr_finance_invtagihan
                                                            WHERE
                                                                StatusFinInvTag = 'b' AND
                                                                IdTransaksi = '" . $IdDraftHd . "' AND
                                                                TotalInv = '" . $TotalTagihan_FormApprovePay . "'
                                                            ");

                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Posting gagal karena silahkan ulangi kembali !(Q211)',
                            );
                        }
                    } else {
                        $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                tr_subkon_payment
                                                            SET
                                                                StatusSubPay = 'b'
                                                            WHERE
                                                                IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                IdSubkonPayment = '" . $IdPayGeneral_FormApprovePay . "'  AND
                                                                StatusSubPay = 'c'
                                                            ");

                        $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                            StatusFinInvTag = 'a',
                                                            ApproveBy = null,
                                                            ApproveDate = null
                                                        FROM
                                                            tr_finance_invtagihan
                                                        WHERE
                                                            StatusFinInvTag = 'b' AND
                                                            IdTransaksi = '" . $IdDraftHd . "' AND
                                                            TotalInv = '" . $TotalTagihan_FormApprovePay . "'
                                                        ");

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Posting gagal karena silahkan ulangi kembali !(Q21)',
                        );
                    }
                } else {
                    $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                tr_subkon_payment                                        
                                                            SET
                                                                StatusSubPay = 'b'
                                                            WHERE
                                                                IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                IdSubkonPayment = '" . $IdPayGeneral_FormApprovePay . "'  AND
                                                                StatusSubPay = 'c'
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
