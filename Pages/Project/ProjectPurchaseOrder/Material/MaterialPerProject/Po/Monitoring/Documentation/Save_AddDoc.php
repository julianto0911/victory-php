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

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/CompressImage.php');
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddDoc']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormAddDoc']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormAddDoc']));
$IdDiv_Pengirim = mysqli_real_escape_string($koneksi, trim($_POST['IdDivPengirim_FormAddDoc']));
$KetUpload = mysqli_real_escape_string($koneksi, trim($_POST['a_KetUpload']));

//content
$IdMsDoc_FormAddDoc = mysqli_real_escape_string($koneksi, trim($_POST['IdMsDoc_FormAddDoc']));
$Foto_FormAddDoc = $_FILES['Foto_FormAddDoc']['name'];

//setting
$FileLokasi = 'UploadFile/Project/Material/' . $IdProjectDefault;
$TypeTransaksi = substr($IdPoHd, 4, 3);

if ($IdMsDoc_FormAddDoc != 'null' and  $Foto_FormAddDoc != '') {
    //MEMBUAT FOLDER
    if ((file_exists("../../../../../../../../UploadFile/Project/Material/$IdProjectDefault")) && (is_dir("../../../../../../../../UploadFile/Project/Material/$IdProjectDefault"))) {
        //folder sudah ada
        $BuatFolder = true;
    } else {
        $BuatFolder = mkdir("../../../../../../../../UploadFile/Project/Material/$IdProjectDefault", 0777, true);
    }

    $uploadPath = "../../../../../../../../UploadFile/Project/Material/$IdProjectDefault/";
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transakai gagal, Silahkan ulangi kembali !',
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
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transakai gagal, Silahkan ulangi kembali !',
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
                                                (TypeTransaksi, NmFile, DocNumber, IdProject, IdMsDoc, FileLokasi, StatusTrUpload, UploadBy, UploadDate, KetUpload)
                                                VALUES
                                                ('" . $TypeTransaksi . "','" . $fileName . "','" . $IdPoHd . "','" . $IdProjectDefault . "','" . $IdMsDoc_FormAddDoc . "','" . $FileLokasi . "','a','" . $UserId . "',now(),'" . $KetUpload . "')
                                            ");

        if ($q1) {
            ob_start();
            include "../View_MonitoringMaterial.php";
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
                                                            DocNumber = '" . $IdPoHd . "' AND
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
