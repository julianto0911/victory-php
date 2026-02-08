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

//default
$IdIntTrans = mysqli_real_escape_string($koneksi, trim($_POST['IdIntTrans']));
$a = ('detail_1=5&detail_2=' . $IdIntTrans);
$b = ('detail_1=5');

//content
$CashBankAsal = mysqli_real_escape_string($koneksi, trim($_POST['CashBankAsal']));
$CashBankAsalDetail_mix = mysqli_real_escape_string($koneksi, trim($_POST['CashBankAsalDetail']));
$PecahAsal = explode(",", $CashBankAsalDetail_mix);
$CashBankAsalDetail = $PecahAsal[0];
$KdCoaAsal = $PecahAsal[1];


$CashBankTujuan = mysqli_real_escape_string($koneksi, trim($_POST['CashBankTujuan']));
$CashBankTujuanDetail_mix = mysqli_real_escape_string($koneksi, trim($_POST['CashBankTujuanDetail']));
$PecahTujuan = explode(",", $CashBankTujuanDetail_mix);
$CashBankTujuanDetail = $PecahTujuan[0];
$KdCoaTujuan = $PecahTujuan[1];


$TglIntTrans = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglIntTrans_Form'])));
$KetIntTrans = mysqli_real_escape_string($koneksi, trim($_POST['KetIntTrans']));

$JumlahIntTransKotor = mysqli_real_escape_string($koneksi, trim($_POST['JumlahIntTrans']));
$JumlahIntTransKotor1 = trim(preg_replace("/[^0-9,]/", "", $JumlahIntTransKotor), ".,");
$JumlahIntTrans = trim(preg_replace("/[,]/", ".", $JumlahIntTransKotor1), ".,");


//reveiced
$BankRefAsal = mysqli_real_escape_string($koneksi, trim($_POST['BankRefAsal']));
$BankRefTujuan = mysqli_real_escape_string($koneksi, trim($_POST['BankRefTujuan']));
$KdCoaCost = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaCost']));
$BebanBiayaKe = mysqli_real_escape_string($koneksi, trim($_POST['BebanBiayaKe']));
$TglRecIntTrans = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglRecIntTrans_Form'])));

$JumlahCostKotor = mysqli_real_escape_string($koneksi, trim($_POST['JumlahCost']));
$JumlahCostKotor1 = trim(preg_replace("/[^0-9,]/", "", $JumlahCostKotor), ".,");
$JumlahCost = trim(preg_replace("/[,]/", ".", $JumlahCostKotor1), ".,");


//setoing coa
$KdCoa_Transit = '10001199';


