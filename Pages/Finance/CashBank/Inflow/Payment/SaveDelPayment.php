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


$TotalNcbHdKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalNcbHd']));
$TotalNcbHdKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalNcbHdKotor), ".,");
$TotalNcbHd = trim(preg_replace("/[,]/", ".", $TotalNcbHdKotor1), ".,");
$TotalNcbHd_Index = $TotalNcbHd; //for default

//contetn
$IdNcbPayment = mysqli_real_escape_string($koneksi, trim($_POST['a_IdNcbPayment']));
$FotoBukti = mysqli_real_escape_string($koneksi, trim($_POST['a_FotoBukti']));

$uploadPath = "../../../../../UploadFile/Finance/BuktiTransfer/";

if ($IdNcbPayment != '') {
    //cek status tr_ncb_hd == c
    $q1 = mysqli_query($koneksi, "SELECT 
                                        tr_ncb_hd.StatusNcbHd
                                    from
                                        tr_ncb_hd
                                    WHERE
                                        IdNcbHd  = '$IdNcbHd' 
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusNcbHd = $data_q1['StatusNcbHd'];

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

        if ($StatusNcbPayment == 'a') {
            //delete 
            $q3 = mysqli_query($koneksi, "DELETE FROM
                                                tr_ncb_payment
                                            WHERE
                                                IdNcbPayment  = '$IdNcbPayment' AND
                                                StatusNcbPayment = 'a'
                                        ");
            if ($q3 == true) {
                //update tr_ncb_hd
                if ($JumlahPembayaran <= 1) {
                    $StatusBaru = 'c';
                } else {
                    $StatusBaru = 'd';
                }

                $q4 = mysqli_query($koneksi, "UPDATE
                                                    tr_ncb_hd
                                                SET
                                                    StatusNcbHd = '$StatusBaru'
                                                WHERE
                                                    StatusNcbHd = '$StatusNcbHd_Index' AND
                                                    IdNcbHd  = '$IdNcbHd'
                                            ");
                if ($q4 == true) {
                    //hapus file
                    $FileHapus = $uploadPath . $FotoBukti;
                    unlink($FileHapus);

                    ob_start();
                    include "../AddNewInflow_View.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                        Pembayaran berhasil dibuat. ',
                        'html' => $html
                    );
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal silahkan ulangi kembali (Q4) ',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal silahkan ulangi kembali (Q3) ',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status voucher sudah berubah 1 ',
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
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan ',
    );
}

echo json_encode($response);
