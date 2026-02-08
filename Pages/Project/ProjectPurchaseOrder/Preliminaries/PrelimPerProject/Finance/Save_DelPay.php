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
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelPay']));
$AsalTransaksi = 'Finance';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdDefault_FormDelPay']));
$NoTransaksi  = mysqli_real_escape_string($koneksi, trim($_POST['NoTransaksi_FormDelPay']));

//konten
$IdPayGeneral_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['IdPayGeneral_FormDelPay']));
$TotalTagihan_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormDelPay']));
$IdTaskGeneral_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskGeneral_FormDelPay'])); //id transaklsoi

if ($IdTaskHd == $IdTaskGeneral_FormDelPay) {
    if ($IdProject != '' and $AsalTransaksi != '' and $IdTaskHd != '' and $IdPayGeneral_FormDelPay != '') {
        $q1 = mysqli_query($koneksi, "SELECT
                                                StatusPrelimPay AS StatusPayCek
                                            FROM
                                                tr_prelim_payment
                                            WHERE
                                                IdPrelimPayment  = '" . $IdPayGeneral_FormDelPay . "' 
                                        ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusPayCek = $data_q1['StatusPayCek'];

        if ($StatusPayCek == 'a') {
            $q2 = mysqli_query($koneksi, "DELETE FROM
                                                tr_prelim_payment
                                            WHERE
                                                IdPrelimPayment  = '" . $IdPayGeneral_FormDelPay . "' AND
                                                StatusPrelimPay = 'a'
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
                                                        IdTaskHd  = '" . $IdTaskGeneral_FormDelPay . "' AND
                                                        IdProject = '" . $IdProject . "' 
                                                ");

                if ($q3) {
                    $q6 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_finance_invtagihan
                                                    WHERE
                                                        IdTransaksi = '" . $NoTransaksi . "' AND
                                                        IdTaskHd = '" . $IdTaskHd . "' AND
                                                        IdProject = '" . $IdProject . "' AND
                                                        StatusFinInvTag = 'a' AND
                                                        InvNo = 'PPO'
                                                    ");
                    if ($q6) {
                        ob_start();
                        include "../View_Prelim.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    Pembayaran ' . $NoTransaksi . ' berhasil dihapus',
                            'html' => $html
                        );
                    } else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal dihapus, silahkan ulangi kembali !(Q6)',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal dihapus, silahkan ulangi kembali !(Q3)',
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
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Anda sedang berada dalam task ' . $IdTaskHd . '. Harap kerjakan task yang sesuai ',
    );
}





echo json_encode($response);
