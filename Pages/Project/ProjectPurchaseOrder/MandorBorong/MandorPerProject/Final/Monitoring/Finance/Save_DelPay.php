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

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelPay']));
$IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormDelPay']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormDelPay']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormDelPay']));

//konten
$IdPayment_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['IdPayment_FormDelPay']));
$TotalTagihan_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormDelPay']));
$TipePembayaran_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['TipePembayaran_FormDelPay']));
$IdOpnameHd_Finance_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameHd_Finance_FormDelPay']));
$IdMandor = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMandor']));

if ($IdProjectDefault != '' and $IdSpkUpahHd != '' and $AsalTransaksi != '' and $IdTaskHd != '' and $IdPayment_FormDelPay != '' and $TotalTagihan_FormDelPay != '') {
    $q1 = mysqli_query($koneksi, "SELECT
                                            StatusUpahPay
                                        FROM
                                            tr_upah_payment
                                        WHERE
                                            IdUpahPayment = '" . $IdPayment_FormDelPay . "' and
                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                    ");
    $data_q1 = mysqli_fetch_array($q1);
    $StatusUpahPay = $data_q1['StatusUpahPay'];


    if ($StatusUpahPay == 'a') {
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                            tr_upah_payment
                                        WHERE
                                            IdUpahPayment = '" . $IdPayment_FormDelPay . "' and
                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                            StatusUpahPay = 'a'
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
                                                    NoTransaksi = '" . $IdSpkUpahHd . "'
                                            ");

            if ($q3) {
                if ($TipePembayaran_FormDelPay == 2) {
                    //buk  cop
                    $q6 = mysqli_query($koneksi, "UPDATE
                                                        tr_upah_cop
                                                        SET
                                                            StatusUpahCop = 'a'
                                                        WHERE
                                                            StatusUpahCop = 'b' AND
                                                            IdOpnameUpahHd  = '" . $IdOpnameHd_Finance_FormDelPay . "' AND
                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                                    ");
                } else {
                    $q6  = true;
                }



                if ($q6 == true) {
                    $q7 = mysqli_query($koneksi, "DELETE FROM   
                                                        tr_finance_invtagihan
                                                    WHERE
                                                        IdTransaksi = '$IdSpkUpahHd' AND
                                                        IdSupplier = '$IdMandor' AND
                                                        IdTaskHd = '$IdTaskHd' AND
                                                        StatusFinInvTag = 'a'
                                                ");
                    if ($q7 == true) {
                        //delete tax
                        $q8 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_tax_hd
                                                        WHERE
                                                            IdTaskHd = '" . $IdTaskHd . "' AND
                                                            NoReferensi = '" . $IdSpkUpahHd . "' AND
                                                            StatusTaxHd = 'a'
                                                        ");

                        if ($q8 == true) {
                            ob_start();
                            include "../View_MonitoringUpah.php";
                            $html = ob_get_contents();
                            ob_end_clean();

                            $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                        Payment ID # ' . $IdPayment_FormDelPay . ' sebesar Rp. ' . $TotalTagihan_FormDelPay . ' berhasil dihapus',
                                'html' => $html
                            );
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal dihapus, silahkan ulangi kembali(Q7) !',
                            );
                        }
                    } else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal dihapus, silahkan ulangi kembali(Q7) !',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal dihapus, silahkan ulangi kembali(Q6) !',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal dihapus karena status sudah berubah 1!',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
