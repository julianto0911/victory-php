<?php
session_start();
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


//defaulat
$IdPrelim1_Rev = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelim1Lama'])); //lama
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$IdTaskHdInduk = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHdInduk']));

//content
$FotoPrelim1New = mysqli_real_escape_string($koneksi, trim($_POST['a_FotoPrelim1New']));
$FileFotoPrelimNew = $_FILES['a_FotoPrelim1New']['name'];

//content
$IdPrelimTglLama = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPrelimTgl']));
$NmPenerimaLama = mysqli_real_escape_string($koneksi, trim($_POST['a_NmPenerima']));


if ($FileFotoPrelimNew != '') {
    //cek status
    $q00 = mysqli_query($koneksi, "SELECT
                                    StatusPrelim1
                                    FROM
                                    tr_prelim_1
                                    WHERE
                                    IdPrelim1 = '" . $IdPrelim1_Rev . "' AND
                                    IdProject = '" . $IdProject . "'
                                    ");

    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusPrelim1 = $data_q00['StatusPrelim1'];

    if ($StatusPrelim1 == 'x') {
        //cek apa sudah ada data
        $q11 = mysqli_query($koneksi, "SELECT
                                            IdPrelim1
                                        FROM
                                            tr_prelim_1
                                        WHERE
                                            IdPrelim1_Induk = '" . $IdPrelim1_Rev . "' AND
                                            StatusPrelim1 = 'n' AND
                                            IdProject = '" . $IdProject . "'
                                        ");
        $ada_q11 = mysqli_num_rows($q11);

        if ($ada_q11 <= 0) {
            //upload foto
            //MEMBUAT FOLDER
            if ((file_exists("../../../../../../UploadFile/Project/Preliminaries/NotaProyek/$IdProject")) && (is_dir("../../../../../../UploadFile/Project/Preliminaries/NotaProyek/$IdProject"))) {
                //folder sudah ada
                $BuatFolder = true;
            } else {
                $BuatFolder = mkdir("../../../../../../UploadFile/Project/Preliminaries/NotaProyek/$IdProject", 0777, true);
            }

            $uploadPath = "../../../../../../UploadFile/Project/Preliminaries/NotaProyek/$IdProject/";
            $RandomDate_doc = date('dmYHis');

            // File info 
            $fileName_1 = basename($_FILES["a_FotoPrelim1New"]["name"]);
            $fileName = $RandomDate_doc . '-' . $fileName_1;
            $imageUploadPath = $uploadPath . $fileName;
            $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);

            // Image temp source 
            $imageTemp = $_FILES["a_FotoPrelim1New"]["tmp_name"];

            //jika file pdf
            if ($fileType == 'pdf' or $fileType == 'PDF') {
                $UploadPdf = move_uploaded_file($imageTemp, $imageUploadPath);

                if ($UploadPdf) {
                    $lanjut = 'Lanjut';
                } else {
                    $FileHapus = $uploadPath . $fileName;
                    unlink($FileHapus);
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
                        unlink($FileHapus);

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transakai gagal, Silahkan ulangi kembali !',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Maaf, hanya JPG, JPEG, PNG, & GIF yang diperbolehkan. !',
                    );
                }
            }

            if ($lanjut == 'Lanjut') {
                $q1 = mysqli_query($koneksi, "INSERT INTO   
                                                tr_prelim_1
                                                (IdPrelimTgl, FotoPrelim1, StatusPrelim1, InputBy, InputDate, IdProject, NmPenerima, IdPrelim1_Induk)
                                                VALUES
                                                ('" . $IdPrelimTglLama . "', '" . $fileName . "', 'n', '" . $UserId . "', now(), '" . $IdProject . "', '" . $NmPenerimaLama . "', '" . $IdPrelim1_Rev . "')
                                                ");

                if ($q1) {
                    ob_start();
                    include "View_Revision.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    Data tanggal' . datetoindo($TglDoc_FormAdd) . ' berhasil disubmit. Saat ini transaksi sudah ada di PM',
                        'html' => $html
                    );
                } else {
                    $ggal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_prelim_1
                                                        WHERE
                                                            IdPrelimTgl = '" . $IdPrelimTglLama . "' and
                                                            FotoPrelim1 = '" . $fileName . "' and
                                                            StatusPrelim1 = 'n' and
                                                            IdProject = '" . $IdProject . "' and
                                                            NmPenerima = '" . $NmPenerimaLama . "' and
                                                            IdPrelim1_Induk = '" . $IdPrelim1_Rev . "' 
                                                    ");

                    $FileHapus = $uploadPath . $fileName;
                    unlink($FileHapus);

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Ganti foto bukti gagal, Silahkan ualngi kembali !',
                    );
                }
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi sudah memiliki bukti baru, silahkan refresh browser anda !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Bukti tidak dapat diganti karena status sudah berubah, Silahkan refresh browser anda !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi foto !',
    );
}

echo json_encode($response);
