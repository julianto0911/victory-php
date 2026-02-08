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
$KeluarMasuk = 'M';
$IdNcbHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdNcbHd']));
$StatusNcbHd_Index = mysqli_real_escape_string($koneksi, trim($_POST['a_StatusNcbHd']));
$CashBank_Index = mysqli_real_escape_string($koneksi, trim($_POST['a_CashBank_Index']));
$IdCashBankDetail_Index = mysqli_real_escape_string($koneksi, trim($_POST['a_IdCashBankDetail']));
$TipeTransHd = mysqli_real_escape_string($koneksi, trim($_POST['a_TipeTransHd']));


$TotalNcbHdKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalNcbHd'])); //total Voucher
$TotalNcbHdKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalNcbHdKotor), ".,");
$TotalNcbHd = trim(preg_replace("/[,]/", ".", $TotalNcbHdKotor1), ".,");
$TotalNcbHd_Index = $TotalNcbHd; //for default





//contetn
$IdNcbPayment = mysqli_real_escape_string($koneksi, trim($_POST['a_IdNcbPayment']));
$FotoBukti = mysqli_real_escape_string($koneksi, trim($_POST['a_FotoBukti']));
$TglBayar = mysqli_real_escape_string($koneksi, trim($_POST['a_TglBayar']));
$IdMsVoucher = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMsVoucher']));
$KdCoaSumberDana = mysqli_real_escape_string($koneksi, trim($_POST['a_KdCoaSumberDana']));

//
$TotalBayar = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalBayar']));
$BiayaBank = mysqli_real_escape_string($koneksi, trim($_POST['a_BiayaBank']));
$NilaiPembulatan = mysqli_real_escape_string($koneksi, trim($_POST['a_NilaiPembulatan']));

$RasioBayar = $TotalBayar / $TotalNcbHd;

//echo  'RasioBayar = ' . $RasioBayar;


if ($IdNcbPayment != '') {
    //cek status tr_ncb_hd == c
    $q1 = mysqli_query($koneksi, "SELECT 
                                        tr_ncb_hd.StatusNcbHd,
                                        tr_ncb_hd.TotalNcbHd AS TotalVoucher
                                    from
                                        tr_ncb_hd
                                    WHERE
                                        IdNcbHd  = '$IdNcbHd' 
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusNcbHd = $data_q1['StatusNcbHd'];
    $TotalVoucher = $data_q1['TotalVoucher'];

    if ($StatusNcbHd == 'd') {
        //cek status tr_ncb_payment == a
        $q2 = mysqli_query($koneksi, "SELECT
                                            StatusNcbPayment
                                        FROM
                                            tr_ncb_payment
                                        WHERE
                                            tr_ncb_payment.IdNcbPayment = '$IdNcbPayment'
                                    ");
        $data_q2 = mysqli_fetch_assoc($q2);
        $JumlahPembayaran = mysqli_num_rows($q2);
        $StatusNcbPayment = $data_q2['StatusNcbPayment'];


        $q21 = mysqli_query($koneksi, "SELECT
                                            SUM(TotalBayar) AS TotalPembayaran
                                        FROM
                                            tr_ncb_payment
                                        WHERE
                                            tr_ncb_payment.IdNcbHd = '$IdNcbHd'
                                    ");
        $data_q21 = mysqli_fetch_assoc($q21);
        $TotalPembayaran = $data_q21['TotalPembayaran'];

        /*
        echo 'JumlahPembayaran = ' . $JumlahPembayaran . '<br>';
        echo 'TotalPembayaran = ' . $TotalPembayaran . '<br>';
        echo 'TotalVoucher = ' . $TotalVoucher . '<br>';
        echo 'StatusNcbHd = ' . $StatusNcbHd . '<br>';
        */



        if ($StatusNcbPayment == 'a') {
            //CEK SUDAH FULL PAYMENT BELUM
            if ($TotalNcbHd == $TotalVoucher) {
                //selesai full patyment
                $StatusNcbHd_Baru = 'e';
            } else {
                //parsial 
                $StatusNcbHd_Baru = 'd';
            }




            if ($StatusNcbHd_Baru == 'e') {
                //tr_ncb_hd d --> e
                $q30 = mysqli_query($koneksi, "UPDATE
                                                    tr_ncb_hd
                                                SET
                                                    StatusNcbHd = 'e'
                                                WHERE
                                                    IdNcbHd = '$IdNcbHd' AND
                                                    StatusNcbHd = 'd'
                                            ");
            } else {
                //jika parsial tidak ada status yang dirubah
                $q30 = true;
            }

            if ($q30 == true) {
                //tr_ncb_payment a ==> b
                $q40 = mysqli_query($koneksi, "UPDATE
                                                    tr_ncb_payment
                                                SET
                                                    StatusNcbPayment = 'b',
                                                    PostBy = '$UserId',
                                                    PostDate = now()
                                                WHERE
                                                    StatusNcbPayment = 'a' AND
                                                    IdNcbPayment = '$IdNcbPayment'
                                            ");
                if ($q40 == true) {
                    include 'SavePostPayment_Jurnal.php';
                } else {
                    $gagal_q40 = mysqli_query($koneksi, "UPDATE
                                                            tr_ncb_payment
                                                        SET
                                                            StatusNcbPayment = 'a',
                                                            PostBy = null,
                                                            PostDate = null
                                                        WHERE
                                                            StatusNcbPayment = 'b' AND
                                                            IdNcbPayment = '$IdNcbPayment'
                                                    ");
                    if ($StatusNcbHd_Baru == 'e') {
                        $gagal_q30 = mysqli_query($koneksi, "UPDATE
                                                                    tr_ncb_hd
                                                                SET
                                                                    StatusNcbHd = 'd'
                                                                WHERE
                                                                    IdNcbHd = '$IdNcbHd' AND
                                                                    StatusNcbHd = 'e'
                                                            ");
                    }

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (Q40) ',
                    );
                }
            } else {
                if ($StatusNcbHd_Baru == 'e') {
                    $gagal_q30 = mysqli_query($koneksi, "UPDATE
                                                                tr_ncb_hd
                                                            SET
                                                                StatusNcbHd = 'd'
                                                            WHERE
                                                                IdNcbHd = '$IdNcbHd' AND
                                                                StatusNcbHd = 'e'
                                                        ");
                }
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, silahkan ulangi kembali (Q30) ',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status voucher sudah berubah 2',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status voucher sudah berubah 1',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan ',
    );
}

echo json_encode($response);
