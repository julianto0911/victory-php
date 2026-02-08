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
$MyIdJabatan  = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php'); 
include('../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


// Status constants
define('STATUS_OPEN', 'a');
define('STATUS_LOCKED', 'g');
define('STATUS_SUBMITTED', 'b');
define('STATUS_POSTED', 'c');
define('STATUS_ON_PAYMENT', 'd');
define('STATUS_COMPLETED', 'e');
define('DIRECTION_OUT', 'K');

$IdNcbHd = mysqli_real_escape_string($koneksi, trim($_POST['IdNcbHd']));
$IdCashBank = mysqli_real_escape_string($koneksi, trim($_POST['IdCashBank']));
$IdDetailCashBank = mysqli_real_escape_string($koneksi, trim($_POST['IdDetailCashBank']));
$Gt_all = mysqli_real_escape_string($koneksi, trim($_POST['TotalNcbHdSatuan'])); //total voucher all
$TipeTransHd = mysqli_real_escape_string($koneksi, trim($_POST['TipeTransHd']));

//header
$TglNcbHd = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglNcbHd_Form'])));
$InternalMemo = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['InternalMemo_Form'])));

$a = ('detail_1=2&detail_2=K&detail_3=' . $IdNcbHd . '&detail_4=' . $TipeTransHd);

// Get supplier ID (same logic for both E and non-E types)
$IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier']));

/*
echo 'IdNcbHd = ' . $IdNcbHd . '<br>';
echo 'IdCashBank = ' . $IdCashBank . '<br>';
echo 'IdDetailCashBank = ' . $IdDetailCashBank . '<br>';
echo 'Gt_all = ' . $Gt_all . '<br>';
echo 'IdSupplier = ' . $IdSupplier . '<br>';
echo 'IdNcbHd = ' . $IdNcbHd . '<br>';
echo 'UserId = ' . $UserId . '<br>';
*/


