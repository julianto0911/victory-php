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
$MyIdJabatan  = $IdUserLevel;

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$IdSpkSubkonHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpkUpahHd']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));

//header
$IdOpnameSubkonHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdOpnameUpahHd']));


if (isset($_POST['Check_FormRevokeOp'])) {
    //cek belum ada pembayaran
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_subkon_payment.IdSubkonPayment
                                    FROM
                                        tr_subkon_payment
                                    WHERE
                                        tr_subkon_payment.IdSpkSubkonHd = '$IdSpkSubkonHd' AND
                                        tr_subkon_payment.IdOpnameSubkonHd = '$IdOpnameSubkonHd' AND
                                        tr_subkon_payment.StatusSubPay !='v'
                                ");
    $ada_q1 = mysqli_num_rows($q1);

    if ($ada_q1 == 0) {
        //cek cop
        $q2 = mysqli_query($koneksi, "SELECT
                                            tr_subkon_cop.IdOpnameSubkonHd
                                        FROM
                                            tr_subkon_cop
                                        WHERE
                                            tr_subkon_cop.IdOpnameSubkonHd = '$IdOpnameSubkonHd' AND
                                            tr_subkon_cop.IdSpkSubkonHd = '$IdSpkSubkonHd'
                                    ");
        $ada_q2 = mysqli_num_rows($q2);

        if ($ada_q2 == 0) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $q10 = mysqli_query($koneksi, "UPDATE
                                                tr_subkon_cn_dt
                                            SET
                                                StatusSubkonCnDt = 'b'
                                            WHERE
                                                StatusSubkonCnDt = 'c' AND
                                                IdSpkSubkonHd = '$IdSpkSubkonHd' AND
                                                OpnamePotong = '$IdOpnameSubkonHd'
                                        ");

                $q20 = mysqli_query($koneksi, "DELETE FROM
                                                tr_opname_subkon_dt
                                            WHERE
                                                IdOpnameSubkonHd = '$IdOpnameSubkonHd'
                                        ");

                $q30 = mysqli_query($koneksi, "DELETE FROM
                                                tr_opname_subkon_hd
                                            WHERE
                                                IdOpnameSubkonHd = '$IdOpnameSubkonHd' AND
                                                IdSpkSubkonHd  = '$IdSpkSubkonHd' AND
                                                StatusOpnameSubkonHd = 'c'
                                        ");

                if ($q10 && $q20 && $q30) {
                    //SUKSES
                    mysqli_commit($koneksi);

                    ob_start();
                    include "View_OpnameSubkon.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => 'Transaction has been revoked successfully',
                        'html' => $html
                    );
                } else {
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Sudah ada COP yang divalidasi, Silahkan unvalidate dulu.',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Opname ini sudah ada pembayaran, Silahkan minta hapus pembayaran dulu.',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please confirm the statement first.',
    );
}

echo json_encode($response);
