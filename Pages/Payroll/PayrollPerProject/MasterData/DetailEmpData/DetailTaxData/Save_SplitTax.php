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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['a_IdEmp']));
$NmEmployee = mysqli_real_escape_string($koneksi, trim($_POST['a_NmTax']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$TabWindow = 3;
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['a_NmProject']));



//kontent
$NmEmpDummy = mysqli_real_escape_string($koneksi, trim($_POST['a_NmEmpDummy']));
$IdNumber = mysqli_real_escape_string($koneksi, trim($_POST['a_IdNumber']));
$IdStatusPtkp = mysqli_real_escape_string($koneksi, trim($_POST['a_IdStatusPtkp']));
$RasioDummy = mysqli_real_escape_string($koneksi, trim($_POST['a_RasioDummy']));

$IdBankUmum = mysqli_real_escape_string($koneksi, trim($_POST['a_IdBankUmum']));
$NoKartuKeluarga = mysqli_real_escape_string($koneksi, trim($_POST['a_NoKartuKeluarga']));
$NoRekening = mysqli_real_escape_string($koneksi, trim($_POST['a_NoRekening']));
$NmRekening = mysqli_real_escape_string($koneksi, trim($_POST['a_NmRekening']));
$KetEmpDt = mysqli_real_escape_string($koneksi, trim($_POST['a_KetEmpDt']));

$FotoKtp = $_FILES['a_ktpUpload']['name'];

if ($NmEmpDummy && $IdNumber && $NoKartuKeluarga && $IdStatusPtkp && $FotoKtp != '' && $RasioDummy > 0) {
    //cek split sudah harus ada yang default
    $q0 = mysqli_query($koneksi, "SELECT
                                        IdMsEmpDt
                                    FROM
                                        payroll_ms_employee_dt
                                    WHERE
                                        IdEmployee = '$IdEmployee' AND
                                        StatusEmpDt = 'Y' AND
                                        Utama = 'Y'
                                ");
    $JumlahDataUtama = mysqli_num_rows($q0);

    if ($JumlahDataUtama == 1) {
        //cek nik & NoKartuKeluarga harus 16 digit
        if (ctype_digit($IdNumber) && strlen($IdNumber) == 16) {
            if (ctype_digit($NoKartuKeluarga) && strlen($NoKartuKeluarga) == 16) {

                //=====> CEK RASIO
                $q3 = mysqli_query($koneksi, "SELECT
                                                sum(RasioDummy) AS TotalRasioDummy
                                            FROM
                                                payroll_ms_employee_dt
                                            WHERE
                                                IdEmployee = '$IdEmployee' and
                                                StatusEmpDt = 'Y'
                                        ");
                $data_q3 = mysqli_fetch_assoc($q3);
                $TotalRasioDummy = $data_q3['TotalRasioDummy'];

                $TotalRasioSdImput = $TotalRasioDummy + $RasioDummy;

                if ($TotalRasioSdImput <= 100) {
                    //=====> CEK NIK
                    $q1 = "
                                SELECT 'exists' FROM payroll_ms_employee WHERE IdNumber = '$IdNumber' AND StatusEmployee = 'A'
                                UNION
                                SELECT 'exists' FROM payroll_ms_employee_dt WHERE IdNumber = '$IdNumber' AND StatusEmpDt = 'Y'
                            ";
                    $data_q1 = mysqli_query($koneksi, $q1);
                    $nikTerpakai = mysqli_num_rows($data_q1) > 0;

                    //=====> CEK KK

                    if (!$nikTerpakai) {

                        $uploadPath = "../../../../../../UploadFile/Payroll/EmployeeDataDummy/";
                        $RandomDate_doc = date('dmYHis');

                        // File info 
                        $fileName_1 = basename($_FILES["a_ktpUpload"]["name"]);
                        $fileName = $RandomDate_doc . '-' . $fileName_1;
                        $imageUploadPath = $uploadPath . $fileName;
                        $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);

                        //Image temp source 
                        $imageTemp = $_FILES["a_ktpUpload"]["tmp_name"];

                        $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'JEPG', 'JPG', 'GIF', 'PNG');
                        if (in_array($fileType, $allowTypes)) {

                            // Ukuran Kompresi 75 (bisa diganti dengan yang lain)
                            $compressedImage = compressImage($imageTemp, $imageUploadPath, 25);

                            if ($compressedImage) {
                                $lanjut = 'Lanjut';
                            } else {
                                $FileHapus = $uploadPath . $fileName;
                                unlink($fileName);
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transakai gagal, Silahkan ulangi kembali 2!',
                                );
                            }
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Maaf, hanya JPG, JPEG, PNG, GIF yang diperbolehkan. !',
                            );
                        }

                        if ($lanjut == 'Lanjut') {
                            try {
                                $q2 = mysqli_query($koneksi, "INSERT INTO
                                                        payroll_ms_employee_dt
                                                        (IdEmployee, NmEmpDummy, IdNumber, NoKartuKeluarga, IdStatusPtkp, KetEmpDt, StatusEmpDt, IdBankUmum, NoRekening, NmRekening, LastUpdateBy, LastUpdateDate, FotoKtp, RasioDummy, Utama)
                                                        VALUES
                                                        ('$IdEmployee', '$NmEmpDummy', '$IdNumber', '$NoKartuKeluarga', '$IdStatusPtkp', '$KetEmpDt', 'Y', '$IdBankUmum', '$NoRekening', '$NmRekening', '$UserId', now(), '$fileName', '$RasioDummy', 'N')
                                                ");
                                if ($q2) {
                                    mysqli_commit($koneksi);

                                    ob_start();
                                    include "../View_DetailEmp.php";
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
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Upload Ktp Gagal',
                            );
                        }
                    } else {
                        // NIK sudah terpakai
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> NIK yang Anda input sudah terpakai',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Total rasio dummy aktive tidka boleh lebih besar dari 100%',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> KK harus berupa angka dan 16 digit',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nik harus berupa angka dan 16 digit',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Anda harus memiliki 1 data utama sebelum menyimpan data dummy',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
