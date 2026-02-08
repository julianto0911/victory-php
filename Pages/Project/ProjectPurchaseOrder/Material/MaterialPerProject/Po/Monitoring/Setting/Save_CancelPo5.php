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
include('../../../../../../../../Function/CompressImage.php');
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormCancelPo']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormCancelPo']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormCancelPo']));
$IdDiv_Pengirim = mysqli_real_escape_string($koneksi, trim($_POST['IdDivPengirim_FormCancelPo']));


if ($IdProjectDefault != '' and $IdPoHd != '' and $AsalTransaksi != '' and $IdDiv_Pengirim != '') {
    if ($_POST['CheckDulu_FormCancelPo']) {
        //cek status PO
        $q4 = mysqli_query($koneksi, "SELECT
                                            StatusPoHd,
                                            IdSupplier
                                        FROM
                                            tr_po_hd
                                        WHERE
                                            IdPoHd = '" . $IdPoHd . "' AND
                                            IdProject = '" . $IdProjectDefault . "'
                                        ");
        $data_q4 = mysqli_fetch_assoc($q4);
        $StatusPoHd = $data_q4['StatusPoHd'];
        $IdSupplier = $data_q4['IdSupplier'];

        if ($StatusPoHd != 'a' and $StatusPoHd != 'b') {
            //cek apa sudah ada pembayaran untuk spk ini
            $q1 = mysqli_query($koneksi, "SELECT
                                                tr_material_payment.IdMaterialPayment
                                            FROM
                                                tr_material_payment
                                            WHERE
                                                tr_material_payment.IdPoHd = '" . $IdPoHd . "' AND
                                                tr_material_payment.StatusMaterialPay != 'v'
                                            ");
            $ada_Pembayaran = mysqli_num_rows($q1);

            if ($ada_Pembayaran == 0) {
                //cek sudah ada penerimaan abrang
                $q2 = mysqli_query($koneksi, "SELECT
                                                    IdGrHd
                                                FROM
                                                    tr_gr_hd
                                                WHERE
                                                    IdPoHd = '" . $IdPoHd . "' AND
                                                    StatusGrHd != 'v'
                                            ");
                $ada_PenerimaanBarang = mysqli_num_rows($q2);

                if ($ada_PenerimaanBarang == 0) {
                    $q5 = mysqli_query($koneksi, "SELECT
                                                        IdTaskHd
                                                    FROM
                                                        tr_task_hd
                                                    WHERE
                                                        NoTransaksi = '" . $IdPoHd . "' AND
                                                        StatusTaskHd != 'c'
                                                    ");
                    $JumlahTaskOpen = mysqli_num_rows($q5);

                    if ($JumlahTaskOpen == 0) {
                        $q6 = mysqli_query($koneksi, "SELECT
                                                            IdTaxHd 
                                                        FROM
                                                            tr_tax_hd
                                                        WHERE
                                                            NoReferensi = '$IdPoHd' AND
                                                            StatusTaxHd != 'v'
                                                    ");
                        $JumlahPajakOpen = mysqli_num_rows($q6);

                        if ($JumlahPajakOpen == 0) {
                            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                            mysqli_begin_transaction($koneksi);

                            try {
                                $q7 = mysqli_query($koneksi, "UPDATE
                                                                    tr_po_dt
                                                                SET
                                                                    StatusPoDt = 'r'
                                                                WHERE
                                                                    IdPoHd = '$IdPoHd'
                                                            ");

                                $q8 = mysqli_query($koneksi, "UPDATE
                                                                    tr_po_hd
                                                                SET
                                                                    StatusPoHd = 'y'
                                                                where
                                                                    IdPoHd = '$IdPoHd' AND
                                                                    IdProject = '$IdProjectDefault'
                                                            ");

                                if ($q7 && $q8) {
                                    mysqli_commit($koneksi);

                                    ob_start();
                                    include "../View_MonitoringMaterial.php";
                                    $html = ob_get_contents();
                                    ob_end_clean();

                                    $response = array(
                                        'status' => 'sukses',
                                        'pesan' => 'Transaction has been saved successfully. <br> 交易已成功保存。',
                                        'html' => $html
                                    );
                                } else {
                                    mysqli_rollback($koneksi);

                                    $response = array(
                                        'status' => 'gagal',
                                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
                                    );
                                }
                            } catch (Exception $e) {
                                mysqli_rollback($koneksi);

                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
                                );
                            }
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO tidak dapat dicancel karena masih ada document tax yang aktive. !',
                            );
                        }
                    } else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO tidak dapat dicancel karena masih ada task yang terbuka. !',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO tidak dapat dicancel karena masih ada penerimaan barang. !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO tidak dapat dicancel karena masih ada pembayaran. !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO tidak dapat dicancel karena status PO sudah berubah !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check pernyataaan dulu !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}
echo json_encode($response);
