<?php
session_start();

// Mengambil session login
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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


// Load file autoload.php
require '../../../../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

$FileDraft = $_FILES['FileDraft']['name'];
$IdProject_FormDraft_Cek = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormDraft']));

//untuk default
$IdProjectDefault = $IdProject_FormDraft_Cek;

if ($IdProject_FormDraft_Cek <= 9) {
    $IdProject_FormDraft = '000' . $IdProject_FormDraft_Cek;
} else if ($IdProject_FormDraft_Cek <= 99) {
    $IdProject_FormDraft = '00' . $IdProject_FormDraft_Cek;
} else if ($IdProject_FormDraft_Cek <= 999) {
    $IdProject_FormDraft = '0' . $IdProject_FormDraft_Cek;
} else {
    $IdProject_FormDraft = $IdProject_FormDraft_Cek;
}

if ($IdProject_FormDraft != '' and $FileDraft != 'undefined' and $FileDraft != '') {

    $pathTujuan_fotobarang = "PenampunganFile/";

    if (!is_file($pathTujuan_fotobarang . $FileDraft)) {

        $ext = pathinfo($_FILES['FileDraft']['name'], PATHINFO_EXTENSION);
        $tmp_file = $_FILES['FileDraft']['tmp_name'];

        if ($ext == "xlsx") {
            move_uploaded_file($tmp_file, $pathTujuan_fotobarang . $FileDraft);

            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            $spreadsheet = $reader->load($pathTujuan_fotobarang . $FileDraft);
            $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

            $numrow = 1;
            $Berhasil = 0;
            $Gagal = [];

            function urutanAbjad($huruf)
            {
                // ubah ke huruf besar
                $huruf = strtoupper($huruf);

                // ambil kode ASCII lalu dikurangi 64 (karena 'A' = 65)
                $posisi = 10 + ord($huruf) - 64;

                return $posisi;
            }

            foreach ($sheet as $row) {
                $NmEmployee = ucwords(strtolower($row['A']));
                $IdTypePengenal = $row['B'];
                $IdNumber = $row['C'];
                $NoKartuKeluarga = $row['D'];
                $IdCountry = $row['E'];
                $Gender = $row['F'];
                $BirthPlace = ucwords(strtolower($row['G']));
                $BirthDate = $row['H'];
                $AlamatKtp = ucwords(strtolower($row['I']));
                $KetEmployee = ucfirst(strtolower($row['J']));
                $StatusEmployee = $row['K'];

                $HurufPertama = strtoupper(substr($NmEmployee, 0, 1));
                $GabId = $HurufPertama . '.' . $IdProject_FormDraft;

                $query = mysqli_query($koneksi, "SELECT MAX(IdEmployee) as maxid FROM payroll_ms_employee WHERE IdEmployee LIKE '$GabId.%'");
                $result = mysqli_fetch_array($query);
                $maxid = $result['maxid'];
                $no_urut = substr($maxid, -4);
                $new_urut = ($no_urut == "") ? 1 : $no_urut + 1;
                $IdEmployee = "$GabId." . sprintf("%05s", $new_urut);

                $Npwp = $row['L'];
                $IdStatusPtkp = $row['M'];
                $IdSubjectPajak = $row['N'];

                $StartWork = $row['O'];
                $Recruitment = $row['P'];
                $IdDivision = $row['Q'];
                //$FingerCode = $row['R'];
                $EquipCode = $row['S'];
                $IdUserLevel = $row['T'];
                $IdJobdeskDiv = $row['U'];
                $IdDuty = $row['V'];
                $StatusKerja = $row['W'];

                $IdBankUmum = $row['X'];
                $NoRekening = number_format((float)$row['Y'], 0, '', '');
                $NmRekening = $row['Z'];
                $NmCabang = $row['AA'];
                $CatCabang = $row['AB'];
                $AsDefault = $row['AC'];

                $IdMsCuti = $row['AD'];

                //Fingger code
                $UrutanAbjad = urutanAbjad($HurufPertama);
                // pecah string berdasarkan titik
                $parts = explode(".", $IdEmployee);

                // ambil bagian ke-1 dan terakhir
                $depan = substr($parts[1], -3); // "0001"
                $belakang = substr($parts[2], -4); // "00002"

                // gabungkan
                $hasil = $depan . $belakang;
                $FingerCode = $UrutanAbjad . $hasil;


                if ($numrow > 2) {
                    if ($IdEmployee != '' and $IdProject_FormDraft_Cek != '' and $NmEmployee != '' and $IdTypePengenal != '' and $IdNumber != '' and $IdCountry != '' and $Gender != '' and $BirthPlace != '' and $BirthDate != '' and $AlamatKtp != '' and $StatusEmployee != ''  and $IdStatusPtkp != ''  and $IdSubjectPajak != '' and $StartWork != '' and $Recruitment != '' and $IdDivision != '' and $IdUserLevel != '' and $StatusKerja != '' and $IdBankUmum != '' and $NoRekening != '' and $NmRekening != '' and $AsDefault != '' and $IdMsCuti != '') {

                        mysqli_begin_transaction($koneksi);
                        try {
                            $ok1 = mysqli_query($koneksi, "INSERT INTO payroll_ms_employee (IdEmployee, IdProject, NmEmployee, IdTypePengenal, IdNumber, NoKartuKeluarga, IdCountry, Gender, BirthPlace, BirthDate, AlamatKtp, KetEmployee, StatusEmployee, StatusInputan, LastUpdateBy, LastUpdateDate, NamaFile)
                                                            VALUES ('$IdEmployee','$IdProject_FormDraft_Cek','$NmEmployee','$IdTypePengenal','$IdNumber','$NoKartuKeluarga','$IdCountry','$Gender','$BirthPlace','$BirthDate','$AlamatKtp','$KetEmployee','$StatusEmployee','a','$UserId',now(),'$FileDraft')");

                            $ok2 = mysqli_query($koneksi, "INSERT INTO payroll_ms_employee_tax (IdEmployee, Npwp, IdStatusPtkp, IdSubjectPajak, LastUpdateBy, LastUpdateDate, StatusInputan, NamaFile)
                                                            VALUES ('$IdEmployee','$Npwp','$IdStatusPtkp','$IdSubjectPajak','$UserId',now(),'a','$FileDraft')");

                            $ok3 = mysqli_query($koneksi, "INSERT INTO payroll_ms_employee_job (IdEmployee, StartWork, Recruitment, IdDivision,FingerCode, EquipCode, IdUserLevel, IdJobdeskDiv, IdDuty, StatusKerja, LastUpdateBy, LastUpdateDate, StatusInputan, NamaFile, IdMsCuti)
                                                            VALUES ('$IdEmployee','$StartWork','$Recruitment','$IdDivision','$FingerCode','$EquipCode','$IdUserLevel','$IdJobdeskDiv','$IdDuty','$StatusKerja','$UserId',now(),'a','$FileDraft','$IdMsCuti')");

                            $ok4 = mysqli_query($koneksi, "INSERT INTO payroll_ms_employee_bank (IdEmployee, IdBankUmum, NoRekening, NmRekening, NmCabang, CatCabang, AsDefault, StatusRekening, LastUpdateBy, LastUpdateDate, NamaFile, StatusInputan, IdProject)
                                                            VALUES ('$IdEmployee','$IdBankUmum','$NoRekening','$NmRekening','$NmCabang','$CatCabang','$AsDefault','y','$UserId',now(),'$FileDraft','a','$IdProject_FormDraft_Cek')");

                            if ($ok1 && $ok2 && $ok3 && $ok4) {
                                mysqli_commit($koneksi);
                                $Berhasil++;
                            } else {
                                mysqli_rollback($koneksi);
                                $Gagal[] = "Baris $numrow";
                            }
                        } catch (Exception $e) {
                            mysqli_rollback($koneksi);
                            $Gagal[] = "Baris $numrow";
                        }
                    }
                }


                $numrow++;
            }

            unlink($pathTujuan_fotobarang . $FileDraft);

            if ($Berhasil > 0) {
                ob_start();
                include "View_Draft.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = [
                    'status' => 'sukses',
                    'pesan' => "<i class='fa-solid fa-circle-check fa-beat-fade text-success'></i> Upload File $FileDraft berhasil. <br> Berhasil: $Berhasil. Gagal: " . count($Gagal),
                    'html' => $html
                ];
            } else {
                $response = [
                    'status' => 'gagal',
                    'pesan' => "<i class='icon fas fa-exclamation-triangle'></i> Semua data gagal diimport! Cek file excel."
                ];
            }
        } else {
            $response = [
                'status' => 'gagal',
                'pesan' => "<i class='icon fas fa-exclamation-triangle'></i> File harus excel .xlsx !"
            ];
        }
    } else {
        $response = [
            'status' => 'gagal',
            'pesan' => "<i class='icon fas fa-exclamation-triangle'></i> File sudah pernah diupload, ganti nama file !"
        ];
    }
} else {
    $response = [
        'status' => 'gagal',
        'pesan' => "<i class='icon fas fa-exclamation-triangle'></i> Silahkan isi file dulu !"
    ];
}

echo json_encode($response);
