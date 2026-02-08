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


$IdGrHd = mysqli_real_escape_string($koneksi, trim($_POST['IdGrAlatHd']));
$IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAdd_PenerimaanMaterial']));
$IdPoHdMix = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHdMix']));
$Pecah = explode(",", $IdPoHdMix);
$IdPoHd = $Pecah[0];
$TypeTransaksi = $Pecah[1];

$JumlahData = mysqli_real_escape_string($koneksi, trim($_POST['JumlahData']));

//surat jalan
$TglSj_FormAdd = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSj_FormAdd'])));
$NoSj_ormAdd = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['NoSj_ormAdd'])));
$Doc_1 = basename($_FILES['Doc_1']['name']);

$a = ('detail_1=' . $IdProject . '&detail_2=6&detail_5=0&detail_6=' . $IdGrHd);

//cek status tr_gr_alat_hd
$q100 = mysqli_query($koneksi, "SELECT
                                    StatusGrAlatHd,
                                    DocSj AS DocSjDefault
                                FROM
                                    tr_gr_alat_hd
                                where
                                    IdGrAlatHd = '$IdGrHd' AND
                                    IdProject = '$IdProject'
                                ");

$data_q100 = mysqli_fetch_assoc($q100);
$StatusGrAlatHd = $data_q100['StatusGrAlatHd'];
$DocSjDefault = $data_q100['DocSjDefault'];




//SAVE
if (isset($_POST['Save_AddNew'])) {
    if ($IdSupplier != '' and $IdProject != '' and $IdPoHd != '' and $JumlahData > 0) {
        if ($StatusGrAlatHd == 'a' or $StatusGrAlatHd == 'b') {
            if ((file_exists("../../../../../UploadFile/Logistik/PenerimaanAlat/$IdProject")) && (is_dir("../../../../../UploadFile/Logistik/PenerimaanAlat/$IdProject"))) {
                //folder sudah ada
                $BuatFolder = true;
            } else {
                $BuatFolder = mkdir("../../../../../UploadFile/Logistik/PenerimaanAlat/$IdProject", 0777, true);
            }

            //INSERT HD
            //DOCUMENT 1
            //File info 
            $pathTujuan_fotoDoc = "../../../../../UploadFile/Logistik/PenerimaanAlat/$IdProject/";
            $RandomDate_doc_1 = date('dmYHis');

            $target_Doc_1 = $RandomDate_doc_1 . '_' . $Doc_1;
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

            if ($Doc_1 != '') {
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_gr_alat_hd
                                                SET
                                                    IdPoHd = '$IdPoHd',
                                                    IdSupplier = '$IdSupplier',
                                                    DocSj = '$target_Doc_1',
                                                    TglSj = '$TglSj_FormAdd',
                                                    NoSj = '$NoSj_ormAdd',
                                                    LastUpdateBy = '$UserId',
                                                    LastUpdateDate = now(),
                                                    StatusGrAlatHd = 'b',
                                                    CodeTrans = '$TypeTransaksi'
                                                WHERE
                                                    IdGrAlatHd = '$IdGrHd' AND
                                                    IdProject = '$IdProject' 
                                                ");
            } else {
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_gr_alat_hd
                                                SET
                                                    IdPoHd = '$IdPoHd',
                                                    IdSupplier = '$IdSupplier',
                                                    TglSj = '$TglSj_FormAdd',
                                                    NoSj = '$NoSj_ormAdd',
                                                    LastUpdateBy = '$UserId',
                                                    LastUpdateDate = now(),
                                                    StatusGrAlatHd = 'b',
                                                    CodeTrans = '$TypeTransaksi'
                                                WHERE
                                                    IdGrAlatHd = '$IdGrHd' AND
                                                    IdProject = '$IdProject' 
                                                ");
            }

            if ($q2) {
                //cek detail input
                $Berhasil_q1 = 0;
                for ($i = 1; $i <= $JumlahData; $i++) {
                    $IdPoDt = mysqli_real_escape_string($koneksi, trim($_POST['IdPoDt-' . $i]));
                    $QtyTerima = mysqli_real_escape_string($koneksi, trim($_POST['QtyTerima-' . $i]));

                    if ($TypeTransaksi == 'SBA') {
                        $IdAssetKatMix = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetKat-' . $i]));
                        $PecahKat = explode(",", $IdAssetKatMix);
                        $IdAssetKat = $PecahKat[0];
                        $KdCoaDetail = $PecahKat[1];
                    } else {
                        $IdAssetKat = 0;
                        $KdCoaDetail = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaDetail-' . $i]));
                    }


                    if ($StatusGrAlatHd == 'a') {
                        $q1 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gr_alat_dt
                                                            (IdGrAlatHd, IdTransaksiDt, QtyTerima, KdCoaDetail, IdAssetKat)
                                                            VALUES
                                                            ('$IdGrHd','$IdPoDt','$QtyTerima','$KdCoaDetail', '$IdAssetKat')
                                                        ");
                    } else {
                        $q1 = mysqli_query($koneksi, "UPDATE
                                                        tr_gr_alat_dt
                                                    SET
                                                        KdCoaDetail = '$KdCoaDetail',
                                                        IdAssetKat = '$IdAssetKat',
                                                        QtyTerima  = '$QtyTerima'
                                                    WHERE
                                                        IdGrAlatHd = '$IdGrHd' AND
                                                        IdTransaksiDt = '$IdPoDt' 
                                                    ");
                    }

                    if ($q1) {
                        $Berhasil_q1++;
                    } else {
                        $Berhasil_q1--;
                    }
                }


                if ($JumlahData == $Berhasil_q1) {
                    echo "<script>window.alert ('Data berhasil disimpan'); document.location.href='../../../../../media?page=c320&$a'; </script>";
                } else {
                    $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_gr_alat_dt
                                                        WHERE
                                                            IdGrAlatHd = '" . $IdGrHd . "' 
                                                        ");
                    $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                            tr_gr_alat_hd
                                                        SET
                                                            IdPoHd = null,
                                                            IdSupplier = null,
                                                            DocSj = null,
                                                            TglSj = null,
                                                            NoSj = null,
                                                            LastUpdateBy = '$UserId',
                                                            LastUpdateDate = now(),
                                                            CodeTrans = null
                                                        WHERE
                                                            IdGrAlatHd = '$IdGrHd' AND
                                                            IdProject = '$IdProject' AND
                                                            StatusGrAlatHd = 'a'
                                                        ");
                }
            } else {
                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_gr_alat_hd
                                                    SET
                                                        IdPoHd = null,
                                                        IdSupplier = null,
                                                        DocSj = null,
                                                        TglSj = null,
                                                        NoSj = null,
                                                        LastUpdateBy = '$UserId',
                                                        LastUpdateDate = now(),
                                                        CodeTrans = null
                                                    WHERE
                                                        IdGrAlatHd = '$IdGrHd' AND
                                                        IdProject = '$IdProject' AND
                                                        StatusGrAlatHd = 'a'
                                                    ");
                echo "<script>window.alert ('Transaksi gagal, silahkan ulangi kembali. Silahkan ulangi kembali'); window.history.back();</script>";
            }
        } else {
            echo "<script>window.alert ('transaksi gagal karena Status sudah berubah'); document.location.href='../../../../../media?page=c320&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('transaksi gagal, silahkan lengkapi data yang diperlukan'); document.location.href='../../../../../media?page=c320&$a'; </script>";
    }
}

//RESET
else if (isset($_POST['Save_Reset'])) {
    if ($StatusGrAlatHd == 'b') {
        //hapus gambar dari database
        $pathTujuan_fotoDoc = "../../../../../UploadFile/Logistik/PenerimaanAlat/$IdProject/";
        $FileHapus_1 = $pathTujuan_fotoDoc . $DocSjDefault;
        unlink($FileHapus_1);

        //delete tr_gr_alat_dt
        $q1 = mysqli_query($koneksi, "DELETE FROM
                                            tr_gr_alat_dt
                                        WHERE
                                            IdGrAlatHd = '$IdGrHd'
                                    ");

        //update  tr_gr_alat_hd
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_gr_alat_hd
                                        SET
                                            IdPoHd = null,
                                            IdSupplier = null,
                                            DocSj = null,
                                            TglSj = null,
                                            NoSj = null,
                                            LastUpdateBy = '$UserId',
                                            LastUpdateDate = now(),
                                            StatusGrAlatHd = 'a',
                                            CodeTrans = null
                                        WHERE
                                            IdGrAlatHd = '$IdGrHd' AND
                                            IdProject = '$IdProject' 
                                    ");

        if ($q1 == true and $q2 == true) {
            echo "<script>window.alert ('Data berhasil direset'); document.location.href='../../../../../media?page=c320&$a'; </script>";
        } else {
            echo "<script>window.alert ('Data gagal direset, silahkan ulangi kembnali'); document.location.href='../../../../../media?page=c320&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('transaksi gagal karena Status sudah berubah'); document.location.href='../../../../../media?page=c320&$a'; </script>";
    }
}

//SUBMIT
if (isset($_POST['Save_Submit'])) {
    if ($IdSupplier != '' and $IdProject != '' and $IdPoHd != '' and $JumlahData > 0) {
        if ($StatusGrAlatHd == 'a' or $StatusGrAlatHd == 'b') {
            if ((file_exists("../../../../../UploadFile/Logistik/PenerimaanAlat/$IdProject")) && (is_dir("../../../../../UploadFile/Logistik/PenerimaanAlat/$IdProject"))) {
                //folder sudah ada
                $BuatFolder = true;
            } else {
                $BuatFolder = mkdir("../../../../../UploadFile/Logistik/PenerimaanAlat/$IdProject", 0777, true);
            }

            //INSERT HD
            //DOCUMENT 1
            //File info 
            $pathTujuan_fotoDoc = "../../../../../UploadFile/Logistik/PenerimaanAlat/$IdProject/";
            $RandomDate_doc_1 = date('dmYHis');

            $target_Doc_1 = $RandomDate_doc_1 . '_' . $Doc_1;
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

            if ($Doc_1 != '') {
                $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_gr_alat_hd
                                            SET
                                                IdPoHd = '$IdPoHd',
                                                IdSupplier = '$IdSupplier',
                                                DocSj = '$target_Doc_1',
                                                TglSj = '$TglSj_FormAdd',
                                                NoSj = '$NoSj_ormAdd',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now(),
                                                StatusGrAlatHd = 'c',
                                                CodeTrans = '$TypeTransaksi'
                                            WHERE
                                                IdGrAlatHd = '$IdGrHd' AND
                                                IdProject = '$IdProject' 
                                            ");
            } else {
                $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_gr_alat_hd
                                            SET
                                                IdPoHd = '$IdPoHd',
                                                IdSupplier = '$IdSupplier',
                                                TglSj = '$TglSj_FormAdd',
                                                NoSj = '$NoSj_ormAdd',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now(),
                                                StatusGrAlatHd = 'c',
                                                CodeTrans = '$TypeTransaksi'
                                            WHERE
                                                IdGrAlatHd = '$IdGrHd' AND
                                                IdProject = '$IdProject' 
                                            ");
            }

            if ($q2) {
                //cek detail input
                $Berhasil_q1 = 0;
                for ($i = 1; $i <= $JumlahData; $i++) {
                    $IdPoDt = mysqli_real_escape_string($koneksi, trim($_POST['IdPoDt-' . $i]));
                    $QtyTerima = mysqli_real_escape_string($koneksi, trim($_POST['QtyTerima-' . $i]));


                    if ($TypeTransaksi == 'SBA') {
                        $IdAssetKatMix = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetKat-' . $i]));
                        $PecahKat = explode(",", $IdAssetKatMix);
                        $IdAssetKat = $PecahKat[0];
                        $KdCoaDetail = $PecahKat[1];
                    } else {
                        $IdAssetKat = 0;
                        $KdCoaDetail = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaDetail-' . $i]));
                    }


                    if ($StatusGrAlatHd == 'a') {
                        $q1 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gr_alat_dt
                                                            (IdGrAlatHd, IdTransaksiDt, QtyTerima, KdCoaDetail)
                                                            VALUES
                                                            ('$IdGrHd','$IdPoDt','$QtyTerima','$KdCoaDetail', '$IdAssetKat')
                                                        ");
                    } else {
                        $q1 = mysqli_query($koneksi, "UPDATE
                                                        tr_gr_alat_dt
                                                    SET
                                                        KdCoaDetail = '$KdCoaDetail',
                                                        IdAssetKat = '$IdAssetKat',
                                                        QtyTerima  = '$QtyTerima'
                                                    WHERE
                                                        IdGrAlatHd = '$IdGrHd' AND
                                                        IdTransaksiDt = '$IdPoDt'
                                                    ");
                    }

                    if ($q1) {
                        $Berhasil_q1++;
                    } else {
                        $Berhasil_q1--;
                    }
                }


                if ($JumlahData == $Berhasil_q1) {
                    echo "<script>window.alert ('Data berhasil disubmit'); document.location.href='../../../../../media?page=c320&$a'; </script>";
                } else {
                    $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_gr_alat_dt
                                                        WHERE
                                                            IdGrAlatHd = '" . $IdGrHd . "' 
                                                        ");
                    $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_gr_alat_hd
                                                    SET
                                                        IdPoHd = null,
                                                        IdSupplier = null,
                                                        DocSj = null,
                                                        TglSj = null,
                                                        NoSj = null,
                                                        LastUpdateBy = '$UserId',
                                                        LastUpdateDate = now(),
                                                        CodeTrans = null
                                                    WHERE
                                                        IdGrAlatHd = '$IdGrHd' AND
                                                        IdProject = '$IdProject' 
                                                    ");
                }
            } else {
                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_gr_alat_hd
                                                    SET
                                                        IdPoHd = null,
                                                        IdSupplier = null,
                                                        DocSj = null,
                                                        TglSj = null,
                                                        NoSj = null,
                                                        LastUpdateBy = '$UserId',
                                                        LastUpdateDate = now(),
                                                        CodeTrans = null
                                                    WHERE
                                                        IdGrAlatHd = '$IdGrHd' AND
                                                        IdProject = '$IdProject' 
                                                    ");
                echo "<script>window.alert ('Transaksi gagal, silahkan ulangi kembali. Silahkan ulangi kembali'); window.history.back();</script>";
            }
        } else {
            echo "<script>window.alert ('transaksi gagal karena Status sudah berubah'); document.location.href='../../../../../media?page=c320&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('transaksi gagal, silahkan lengkapi data yang diperlukan'); document.location.href='../../../../../media?page=c320&$a'; </script>";
    }
}

//UNSUBMIT
else if (isset($_POST['Save_Unsubmit'])) {
    if ($StatusGrAlatHd == 'c') {
        //status tr_gr_alat_hd c --> b
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_gr_alat_hd
                                        SET
                                            StatusGrAlatHd = 'b',
                                            LastUpdateBy = '$UserId',
                                            LastUpdateDate = now()
                                        WHERE
                                            IdGrAlatHd = '$IdGrHd' AND
                                            IdProject = '$IdProject'  AND
                                            StatusGrAlatHd = 'c'
                                    ");

        if ($q2) {
            echo "<script>window.alert ('transaksi berhasil di unsubmit'); document.location.href='../../../../../media?page=c320&$a'; </script>";
        } else {
            echo "<script>window.alert ('transaksi gagal'); document.location.href='../../../../../media?page=c320&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('transaksi gagal karena Status sudah berubah'); document.location.href='../../../../../media?page=c320&$a'; </script>";
    }
}

//POSTING
else if (isset($_POST['Save_Post'])) {
    if ($StatusGrAlatHd == 'c') {
        //================> SETTING COA
        $Coa_PpnMasukan = '10009100';
        $Coa_HutangPph = '20004001';
        $Coa_Gr = '10007999';

        //================> MEMNUAT NOMOR GL
        $SetNoDoc = 'TGL';
        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdGlHd) as maxid FROM  tr_gl_hd WHERE IdGlHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdGlHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        //CREAATE GL HD
        $GL_1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_hd
                                            (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '" . date('Y-m-d') . "', '$IdGrHd', 'y', 'Good Receiving Alat', 'c', '$UserId', now(), '$UserId', now(), 0)
                                        ");

        if ($GL_1 == true) {
            //================> MAINTAIN
            if ($TypeTransaksi == 'SMA') {
                ////////////////// Mengambil dpp spk tr_spk_maintainalat_dt
                $TotalNilaiPpn_FromSpk = 0;
                $TotalNilaiPph_FromSpk = 0;
                $Gt_TotalDppSesuaiGr = 0;
                $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_gr_alat_dt.KdCoaDetail AS KdCoaDetail_FromSpk,
                                                    tr_spk_maintainalat_dt.TotalDpp AS TotalDpp_FromSpk,
                                                    tr_spk_maintainalat_dt.NilaiPpn AS NilaiPpn_FromSpk,
                                                    tr_spk_maintainalat_dt.NilaiPph AS NilaiPph_FromSpk,
                                                    tr_spk_maintainalat_dt.DppSatuan AS DppSatuan_FromSpk,
                                                    tr_gr_alat_dt.QtyTerima AS QtyTerima_FromSpk
                                                FROM
                                                    tr_gr_alat_dt,
                                                    tr_spk_maintainalat_dt
                                                WHERE
                                                    tr_gr_alat_dt.IdGrAlatHd = '$IdGrHd' AND
                                                    tr_spk_maintainalat_dt.IdMainAlatDt = tr_gr_alat_dt.IdTransaksiDt
                                                ");

                while ($data_q1 = mysqli_fetch_assoc($q1)) {

                    $KdCoaDetail_FromSpk = $data_q1['KdCoaDetail_FromSpk'];
                    $TotalDpp_FromSpk = $data_q1['TotalDpp_FromSpk'];

                    $NilaiPpn_FromSpk = $data_q1['NilaiPpn_FromSpk'];
                    $TotalNilaiPpn_FromSpk = $TotalNilaiPpn_FromSpk + $NilaiPpn_FromSpk;

                    $NilaiPph_FromSpk  = $data_q1['NilaiPph_FromSpk'];
                    $TotalNilaiPph_FromSpk = $TotalNilaiPph_FromSpk + $NilaiPph_FromSpk;

                    $DppSatuan_FromSpk  = $data_q1['DppSatuan_FromSpk'];
                    $QtyTerima_FromSpk  = $data_q1['QtyTerima_FromSpk'];
                    $TotalDppSesuaiGr = $QtyTerima_FromSpk * $DppSatuan_FromSpk;

                    $Gt_TotalDppSesuaiGr = $Gt_TotalDppSesuaiGr + $TotalDppSesuaiGr;

                    if ($TotalDppSesuaiGr > 0) {
                        $GL_2 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$KdCoaDetail_FromSpk', '$IdProject', 'D', '$TotalDppSesuaiGr', '$IdGrHd', '$IdPoHd', 0)
                                                    ");
                    }
                }


                ////////////////// Mengambil dpp spk tr_alat_cost_dt
                $TotalNilaiPpn_FromCost = 0;
                $TotalNilaiPph_FromCost = 0;
                $q2 = mysqli_query($koneksi, "SELECT
                                                tr_alat_cost_dt.JumlahKotor AS TotalDpp_FromCost,
                                                ms_general_cost.KdCoaDetail AS KdCoaDetail_FromCost,
                                                tr_alat_cost_dt.JumlahTax AS NilaiPpn_FromCost,
                                                tr_alat_cost_dt.NilaiPph AS NilaiPph_FromCost
                                            FROM
                                                tr_alat_cost_dt,
                                                ms_general_cost
                                            WHERE
                                                tr_alat_cost_dt.IdSpkAlatbeliHd = '$IdPoHd' AND
                                                tr_alat_cost_dt.IdGeneralCost = ms_general_cost.IdGeneralCost
                                            ");

                $AdaQ2 = mysqli_num_rows($q2);

                if ($AdaQ2 > 0) {
                    while ($data_q2 = mysqli_fetch_assoc($q2)) {

                        $KdCoaDetail_FromCost = $data_q2['KdCoaDetail_FromCost'];
                        $TotalDpp_FromCost = $data_q2['TotalDpp_FromCost'];

                        $NilaiPpn_FromCost = $data_q2['NilaiPpn_FromCost'];
                        $TotalNilaiPpn_FromCost = $TotalNilaiPpn_FromCost + $NilaiPpn_FromCost;

                        $NilaiPph_FromCost = $data_q2['NilaiPph_FromCost'];
                        $TotalNilaiPph_FromCost = $TotalNilaiPph_FromCost + $NilaiPph_FromCost;

                        if ($TotalDpp_FromCost > 0) {
                            $GL_3 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$KdCoaDetail_FromCost', '$IdProject', 'D', '$TotalDpp_FromCost', '$IdGrHd', '$IdPoHd', 0)
                                                ");
                        } else {
                            $GL_3 = true;
                        }
                    }
                } else {
                    $GL_3 = true;
                }

                ////////////////// Mengambil ppn masukan dari spk dan cost
                /*
                $TotalNilaiPpn_All = round($TotalNilaiPpn_FromSpk + $TotalNilaiPpn_FromCost, 10);
                if ($TotalNilaiPpn_All > 0) {
                    $GL_4 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$Coa_PpnMasukan', '$IdProject', 'D', '$TotalNilaiPpn_All', '$IdGrHd', '$IdPoHd', 0)
                                                ");
                } else {
                    $GL_4 = true;
                }
                */
                $GL_4 = true;

                ////////////////// Mengambil pph dari spk dan cost
                /*
                $TotalNilaiPph_All = (0 - (round($TotalNilaiPph_FromSpk + $TotalNilaiPph_FromCost, 10)));
                if ($TotalNilaiPph_All > 0) {
                    $GL_5 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$Coa_HutangPph', '$IdProject', 'C', '$TotalNilaiPph_All', '$IdGrHd', '$IdPoHd', 0)
                                                    ");
                } else {
                    $GL_5 = true;
                }
                */
                $GL_5 = true;


                ////////////////// mengabil nolai GR
                $q3 = mysqli_query($koneksi, "SELECT
                                                TotalDpp AS TotalGr
                                            FROM
                                                tr_spk_maintainalat_hd
                                            WHERE
                                                IdSpkMainAlatHd = '$IdPoHd' AND
                                                IdProject = '$IdProject'
                                            ");
                $data_q3 = mysqli_fetch_assoc($q3);
                $TotalGr = $data_q3['TotalGr'];

                $GL_6 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$Coa_Gr', '$IdProject', 'C', '$Gt_TotalDppSesuaiGr', '$IdGrHd', '$IdPoHd', 0)
                                                ");

                ///////////////// tr_spk_maintainalat_hd e --> f
                //===> ini benerin, kalo penerimaan selesai status ke f, kalo masih poending ke e 
                /*
                $q4 = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_maintainalat_hd
                                                SET
                                                    StatusSpkAlatMainHd = 'f'
                                                WHERE
                                                    StatusSpkAlatMainHd = 'e' AND
                                                    IdSpkMainAlatHd = '$IdPoHd' AND
                                                    IdProject = '$IdProject'
                                            ");
                */
                $q4 = 'true';

                ///////////////// tr_gr_alat_hd c --> d
                $q5 = mysqli_query($koneksi, "UPDATE
                                                    tr_gr_alat_hd
                                                SET
                                                    StatusGrAlatHd = 'd',
                                                    PostBy = '$UserId',
                                                    PostDate = now()
                                                WHERE
                                                    StatusGrAlatHd = 'c' AND
                                                    IdProject = '$IdProject' AND
                                                    IdGrAlatHd = '$IdGrHd'
                                            ");

                if ($GL_2 == true and $GL_3 == true and $GL_4 == true and $GL_5 == true and $GL_6 == true and $q4 == true and $q5 == true) {
                    echo "<script>window.alert ('Data berhasil diposting'); document.location.href='../../../../../media?page=c320&$a'; </script>";
                } else {
                    $gagal_GL_26 = mysqli_query($koneksi, "DELETE FROM
                                            tr_gl_dt
                                        WHERE
                                            IdGlHd = '$IdGlHd' AND
                                            IdProject = '$IdProject' AND
                                            NoRefDt = '$IdGrHd'
                                    ");

                    $gagal_GL_1 = mysqli_query($koneksi, "DELETE FROM
                                            tr_gl_hd
                                        WHERE
                                            IdGlHd = '$IdGlHd' AND
                                            NoRef = '$IdGrHd = ' AND
                                            StatusGlHd = 'c' AND
                                            LastUpdateBy = '$UserId'
                                    ");

                    $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_maintainalat_hd
                                                    SET
                                                    StatusSpkAlatMainHd = 'e'
                                                    WHERE
                                                    StatusSpkAlatMainHd = 'f' AND
                                                    IdSpkMainAlatHd = '$IdPoHd' AND
                                                    IdProject = '$IdProject'
                                                ");

                    $gagal_q5 = mysqli_query($koneksi, "UPDATE
                                                            tr_gr_alat_hd
                                                        SET
                                                            StatusGrAlatHd = 'c',
                                                            PostBy = '$UserId',
                                                            PostDate = now()
                                                        WHERE
                                                            StatusGrAlatHd = 'd' AND
                                                            IdProject = '$IdProject' AND
                                                            IdGrAlatHd = '$IdGrHd'
                                                        ");


                    echo "<script>window.alert ('Data gagal dipostring'); document.location.href='../../../../../media?page=c320&$a'; </script>";
                }
            }

            //================> SEWA
            if ($TypeTransaksi == 'SSA') {
                ////////////////// Mengambil dpp spk tr_spk_finalsewaalat_dt
                $TotalNilaiPpn_FromSpk = 0;
                $TotalNilaiPph_FromSpk = 0;
                $TotalNilaiPpnPakai = 0;
                $TotalNilaiPphPakai = 0;
                $TotalNetAmountPakai = 0;

                $Gt_NilaiDppPakai = 0;
                $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_gr_alat_dt.KdCoaDetail AS KdCoaDetail_FromSpk,
                                                    tr_spk_finalsewaalat_dt.TotalDpp AS TotalDpp_FromSpk,
                                                    tr_spk_finalsewaalat_dt.NilaiPpn AS NilaiPpn_FromSpk,
                                                    tr_spk_finalsewaalat_dt.NilaiPph AS NilaiPph_FromSpk,
                                                    tr_spk_finalsewaalat_dt.QtySewaDt AS QtySewaDt_FromSpk,
                                                    tr_spk_finalsewaalat_dt.DppSatuan AS DppSatuan_FromSpk,
                                                    tr_gr_alat_dt.QtyTerima AS QtyTerima_FromGra,
                                                    tr_spk_finalsewaalat_dt.NetAmountDt AS NetAmountDt_FromSpk
                                                FROM
                                                    tr_gr_alat_dt,
                                                    tr_spk_finalsewaalat_dt
                                                WHERE
                                                    tr_gr_alat_dt.IdGrAlatHd = '$IdGrHd' AND
                                                    tr_spk_finalsewaalat_dt.IdSpkSewaDt  = tr_gr_alat_dt.IdTransaksiDt
                                                ");

                while ($data_q1 = mysqli_fetch_assoc($q1)) {

                    $KdCoaDetail_FromSpk = $data_q1['KdCoaDetail_FromSpk'];
                    $TotalDpp_FromSpk = $data_q1['TotalDpp_FromSpk'];

                    $NilaiPpn_FromSpk = $data_q1['NilaiPpn_FromSpk'];
                    $TotalNilaiPpn_FromSpk = $TotalNilaiPpn_FromSpk + $NilaiPpn_FromSpk;

                    $NilaiPph_FromSpk  = $data_q1['NilaiPph_FromSpk'];
                    $TotalNilaiPph_FromSpk = $TotalNilaiPph_FromSpk + $NilaiPph_FromSpk;

                    $QtySewaDt_FromSpk = $data_q1['QtySewaDt_FromSpk'];
                    $QtyTerima_FromGra = $data_q1['QtyTerima_FromGra'];
                    $NetAmountDt_FromSpk = $data_q1['NetAmountDt_FromSpk'];

                    //Satuan
                    $NilaiPpnSatuan = $NilaiPpn_FromSpk / $QtySewaDt_FromSpk;
                    $NilaiDppSatuan_FromSpk = $data_q1['DppSatuan_FromSpk'];
                    $NilaiPphSatuan = $NilaiPph_FromSpk / $QtySewaDt_FromSpk;
                    $NetAmountSatuan = $NetAmountDt_FromSpk / $QtySewaDt_FromSpk;

                    //Pakai
                    $NilaiDppPakai = $NilaiDppSatuan_FromSpk * $QtyTerima_FromGra;
                    $NilaiPpnPakai = $NilaiPpnSatuan * $QtyTerima_FromGra;
                    $NilaiPphPakai = $NilaiPphSatuan * $QtyTerima_FromGra;
                    $NilaiNetAmountPakai = $NetAmountSatuan * $QtyTerima_FromGra;

                    //totqal pakai
                    $TotalNilaiPpnPakai = $TotalNilaiPpnPakai + $NilaiPpnPakai;
                    $TotalNilaiPphPakai = $TotalNilaiPphPakai + $NilaiPphPakai;
                    $TotalNetAmountPakai = $TotalNetAmountPakai + $NilaiNetAmountPakai;

                    $Gt_NilaiDppPakai = $Gt_NilaiDppPakai + $NilaiDppPakai;

                    //dpp sesuai accpount
                    $GL_2 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$KdCoaDetail_FromSpk', '$IdProject', 'D', '$NilaiDppPakai', '$IdGrHd', '$IdPoHd', 0)
                                                ");
                }


                ////////////////// PPN
                /*
                if ($TotalNilaiPpnPakai > 0) {
                    $GL_4 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$Coa_PpnMasukan', '$IdProject', 'D', '$TotalNilaiPpnPakai', '$IdGrHd', '$IdPoHd', 0)
                                                ");
                } else {
                    $GL_4 = true;
                }


                ////////////////// PPH
                if ($TotalNilaiPphPakai < 0) {
                    $GL_5 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$Coa_HutangPph', '$IdProject', 'C', '" . (0 - $TotalNilaiPphPakai) . "', '$IdGrHd', '$IdPoHd', 0)
                                                    ");
                } else {
                    $GL_5 = true;
                }
                */

                $GL_4 = true;
                $GL_5 = true;

                //GR
                $GL_6 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$Coa_Gr', '$IdProject', 'C', '$Gt_NilaiDppPakai', '$IdGrHd', '$IdPoHd', 0)
                                                ");

                ///////////////// tr_spk_maintainalat_hd e --> f
                /*
                $q4 = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_finalsewaalat_hd
                                                SET
                                                    StatusSpkSewaHd = 'f'
                                                WHERE
                                                    StatusSpkSewaHd = 'c' AND
                                                    IdSpkSewaHd = '$IdPoHd' AND
                                                    IdProject = '$IdProject'
                                            ");
                */
                $q4 = 'true';

                ///////////////// tr_gr_alat_hd c --> d
                $q5 = mysqli_query($koneksi, "UPDATE
                                                    tr_gr_alat_hd
                                                SET
                                                    StatusGrAlatHd = 'd',
                                                    PostBy = '$UserId',
                                                    PostDate = now()
                                                WHERE
                                                    StatusGrAlatHd = 'c' AND
                                                    IdProject = '$IdProject' AND
                                                    IdGrAlatHd = '$IdGrHd'
                                            ");


                if ($GL_2 == true  and $GL_4 == true and $GL_5 == true and $GL_6 == true and $q4 == true and $q5 == true) {
                    echo "<script>window.alert ('Data berhasil diposting'); document.location.href='../../../../../media?page=c320&$a'; </script>";
                } else {
                    $gagal_GL_26 = mysqli_query($koneksi, "DELETE FROM
                                            tr_gl_dt
                                        WHERE
                                            IdGlHd = '$IdGlHd' AND
                                            IdProject = '$IdProject' AND
                                            NoRefDt = '$IdGrHd'
                                    ");

                    $gagal_GL_1 = mysqli_query($koneksi, "DELETE FROM
                                            tr_gl_hd
                                        WHERE
                                            IdGlHd = '$IdGlHd' AND
                                            NoRef = '$IdGrHd = ' AND
                                            StatusGlHd = 'c' AND
                                            LastUpdateBy = '$UserId'
                                    ");

                    $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                            tr_spk_finalsewaalat_hd
                                                        SET
                                                            StatusSpkSewaHd = 'c'
                                                        WHERE
                                                            StatusSpkSewaHd = 'f' AND
                                                            IdSpkSewaHd = '$IdPoHd' AND
                                                            IdProject = '$IdProject'
                                                    ");

                    $gagal_q5 = mysqli_query($koneksi, "UPDATE
                                                            tr_gr_alat_hd
                                                        SET
                                                            StatusGrAlatHd = 'c',
                                                            PostBy = '$UserId',
                                                            PostDate = now()
                                                        WHERE
                                                            StatusGrAlatHd = 'd' AND
                                                            IdProject = '$IdProject' AND
                                                            IdGrAlatHd = '$IdGrHd'
                                                        ");

                    echo "<script>window.alert ('Data gagal diposting'); document.location.href='../../../../../media?page=c320&$a'; </script>";
                }
            }

            //================> BELI
            if ($TypeTransaksi == 'SBA') {
                //=========> GR Item
                $Gt_GrItems = 0;
                $q1 = mysqli_query($koneksi, "SELECT
                                                tr_gr_alat_dt.KdCoaDetail AS KdCoaDetail_FromSpk,
                                                tr_spk_alatbeli_dt.TotalDpp AS TotalDpp_FromSpk,
                                                tr_spk_alatbeli_dt.IdAssetProject,
                                                tr_spk_alatbeli_dt.NmAsset,
                                                tr_spk_alatbeli_dt.IdMsItemSat,
                                                tr_spk_alatbeli_dt.Qty,
                                                tr_spk_alatbeli_dt.DppSatuan,
                                                tr_spk_alatbeli_dt.Klasifikasi,
                                                tr_gr_alat_dt.IdAssetKat,
                                                tr_gr_alat_dt.QtyTerima
                                            FROM
                                                tr_gr_alat_dt,
                                                tr_spk_alatbeli_dt
                                            WHERE
                                                tr_gr_alat_dt.IdGrAlatHd = '$IdGrHd' AND
                                                tr_spk_alatbeli_dt.IdAlatBeliDt  = tr_gr_alat_dt.IdTransaksiDt
                                            ");
                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                    $KdCoaDetail_FromSpk  = $data_q1['KdCoaDetail_FromSpk'];
                    $Qty = $data_q1['Qty'];
                    $DppSatuan = $data_q1['DppSatuan'];
                    $QtyTerima = $data_q1['QtyTerima'];
                    $TotalGrTerima = $DppSatuan * $QtyTerima;

                    $Gt_GrItems = $Gt_GrItems + $TotalGrTerima;

                    $GL_2 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$KdCoaDetail_FromSpk', '$IdProject', 'D', '$TotalGrTerima', '$IdGrHd', '$IdPoHd', 0)
                                                    ");


                    //=================> add tr_asset_project ==> tgl perolehan = tgl GR
                    $IdAssetProject = $data_q1['IdAssetProject'];
                    $NmAsset =  $data_q1['NmAsset'];
                    $IdMsItemSat =  $data_q1['IdMsItemSat'];
                    $DppSatuan = $data_q1['DppSatuan'];
                    $Klasifikasi = $data_q1['Klasifikasi'];

                    $IdAssetGroup = substr($IdAssetProject, 0, 1);
                    $IdAssetKat = $data_q1['IdAssetKat'];

                    $q6 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_asset_project
                                                        (IdAssetProject, NmAsset, TanggalPerolehan, IdMsItemSat, Qty, HargaPerolehan, NoReferesiPerolehan, IdProject, Klasifikasi, IdAssetGroup, IdAssetKat, StatusAssetProject, LastUpdateBy, LastUpdateDate)
                                                        VALUES
                                                        ('$IdAssetProject', '$NmAsset', '" . date('Y-m-d') . "', '$IdMsItemSat', '$QtyTerima', '$DppSatuan', '$IdPoHd', '$IdProject', '$Klasifikasi', '$IdAssetGroup', '$IdAssetKat', 'a', '$UserId', now())
                                                ");
                }


                //=========> GR Cost
                $Gt_GrAll = 0;
                $q2 = mysqli_query($koneksi, "SELECT
                                                tr_alat_cost_dt.JumlahKotor AS TotalDpp_FromCost,
                                                ms_general_cost.KdCoaDetail AS KdCoaDetail_FromCost
                                            FROM
                                                tr_alat_cost_dt,
                                                ms_general_cost
                                            WHERE
                                                tr_alat_cost_dt.IdSpkAlatbeliHd = '$IdPoHd' AND
                                                tr_alat_cost_dt.IdGeneralCost = ms_general_cost.IdGeneralCost
                                            ");
                $ada_q2 = mysqli_num_rows($q2);

                if ($ada_q2 > 0) {
                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                        $KdCoaDetail_FromCost = $data_q2['KdCoaDetail_FromCost'];
                        $TotalDpp_FromCost = $data_q2['TotalDpp_FromCost'];
                        $Gt_GrAll = $Gt_GrAll + $TotalDpp_FromCost;

                        if ($TotalDpp_FromCost > 0) {
                            $GL_3 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$KdCoaDetail_FromCost', '$IdProject', 'D', '$TotalDpp_FromCost', '$IdGrHd', '$IdPoHd', 0)
                                                    ");
                        } else {
                            $GL_3 = true;
                        }
                    }
                } else {
                    $GL_3 = true;
                }

                //=========> GR ALL
                $Gt_GrAll = $Gt_GrItems + $Gt_GrAll;
                $GL_6 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$Coa_Gr', '$IdProject', 'C', '$Gt_GrAll', '$IdGrHd', '$IdPoHd', 0)
                                                ");


                //=========> tr_spk_alatbeli_hd e --> f
                /*
                $q4 = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_alatbeli_hd
                                                SET
                                                    StatusSpkAlatbeliHd = 'f'
                                                WHERE
                                                    StatusSpkAlatbeliHd = 'c' AND
                                                    IdSpkAlatbeliHd = '$IdPoHd' AND
                                                    IdProject = '$IdProject'
                                                ");
                */
                $q4 = 'true';

                //=========> tr_gr_alat_hd c --> d
                $q5 = mysqli_query($koneksi, "UPDATE
                                                    tr_gr_alat_hd
                                                SET
                                                    StatusGrAlatHd = 'd',
                                                    PostBy = '$UserId',
                                                    PostDate = now()
                                                WHERE
                                                    StatusGrAlatHd = 'c' AND
                                                    IdProject = '$IdProject' AND
                                                    IdGrAlatHd = '$IdGrHd'
                                                ");

                //Complete all
                if ($GL_2 == true and $GL_3 == true and  $GL_6 == true and $q4 == true and $q5 == true) {
                    echo "<script>window.alert ('Data berhasil diposting'); document.location.href='../../../../../media?page=c320&$a'; </script>";
                } else {
                    $gagal_GL_26 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_gl_dt
                                                            WHERE
                                                                IdGlHd = '$IdGlHd' AND
                                                                IdProject = '$IdProject' AND
                                                                NoRefDt = '$IdGrHd'
                                                        ");

                    $gagal_GL_1 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_gl_hd
                                                            WHERE
                                                                IdGlHd = '$IdGlHd' AND
                                                                NoRef = '$IdGrHd = ' AND
                                                                StatusGlHd = 'c' AND
                                                                LastUpdateBy = '$UserId'
                                                        ");

                    $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                                tr_spk_maintainalat_hd
                                                            SET
                                                                StatusSpkAlatMainHd = 'e'
                                                            WHERE
                                                                StatusSpkAlatMainHd = 'f' AND
                                                                IdSpkMainAlatHd = '$IdPoHd' AND
                                                                IdProject = '$IdProject'
                                                            ");

                    $gagal_q5 = mysqli_query($koneksi, "UPDATE
                                                            tr_gr_alat_hd
                                                        SET
                                                            StatusGrAlatHd = 'c',
                                                            PostBy = '$UserId',
                                                            PostDate = now()
                                                        WHERE
                                                            StatusGrAlatHd = 'd' AND
                                                            IdProject = '$IdProject' AND
                                                            IdGrAlatHd = '$IdGrHd'
                                                        ");


                    echo "<script>window.alert ('Data gagal dipostring 1'); document.location.href='../../../../../media?page=c320&$a'; </script>";
                }
            }
        } else {
            $gagal_GL_1 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_gl_hd
                                                    WHERE
                                                        IdGlHd = '$IdGlHd' AND
                                                        NoRef = '$IdGrHd = ' AND
                                                        StatusGlHd = 'c' AND
                                                        LastUpdateBy = '$UserId'
                                                ");
            echo "<script>window.alert ('Data gagal dipostring'); document.location.href='../../../../../media?page=c320&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena Status sudah berubah'); document.location.href='../../../../../media?page=c320&$a'; </script>";
    }
}

//REVOKE
else if (isset($_POST['Save_Revoke'])) {
    //belum add payment
    if ($StatusGrAlatHd == 'd') {
        //Cek jublah penerimaan alat
        $Cek1 = mysqli_query($koneksi, "SELECT
                                            IdGrAlatDt 
                                        FROM
                                            tr_gr_alat_dt
                                        WHERE
                                            IdGrAlatHd = '$IdGrHd' 
                                        ");
        $JumlahDataCek1 = mysqli_num_rows($Cek1);

        //echo 'JumlahDataCek1 = ' . $JumlahDataCek1 . '<br>';

        //membalikan status spk

        //====> BELI
        if ($TypeTransaksi == 'SBA') {
            //Hapus tr_asset_project == a
            $qBeli_1 = mysqli_query($koneksi, "SELECT
                                                    IdTrAsset
                                                FROM
                                                    tr_asset_project
                                                WHERE
                                                    NoReferesiPerolehan = '$IdPoHd' AND
                                                    StatusAssetProject = 'a'
                                                ");
            $JumlahData_Beli1 = mysqli_num_rows($qBeli_1);

            if ($JumlahData_Beli1 == $JumlahDataCek1) {
                $qBeli_2 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_asset_project
                                                    WHERE
                                                        NoReferesiPerolehan = '$IdPoHd' AND
                                                        StatusAssetProject = 'a'
                                                ");

                if ($qBeli_2 == true) {
                    //tr_spk_alatbeli_hd   f ---> c
                    $qBeli_3 = mysqli_query($koneksi, "UPDATE
                                                            tr_spk_alatbeli_hd
                                                        SET
                                                            StatusSpkAlatbeliHd = 'c'
                                                        WHERE
                                                            StatusSpkAlatbeliHd = 'f' AND
                                                            IdSpkAlatbeliHd  = '$IdPoHd'
                                                    ");

                    if ($qBeli_3 == true) {
                        $lanjut_2 = 'Oke';
                    } else {
                        $gagal_qBeli_3 = mysqli_query($koneksi, "UPDATE
                                                                    tr_spk_alatbeli_hd
                                                                SET
                                                                    StatusSpkAlatbeliHd = 'f'
                                                                WHERE
                                                                    StatusSpkAlatbeliHd = 'c' AND
                                                                    IdSpkAlatbeliHd  = '$IdPoHd' 
                                                            ");
                        echo "<script>window.alert ('Transaksi gagal, silahkan ulangi kembali'); document.location.href='../../../../../media?page=c320&$a'; </script>";
                    }
                } else {
                    echo "<script>window.alert ('Transaksi gagal, silahkan ulangi kembali'); document.location.href='../../../../../media?page=c320&$a'; </script>";
                }
            } else {
                echo "<script>window.alert ('Asset management sudah diposting. Silahkan unpost asset management dulu sebelum melanjutkan transaksi ini !'); document.location.href='../../../../../media?page=c320&$a'; </script>";
            }
        }

        //====> SEWA
        else if ($TypeTransaksi == 'SSA') {
            $q3_Sewa = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_finalsewaalat_hd
                                                SET
                                                    StatusSpkSewaHd = 'c'
                                                WHERE
                                                    StatusSpkSewaHd = 'f' AND
                                                    IdSpkSewaHd  = '$IdPoHd' 
                                            ");
            if ($q3_Sewa == true) {
                $lanjut_2 = 'Oke';
            } else {
                $ggal_q3_Sewa = mysqli_query($koneksi, "UPDATE
                                                                tr_spk_finalsewaalat_hd
                                                            SET
                                                                StatusSpkSewaHd = 'f'
                                                            WHERE
                                                                StatusSpkSewaHd = 'c' AND
                                                                IdSpkSewaHd  = '$IdPoHd' 
                                                        ");

                echo "<script>window.alert ('Transaksi gagal. Silahkan ulangi kembali !'); document.location.href='../../../../../media?page=c320&$a'; </script>";
            }
        }

        //====> MAINTAIN
        else if ($TypeTransaksi == 'SMA') {
            $q3_Main = mysqli_query($koneksi, "UPDATE
                                                    tr_spk_maintainalat_hd
                                                SET
                                                    StatusSpkAlatMainHd = 'e'
                                                WHERE
                                                    StatusSpkAlatMainHd = 'f' AND
                                                    IdSpkMainAlatHd   = '$IdPoHd' 
                                            ");
            if ($q3_Main == true) {
                $lanjut_2 = 'Oke';
            } else {
                $ggal_q3_Main = mysqli_query($koneksi, "UPDATE
                                                                tr_spk_maintainalat_hd
                                                            SET
                                                                StatusSpkAlatMainHd = 'f'
                                                            WHERE
                                                                StatusSpkAlatMainHd = 'e' AND
                                                                IdSpkMainAlatHd  = '$IdPoHd' 
                                                        ");

                echo "<script>window.alert ('Transaksi gagal. Silahkan ulangi kembali !'); document.location.href='../../../../../media?page=c320&$a'; </script>";
            }
        }


        if ($lanjut_2 == 'Oke') {
            //====> Create no jurnal
            //================> MEMNUAT NOMOR GL
            $SetNoDoc = 'TGL';
            $tgl = date('y/m');
            $query = mysqli_query($koneksi, "SELECT MAX(IdGlHd) as maxid FROM  tr_gl_hd WHERE IdGlHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -4);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdGlHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);
            
            //tgl jurnal asal untuk jurnal void
            $q000 = mysqli_query($koneksi, "SELECT
                                                    tr_gl_hd.TglGlHd as TglGlHd_Asal
                                                FROM
                                                    tr_gl_hd
                                                WHERE
                                                    tr_gl_hd.NoRef = '$IdGrHd' AND
                                                    tr_gl_hd.StatusGlHd = 'c' AND
                                                    tr_gl_hd.KetGlHd = 'Good Receiving Alat'
                                                ");
            $data_q000 = mysqli_fetch_assoc($q000);
            $TglGlHd_Asal = $data_q000['TglGlHd_Asal'];


            //INSERT INDUK HD
            $GL_1 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_hd
                                                (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$TglGlHd_Asal', '$IdGrHd', 'y', 'Revoke Good Receiving Alat', 'c', '$UserId', now(), '$UserId', now(), 0)
                                            ");


            //===> MENGAMBIL JURNAL
            $qJurnalAwal = mysqli_query($koneksi, "SELECT
                                                        tr_gl_dt.KdCoaDetail AS KdCoaDetailAwal,
                                                        tr_gl_dt.Posisi AS PosisiAwal,
                                                        tr_gl_dt.NilaiDt AS NilaiDtAwal
                                                    FROM
                                                        tr_gl_hd,
                                                        tr_gl_dt
                                                    WHERE
                                                        tr_gl_hd.NoRef = '$IdGrHd' AND
                                                        tr_gl_hd.StatusGlHd = 'c' AND
                                                        tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd
                                                    ");
            $JumlahJurnalAwal = mysqli_num_rows($qJurnalAwal);
            $Berhasil_Gl2 = 0;

            while ($data_qJurnalAwal = mysqli_fetch_assoc($qJurnalAwal)) {
                $KdCoaDetailAwal = $data_qJurnalAwal['KdCoaDetailAwal'];
                $PosisiAwal = $data_qJurnalAwal['PosisiAwal'];
                $NilaiDtAwal = $data_qJurnalAwal['NilaiDtAwal'];

                if ($PosisiAwal == 'C') {
                    $PosisiAkhir = 'D';
                } else {
                    $PosisiAkhir = 'C';
                }

                //MEMBALIKAN JURNAL
                $GL_2 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$KdCoaDetailAwal', '$IdProject', '$PosisiAkhir', '$NilaiDtAwal', '$IdGrHd', '$IdGrHd', 0)
                                                ");
                if ($GL_2 == true) {
                    $Berhasil_Gl2++;
                }
            }

            if ($Berhasil_Gl2 == $JumlahJurnalAwal and $GL_1 == true) {
                //tr_gr_alat_hd   d --> c
                $RubahGra = mysqli_query($koneksi, "UPDATE
                                                        tr_gr_alat_hd
                                                    SET
                                                        StatusGrAlatHd = 'v'
                                                    WHERE
                                                        StatusGrAlatHd = 'd' AND
                                                        IdGrAlatHd = '$IdGrHd'
                                                    ");
                if ($RubahGra == true) {
                    echo "<script>window.alert ('Transaksi berhasil direvoke'); document.location.href='../../../../../media?page=c320&$a'; </script>";
                } else {
                    //gagal rubah gra
                    $Gagal_RubahGra = mysqli_query($koneksi, "UPDATE
                                                                    tr_gr_alat_hd
                                                                SET
                                                                    StatusGrAlatHd = 'd'
                                                                WHERE
                                                                    StatusGrAlatHd = 'v' AND
                                                                    IdGrAlatHd = '$IdGrHd'
                                                                ");

                    $gagal_GL_1 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_gl_hd
                                                            WHERE
                                                                IdGlHd = '$IdGlHd' AND
                                                                NoRef = '$IdGrHd = ' AND
                                                                StatusGlHd = 'c' AND
                                                                LastUpdateBy = '$UserId'
                                                        ");

                    $gagal_GL_1 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_gl_dt
                                                            WHERE
                                                                IdGlHd = '$IdGlHd' AND
                                                                IdProject = '$IdProject' AND
                                                                NoRefDt = '$IdGrHd'
                                                            ");

                    //gagal beli
                    if ($TypeTransaksi == 'SBA') {
                        $gagal_qBeli_3 = mysqli_query($koneksi, "UPDATE
                                                                        tr_spk_alatbeli_hd
                                                                    SET
                                                                        StatusSpkAlatbeliHd = 'f'
                                                                    WHERE
                                                                        StatusSpkAlatbeliHd = 'c' AND
                                                                        IdSpkAlatbeliHd  = '$IdPoHd' 
                                                                ");
                    }

                    echo "<script>window.alert ('Transakasi gagal. Silahkan ulangi kembali 1'); document.location.href='../../../../../media?page=c320&$a'; </script>";
                }
            } else {
                //gagal jurnal
                $gagal_GL_1 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_gl_hd
                                                        WHERE
                                                            IdGlHd = '$IdGlHd' AND
                                                            NoRef = '$IdGrHd = ' AND
                                                            StatusGlHd = 'c' AND
                                                            LastUpdateBy = '$UserId'
                                                    ");

                $gagal_GL_1 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_gl_dt
                                                        WHERE
                                                            IdGlHd = '$IdGlHd' AND
                                                            IdProject = '$IdProject' AND
                                                            NoRefDt = '$IdGrHd'
                                                        ");

                //gagal beli
                if ($TypeTransaksi == 'SBA') {
                    $gagal_qBeli_3 = mysqli_query($koneksi, "UPDATE
                                                                    tr_spk_alatbeli_hd
                                                                SET
                                                                    StatusSpkAlatbeliHd = 'f'
                                                                WHERE
                                                                    StatusSpkAlatbeliHd = 'c' AND
                                                                    IdSpkAlatbeliHd  = '$IdPoHd' 
                                                            ");
                }

                echo "<script>window.alert ('Transakasi gagal. Silahkan ulangi kembali 2'); document.location.href='../../../../../media?page=c320&$a'; </script>";
            }
        }
    }

    //sudah add payument
    else if ($StatusGrAlatHd == 'e') {
        echo "<script>window.alert ('Transaksi ini sudah ada payment. Silahkan hapus dulu pembayarannya baru dapat melanjukan transaksi ini'); document.location.href='../../../../../media?page=c320&$a'; </script>";
    }
}
