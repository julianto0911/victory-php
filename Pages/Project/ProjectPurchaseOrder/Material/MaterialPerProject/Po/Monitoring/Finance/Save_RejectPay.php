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
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormApprovePay']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormApprovePay']));
$AsalTransaksi = 'Finance';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormApprovePay']));

//konten
$TotalTagihan_Finance_FormApprovePayKotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_Finance_FormApprovePay']));
$TotalTagihan_Finance_FormApprovePay1 = trim(preg_replace("/[^0-9,]/", "", $TotalTagihan_Finance_FormApprovePayKotor), ".,");
$TotalTagihan_Finance_FormApprovePayBersih = trim(preg_replace("/[,]/", ".", $TotalTagihan_Finance_FormApprovePay1), ".,");


$IdMaterialPayment_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdMaterialPayment_FormApprovePay']));
$IdSupplier_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_FormApprovePay']));

//tele
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormApprovePay']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormApprovePay']));

$IdTaskHd_Finance_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_Finance_FormApprovePay'])); //index
$InvNo_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['InvNo_FormApprovePay']));

$KetGlHd = 'Invoice Matching ' . $InvNo_FormApprovePay;

$TypePayment_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TypePayment_FormApprovePay']));



$TotalPpn_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TotalPpn_FormApprovePay']));
$TotalPph_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TotalPph_FormApprovePay']));
$DppCost_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['DppCost_FormApprovePay']));
$TotalDpp_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['TotalDpp_FormApprovePay']));
$Misc_FormApprovePay = mysqli_real_escape_string($koneksi, trim($_POST['Misc_FormApprovePay']));

$IdPpn = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPpn']));
$IdPph = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPph']));


$q1 = mysqli_query($koneksi, "SELECT
                                    tr_material_payment.StatusMaterialPay
                                FROM
                                    tr_material_payment
                                WHERE
                                    tr_material_payment.IdPoHd = '" . $IdPoHd . "' AND
                                    tr_material_payment.IdMaterialPayment = '" . $IdMaterialPayment_FormApprovePay . "' 
                                ");
$data_q1 = mysqli_fetch_array($q1);
$StatusMaterialPay = $data_q1['StatusMaterialPay'];


if ($StatusMaterialPay == 'b') {
    //cek apa ini mengandung pajak
    $q4 = mysqli_query($koneksi, "SELECT
                                    IdTaxHd
                                    FROM
                                    tr_tax_hd
                                    WHERE
                                    NoDoc = '$InvNo_FormApprovePay' AND
                                    NoReferensi = '$IdPoHd' AND
                                    IdTaskHd = '$IdTaskHd_Finance_FormApprovePay'
                                    ");
    $ada_q4 = mysqli_num_rows($q4);

    if ($ada_q4 > 0) {
        //ada unsur pajak
        $q2 = mysqli_query($koneksi, "UPDATE
                                        tr_tax_hd
                                    SET
                                        StatusTaxHd = 'a',
                                        PostingBy = null,
                                        PostingDate = null
                                    WHERE
                                        StatusTaxHd = 'b' AND
                                        NoDoc = '$InvNo_FormApprovePay' AND
                                        IdTaskHd = '$IdTaskHd_Finance_FormApprovePay' AND
                                        KeluarMasuk = 'i'
                                ");
    } else {
        $q2 = true;
    }


    if ($q2 == true) {
        //tr_material_payment   b --> a
        $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_material_payment
                                            SET
                                                StatusMaterialPay = 'a',
                                                ApproveBy = null,
                                                ApproveDate = null
                                            WHERE
                                                IdPoHd = '$IdPoHd' AND
                                                IdMaterialPayment = '$IdMaterialPayment_FormApprovePay'  AND
                                                StatusMaterialPay = 'b'
                                            ");
        if ($q3) {
            ob_start();
            include "../View_MonitoringMaterial.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => 'Rejection successfully',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali. (Q3)',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali. (Q2)',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status sudah berubah',
    );
}



echo json_encode($response);