if ($IdNcbHd != '' and $IdCashBank != '' and $IdDetailCashBank != '') {
    //CEK STATUS tr_ncb_hd
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusNcbHd
                                    FROM
                                        tr_ncb_hd
                                    WHERE
                                        tr_ncb_hd.IdNcbHd = '$IdNcbHd' 
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusNcbHd = $data_q1['StatusNcbHd'];

    //echo 'IdNcbHd = ' . $IdNcbHd . '<br>';

    //SAVE
    if (isset($_POST['Save_AddOutflow'])) {
        if ($StatusNcbHd == STATUS_OPEN or $StatusNcbHd == STATUS_LOCKED) {
            $JumlahDataVb = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataVb']));

            //echo 'JumlahDataVb = ' . $JumlahDataVb . '<br>';

            if ($Gt_all > 0) {
                $JumlahDataSave = 0;

                for ($i = 1; $i <= $JumlahDataVb; $i++) {
                    $IdFinInvTag = mysqli_real_escape_string($koneksi, trim($_POST['IdFinInvTag-' . $i]));
                    $CurrentPay = mysqli_real_escape_string($koneksi, trim($_POST['CurrentPay-' . $i]));
                    $TipeTrans = mysqli_real_escape_string($koneksi, trim($_POST['TipeTrans-' . $i]));
                    $KdCoaAcc = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaAcc-' . $i]));
                    $IdProjectTagihan = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectTagihan-' . $i]));
                    $InvDate = mysqli_real_escape_string($koneksi, trim($_POST['InvDate-' . $i]));


                    if ($CurrentPay != 0) {
                        $JumlahDataCurrentPay++;

                        //cek sudah ada inputa beklum
                        $q11 = mysqli_query($koneksi, "SELECT
                                                            IdNcbDt
                                                        from
                                                            tr_ncb_dt
                                                        where
                                                            IdNcbHd = '$IdNcbHd' AND
                                                            NoDetailTrans = '$IdFinInvTag'
                                                    ");
                        $ada_q11 = mysqli_num_rows($q11);

                        if ($ada_q11 <= 0) {
                            if ($CurrentPay != 0) {
                                //insert tr_ncb_dt
                                $q4 = mysqli_query($koneksi, "INSERT INTO
                                                            tr_ncb_dt
                                                            (IdNcbHd, TipeTrans, NoDetailTrans, KdCoaDetail,  LastUpdateBy, LastUpdateDate, e_InvDate, e_amount, e_IdProject)
                                                            VALUES
                                                            ('$IdNcbHd', '$TipeTrans', '$IdFinInvTag', '$KdCoaAcc', '$UserId', now(), '$InvDate', '$CurrentPay', '$IdProjectTagihan')
                                                    ");
                            }
                        } else {
                            if ($CurrentPay != 0) {
                                $q4 = mysqli_query($koneksi, "UPDATE
                                                                tr_ncb_dt
                                                            SET
                                                                e_amount = '$CurrentPay',
                                                                LastUpdateBy = '$UserId',
                                                                LastUpdateDate = now()
                                                            WHERE
                                                                IdNcbHd = '$IdNcbHd' and
                                                                NoDetailTrans = '$IdFinInvTag'
                                                        ");
                            } else {
                                $q4 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_ncb_dt
                                                            WHERE
                                                                IdNcbHd = '$IdNcbHd' and
                                                                NoDetailTrans = '$IdFinInvTag'
                                                            ");
                            }
                        }
                        if ($q4 == true) {
                            $JumlahDataSave++;
                        }
                    }
                }

                if ($JumlahDataCurrentPay == $JumlahDataSave) {
                    // Update tr_ncb_hd - consolidate similar UPDATE queries
                    $statusUpdate = ($StatusNcbHd == STATUS_OPEN) ? STATUS_LOCKED : $StatusNcbHd;
                    $statusCondition = ($StatusNcbHd == STATUS_OPEN) ? STATUS_OPEN : STATUS_LOCKED;
                    
                    $q5 = mysqli_query($koneksi, "UPDATE
                                                        tr_ncb_hd
                                                    SET
                                                        StatusNcbHd = '$statusUpdate',
                                                        TotalNcbHd = '$Gt_all',
                                                        InputBy = '$UserId',
                                                        InputDate = now(),
                                                        CashBank = '$IdCashBank',
                                                        IdCashBankDetail = '$IdDetailCashBank',
                                                        IdSupplier = '$IdSupplier',
                                                        KeluarMasuk = '" . DIRECTION_OUT . "',
                                                        TglNcbHd = '$TglNcbHd',
                                                        InternalMemo = '$InternalMemo'
                                                    WHERE
                                                        StatusNcbHd = '$statusCondition' AND
                                                        IdNcbHd = '$IdNcbHd'
                                                ");

                    if ($q5) {
                        mysqli_commit($koneksi);
                        echo "<script>window.alert ('Data berhasil disimpan, Vendor berhasil dikunci'); document.location.href='../../../../media?page=d232&$a'; </script>";
                    } else {
                        mysqli_rollback($koneksi);
                        echo "<script>window.alert ('Transakasi gagal, silahkan ulangi kembali q5'); document.location.href='../../../../media?page=d232&$a'; </script>";
                    }
                } else {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Transakasi gagal, silahkan ulangi kembali 1'); document.location.href='../../../../media?page=d232&$a'; </script>";
                }
            } else {
                echo "<script>window.alert ('Total transaksi harus lebih besar dari Nol'); document.location.href='../../../../media?page=d232&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Transaksi gagal karena status transaksi sudah berubah'); document.location.href='../../../../media?page=d232&$a'; </script>";
        }
    }

    //RESET
    if (isset($_POST['Save_ResetOutflow'])) {
        if ($StatusNcbHd == STATUS_LOCKED) {
            $q4 = mysqli_query($koneksi, "DELETE FROM
                                                tr_ncb_dt
                                            WHERE
                                                IdNcbHd = '$IdNcbHd' 
                                        ");

            $q5 = mysqli_query($koneksi, "UPDATE
                                                    tr_ncb_hd
                                                SET
                                                    StatusNcbHd = '" . STATUS_OPEN . "',
                                                    TotalNcbHd = 0,
                                                    InputBy = '$UserId',
                                                    InputDate = now(),
                                                    CashBank = null,
                                                    IdCashBankDetail = null,
                                                    IdSupplier = null,
                                                    TglNcbHd = '" . date('Y-m-d') . "',
                                                    InternalMemo = null
                                                WHERE
                                                    StatusNcbHd = '" . STATUS_LOCKED . "' AND
                                                    IdNcbHd = '$IdNcbHd'
                                                ");
            if ($q4 == true and $q5 == true) {
                echo "<script>window.alert ('Transaksi berhasil direset'); document.location.href='../../../../media?page=d232&$a'; </script>";
            } else {
                echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali'); document.location.href='../../../../media?page=d232&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Transaksi gagal karena status transaksi sudah berubah'); document.location.href='../../../../media?page=d232&$a'; </script>";
        }
    }

    //SUBMIT
    if (isset($_POST['Save_SubmitOutflow'])) {
        if ($StatusNcbHd == STATUS_LOCKED) {
            $JumlahDataVb = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataVb']));

            //echo 'JumlahDataVb = ' . $JumlahDataVb . '<br>';

            if ($Gt_all > 0) {
                // Start transaction
                mysqli_begin_transaction($koneksi);
                
                $JumlahDataSave = 0;
                $JumlahDataCurrentPay = 0; // Initialize counter

                for ($i = 1; $i <= $JumlahDataVb; $i++) {
                    $IdFinInvTag = mysqli_real_escape_string($koneksi, trim($_POST['IdFinInvTag-' . $i]));
                    $CurrentPay = mysqli_real_escape_string($koneksi, trim($_POST['CurrentPay-' . $i]));
                    $TipeTrans = mysqli_real_escape_string($koneksi, trim($_POST['TipeTrans-' . $i]));
                    $KdCoaAcc = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaAcc-' . $i]));
                    $IdProjectTagihan = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectTagihan-' . $i]));
                    $InvDate = mysqli_real_escape_string($koneksi, trim($_POST['InvDate-' . $i]));


                    if ($CurrentPay != 0 and $CurrentPay != '') {
                        $JumlahDataCurrentPay++;

                        $q4 = mysqli_query($koneksi, "UPDATE
                                                            tr_ncb_dt
                                                        SET
                                                            e_amount = '$CurrentPay',
                                                            LastUpdateBy = '$UserId',
                                                            LastUpdateDate = now()
                                                        WHERE
                                                            IdNcbHd = '$IdNcbHd' and
                                                            NoDetailTrans = '$IdFinInvTag'
                                                    ");

                        if ($q4 == true) {
                            $JumlahDataSave++;
                        }
                    }
                }

                if ($JumlahDataCurrentPay == $JumlahDataSave) {
                    // Update tr_ncb_hd: g --> b (submit)
                    $q5 = mysqli_query($koneksi, "UPDATE
                                                        tr_ncb_hd
                                                    SET
                                                        StatusNcbHd = '" . STATUS_SUBMITTED . "',
                                                        TotalNcbHd = '$Gt_all',
                                                        InputBy = '$UserId',
                                                        InputDate = now(),
                                                        CashBank = '$IdCashBank',
                                                        IdCashBankDetail = '$IdDetailCashBank',
                                                        IdSupplier = '$IdSupplier',
                                                        KeluarMasuk = '" . DIRECTION_OUT . "',
                                                        TglNcbHd = '$TglNcbHd',
                                                        InternalMemo = '$InternalMemo'
                                                    WHERE
                                                        StatusNcbHd = '" . STATUS_LOCKED . "' AND
                                                        IdNcbHd = '$IdNcbHd'
                                                    ");

                    if ($q5) {
                        mysqli_commit($koneksi);
                        echo "<script>window.alert ('Data berhasil disubmit.'); document.location.href='../../../../media?page=d232&$a'; </script>";
                    } else {
                        mysqli_rollback($koneksi);
                        echo "<script>window.alert ('Transakasi gagal, silahkan ulangi kembali q5'); document.location.href='../../../../media?page=d232&$a'; </script>";
                    }
                } else {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Transakasi gagal, silahkan ulangi kembali 3'); document.location.href='../../../../media?page=d232&$a'; </script>";
                }
            } else {
                echo "<script>window.alert ('Total transaksi harus lebih besar dari Nol'); document.location.href='../../../../media?page=d232&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Transaksi gagal karena status transaksi sudah berubah'); document.location.href='../../../../media?page=d232&$a'; </script>";
        }
    }

    //UNSUBMIT
    if (isset($_POST['Save_UnsubmitOutflow'])) {
        if ($StatusNcbHd == STATUS_SUBMITTED) {
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_ncb_hd
                                            SET
                                                StatusNcbHd = '" . STATUS_LOCKED . "',
                                                InputBy = '$UserId',
                                                InputDate = now()
                                            WHERE
                                                IdNcbHd  = '$IdNcbHd' AND
                                                StatusNcbHd = '" . STATUS_SUBMITTED . "'
                                        ");
            if ($q2 == true) {
                echo "<script>window.alert ('Data submitted successfully'); document.location.href='../../../../media?page=d232&$a'; </script>";
            } else {
                echo "<script>window.alert ('Transaksi gagal, silahkan ulangi kembali'); document.location.href='../../../../media?page=d232&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Transaksi gagal karena status transaksi sudah berubah'); document.location.href='../../../../media?page=d232&$a'; </script>";
        }
    }

    //POSTING MCB
    if (isset($_POST['Save_SavePost'])) {
        if ($StatusNcbHd == STATUS_SUBMITTED) {
            //mengambil voucher dari sys_voucher
            //new auto number
            $SetNoDoc = 'VCR';

            $tgl = date('y/m');
            $query = mysqli_query($koneksi, "SELECT MAX(IdMsVoucher) as maxid FROM  sys_voucher WHERE IdMsVoucher LIKE 'VUK/$SetNoDoc/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -4);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdMsVoucher = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

            $q10 = mysqli_query($koneksi, "INSERT INTO sys_voucher
                                                (IdMsVoucher, IssuedBy, IssuedDate, StatusVoucher, IdTransaksi)
                                                VALUES
                                                ('$IdMsVoucher', '$UserId',now(),'U','$IdNcbHd')
                                            ");
            if ($q10 == true) {
                // Start transaction for posting
                mysqli_begin_transaction($koneksi);
                
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_ncb_hd
                                                SET
                                                    StatusNcbHd = '" . STATUS_POSTED . "', 
                                                    IdMsVoucher = '$IdMsVoucher',
                                                    PostBy = '$UserId',
                                                    PostDate = now()
                                                WHERE
                                                    IdNcbHd = '$IdNcbHd' AND
                                                    StatusNcbHd = '" . STATUS_SUBMITTED . "'
                                            ");
                if ($q2 == true) {
                    // Check payment status (full or partial) - FIX N+1 QUERY PROBLEM
                    // Get all detail transactions first
                    $q20 = mysqli_query($koneksi, "SELECT
                                                        tr_ncb_dt.NoDetailTrans,
                                                        tr_ncb_dt.TipeTrans,
                                                        tr_ncb_dt.e_amount AS CurentPay
                                                    FROM
                                                        tr_ncb_dt
                                                    WHERE
                                                        tr_ncb_dt.IdNcbHd = '$IdNcbHd' AND
                                                        e_amount != 0
                                                ");

                    $Jumlah_Dataq20 = mysqli_num_rows($q20);
                    $BerhasilQ20 = 0;
                    
                    // Collect all NoDetailTrans IDs to fix N+1 problem
                    $detailTransIds = [];
                    $detailData = [];
                    while ($data_q20 = mysqli_fetch_assoc($q20)) {
                        $detailTransIds[] = "'" . mysqli_real_escape_string($koneksi, $data_q20['NoDetailTrans']) . "'";
                        $detailData[$data_q20['NoDetailTrans']] = $data_q20;
                    }
                    
                    if (!empty($detailTransIds)) {
                        // Batch query for invoice totals (fixes N+1)
                        $idsList = implode(',', $detailTransIds);
                        $q21_batch = mysqli_query($koneksi, "SELECT
                                                                IdFinInvTag,
                                                                TotalInv
                                                            FROM
                                                                tr_finance_invtagihan
                                                            WHERE
                                                                IdFinInvTag IN ($idsList)
                                                        ");
                        $invoiceTotals = [];
                        while ($row = mysqli_fetch_assoc($q21_batch)) {
                            $invoiceTotals[$row['IdFinInvTag']] = round($row['TotalInv'], 3);
                        }
                        
                        // Batch query for total paid amounts (fixes N+1)
                        $q22_batch = mysqli_query($koneksi, "SELECT
                                                                tr_ncb_dt.NoDetailTrans,
                                                                SUM(tr_ncb_dt.e_amount) AS TotalPaid
                                                            FROM
                                                                tr_ncb_dt,
                                                                tr_ncb_hd
                                                            WHERE
                                                                tr_ncb_dt.NoDetailTrans IN ($idsList) AND
                                                                tr_ncb_dt.IdNcbHd = tr_ncb_hd.IdNcbHd AND
                                                                tr_ncb_hd.StatusNcbHd IN ('" . STATUS_POSTED . "','" . STATUS_ON_PAYMENT . "','" . STATUS_COMPLETED . "')
                                                            GROUP BY
                                                                tr_ncb_dt.NoDetailTrans
                                                        ");
                        $totalPaid = [];
                        while ($row = mysqli_fetch_assoc($q22_batch)) {
                            $totalPaid[$row['NoDetailTrans']] = $row['TotalPaid'];
                        }
                        
                        // Process each detail transaction using batch data
                        foreach ($detailData as $NoDetailTrans => $data_q20) {
                            $TipeTrans = $data_q20['TipeTrans'];
                            $CurentPay = $data_q20['CurentPay'];
                            $TotalInv = isset($invoiceTotals[$NoDetailTrans]) ? $invoiceTotals[$NoDetailTrans] : 0;
                            $TotalPaid = isset($totalPaid[$NoDetailTrans]) ? $totalPaid[$NoDetailTrans] : 0;

                        //echo 'NoDetailTrans = ' . $NoDetailTrans . '<br>';
                        //echo 'TotalInv = ' . $TotalInv . '<br>';
                        //echo 'CurentPay = ' . $CurentPay . '<br>';
                        //echo 'TotalPaid = ' . $TotalPaid . '<br>';

                            if ($TotalInv == $TotalPaid and $TipeTrans == 'V') {
                                // Full payment - update invoice status
                                $q23 = mysqli_query($koneksi, "UPDATE
                                                                    tr_finance_invtagihan
                                                                SET
                                                                    StatusFinInvTag = 'c'
                                                                WHERE
                                                                    IdFinInvTag = '$NoDetailTrans' AND
                                                                    StatusFinInvTag = 'b'
                                                            ");
                                if ($q23 == true) {
                                    $BerhasilQ20++;
                                }
                            } else {
                                $BerhasilQ20++;
                                $q23 = true;
                            }
                        }
                    }

                    if ($BerhasilQ20 == $Jumlah_Dataq20) {
                        mysqli_commit($koneksi);
                        echo "<script>window.alert ('Transaksi berhasil di posting'); document.location.href='../../../../media?page=d232&$a'; </script>";
                    } else {
                        mysqli_rollback($koneksi);
                        echo "<script>window.alert ('Posting gagal, Silahkan ulangi kembali'); document.location.href='../../../../media?page=d232&$a'; </script>";
                    }
                } else {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Posting gagal, Silahkan ulangi kembali'); document.location.href='../../../../media?page=d232&$a'; </script>";
                }
            } else {
                // Voucher creation failed - no transaction to rollback
                echo "<script>window.alert ('Generate nomor voucher gagal, Silahkan ulangi kembali'); document.location.href='../../../../media?page=d232&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Transaksi gagal diposting karena status transaksi sudah berubah'); document.location.href='../../../../media?page=d232&$a'; </script>";
        }
    }
} else {
    echo "<script>window.alert ('Transaksi gagal'); document.location.href='../../../../media?page=d232&$a'; </script>";
}
