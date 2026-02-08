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

$IdProjectAccess = $_SESSION['IdProjectAccess'];
$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

$IdNcbHd = mysqli_real_escape_string($koneksi, trim($_POST['IdNcbHd']));
$IdCashBank = mysqli_real_escape_string($koneksi, trim($_POST['IdCashBank']));
$IdDetailCashBank = mysqli_real_escape_string($koneksi, trim($_POST['IdDetailCashBank']));
$Gt_all = mysqli_real_escape_string($koneksi, trim($_POST['TotalNcbHdSatuan'])); //total voucher all
$TipeTransHd = mysqli_real_escape_string($koneksi, trim($_POST['TipeTransHd']));
$IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['IdCustomer'])); //customer

$a = ('detail_1=1&detail_2=M&detail_3=' . $IdNcbHd . '&detail_4=' . $TipeTransHd);

//header
$TglNcbHd = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglNcbHd_Form'])));
$InternalMemo = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['InternalMemo_Form'])));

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

    //SAVE

    if (isset($_POST['Save_AddInflow'])) {
        if ($StatusNcbHd == 'a' or $StatusNcbHd == 'g') {
            $JumlahDataVb = mysqli_real_escape_string($koneksi, trim($_POST['JumlahDataVb']));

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
                    // update tr_ncb_hd : a --> g
                    if ($StatusNcbHd == 'a') {
                        $q5 = mysqli_query($koneksi, "UPDATE
                                                            tr_ncb_hd
                                                        SET
                                                            StatusNcbHd = 'g',
                                                            TotalNcbHd = '$Gt_all',
                                                            InputBy = '$UserId',
                                                            InputDate = now(),
                                                            CashBank = '$IdCashBank',
                                                            IdCashBankDetail = '$IdDetailCashBank',
                                                            IdSupplier = '$IdSupplier',
                                                            TglNcbHd = '$TglNcbHd',
                                                            InternalMemo = '$InternalMemo'
                                                        WHERE
                                                            StatusNcbHd = 'a' AND
                                                            IdNcbHd = '$IdNcbHd'
                                                        ");
                    } else if ($StatusNcbHd == 'g') {
                        $q5 = mysqli_query($koneksi, "UPDATE
                                                        tr_ncb_hd
                                                    SET
                                                        TotalNcbHd = '$Gt_all',
                                                        InputBy = '$UserId',
                                                        InputDate = now(),
                                                        CashBank = '$IdCashBank',
                                                        IdCashBankDetail = '$IdDetailCashBank',
                                                        IdSupplier = '$IdSupplier',
                                                        TglNcbHd = '$TglNcbHd',
                                                        InternalMemo = '$InternalMemo'
                                                    WHERE
                                                        StatusNcbHd = 'g' AND
                                                        IdNcbHd = '$IdNcbHd'
                                                    ");
                    }

                    if ($q5) {
                        echo "<script>window.alert ('Data berhasil disimpan, Customer berhasil dikunci'); document.location.href='../../../../media?page=d233&$a'; </script>";
                    } else {
                        if ($StatusNcbHd == 'a') {
                            $gagal_q5 = mysqli_query($koneksi, "UPDATE
                                                                tr_ncb_hd
                                                            SET
                                                                StatusNcbHd = 'a',
                                                                TotalNcbHd = null,
                                                                InputBy = '$UserId',
                                                                InputDate = now(),
                                                                CashBank = null,
                                                                IdCashBankDetail = null,
                                                                IdSupplier = null,
                                                                IdSupplier = null,
                                                                InternalMemo = null
                                                            WHERE
                                                                StatusNcbHd = 'g' AND
                                                                IdNcbHd = '$IdNcbHd'
                                                            ");
                        }


                        $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_ncb_dt
                                                                WHERE
                                                                    IdNcbHd = '$IdNcbHd' 
                                                            ");

                        echo "<script>window.alert ('Transakasi gagal, silahkan ulangi kembali q5'); document.location.href='../../../../media?page=d233&$a'; </script>";
                    }
                } else {
                    $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_ncb_dt
                                                            WHERE
                                                                IdNcbHd = '$IdNcbHd' 
                                                        ");
                    echo "<script>window.alert ('Transakasi gagal, silahkan ulangi kembali 1.$JumlahDataSave'); document.location.href='../../../../media?page=d233&$a'; </script>";
                }
            } else {
                echo "<script>window.alert ('Total transaksi harus lebih besar dari Nol'); document.location.href='../../../../media?page=d233&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Transaksi gagal karena status transaksi sudah berubah'); document.location.href='../../../../media?page=d233&$a'; </script>";
        }
    }


    //RESET
    if (isset($_POST['Save_ResetInflow'])) {
        if ($StatusNcbHd == 'g') {
            $q4 = mysqli_query($koneksi, "DELETE FROM
                                                tr_ncb_dt
                                            WHERE
                                                IdNcbHd = '$IdNcbHd' 
                                        ");

            $q5 = mysqli_query($koneksi, "UPDATE
                                                    tr_ncb_hd
                                                SET
                                                    StatusNcbHd = 'a',
                                                    TotalNcbHd = 0,
                                                    InputBy = '$UserId',
                                                    InputDate = now(),
                                                    CashBank = null,
                                                    IdCashBankDetail = null,
                                                    IdSupplier = null,
                                                    InternalMemo = null
                                                WHERE
                                                    StatusNcbHd = 'g' AND
                                                    IdNcbHd = '$IdNcbHd'
                                                ");
            if ($q4 == true and $q5 == true) {
                echo "<script>window.alert ('Transaksi berhasil direset'); document.location.href='../../../../media?page=d233&$a'; </script>";
            } else {
                echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali'); document.location.href='../../../../media?page=d233&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Transaksi gagal karena status transaksi sudah berubah'); document.location.href='../../../../media?page=d233&$a'; </script>";
        }
    }


    //SUBMIT
    if (isset($_POST['Save_SubmitInflow'])) {
        if ($StatusNcbHd == 'g') {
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

                    if ($JumlahDataCurrentPay == $JumlahDataSave) {
                        // update tr_ncb_hd : a --> g
                        $q5 = mysqli_query($koneksi, "UPDATE
                                                            tr_ncb_hd
                                                        SET
                                                            StatusNcbHd = 'b',
                                                            TotalNcbHd = '$Gt_all',
                                                            InputBy = '$UserId',
                                                            InputDate = now(),
                                                            CashBank = '$IdCashBank',
                                                            IdCashBankDetail = '$IdDetailCashBank',
                                                            IdSupplier = '$IdSupplier',
                                                            TglNcbHd = '$TglNcbHd',
                                                            InternalMemo = '$InternalMemo'
                                                        WHERE
                                                            StatusNcbHd = 'g' AND
                                                            IdNcbHd = '$IdNcbHd'
                                                        ");

                        if ($q5) {
                            echo "<script>window.alert ('Data berhasil disubmit.'); document.location.href='../../../../media?page=d233&$a'; </script>";
                        } else {
                            if ($StatusNcbHd == 'a') {
                                $gagal_q5 = mysqli_query($koneksi, "UPDATE
                                                                        tr_ncb_hd
                                                                    SET
                                                                        StatusNcbHd = 'a',
                                                                        TotalNcbHd = null,
                                                                        InputBy = '$UserId',
                                                                        InputDate = now(),
                                                                        CashBank = null,
                                                                        IdCashBankDetail = null,
                                                                        IdSupplier = null,
                                                                        InternalMemo = null
                                                                    WHERE
                                                                        StatusNcbHd = 'g' AND
                                                                        IdNcbHd = '$IdNcbHd'
                                                                    ");
                            }


                            $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_ncb_dt
                                                                    WHERE
                                                                        IdNcbHd = '$IdNcbHd' 
                                                                ");

                            echo "<script>window.alert ('Transakasi gagal, silahkan ulangi kembali q5'); document.location.href='../../../../media?page=d233&$a'; </script>";
                        }
                    } else {
                        echo "<script>window.alert ('Transakasi gagal, silahkan ulangi kembali 2'); document.location.href='../../../../media?page=d233&$a'; </script>";
                    }
                }
            } else {
                echo "<script>window.alert ('Total transaksi harus lebih besar dari Nol'); document.location.href='../../../../media?page=d233&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Transaksi gagal karena status transaksi sudah berubah'); document.location.href='../../../../media?page=d233&$a'; </script>";
        }
    }

    //UNSUBMIT
    if (isset($_POST['Save_UnsubmitInflow'])) {
        if ($StatusNcbHd == 'b') {
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_ncb_hd
                                            SET
                                                StatusNcbHd = 'g',
                                                InputBy = '$UserId',
                                                InputDate = now()
                                            WHERE
                                                IdNcbHd  = '$IdNcbHd' AND
                                                StatusNcbHd = 'b'
                                        ");
            if ($q2 == true) {
                echo "<script>window.alert ('Data submitted successfully'); document.location.href='../../../../media?page=d233&$a'; </script>";
            } else {
                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                        tr_ncb_hd
                                                    SET
                                                        StatusNcbHd = 'b',
                                                        InputBy = '$UserId',
                                                        InputDate = now()
                                                    WHERE
                                                        IdNcbHd  = '$IdNcbHd' AND
                                                        StatusNcbHd = 'g'
                                                ");

                echo "<script>window.alert ('Transaksi gagal, silahkan ulangi kembali'); document.location.href='../../../../media?page=d233&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Transaksi gagal karena status transaksi sudah berubah'); document.location.href='../../../../media?page=d233&$a'; </script>";
        }
    }

    //POSTING
    if (isset($_POST['Save_SavePost'])) {
        if ($StatusNcbHd == 'b') {

            $SetNoDoc = 'VIN';
            $tgl = date('y/m');
            $query = mysqli_query($koneksi, "SELECT MAX(IdMsVoucher) as maxid FROM  sys_voucher_inflow WHERE IdMsVoucher LIKE 'VUK/$SetNoDoc/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -4);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdMsVoucher = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);


            $q10 = mysqli_query($koneksi, "INSERT INTO sys_voucher_inflow
                                                        (IdMsVoucher, IssuedBy, IssuedDate, StatusVoucher, IdTransaksi)
                                                        VALUES
                                                        ('$IdMsVoucher', '$UserId',now(),'U','$IdNcbHd')
                                                    ");

            if ($q10 == true) {
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_ncb_hd
                                                SET
                                                    StatusNcbHd = 'c', 
                                                    IdMsVoucher = '$IdMsVoucher',
                                                    PostBy = '$UserId',
                                                    PostDate = now()
                                                WHERE
                                                    IdNcbHd = '$IdNcbHd' AND
                                                    StatusNcbHd = 'b'
                                            ");
                if ($q2 == true) {
                    //cek pembayuara apa full atau masuh parsial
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

                    while ($data_q20 = mysqli_fetch_assoc($q20)) {
                        $NoDetailTrans = $data_q20['NoDetailTrans'];
                        $TipeTrans  = $data_q20['TipeTrans'];
                        $CurentPay = $data_q20['CurentPay'];

                        $q21 = mysqli_query($koneksi, "SELECT
                                                            Amount AS TotalInv
                                                        FROM
                                                            tr_invoice_inflow
                                                        WHERE
                                                            IdInvInf  = '$NoDetailTrans'
                                                    ");
                        $data_q21 = mysqli_fetch_assoc($q21);
                        $TotalInv = $data_q21['TotalInv'];

                        $q22 = mysqli_query($koneksi, "SELECT
                                                            SUM(tr_ncb_dt.e_amount) AS TotalPaid
                                                        FROM
                                                            tr_ncb_dt,
                                                            tr_ncb_hd
                                                        WHERE
                                                            tr_ncb_dt.NoDetailTrans = '$NoDetailTrans' AND
                                                            tr_ncb_dt.IdNcbHd = tr_ncb_hd.IdNcbHd AND
                                                            tr_ncb_hd.StatusNcbHd in ('c','d','e')
                                                    ");
                        $data_q22 = mysqli_fetch_assoc($q22);
                        $TotalPaid = $data_q22['TotalPaid'];

                        //echo 'NoDetailTrans = ' . $NoDetailTrans . '<br>';
                        //echo 'TotalInv = ' . $TotalInv . '<br>';
                        //echo 'CurentPay = ' . $CurentPay . '<br>';
                        //echo 'TotalPaid = ' . $TotalPaid . '<br>';

                        if ($TotalInv == $TotalPaid) {
                            //full bayar
                            $q23 = mysqli_query($koneksi, "UPDATE
                                                                tr_invoice_inflow
                                                            SET
                                                                StatusInvInf = 'b'
                                                            WHERE
                                                                IdInvInf   = '$NoDetailTrans' AND
                                                                StatusInvInf = 'a'
                                                        ");
                            if ($q23 == true) {
                                $BerhasilQ20++;
                            }
                        } else {
                            $BerhasilQ20++;
                            $q23 = true;
                        }
                    }


                    if ($BerhasilQ20 == $Jumlah_Dataq20) {
                        echo "<script>window.alert ('Transaksi berhasil di posting'); document.location.href='../../../../media?page=d233&$a'; </script>";
                    } else {
                        $gagal_q10 = mysqli_query($koneksi, "DELETE FROM
                                                                sys_voucher_inflow
                                                            WHERE
                                                                IdMsVoucher = '$IdMsVoucher' AND
                                                                IssuedBy = '$UserId' AND
                                                                IdTransaksi = '$IdNcbHd'
                                                            ");

                        $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                                tr_ncb_hd
                                                            SET
                                                                StatusNcbHd = 'b', 
                                                                IdMsVoucher = null,
                                                                PostBy = null,
                                                                PostDate = null
                                                            WHERE
                                                                IdNcbHd = '$IdNcbHd' AND
                                                                StatusNcbHd = 'c'
                                                            ");

                        $gagal_q23 = mysqli_query($koneksi, "UPDATE
                                                                    tr_invoice_inflow
                                                                SET
                                                                    StatusInvInf = 'a'
                                                                WHERE
                                                                    IdInvInf   = '$NoDetailTrans' AND
                                                                    StatusInvInf = 'b'
                                                                ");

                        echo "<script>window.alert ('Posting gagal, Silahkan ulangi kembali 1'); document.location.href='../../../../media?page=d233&$a'; </script>";
                    }
                } else {
                    $gagal_q10 = mysqli_query($koneksi, "DELETE FROM
                                                            sys_voucher_inflow
                                                        WHERE
                                                            IdMsVoucher = '$IdMsVoucher' AND
                                                            IssuedBy = '$UserId' AND
                                                            IdTransaksi = '$IdNcbHd'
                                                        ");

                    $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                            tr_ncb_hd
                                                        SET
                                                            StatusNcbHd = 'b', 
                                                            IdMsVoucher = null,
                                                            PostBy = null,
                                                            PostDate = null
                                                        WHERE
                                                            IdNcbHd = '$IdNcbHd' AND
                                                            StatusNcbHd = 'c'
                                                        ");

                    echo "<script>window.alert ('Posting gagal, Silahkan ulangi kembali'); document.location.href='../../../../media?page=d233&$a'; </script>";
                }
            } else {
                $gagal_q10 = mysqli_query($koneksi, "DELETE FROM
                                                            sys_voucher_inflow
                                                        WHERE
                                                            IdMsVoucher = '$IdMsVoucher' AND
                                                            IssuedBy = '$UserId' AND
                                                            IdTransaksi = '$IdNcbHd' 
                                                        ");

                echo "<script>window.alert ('Generate nomor voucher gagal, Silahkan ulangi kembali'); document.location.href='../../../../media?page=d233&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Transaksi gagal diposting karena status transaksi sudah berubah'); document.location.href='../../../../media?page=d233&$a'; </script>";
        }
    }
} else {
    echo "<script>window.alert ('Silahkan input data yang diperlukan !'); document.location.href='../../../../media?page=d233&$a'; </script>";
}
