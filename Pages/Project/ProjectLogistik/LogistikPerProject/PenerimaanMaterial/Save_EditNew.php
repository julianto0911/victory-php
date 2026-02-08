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


//save data edit
$IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_edit']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_edit']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_edit']));
$IdGrHd  = mysqli_real_escape_string($koneksi, trim($_POST['IdGrHd_edit']));

$a = ('detail_1=' . $IdProject . '&detail_2=1&detail_5=0&detail_6=' . $IdGrHd);

if (isset($_POST['Save_EditNew'])) {
    //cek status tr_gr_hd == a
    $q101 = mysqli_query($koneksi, "SELECT
                                                StatusGrHd
                                            FROM
                                                tr_gr_hd
                                            WHERE
                                                IdGrHd = '" . $IdGrHd . "' AND
                                                IdPoHd = '" . $IdPoHd . "' AND
                                                IdProject = '" . $IdProject . "' AND
                                                IdSupplier = '" . $IdSupplier . "'     
                                        ");
    $data_q101 = mysqli_fetch_assoc($q101);
    $StatusGrHd = $data_q101['StatusGrHd'];

    if ($StatusGrHd == 'a') {

        $JumlahData = mysqli_real_escape_string($koneksi, trim($_POST['JumlahData']));
        $FotoSuratJalan  = mysqli_real_escape_string($koneksi, trim($_POST['FotoSuratJalan_edit']));

        //surat jalan
        $TglSj = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglSj_FormEdit'])));
        $NoSj = mysqli_real_escape_string($koneksi, trim($_POST['NoSj_FormEdit']));

        $Doc_1 = basename($_FILES['Doc1_FormEdit']['name']);
        if ($IdSupplier != '' and $IdProject != '' and $IdPoHd != '' and $JumlahData > 0) {
            if ($Doc_1) {
                if ((file_exists("../../../../../UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject")) && (is_dir("../../../../../UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject"))) {
                    //folder sudah ada
                    $BuatFolder = true;
                } else {
                    $BuatFolder = mkdir("../../../../../UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject", 0777, true);
                }

                //dovument surat jalan diisi
                $pathTujuan_fotoDoc = "../../../../../UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject/";
                $RandomDate_doc_1 = date('dmYHis');

                $target_Doc_1 = $RandomDate_doc_1 . '_' . $Doc_1;

                $imageUploadPath_1 = $pathTujuan_fotoDoc . $target_Doc_1;
                $fileType_1 = pathinfo($imageUploadPath_1, PATHINFO_EXTENSION);
                $imageTemp_1 = $_FILES["Doc1_FormEdit"]["tmp_name"];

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

                //delete surat jalan lama
                $FileHapus_Sj = $pathTujuan_fotoDoc . $FotoSuratJalan;
                unlink($FileHapus_Sj);
            } else {
                $target_Doc_1 = $FotoSuratJalan;
            }

            //update tr_gr_hd
            $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_gr_hd
                                        SET
                                            Doc1 = '" . $target_Doc_1 . "',
                                            LastUpdateBy = '" . $UserId . "',
                                            LastUpdateDate = now(),
                                            TglSuratJalan = '" . $TglSj . "',
                                            NoSuratJalan = '" . $NoSj . "'
                                        WHERE
                                            IdGrHd  = '" . $IdGrHd . "' AND
                                            IdPoHd = '" . $IdPoHd . "'
                                        ");



            if ($q2) {
                //cek detail input
                $pathTujuan_fotobarang = "../../../../../UploadFile/Logistik/PenerimaanMaterial/Barang/$IdProject/";
                $Berhasil_q1 = 0;

                for ($i = 1; $i <= $JumlahData; $i++) {
                    $IdPoDt = mysqli_real_escape_string($koneksi, trim($_POST['IdPoDt-' . $i]));
                    $IdBarang_FormAdd = mysqli_real_escape_string($koneksi, trim($_POST['IdBarang_FormAdd-' . $i]));
                    $QtyTerima = mysqli_real_escape_string($koneksi, trim($_POST['QtyTerima-' . $i]));
                    $FotoBarang1 =  $_FILES['FotoBarang-' . $i]['name'];
                    $Qty_backOrder = mysqli_real_escape_string($koneksi, trim($_POST['Qty_backOrder-' . $i]));
                    $FotoBarang_ThisGr  = mysqli_real_escape_string($koneksi, trim($_POST['FotoBarang_ThisGr-' . $i]));
                    $IdGrDt_ThisGr  = mysqli_real_escape_string($koneksi, trim($_POST['IdGrDt_ThisGr-' . $i]));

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

                        //delete surat jalan lama
                        $FileHapus_Fb = $pathTujuan_fotobarang . $FotoBarang_ThisGr;
                        unlink($FileHapus_Fb);
                    } else {
                        $lanjutBarang = 'Lanjut';
                        $target = $FotoBarang_ThisGr;
                    }

                    if ($lanjutBarang == 'Lanjut') {
                        $q1 = mysqli_query($koneksi, "UPDATE
                                                        tr_gr_dt
                                                    SET
                                                        QtyTerima = '" . $QtyTerima . "',
                                                        FotoBarang = '" . $target . "',
                                                        LastUpdateBy = '" . $UserId . "',
                                                        LastUpdateDate = now()
                                                    WHERE
                                                        IdGrHd = '" . $IdGrHd . "' AND
                                                        IdGrDt  = '" . $IdGrDt_ThisGr . "' AND
                                                        StatusGrDt = 'a'
                                                ");
                        if ($q1) {
                            $Berhasil_q1++;
                        } else {
                            $Berhasil_q1--;
                        }
                    }
                }


                if ($JumlahData == $Berhasil_q1) {
                    echo "<script>window.alert ('Data berhasil diedit'); document.location.href='../../../../../media?page=c227&$a'; </script>";
                } else {
                    echo "<script>window.alert ('transaksi gagal. Silahkan ulangi kembali'); document.location.href='../../../../../media?page=c227&$a'; </script>";
                }
            } else {
                echo "<script>window.alert ('transaksi gagal. Silahkan ulangi kembali'); document.location.href='../../../../../media?page=c227&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('transaksi gagal karena tidak ada po yang dipilih. Silahkan ulangi kembali'); window.history.back();</script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status po sudah berubah. Silahkan ulangi kembali'); document.location.href='../../../../../media?page=c227&$a'; </script>";
    }
}

//==============> SUBMIT DATA
if (isset($_POST['Save_SumbitNew'])) {
    //cek status tr_gr_hd == a
    $q101 = mysqli_query($koneksi, "SELECT
                                        StatusGrHd
                                    FROM
                                        tr_gr_hd
                                    WHERE
                                        IdGrHd = '" . $IdGrHd . "' AND
                                        IdPoHd = '" . $IdPoHd . "' AND
                                        IdProject = '" . $IdProject . "' AND
                                        IdSupplier = '" . $IdSupplier . "' 
                                ");
    $data_q101 = mysqli_fetch_assoc($q101);
    $StatusGrHd = $data_q101['StatusGrHd'];

    if ($StatusGrHd == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            //update  tr_gr_hd a ==> e
            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_gr_hd
                                            SET
                                                StatusGrHd = 'e',
                                                LastUpdateBy = '" . $UserId . "',
                                                LastUpdateDate = now()
                                            WHERE
                                                IdGrHd = '" . $IdGrHd . "' AND
                                                IdPoHd = '" . $IdPoHd . "' AND
                                                IdProject = '" . $IdProject . "' AND
                                                IdSupplier = '" . $IdSupplier . "' AND
                                                StatusGrHd = 'a'
                                        ");
            if ($q3) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Transaksi berhasil disubmit.'); document.location.href='../../../../../media?page=c227&$a'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaksi gagal. Silahkan ulangi kembali'); document.location.href='../../../../../media?page=c227&$a'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaksi gagal karena status po sudah berubah. Silahkan ulangi kembali'); document.location.href='../../../../../media?page=c227&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status po sudah berubah. Silahkan ulangi kembali'); document.location.href='../../../../../media?page=c227&$a'; </script>";
    }
}

//reopen submit
if (isset($_POST['Save_Reopen'])) {
    //cek status tr_gr_hd == e
    $q101 = mysqli_query($koneksi, "SELECT
                                        StatusGrHd
                                    FROM
                                        tr_gr_hd
                                    WHERE
                                        IdGrHd = '" . $IdGrHd . "' AND
                                        IdPoHd = '" . $IdPoHd . "' AND
                                        IdProject = '" . $IdProject . "' AND
                                        IdSupplier = '" . $IdSupplier . "' 
                                ");
    $data_q101 = mysqli_fetch_assoc($q101);
    $StatusGrHd = $data_q101['StatusGrHd'];

    if ($StatusGrHd == 'e') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            //update  tr_gr_hd a ==> e
            $q3 = mysqli_query($koneksi, "UPDATE
                                            tr_gr_hd
                                        SET
                                            StatusGrHd = 'a',
                                            LastUpdateBy = '" . $UserId . "',
                                            LastUpdateDate = now()
                                        WHERE
                                            IdGrHd = '" . $IdGrHd . "' AND
                                            IdPoHd = '" . $IdPoHd . "' AND
                                            IdProject = '" . $IdProject . "' AND
                                            IdSupplier = '" . $IdSupplier . "' AND
                                            StatusGrHd = 'e'
                                    ");
            if ($q3) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Transaksi berhasil dibuka kembali.'); document.location.href='../../../../../media?page=c227&$a'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaksi gagal. Silahkan ulangi kembali'); document.location.href='../../../../../media?page=c227&$a'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaksi gagal karena status po sudah berubah. Silahkan ulangi kembali'); document.location.href='../../../../../media?page=c227&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status po sudah berubah. Silahkan ulangi kembali'); document.location.href='../../../../../media?page=c227&$a'; </script>";
    }
}

//Posting 
if (isset($_POST['Save_Posting'])) {
    //mengecek status tr_gr_hd == e
    $q101  = mysqli_query($koneksi, "SELECT
                                    tr_gr_hd.StatusGrHd,
                                    tr_po_hd.Ppn AS PpnId,
                                    tr_po_hd.PphId,
                                    tr_po_hd.TotalDppCost,
                                    tr_po_hd.TotalPpnCost,
                                    tr_po_hd.TotalCost,
                                    tr_po_hd.IdProject AS IdProjectAsliPo
                                FROM
                                    tr_gr_hd
                                    JOIN tr_po_hd ON tr_gr_hd.IdPoHd = tr_po_hd.IdPoHd
                                WHERE
                                    tr_gr_hd.IdGrHd = '" . $IdGrHd . "' AND
                                    tr_gr_hd.IdProject = '" . $IdProject . "' 
                                ");
    $data_q101 = mysqli_fetch_array($q101);
    $StatusGrHd = $data_q101['StatusGrHd'];
    $PpnId  = $data_q101['PpnId'];
    $PphId  = $data_q101['PphId'];

    $TotalDppCost = $data_q101['TotalDppCost'];
    $TotalPpnCost = $data_q101['TotalPpnCost'];
    $TotalCost = $data_q101['TotalCost'];

    $IdProjectAsliPo = $data_q101['IdProjectAsliPo']; //IdOwner
    $IdOwner = $IdProjectAsliPo;

    if ($StatusGrHd == 'e') {
        $q30 = mysqli_query($koneksi, "SELECT
                                            IdGrHd
                                        FROM
                                            tr_gr_hd
                                        WHERE
                                            IdPoHd = '" . $IdPoHd . "' AND
                                            IdProject = '" . $IdProject . "' AND
                                            StatusGrHd in ('b','c') AND
                                            IdSupplier = '" . $IdSupplier . "'
                                        ");

        $AdaPenerimaanPartial = mysqli_num_rows($q30);



        if ($AdaPenerimaanPartial == 0) {
            //fresh penerimaan
            include 'Save_Posting_Pm_Fresh.php';
        } else {
            //penerimaan partial
            include 'Save_Posting_Pm_Partial.php';
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal. Silahkan ulangi kembali'); document.location.href='../../../../../media?page=c227&$a'; </script>";
    }
}


//revoke
if (isset($_POST['Save_Revoke'])) {

    //echo 'IdGrHd = ' . $IdGrHd . '<br>';

    //========> 1. cek status  tr_gr_hd == b
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_gr_hd.StatusGrHd,
                                        tr_po_hd.Idproject AS IdOwner
                                    FROM
                                        tr_gr_hd
                                        JOIN tr_po_hd ON tr_gr_hd.IdPoHd = tr_po_hd.IdPoHd
                                    WHERE
                                        tr_gr_hd.IdGrHd  = '$IdGrHd'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusGrHd = $data_q1['StatusGrHd'];
    $IdOwner = $data_q1['IdOwner'];

    //echo 'StatusGrHd = ' . $StatusGrHd . '<br>';

    if ($StatusGrHd == 'b') {
        //=======> 1.cek stock card
        $JumlahLanjut2 = true;
        $q2 = mysqli_query($koneksi, "SELECT
                                            tr_gr_dt.IdBarang,
                                            tr_gr_dt.QtyTerima
                                        FROM
                                            tr_gr_dt
                                        WHERE
                                            IdGrHd = '$IdGrHd'
                                    ");
        $JumlahBarangQ2 = mysqli_num_rows($q2);

        while ($data_q2 = mysqli_fetch_assoc($q2)) {
            $IdBarang = $data_q2['IdBarang'];
            $QtyTerima  = $data_q2['QtyTerima'];

            //echo 'IdBarang = ' . $IdBarang . '<br>';
            //echo 'QtyTerima = ' . $QtyTerima . '<br>';

            $q21 = mysqli_query($koneksi, "SELECT
                                                SUM(Qty) AS Qoh
                                            FROM
                                                rpt_stockcard
                                            WHERE
                                                IdBarang = '$IdBarang' AND
                                                IdProject = '$IdProject' AND
                                                IdOwner = '$IdOwner'
                                        ");

            $data_q21 = mysqli_fetch_assoc($q21);
            $Qoh = $data_q21['Qoh'];

            /*
            echo '$IdBarang = ' . $IdBarang . '<br>';
            echo '$QtyTerima = ' . $QtyTerima . '<br>';
            echo 'Qoh = ' . $Qoh . '<br>';
            echo '$IdProject Loc= ' . $IdProject . '<br>';
            echo '$IdOwner= ' . $IdOwner . '<br>';
            */
            

            if ($QtyTerima > $Qoh) {
                $JumlahLanjut2 = false;
                break;
            }
        }

        
        if ($JumlahLanjut2) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                //=========> 2.NEW JURNAL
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
                $IdGlHd_New = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

                $q000 = mysqli_query($koneksi, "SELECT
                                                        tr_gl_hd.TglGlHd as TglGlHd_Asal
                                                    FROM
                                                        tr_gl_hd
                                                    WHERE
                                                        tr_gl_hd.NoRef = '$IdGrHd' AND
                                                        tr_gl_hd.StatusGlHd = 'c' AND
                                                        tr_gl_hd.KetGlHd = 'Good Receiving'
                                                    ");
                $data_q000 = mysqli_fetch_assoc($q000);
                $TglGlHd_Asal = $data_q000['TglGlHd_Asal'];

                $q31 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_hd
                                                    (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd_New', '$TglGlHd_Asal', '$IdGrHd', 'y', 'GR Revoke', 'c', '$UserId', now(), '$UserId', now(), 0)
                                                ");

                //==========> 3. tr_po_hd & tr_po_dt
                $q6 = mysqli_query($koneksi, "SELECT
                                                    StatusPoHd as StatusPoHd_Asal
                                                FROM
                                                    tr_po_hd
                                                WHERE
                                                    IdPoHd = '$IdPoHd' AND
                                                    IdSupplier = '$IdSupplier' 
                                            ");
                $data_q6 = mysqli_fetch_assoc($q6);
                $StatusPoHd_Asal = $data_q6['StatusPoHd_Asal'];

                $q4 = mysqli_query($koneksi, "UPDATE
                                                    tr_po_hd
                                                SET
                                                    StatusPoHd = 'e',
                                                    LastUpdateBy = '$UserId',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    IdPoHd = '$IdPoHd' AND
                                                    IdSupplier = '$IdSupplier' 
                                            ");

                //TEST 2 awalnya StatusPoDt = 'b' --> StatusPoDt = 'a'
                $q5 = mysqli_query($koneksi, "UPDATE
                                                    tr_po_dt
                                                SET
                                                    StatusPoDt = 'a'
                                                WHERE
                                                    IdPoHd = '$IdPoHd'
                                            ");


                //tr_po_request_dt
                $JumlahBerhasilQ9 = true;
                $q7 = mysqli_query($koneksi, "SELECT
                                                    tr_gr_dt.IdBarang AS IdBarang_Asal,
                                                    tr_gr_dt.QtyTerima AS QtyTerima_Asal
                                                FROM
                                                    tr_gr_dt
                                                WHERE
                                                    IdGrHd = '$IdGrHd'
                                            ");


                while ($data_q7 = mysqli_fetch_assoc($q7)) {
                    $IdBarang_Asal = $data_q7['IdBarang_Asal'];
                    $QtyTerima_Asal = $data_q7['QtyTerima_Asal'];

                    $q8 = mysqli_query($koneksi, "SELECT
                                                            QtySupply
                                                        FROM
                                                            tr_po_request_dt
                                                        WHERE
                                                            IdPoHd = '$IdPoHd' and
                                                            IdBarang = '$IdBarang_Asal'
                                                    ");
                    $data_q8 = mysqli_fetch_assoc($q8);
                    $QtySupply = $data_q8['QtySupply'];

                    $QtySupplyNew = $QtySupply - $QtyTerima_Asal;

                    //TEST 1 awalnya StatusPoReq = 'f' --> StatusPoReq = 'c'
                    $q9 = mysqli_query($koneksi, "UPDATE
                                                        tr_po_request_dt
                                                    SET
                                                        QtySupply = '$QtySupplyNew',
                                                        StatusPoReq = 'c'
                                                    WHERE
                                                        IdPoHd = '$IdPoHd' AND
                                                        IdBarang = '$IdBarang_Asal'
                                                ");

                    if (!$q9) {
                        $JumlahBerhasilQ9 = false;
                        break;
                    }
                }

                //tr_gr_hd
                $q10 = mysqli_query($koneksi, "UPDATE
                                                    tr_gr_hd
                                                SET
                                                    StatusGrHd = 'v',
                                                    LastUpdateBy = '$UserId',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    IdPoHd = '$IdPoHd' AND
                                                    IdGrHd = '$IdGrHd' AND
                                                    StatusGrHd = 'b'
                                            ");

                //========> 6. STOCKCARD
                //helper func tambah ini
                function fixFloat($val, $epsilon = 0.0000001)
                {
                    $val = round($val, 4);
                    return (abs($val) < $epsilon) ? 0 : $val;
                }
                                
                
                //new row 
                $InsertOk = true;
                $TotalPersediaan = 0;
                $q12 = mysqli_query($koneksi, "SELECT
                                                    IdBarang AS IdBarangSc_Asal,
                                                    Qty AS QtySc_Asal
                                                FROM
                                                    rpt_stockcard
                                                WHERE
                                                    DocNo = '$IdGrHd' AND
                                                    KeluarMasuk = 'i' AND
                                                    IdProject = '$IdProject' AND
                                                    IdOwner = '$IdOwner'
                                            ");
                while ($data_q12 = mysqli_fetch_assoc($q12)) {
                    $IdBarangSc_Asal = $data_q12['IdBarangSc_Asal'];
                    $QtyKeluar = $data_q12['QtySc_Asal'];

                    //echo 'IdBarangSc_Asal = ' . $IdBarangSc_Asal . '<br>';
                    //echo 'QtyKeluar = ' . $QtyKeluar . '<br>';

                    // Ambil semua batch masuk (FIFO) sekaligus
                    $qIn = mysqli_query($koneksi, "SELECT IdStockcard, Qty, Hpp
                                                    FROM rpt_stockcard
                                                    WHERE IdBarang = '$IdBarangSc_Asal'
                                                    AND IdOwner = '$IdOwner'
                                                    AND KeluarMasuk = 'i'
                                                    ORDER BY IdStockcard ASC
                                                ");
                    $inBatches = mysqli_fetch_all($qIn, MYSQLI_ASSOC);

                    // Ambil semua total keluar per batch (hanya 1 query)
                    $qOutMap = mysqli_query($koneksi, "SELECT BatchId, SUM(ABS(Qty)) AS TotalKeluar
                                                        FROM rpt_stockcard
                                                        WHERE IdBarang = '$IdBarangSc_Asal'
                                                        AND IdOwner = '$IdOwner'
                                                        AND KeluarMasuk = 'o'
                                                        GROUP BY BatchId
                                                    ");
                    $keluarMap = [];
                    while ($row = mysqli_fetch_assoc($qOutMap)) {
                        $keluarMap[$row['BatchId']] = $row['TotalKeluar'];
                    }


                    foreach ($inBatches as $in) {
                        if ($QtyKeluar <= 0) break;

                        $BatchId = $in['IdStockcard'];
                        $Hpp = $in['Hpp'];
                        
                        //$Sisa = $in['Qty'] - ($keluarMap[$BatchId] ?? 0);
                        $Sisa = fixFloat($in['Qty'] - ($keluarMap[$BatchId] ?? 0)); //ganti ini

                        if ($Sisa <= 0) continue;

                        $pakai = min($QtyKeluar, $Sisa);
                        $QtyKeluar -= $pakai;

                        //Insert keluaran baru (FIFO)
                        $insert = mysqli_query($koneksi, "
                                                INSERT INTO rpt_stockcard
                                                (TglRecord, IdBarang, IdProject, KeluarMasuk, Qty, Hpp, StatusFifo, DocNo, SisaQty,LastUpdateBy, LastUpdateDate, IdOwner, BatchId)
                                                VALUES
                                                (NOW(), '$IdBarangSc_Asal', '$IdProject', 'o', -$pakai, '$Hpp', 'y', '$IdGrHd', 0, '$UserId', NOW(), '$IdOwner', '$BatchId')
                                            ");

                        //insert gl dt
                        $TotalBiayaOrInv = $pakai * $Hpp;
                        $TotalPersediaan += $TotalBiayaOrInv;

                        $q3 = mysqli_query($koneksi, "SELECT
                                                            tr_gl_dt.KdCoaDetail AS KdCoa_Asal,
                                                            tr_gl_dt.Posisi AS Posisi_Asal,
                                                            tr_gl_dt.NilaiDt AS NilaiDt_Asal,
                                                            tr_gl_dt.IdProject AS IdProject_Asal
                                                        FROM
                                                            tr_gl_dt
                                                            JOIN tr_gl_hd ON tr_gl_dt.IdGlHd = tr_gl_hd.IdGlHd
                                                        WHERE
                                                            tr_gl_hd.NoRef = '$IdGrHd' AND
                                                            tr_gl_hd.StatusGlHd = 'c' AND
                                                            tr_gl_hd.KetGlHd = 'Good Receiving'
                                                        ");
                        $Berhasil_q32 = true;
                        while ($data_q3 = mysqli_fetch_assoc($q3)) {
                            $KdCoa_Asal = $data_q3['KdCoa_Asal'];
                            $Posisi_Asal = $data_q3['Posisi_Asal'];
                            $NilaiDt_Asal = $data_q3['NilaiDt_Asal'];
                            $IdProject_Asal = $data_q3['IdProject_Asal'];

                            if ($Posisi_Asal == 'D') {
                                $Posisi_New = 'C';
                            } else {
                                $Posisi_New = 'D';
                            }

                            $q32 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd_New', '$KdCoa_Asal', '$IdOwner', '$Posisi_New', '$TotalBiayaOrInv', '$IdGrHd', 'GR Revoke', 0)
                                                ");

                            if (!$q32) {
                                $Berhasil_q32 = false;
                                break;
                            }
                        }



                        if (!$insert && !$Berhasil_q32) {
                            $InsertOk = false;
                            break;
                        }

                        error_log("FIFO keluar: Barang=$IdBarang, Batch=$BatchId, Qty=$pakai, HPP=$Hpp");
                    }

                    if ($QtyKeluar > 0) {
                        error_log("⚠️ Stok tidak cukup untuk Barang $IdBarang (Kurang $QtyKeluar)");
                    }


                    if (!$InsertOk) break;
                }


                if ($q31 && $q4 && $q5 && $JumlahBerhasilQ9 && $q10 && $InsertOk) {
                    mysqli_commit($koneksi);
                    echo "<script>window.alert ('Transaksi berhasil di revoke'); document.location.href='../../../../../media?page=c227&$a'; </script>";
                } else {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Transaction failed. Please try again'); document.location.href='../../../../../media?page=c227&$a'; </script>";
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again'); document.location.href='../../../../../media?page=c227&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Stock Barang tidak mencukupi untuk transaksi ini. Silahkan cek kartu stock'); document.location.href='../../../../../media?page=c227&$a'; </script>";
        }
        
    } else {
        echo "<script>window.alert ('Transaction failed because the data status has changed'); document.location.href='../../../../../media?page=c227&$a'; </script>";
    }
}
