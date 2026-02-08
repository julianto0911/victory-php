<?php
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

//$StaffAccess = $_SESSION['StaffAccess'];
//$ManagerAccess = $_SESSION['ManagerAccess'];
//$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//default
$IdMvb = mysqli_real_escape_string($koneksi, trim($_POST['a_IdMvb']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));

//content
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$NoFp = mysqli_real_escape_string($koneksi, trim($_POST['a_NoFp']));
$TglFaktur = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_TglFaktur'])));
$IdTax = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTax']));
$NoDoc = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['a_NoDoc'])));

$AmountKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_Amount']));
$AmountKotor1 = trim(preg_replace("/[^0-9,]/", "", $AmountKotor), ".,");
$Amount = trim(preg_replace("/[,]/", ".", $AmountKotor1), ".,");


$TotalDppKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalDpp']));
$TotalDppKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalDppKotor), ".,");
$TotalDpp = trim(preg_replace("/[,]/", ".", $TotalDppKotor1), ".,");

//cek fp
$NomorSaja = trim(preg_replace("/[-_.]/", "", $NoFp), ".,");
$DigitFp = strlen($NomorSaja);

$TotalDppLainKotor = mysqli_real_escape_string($koneksi, trim($_POST['a_TotalDppLain']));
$TotalDppLainKotor1 = trim(preg_replace("/[^0-9,]/", "", $TotalDppLainKotor), ".,");
$TotalDppLain = trim(preg_replace("/[,]/", ".", $TotalDppLainKotor1), ".,");

if($NoFp == 0){
     $CekFp = 1;
}
else {
    if ($DigitFp <= 17) {
        //cek apa fp sudah ada di databnase
        $q10 = mysqli_query($koneksi, "SELECT
                                            IdTaxHd
                                        FROM
                                            tr_tax_hd
                                        WHERE
                                            NoFaktur = '$NoFp'
                                    ");
    
        $ada_q10 = mysqli_num_rows($q10);
    
        if ($ada_q10 == 0) {
            $CekFp = 1;
        } else {
            $CekFp = 0;
        }
    } else {
        $CekFp = 0;
    }
}





if ($CekFp == 1) {
    //if ($IdProject != '' and $NoFp != '' and $TglFaktur != '--' and $IdTax != 'null' and $NoDoc != '' and $Amount != '' and $TotalDpp != '' and $TotalDppLain != '') {
    if ($IdProject != '' and $NoFp != '' and $TglFaktur != '--' and $IdTax != 'null' and $NoDoc != '' and $Amount > 0 and $TotalDpp >0 and $TotalDppLain >0) {
        
        //cek apa nomor NoFp dan NoDoc ada yg sama
        $q1 = mysqli_query($koneksi, "SELECT
                                        tr_tax_hd.IdTaxHd 
                                    FROM
                                        tr_tax_hd
                                    WHERE
                                        tr_tax_hd.NoFaktur = '$NoFp'
                                    ");

        $AdaNoFaktur = mysqli_num_rows($q1);

        if ($AdaNoFaktur == 0 or $NoFp == 0) {
            $q2 = mysqli_query($koneksi, "SELECT
                                                tr_tax_hd.NoDoc 
                                            FROM
                                                tr_tax_hd
                                            WHERE
                                                tr_tax_hd.NoDoc = '$NoDoc'
                                        ");

            $AdaNoDoc = mysqli_num_rows($q2);
            //echo 'AdaNoDoc = '.$AdaNoDoc.'<br>';

            //if ($AdaNoDoc == 1) {
            if ($AdaNoDoc >= 0) {
                //insert tr_tax_hd == a
                $q3 = mysqli_query($koneksi, "INSERT INTO
                                                tr_tax_hd
                                                (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, IdTrUpload, Dpp, DppNilaiLain)
                                                VALUES
                                                ('$NoFp', '$TglFaktur', '$IdTax', 'i', '$NoDoc', '$Amount', 0, '$IdMvb', 'a', '$UserId', now(), 0 ,'$TotalDpp' ,'$TotalDppLain')
                                        ");

                if ($q3 == true) {
                    ob_start();
                    include "../View_DetailTransaksi.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                Tax Document berhasil diinput',
                        'html' => $html
                    );
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nomor commercial invoice sudah pernah diinput 1 !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nomor commercial invoice sudah pernah diinput 2 !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nomor seri faktur pajak sudah pernah terpakai !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nomor Faktur pajak tidak lengkap atau Faktur pajak sudah pernah digunakan  !',
    );
}


echo json_encode($response);
