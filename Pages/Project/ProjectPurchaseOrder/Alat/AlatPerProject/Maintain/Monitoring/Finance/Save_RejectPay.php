<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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
include('../../../../../../../../Function/NotifTelegramVuk.php');
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormApprovePay']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormApprovePay']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormApprovePay']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormApprovePay']));  //fotm
$IdTaskHdAsal_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdAsal_FormApprovePay']));  //task asal

//konten
$TotalTagihan_FormApprovePayKotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormApprovePay']));
$TotalTagihan_FormApprovePayKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalTagihan_FormApprovePayKotor), ".,");
$TotalTagihan_FormApprovePay = trim(preg_replace("/[,]/", ".", $TotalTagihan_FormApprovePayKotor1), ".,");


$IdPayment_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdPayment_FormApprovePay']));
$IdSupplier_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdMandor_FormApprovePay']));

$NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormApprovePay']));
$TelegramNotif_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormApprovePay']));

$TipePembayaran_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TipePembayaran_FormApprovePay']));
$InvNo_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['InvNo_FormApprovePay']));

$PpnDiInv = mysqli_real_escape_string($koneksi, trim($_POST['a_PpnTagihan']));
$PphDiInv = mysqli_real_escape_string($koneksi, trim($_POST['a_PphTagihan']));
$PphDiInvPlus = 0 - $PphDiInv;

$InvDate = mysqli_real_escape_string($koneksi, trim($_POST['a_InvDate']));
$Dpp_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['a_Dpp']));

//catatan : selalu yg diinv duluan baru dikurang yg di po
$KetGlHd = 'Invoice Matching ' . $InvNo_FormApprovePay;

//cek status
$q00 = mysqli_query($koneksi, "SELECT
                                    tr_sewaalat_payment.StatusSewaPay
                                FROM
                                    tr_sewaalat_payment
                                WHERE
                                    tr_sewaalat_payment.IdSewaPayment  = '$IdPayment_FormApprovePay' AND
                                    tr_sewaalat_payment.IdSpkSewaHd = '$IdSpkAlatbeliHd'
                                ");
$data_q00 = mysqli_fetch_assoc($q00);
$StatusSewaPay = $data_q00['StatusSewaPay'];

if ($StatusSewaPay == 'b') {
    $q2 = mysqli_query($koneksi, "UPDATE
                                        tr_tax_hd
                                    SET
                                        StatusTaxHd = 'a'
                                    WHERE
                                        StatusTaxHd = 'b' AND
                                        NoDoc = '$InvNo_FormApprovePay' AND
                                        IdTaskHd = '$IdTaskHd' AND
                                        KeluarMasuk = 'i'
                                ");

    $q8 = mysqli_query($koneksi, "UPDATE
                                        tr_sewaalat_payment
                                    SET
                                        StatusSewaPay = 'a'
                                    WHERE
                                        StatusSewaPay = 'b' AND
                                        IdSewaPayment = '$IdPayment_FormApprovePay' AND
                                        IdSpkSewaHd = '$IdSpkAlatbeliHd'
                                    ");

    if ($q2 and $q8) {
        ob_start();
        include "../View_MonitoringMaintain.php";
        $html = ob_get_contents();
        ob_end_clean();

        $response = array(
            'status' => 'sukses',
            'pesan' => 'The payment matching has been successfully rejected <br> 付款匹配已成功在系统中被拒绝',
            'html' => $html
        );
    } else {
        $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                tr_tax_hd
                                            SET
                                                StatusTaxHd = 'b'
                                            WHERE
                                                StatusTaxHd = 'a' AND
                                                NoDoc = '$InvNo_FormApprovePay' AND
                                                IdTaskHd = '$IdTaskHd' AND
                                                KeluarMasuk = 'i'
                                        ");

        $gagal_q8 = mysqli_query($koneksi, "UPDATE
                                                tr_sewaalat_payment
                                            SET
                                                StatusSewaPay = 'b'
                                            WHERE
                                                StatusSewaPay = 'a' AND
                                                IdSewaPayment = '$IdPayment_FormApprovePay' AND
                                                IdSpkSewaHd = '$IdSpkAlatbeliHd'
                                            ");
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Rejection gagal karena status sudah berubah !',
    );
}


echo json_encode($response);
