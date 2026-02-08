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
include('../../../../../../../../Function/CompressImage.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHd']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdPoHd']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['a_AsalTransaksi']));

//content
$NoSuratJalan = mysqli_real_escape_string($koneksi, trim($_POST['a_NoSuratJalan']));
$TglSuratJalan = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['a_TglSuratJalan'])));
$IdGrHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdGrHd']));
$IdProjectGr = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectGr']));

//fptp
$FotoSj = $_FILES['a_FotoSj']['name'];

//user
$InputBy = mysqli_real_escape_string($koneksi, trim($_POST['a_InputBy']));
$PostingBy = mysqli_real_escape_string($koneksi, trim($_POST['a_PostingBy']));
$AlasanVoid = 'Ada kesalahan input surat jalan';
$KpiScore = mysqli_real_escape_string($koneksi, trim($_POST['a_KpiScore']));

//Logistik
$ShipTo = mysqli_real_escape_string($koneksi, trim($_POST['a_ShipTo']));




if ($NoSuratJalan != '' and $TglSuratJalan != '--') {
    //cek status
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusGrHd
                                    FROM
                                        tr_gr_hd
                                    WHERE
                                        tr_gr_hd.IdGrHd  = '$IdGrHd'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusGrHd = $data_q1['StatusGrHd'];



    if ($StatusGrHd == 'b') {
        if ($FotoSj == '') {
            $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_gr_hd
                                        SET
                                            TglSuratJalan = '$TglSuratJalan',
                                            NoSuratJalan = '$NoSuratJalan'
                                        WHERE
                                            IdGrHd  = '$IdGrHd' AND
                                            StatusGrHd = 'b'
                                    ");

            $q3 = mysqli_query($koneksi, "INSERT INTO
                                            tr_void
                                            (VoidBy, VoidDate, KetVoid, TypeTransaksi, NoTransaksi, EffectOfDatabase)
                                            VALUES
                                            ('$InputBy', now(), '$AlasanVoid', 'GRN', '$IdGrHd', '$KpiScore')
                                        ");

            $q4 = mysqli_query($koneksi, "INSERT INTO
                                            tr_void
                                            (VoidBy, VoidDate, KetVoid, TypeTransaksi, NoTransaksi, EffectOfDatabase)
                                            VALUES
                                            ('$PostingBy', now(), '$AlasanVoid', 'GRN', '$IdGrHd', '$KpiScore')
                                            ");

            if ($q2 == true and $q3 == true and $q4 == true) {
                ob_start();
                include "../View_MonitoringMaterial.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            Proses Revisi surat jalan untuk penerimaan no ' . $IdGrHd . ' berhasil',
                    'html' => $html
                );
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> transaksi gagal, Silahkan ulangi kembali 1 !',
                );
            }
        } else {
            //MEMBUAT FOLDER
            if ((file_exists("../../../../../../../../UploadFile/Logistik/PenerimaanMaterial/Document/$ShipTo")) && (is_dir("../../../../../../../../UploadFile/Logistik/PenerimaanMaterial/Document/$ShipTo"))) {
                $BuatFolder = true;
            } else {
                $BuatFolder = mkdir("../../../../../../../../UploadFile/Logistik/PenerimaanMaterial/Document/$ShipTo", 0777, true);
            }

            $uploadPath = "../../../../../../../../UploadFile/Logistik/PenerimaanMaterial/Document/$ShipTo/";
            $RandomDate_doc = date('dmYHis');

            // File info 
            $fileName_1 = basename($_FILES["a_FotoSj"]["name"]);
            $fileName = $RandomDate_doc . '-' . $fileName_1;
            $imageUploadPath = $uploadPath . $fileName;
            $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);

            // Image temp source 
            $imageTemp = $_FILES["a_FotoSj"]["tmp_name"];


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
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_gr_hd
                                                SET
                                                    TglSuratJalan = '$TglSuratJalan',
                                                    NoSuratJalan = '$NoSuratJalan',
                                                    Doc1 = '$fileName'
                                                WHERE
                                                    IdGrHd  = '$IdGrHd' AND
                                                    StatusGrHd = 'b'
                                            ");

                $q3 = mysqli_query($koneksi, "INSERT INTO
                                            tr_void
                                            (VoidBy, VoidDate, KetVoid, TypeTransaksi, NoTransaksi, EffectOfDatabase)
                                            VALUES
                                            ('$InputBy', now(), '$AlasanVoid', 'GRN', '$IdGrHd', '$KpiScore')
                                        ");

                $q4 = mysqli_query($koneksi, "INSERT INTO
                                            tr_void
                                            (VoidBy, VoidDate, KetVoid, TypeTransaksi, NoTransaksi, EffectOfDatabase)
                                            VALUES
                                            ('$PostingBy', now(), '$AlasanVoid', 'GRN', '$IdGrHd', '$KpiScore')
                                            ");

                if ($q2 == true and $q3 == true and $q4 == true) {
                    ob_start();
                    include "../View_MonitoringMaterial.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                            Proses Revisi surat jalan untuk penerimaan no ' . $IdGrHd . ' berhasil',
                        'html' => $html
                    );
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> transaksi gagal, Silahkan ulangi kembali 2!',
                    );
                }
            }
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> transaksi gagal, Silahkan ulangi kembali 3!',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}


echo json_encode($response);
