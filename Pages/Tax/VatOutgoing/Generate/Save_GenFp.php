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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');




if (isset($_POST['CheckDulu'])) {
    //default
    $TabWindow = 1;

    //content
    $Tahun = mysqli_real_escape_string($koneksi, trim($_POST['a_Tahun']));
    $Start = mysqli_real_escape_string($koneksi, trim($_POST['a_Start']));
    $End = mysqli_real_escape_string($koneksi, trim($_POST['a_End']));

    if ($Tahun != '' and  $Start != '' and $End != '') {
        //nomor depan dan belakang harus sama
        $CekStart = substr($Start, 0, 7);
        $CekEnd = substr($End, 0, 7);



        if ($CekStart == $CekEnd) {
            $StartBelakang = substr($Start, 7, 8);
            $EndBelakang = substr($End, 7, 8);
            $JumlahData = $EndBelakang -  $StartBelakang + 1;



            $JumlahDouble = 0;
            for ($i = $StartBelakang; $i <= $EndBelakang; $i++) {
                $GenerateBelakang = sprintf("%08d", $i);
                $NoFaktur = $CekStart . $GenerateBelakang;

                //cek apa nomor faktur sudah ada di databnse
                $q1 = mysqli_query($koneksi, "SELECT
                                                    NoFaktur
                                                FROM
                                                    tr_fakturpajak
                                                WHERE
                                                    NoFaktur = '$NoFaktur'
                                            ");
                $AdaQ1 = mysqli_num_rows($q1);

                if ($AdaQ1 != 0) {
                    $JumlahDouble++;
                }
            }

            if ($JumlahDouble == 0) {
                //insert
                $JumlahBerhasilq3 = 0;
                for ($i = $StartBelakang; $i <= $EndBelakang; $i++) {
                    $GenerateBelakang = sprintf("%08d", $i);
                    $NoFaktur = $CekStart . $GenerateBelakang;
                    $q3 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_fakturpajak
                                                    (NoFaktur, TahunFaktur, StatusFaktur, GenerateBy, GenerateDate)
                                                    VALUES
                                                    ('$NoFaktur', '$Tahun', 'O', '$UserId', now())
                                            ");
                    if ($q3 == true) {
                        $JumlahBerhasilq3++;
                    }
                }

                if ($JumlahBerhasilq3 == $JumlahData) {
                    ob_start();
                    include "../View_Outgoing.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    Faktur pajak sebanyak ' . $JumlahData . 'seris berhasil di generate. (' . $Start . ' ~ ' . $End . ')',
                        'html' => $html
                    );
                } else {
                    //delete
                    for ($i = $StartBelakang; $i <= $EndBelakang; $i++) {
                        $GenerateBelakang = sprintf("%08d", $i);
                        $NoFaktur = $CekStart . $GenerateBelakang;
                        $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_fakturpajak
                                                            WHERE
                                                                NoFaktur = '$NoFaktur' AND
                                                                TahunFaktur = '$Tahun' AND
                                                                StatusFaktur = 'O' AND
                                                                GenerateBy = '$UserId' 
                                                          ");
                    }
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Generate faktur pajak gagal. !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Generate faktur pajak tidak dapat dilakukan karena terdapat double entry sebanyak ' . $JumlahDouble . ' series !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan generate faktur pajak cabang dan tahun yang sejenis !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan check pernyataan dulu !',
    );
}

echo json_encode($response);
