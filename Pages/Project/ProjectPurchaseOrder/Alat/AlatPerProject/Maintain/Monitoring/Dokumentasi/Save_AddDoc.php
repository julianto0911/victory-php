<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/NotifTelegramVuk.php');
include('../../../../../../../../Function/CompressImage.php');
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');



//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddDoc']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormAddDoc']));

//echo 'IdProjectDefault = ' . $IdProjectDefault;

//content
$IdMsDoc_FormAddDoc = mysqli_real_escape_string($koneksi, trim($_POST['IdMsDoc_FormAddDoc']));
$Foto_FormAddDoc = $_FILES['Foto_FormAddDoc']['name'];

//setting
$FileLokasi = 'UploadFile/Project/Alat/' . $IdProjectDefault;
$TypeTransaksi = substr($IdSpkAlatbeliHd, 4, 3);

//echo 'IdMsDoc_FormAddDoc = ' . $IdMsDoc_FormAddDoc;


if ($IdMsDoc_FormAddDoc != 'null' and  $Foto_FormAddDoc != '') {
    //MEMBUAT FOLDER
    if ((file_exists("../../../../../../../../UploadFile/Project/Alat/$IdProjectDefault")) && (is_dir("../../../../../../../../UploadFile/Project/Alat/$IdProjectDefault"))) {
        //folder sudah ada
        $BuatFolder = true;
    } else {
        $BuatFolder = mkdir("../../../../../../../../UploadFile/Project/Alat/$IdProjectDefault", 0777, true);
    }

    $uploadPath = "../../../../../../../../UploadFile/Project/Alat/$IdProjectDefault/";
    $RandomDate_doc = date('dmYHis');

    // File info 
    $fileName_1 = basename($_FILES["Foto_FormAddDoc"]["name"]);
    $fileName = $RandomDate_doc . '-' . $fileName_1;
    $imageUploadPath = $uploadPath . $fileName;
    $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);

    //Image temp source 
    $imageTemp = $_FILES["Foto_FormAddDoc"]["tmp_name"];


    //jika file pdf
    if ($fileType == 'pdf' or $fileType == 'PDF') {
        $UploadPdf = move_uploaded_file($imageTemp, $uploadPath . $fileName);

        if ($UploadPdf) {
            $lanjut = 'Lanjut';
        } else {
            $FileHapus = $uploadPath . $fileName;
            unlink($fileName);
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transakai gagal, Silahkan ulangi kembali 1!',
            );
        }
    } else {
        // Tipe format yang diperbolehkan 
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'JPG', 'PNG', 'JPEG', 'GIF');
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Maaf, hanya JPG, JPEG, PNG, GIF & PDF yang diperbolehkan. !',
            );
        }
    }

    //Lanjut
    if ($lanjut == 'Lanjut') {
        //insert databse
        $q1 = mysqli_query($koneksi, "INSERT INTO 
                                                tr_transaksi_upload
                                                (TypeTransaksi, NmFile, DocNumber, IdProject, IdMsDoc, FileLokasi, StatusTrUpload, UploadBy, UploadDate)
                                                VALUES
                                                ('" . $TypeTransaksi . "','" . $fileName . "','" . $IdSpkAlatbeliHd . "','" . $IdProjectDefault . "','" . $IdMsDoc_FormAddDoc . "','" . $FileLokasi . "','a','" . $UserId . "',now())
                                            ");

        if ($q1) {
            ob_start();
            include "../View_MonitoringMaintain.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            Document berhasil diupload',
                'html' => $html
            );
        } else {
            $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_transaksi_upload
                                                        WHERE
                                                            TypeTransaksi = '" . $TypeTransaksi . "' AND
                                                            StatusTrUpload = 'a'  AND
                                                            NmFile = '" . $fileName . "' AND
                                                            DocNumber = '" . $IdSpkAlatbeliHd . "' AND
                                                            IdProject = '" . $IdProjectDefault . "' AND
                                                            UploadBy = '" . $UserId . "' AND
                                                            IdMsDoc = '" . $IdMsDoc_FormAddDoc . "'
                                                    ");
            $FileHapus = $uploadPath . $fileName;
            unlink($fileName);

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
            );
        }
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
    );
}

echo json_encode($response);
