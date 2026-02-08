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
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelPay']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdDefault_FormDelPay']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormDelPay']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksiDefault_FormDelPay']));
$IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHdDefault_FormDelPay']));

//konten
$IdPayGeneral_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['IdPayGeneral_FormDelPay']));
$TotalTagihan_FormDelPayKotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormDelPay']));
$TotalTagihan_FormDelPay = preg_replace('/\D/', '', $TotalTagihan_FormDelPayKotor);
$IdTaskGeneral_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskGeneral_FormDelPay'])); //id task dari form

$IdOpnameGeneral_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameGeneral_FormDelPay']));

//dp
$TipePembayaranGeneral_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['TipePembayaranGeneral_FormDelPay']));

//tax
$TagihanPpnGeneral_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['TagihanPpnGeneral_FormDelPay']));


if ($IdTaskHd == $IdTaskGeneral_FormDelPay) {
    if ($IdProjectDefault != '' and $IdDraftHd != '' and $AsalTransaksi != '' and $IdTaskHd != '' and $IdPayGeneral_FormDelPay != '') {
        $q1 = mysqli_query($koneksi, "SELECT
                                                StatusSubPay AS StatusPayCek
                                            FROM
                                                tr_subkon_payment
                                            WHERE
                                                IdSubkonPayment = '" . $IdPayGeneral_FormDelPay . "' and
                                                IdSpkSubkonHd = '" . $IdDraftHd . "'
                                        ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusPayCek = $data_q1['StatusPayCek'];

        if ($StatusPayCek == 'a') {
            $q2 = mysqli_query($koneksi, "DELETE FROM
                                                tr_subkon_payment
                                            WHERE
                                                IdSubkonPayment = '" . $IdPayGeneral_FormDelPay . "' and
                                                IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                StatusSubPay = 'a'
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
                                                        NoTransaksi = '" . $IdDraftHd . "'
                                                ");

                if ($q3) {
                    if ($TipePembayaranGeneral_FormDelPay != 3) {
                        //bukan kasbon tr_finance_invtagihan
                        $q4 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_finance_invtagihan
                                                        WHERE
                                                            IdTransaksi = '" . $IdDraftHd . "' AND
                                                            StatusFinInvTag = 'a' AND
                                                            TotalInv = '" . $TotalTagihan_FormDelPay . "'
                                                            OR
                                                            IdTransaksi = '" . $IdOpnameGeneral_FormDelPay . "' AND
                                                            StatusFinInvTag = 'a' AND
                                                            TotalInv = '" . $TotalTagihan_FormDelPay . "'
                                                        ");
                        if ($q4) {
                            //merubah tr_subkon_cop b --> a
                            $Q5 = mysqli_query($koneksi, "UPDATE
                                                                    tr_subkon_cop
                                                                SET
                                                                    StatusSubkonCop = 'a'
                                                                WHERE
                                                                    StatusSubkonCop = 'b' AND
                                                                    IdOpnameSubkonHd = '" . $IdOpnameGeneral_FormDelPay . "' AND
                                                                    IdSpkSubkonHd = '" . $IdDraftHd . "'
                                                                ");
                            if ($Q5) {
                                $LanjutQ4 = true;
                            } else {
                                $LanjutQ4 = false;
                            }
                        } else {
                            $LanjutQ4 = false;
                        }
                    } else {
                        $LanjutQ4 = true;
                    }

                    if ($LanjutQ4) {
                        //cek apa transaksi punya tr_tax_hd
                        
                            //hapus tr_tax_hd
                            $q6 = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_tax_hd
                                                                    WHERE
                                                                        IdTaskHd = '" . $IdTaskHd . "' AND
                                                                        NoReferensi = '" . $IdDraftHd . "' AND
                                                                        StatusTaxHd = 'a'
                                                                ");
                        


                        ob_start();
                        include "../View_MonitoringSubkon.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                Payment ID # ' . $IdPayGeneral_FormDelPay . ' sebesar Rp. ' . $TotalTagihan_FormDelPay . ' berhasil dihapus',
                            'html' => $html
                        );
                    } else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal dihapus, silahkan ulangi kembali !(Q3)',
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
