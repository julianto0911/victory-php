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
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormPostPay']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHdDefault_FormPostPay']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormPostPay']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksiDefault_FormPostPay']));
$IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHdDefault_FormPostPay']));


//konten
$IdPayGeneral_FormPostPay = mysqli_real_escape_string($koneksi, trim($_POST['IdPayGeneral_FormPostPay']));
$TotalTagihan_FormPostPay = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormPostPay']));
$IdTaskGeneral_FormPostPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskGeneral_FormPostPay'])); //id task dari form
$InvNo_FormPostPay = mysqli_real_escape_string($koneksi, trim($_POST['InvNo_FormPostPay']));



//tele
if ($IdTaskHd == $IdTaskGeneral_FormPostPay) {
    //cek apa ini mengandung pajak
    $q4 = mysqli_query($koneksi, "SELECT
                                        tr_tax_hd.IdTaxHd
                                    FROM
                                        tr_tax_hd,
                                        ms_tax
                                    WHERE
                                        tr_tax_hd.NoDoc = '$InvNo_FormPostPay' AND
                                        tr_tax_hd.NoReferensi = '$IdDraftHd' AND
                                        tr_tax_hd.IdTax = ms_tax.IdTax AND
                                        ms_tax.NmTax = 'PPN' AND
                                        ms_tax.StatusTax = 'y' AND
                                        ms_tax.Utama = 'y'
                                    ");                        
                                    
                                    
    $ada_q4 = mysqli_num_rows($q4);

    if ($ada_q4 == 0) {
        if ($IdProjectDefault != '' and  $IdDraftHd != '' and $AsalTransaksi != '' and $IdTaskHd != '' and $IdPayGeneral_FormPostPay != '') {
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
                                                IdSubkonPayment = '" . $IdPayGeneral_FormPostPay . "'
                                            ");
                $data_q1 = mysqli_fetch_array($q1);
                $StatusPayCek = $data_q1['StatusPayCek'];

                if ($StatusPayCek == 'a') {
                    //update tr_subkon_payment
                    $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_subkon_payment
                                                SET
                                                    StatusSubPay = 'b',
                                                    PostBy = '" . $UserId . "',
                                                    PostDate = now()
                                                WHERE
                                                    IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                    IdSubkonPayment = '" . $IdPayGeneral_FormPostPay . "'  AND
                                                    StatusSubPay = 'a'
                                                ");

                    if ($q2) {
                        ob_start();
                        include "../View_MonitoringSubkon.php";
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
                                                                tr_subkon_payment
                                                            SET
                                                                StatusSubPay = 'a',
                                                                PostBy = null,
                                                                PostDate = null
                                                            WHERE
                                                                IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                                IdSubkonPayment = '" . $IdPayGeneral_FormPostPay . "'  AND
                                                                StatusSubPay = 'b'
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO ini terdapat unsur pajak, hanya divisi tax yang dapat posting !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan lakukan posting untuk task No ' . $IdTaskHd,
    );
}


echo json_encode($response);
