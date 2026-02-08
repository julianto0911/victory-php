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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/DateTigaDigit.php');

//defaiult
$IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdDraftHd']));
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRap']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['a_TabWindow']));
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));

//content
$IdCustomer = mysqli_real_escape_string($koneksi, trim($_POST['a_IdCustomer']));

$DraftTaxInvNo = 'DRAFT/IVM/' . $IdDraftHd;
$CoaPersediaan = '10007000';
$CoaPiutang = '10004000';
$CoaPpnKeluaran = '20004002';
$CoaPph = '10009101';
$CoaGainLoss = '70001007';
$CoaMisc = '60004005';



if ($IdCustomer && $IdDraftHd) {
    //cek stastw
    $q2 = mysqli_query($koneksi, "SELECT
                                        StatusSalesHd,
                                        InvDate,
                                        IdSalesHd,
                                        NilaiPpn,
                                        NilaiPph,
                                        TotalInv,
                                        InvDueDate,
                                        misc
                                    FROM
                                        tr_material_sales_hd
                                    WHERE
                                        IdDraftHd = '$IdDraftHd'
                                    ");
    $data_q2 = mysqli_fetch_assoc($q2);
    $StatusSalesHd = $data_q2['StatusSalesHd'];
    $InvDate = $data_q2['InvDate'];
    $InvDueDate = $data_q2['InvDueDate'];
    $IdSalesHd =  $data_q2['IdSalesHd'];

    $NilaiPpn =  $data_q2['NilaiPpn'];
    $NilaiPph =  $data_q2['NilaiPph'];
    $TotalInv =  $data_q2['TotalInv'];
    $misc =  $data_q2['misc'];

    if ($StatusSalesHd == 'e') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            //auto number SALES
            $SetNoDoc = 'INV';
            //$tgl = date('y/m');
            $tgl = date('y/m', strtotime($InvDate));
            $query = mysqli_query($koneksi, "SELECT 
                                                MAX(IdInvGab) AS maxid 
                                            FROM 
                                                view_salesinv 
                                            WHERE 
                                                IdInvGab LIKE 'VUK/$SetNoDoc/$tgl/%'
                                            ");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'] ?? '';
            $no_urut = substr($maxid, -4);
            $new_urut = ($no_urut == '' ? 1 : intval($no_urut) + 1);
            $IdSalesHd = sprintf('VUK/%s/%s/%04d', $SetNoDoc, $tgl, $new_urut);

            //autonumber GL
            $SetNoDoc = 'TGL';
            $tgl = date('y/m', strtotime($InvDate));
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


            $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_material_sales_hd
                                            SET
                                                StatusSalesHd = 'f',
                                                ApproveBy = '$UserId',
                                                ApproveDate = now(),
                                                IdSalesHd = '$IdSalesHd'
                                            WHERE
                                                IdDraftHd  = '$IdDraftHd' AND
                                                StatusSalesHd = 'e'
                                        ");


            if ($NilaiPpn > 0 or $NilaiPph != 0) {
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_tax_hd
                                                SET
                                                    NoDoc = '$IdSalesHd'
                                                WHERE
                                                    NoReferensi = '$DraftTaxInvNo' AND
                                                    StatusTaxHd = 'a' AND
                                                    KeluarMasuk = 'o'
                                            ");
            } else {
                $q2 = true;
            }

            $q3 = mysqli_query($koneksi, "INSERT INTO
                                            tr_invoice_inflow
                                            (NoTransaksi, Amount, StatusInvInf, IdProject, IdCustomer, LastUpdateBy, LastUpdateDate, InvNo, InvDate, InvDueDate, TypeTransaksi)
                                            VALUES
                                            ('$IdSalesHd', '$TotalInv', 'a', '$IdProjectDefault', '$IdCustomer', '$UserId', now(), '$IdSalesHd', '$InvDate', '$InvDueDate', 'IVM')
                                    ");

            //JORNAL HEADER
            $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_hd
                                                    (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$InvDate', '$IdSalesHd', 'y', 'Material Invoice', 'c', '$UserId', now(), '$UserId', now(), 0)
                                                ");


            //stockcard
            //Ambil detail barang yang akan dikeluarkan
            $Gt_subtotal = 0;
            $q10 = mysqli_query($koneksi, "SELECT 
                                                IdBarang,
                                                QtyOrder,
                                                Subtotal
                                            FROM 
                                                tr_material_sales_dt
                                            WHERE 
                                                IdDraftHd = '$IdDraftHd'
                                            ");

            $InsertOk = true;
            $TotalPersediaan = 0;

            while ($d10 = mysqli_fetch_assoc($q10)) {
                $IdBarang = $d10['IdBarang'];
                $QtyKeluar = $d10['QtyOrder'];
                $Subtotal = $d10['Subtotal'];
                $Gt_subtotal = $Gt_subtotal + $Subtotal;

                // Ambil semua batch masuk (FIFO) sekaligus
                $qIn = mysqli_query($koneksi, "
                                            SELECT IdStockcard, Qty, Hpp
                                            FROM rpt_stockcard
                                            WHERE IdBarang = '$IdBarang'
                                            AND IdOwner = '$IdProjectDefault'
                                            AND KeluarMasuk = 'i'
                                            ORDER BY IdStockcard ASC
                                        ");
                $inBatches = mysqli_fetch_all($qIn, MYSQLI_ASSOC);


                //Ambil semua total keluar per batch (hanya 1 query)
                $qOutMap = mysqli_query($koneksi, "
                                            SELECT BatchId, SUM(ABS(Qty)) AS TotalKeluar
                                            FROM rpt_stockcard
                                            WHERE IdBarang = '$IdBarang'
                                            AND IdOwner = '$IdProjectDefault'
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
                                                (NOW(), '$IdBarang', '$IdProjectDefault', 'o', -$pakai, '$Hpp', 'y', '$IdSalesHd', 0, '$UserId', NOW(), '$IdProjectDefault', '$BatchId')
                                            ");

                    //insert gl dt
                    $TotalBiayaOrInv = $pakai * $Hpp;
                    $TotalPersediaan += $TotalBiayaOrInv;



                    $q31 = mysqli_query($koneksi, "
                                                INSERT INTO tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$CoaPersediaan', '$IdProjectDefault', 'C', '$TotalBiayaOrInv', '$IdBarang', 'Material Invoice', 0)
                                            ");



                    if (!$insert && $q31) {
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

            //piutang
            $q32 = mysqli_query($koneksi, "
                                            INSERT INTO tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$CoaPiutang', '$IdProjectDefault', 'D', '$TotalInv', '$IdSalesHd', 'Material Invoice', 0)
                                        ");

            //PPN
            if ($NilaiPpn > 0) {
                $q33 = mysqli_query($koneksi, "
                                            INSERT INTO tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$CoaPpnKeluaran', '$IdProjectDefault', 'C', '$NilaiPpn', '$IdSalesHd', 'Material Invoice', 0)
                                        ");
            } else {
                $q33 = true;
            }

            //PPH
            if ($NilaiPph < 0) {
                $NilaiPphPositive = abs($NilaiPph);
                $PosisiNilaiPph = 'D';
            } else {
                $NilaiPphPositive = $NilaiPph;
                $PosisiNilaiPph = 'C';
            }


            if ($NilaiPphPositive > 0) {
                $q34 = mysqli_query($koneksi, "
                                            INSERT INTO tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$CoaPph', '$IdProjectDefault', '$PosisiNilaiPph', '$NilaiPphPositive', '$IdSalesHd', 'Material Invoice', 0)
                                        ");
            } else {
                $q34 = true;
            }

            //MARGIN
            $Margin = $Gt_subtotal - $TotalPersediaan;

            if ($Margin > 0) {
                //UNTUNG
                $PosisiMargin = 'C';
            } else {
                //RUGI
                $PosisiMargin = 'D';
            }
            $MarginPositive = abs($Margin);
            if ($MarginPositive > 0) {
                $q35 = mysqli_query($koneksi, "
                                            INSERT INTO tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$CoaGainLoss', '$IdProjectDefault', '$PosisiMargin', '$MarginPositive', '$IdSalesHd', 'Material Invoice', 0)
                                        ");
            } else {
                $q35 = true;
            }

            //MISC
            if ($misc < 0) {
                $MiscPositive = abs($misc);
                $PosisiMisc = 'D';
            } else {
                $MiscPositive = $misc;
                $PosisiMisc = 'C';
            }
            if ($MiscPositive > 0) {
                $q36 = mysqli_query($koneksi, "
                                            INSERT INTO tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$CoaMisc', '$IdProjectDefault', '$PosisiMisc', '$MiscPositive', '$IdSalesHd', 'Material Invoice', 0)
                                        ");
            } else {
                $q36 = true;
            }


            if ($q1 && $q2 && $q3 && $qGlHd && $InsertOk && $q32 && $q33 && $q34 && $q35 && $q36) {
                mysqli_commit($koneksi);
                ob_start();
                include "View_Setup.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Transaction has been approved successfully.',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}



echo json_encode($response);
