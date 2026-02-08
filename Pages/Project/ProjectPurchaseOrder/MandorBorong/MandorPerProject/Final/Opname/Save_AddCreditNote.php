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

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/CompressImage.php');
include '../../../../../../../Function/NotifTelegramVuk.php';


date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddCreditNote']));
$IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHdDefault_FormAddCreditNote']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_FormAddCreditNote']));

//isi
$IdMandorCreditNote_FormAddCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['IdMandorCreditNote_FormAddCreditNote']));
$NmMandorCreditNote_FormAddCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['NmMandorCreditNote_FormAddCreditNote']));
$Ket_FormAddCreditNote = mysqli_real_escape_string($koneksi, trim($_POST['Ket_FormAddCreditNote']));
$TotalPengambilan_FormAddCreditNote_kotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalPengambilan_FormAddCreditNote']));
$TotalPengambilan_FormAddCreditNote = preg_replace('/\D/', '', $TotalPengambilan_FormAddCreditNote_kotor); //yang dimasukan harga dibayar

$TglUpahCnDt_FormAddCreditNote = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglUpahCnDt_FormAddCreditNote'])));



//foto
$FotoBukti_FormAddCreditNote = $_FILES['FotoBukti_FormAddCreditNote']['name'];

//nofit tele
$NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormAddCreditNote']));
$TelegramNotif_FormAddCreditNote  = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormAddCreditNote']));

//task
$DivTujuanPm = 6; //lapangan proyek
$IdJabatanPm = 2; //manager
$TypeTransaksi = 'SOU';


if (isset($_POST['CheckDulu_FormAddCreditNote'])) {
    if ($IdProjectDefault != '' and $IdSpkUpahHd != '' and $TabWindow != '' and $IdMandorCreditNote_FormAddCreditNote != '' and $NmMandorCreditNote_FormAddCreditNote != '' and $Ket_FormAddCreditNote != '' and $TotalPengambilan_FormAddCreditNote != '' and $FotoBukti_FormAddCreditNote != '' and $TglUpahCnDt_FormAddCreditNote != '--') {
        //membuat folder untuk file upload foto bukti
        if ((file_exists("../../../../../../../UploadFile/Project/Upah/$IdProjectDefault")) && (is_dir("../../../../../../../UploadFile/Project/Upah/$IdProjectDefault"))) {
            //folder sudah ada
            $BuatFolder = true;
        } else {
            $BuatFolder = mkdir("../../../../../../../UploadFile/Project/Upah/$IdProjectDefault", 0777, true);
        }

        $uploadPath = "../../../../../../../UploadFile/Project/Upah/$IdProjectDefault/";
        $RandomDate_doc = date('dmYHis');


        // File info 
        $fileName_1 = basename($_FILES["FotoBukti_FormAddCreditNote"]["name"]);
        $fileName = $RandomDate_doc . '-' . $fileName_1;
        $imageUploadPath = $uploadPath . $fileName;
        $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);

        // Image temp source 
        $imageTemp = $_FILES["FotoBukti_FormAddCreditNote"]["tmp_name"];

        //jika file pdf
        if ($fileType == 'pdf') {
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
            $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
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
            //insert database
            $q1 = mysqli_query($koneksi, "INSERT INTO
                                                tr_upah_cn_dt
                                                (TglUpahCnDt, IdSpkUpahHd, KetUpahCnDt, TotalUpahCnDt, FotoBuktiUpahCnDt, StatusUpahCnDt, InputBy, InputDate)
                                                VALUES
                                                ('" . $TglUpahCnDt_FormAddCreditNote . "','" . $IdSpkUpahHd . "','" . $Ket_FormAddCreditNote . "','" . $TotalPengambilan_FormAddCreditNote . "','" . $fileName . "','a','" . $UserId . "',now())
                                            ");

            if ($q1) {
                //mengirim task ke pm
                $q2 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_task_hd
                                                    (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                    VALUES
                                                    ('" . $MyIdDivision . "', '" . $DivTujuanPm . "', '" . $IdProjectDefault . "', '" . $TypeTransaksi . "', '" . $IdSpkUpahHd . "', 'Silahkan Setujui atau tolak kasbon mandor', 'a', '" . $MyIdJabatan . "', '" . $IdJabatanPm . "', '" . $UserId . "', now())
                                                ");

                if ($q2) {
                    /*
                    if ($TelegramNotif_FormAddCreditNote == 'y') {
                        //mengirim notif ke telegram
                        $Pesan = '🤖 [#' . $IdProjectDefault . '-' . $NmProjectDefault . '] Ada Pengajuan Kasbon untuk SPK Upah No [' . $IdSpkUpahHd . '] yang dibuat oleh [' . $UserName . '] sedang meunggu persetujuan Project Manager.';

                        $data = [
                            'chat_id' => $chat_id_Vuk,
                            'text' => $Pesan,
                        ];
                        $responseTele = file_get_contents("https://api.telegram.org/bot$apiToken_Vuk/sendMessage?" . http_build_query($data));
                    }
                    */
                    ob_start();
                    include "View_OpnameUpah.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                        Credit Note untuk SPK Upah No ' . $IdSpkUpahHd . ' Sebesar Rp. ' . number_format($TotalPengambilan_FormAddCreditNote) . ' berhasil dibuat.',
                        'html' => $html
                    );
                } else {
                    $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_task_hd
                                                                WHERE
                                                                    IdDiv_Asal = '" . $MyIdDivision . "' AND
                                                                    IdDiv_Tujuan = '" . $DivTujuanPm . "' AND
                                                                    IdProject = '" . $IdProjectDefault . "' AND
                                                                    TypeTransaksi = '" . $TypeTransaksi . "' AND
                                                                    NoTransaksi = '" . $IdSpkUpahHd . "' AND
                                                                    KetTaskHd = 'Silahkan Setujui atau tolak kasbon mandor' AND
                                                                    StatusTaskHd = 'a' AND
                                                                    IdJabatan_Asal = '" . $MyIdJabatan . "' AND
                                                                    IdJabatan_Tujuan = '" . $IdJabatanPm . "' AND
                                                                    InputBy = '" . $UserId . "'
                                                            ");

                    $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_upah_cn_dt
                                                        WHERE
                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                            KetUpahCnDt = '" . $Ket_FormAddCreditNote . "' AND
                                                            TotalUpahCnDt = '" . $TotalPengambilan_FormAddCreditNote . "' AND
                                                            FotoBuktiUpahCnDt = '" . $fileName . "' AND
                                                            StatusUpahCnDt = 'a' AND
                                                            InputBy = '" . $UserId . "' AND
                                                            TglUpahCnDt = '" . $TglUpahCnDt_FormAddCreditNote . "'
                                                    ");
                    $file_del = $uploadPath . $fileName;
                    unlink($file_del);

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
                    );
                }
            } else {
                $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_upah_cn_dt
                                                        WHERE
                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                            KetUpahCnDt = '" . $Ket_FormAddCreditNote . "' AND
                                                            TotalUpahCnDt = '" . $TotalPengambilan_FormAddCreditNote . "' AND
                                                            FotoBuktiUpahCnDt = '" . $fileName . "' AND
                                                            StatusUpahCnDt = 'a' AND
                                                            InputBy = '" . $UserId . "' AND
                                                            TglUpahCnDt = '" . $TglUpahCnDt_FormAddCreditNote . "'
                                                    ");
                $file_del = $uploadPath . $fileName;
                unlink($file_del);

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
                );
            }
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan setujui pernyataan pertanggung-jawaban dulu !',
    );
}


echo json_encode($response);
