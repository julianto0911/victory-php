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


include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


$IdProject_viewAddGambar = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_viewAddGambar']));
$TglDoc_viewAddGambar = mysqli_real_escape_string($koneksi, trim($_POST['TglDoc_viewAddGambar']));
$NmPenerima = ucwords(mysqli_real_escape_string($koneksi, trim($_POST['NmPenerima'])));
$IdPrelimTgl = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimTgl_viewAddGambar']));

$a = ('detail_1=' . $IdProject_viewAddGambar . '&detail_2=' . $TglDoc_viewAddGambar . '&detail_3=' . $IdPrelimTgl);

if (isset($_POST) and $IdProject_viewAddGambar != '' and $TglDoc_viewAddGambar != '' and $NmPenerima != ''  and $IdPrelimTgl != '') {
    //cek status tr_prelim == a
    $q1 = mysqli_query($koneksi, "SELECT
                                            StatusTrPrelim
                                        FROM
                                            tr_prelim
                                        WHERE
                                            TglDoc = '" . $TglDoc_viewAddGambar . "' AND
                                            IdProject = '" . $IdProject_viewAddGambar . "'
                                        ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusTrPrelim = $data_q1['StatusTrPrelim'];

    //echo 'TglDoc_viewAddGambar = '.$TglDoc_viewAddGambar.'<br>';
    //echo 'IdProject_viewAddGambar = '.$IdProject_viewAddGambar.'<br>';
    //echo 'StatusTrPrelim = '.$StatusTrPrelim.'<br>';

    if ($StatusTrPrelim == 'a') {
        //create foelter
        if ((file_exists("../../../../../../UploadFile/Project/Preliminaries/NotaProyek/$IdProject_viewAddGambar")) && (is_dir("../../../../../../UploadFile/Project/Preliminaries/NotaProyek/$IdProject_viewAddGambar"))) {
            //folder sudah ada
            $BuatFolder = true;
        } else {
            $BuatFolder = mkdir("../../../../../../UploadFile/Project/Preliminaries/NotaProyek/$IdProject_viewAddGambar", 0777, true);
        }

        //upload foto
        $uploadPath = "../../../../../../UploadFile/Project/Preliminaries/NotaProyek/$IdProject_viewAddGambar/";

        $fileName_dba = $_FILES['FotoPrelim']['name'];
        $RandomDate_doc = date('dmYHis');
        $fileName = $RandomDate_doc . '-' . $fileName_dba;


        $imageUploadPath = $uploadPath . $fileName;
        $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);
        $imageTemp = $_FILES["FotoPrelim"]["tmp_name"];

        if ($fileType == 'pdf' or $fileType == 'PDF') {
            $UploadPdf = move_uploaded_file($imageTemp, $imageUploadPath);

            if ($UploadPdf) {
                $lanjut = 'Lanjut';
            } else {
                $lanjut = 'No pdf';
            }
        } else {
            $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'JPG', 'PNG', 'JPEG', 'GIF');
            if (in_array($fileType, $allowTypes)) {

                // Ukuran Kompresi 75 (bisa diganti dengan yang lain)
                $compressedImage = compressImage($imageTemp, $imageUploadPath, 25);

                if ($compressedImage) {
                    $lanjut = 'Lanjut';
                } else {
                    $lanjut = 'No img';
                }
            } else {
                $lanjut = 'beda type image';
            }
        }

        //upload oke
        if ($lanjut == 'Lanjut') {
            //insert database tr_prelim_1
            $q2 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_prelim_1
                                                        (IdPrelimTgl, FotoPrelim1, StatusPrelim1, InputBy, InputDate, IdProject, NmPenerima)
                                                        VALUES
                                                        ('" . $IdPrelimTgl . "','" . $fileName . "','a','" . $UserId . "',now(),'" . $IdProject_viewAddGambar . "','" . $NmPenerima . "')                       
                                                    ");
            if ($q2) {
                $_SESSION['success'] = 'Penambahan document berhasil, Foto/doc yang terakhir anda tambahkan ada di paling atas ..';
                header("Location: ../../../../../../media?page=c234&$a");
            } else {
                $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_prelim_1
                                                                WHERE
                                                                    IdPrelimTgl = '" . $IdPrelimTgl . "' AND
                                                                    FotoPrelim1 = '" . $fileName . "' AND
                                                                    StatusPrelim1 = 'a' AND
                                                                    InputBy = '" . $UserId . "' AND
                                                                    IdProject = '" . $IdProject_viewAddGambar . "' AND
                                                                    NmPenerima = '" . $NmPenerima . "' 
                                                                ");

                unlink($imageUploadPath);
                $_SESSION['error'] = 'Penambahan foto gagal, Silahkan ulangi kembali ..';
                header("Location: ../../../../../../media?page=c234&$a");
            }
        } else {
            unlink($imageUploadPath);
            $_SESSION['error'] = 'Penambahan foto gagal, Silahkan ulangi kembali ..';
            header("Location: ../../../../../../media?page=c234&$a");
        }
    } else {
        $_SESSION['error'] = 'Penambahan document gagal karena status sudah berubah ..';
        header("Location: ../../../../../../media?page=c234&$a");
    }
} else {
    $_SESSION['error'] = 'Data tidak boleh kosong ..';
    header("Location: ../../../../../../media?page=c234&$a");
}
