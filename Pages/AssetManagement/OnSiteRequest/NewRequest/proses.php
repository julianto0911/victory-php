<?php
session_start();
$UserId = $_SESSION['UserId'];

date_default_timezone_set('Asia/Jakarta');

include '../../../../Connection/DbaConnection.php';
include '../../../../Function/CompressImage.php';
include '../../../../Function/Enkripsi/function.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ToDo = $_POST['ToDo'] ?? '';
    $CatatanReq = $_POST['CatatanReq'] ?? '';
    $IdAssetProject = $_POST['IdAssetProject'] ?? '';

    //foto
    $AssetFoto = $_FILES['AssetFoto'] ?? null;
    $PartFoto = $_FILES['PartFoto'] ?? null;

    //folder sudah ada
    if ((file_exists("../../../../UploadFile/AssetManagement/ReqLapangan")) && (is_dir("../../../../UploadFile/AssetManagement/ReqLapangan"))) {
        $BuatFolder = true;
    } else {
        $BuatFolder = mkdir("../../../../UploadFile/AssetManagement/ReqLapangan", 0777, true);
    }

    $uploadPath = "../../../../UploadFile/AssetManagement/ReqLapangan/";
    $RandomDate_doc = date('dmYHis');

    //=====> upload Asset
    $fileNameAsset_1 = basename($_FILES["AssetFoto"]["name"]);
    $fileNameAsset = $RandomDate_doc . '-' . $fileNameAsset_1;
    $imageUploadPathAsset = $uploadPath . $fileNameAsset;
    $imageTempAsset = $_FILES["AssetFoto"]["tmp_name"];
    $compressedImageAsset = compressImage($imageTempAsset, $imageUploadPathAsset, 25);


    //=====> upload Part
    $fileNamePart_1 = basename($_FILES["PartFoto"]["name"]);
    $fileNamePart = $RandomDate_doc . '-' . $fileNamePart_1;
    $imageUploadPathPart = $uploadPath . $fileNamePart;
    $imageTempPart = $_FILES["PartFoto"]["tmp_name"];
    $compressedImagePart = compressImage($imageTempPart, $imageUploadPathPart, 25);


    //mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    mysqli_begin_transaction($koneksi);

    try {
        $q1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_onsitereq_hd
                                            (ReqDate, ReqDesc, IdAssetProject, ToDo, FotoAsset, FotoPart, StatusOnsiteReq, LastUpdateBy, LastUpdateDate)
                                            VALUES
                                            ('" . date('Y-m-d') . "', '$CatatanReq', '$IdAssetProject', '$ToDo', '$fileNameAsset', '$fileNamePart', 'a', '$UserId', now())
                                    ");

        if ($q1) {
            //SUKSES
            mysqli_commit($koneksi);
            echo "
                <script>
                    alert('Request was successfully added!');
                    window.location.href = '../../../../media?page=h103';
                </script>
            ";
        } else {
            mysqli_rollback($koneksi);
            echo "
                <script>
                    alert('Transaction failed. Please try again!');
                    window.history.back();
                </script>
            ";
        }
    } catch (Exception $e) {
        mysqli_rollback($koneksi);
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
        );
    }
}