//status
$q1 = mysqli_query($koneksi, "SELECT
                                StatusIntTrans
                            FROM
                                tr_internaltransfer
                            WHERE
                                IdIntTrans = '$IdIntTrans' 
                            ");

$data_q1 = mysqli_fetch_assoc($q1);
$StatusIntTrans = $data_q1['StatusIntTrans'];


//jika pengembakian dari pc
if ($CashBankAsal == 'cash') {
    //ambil id project asal cash
    $q1000 = mysqli_query($koneksi, "SELECT
                                        IdProject As IdProjectAsalCash
                                    FROM
                                        ms_kas
                                    WHERE
                                        IdMsKas = '$CashBankAsalDetail'
                                    ");
    $data_q1000 = mysqli_fetch_assoc($q1000);
    $IdProjectAsalCash = $data_q1000['IdProjectAsalCash'];
} else {
    $IdProjectAsalCash = 0;
}


//SAVE
if (isset($_POST['BttnSave'])) {
    if ($StatusIntTrans == 'a' or $StatusIntTrans == 'g') {
        //update tr_internaltransfer a --> g
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_internaltransfer
                                        SET
                                            TglIntTrans = '$TglIntTrans',
                                            CashBankAsal = '$CashBankAsal',
                                            CashBankAsalDetail = '$CashBankAsalDetail',
                                            CashBankTujuan = '$CashBankTujuan',
                                            CashBankTujuanDetail = '$CashBankTujuanDetail',
                                            JumlahIntTrans = '$JumlahIntTrans',
                                            KetIntTrans = '$KetIntTrans',
                                            LastUpdateBy = '$UserId',
                                            LastUpdateDate = now(),
                                            StatusIntTrans = 'g'
                                        WHERE
                                            IdIntTrans  = '$IdIntTrans' AND
                                            StatusIntTrans in ('a','g')
                                    ");
        if ($q2 == true) {
            echo "<script>window.alert ('Transaksi behasil disimpan'); document.location.href='../../../../media?page=d235&$a'; </script>";
        } else {
            echo "<script>window.alert ('Transaksi gagal, silahkan ulangi kembali'); document.location.href='../../../../media?page=d235&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status transaksi sudah berubah'); document.location.href='../../../../media?page=d235&$a'; </script>";
    }
}

//DELETE
if (isset($_POST['BttnDelete'])) {
    if ($StatusIntTrans == 'a' or $StatusIntTrans == 'g') {
        //delete
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                            tr_internaltransfer
                                        WHERE
                                            IdIntTrans = '$IdIntTrans' AND
                                            StatusIntTrans in ('a','g')
                                    ");
        if ($q2 == true) {
            echo "<script>window.alert ('Delete data behasil, anda akan diarahkan ke halaman index'); document.location.href='../../../../media?page=d230&$b'; </script>";
        } else {
            echo "<script>window.alert ('delete gagal silahkan ulangi kembali'); document.location.href='../../../../media?page=d235&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('delete gagal karena status transaksi sudah berubah'); document.location.href='../../../../media?page=d235&$a'; </script>";
    }
}

//SUBMIT
if (isset($_POST['BttnSubmit'])) {
    if ($StatusIntTrans == 'g') {
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_internaltransfer
                                        SET
                                            StatusIntTrans = 'b',
                                            LastUpdateBy = '$UserId',
                                            LastUpdateDate = now()
                                        WHERE
                                            IdIntTrans  = '$IdIntTrans' AND
                                            StatusIntTrans in ('g')
                                    ");
        if ($q2 == true) {
            echo "<script>window.alert ('Submit berhasil'); document.location.href='../../../../media?page=d235&$a'; </script>";
        } else {
            echo "<script>window.alert ('Submit gagal, silahkan ulangi kembali'); document.location.href='../../../../media?page=d235&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Submit gagal karena status sudah bubah atau transaksi belum di save'); document.location.href='../../../../media?page=d235&$a'; </script>";
    }
}

//unSUBMIT
if (isset($_POST['BttnUnsubmit'])) {
    if ($StatusIntTrans == 'b') {
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_internaltransfer
                                        SET
                                            StatusIntTrans = 'g',
                                            LastUpdateBy = '$UserId',
                                            LastUpdateDate = now()
                                        WHERE
                                            IdIntTrans  = '$IdIntTrans' AND
                                            StatusIntTrans = 'b'
                                    ");
        if ($q2 == true) {
            echo "<script>window.alert ('Unsubmit berhasil'); document.location.href='../../../../media?page=d235&$a'; </script>";
        } else {
            echo "<script>window.alert ('Unsubmit gagal, silahkan ulangi kembali'); document.location.href='../../../../media?page=d235&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Unsubmit gagal karena status sudah berubah'); document.location.href='../../../../media?page=d235&$a'; </script>";
    }
}

//POSTING
if (isset($_POST['BttnPost'])) {

    if ($StatusIntTrans == 'b') {
        //JURNAL NUMBER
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

        //JOURNAL HEADER
        $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_hd
                                            (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$TglIntTrans', '$IdIntTrans', 'y', 'Cash In Transit', 'c', '$UserId', now(), '$UserId', now(), 0)
                                        ");

        if ($qGlHd == true) {
            //JOURNAL DT
            $qGlDt_C = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$KdCoa_Transit', '0', 'D', '$JumlahIntTrans', '$IdIntTrans', 'Cash In Transit', 0)
                                            ");

            $qGlDt_D = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$KdCoaAsal', '$IdProjectAsalCash', 'C', '$JumlahIntTrans', '$IdIntTrans', 'Cash In Transit', 0)
                                                ");

            if ($qGlDt_C == true and $qGlDt_D == true) {
                //tr_internaltransfer b --> c
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_internaltransfer
                                                SET
                                                    StatusIntTrans = 'c',
                                                    PostBy = '$UserId',
                                                    PostDate = now()
                                                WHERE
                                                    IdIntTrans  = '$IdIntTrans' AND
                                                    StatusIntTrans = 'b'
                                            ");

                if ($q2 == true) {
                    echo "<script>window.alert ('Posting berhasil.'); document.location.href='../../../../media?page=d235&$a'; </script>";
                } else {
                    $gagal_qGlHd = mysqli_query($koneksi, "DELETE FROM
                                                                tr_gl_hd
                                                            WHERE
                                                                IdGlHd = '$IdGlHd' AND
                                                                NoRef = '$IdIntTrans' AND
                                                                StatusGlHd = 'c' AND
                                                                KetGlHd = 'Cash In Transit'
                                                        ");

                    $gagal_qGlDt = mysqli_query($koneksi, "DELETE FROM
                                                                tr_gl_dt
                                                            WHERE
                                                                IdGlHd = '$IdGlHd' AND
                                                                NoRefDt = '$IdIntTrans' AND
                                                                KetGlDt = 'Cash In Transit'
                                                        ");

                    echo "<script>window.alert ('Posting gagal, Silahkan ualangi kembali'); document.location.href='../../../../media?page=d235&$a'; </script>";
                }
            } else {
                $gagal_qGlHd = mysqli_query($koneksi, "DELETE FROM
                                                            tr_gl_hd
                                                        WHERE
                                                            IdGlHd = '$IdGlHd' AND
                                                            NoRef = '$IdIntTrans = ' AND
                                                            StatusGlHd = 'c' 
                                                    ");

                echo "<script>window.alert ('Posting gagal, Silahkan ualangi kembali'); document.location.href='../../../../media?page=d235&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Posting gagal, Silahkan ualangi kembali'); document.location.href='../../../../media?page=d235&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Posting gagal karena status sudah berubah'); document.location.href='../../../../media?page=d235&$a'; </script>";
    }
}

//RECEIVED
if (isset($_POST['BttnReceived'])) {
    if ($StatusIntTrans == 'c') {
        if ($JumlahCost > 0) {
            if ($KdCoaCost != '0' and $BebanBiayaKe != '0') {
                $CekCost = 1;
            } else {
                $CekCost = 0;
            }
        } else {
            $CekCost = 1;
        }

        if ($CekCost == 1) {
            //JURNAL NUMBER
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

            //JOURNAL HEADER
            $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_hd
                                            (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$TglRecIntTrans', '$IdIntTrans', 'y', 'Received Cash In Transit', 'c', '$UserId', now(), '$UserId', now(), 0)
                                        ");

            if ($qGlHd == true) {
                //JOURNAL DT
                $qGlDt_1 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_gl_dt
                                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                VALUES
                                                                ('$IdGlHd', '$KdCoa_Transit', '0', 'C', '$JumlahIntTrans', '$IdIntTrans', 'Received Cash In Transit', 0)
                                                            ");

                if ($JumlahCost > 0) {
                    if ($BebanBiayaKe == 'asal') {
                        $qGlDt_2 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_gl_dt
                                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                VALUES
                                                                ('$IdGlHd', '$KdCoaTujuan', '0', 'D', '$JumlahIntTrans', '$IdIntTrans', 'Received Cash In Transit', 0)
                                                            ");
                        $qGlDt_4 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_gl_dt
                                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                VALUES
                                                                ('$IdGlHd', '$KdCoaAsal', '0', 'C', '$JumlahCost', '$IdIntTrans', 'Received Cash In Transit', 0)
                                                                ");

                        $qGlDt_3 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_gl_dt
                                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                VALUES
                                                                ('$IdGlHd', '$KdCoaCost', '0', 'D', '$JumlahCost', '$IdIntTrans', 'Received Cash In Transit', 0)
                                                            ");
                    } else  if ($BebanBiayaKe == 'tujuan') {
                        $qGlDt_2 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_gl_dt
                                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                VALUES
                                                                ('$IdGlHd', '$KdCoaTujuan', '0', 'D', '" . ($JumlahIntTrans - $JumlahCost) . "', '$IdIntTrans', 'Received Cash In Transit', 0)
                                                            ");
                        $qGlDt_3 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_gl_dt
                                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                VALUES
                                                                ('$IdGlHd', '$KdCoaCost', '0', 'D', '$JumlahCost', '$IdIntTrans', 'Received Cash In Transit', 0)
                                                            ");

                        $qGlDt_4 = true;
                    }
                } else {
                    $qGlDt_2 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_gl_dt
                                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                VALUES
                                                                ('$IdGlHd', '$KdCoaTujuan', '0', 'D', '$JumlahIntTrans', '$IdIntTrans', 'Received Cash In Transit', 0)
                                                            ");
                    $qGlDt_1 = true;
                    $qGlDt_3 = true;
                    $qGlDt_4 = true;
                }


                if ($qGlDt_1 == true and $qGlDt_2 == true and $qGlDt_3 == true and $qGlDt_4 == true) {
                    //generate vouceher
                    $SetNoDoc = 'VIT';
                    $tgl = date('y/m');
                    $query = mysqli_query($koneksi, "SELECT MAX(IdMsVoucher) as maxid FROM  sys_voucher_internaltransfer WHERE IdMsVoucher LIKE 'VUK/$SetNoDoc/$tgl/%'");
                    $result = mysqli_fetch_array($query);
                    $maxid = $result['maxid'];
                    $no_urut = substr($maxid, -4);
                    if ($no_urut == "") {
                        $new_urut = 1;
                    } else {
                        $new_urut = $no_urut + 1;
                    }
                    $IdMsVoucher = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

                    $q10 = mysqli_query($koneksi, "INSERT INTO sys_voucher_internaltransfer
                                                        (IdMsVoucher, IssuedBy, IssuedDate, StatusVoucher, IdTransaksi)
                                                        VALUES
                                                        ('$IdMsVoucher', '$UserId',now(),'U','$IdIntTrans')
                                                    ");

                    if ($q10 == true) {
                        //tr_internaltransfer d --> e
                        $q2 = mysqli_query($koneksi, "UPDATE
                                                            tr_internaltransfer
                                                        SET
                                                            StatusIntTrans = 'e',
                                                            ReceivedBy = '$UserId',
                                                            ReceivedDate = now(),
                                                            BankRefAsal = '$BankRefAsal',
                                                            BankRefTujuan = '$BankRefTujuan',
                                                            IdMsVoucher = '$IdMsVoucher',
                                                            TglRecIntTrans = '$TglRecIntTrans',
                                                            KdCoaCost = '$KdCoaCost',
                                                            JumlahCost = '$JumlahCost',
                                                            BebanBiayaKe = '$BebanBiayaKe'
                                                        WHERE
                                                            IdIntTrans  = '$IdIntTrans' AND
                                                            StatusIntTrans = 'c'
                                                    ");
                        if ($q2 == true) {
                            echo "<script>window.alert ('Transaction completed'); document.location.href='../../../../media?page=d235&$a'; </script>";
                        } else {
                            $gagal_qGlHd = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_gl_hd
                                                                WHERE
                                                                    IdGlHd = '$IdGlHd' AND
                                                                    NoRef = '$IdIntTrans' AND
                                                                    StatusGlHd = 'c' AND
                                                                    KetGlHd = 'Received Cash In Transit'
                                                            ");

                            $gagal_qGlDt = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_gl_dt
                                                                WHERE
                                                                    IdGlHd = '$IdGlHd' AND
                                                                    NoRefDt = '$IdIntTrans' AND
                                                                    KetGlDt = 'Received Cash In Transit'
                                                                ");

                            $gagal_q10 = mysqli_query($koneksi, "DELETE FROM
                                                                    sys_voucher_internaltransfer
                                                                    where
                                                                    IdMsVoucher = '$IdMsVoucher' AND
                                                                    IdTransaksi= '$IdIntTrans' AND
                                                                    StatusVoucher = 'U'
                                                                ");

                            echo "<script>window.alert ('Receive gagal, Silahkan ulangi kembali 1'); document.location.href='../../../../media?page=d235&$a'; </script>";
                        }
                    } else {
                        $gagal_qGlHd = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_gl_hd
                                                                WHERE
                                                                    IdGlHd = '$IdGlHd' AND
                                                                    NoRef = '$IdIntTrans' AND
                                                                    StatusGlHd = 'c' AND
                                                                    KetGlHd = 'Received Cash In Transit'
                                                            ");

                        $gagal_qGlDt = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_gl_dt
                                                                WHERE
                                                                    IdGlHd = '$IdGlHd' AND
                                                                    NoRefDt = '$IdIntTrans' AND
                                                                    KetGlDt = 'Received Cash In Transit'
                                                                ");

                        echo "<script>window.alert ('Receive gagal, Silahkan ulangi kembali 2'); document.location.href='../../../../media?page=d235&$a'; </script>";
                    }
                } else {
                    $gagal_qGlHd = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_gl_hd
                                                                    WHERE
                                                                        IdGlHd = '$IdGlHd' AND
                                                                        NoRef = '$IdIntTrans' AND
                                                                        StatusGlHd = 'c' AND
                                                                        KetGlHd = 'Received Cash In Transit'
                                                                ");

                    echo "<script>window.alert ('Receive gagal, Silahkan ulangi kembali 3'); document.location.href='../../../../media?page=d235&$a'; </script>";
                }
            } else {
                echo "<script>window.alert ('Receive gagal, Silahkan ulangi kembali 4'); document.location.href='../../../../media?page=d235&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Silahkan cek data cost'); document.location.href='../../../../media?page=d235&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Received gagal karena status sudah berubah'); document.location.href='../../../../media?page=d235&$a'; </script>";
    }
}

//CANCEL POSTING
if (isset($_POST['BttnCancel'])) {
    if ($StatusIntTrans == 'c') {
        //JOURNAL AUTO NUMBER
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

        try {
            //ADD JOURNAL HEADER
            $q20 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_hd
                                                (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd_New', '" . date('Y-m-d') . "', '$IdIntTrans', 'y', 'Revoke cash in transit $IdIntTrans', 'c', '$UserId', now(), '$UserId', now(), 0)
                                            ");


            $q101 = mysqli_query($koneksi, "SELECT
                                                tr_gl_hd.IdGlHd AS IdGlHdLama
                                            FROM
                                                tr_gl_hd
                                            WHERE
                                                tr_gl_hd.NoRef = '$IdIntTrans' AND
                                                tr_gl_hd.StatusGlHd = 'c' AND
                                                tr_gl_hd.KetGlHd = 'Cash In Transit'
                                            order by
                                                tr_gl_hd.IdGlHd DESC
                                            ");
            $data_q101 = mysqli_fetch_assoc($q101);
            $IdGlHdLama = $data_q101['IdGlHdLama'];

            //MENGAMBNIL JURMNAL LAMA
            $q100 = mysqli_query($koneksi, "SELECT
                                            tr_gl_dt.KdCoaDetail AS KdCoa_Asal,
                                            tr_gl_dt.IdProject AS IdProject_Asal,
                                            tr_gl_dt.Posisi AS Posisi_Asal,
                                            tr_gl_dt.NilaiDt AS NilaiDt_Asal
                                        FROM
                                            tr_gl_dt
                                        WHERE
                                            tr_gl_dt.IdGlHd = '$IdGlHdLama' 
                                    ");

            $JumlahLine_q100 = mysqli_num_rows($q100);
            $JumlahBerhasil_q22 = 0;
            while ($data_q100 = mysqli_fetch_assoc($q100)) {
                $KdCoa_Asal = $data_q100['KdCoa_Asal'];
                $IdProject_Asal = $data_q100['IdProject_Asal'];
                $NilaiDt_Asal = $data_q100['NilaiDt_Asal'];

                $Posisi_Asal = $data_q100['Posisi_Asal'];
                if ($Posisi_Asal == 'D') {
                    $Posisi_New = 'C';
                } else {
                    $Posisi_New = 'D';
                }

                $q22 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd_New', '$KdCoa_Asal', '$IdProject_Asal', '$Posisi_New', '$NilaiDt_Asal', '$IdIntTrans', 'Revoke cash in transit $IdIntTrans', 0)
                                                ");
                if ($q22 == true) {
                    $JumlahBerhasil_q22++;
                }
            }

            if ($JumlahLine_q100 == $JumlahBerhasil_q22) {
                $q21 = mysqli_query($koneksi, "UPDATE
                                                    tr_internaltransfer
                                                SET
                                                    StatusIntTrans = 'g',
                                                    LastUpdateBy = '$UserId',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    StatusIntTrans = 'c' AND
                                                    IdIntTrans  = '$IdIntTrans'
                                            ");

                if ($q20 && $q21 && $q22) {
                    mysqli_commit($koneksi);
                    echo "<script>window.alert ('Casc berhasil.'); document.location.href='../../../../media?page=d235&$a'; </script>";
                } else {
                    mysqli_rollback($koneksi);

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
                    );
                }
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
        echo "<script>window.alert ('Cancel gagal karena status sudah berubah'); document.location.href='../../../../media?page=d235&$a'; </script>";
    }
}

//VOID COMPLETE TRANSACTION
if (isset($_POST['BttnVoid'])) {
    if ($StatusIntTrans == 'e') {
        //
        $IdMsVoucher = mysqli_real_escape_string($koneksi, trim($_POST['IdMsVoucher']));

        //=====> JOURNAL AUTO NUMBER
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

        try {
            $q000 = mysqli_query($koneksi, "SELECT
                                                tr_gl_hd.TglGlHd as TglGlHd_Asal
                                            FROM
                                                tr_gl_hd
                                            WHERE
                                                tr_gl_hd.NoRef = '$IdIntTrans' AND
                                                tr_gl_hd.StatusGlHd = 'c' AND
                                                tr_gl_hd.KetGlHd in ('Cash In Transit', 'Received Cash In Transit')
                                            order by
                                                tr_gl_hd.IdGlHd DESC
                                            LIMIT 1
                                        ");
            $data_q000 = mysqli_fetch_assoc($q000);
            $TglGlHd_Asal = $data_q000['TglGlHd_Asal'];
            
            
            //=====> ADD JOURNAL HEADER
            $q20 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_hd
                                                (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                            VALUES
                                                ('$IdGlHd_New', '$TglGlHd_Asal', '$IdIntTrans', 'y', 'Revoke cash in transit $IdIntTrans', 'c', '$UserId', now(), '$UserId', now(), 0)
                                            ");

            $q101 = mysqli_query($koneksi, "SELECT
                                                tr_gl_hd.IdGlHd AS IdGlHdLama
                                            FROM
                                                tr_gl_hd
                                            WHERE
                                                tr_gl_hd.NoRef = '$IdIntTrans' AND
                                                tr_gl_hd.StatusGlHd = 'c' AND
                                                tr_gl_hd.KetGlHd in ('Cash In Transit', 'Received Cash In Transit')
                                            order by
                                                tr_gl_hd.IdGlHd DESC
                                            LIMIT 2
                                        ");


            while ($data_q101 = mysqli_fetch_assoc($q101)) {
                $IdGlHdLama = $data_q101['IdGlHdLama'];

                //echo 'IdGlHdLama = ' . $IdGlHdLama . '<br>';

                $q100 = mysqli_query($koneksi, "SELECT
                                                    tr_gl_dt.KdCoaDetail AS KdCoa_Asal,
                                                    tr_gl_dt.IdProject AS IdProject_Asal,
                                                    tr_gl_dt.Posisi AS Posisi_Asal,
                                                    tr_gl_dt.NilaiDt AS NilaiDt_Asal
                                                FROM
                                                    tr_gl_dt
                                                WHERE
                                                    tr_gl_dt.IdGlHd = '$IdGlHdLama' 
                                            ");
                $JumlahLine_q100 = mysqli_num_rows($q100);
                $JumlahBerhasil_q22 = 0;

                while ($data_q100 = mysqli_fetch_assoc($q100)) {
                    $KdCoa_Asal = $data_q100['KdCoa_Asal'];
                    $IdProject_Asal = $data_q100['IdProject_Asal'];
                    $NilaiDt_Asal = $data_q100['NilaiDt_Asal'];

                    $Posisi_Asal = $data_q100['Posisi_Asal'];
                    if ($Posisi_Asal == 'D') {
                        $Posisi_New = 'C';
                    } else {
                        $Posisi_New = 'D';
                    }


                    $q22 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd_New', '$KdCoa_Asal', '$IdProject_Asal', '$Posisi_New', '$NilaiDt_Asal', '$IdIntTrans', 'Revoke cash in transit $IdIntTrans', 0)
                                                    ");

                    if ($q22 == true) {
                        $JumlahBerhasil_q22++;
                    }
                }
            }


            if ($JumlahLine_q100 == $JumlahBerhasil_q22) {
                $q21 = mysqli_query($koneksi, "UPDATE
                                                    tr_internaltransfer
                                                SET
                                                    StatusIntTrans = 'v',
                                                    LastUpdateBy = '$UserId',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    StatusIntTrans = 'e' AND
                                                    IdIntTrans  = '$IdIntTrans'
                                            ");

                //voucher
                $q23 = mysqli_query($koneksi, "UPDATE
                                                    sys_voucher_internaltransfer
                                                SET
                                                    StatusVoucher = 'C'
                                                WHERE
                                                    StatusVoucher = 'U' AND
                                                    IdMsVoucher  = '$IdMsVoucher' AND
                                                    IdTransaksi = '$IdIntTrans'
                                            ");

                if ($q20 && $q21 && $q22 && $q23) {
                    mysqli_commit($koneksi);
                    echo "<script>window.alert ('The transaction has been successfully voided. 您的交易已被作废。'); document.location.href='../../../../media?page=d235&$a'; </script>";
                } else {
                    mysqli_rollback($koneksi);

                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
                    );
                }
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
        echo "<script>window.alert ('Void gagal karena status sudah berubah'); document.location.href='../../../../media?page=d235&$a'; </script>";
    }
}
