<?php
ini_set('session.cookie_lifetime', 0);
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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


if (isset($_POST['Save_AddNew'])) {
    $IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier']));
    $IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAdd_PenerimaanMaterial']));
    $IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd']));
    $JumlahData = mysqli_real_escape_string($koneksi, trim($_POST['JumlahData']));

    //surat jalan
    $TglSj_FormAdd = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSj_FormAdd'])));
    $NoSj_ormAdd = mysqli_real_escape_string($koneksi, trim($_POST['NoSj_ormAdd']));
    $Doc_1 = basename($_FILES['Doc_1']['name']);

    //cek dokumen double
    $q100 = mysqli_query($koneksi, "SELECT
                                        IdGrHd
                                    FROM
                                        tr_gr_hd
                                    WHERE
                                        IdSupplier = '$IdSupplier' AND
                                        NoSuratJalan = '$NoSj_ormAdd' AND
                                        StatusGrHd != 'v'
                                    ");
    $ada_q100 = mysqli_num_rows($q100);

    if ($ada_q100 == 0) {
        if ($IdSupplier != '' and $IdProject != '' and $IdPoHd != '' and $JumlahData > 0) {
            if ((file_exists("../../../../../UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject")) && (is_dir("../../../../../UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject"))) {
                //folder sudah ada
                $BuatFolder = true;
            } else {
                $BuatFolder = mkdir("../../../../../UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject", 0777, true);
            }

            //Nomor GR
            $SetNoDoc = 'GRN';
            $tgl = date('y/m');
            $query = mysqli_query($koneksi, "SELECT MAX(IdGrHd) as maxid FROM  tr_gr_hd WHERE IdGrHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -4);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdGrHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);


            //INSERT HD
            //DOCUMENT 1
            //File info 
            $pathTujuan_fotoDoc = "../../../../../UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject/";
            $RandomDate_doc_1 = date('dmYHis');

            $target_Doc_1 = $RandomDate_doc_1 . '_' . $Doc_1;
            //$target_Doc_1 = $RandomDate_doc_1;
            $imageUploadPath_1 = $pathTujuan_fotoDoc . $target_Doc_1;
            $fileType_1 = pathinfo($imageUploadPath_1, PATHINFO_EXTENSION);
            $imageTemp_1 = $_FILES["Doc_1"]["tmp_name"];

            //jika file pdf
            if ($fileType_1 == 'pdf' or $fileType_1 == 'PDF') {
                $UploadPdf_1 = move_uploaded_file($imageTemp_1, $imageUploadPath_1);

                if ($UploadPdf_1) {
                    $lanjut_1 = 'Lanjut';
                } else {
                    $FileHapus_1 = $pathTujuan_fotoDoc . $target_Doc_1;
                    unlink($FileHapus_1);
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transakai gagal, Silahkan ulangi kembali !',
                    );
                }
            } else {
                // Tipe format yang diperbolehkan 
                $allowTypes_1 = array('jpg', 'png', 'jpeg', 'gif', 'JPG', 'PNG', 'JPEG', 'GIF');
                if (in_array($fileType_1, $allowTypes_1)) {


                    // Ukuran Kompresi 75 (bisa diganti dengan yang lain)
                    $compressedImage_1 = compressImage($imageTemp_1, $imageUploadPath_1, 25);

                    if ($compressedImage_1) {
                        $lanjut_1 = 'Lanjut';
                    } else {
                        $FileHapus_1 = $pathTujuan_fotoDoc . $target_Doc_1;
                        unlink($FileHapus_1);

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

            $q2 = mysqli_query($koneksi, "INSERT INTO
                                        tr_gr_hd
                                        (IdGrHd, TglGrHd, IdPoHd, StatusGrHd, IdProject, IdSupplier, Doc1, LastUpdateBy, LastUpdateDate, TglSuratJalan, NoSuratJalan)
                                    VALUES
                                        ('" . $IdGrHd . "','" . date('Y-m-d') . "','" . $IdPoHd . "','a','" . $IdProject . "','" . $IdSupplier . "','" . $target_Doc_1 . "','" . $UserId . "',now(),'" . $TglSj_FormAdd . "','" . $NoSj_ormAdd . "')           
                                    ");

            if ($q2) {
                //cek detail input
                $pathTujuan_fotobarang = "../../../../../UploadFile/Logistik/PenerimaanMaterial/Barang/$IdProject/";
                $Berhasil_q1 = 0;
                for ($i = 1; $i <= $JumlahData; $i++) {
                    $IdPoReqDt = mysqli_real_escape_string($koneksi, trim($_POST['IdPoReqDt-' . $i]));
                    $IdPoDt = mysqli_real_escape_string($koneksi, trim($_POST['IdPoDt-' . $i]));
                    $IdBarang_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang_FormAdd-' . $i]));
                    $QtyTerima = mysqli_real_escape_string($koneksi, trim($_POST['QtyTerima-' . $i]));
                    $FotoBarang1 =  $_FILES['FotoBarang-' . $i]['name'];
                    $Qty_backOrder = mysqli_real_escape_string($koneksi, trim($_POST['Qty_backOrder-' . $i]));


                    if ($QtyTerima <= $Qty_backOrder) {
                        //membuat folder untuk file upload foto barang
                        if ((file_exists("../../../../../UploadFile/Logistik/PenerimaanMaterial/Barang/$IdProject")) && (is_dir("../../../../../UploadFile/Logistik/PenerimaanMaterial/Barang/$IdProject"))) {
                            //folder sudah ada
                            $BuatFolder = true;
                        } else {
                            $BuatFolder = mkdir("../../../../../UploadFile/Logistik/PenerimaanMaterial/Barang/$IdProject", 0777, true);
                        }

                        if ($FotoBarang1) {
                            $RandomDate = date('dmYHis');
                            $FotoBarang = $_FILES['FotoBarang-' . $i]['name'];
                            $target = $RandomDate . '_' . $FotoBarang;

                            // File info 
                            $imageUploadPath = $pathTujuan_fotobarang . $target;
                            $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);

                            //Image temp source 
                            $imageTemp = $_FILES["FotoBarang-" . $i]["tmp_name"];

                            //jika file pdf
                            if ($fileType == 'pdf' or $fileType == 'PDF') {
                                $UploadPdf = move_uploaded_file($imageTemp, $pathTujuan_fotobarang . $target);

                                if ($UploadPdf) {
                                    $lanjutBarang = 'Lanjut';
                                } else {
                                    $FileHapus = $pathTujuan_fotobarang . $target;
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
                                        $lanjutBarang = 'Lanjut';
                                    } else {
                                        $FileHapus = $pathTujuan_fotobarang . $target;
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
                        } else {
                            $lanjutBarang = 'Lanjut';
                            $target = null;
                        }

                        if ($lanjutBarang == 'Lanjut') {
                            $q1 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gr_dt
                                                            (IdGrHd, IdBarang, QtyTerima, FotoBarang, IdPoReqDt, LastUpdateBy, LastUpdateDate, StatusGrDt)
                                                            VALUES
                                                            ('" . $IdGrHd . "','" . $IdBarang_FormAdd . "','" . $QtyTerima . "','" . $target . "','" . $IdPoReqDt . "','" . $UserId . "',now(),'a')                   
                                                        ");
                            if ($q1) {
                                $Berhasil_q1++;
                            } else {
                                $Berhasil_q1--;
                            }
                        }
                    } else {
                        echo "<script>window.alert ('Qty terima masih ada yang tidak sesuai dengan Qty sisa. Silahkan ulangi kembali'); window.history.back();</script>";
                    }
                }

                if ($JumlahData == $Berhasil_q1) {

                    $a = ('detail_1=' . $IdProject . '&detail_2=1&detail_5=0');
                    echo "<script>window.alert ('Data berhasil disimpan'); document.location.href='../../../../../media?page=c225&$a'; </script>";
                } else {
                    $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_gr_dt
                                                WHERE
                                                    IdGrHd = '" . $IdGrHd . "' and
                                                    StatusGrDt = 'a'
                                                ");
                    $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_gr_hd
                                                WHERE
                                                    IdGrHd = '" . $IdGrHd . "' AND
                                                    TglGrHd = '" . date('Y-m-d') . "' AND
                                                    IdPoHd = '" . $IdPoHd . "' AND
                                                    IdProject = '" . $IdProject . "' AND
                                                    IdSupplier = '" . $IdSupplier . "' AND
                                                    LastUpdateBy = '" . $UserId . "' AND
                                                    TglSuratJalan = '" . $TglSj_FormAdd . "' AND
                                                    NoSuratJalan  = '" . $NoSj_ormAdd . "' 
                                                ");
                }
            } else {
                $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_gr_hd
                                                WHERE
                                                    IdGrHd = '" . $IdGrHd . "' AND
                                                    TglGrHd = '" . date('Y-m-d') . "' AND
                                                    IdPoHd = '" . $IdPoHd . "' AND
                                                    IdProject = '" . $IdProject . "' AND
                                                    IdSupplier = '" . $IdSupplier . "' AND
                                                    LastUpdateBy = '" . $UserId . "' 
                                                ");
                echo "<script>window.alert ('Transaksi gagal, silahkan ulangi kembali. Silahkan ulangi kembali'); window.history.back();</script>";
            }
        } else {
            echo "<script>window.alert ('transaksi gagal karena tidak ada po yang dipilih. Silahkan ulangi kembali'); document.location.href='../../../../../media?page=c225&$a'; </script>";
            //echo "<script>window.alert ('transaksi gagal karena tidak ada po yang dipilih. Silahkan ulangi kembali'); window.history.back();</script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena Nomor Surat jalan sudah pernah dipakai'); window.history.back();</script>";
    }
}
