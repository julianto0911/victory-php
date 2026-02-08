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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/NotifTelegramVuk.php');
include('../../../../../Function/CompressImage.php');

//default
$TabWindow = 4;
$IdTaxPphHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaxPphHd']));

//content
$IdTax = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTax']));
$NoBupot = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['a_NoBupot'])));
$FotoBupot = $_FILES['a_FotoBupot']['name'];

//SETTING
$IdMsDoc = 13; //bukti potong pajak

if ($FotoBupot != '' and $NoBupot != '' and $IdTaxPphHd != '' and $IdTax != '') {
    $NomorSaja = trim(preg_replace("/[-_.]/", "", $NoBupot), ".,");
    $DigitFp = strlen($NomorSaja);

    if ($DigitFp == 9) {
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
                                            tr_finance_invtagihan.IdProject AS IdProjectDba,
                                            tr_tax_hd.NoReferensi AS NoReferensiDba
                                        FROM
                                            tr_tax_hd,
                                            tr_finance_invtagihan
                                        WHERE
                                            tr_tax_hd.IdTaxHd = '$IdTax' AND
                                            tr_tax_hd.NoDoc = tr_finance_invtagihan.InvNo AND
                                            tr_tax_hd.NoReferensi = tr_finance_invtagihan.IdTransaksi

                                    ");
        $data_q2 = mysqli_fetch_assoc($q2);
        $NoFakturDba = $data_q2['NoFakturDba'];
        $IdProjectDba = $data_q2['IdProjectDba'];
        $NoReferensiDba = $data_q2['NoReferensiDba'];

        $KetUpload = $IdTaxPphHd . ',' . $IdTax;

        if ($ada_q1 == 0 or $NoFakturDba  == $NoBupot) {
            //CEK STATUS tr_tax_pph_hd == d
            $q100 = mysqli_query($koneksi, "SELECT
                                                StatusTaxPphHd
                                            FROM
                                                tr_tax_pph_hd
                                            WHERE
                                                IdTaxPphHd  = '$IdTaxPphHd'
                                            ");
            $data_q100 = mysqli_fetch_assoc($q100);
            $StatusTaxPphHd = $data_q100['StatusTaxPphHd'];

            if ($StatusTaxPphHd == 'd') {
                //====> UPLOAD DOCUMENT
                $uploadPath = "../../../../../UploadFile/Tax/Bupot/";
                $FileLokasi = "UploadFile/Tax/Bupot";
                $RandomDate_doc = date('dmYHis');

                $fileName_1 = basename($_FILES["a_FotoBupot"]["name"]);
                $fileName = $RandomDate_doc . '-' . $fileName_1;
                $imageUploadPath = $uploadPath . $fileName;
                $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);

                $imageTemp = $_FILES["a_FotoBupot"]["tmp_name"];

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
                    //hapus dulu tr_transaksi_upload
                    $q10Del = mysqli_query($koneksi, "DELETE FROM
                                                            tr_transaksi_upload
                                                        WHERE
                                                            KetUpload = '$KetUpload'
                                                    ");

                    $q10 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_transaksi_upload
                                                        (TypeTransaksi, NmFile, DocNumber, IdProject, IdMsDoc, FileLokasi, StatusTrUpload, UploadBy, UploadDate, LockBy, LockDate, KetUpload)
                                                        VALUES
                                                        ('PPH', '$fileName', '$NoReferensiDba', '$IdProjectDba', '$IdMsDoc', '$FileLokasi', 'b', '$UserId', now(), '$UserId', now(), '$KetUpload')
                                                ");

                    if ($q10 == true) {
                        $q3 = mysqli_query($koneksi, "UPDATE
                                                            tr_tax_hd
                                                        SET
                                                            NoFaktur = '$NoBupot'
                                                        WHERE
                                                            IdTaxHd = '$IdTax'
                                                    ");

                        if ($q3 == true) {
                            ob_start();
                            include "AddNew_View.php";
                            $html = ob_get_contents();
                            ob_end_clean();

                            $response = array(
                                'status' => 'sukses',
                                'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                            Bupot ' . $IdTax . ' berhasil disimpan',
                                'html' => $html
                            );
                        } else {
                            //gagal q3
                            $q3 = mysqli_query($koneksi, "UPDATE
                                                                tr_tax_hd
                                                            SET
                                                                NoFaktur = '0'
                                                            WHERE
                                                                IdTaxHd = '$IdTax'
                                                        ");

                            $gagal_q10 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_transaksi_upload
                                                                WHERE
                                                                    TypeTransaksi = 'PPH' AND
                                                                    DocNumber = '$NoReferensiDba' AND
                                                                    IdProject = '$IdProjectDba' AND
                                                                    IdMsDoc = '$IdMsDoc' AND
                                                                    FileLokasi = '$FileLokasi' AND
                                                                    StatusTrUpload = 'b' AND
                                                                    KetUpload = '$IdTaxPphHd' AND
                                                                    NmFile = '$fileName'  AND
                                                                    UploadBy = '$UserId'
                                                                ");

                            $FileHapus = $uploadPath . $fileName;
                            unlink($FileHapus);
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
                            );
                        }
                    } else {
                        //gagal q10
                        $gagal_q10 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_transaksi_upload
                                                            WHERE
                                                                TypeTransaksi = 'PPH' AND
                                                                DocNumber = '$NoReferensiDba' AND
                                                                IdProject = '$IdProjectDba' AND
                                                                IdMsDoc = '$IdMsDoc' AND
                                                                FileLokasi = '$FileLokasi' AND
                                                                StatusTrUpload = 'b' AND
                                                                KetUpload = '$IdTaxPphHd' AND
                                                                NmFile = '$fileName'  AND
                                                                UploadBy = '$UserId'
                                                        ");

                        $FileHapus = $uploadPath . $fileName;
                        unlink($FileHapus);

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal Silahkan ulangi kembali (Q10) !',
                        );
                    }
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal karena status sudah berubah !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nomor bukti sudah pernah dipakai !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Nomor Bukti potong harus 10 digits !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi semua data yang diperlukan !',
    );
}

echo json_encode($response);
