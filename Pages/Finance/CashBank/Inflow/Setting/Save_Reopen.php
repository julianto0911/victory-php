<?php
ini_set('session.cookie_lifetime', 0);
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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//default
$TabWindow = 2;
$KeluarMasuk = 'K';
$IdNcbHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdNcbHd']));
$StatusNcbHd_Index = mysqli_real_escape_string($koneksi, trim($_POST['a_StatusNcbHd']));
$TipeTransHd = mysqli_real_escape_string($koneksi, trim($_POST['a_TipeTransHd']));

$IdMsVoucher = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMsVoucher']));
$AlasanVoid = mysqli_real_escape_string($koneksi, trim($_POST['a_AlasanVoid']));



if (isset($_POST['CheckDulu'])) {
    if ($AlasanVoid != '') {
        $q1 = mysqli_query($koneksi, "SELECT
                                        StatusNcbHd
                                    FROM
                                        tr_ncb_hd
                                    WHERE
                                        IdNcbHd = '$IdNcbHd'
                                ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusNcbHd = $data_q1['StatusNcbHd'];

        if ($StatusNcbHd == 'c') {
            //add tr_void
            $q1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_void
                                            (VoidBy, VoidDate, KetVoid, TypeTransaksi, NoTransaksi, NoVoucher, EffectOfDatabase)
                                            VALUES
                                            ('$UserId', now(), '$AlasanVoid', 'NCB', '$IdNcbHd', '$IdMsVoucher', '3')
                                    ");

            if ($q1 == true) {
                //sys_voucher U --> C
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    sys_voucher_inflow
                                                SET
                                                    StatusVoucher = 'C'
                                                WHERE
                                                    StatusVoucher = 'U' AND
                                                    IdMsVoucher = '$IdMsVoucher'
                                            ");
                if ($q2 == true) {
                    //tr_ncb_hd == c --> b
                    $q3 = mysqli_query($koneksi, "UPDATE
                                                        tr_ncb_hd
                                                    SET
                                                        StatusNcbHd = 'b',
                                                        IdMsVoucher = null
                                                    WHERE
                                                        IdNcbHd = '$IdNcbHd' AND
                                                        StatusNcbHd = 'c'
                                                    ");

                    if ($q3 == true) {
                        //mengambil data tr_ncb_dt  c --> b
                        $q4 = mysqli_query($koneksi, "SELECT
                                                        TipeTrans,
                                                        NoDetailTrans
                                                    FROM
                                                        tr_ncb_dt
                                                    WHERE
                                                        IdNcbHd = '$IdNcbHd'
                                                    ");
                        while ($data_q4 = mysqli_fetch_assoc($q4)) {
                            $TipeTrans = $data_q4['TipeTrans'];
                            $NoDetailTrans = $data_q4['NoDetailTrans'];

                            if ($TipeTrans == 'C' or $TipeTrans == 'V') {
                                $q5 = mysqli_query($koneksi, "UPDATE
                                                                    tr_invoice_inflow
                                                                SET
                                                                    StatusInvInf = 'a'
                                                                WHERE
                                                                    StatusInvInf = 'b' AND
                                                                    IdInvInf = '$NoDetailTrans' 
                                                            ");
                            }
                        }

                        ob_start();
                        include "../AddNewInflow_View.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                        Void : Reopen transaction sukses. ',
                            'html' => $html
                        );
                    } else {
                        $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                sys_voucher
                                                            SET
                                                                StatusVoucher = 'U'
                                                            WHERE
                                                                StatusVoucher = 'C' AND
                                                                IdMsVoucher = '$IdMsVoucher'
                                                        ");

                        $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_void
                                                            WHERE
                                                                VoidBy = '$UserId' AND
                                                                KetVoid = '$KetVoid' AND
                                                                TypeTransaksi = 'NCB' AND
                                                                NoTransaksi = '$IdNcbHd' AND
                                                                NoVoucher = '$IdMsVoucher' AND
                                                                EffectOfDatabase = 3
                                                        ");
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Void gagal, Silahkan ulangi kembali q2',
                        );
                    }
                } else {
                    $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_void
                                                        WHERE
                                                            VoidBy = '$UserId' AND
                                                            KetVoid = '$KetVoid' AND
                                                            TypeTransaksi = 'NCB' AND
                                                            NoTransaksi = '$IdNcbHd' AND
                                                            NoVoucher = '$IdMsVoucher' AND
                                                            EffectOfDatabase = 3
                                                    ");
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Void gagal, Silahkan ulangi kembali q2',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Void gagal, Silahkan ulangi kembali',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Void tidak dapat dilakukan',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Alasan Void Harus Diisi',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan dulu',
    );
}






echo json_encode($response);
