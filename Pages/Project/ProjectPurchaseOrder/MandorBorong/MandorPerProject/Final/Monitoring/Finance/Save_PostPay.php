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
include '../../../../../../../../Function/NotifTelegramVuk.php';

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormPostPay']));
$IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormPostPay']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormPostPay']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormPostPay']));

//konten
$TotalTagihan_FormPostPay = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormPostPay']));
$IdPayment_FormPostPay = mysqli_real_escape_string($koneksi, trim($_POST['IdPayment_FormPostPay']));
$NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormPostPay']));

$TelegramNotif_FormPostPay  = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormPostPay']));
$InvNo_FormPostPay  = mysqli_real_escape_string($koneksi, trim($_POST['a_InvNo']));

if ($IdProjectDefault != '' and  $IdSpkUpahHd != '' and $AsalTransaksi != '' and $IdTaskHd != '' and $TotalTagihan_FormPostPay != '' and $IdPayment_FormPostPay != '') {
    //cek apa ini mengandung pajak
    $q4 = mysqli_query($koneksi, "SELECT
                                    tr_tax_hd.IdTaxHd
                                FROM
                                    tr_tax_hd,
                                    ms_tax
                                WHERE
                                    tr_tax_hd.NoDoc = '$InvNo_FormPostPay' AND
                                    tr_tax_hd.NoReferensi = '$IdSpkUpahHd' AND
                                    tr_tax_hd.IdTax = ms_tax.IdTax AND
                                    ms_tax.NmTax = 'PPN' AND
                                    ms_tax.StatusTax = 'y' AND
                                    ms_tax.Utama = 'y'
                                ");                            
                                    
    $ada_q4 = mysqli_num_rows($q4);


    if ($ada_q4 == 0) {
        //cek status tr_upah_payment == a
        $q1 = mysqli_query($koneksi, "SELECT
                                        StatusUpahPay
                                    FROM
                                        tr_upah_payment
                                    WHERE
                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                        IdUpahPayment  = '" . $IdPayment_FormPostPay . "'        
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $StatusUpahPay = $data_q1['StatusUpahPay'];

        if ($StatusUpahPay == 'a') {
            //update tr_upah_payment
            $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_upah_payment
                                        SET
                                            StatusUpahPay = 'b',
                                            PostBy = '" . $UserId . "',
                                            PostDate = now()
                                        WHERE
                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                            IdUpahPayment  = '" . $IdPayment_FormPostPay . "'  AND
                                            StatusUpahPay = 'a'
                                        ");

            if ($q2) {
                ob_start();
                include "../View_MonitoringUpah.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                        Posting Pembayaran untuk ' . $IdSpkUpahHd . ' sebesar ' . $TotalTagihan_FormPostPay . ' berhasil, Nofifikasi sudah dikirim via telegram channel',
                    'html' => $html
                );
            } else {
                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_upah_payment
                                                    SET
                                                        StatusUpahPay = 'a',
                                                        PostBy = null,
                                                        PostDate = null
                                                    WHERE
                                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                        IdUpahPayment  = '" . $IdPayment_FormPostPay . "'  AND
                                                        StatusUpahPay = 'b'
                                                    ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Posting gagal karena silahkan ulangi kembali !',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO ini terdapat unsur pajak, hanya divisi tax yang dapat posting !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
