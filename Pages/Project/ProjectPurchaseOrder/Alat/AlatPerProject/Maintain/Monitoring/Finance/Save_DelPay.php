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
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelPay']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormDelPay']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormDelPay']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormDelPay']));

//konten
$IdPayment_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['IdPayment_FormDelPay']));
$TotalTagihan_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormDelPay']));
$IdMandor = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMandor']));
$TipePembayaran = mysqli_real_escape_string($koneksi, trim($_POST['a_TipePembayaran']));
$InvNo = mysqli_real_escape_string($koneksi, trim($_POST['a_InvNo']));


if ($IdProjectDefault != '' and $IdSpkAlatbeliHd != '' and $AsalTransaksi != '' and $IdTaskHd != '' and $IdPayment_FormDelPay != '' and $TotalTagihan_FormDelPay != '') {
    $q1 = mysqli_query($koneksi, "SELECT
                                            StatusSewaPay
                                        FROM
                                            tr_sewaalat_payment
                                        WHERE
                                            IdSewaPayment = '" . $IdPayment_FormDelPay . "' and
                                            IdSpkSewaHd = '" . $IdSpkAlatbeliHd . "'
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusSewaPay = $data_q1['StatusSewaPay'];

    if ($StatusSewaPay == 'a') {
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                            tr_sewaalat_payment
                                        WHERE
                                            IdSewaPayment = '" . $IdPayment_FormDelPay . "' and
                                            IdSpkSewaHd = '" . $IdSpkAlatbeliHd . "' AND
                                            StatusSewaPay = 'a'
                                        ");
        if ($q2) {
            //update task
            $q3 = mysqli_query($koneksi, "UPDATE
                                                    tr_task_hd
                                                SET
                                                    StatusTaskHd = 'a',
                                                    ProsesBy = null,
                                                    ProsesDate = null
                                                WHERE
                                                    StatusTaskHd = 'b' AND
                                                    IdTaskHd  = '" . $IdTaskHd . "' AND
                                                    IdProject = '" . $IdProjectDefault . "' AND
                                                    NoTransaksi = '" . $IdSpkAlatbeliHd . "'
                                            ");

            if ($q3) {
                //dari matching
                if ($TipePembayaran == 100) {
                    $q4 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_finance_invtagihan
                                                    WHERE
                                                        IdTransaksi = '$IdSpkAlatbeliHd' AND
                                                        IdTaskHd  = '$IdTaskHd' AND
                                                        IdSupplier  = '$IdMandor' AND
                                                        StatusFinInvTag = 'y' AND
                                                        InvNo = '$InvNo'
                                                    ");

                    $q5 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_tax_hd
                                                        WHERE
                                                            NoDoc = '$InvNo' AND
                                                            NoReferensi = '$IdSpkAlatbeliHd' 
                                                    ");
                    $q6 = mysqli_query($koneksi, "UPDATE
                                                        tr_gr_alat_hd
                                                    SET
                                                        StatusGrAlatHd = 'd',
                                                        IdPayment = null
                                                    WHERE
                                                        IdPayment = '$IdPayment_FormDelPay' AND
                                                        StatusGrAlatHd = 'e' 
                                                ");
                }

                //dp dan cicilan
                else if ($TipePembayaran == 1 or $TipePembayaran == 3) {
                    $q4 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_finance_invtagihan
                                                    WHERE
                                                        IdTransaksi = '$IdSpkAlatbeliHd' AND
                                                        IdTaskHd  = '$IdTaskHd' AND
                                                        IdSupplier  = '$IdMandor' AND
                                                        StatusFinInvTag = 'a'
                                                    ");
                    $q5 = true;
                    $q6 = true;
                }

                //single payment
                else if ($TipePembayaran == 2) {
                    $q4 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_finance_invtagihan
                                                    WHERE
                                                        IdTransaksi = '$IdSpkAlatbeliHd' AND
                                                        IdTaskHd  = '$IdTaskHd' AND
                                                        IdSupplier  = '$IdMandor' AND
                                                        StatusFinInvTag = 'a'
                                                    ");

                    $q5 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_tax_hd
                                                        WHERE
                                                            NoDoc = '$InvNo' AND
                                                            NoReferensi = '$IdSpkAlatbeliHd'
                                                    ");

                    $q6 = mysqli_query($koneksi, "UPDATE
                                                        tr_gr_alat_hd
                                                    SET
                                                        StatusGrAlatHd = 'd',
                                                        IdPayment = null
                                                    WHERE
                                                        IdPayment = '$IdPayment_FormDelPay' AND
                                                        StatusGrAlatHd = 'e' 
                                                ");
                }

                if ($q4 == true and $q5 == true and $q6 == true) {
                    ob_start();
                    include "../View_MonitoringMaintain.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => 'Matched payment deleted successfully <br> 匹配的付款已成功删除',
                        'html' => $html
                    );
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal dihapus, silahkan ulangi kembali !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal dihapus, silahkan ulangi kembali !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal dihapus, silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal dihapus karena status sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
