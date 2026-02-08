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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DateTigaDigit.php');
include('../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


$TabWindow = 1;

$IdTaxHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaxHd']));
$NoBupot = mysqli_real_escape_string($koneksi, trim($_POST['a_NoBupot']));
$FotoBupot = $_FILES['a_FotoBupot']['name'];

$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));

$IdMsDoc = 13; //bukti potong pajak

//echo 'NoBupot = ' . $NoBupot . '<br>';
//echo 'FotoBupot = ' . $FotoBupot . '<br>';

if ($FotoBupot != '' && $NoBupot) {
    //echo 'FotoBupot = ' . $FotoBupot . '<br>';
    //echo 'NoBupot = ' . $NoBupot . '<br>';
    //echo 'IdProject = ' . $IdProject . '<br>';
    //cek apa nomor bupot sudah pernah terpakai
    $q1 = mysqli_query($koneksi, "SELECT
                                            IdTaxHd AS IdTaxHdCek
                                        FROM
                                            tr_tax_hd
                                        WHERE
                                            NoFaktur = '$NoBupot'
                                    ");
    $ada_q1 = mysqli_num_rows($q1);

    //mengecek no faktur untuk edit
    $q2 = mysqli_query($koneksi, "SELECT
                                            tr_tax_hd.NoFaktur AS NoFakturDba,
                                            tr_tax_hd.NoReferensi AS NoReferensiDba
                                        FROM
                                            tr_tax_hd
                                        WHERE
                                            tr_tax_hd.IdTaxHd = '$IdTaxHd' 
                                    ");
    $data_q2 = mysqli_fetch_assoc($q2);
    $NoFakturDba = $data_q2['NoFakturDba'];
    $NoReferensiDba = $data_q2['NoReferensiDba'];

    $KetUpload = 'BupotIn,' . $IdTaxHd;

    if ($ada_q1 == 0 or $NoFakturDba  == $NoBupot) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {


            //====> UPLOAD DOCUMENT
            $uploadPath = "../../../../UploadFile/Tax/Bupot/";
            $FileLokasi = "UploadFile/Tax/Bupot";
            $RandomDate_doc = date('dmYHis');

            $fileName_1 = basename($_FILES["a_FotoBupot"]["name"]);
            $fileName = $RandomDate_doc . '-' . $fileName_1;
            $imageUploadPath = $uploadPath . $fileName;
            $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);

            $imageTemp = $_FILES["a_FotoBupot"]["tmp_name"];


            if ($fileType == 'pdf') {
                $UploadPdf = move_uploaded_file($imageTemp, $imageUploadPath);
                if (!$UploadPdf) {
                    throw new Exception("Gagal upload PDF");
                }
            } else {
                $allowTypes = ['jpg', 'jpeg', 'png', 'gif'];
                if (!in_array($fileType, $allowTypes)) {
                    throw new Exception("Format file tidak valid");
                }

                $compressedImage = compressImage($imageTemp, $imageUploadPath, 25);
                if (!$compressedImage) {
                    throw new Exception("Gagal kompres file gambar");
                }
            }

            //hapus dulu tr_transaksi_upload
            $q3 = mysqli_query($koneksi, "DELETE FROM
                                                tr_transaksi_upload
                                            WHERE
                                                KetUpload = '$KetUpload' AND
                                                IdMsDoc = '$IdMsDoc'
                                        ");

            $q4 = mysqli_query($koneksi, "INSERT INTO
                                                tr_transaksi_upload
                                                (TypeTransaksi, NmFile, DocNumber, IdProject, IdMsDoc, FileLokasi, StatusTrUpload, UploadBy, UploadDate, LockBy, LockDate, KetUpload)
                                                VALUES
                                                ('PPH', '$fileName', '$NoReferensiDba', '$IdProject', '$IdMsDoc', '$FileLokasi', 'b', '$UserId', now(), '$UserId', now(), '$KetUpload')
                                        ");

            $q5 = mysqli_query($koneksi, "UPDATE
                                                tr_tax_hd
                                            SET
                                                NoFaktur = '$NoBupot'
                                            WHERE
                                                IdTaxHd = '$IdTaxHd'
                                        ");

            if ($q3 && $q4 && $q5) {
                mysqli_commit($koneksi);

                ob_start();
                include "../View_Pph.php";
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Faktur pajak sudah pernah digunakan',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields 1 . <br> 请完整填写所有所需资料。',
    );
}

echo json_encode($response);
