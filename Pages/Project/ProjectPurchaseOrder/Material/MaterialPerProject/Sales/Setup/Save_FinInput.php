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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/DateTigaDigit.php');

//defaiult
$IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdDraftHd']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRap']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));

//content
$IdCustomer = mysqli_real_escape_string($koneksi, trim($_POST['a_IdCustomer']));
$InvoiceNote = mysqli_real_escape_string($koneksi, trim($_POST['a_InvoiceNote']));
$InvDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_InvDate'])));
$InvDueDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_InvDueDate'])));

//hitungan
$TotalDpp = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalDpp']));

if ($IdCustomer && $IdDraftHd && $InvDate != '--' && $InvDueDate != '--') {
    //cek stastw
    $q2 = mysqli_query($koneksi, "SELECT
                                        StatusSalesHd
                                    FROM
                                        tr_material_sales_hd
                                    WHERE
                                        IdDraftHd = '$IdDraftHd' 
                                    ");
    $data_q2 = mysqli_fetch_assoc($q2);
    $StatusSalesHd = $data_q2['StatusSalesHd'];

    if ($StatusSalesHd == 'c') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_material_sales_hd
                                            SET
                                                StatusSalesHd = 'd',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now(),
                                                InvoiceNote = '$InvoiceNote',
                                                IdCustomer = '$IdCustomer',
                                                InvDate = '$InvDate',
                                                InvDueDate = '$InvDueDate'
                                            WHERE
                                                IdDraftHd  = '$IdDraftHd' AND
                                                StatusSalesHd = 'c'
                                        ");
            if ($q1) {
                mysqli_commit($koneksi);
                ob_start();
                include "View_Setup.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been sent to tax div successfully.',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}



echo json_encode($response);
