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

//content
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
        //tr_materialretur_payment a --> b
        $q4 = mysqli_query($koneksi, "UPDATE
                                            tr_materialretur_payment
                                        SET
                                            StatusMatReturPayment = 'c'
                                        WHERE
                                            IdMatReturPayment = '$IdMatReturPayment' AND
                                            IdPoHd = '$IdPoHd' AND
                                            IdPoReturHd = '$IdPoReturHd' AND
                                            StatusMatReturPayment = 'a'
                                    ");
        if ($q4 == true) {
            //tr_invoice_inflow
            /*
            $q5 = mysqli_query($koneksi, "UPDATE
                                                tr_invoice_inflow
                                            SET
                                                StatusInvInf = 'b',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now()
                                            WHERE
                                                NoTransaksi = '$IdPoReturHd' AND
                                                InvNo = '$InvReturNo' AND
                                                StatusInvInf = 'a' AND
                                                IdProject = '$IdProjectDefault' AND
                                                TypeTransaksi = 'MPR' AND
                                                IdCustomer = '$IdSupplier'
                                        ");
            */
            $q5 = true;
            if ($q5 == true) {
                ob_start();
                include "../../View_MonitoringMaterial.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been posted successfully. <br> 交易已成功保存。',
                    'html' => $html
                );
            } else {
                /*
                $gagal_q5 = mysqli_query($koneksi, "UPDATE
                                                        tr_invoice_inflow
                                                    SET
                                                        StatusInvInf = 'b'
                                                    WHERE
                                                        IdTransaksi = '$IdPoReturHd' AND
                                                        InvNo = '$InvReturNo' AND
                                                        StatusInvInf = 'a' AND
                                                        IdProject = '$IdProjectDefault' AND
                                                        TypeTransaksi = 'MPR' AND
                                                        IdCustomer = '$IdSupplier'
                                                ");
                */

                $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                        tr_materialretur_payment
                                                    SET
                                                        StatusMatReturPayment = 'a'
                                                    WHERE
                                                        IdMatReturPayment = '$IdMatReturPayment' AND
                                                        IdPoHd = '$IdPoHd' AND
                                                        IdPoReturHd = '$IdPoReturHd' AND
                                                        StatusMatReturPayment = 'c'
                                                ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal, silahkan ulangi kembali (Q5)',
                );
            }
        } else {
            $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                        tr_materialretur_payment
                                                    SET
                                                        StatusMatReturPayment = 'a'
                                                    WHERE
                                                        IdMatReturPayment = '$IdMatReturPayment' AND
                                                        IdPoHd = '$IdPoHd' AND
                                                        IdPoReturHd = '$IdPoReturHd' AND
                                                        StatusMatReturPayment = 'c'
                                                ");

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Delete gagal, silahkan ulangi kembali (Q4)',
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
