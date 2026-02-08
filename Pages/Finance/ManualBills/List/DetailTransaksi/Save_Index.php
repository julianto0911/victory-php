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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');
error_reporting(0);

//default
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindow_Index']));
$IdMvb = mysqli_real_escape_string($koneksi, trim($_POST['IdMvb_Index']));
$a = ('detail_1=1&detail_2=' . $IdMvb);
$b = ('detail_1=1');

//content
$Gt_Dpp = mysqli_real_escape_string($koneksi, trim($_POST['Gt_Dpp']));
$Gt_Ppn = mysqli_real_escape_string($koneksi, trim($_POST['Gt_Ppn']));
$Gt_Pph = mysqli_real_escape_string($koneksi, trim($_POST['Gt_Pph']));
$Gt_Subtotal = mysqli_real_escape_string($koneksi, trim($_POST['Gt_Subtotal']));
$Gt_DppLain = mysqli_real_escape_string($koneksi, trim($_POST['Gt_DppLain']));

$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));
$IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['IdSupplier']));

$InvNo = mysqli_real_escape_string($koneksi, trim($_POST['InvNo']));
$InvDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['InvDate'])));
$InvDueDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['InvDueDate'])));
$PaySchDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['PaySchDate'])));
$KetMvb = mysqli_real_escape_string($koneksi, trim($_POST['KetMvb']));

//setting
$KdCoaPpn = '10009100'; //ppn masukan
$KdCoaPph = '20004001'; //pph 


$IdKategoriBillsMix = mysqli_real_escape_string($koneksi, trim($_POST['IdKategoriBills']));
$Pecah = explode(",", $IdKategoriBillsMix);
$IdKategoriBills = $Pecah[0];
$KdCoaHutangDagang = $Pecah[1];


