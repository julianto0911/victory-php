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

//echo 'UserId = ' . $UserId . '<br>';

//DETAIL BARANG

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/CompressImage.php');


date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));
$IdProjectStockOut = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectStockOut']));
$TabWindow = 2;
$IdTaskHd = 0;

//content
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['IdEmployee']));
$FotoPengambilan = $_FILES['FotoPengambilan']['name'];
$KetHeader  = mysqli_real_escape_string($koneksi, trim($_POST['KetHeader']));

$JumlahDataDetailCek  = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataDetailCek']));

//cek status
$q1 = mysqli_query($koneksi, "SELECT
                                    StatusStockOut,
                                    FotoPengambil as FotoPengambilCek,
                                    IdEmployee AS IdEmployeeCek
                                FROM
                                    tr_stockout_hd
                                WHERE
                                    IdProjectStockOut = '" . $IdProjectStockOut . "' AND
                                    IdProject = '" . $IdProject . "'
                                ");

$data_q1 = mysqli_fetch_assoc($q1);
$StatusStockOut = $data_q1['StatusStockOut'];
$FotoPengambilCek = $data_q1['FotoPengambilCek'];
$IdEmployeeCek = $data_q1['IdEmployeeCek'];



$a = ('detail_1=' . $IdProject . '&detail_2=' . $TabWindow . '&detail_5=' . $IdTaskHd . '&detail_6=' . $IdProjectStockOut);

//SAVE
if (isset($_POST['Save_AddStockOutHeader'])) {
    if ($JumlahDataDetailCek > 0) {
        if ($StatusStockOut == 'a') {
            if ($FotoPengambilan != '') {
                //MEMBUAT FOLDER
                if ((file_exists("../../../../../UploadFile/Logistik/PengeluaranBarang/Pengambil/$IdProject")) && (is_dir("../../../../../UploadFile/Logistik/PengeluaranBarang/Pengambil/$IdProject"))) {
                    //folder sudah ada
                    $BuatFolder = true;
                } else {
                    $BuatFolder = mkdir("../../../../../UploadFile/Logistik/PengeluaranBarang/Pengambil/$IdProject", 0777, true);
                }

                $uploadPath = "../../../../../UploadFile/Logistik/PengeluaranBarang/Pengambil/$IdProject/";
                $RandomDate_doc = date('dmYHis');

                // File info 
                $fileName_1 = basename($_FILES["FotoPengambilan"]["name"]);
                $fileName = $RandomDate_doc . '-' . $fileName_1;
                $imageUploadPath = $uploadPath . $fileName;
                $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);

                // Image temp source 
                $imageTemp = $_FILES["FotoPengambilan"]["tmp_name"];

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
            } else {
                $fileName = $FotoPengambilCek;
                $lanjut = 'Lanjut';
            }

            if ($lanjut == 'Lanjut') {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                mysqli_begin_transaction($koneksi);

                try {
                    $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_stockout_hd
                                                SET
                                                    IdEmployee = '" . $IdEmployee . "',
                                                    FotoPengambil = '" . $fileName . "',
                                                    KetHeader  = '" . $KetHeader . "'
                                                WHERE
                                                    IdProjectStockOut = '" . $IdProjectStockOut . "' AND
                                                    StatusStockOut = 'a' AND
                                                    IdProject = '" . $IdProject . "' 
                                            ");
                    if ($q2) {
                        mysqli_commit($koneksi);
                        echo "<script>window.alert ('Transaksi berhasil disimpan.'); document.location.href='../../../../../media?page=c222&$a'; </script>";
                    } else {
                        mysqli_rollback($koneksi);
                        echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali.'); document.location.href='../../../../../media?page=c222&$a'; </script>";
                    }
                } catch (Exception $e) {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali.'); document.location.href='../../../../../media?page=c222&$a'; </script>";
                }
            }
        } else {
            echo "<script>window.alert ('Transaksi gagal karena status sudah berubah, Silahkan refresh browser anda'); document.location.href='../../../../../media?page=c222&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi belum dapat disimpan karena belum ada isi item detail.'); document.location.href='../../../../../media?page=c222&$a'; </script>";
    }
}

//SUMBIT
else if (isset($_POST['Save_SubmitStockOutHeader'])) {
    if ($JumlahDataDetailCek > 0) {
        if ($StatusStockOut == 'a') {
            //cek dulu apa employee id dan foto barang sudah ada di database
            //echo 'FotoPengambilCek = '.$FotoPengambilCek.'<br>';
            //echo 'IdEmployeeCek = '.$IdEmployeeCek.'<br>';

            if ($IdEmployeeCek != '') {

                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                mysqli_begin_transaction($koneksi);

                try {
                    $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_stockout_hd
                                                SET
                                                    StatusStockOut = 'b',
                                                    LastUpdateBy = '" . $UserId . "',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    IdProjectStockOut = '" . $IdProjectStockOut . "' AND
                                                    StatusStockOut = 'a' AND
                                                    IdProject = '" . $IdProject . "' 
                                            ");

                    if ($q2) {
                        mysqli_commit($koneksi);
                        echo "<script>window.alert ('Transaksi berhasil disubmit.'); document.location.href='../../../../../media?page=c222&$a'; </script>";
                    } else {
                        mysqli_rollback($koneksi);
                        echo "<script>window.alert ('Transaksi gagal, silahkan ulangi kembali'); document.location.href='../../../../../media?page=c222&$a'; </script>";
                    }
                } catch (Exception $e) {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Transaksi gagal, silahkan ulangi kembali'); document.location.href='../../../../../media?page=c222&$a'; </script>";
                }
            } else {
                echo "<script>window.alert ('Transaksi gagal karena data belum di save, silahkan save dulu baru submit'); document.location.href='../../../../../media?page=c222&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Transaksi gagal karena status sudah berubah, Silahkan refresh browser anda'); document.location.href='../../../../../media?page=c222&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi belum dapat disubmit karena belum ada isi item detail.'); document.location.href='../../../../../media?page=c222&$a'; </script>";
    }
}

//UNSUBMIT
else if (isset($_POST['Save_Unsubmit'])) {
    if ($StatusStockOut == 'b') {
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_stockout_hd
                                        SET
                                            StatusStockOut = 'a',
                                            LastUpdateBy = '" . $UserId . "',
                                            LastUpdateDate = now()
                                        WHERE
                                            IdProjectStockOut = '" . $IdProjectStockOut . "' AND
                                            StatusStockOut = 'b' AND
                                            IdProject = '" . $IdProject . "' 
                                    ");

        echo "<script>window.alert ('Transaksi berhasil dibuka kembali.'); document.location.href='../../../../../media?page=c222&$a'; </script>";
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status sudah berubah, Silahkan refresh browser anda'); document.location.href='../../../../../media?page=c222&$a'; </script>";
    }
}

//POSTING
else if (isset($_POST['Save_Posting'])) {

    if ($StatusStockOut == 'b') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            // --- 1️⃣ Setting dasar ---
            $CoaPersediaan = '10007000';


            // --- 2️⃣ Generate nomor jurnal otomatis ---
            $SetNoDoc = 'TGL';
            $tgl = date('y/m');
            $UserId = $_SESSION['UserId'];
            $res = mysqli_query($koneksi, "
                SELECT IdGlHd 
                FROM tr_gl_hd 
                WHERE IdGlHd LIKE 'VUK/$SetNoDoc/$tgl/%' 
                ORDER BY IdGlHd DESC 
                LIMIT 1
            ");
            $row = mysqli_fetch_assoc($res);
            $lastId = $row['IdGlHd'] ?? '';
            $noUrut = $lastId ? (int)substr($lastId, -4) + 1 : 1;
            $IdGlHd = "VUK/$SetNoDoc/$tgl/" . sprintf('%04s', $noUrut);

            // --- 3️⃣ Insert header jurnal ---
            $q30 = mysqli_query($koneksi, "
                INSERT INTO tr_gl_hd 
                (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, IdTaskHd)
                VALUES
                ('$IdGlHd', CURDATE(), '$IdProjectStockOut', 'y', 'Pengeluaran Material Gudang', 'c', '$UserId', NOW(), 0)
            ");
            
            //-- fungsi helper --
            //helper func tambah ini
            function fixFloat($val, $epsilon = 0.0000001)
            {
                $val = round($val, 4);
                return (abs($val) < $epsilon) ? 0 : $val;
            }

            // --- 4️⃣ Ambil detail barang yang akan dikeluarkan ---
            $q10 = mysqli_query($koneksi, "
                SELECT IdBarang, KdCoaDetail AS KdCoaBarang, QtyMinta AS QtyMinta_FormApprove
                FROM tr_stockout_dt
                WHERE IdProjectStockOut = '$IdProjectStockOut'
            ");

            $InsertOk = true;
            $TotalPersediaan = 0;
            while ($d10 = mysqli_fetch_assoc($q10)) {
                $IdBarang = $d10['IdBarang'];
                $KdCoaBarang = $d10['KdCoaBarang'];
                $QtyKeluar = $d10['QtyMinta_FormApprove'];

                // 🔹 Ambil semua batch masuk (FIFO) sekaligus
                $qIn = mysqli_query($koneksi, "
                                            SELECT IdStockcard, Qty, Hpp
                                            FROM rpt_stockcard
                                            WHERE IdBarang = '$IdBarang'
                                            AND IdOwner = '$IdProject'
                                            AND KeluarMasuk = 'i'
                                            ORDER BY IdStockcard ASC
                                        ");
                $inBatches = mysqli_fetch_all($qIn, MYSQLI_ASSOC);

                // 🔹 Ambil semua total keluar per batch (hanya 1 query)
                $qOutMap = mysqli_query($koneksi, "
                    SELECT BatchId, SUM(ABS(Qty)) AS TotalKeluar
                    FROM rpt_stockcard
                    WHERE IdBarang = '$IdBarang' 
                    AND IdOwner = '$IdProject'
                    AND KeluarMasuk = 'o'
                    GROUP BY BatchId
                ");
                $keluarMap = [];
                while ($row = mysqli_fetch_assoc($qOutMap)) {
                    $keluarMap[$row['BatchId']] = $row['TotalKeluar'];
                }

                // 🔹 Loop FIFO
                foreach ($inBatches as $in) {
                    if ($QtyKeluar <= 0) break;

                    $BatchId = $in['IdStockcard'];
                    $Hpp = $in['Hpp'];
                    
                    //$Sisa = $in['Qty'] - ($keluarMap[$BatchId] ?? 0);
                    $Sisa = fixFloat($in['Qty'] - ($keluarMap[$BatchId] ?? 0)); //ganti ini

                    if ($Sisa <= 0) continue;

                    $pakai = min($QtyKeluar, $Sisa);
                    $QtyKeluar -= $pakai;

                    // 🔹 Insert keluaran baru (FIFO)
                    $insert = mysqli_query($koneksi, "
                                                INSERT INTO rpt_stockcard
                                                (TglRecord, IdBarang, IdProject, KeluarMasuk, Qty, Hpp, StatusFifo, DocNo, SisaQty,LastUpdateBy, LastUpdateDate, IdOwner, BatchId)
                                                VALUES
                                                (NOW(), '$IdBarang', '$IdProject', 'o', -$pakai, '$Hpp', 'y', '$IdProjectStockOut', 0, '$UserId', NOW(), '$IdProject', '$BatchId')
                                            ");

                    //insert gl dt
                    $TotalBiayaOrInv = $pakai * $Hpp;
                    $TotalPersediaan += $TotalBiayaOrInv;

                    $q31 = mysqli_query($koneksi, "
                                                INSERT INTO tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$KdCoaBarang', '$IdProject', 'D', '$TotalBiayaOrInv', '$IdBarang', 'Pengeluaran Material Gudang', 0)
                                            ");


                    if (!$insert && !$q31) {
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

            //---- 
            $q20 = mysqli_query($koneksi, "UPDATE
                                                tr_stockout_hd
                                            SET
                                                StatusStockOut = 'c',
                                                ApproveBy = '$UserId',
                                                ApproveDate = now()
                                            WHERE
                                                StatusStockOut = 'b' AND
                                                IdProjectStockOut  = '$IdProjectStockOut' AND
                                                IdProject = '$IdProject' 
                                            ");

            //=---
            $q32 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$CoaPersediaan','$IdProject', 'C', '$TotalPersediaan', '$IdProjectStockOut', 'Pengeluaran Material Gudang', 0)
                                                ");




            // --- 5️⃣ Commit / rollback ---
            if ($q30 && $InsertOk && $q20) {
                mysqli_commit($koneksi);
                echo "<script>alert('Transaksi berhasil diposting'); location.href='../../../../../media?page=c222&$a';</script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>alert('Transaction failed. Please try again'); location.href='../../../../../media?page=c222&$a';</script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            error_log('FIFO Error: ' . $e->getMessage());
            echo "<script>alert('Terjadi kesalahan transaksi'); location.href='../../../../../media?page=c222&$a';</script>";
        }
    } else {
        echo "<script>alert('Posting gagal karena status sudah berubah. Silakan refresh halaman.'); location.href='../../../../../media?page=c222&$a';</script>";
    }
}


//DELETE
else if (isset($_POST['Save_DelStockOutHeader'])) {
    if ($StatusStockOut == 'a') {
        //hapus foto pemgabilamn
        $uploadPath = "../../../../../UploadFile/Logistik/PengeluaranBarang/Pengambil/$IdProject/";

        $FileHapus = $uploadPath . $FotoPengambilCek;
        unlink($FileHapus);

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            //delete tr_stockout_dt
            $q50 = mysqli_query($koneksi, "DELETE FROM
                                            tr_stockout_dt
                                        WHERE
                                            IdProjectStockOut = '$IdProjectStockOut'
                                    ");

            $q51 = mysqli_query($koneksi, "DELETE FROM
                                            tr_stockout_hd
                                        WHERE
                                            IdProjectStockOut = '$IdProjectStockOut' AND
                                            IdProject =  '$IdProject' AND
                                            StatusStockOut = 'a'
                                    ");

            if ($q50 and $q51) {
                mysqli_commit($koneksi);
                $b = ('detail_1=' . $IdProject . '&detail_2=' . $TabWindow . '&detail_5=' . $IdTaskHd);
                echo "<script>window.alert ('Delete Berhasil. Anda akan diarahkan ke halaman list pengeluaran pemakaian.'); document.location.href='../../../../../media?page=c225&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('delete gagal, silahkan ulangi kembali'); document.location.href='../../../../../media?page=c222&$a'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('delete gagal, silahkan ulangi kembali'); document.location.href='../../../../../media?page=c222&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('delete gagal karena status sudah berubah, Silahkan refresh browser anda'); document.location.href='../../../../../media?page=c222&$a'; </script>";
    }
}
