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

//DETAIL BARANG

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/Enkripsi/function.php');

//setting
$CoaPersediaan = '10007000';
$KetGl = 'Material Transfer';

date_default_timezone_set('Asia/Jakarta');



if (isset($_POST['IdMacHd_DestApproval'])) {
    $IdMacHd_DestApproval = mysqli_real_escape_string($koneksi, trim($_POST['IdMacHd_DestApproval']));
    $IdLokasi_Pemilik = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectLawanDetail'])); //IdProject_Detail
    $IdLokasi_Penerima = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_Detail'])); //IdProjectLawanDetail

    if ($IdMacHd_DestApproval != '') {
        $q1 = mysqli_query($koneksi, "SELECT
                                            StatusMacHd
                                        FROM
                                            tr_mac_hd
                                        WHERE
                                            IdMacHd = '" . $IdMacHd_DestApproval . "'
                                    ");
        $data_q1 = mysqli_fetch_assoc($q1);
        $StatusMacHd = $data_q1['StatusMacHd'];

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            if ($StatusMacHd == 'd') {
                //====> GL HD
                $SetNoDoc = 'TGL';
                $tgl = date('y/m');
                $UserId = $_SESSION['UserId'];
                $res = mysqli_query($koneksi, "SELECT IdGlHd FROM tr_gl_hd WHERE IdGlHd LIKE 'VUK/$SetNoDoc/$tgl/%' ORDER BY IdGlHd DESC LIMIT 1");
                $row = mysqli_fetch_assoc($res);
                $lastId = $row['IdGlHd'] ?? '';
                $noUrut = $lastId ? (int)substr($lastId, -4) + 1 : 1;
                $IdGlHd = "VUK/$SetNoDoc/$tgl/" . sprintf('%04s', $noUrut);

                $gl_hd = mysqli_query($koneksi, "INSERT INTO tr_gl_hd 
                                                                    (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                                    VALUES
                                                                    ('$IdGlHd', CURDATE(), '$IdMacHd_DestApproval', 'y', '$KetGl', 'c', '$UserId', NOW(), '$UserId', NOW(), 0)
                                                                ");


                //====> STOCKCARD && GL DETAIL
                $CekQoh = true;
                $InsertOk = true;
                $TotalPersediaan = 0;
                $q2 = mysqli_query($koneksi, "SELECT
                                                IdBarang,
                                                Qty AS QtyMinta,
                                                IdOwner
                                            FROM
                                                tr_mac_dt
                                            WHERE
                                                IdMacHd = '$IdMacHd_DestApproval' AND
                                                StatusMacDt = 'a'
                                        ");
                while ($data_q2 = mysqli_fetch_assoc($q2)) {
                    $IdBarang = $data_q2['IdBarang'];
                    $QtyMinta = $data_q2['QtyMinta'];
                    $IdOwner = $data_q2['IdOwner'];

                    //check stockcard
                    $q3 = mysqli_query($koneksi, "SELECT
                                                    SUM(Qty) As Qoh
                                                FROM
                                                    rpt_stockcard
                                                WHERE
                                                    IdBarang = '$IdBarang' AND
                                                    IdProject = '$IdLokasi_Pemilik' AND
                                                    IdOwner = '$IdOwner'
                                                ");

                    $data_q3 = mysqli_fetch_assoc($q3);
                    $Qoh_cek = $data_q3['Qoh'];

                    if ($Qoh_cek <= 0) {
                        $CekQoh = false;
                        break;
                    }

                    //cek fifo
                    //1 Ambil semua batch masuk (FIFO) sekaligus
                    $qIn = mysqli_query($koneksi, "SELECT 
                                                    IdStockcard, 
                                                    Qty, 
                                                    Hpp
                                                FROM 
                                                    rpt_stockcard
                                                WHERE 
                                                    IdBarang = '$IdBarang' AND 
                                                    IdOwner = '$IdOwner' AND 
                                                    KeluarMasuk = 'i'
                                                ORDER BY 
                                                    IdStockcard ASC
                                            ");
                    $inBatches = mysqli_fetch_all($qIn, MYSQLI_ASSOC);

                    //2 Ambil semua total keluar per batch (hanya 1 query)
                    $qOutMap = mysqli_query($koneksi, "SELECT 
                                                        BatchId, 
                                                        SUM(ABS(Qty)) AS TotalKeluar
                                                    FROM 
                                                        rpt_stockcard
                                                    WHERE 
                                                        IdBarang = '$IdBarang' AND 
                                                        IdOwner = '$IdOwner' AND 
                                                        KeluarMasuk = 'o'
                                                    GROUP BY 
                                                        BatchId
                                                ");
                    $keluarMap = [];
                    while ($row = mysqli_fetch_assoc($qOutMap)) {
                        $keluarMap[$row['BatchId']] = $row['TotalKeluar'];
                    }

                    //3 Loop FIFO
                    foreach ($inBatches as $in) {
                        if ($QtyMinta <= 0) break;

                        $BatchId = $in['IdStockcard'];
                        $Hpp = $in['Hpp'];
                        $Sisa = $in['Qty'] - ($keluarMap[$BatchId] ?? 0);

                        if ($Sisa <= 0) continue;

                        $pakai = min($QtyMinta, $Sisa);
                        $QtyMinta -= $pakai;

                        $TotalBiayaOrInv = $pakai * $Hpp;
                        $TotalPersediaan += $TotalBiayaOrInv;

                        // keluar barang dari cabang pemilik
                        $insert_pemilik = mysqli_query($koneksi, "
                                                        INSERT INTO rpt_stockcard
                                                        (TglRecord, IdBarang, IdProject, KeluarMasuk, Qty, Hpp, StatusFifo, DocNo, SisaQty,LastUpdateBy, LastUpdateDate, IdOwner, BatchId, Adjustment)
                                                        VALUES
                                                        (NOW(), '$IdBarang', '$IdLokasi_Pemilik', 'o', -$pakai, '$Hpp', 'y', '$IdMacHd_DestApproval', 0, '$UserId', NOW(), '$IdOwner', '$BatchId', 'y')
                                                    ");

                        //masuk barang ke cabang penerima
                        $insert_penerima = mysqli_query($koneksi, "
                                                        INSERT INTO rpt_stockcard
                                                        (TglRecord, IdBarang, IdProject, KeluarMasuk, Qty, Hpp, StatusFifo, DocNo, SisaQty,LastUpdateBy, LastUpdateDate, IdOwner, Adjustment)
                                                        VALUES
                                                        (NOW(), '$IdBarang', '$IdLokasi_Penerima', 'i', $pakai, '$Hpp', 'y', '$IdMacHd_DestApproval', 0, '$UserId', NOW(), '$IdOwner', 'y')
                                                    ");


                        $gl_pemilik = mysqli_query($koneksi, "
                                                        INSERT INTO tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$CoaPersediaan', '$IdLokasi_Pemilik', 'C', '$TotalBiayaOrInv', '$IdBarang', '$KetGl', 0)
                                                    ");

                        $gl_penerima = mysqli_query($koneksi, "
                                                        INSERT INTO tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$CoaPersediaan', '$IdLokasi_Penerima', 'D', '$TotalBiayaOrInv', '$IdBarang', '$KetGl', 0)
                                                    ");

                        if (!$insert_pemilik && $insert_penerima && $gl_pemilik && $gl_penerima) {
                            $InsertOk = false;
                            break;
                        }

                        error_log("FIFO keluar: Barang=$IdBarang, Batch=$BatchId, Qty=$pakai, HPP=$Hpp");
                    }

                    if ($QtyMinta > 0) {
                        error_log("⚠️ Stok tidak cukup untuk Barang $IdBarang (Kurang $QtyMinta)");
                    }

                    if (!$InsertOk) break;
                }

                //MAC
                $q7 = mysqli_query($koneksi, "UPDATE
                                                    tr_mac_dt
                                                SET
                                                    StatusMacDt = 'b'
                                                WHERE
                                                    StatusMacDt = 'a' AND
                                                    IdMacHd = '$IdMacHd_DestApproval'
                                            ");

                $q8 = mysqli_query($koneksi, "UPDATE
                                                    tr_mac_hd
                                                SET
                                                    StatusMacHd = 'e',
                                                    Tujuan_ApproveBy = '$UserId',
                                                    Tujuan_ApproveDate = now()
                                                WHERE
                                                    StatusMacHd = 'd' AND
                                                    IdMacHd  = '$IdMacHd_DestApproval'
                                            ");

                if ($InsertOk && $q7 && $gl_hd && $q8) {
                    mysqli_commit($koneksi);
                    echo 'true';
                } else {
                    mysqli_rollback($koneksi);
                    echo 'false';
                }
            } else {
                mysqli_rollback($koneksi);
                echo 'false';
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo 'false';
        }
    } else {
        echo 'false';
    }
} else {
    echo 'false';
}