$q1 = mysqli_query($koneksi, "SELECT
                                    StatusMvb
                                FROM
                                    tr_manualbill
                                WHERE
                                    tr_manualbill.IdMvb = '$IdMvb' 
                            ");
$data_q1 = mysqli_fetch_assoc($q1);
$StatusMvb = $data_q1['StatusMvb'];


//SAVE
if (isset($_POST['Save_Mvb'])) {
    if ($StatusMvb == 'a') {
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_manualbill
                                        SET
                                            InvNo = '$InvNo',
                                            InvDate= '$InvDate',
                                            InvDueDate= '$InvDueDate',
                                            PaySchDate= '$PaySchDate',
                                            KetMvb= '$KetMvb',
                                            InputBy= '$UserId',
                                            InputDate= now(),
                                            IdSupplier= '$IdSupplier',
                                            IdProject= '$IdProject',
                                            TotalDpp= '$Gt_Dpp',
                                            TotalPpn= '$Gt_Ppn',
                                            TotalPph= '$Gt_Pph',
                                            TotalInv= '$Gt_Subtotal',
                                            IdKategoriBills= '$IdKategoriBills',
                                            TotalDppNilaiLain = '$Gt_DppLain'
                                        where
                                            IdMvb = '$IdMvb' AND
                                            StatusMvb= 'a'
                                    ");

        if ($q2 == true) {
            echo "<script>window.alert ('Data saved successfully'); document.location.href='../../../../../media?page=d241&$a'; </script>";
        } else {
            echo "<script>window.alert ('Transaksi gagal Silahkan ulangi kembali'); document.location.href='../../../../../media?page=d241&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status transaksi sudah berubah'); document.location.href='../../../../../media?page=d241&$a'; </script>";
    }
}

//SUBMIT
if (isset($_POST['Save_SubmitMvb'])) {
    if ($StatusMvb == 'a') {
        if ($Gt_Subtotal != 0) {
            //add tax pph
            if ($Gt_Pph != 0) {
                $q40 = mysqli_query($koneksi, "SELECT
                                                    tr_manualbill_dt.IdPph AS IdPphSubmit,
                                                    SUM(tr_manualbill_dt.NilaiDpp) AS TotalDppFullSubmit,
                                                    SUM(tr_manualbill_dt.NilaiPph) AS TotalPphSubmit
                                                FROM
                                                    tr_manualbill_dt
                                                WHERE
                                                    tr_manualbill_dt.IdMvb = '$IdMvb'
                                                GROUP BY
                                                    tr_manualbill_dt.IdPph
                                            ");
                $Jumlahq40 = mysqli_num_rows($q40);
                $Berhasil_q40 = 0;
                while ($data_q40 = mysqli_fetch_assoc($q40)) {
                    $IdPphSubmit = $data_q40['IdPphSubmit'];
                    $TotalDppFullSubmit = $data_q40['TotalDppFullSubmit'];
                    $TotalPphSubmit = $data_q40['TotalPphSubmit'];

                    $q3 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_tax_hd
                                                        (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, IdTrUpload, Dpp, DppNilaiLain)
                                                        VALUES
                                                        ('0', '$InvDate', '$IdPphSubmit', 'i', '$InvNo', '$TotalPphSubmit', 0, '$IdMvb', 'a', '$UserId', now(), 0 ,'$TotalDppFullSubmit' ,'$TotalDppFullSubmit')
                                                ");
                    if ($q3 == true) {
                        $Berhasil_q40++;
                    }

                    if ($Berhasil_q40 == $Jumlahq40) {
                        $lanjutSubmit = 1;
                    } else {
                        $lanjutSubmit = 0;
                    }
                }
            } else {
                $lanjutSubmit = 1;
            }

            if ($lanjutSubmit == 1) {
                $q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_manualbill
                                                SET
                                                    StatusMvb = 'b',
                                                    InvNo = '$InvNo',
                                                    InvDate= '$InvDate',
                                                    InvDueDate= '$InvDueDate',
                                                    PaySchDate= '$PaySchDate',
                                                    KetMvb= '$KetMvb',
                                                    InputBy= '$UserId',
                                                    InputDate= now(),
                                                    IdSupplier= '$IdSupplier',
                                                    IdProject= '$IdProject',
                                                    TotalDpp= '$Gt_Dpp',
                                                    TotalPpn= '$Gt_Ppn',
                                                    TotalPph= '$Gt_Pph',
                                                    TotalInv= '$Gt_Subtotal',
                                                    IdKategoriBills= '$IdKategoriBills',
                                                    TotalDppNilaiLain = '$Gt_DppLain'
                                                where
                                                    IdMvb = '$IdMvb' AND
                                                    StatusMvb = 'a'
                                            ");

                if ($q2 == true) {
                    echo "<script>window.alert ('Data submitted successfully'); document.location.href='../../../../../media?page=d241&$a'; </script>";
                } else {
                    echo "<script>window.alert ('Transaksi gagal karena status transaksi sudah berubah'); document.location.href='../../../../../media?page=d241&$a'; </script>";
                }
            } else {
                echo "<script>window.alert ('Submit gagal Silahkan ulangi kembali'); document.location.href='../../../../../media?page=d241&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Submit gagal karena belum ada detail transaksi yang diinput'); document.location.href='../../../../../media?page=d241&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status transaksi sudah berubah'); document.location.href='../../../../../media?page=d241&$a'; </script>";
    }
}

//DELETE
if (isset($_POST['Save_DelMvb'])) {
    if ($StatusMvb == 'a') {
        $q2 = mysqli_query($koneksi, "DELETE FROM 
                                            tr_manualbill_dt
                                        WHERE
                                            IdMvb = '$IdMvb' 
                                    ");

        $q3 = mysqli_query($koneksi, "DELETE FROM
                                            tr_manualbill
                                        WHERE
                                            IdMvb = '$IdMvb' AND
                                            StatusMvb = 'a'
                                    ");

        if ($q2 == true and $q3 == true) {
            echo "<script>window.alert ('Data deleted successfully'); document.location.href='../../../../../media?page=d240&$b'; </script>";
        } else {
            echo "<script>window.alert ('Transaksi gagal karena status transaksi sudah berubah'); document.location.href='../../../../../media?page=d241&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status transaksi sudah berubah'); document.location.href='../../../../../media?page=d241&$a'; </script>";
    }
}

//UNSUBMIT
if (isset($_POST['Save_UnsubmitMvb'])) {
    if ($StatusMvb == 'b') {
        //menghapus tax
        //echo '$InvNo = '.$InvNo.'<br>';
        //echo '$IdMvb = '.$IdMvb.'<br>';
        
        
        
        $q50 = mysqli_query($koneksi, "DELETE FROM
                                            tr_tax_hd
                                        WHERE
                                            NoDoc = '$InvNo' AND
                                            NoReferensi = '$IdMvb' AND
                                            KeluarMasuk = 'i' AND
                                            NoFaktur = '0' AND
                                            StatusTaxHd = 'a'
                                        ");

        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_manualbill
                                        SET
                                            StatusMvb = 'a',
                                            InputBy = '$UserId',
                                            InputDate = now()
                                        where
                                            IdMvb = '$IdMvb' AND
                                            StatusMvb = 'b'
                                    ");

        if ($q2 == true) {
            echo "<script>window.alert ('Unsubmitted successfully'); document.location.href='../../../../../media?page=d241&$a'; </script>";
        } else {
            echo "<script>window.alert ('Transaksi gagal karena status transaksi sudah berubah'); document.location.href='../../../../../media?page=d241&$a'; </script>";
        }
        
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status transaksi sudah berubah'); document.location.href='../../../../../media?page=d241&$a'; </script>";
    }
}

//POSTING
if (isset($_POST['Save_SavePost'])) {
    if ($StatusMvb == 'b') {
        //cek dulu faktur pajak sudah di allocate dan sudah dinput
        //echo 'Gt_Ppn = ' . $Gt_Ppn . '<br>';
        //echo 'Gt_Pph = ' . $Gt_Pph . '<br>';

        /*
        if ($Gt_Ppn != 0 or $Gt_Pph != 0) {
            //cek dulu
            $q30 = mysqli_query($koneksi, "SELECT
                                                IdTaxHd
                                            FROM
                                                tr_tax_hd
                                            WHERE
                                                tr_tax_hd.NoReferensi = '$IdMvb'
                                        ");
            $ada_q30 = mysqli_num_rows($q30);

            if ($Gt_Ppn != 0 and $Gt_Pph != 0) {
                if ($ada_q30 >= 2) {
                    $CheckTax = 1;
                } else {
                    $CheckTax = 0;
                }
            } else if ($Gt_Ppn != 0 and $Gt_Pph == 0) {
                if ($ada_q30 >= 1) {
                    $CheckTax = 1;
                } else {
                    $CheckTax = 0;
                }
            } else if ($Gt_Ppn == 0 and $Gt_Pph != 0) {
                if ($ada_q30 >= 1) {
                    $CheckTax = 1;
                } else {
                    $CheckTax = 0;
                }
            }

          
        } else {
            $CheckTax = 1;
        }
        */
        
        
        if ($Gt_Pph != 0) {
            $q30 = mysqli_query($koneksi, "SELECT
                                                IdTaxHd
                                            FROM
                                                tr_tax_hd
                                            WHERE
                                                tr_tax_hd.NoReferensi = '$IdMvb'
                                        ");
            $ada_q30 = mysqli_num_rows($q30);
            
            if($ada_q30 >=1){
                $CheckTax = 1;
            }
            else {
                $CheckTax = 0;
            }
        }
        else {
             $CheckTax = 1;
        }
        
        if ($CheckTax == 1) {
            $q1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_finance_invtagihan
                                            (IdTransaksi, InvNo, InvDate, InvDueDate, PaySchDate, TotalInv, StatusFinInvTag, InputBy, InputDate, IdTaskHd, IdSupplier, IdProject, TypeTransaksiFinInvTag)
                                            VALUES
                                            ('$IdMvb', '$InvNo', '$InvDate', '$InvDueDate', '$PaySchDate', '$Gt_Subtotal', 'b', '$UserId', now(), 0, '$IdSupplier', '$IdProject', 'MVB')
                                    ");


            if ($q1 == true) {
                //AUTO JURNAL NUMBER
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


                //JURBNAL HD

                $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_hd
                                                (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$InvDate', '$IdMvb', 'y', '$InvNo', 'c', '$UserId', now(), '$UserId', now(), 0)
                                            ");


                //$qGlHd = true;


                if ($qGlHd == true) {
                    //PPN
                    if ($Gt_Ppn > 0) {
                        $q21 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$KdCoaPpn', '$IdProject', 'D', '$Gt_Ppn', '$IdMvb', 'Manual Vendor Bill', 0)
                                                        ");
                    } else if ($Gt_Ppn < 0) {
                        $q21 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$KdCoaPpn', '$IdProject', 'C', '$Gt_Ppn', '$IdMvb', 'Manual Vendor Bill', 0)
                                                        ");
                    } else {
                        $q21 = true;
                    }

                    //PPH
                    if ($Gt_Pph > 0) {
                        //plus di debt
                        $q22 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$KdCoaPph', '$IdProject', 'D', '$Gt_Pph', '$IdMvb', 'Manual Vendor Bill', 0)
                                                        ");
                    } else if ($Gt_Pph < 0) {
                        //minus di credit
                        $q22 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$KdCoaPph', '$IdProject', 'C', '" . (0 - $Gt_Pph) . "', '$IdMvb', 'Manual Vendor Bill', 0)
                                                        ");
                    } else {
                        $q22 = true;
                    }

                    //DPP DARI SATUAN tr_manualbill_dt
                    $q23 = mysqli_query($koneksi, "SELECT
                                                    tr_manualbill_dt.KdCoaDetail,
                                                    tr_manualbill_dt.NilaiDpp
                                                FROM
                                                    tr_manualbill_dt
                                                WHERE
                                                    tr_manualbill_dt.IdMvb = '$IdMvb'
                                                ");
                    $JumlahData_q23 = mysqli_num_rows($q23);
                    $Berhasil_q23 = 0;
                    while ($data_q23 = mysqli_fetch_assoc($q23)) {
                        $KdCoaDetailDpp = $data_q23['KdCoaDetail'];
                        $NilaiDpp = $data_q23['NilaiDpp'];

                        if ($NilaiDpp > 0) {
                            //plus di debet
                            $q24 = mysqli_query($koneksi, "INSERT INTO
                                                            tr_gl_dt
                                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                            VALUES
                                                            ('$IdGlHd', '$KdCoaDetailDpp', '$IdProject', 'D', '$NilaiDpp', '$IdMvb', 'Manual Vendor Bill', 0)
                                                        ");
                        } else if ($NilaiDpp < 0) {
                            //plus di debet
                            $q24 = mysqli_query($koneksi, "INSERT INTO
                                                            tr_gl_dt
                                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                            VALUES
                                                            ('$IdGlHd', '$KdCoaDetailDpp', '$IdProject', 'C', '" . (0 - $NilaiDpp) . "', '$IdMvb', 'Manual Vendor Bill', 0)
                                                        ");
                        } else {
                            $q24 = false;
                        }

                        if ($q24 == true) {
                            $Berhasil_q23++;
                        }
                    }

                    if ($JumlahData_q23 == $Berhasil_q23) {
                        $q25 = true;
                    }

                    //JURNAL HUTANG
                    $q26 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_gl_dt
                                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                        VALUES
                                                        ('$IdGlHd', '$KdCoaHutangDagang', '$IdProject', 'C', '$Gt_Subtotal', '$IdMvb', 'Manual Vendor Bill', 0)
                                                        ");

                    if ($q21 and $q22 and $q25 and $q26) {
                        $q27 = mysqli_query($koneksi, "UPDATE
                                                        tr_manualbill
                                                    set
                                                        StatusMvb = 'c',
                                                        PostBy = '$UserId',
                                                        PostDate = now()
                                                    WHERE
                                                        StatusMvb = 'b' AND
                                                        IdMvb  = '$IdMvb'
                                                ");
                        if ($q27) {
                            echo "<script>window.alert ('Transaction posted successfully'); document.location.href='../../../../../media?page=d241&$a'; </script>";
                        } else {
                            $gagal_q27 = mysqli_query($koneksi, "UPDATE
                                                                    tr_manualbill
                                                                set
                                                                    StatusMvb = 'b',
                                                                    PostBy = null,
                                                                    PostDate = null
                                                                WHERE
                                                                    StatusMvb = 'c' AND
                                                                    IdMvb  = '$IdMvb'
                                                            ");

                            $gagal_qGlDt = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_gl_dt
                                                                    WHERE
                                                                        IdGlHd = '$IdGlHd' AND
                                                                        IdProject = '$IdProject = ' AND
                                                                        NoRefDt = '$IdMvb'
                                                                ");

                            $gagal_qGlHd = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_gl_hd
                                                                WHERE
                                                                    IdGlHd = '$IdGlHd' AND
                                                                    NoRef = '$IdMvb = ' AND
                                                                    StatusGlHd = 'c' AND
                                                                    LastUpdateBy = '$UserId'
                                                            ");

                            $gagal_q1 = mysqli_query($koneksi, " DELETE FROM 
                                                                tr_finance_invtagihan
                                                                WHERE
                                                                IdTransaksi = '$IdMvb' and
                                                                StatusFinInvTag = 'b'
                                                            ");

                            echo "<script>window.alert ('Posting gagal silahkan ualangi kembali (q27)'); document.location.href='../../../../../media?page=d241&$a'; </script>";
                        }
                    } else {
                        //gagal jurnal detail
                        $gagal_qGlDt = mysqli_query($koneksi, "DELETE FROM
                                                                tr_gl_dt
                                                            WHERE
                                                                IdGlHd = '$IdGlHd' AND
                                                                IdProject = '$IdProject = ' AND
                                                                NoRefDt = '$IdMvb'
                                                        ");

                        $gagal_qGlHd = mysqli_query($koneksi, "DELETE FROM
                                                                tr_gl_hd
                                                            WHERE
                                                                IdGlHd = '$IdGlHd' AND
                                                                NoRef = '$IdMvb = ' AND
                                                                StatusGlHd = 'c' AND
                                                                LastUpdateBy = '$UserId'
                                                        ");

                        $gagal_q1 = mysqli_query($koneksi, " DELETE FROM 
                                                            tr_finance_invtagihan
                                                            WHERE
                                                            IdTransaksi = '$IdMvb' and
                                                            StatusFinInvTag = 'b'
                                                        ");

                        echo "<script>window.alert ('Posting gagal silahkan ualangi kembali (qGlDt)'); document.location.href='../../../../../media?page=d241&$a'; </script>";
                    }
                } else {
                    $gagal_qGlHd = mysqli_query($koneksi, "DELETE FROM
                                                            tr_gl_hd
                                                        WHERE
                                                            IdGlHd = '$IdGlHd' AND
                                                            NoRef = '$IdMvb = ' AND
                                                            StatusGlHd = 'c' AND
                                                            LastUpdateBy = '$UserId'
                                                    ");

                    $gagal_q1 = mysqli_query($koneksi, " DELETE FROM 
                                                        tr_finance_invtagihan
                                                        WHERE
                                                        IdTransaksi = '$IdMvb' and
                                                        StatusFinInvTag = 'b'
                                                        ");

                    echo "<script>window.alert ('Posting gagal silahkan ualangi kembali (qGlHd)'); document.location.href='../../../../../media?page=d241&$a'; </script>";
                }
            } else {
                $gagal_q1 = mysqli_query($koneksi, " DELETE FROM 
                                                    tr_finance_invtagihan
                                                WHERE
                                                    IdTransaksi = '$IdMvb' and
                                                    StatusFinInvTag = 'b'
                                            ");
                echo "<script>window.alert ('Posting gagal silahkan ualangi kembali'); document.location.href='../../../../../media?page=d241&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Silahkan input data tax sebelum posting'); document.location.href='../../../../../media?page=d241&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Posting gagal karena status transaksi sudah berubah'); document.location.href='../../../../../media?page=d241&$a'; </script>";
    }
}
