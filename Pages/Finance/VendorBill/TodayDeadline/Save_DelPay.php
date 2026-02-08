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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


$NoVouc_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['a_NoVoucher']));
$NmSupplier_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['a_NmSupplier']));

if ($NoVouc_FormDelPay != '' and $NmSupplier_FormDelPay  != '') {
    //cek status  tr_finance_voucher_hd == a
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusVoucherHd
                                    FROM
                                        tr_finance_voucher_hd
                                    WHERE
                                        IdVoucherHd  = '" . $NoVouc_FormDelPay . "'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusVoucherHd = $data_q1['StatusVoucherHd'];

    if ($StatusVoucherHd == 'a') {
        //tr_finance_invtagihan c ==> b

        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_finance_invtagihan
                                        SET
                                            StatusFinInvTag = 'b',
                                            IdVoucherHd = null
                                        WHERE
                                            IdVoucherHd = '" . $NoVouc_FormDelPay . "' AND
                                            StatusFinInvTag = 'c'
                                    ");

        if ($q2) {
            //delete tr_finance_voucher_hd status a
            $q3 = mysqli_query($koneksi, "DELETE FROM
                                                tr_finance_voucher_hd
                                            WHERE
                                                IdVoucherHd = '" . $NoVouc_FormDelPay . "' AND
                                                StatusVoucherHd = 'a'
                                        ");
            if ($q3) {
                //all oke
                ob_start();
                include "../view_VbList.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                ' . $IdVoucherHd . ' Deleted successfully',
                    'html' => $html
                );
            } else {
                $G3 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_finance_voucher_hd
                                                WHERE
                                                    IdVoucherHd = '" . $NoVouc_FormDelPay . "' AND
                                                    StatusVoucherHd = 'a'
                                            ");
                $G2 = mysqli_query($koneksi, "UPDATE
                                                    tr_finance_invtagihan
                                                SET
                                                    StatusFinInvTag = 'b',
                                                    IdVoucherHd = null
                                                WHERE
                                                    IdVoucherHd = '" . $NoVouc_FormDelPay . "' AND
                                                    StatusFinInvTag = 'c'
                                            ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status gagal, Silahkan ulangi kembali !',
                );
            }
        } else {
            $G2 = mysqli_query($koneksi, "UPDATE
                                            tr_finance_invtagihan
                                        SET
                                            StatusFinInvTag = 'b',
                                            IdVoucherHd = null
                                        WHERE
                                            IdVoucherHd = '" . $NoVouc_FormDelPay . "' AND
                                            StatusFinInvTag = 'c'
                                    ");

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status gagal, Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Status gagal, silahkan refresh browser anda !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal. Silahkan ulangi kembali !',
    );
}

echo json_encode($response);
