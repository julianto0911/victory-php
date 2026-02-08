<?php
date_default_timezone_set('Asia/Jakarta');

include '../../../../Connection/DbaConnection.php';
include('../../../../Function/CompressImage.php');
include '../../../../Function/Enkripsi/function.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $nomorKtp = $_POST['nomorKtp'] ?? '';
    $selectedPengenal = $_POST['selectedPengenal'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $AlamatKtp = $_POST['AlamatKtp'] ?? '';
    $BirthPlace = $_POST['BirthPlace'] ?? '';
    $BirthDate = $_POST['BirthDate'] ?? '';
    $selectedGender = $_POST['selectedGender'] ?? '';
    $nomorKK = $_POST['nomorKK'] ?? '';
    $selectedCountry = $_POST['selectedCountry'] ?? '';
    $selectedPtkp = $_POST['selectedPtkp'] ?? '';
    $NoContact = $_POST['NoContact'] ?? '';
    $EmpEmail = $_POST['EmpEmail'] ?? '';
    $selectedBank = $_POST['selectedBank'] ?? '';
    $NoRekening = $_POST['NoRekening'] ?? '';
    $IdProjectDefault = $_POST['IdProjectDefault'] ?? 0;
    $nomorNpwp = $_POST['nomorNpwp'] ?? '';
    $selectedDuty = $_POST['selectedDuty'] ?? '';

    // Upload file
    $ktpUpload = $_FILES['ktpUpload'] ?? null;
    $kkUpload = $_FILES['kkUpload'] ?? null;
    $pasfotoUpload = $_FILES['pasfotoUpload'] ?? null;
    $fulfotoUpload = $_FILES['fulfotoUpload'] ?? null;
    $npwpUpload = $_FILES['npwpUpload'] ?? null;
    $ijazahUpload = $_FILES['ijazahUpload'] ?? null;
    $skckUpload = $_FILES['skckUpload'] ?? null;



    //folder sudah ada
    if ((file_exists("../../../../UploadFile/Payroll/EmployeeData")) && (is_dir("../../../../UploadFile/Payroll/EmployeeData"))) {
        $BuatFolder = true;
    } else {
        $BuatFolder = mkdir("../../../../UploadFile/Payroll/EmployeeData", 0777, true);
    }

    $uploadPath = "../../../../UploadFile/Payroll/EmployeeData/";
    $RandomDate_doc = date('dmYHis');


    //=====> upload KTP
    $fileNameKtp_1 = basename($_FILES["ktpUpload"]["name"]);
    $fileNameKtp = $RandomDate_doc . '-' . $fileNameKtp_1;
    $imageUploadPathKtp = $uploadPath . $fileNameKtp;
    $imageTempKtp = $_FILES["ktpUpload"]["tmp_name"];
    $compressedImageKtp = compressImage($imageTempKtp, $imageUploadPathKtp, 25);
    $IdMsDocKtp = 30;


    //=====> upload KK
    $fileNameKk_1 = basename($_FILES["kkUpload"]["name"]);
    $fileNameKk = $RandomDate_doc . '-' . $fileNameKk_1;
    $imageUploadPathKk = $uploadPath . $fileNameKk;
    $imageTempKk = $_FILES["kkUpload"]["tmp_name"];
    $compressedImageKk = compressImage($imageTempKk, $imageUploadPathKk, 25);
    $IdMsDocKK = 31;


    //=====> upload Pas Foto
    $fileNamePas_1 = basename($_FILES["pasfotoUpload"]["name"]);
    $fileNamePas = $RandomDate_doc . '-' . $fileNamePas_1;
    $imageUploadPathPas = $uploadPath . $fileNamePas;
    $imageTempPas = $_FILES["pasfotoUpload"]["tmp_name"];
    $compressedImagePas = compressImage($imageTempPas, $imageUploadPathPas, 25);
    $IdMsDocPas = 29;

    //=====> upload Full Foto
    $fileNameFul_1 = basename($_FILES["fulfotoUpload"]["name"]);
    $fileNameFul = $RandomDate_doc . '-' . $fileNameFul_1;
    $imageUploadPathFul = $uploadPath . $fileNameFul;
    $imageTempFul = $_FILES["fulfotoUpload"]["tmp_name"];
    $compressedImageFul = compressImage($imageTempFul, $imageUploadPathFul, 25);
    $IdMsDocFullBody = 42;

    //=====> upload Foto NPWP
    $fileNameNpwp_1 = basename($_FILES["npwpUpload"]["name"]);
    $fileNameNpwp = $RandomDate_doc . '-' . $fileNameNpwp_1;
    $imageUploadPathNpwp = $uploadPath . $fileNameNpwp;
    $imageTempNpwp = $_FILES["npwpUpload"]["tmp_name"];
    $compressedImageFul = compressImage($imageTempNpwp, $imageUploadPathNpwp, 25);
    $IdMsDocNpwp = 36;

    //=====> upload Foto IJAZAH
    $fileNameIjazah_1 = basename($_FILES["ijazahUpload"]["name"]);
    $fileNameIjazah = $RandomDate_doc . '-' . $fileNameIjazah_1;
    $imageUploadPathIjazah = $uploadPath . $fileNameIjazah;
    $imageTempIjazah = $_FILES["ijazahUpload"]["tmp_name"];
    $compressedImageIjazah = compressImage($imageTempIjazah, $imageUploadPathIjazah, 25);
    $IdMsDocIjazah = 43;

    //=====> upload Foto SKCK
    $fileNameSkck_1 = basename($_FILES["skckUpload"]["name"]);
    $fileNameSkck = $RandomDate_doc . '-' . $fileNameSkck_1;
    $imageUploadPathSkck = $uploadPath . $fileNameSkck;
    $imageTempSkck = $_FILES["skckUpload"]["tmp_name"];
    $compressedImageSkck = compressImage($imageTempSkck, $imageUploadPathSkck, 25);
    $IdMsDocSkck = 44;


    //====> tandatangan
    $dataURL = $_POST['signature_image'];
    // Ekstrak base64 image
    $parts = explode(',', $dataURL);
    $image_base64 = base64_decode(end($parts));

    // Tentukan lokasi penyimpanan dan nama file
    $fileNameTtd = 'signature_' . time() . '.png';
    $filenameSign = $uploadPath . $fileNameTtd;

    // Simpan file sign
    file_put_contents($filenameSign, $image_base64);
    $IdMsDocSign = 45;

    //=====> Nomor Draft unik
    function generateRandomString($length = 5)
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }

        return $randomString;
    }
    $kodeUnik = generateRandomString(5); // misal 12 karakter
    $IdProjectDraft = str_pad($IdProjectDefault, 2, '0', STR_PAD_LEFT);
    $IdDraft = 'DR-' . $IdProjectDraft . '-' . $kodeUnik;

    //======> cek ktp double
    $q2 = mysqli_query($koneksi, "SELECT
                                    IdEmployee
                                FROM
                                    payroll_ms_employee
                                WHERE
                                    IdNumber = '$nomorKtp'
                                ");
    $ada_q2 = mysqli_num_rows($q2);

    if ($ada_q2 <= 0) {
        //cek nnomor kk
        $q3 = mysqli_query($koneksi, "SELECT
                                        IdEmployee
                                    FROM
                                        payroll_ms_employee
                                    WHERE
                                        NoKartuKeluarga = '$nomorKK'
                                    ");

        $ada_q3 = mysqli_num_rows($q3);

        if ($ada_q3 <= 0) {
            //cek nomor rekening
            $q4 = mysqli_query($koneksi, "SELECT
                                            IdEmpBank
                                        FROM
                                            payroll_ms_employee_bank
                                        WHERE
                                            NoRekening = '$NoRekening'
                                        ");

            $ada_q4 = mysqli_num_rows($q4);

            if ($ada_q4 <= 0) {

                mysqli_begin_transaction($koneksi);

                try {
                    $sql1 = "INSERT INTO
                                        payroll_ms_employee
                                        (IdEmployee, IdProject, NmEmployee, IdTypePengenal, IdNumber, NoKartuKeluarga, IdCountry, Gender, BirthPlace, BirthDate, AlamatKtp, StatusEmployee, StatusInputan, LastUpdateBy, LastUpdateDate, DraftId)
                                    VALUES
                                        ('$IdDraft', '$IdProjectDefault', '$nama', '$selectedPengenal', '$nomorKtp', '$nomorKK', '$selectedCountry', '$selectedGender', '$BirthPlace', '$BirthDate', '$AlamatKtp', 'P', 'd', 'guest', now(), '$IdDraft')
                            ";
                        if (!mysqli_query($koneksi, $sql1)) {
                            throw new Exception("Gagal insert payroll_ms_employee: " . mysqli_error($koneksi));
                        }

                    $sql2 = "INSERT INTO
                                    payroll_ms_employee_contact
                                    (IdEmployee, NmConcactTipe, NoContact, AsDefaultContact, StatusContact, LastupdateBy, LastupdateDate, EmpEmail)
                                VALUES
                                    ('$IdDraft', 'Phone', '$NoContact', 'y', 'y', 'guest', now(), '$EmpEmail')
                            ";
                        if (!mysqli_query($koneksi, $sql2)) {
                            throw new Exception("Gagal insert payroll_ms_employee_contact: " . mysqli_error($koneksi));
                        }

                    $sql3 = "INSERT INTO
                                payroll_ms_employee_tax
                                (IdEmployee, IdStatusPtkp, IdSubjectPajak, LastUpdateBy, LastUpdateDate, StatusInputan, Npwp)
                            VALUES
                                ('$IdDraft', '$selectedPtkp', '2', 'guest', now(), 'b', '$nomorNpwp')
                            ";
                        if (!mysqli_query($koneksi, $sql3)) {
                            throw new Exception("Gagal insert payroll_ms_employee_tax: " . mysqli_error($koneksi));
                        }

                    if($selectedBank){
                        $sql4 = "INSERT INTO
                                     payroll_ms_employee_bank
                                        (IdEmployee, IdBankUmum, NoRekening, NmRekening, AsDefault, StatusRekening, LastUpdateBy, LastUpdateDate, StatusInputan, IdProject)
                                            VALUES
                                                ('$IdDraft', '$selectedBank', '$NoRekening', '$nama','y' ,'y', 'guest', now(), 'b', '$IdProjectDefault')
                                    ";
                        if (!mysqli_query($koneksi, $sql4)) {
                            throw new Exception("Gagal insert payroll_ms_employee_bank: " . mysqli_error($koneksi));
                        }
                    }

                    $sql12 = "INSERT INTO
                                    payroll_ms_employee_job
                                    (IdEmployee, Recruitment, IdDuty, StatusKerja, LastUpdateBy, LastUpdateDate, StatusInputan)
                                VALUES
                                    ('$IdDraft', 'L', '$selectedDuty', 'K', 'guest', now(), 'b')
                                ";
                        if (!mysqli_query($koneksi, $sql12)) {
                            throw new Exception("Gagal insert payroll_ms_employee_job: " . mysqli_error($koneksi));
                        }


                    //foto ktp
                    $sql5 = "INSERT INTO
                                tr_transaksi_upload
                                (TypeTransaksi, NmFile, DocNumber, IdProject, IdMsDoc, FileLokasi, StatusTrUpload, UploadBy, UploadDate, KetUpload)
                            VALUES
                                ('EMP', '$fileNameKtp', '$IdDraft', '$IdProjectDefault','$IdMsDocKtp' ,'UploadFile/Payroll/EmployeeData/','a' , 'guest', now(), '$IdDraft')
                            ";
                        if (!mysqli_query($koneksi, $sql5)) {
                            throw new Exception("Gagal insert tr_transaksi_upload: " . mysqli_error($koneksi));
                        }

                    //KK foto
                    $sql6 = "INSERT INTO
                                tr_transaksi_upload
                                (TypeTransaksi, NmFile, DocNumber, IdProject, IdMsDoc, FileLokasi, StatusTrUpload, UploadBy, UploadDate, KetUpload)
                            VALUES
                                ('EMP', '$fileNameKk', '$IdDraft', '$IdProjectDefault','$IdMsDocKK' ,'UploadFile/Payroll/EmployeeData/','a' , 'guest', now(), '$IdDraft')
                            ";
                        if (!mysqli_query($koneksi, $sql6)) {
                            throw new Exception("Gagal insert tr_transaksi_upload: " . mysqli_error($koneksi));
                        }

                    //pas  foto
                    $sql7 = "INSERT INTO
                                tr_transaksi_upload
                                (TypeTransaksi, NmFile, DocNumber, IdProject, IdMsDoc, FileLokasi, StatusTrUpload, UploadBy, UploadDate, KetUpload)
                            VALUES
                                ('EMP', '$fileNamePas', '$IdDraft', '$IdProjectDefault','$IdMsDocPas' ,'UploadFile/Payroll/EmployeeData/','a' , 'guest', now(), '$IdDraft')
                            ";
                        if (!mysqli_query($koneksi, $sql7)) {
                            throw new Exception("Gagal insert tr_transaksi_upload: " . mysqli_error($koneksi));
                        }

                    //full body foto
                    $sql8 = "INSERT INTO
                        tr_transaksi_upload
                        (TypeTransaksi, NmFile, DocNumber, IdProject, IdMsDoc, FileLokasi, StatusTrUpload, UploadBy, UploadDate, KetUpload)
                    VALUES
                        ('EMP', '$fileNameFul', '$IdDraft', '$IdProjectDefault','$IdMsDocFullBody' ,'UploadFile/Payroll/EmployeeData/','a' , 'guest', now(), '$IdDraft')
                    ";
                    if (!mysqli_query($koneksi, $sql8)) {
                        throw new Exception("Gagal insert tr_transaksi_upload: " . mysqli_error($koneksi));
                    }


                    //NPWP foto
                    if ($npwpUpload) {
                        $sql9 = "INSERT INTO
                        tr_transaksi_upload
                        (TypeTransaksi, NmFile, DocNumber, IdProject, IdMsDoc, FileLokasi, StatusTrUpload, UploadBy, UploadDate, KetUpload)
                    VALUES
                        ('EMP', '$fileNameNpwp', '$IdDraft', '$IdProjectDefault','$IdMsDocNpwp' ,'UploadFile/Payroll/EmployeeData/','a' , 'guest', now(), '$IdDraft')
                    ";
                        if (!mysqli_query($koneksi, $sql9)) {
                            throw new Exception("Gagal insert tr_transaksi_upload: " . mysqli_error($koneksi));
                        }
                    }


                    //Ijazash foto
                    if ($ijazahUpload) {
                        $sql10 = "INSERT INTO
                                        tr_transaksi_upload
                                        (TypeTransaksi, NmFile, DocNumber, IdProject, IdMsDoc, FileLokasi, StatusTrUpload, UploadBy, UploadDate, KetUpload)
                                    VALUES
                                        ('EMP', '$fileNameIjazah', '$IdDraft', '$IdProjectDefault','$IdMsDocIjazah' ,'UploadFile/Payroll/EmployeeData/','a' , 'guest', now(), '$IdDraft')
                                    ";
                        if (!mysqli_query($koneksi, $sql10)) {
                            throw new Exception("Gagal insert tr_transaksi_upload: " . mysqli_error($koneksi));
                        }
                    }


                    //Skck foto
                    if ($skckUpload) {
                        $sql11 = "INSERT INTO
                                        tr_transaksi_upload
                                        (TypeTransaksi, NmFile, DocNumber, IdProject, IdMsDoc, FileLokasi, StatusTrUpload, UploadBy, UploadDate, KetUpload)
                                    VALUES
                                        ('EMP', '$fileNameSkck', '$IdDraft', '$IdProjectDefault','$IdMsDocSkck' ,'UploadFile/Payroll/EmployeeData/','a' , 'guest', now(), '$IdDraft')
                                    ";
                        if (!mysqli_query($koneksi, $sql11)) {
                            throw new Exception("Gagal insert tr_transaksi_upload: " . mysqli_error($koneksi));
                        }
                    }

                    //tandatangan
                    $sql12 = "INSERT INTO
                                    tr_transaksi_upload
                                    (TypeTransaksi, NmFile, DocNumber, IdProject, IdMsDoc, FileLokasi, StatusTrUpload, UploadBy, UploadDate, KetUpload)
                                VALUES
                                    ('EMP', '$fileNameTtd', '$IdDraft', '$IdProjectDefault','$IdMsDocSign' ,'UploadFile/Payroll/EmployeeData/','a' , 'guest', now(), '$IdDraft')
                                ";
                    if (!mysqli_query($koneksi, $sql12)) {
                        throw new Exception("Gagal insert tr_transaksi_upload: " . mysqli_error($koneksi));
                    }


                    // Semua berhasil, commit transaksi
                    mysqli_commit($koneksi);

                    // Arahkan ke halaman aaaa.php
                    $link = ('detail_1=' . $IdDraft . '&detail_2=' . $IdProjectDefault . '&detail_3=1');
                    header("Location: sukses?$link");
                    exit;
                } catch (Exception $e) {
                    // Jika ada error, rollback dan tampilkan pesan
                    mysqli_rollback($koneksi);
                    echo "Terjadi kesalahan: " . $e->getMessage();
                    exit;
                }
            } else {
                //NO NOREK
                $link = ('detail_1=' . $IdDraft . '&detail_2=' . $IdProjectDefault . '&detail_3=5');
                header("Location: sukses?$link");
            }
        } else {
            //NO KK DOUBLE
            $link = ('detail_1=' . $IdDraft . '&detail_2=' . $IdProjectDefault . '&detail_3=4');
            header("Location: sukses?$link");
        }
    } else {
        //NO KTP DOUBLE
        $link = ('detail_1=' . $IdDraft . '&detail_2=' . $IdProjectDefault . '&detail_3=2');
        header("Location: sukses?$link");
    }
} else {
    $link = ('detail_1=' . $IdDraft . '&detail_2=' . $IdProjectDefault . '&detail_3=3');
    header("Location: sukses?$link");
}
