<?php
session_start();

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

include('../../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../../Library/inc.session.php');
include('../../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../../Function/MixFuncAll.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPoHd']));
$AsalTransaksi = 'Finance';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHd']));

//contetn
$IdMatReturPayment = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMatReturPayment']));
$IdPoReturHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPoReturHd']));
$InvReturNo = mysqli_real_escape_string($koneksi, trim($_POST['a_InvReturNo']));
$IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSupplier']));



if ($IdMatReturPayment) {
    //cek tr_materialretur_payment status masih a
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusMatReturPayment
                                    FROM
                                        tr_materialretur_payment
                                    WHERE
                                        tr_materialretur_payment.IdMatReturPayment = '$IdMatReturPayment'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusMatReturPayment = $data_q1['StatusMatReturPayment'];

    if ($StatusMatReturPayment == 'a') {
        //tr_tax_hd 
        $q4 = mysqli_query($koneksi, "DELETE FROM
                                            tr_tax_hd
                                        WHERE
                                            KeluarMasuk = 'i' AND
                                            NoDoc = '$InvReturNo' AND
                                            StatusTaxHd = 'a' and
                                            IdTaskHd = '0' AND
                                            NoReferensi = '$IdPoHd'
                                    ");

        //tr_finance_invtagihan status a
        $q5 = mysqli_query($koneksi, "DELETE FROM
                                            tr_invoice_inflow
                                        WHERE
                                            NoTransaksi = '$IdPoReturHd' AND
                                            InvNo = '$InvReturNo' AND
                                            StatusInvInf = 'a' AND
                                            IdProject = '$IdProjectDefault' AND
                                            TypeTransaksi = 'MPR' AND
                                            IdCustomer = '$IdSupplier'
                                    ");

        //tr_po_retur_hd d --> c
        $q6 = mysqli_query($koneksi, "UPDATE
                                            tr_po_retur_hd
                                        SET
                                            StatusPoReturHd = 'c'
                                        WHERE
                                            StatusPoReturHd = 'd' AND
                                            IdPoReturHd = '$IdPoReturHd' AND
                                            IdPoHd = '$IdPoHd'
                                    ");

        //delete tr_materialretur_payment
        $q7 = mysqli_query($koneksi, "DELETE FROM
                                            tr_materialretur_payment
                                        WHERE
                                            IdMatReturPayment = '$IdMatReturPayment' AND
                                            IdPoHd = '$IdPoHd' AND
                                            IdPoReturHd = '$IdPoReturHd' AND
                                            StatusMatReturPayment = 'a'
                                    ");

        if ($q4 and $q5 and $q6 and $q7) {
            ob_start();
            include "../../View_MonitoringMaterial.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            Matchong retur ' . $IdPoReturHd . ' berhasil dihapus',
                'html' => $html
            );
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal, Silahkan ualangi kembali',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal karena status transaksi sudah berubah',
        );
    }
}

echo json_encode($response);
