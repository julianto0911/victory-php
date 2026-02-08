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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormAdd']));
$IdPoReturHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoReturHd_FormAdd']));
$TabWindow = 4;

//content
$IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier_FormAdd']));
$TglPoHd = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglPoHd_FormAdd'])));
$KetPoReturHd = mysqli_real_escape_string($koneksi, trim($_POST['KetPoReturHd_FormAdd']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormAdd']));

//from get data
$DppReturHd = mysqli_real_escape_string($koneksi, trim($_POST['DppReturHd']));
$PpnReturHd = mysqli_real_escape_string($koneksi, trim($_POST['PpnReturHd']));
$PphReturHd = mysqli_real_escape_string($koneksi, trim($_POST['PphReturHd']));
$GrandTotalRetur = mysqli_real_escape_string($koneksi, trim($_POST['GrandTotalRetur']));

//coa Retur inventory
$KdCoa_GR = '10007999';
$KdCoa_Inv = '10007000';
$KdCoa_PpnMasukan = '10009100';
$KdCoa_PpnWht = '10009101';
$KdCoa_BiayaLain = '60004005';


$a = ('detail_1=' . $IdProject . '&detail_2=' . $TabWindow . '&detail_3=' . $IdPoReturHd);

$q1 = mysqli_query($koneksi, "SELECT
                                    StatusPoReturHd,
                                    GrandTotalRetur AS GrandTotalReturDba
                                FROM
                                    tr_po_retur_hd
                                WHERE
                                    IdPoReturHd = '" . $IdPoReturHd . "' 
                                ");

$data_q1 = mysqli_fetch_assoc($q1);
$StatusPoReturHd = $data_q1['StatusPoReturHd'];
$GrandTotalReturDba =  $data_q1['GrandTotalReturDba'];

//CEK PO SUDAH DIBAYAR BELUM ??
$q100 = mysqli_query($koneksi, "SELECT
                                    IdMaterialPayment
                                FROM
                                    tr_material_payment
                                WHERE
                                    tr_material_payment.IdPoHd = '$IdPoHd' AND
                                    tr_material_payment.StatusMaterialPay = 'd'
                                ");
$ada_payment = mysqli_fetch_row($q100);
if ($ada_payment > 0) {
    //llubnas
    $KdCoa_BrgRusak_Or_Hutang = '60004008'; //Prov-Slowmov/Obsstk

} else {
    //belum bayar
    $KdCoa_BrgRusak_Or_Hutang = '20001000'; //T. Payables
}


if (isset($_POST['BttnSave'])) {
    if ($StatusPoReturHd == 'a') {
        //update

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q2 = mysqli_query($koneksi, "UPDATE
                                        tr_po_retur_hd
                                    SET
                                        DppReturHd = '" . $DppReturHd . "',
                                        PpnReturHd = '" . $PpnReturHd . "',
                                        PphReturHd = '" . $PphReturHd . "',
                                        GrandTotalRetur = '" . $GrandTotalRetur . "',
                                        KetPoReturHd = '" . $KetPoReturHd . "',
                                        LastUpdateBy = '" . $UserId . "',
                                        LastUpdateDate = now(),
                                        TglPoReturHd = '" . $TglPoHd . "'
                                    WHERE
                                        IdPoReturHd = '" . $IdPoReturHd . "' AND
                                        IdPoHd = '" . $IdPoHd . "' AND
                                        StatusPoReturHd = 'a'
                                ");
            if ($q2) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Data has been saved successfully'); document.location.href='../../../../../../../media?page=J202&$a'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Save data gagal, Silahkan Ulangi kembali'); document.location.href='../../../../../../../media?page=J202&$a'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Save data gagal, Silahkan Ulangi kembali'); document.location.href='../../../../../../../media?page=J202&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status sudah berubah, Silahkan refresh browser anda'); document.location.href='../../../../../../../media?page=J202&$a'; </script>";
    }
}

//
else if (isset($_POST['BttnSubmit'])) {
    if ($StatusPoReturHd == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);
        try {
            $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_po_retur_hd
                                        SET
                                            DppReturHd = '" . $DppReturHd . "',
                                            PpnReturHd = '" . $PpnReturHd . "',
                                            PphReturHd = '" . $PphReturHd . "',
                                            GrandTotalRetur = '" . $GrandTotalRetur . "',
                                            KetPoReturHd = '" . $KetPoReturHd . "',
                                            LastUpdateBy = '" . $UserId . "',
                                            LastUpdateDate = now(),
                                            TglPoReturHd = '" . $TglPoHd . "',
                                            StatusPoReturHd = 'b'
                                        WHERE
                                            IdPoReturHd = '" . $IdPoReturHd . "' AND
                                            IdPoHd = '" . $IdPoHd . "' AND
                                            StatusPoReturHd = 'a'
                                    ");
            if ($q2) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Data has been submited successfully'); document.location.href='../../../../../../../media?page=J202&$a'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Submit data gagal, Silahkan Ulangi kembali'); document.location.href='../../../../../../../media?page=J202&$a'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Submit data gagal, Silahkan Ulangi kembali'); document.location.href='../../../../../../../media?page=J202&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status sudah berubah, Silahkan refresh browser anda'); document.location.href='../../../../../../../media?page=J202&$a'; </script>";
    }
}

//uns
else if (isset($_POST['BttnUnsubmit'])) {
    if ($StatusPoReturHd == 'b') {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);
        try {
            $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_po_retur_hd
                                        SET
                                            LastUpdateBy = '" . $UserId . "',
                                            LastUpdateDate = now(),
                                            StatusPoReturHd = 'a'
                                        WHERE
                                            IdPoReturHd = '" . $IdPoReturHd . "' AND
                                            IdPoHd = '" . $IdPoHd . "' AND
                                            StatusPoReturHd = 'b'
                                    ");
            if ($q2) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Data has been unsubmit successfully'); document.location.href='../../../../../../../media?page=J202&$a'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Unsubmit data gagal, Silahkan Ulangi kembali'); document.location.href='../../../../../../../media?page=J202&$a'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Unsubmit data gagal, Silahkan Ulangi kembali'); document.location.href='../../../../../../../media?page=J202&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status sudah berubah, Silahkan refresh browser anda'); document.location.href='../../../../../../../media?page=J202&$a'; </script>";
    }
}

//Posting new
else if (isset($_POST['BttnPosting'])) {
    if ($StatusPoReturHd == 'b') {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_po_retur_hd
                                            SET
                                                PostingBy = '$UserId',
                                                PostingDate = now(),
                                                StatusPoReturHd = 'c'
                                            WHERE
                                                IdPoReturHd = '$IdPoReturHd' AND
                                                IdPoHd = '$IdPoHd' AND
                                                StatusPoReturHd = 'b'
                                        ");

            //STOCKCARD
            $q5 = mysqli_query($koneksi, "SELECT
                                                tr_po_retur_dt.IdBarang AS IdBarangRetur,
                                                tr_po_retur_dt.QtyRetur,
                                                tr_po_retur_dt.DppSatuan AS DppSatuanRetur,
                                                ms_inventory_barang.IdMsItemSat AS IdMsItemSatRetur,
                                                tr_po_retur_dt.IdOwner AS IdOwner
                                            FROM
                                                tr_po_retur_dt,
                                                ms_inventory_barang
                                            WHERE
                                                tr_po_retur_dt.IdPoReturHd = '$IdPoReturHd' AND
                                                tr_po_retur_dt.StatusReturDt = 'a' AND
                                                tr_po_retur_dt.IdBarang = ms_inventory_barang.IdBarang
                                        ");
            $JumlahBarangRetur = mysqli_num_rows($q5);
            $InsertOk = true;
            $TotalPersediaan = 0;

            while ($data_q5 = mysqli_fetch_assoc($q5)) {
                $IdBarang = $data_q5['IdBarangRetur'];
                $QtyKeluar = $data_q5['QtyRetur'];
                $DppSatuanRetur = $data_q5['DppSatuanRetur'];
                $IdMsItemSatRetur = $data_q5['IdMsItemSatRetur'];
                $IdOwner = $data_q5['IdOwner'];

                // Ambil semua batch masuk (FIFO) sekaligus
                $qIn = mysqli_query($koneksi, "SELECT 
                                                    IdStockcard, Qty, Hpp
                                                FROM rpt_stockcard
                                                WHERE IdBarang = '$IdBarang'
                                                AND IdOwner = '$IdOwner'
                                                AND KeluarMasuk = 'i'
                                                ORDER BY IdStockcard ASC
                                            ");
                $inBatches = mysqli_fetch_all($qIn, MYSQLI_ASSOC);

                //Ambil semua total keluar per batch (hanya 1 query)
                $qOutMap = mysqli_query($koneksi, "SELECT 
                                                        BatchId, SUM(ABS(Qty)) AS TotalKeluar
                                                    FROM rpt_stockcard
                                                    WHERE IdBarang = '$IdBarang'
                                                    AND IdOwner = '$IdOwner'
                                                    AND KeluarMasuk = 'o'
                                                    GROUP BY BatchId
                                                ");
                $keluarMap = [];
                while ($row = mysqli_fetch_assoc($qOutMap)) {
                    $keluarMap[$row['BatchId']] = $row['TotalKeluar'];
                }

                //Loop FIFO
                foreach ($inBatches as $in) {
                    if ($QtyKeluar <= 0) break;

                    $BatchId = $in['IdStockcard'];
                    $Hpp = $in['Hpp'];
                    $Sisa = $in['Qty'] - ($keluarMap[$BatchId] ?? 0);

                    if ($Sisa <= 0) continue;

                    $pakai = min($QtyKeluar, $Sisa);
                    $QtyKeluar -= $pakai;

                    // 🔹 Insert keluaran baru (FIFO)
                    $insert = mysqli_query($koneksi, "
                                                INSERT INTO rpt_stockcard
                                                (TglRecord, IdBarang, IdProject, KeluarMasuk, Qty, Hpp, StatusFifo, DocNo, SisaQty,LastUpdateBy, LastUpdateDate, IdOwner, BatchId)
                                                VALUES
                                                (NOW(), '$IdBarang', '$IdOwner', 'o', -$pakai, '$Hpp', 'y', '$IdPoReturHd', 0, '$UserId', NOW(), '$IdOwner', '$BatchId')
                                            ");

                    //insert gl dt
                    $TotalBiayaOrInv = $pakai * $Hpp;
                    $TotalPersediaan += $TotalBiayaOrInv;

                    if (!$insert) {
                        $InsertOk = false;
                        break;
                    }

                    error_log("FIFO keluar: Barang=$IdBarang, Batch=$BatchId, Qty=$pakai, HPP=$Hpp");
                }

                //CREATE JORUNAL NO HEADER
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

                //INSERT GL hd
                $q7 = mysqli_query($koneksi, "INSERT
                                                tr_gl_hd
                                                (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '" . date('Y-m-d') . "', '$IdPoReturHd', 'y', 'Retur Po $IdPoHd', 'c', '$UserId', now(), 0)
                                            ");

                //insert dt jurnal
                $q8_1 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$KdCoa_BrgRusak_Or_Hutang', '$IdProject', 'D', '$GrandTotalRetur', '$IdPoReturHd', 'Retur PO $IdPoHd', 0)
                                            ");

                $q8_2 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$KdCoa_Inv', '$IdProject', 'C', '$DppReturHd', '$IdPoReturHd', 'Retur PO $IdPoHd', 0)
                                                    ");

                //PPN
                if ($PpnReturHd > 0) {
                    $q8_3 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('" . $IdGlHd . "', '" . $KdCoa_PpnMasukan . "', '" . $IdProject . "', 'C', '" . $PpnReturHd . "', '" . $IdPoReturHd . "', 'Retur PO $IdPoHd', 0)
                                                ");
                } else {
                    $q8_3 = true;
                }

                //PPH
                if ($PphReturHd > 0) {
                    $q8_4 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_gl_dt
                                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                VALUES
                                                                ('" . $IdGlHd . "', '" . $KdCoa_PpnWht . "', '" . $IdProject . "', 'C', '" . $PphReturHd . "', '" . $IdPoReturHd . "', 'Retur PO $IdPoHd', 0)
                                                        ");
                } else {
                    $q8_4 = true;
                }


                //Last
                if ($q2 && $InsertOk && $q7 && $q8_1 && $q8_2 && $q8_3 && $q8_4) {
                    mysqli_commit($koneksi);
                    echo "<script>window.alert ('Transaction has been posted successfully.\\n交易已成功保存。'); document.location.href='../../../../../../../media?page=J202&$a'; </script>";
                } else {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Transaction failed. Please try again.\\n交易失败。请重试'); document.location.href='../../../../../../../media?page=J202&$a'; </script>";
                }
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaction failed. Please try again.\\n交易失败。请重试'); document.location.href='../../../../../../../media?page=J202&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); document.location.href='../../../../../../../media?page=J202&$a'; </script>";
    }
}
