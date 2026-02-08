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

$NilaiValidasi = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiValidasi']));

if ($NilaiValidasi == 1) {
    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddPay']));
    $IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormAddPay']));
    $AsalTransaksi = 'Finance';
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormAddPay']));

    //content
    $IdPoReturHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPoReturHd']));
    $InvNo = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['a_InvNo'])));
    $TglInv = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['b_TglInv'])));
    $IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSupplier']));

    //atas
    $NilaiDppInvKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiDppInv']));
    $NilaiDppInvKotorKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiDppInvKotor), ".,");
    $NilaiDppInv = trim(preg_replace("/[,]/", ".", $NilaiDppInvKotorKotor1), ".,");

    $NilaiPpnInvKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiPpnInv']));
    $NilaiPpnInvKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiPpnInvKotor), ".,");
    $NilaiPpnInv = trim(preg_replace("/[,]/", ".", $NilaiPpnInvKotor1), ".,");

    $NilaiPphInvKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_NilaiPphInv']));
    $NilaiPphInvKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiPphInvKotor), ".,");
    $NilaiPphInv = trim(preg_replace("/[,]/", ".", $NilaiPphInvKotor1), ".,");

    $GtInvKotor = mysqli_real_escape_string($koneksi, trim($_POST['b_GtInv']));
    $GtInvKotor1 = trim(preg_replace("/[^0-9,]/", "", $GtInvKotor), ".,");
    $GtInv = trim(preg_replace("/[,]/", ".", $GtInvKotor1), ".,");

    $NoFp =  mysqli_real_escape_string($koneksi, trim($_POST['b_NoFp']));
    $TglFp =  mysqli_real_escape_string($koneksi, trim($_POST['b_TglFp']));

    $IdPpn = mysqli_real_escape_string($koneksi, trim($_POST['b_IdPpn']));
    $IdPph = mysqli_real_escape_string($koneksi, trim($_POST['b_IdPph']));

    $Match = mysqli_real_escape_string($koneksi, trim($_POST['b_Match']));
    $Jurnal =  mysqli_real_escape_string($koneksi, trim($_POST['b_Jurnal']));

    if ($Match == 'Oke') {
        //cek status tr_po_retur_hd == c
        $q1 = mysqli_query($koneksi, "SELECT
                                        StatusPoReturHd
                                    FROM
                                        tr_po_retur_hd
                                    WHERE
                                        IdPoReturHd = '" . $IdPoReturHd . "' AND 
                                        IdPoHd = '" . $IdPoHd . "'    
                                ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusPoReturHd = $data_q1['StatusPoReturHd'];

        if ($StatusPoReturHd == 'c') {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                // add tr_materialretur_payment
                $q2 = mysqli_query($koneksi, "INSERT INTO
                                                tr_materialretur_payment
                                                VALUES
                                                (NULL, '$IdPoHd', '$IdPoReturHd', '" . date('Y-m-d') . "', '$InvNo', '$TglInv', '$NilaiDppInv', '$NilaiPpnInv', '$NilaiPphInv', '$GtInv' , 'a', '$UserId', now(), NULL, NULL)
                                            ");

                //PPN
                if ($IdPpn != 100) {
                    $q31 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_tax_hd
                                                        (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp, DppNilaiLain)
                                                        VALUES
                                                        ('$NoFp', '$TglInv', '$IdPpn', 'i', '$InvNo', '" . (0 - $NilaiPpnInv) . "', '0', '$IdPoHd', 'a', '$UserId', now(), '" . (0 - $NilaiDppInv) . "', '" . (0 - $NilaiDppInv) . "')
                                                ");
                } else {
                    $q31 = true;
                }

                //PPH
                if ($IdPph != 101) {
                    $q32 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_tax_hd
                                                        (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, Dpp)
                                                        VALUES
                                                        ('0', '$TglInv', '$IdPph', 'i', '$InvNo', '" . (0 - $NilaiPphInv) . "', '0', '$IdPoHd', 'a', '$UserId', now(), '$NilaiDppInv')
                                                ");
                } else {
                    $q32 = true;
                }

                //update tr_po_retur_hd  c --> d
                $q5 = mysqli_query($koneksi, "UPDATE
                                                    tr_po_retur_hd
                                                SET
                                                    StatusPoReturHd = 'd',
                                                    ApprovedBy = '$UserId',
                                                    ApprovedDate = now()
                                                WHERE
                                                    StatusPoReturHd = 'c' AND
                                                    IdPoReturHd  = '$IdPoReturHd' AND
                                                    IdPoHd = '" . $IdPoHd . "'
                                            ");

                //insert tr_invoice_inflow status == a
                $q6 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_invoice_inflow
                                                    (NoTransaksi, Amount, StatusInvInf, IdProject, IdCustomer, LastUpdateBy, LastUpdateDate, InvNo, InvDate, InvDueDate, TypeTransaksi)
                                                    VALUES
                                                    ('$IdPoReturHd', '$GtInv', 'a', '$IdProjectDefault', '$IdSupplier', '$UserId', now(), '$InvNo', '$TglInv', '$TglInv', 'MPR')
                                            ");


                if ($q2 && $q31 && $q32 && $q5 && $q6) {
                    mysqli_commit($koneksi);

                    ob_start();
                    include "../../View_MonitoringMaterial.php";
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

            //
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> MisMatch',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
