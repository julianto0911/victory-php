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
$ValidasiApprove = $_SESSION['ValidasiApprove'];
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
include('../../../../Function/CompressImage.php');


date_default_timezone_set('Asia/Jakarta');


//default
$IdInvHd = mysqli_real_escape_string($koneksi, trim($_POST['IdInvHd']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_Index']));

//contetn
$IdCustomer = mysqli_real_escape_string($koneksi, trim($_POST['IdCustomer']));
$KdCoaDetailAr = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaDetailAr']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));
$TglInvForm = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglInvForm'])));
$InvDueDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['InvDueDateForm'])));
$IdCurrency  = mysqli_real_escape_string($koneksi, trim($_POST['IdCurrency']));
$IdMsBank  = mysqli_real_escape_string($koneksi, trim($_POST['IdMsBank']));
$IdMsBank2  = mysqli_real_escape_string($koneksi, trim($_POST['IdMsBank2']));
$Gt_Dpp  = mysqli_real_escape_string($koneksi, trim($_POST['Gt_Dpp']));

$a = ('detail_1=' . $IdInvHd . '&detail_2=' . $AsalTransaksi);

//tax
$IdType = mysqli_real_escape_string($koneksi, trim($_POST['IdType']));
$IdStatusFp = mysqli_real_escape_string($koneksi, trim($_POST['IdStatusFp']));
$NoFaktur = mysqli_real_escape_string($koneksi, trim($_POST['NoFaktur']));
$TaxAllo = mysqli_real_escape_string($koneksi, trim($_POST['TaxAlloForm']));
$IdPpn = mysqli_real_escape_string($koneksi, trim($_POST['IdPpn']));
$IdPph = mysqli_real_escape_string($koneksi, trim($_POST['IdPph']));

$NilaiPpn = mysqli_real_escape_string($koneksi, trim($_POST['NilaiPpn']));
$NilaiPph = mysqli_real_escape_string($koneksi, trim($_POST['NilaiPph']));


$NoSeriFull = $IdType . $IdStatusFp . $NoFaktur;

$DppNilaiLain = mysqli_real_escape_string($koneksi, trim($_POST['DppNilaiLain']));

//cek status
$q0 = mysqli_query($koneksi, "SELECT
                                    tr_inv_hd.StatusInvHd,
                                    tr_inv_hd.TransCode AS TransCode_Cek
                                FROM
                                    tr_inv_hd
                                WHERE
                                    tr_inv_hd.IdInvHd = '$IdInvHd'
                                ");
$data_q0 = mysqli_fetch_assoc($q0);
$StatusInvHd = $data_q0['StatusInvHd'];
$TransCode_Cek = $data_q0['TransCode_Cek'];

//PPN Dipungut
if ($TransCode_Cek == '03' or $TransCode_Cek == '07') {
    $TotalInv = (float)$Gt_Dpp + (float)$NilaiPph;
} else {
    $TotalInv = (float)$Gt_Dpp + (float)$NilaiPpn + (float)$NilaiPph;
}

//settomg
$KdCoaDetail_PpnKeluaran = '20004002';
$KdCoaPph = '10009101'; //pph 
$KdCoaPpn030 = '20004999'; //


//SAVE
if (isset($_POST['SaveInv'])) {

    if ($StatusInvHd == 'a') {
        if ($Gt_Dpp > 0) {
            if ($TglInvForm != '--' and $IdCustomer != 'null' and $KdCoaDetailAr != 'null' and $IdProject != 'null' and $InvDueDate != '--' and  $IdCurrency != '' and $IdMsBank != 'null') {

                $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_inv_hd
                                            SET
                                                TglInv = '$TglInvForm',
                                                IdCustomer = '$IdCustomer',
                                                IdProject = '$IdProject',
                                                InvDueDate = '$InvDueDate',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now(),
                                                KdCoaDetailAr = '$KdCoaDetailAr',
                                                IdMsBankIn = '$IdMsBank',
                                                IdCurrency= '$IdCurrency',
                                                TotalDpp = '$Gt_Dpp',
                                                IdMsBankIn2 = '$IdMsBank2'
                                            WHERE
                                                IdInvHd  = '$IdInvHd' AND
                                                StatusInvHd = 'a'
                                        ");

                if ($q1 == true) {
                    echo "<script>window.alert ('Data saved successfully'); document.location.href='../../../../media?page=d252&$a'; </script>";
                } else {
                    echo "<script>window.alert ('Transaksi gagal, Silahlan ualangi kembali'); document.location.href='../../../../media?page=d252&$a'; </script>";
                }
            } else {
                echo "<script>window.alert ('Silahkan isi data yang diperlukan'); document.location.href='../../../../media?page=d252&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Transaksi belum dapat disimpan karena belum ada detail invoice'); document.location.href='../../../../media?page=d252&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status invoice sudah berubah'); document.location.href='../../../../media?page=d252&$a'; </script>";
    }
}

//DELETE
if (isset($_POST['SaveDel'])) {
    if ($StatusInvHd == 'a') {
        //Delete tr_inv_dt
        $q1 = mysqli_query($koneksi, "DELETE FROM
                                        tr_inv_dt
                                    WHERE
                                        IdInvHd = '$IdInvHd'
                                    ");

        $q2 = mysqli_query($koneksi, "DELETE FROM
                                        tr_inv_hd
                                    WHERE
                                        IdInvHd = '$IdInvHd' AND
                                        StatusInvHd = 'a'
                                ");
        if ($q1 == true and $q2 == true) {


            echo "<script>window.alert ('Invoice delete successfully'); document.location.href='../../../../media?page=d250'; </script>";
        } else {
            echo "<script>window.alert ('Transaksi gagal, silahkan ulangi kembali'); document.location.href='../../../../media?page=d252&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status invoice sudah berubah'); document.location.href='../../../../media?page=d252&$a'; </script>";
    }
}

//SUBMIT
if (isset($_POST['SaveSubmit'])) {
    if ($StatusInvHd == 'a') {
        if ($Gt_Dpp > 0) {
            if ($TglInvForm != '--' and $IdCustomer != 'null' and $KdCoaDetailAr != 'null' and $IdProject != 'null' and $InvDueDate != '--' and  $IdCurrency != '' and $IdMsBank != 'null') {
                $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_inv_hd
                                            SET
                                                TglInv = '$TglInvForm',
                                                IdCustomer = '$IdCustomer',
                                                IdProject = '$IdProject',
                                                InvDueDate = '$InvDueDate',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now(),
                                                KdCoaDetailAr = '$KdCoaDetailAr',
                                                IdMsBankIn = '$IdMsBank',
                                                IdCurrency= '$IdCurrency',
                                                TotalDpp = '$Gt_Dpp',
                                                StatusInvHd = 'b'
                                            WHERE
                                                IdInvHd  = '$IdInvHd' AND
                                                StatusInvHd = 'a'
                                        ");

                if ($q1 == true) {
                    echo "<script>window.alert ('Data submitted successfully'); document.location.href='../../../../media?page=d252&$a'; </script>";
                } else {
                    echo "<script>window.alert ('Submit gagal, Silahlan ulangi kembali'); document.location.href='../../../../media?page=d252&$a'; </script>";
                }
            } else {
                echo "<script>window.alert ('Silahkan isi data yang diperlukan'); document.location.href='../../../../media?page=d252&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Transaksi belum dapat disubmit karena belum ada detail invoice'); document.location.href='../../../../media?page=d252&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status invoice sudah berubah'); document.location.href='../../../../media?page=d252&$a'; </script>";
    }
}

//UBSUBMIT
if (isset($_POST['SaveUnsubmit'])) {
    if ($StatusInvHd == 'b') {
        $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_inv_hd
                                            SET
                                                IdPpn = null,
                                                IdPph = null,
                                                NilaiPpn = 0,
                                                NilaiPph = 0,
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now(),
                                                TotalInv = 0,
                                                TransCode = null,
                                                StatusCode = null,
                                                TaxAllocate = null,
                                                NoFaktur = null,
                                                StatusInvHd = 'a',
                                                DppNilaiLain = 0
                                            WHERE
                                                IdInvHd  = '$IdInvHd' AND
                                                StatusInvHd = 'b'
                                        ");
        if ($q1 == true) {
            echo "<script>window.alert ('Invoice reopen successfully.'); document.location.href='../../../../media?page=d252&$a'; </script>";
        } else {
            echo "<script>window.alert ('Unsubmit gagal, Silahkan ualangi kembali.'); document.location.href='../../../../media?page=d252&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Unsubmit gagal karena status invoice sudah berubah.'); document.location.href='../../../../media?page=d252&$a'; </script>";
    }
}


//SAVE TAX
if (isset($_POST['SaveInvTax'])) {
    if ($StatusInvHd == 'b') {
        $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_inv_hd
                                            SET
                                                IdPpn = '$IdPpn',
                                                IdPph = '$IdPph',
                                                NilaiPpn = '$NilaiPpn',
                                                NilaiPph = '$NilaiPph',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now(),
                                                TotalInv = '$TotalInv',
                                                TransCode = '$IdType',
                                                StatusCode = '$IdStatusFp',
                                                TaxAllocate = '$TaxAllo',
                                                NoFaktur = '$NoFaktur',
                                                DppNilaiLain = '$DppNilaiLain'
                                            WHERE
                                                IdInvHd  = '$IdInvHd' AND
                                                StatusInvHd = 'b'
                                        ");
        if ($q1 == true) {
            echo "<script>window.alert ('Data saved successfully'); document.location.href='../../../../media?page=d252&$a'; </script>";
        } else {
            echo "<script>window.alert ('Transaksi gagal. silahkan ulangi kembali'); document.location.href='../../../../media?page=d252&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status invoice sudah berubah'); document.location.href='../../../../media?page=d252&$a'; </script>";
    }
}

//SUBMIT TAX
if (isset($_POST['SaveSubmitTax'])) {
    if ($StatusInvHd == 'b') {


        $q1 = mysqli_query($koneksi, "UPDATE
                                            tr_inv_hd
                                        SET
                                            IdPpn = '$IdPpn',
                                            IdPph = '$IdPph',
                                            NilaiPpn = '$NilaiPpn',
                                            NilaiPph = '$NilaiPph',
                                            TaxBy = '$UserId',
                                            TaxDate = now(),
                                            TotalInv = '$TotalInv',
                                            TransCode = '$IdType',
                                            StatusCode = '$IdStatusFp',
                                            TaxAllocate = '$TaxAllo',
                                            NoFaktur = '$NoFaktur',
                                            StatusInvHd = 'c',
                                            DppNilaiLain = '$DppNilaiLain'
                                        WHERE
                                            IdInvHd  = '$IdInvHd' AND
                                            StatusInvHd = 'b'
                                    ");

        if ($q1 == true) {
            //update tr_fakturpajak O --> C
            echo "<script>window.alert ('Data submitted successfully'); document.location.href='../../../../media?page=d252&$a'; </script>";
        } else {
            echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali'); document.location.href='../../../../media?page=d252&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Submit gagal karena status invoice sudah berubah'); document.location.href='../../../../media?page=d252&$a'; </script>";
    }
}

//UNSUBMIT TAX
if (isset($_POST['SaveUnsubmitTax'])) {
    if ($StatusInvHd == 'c') {

        $q1 = mysqli_query($koneksi, "UPDATE
                                            tr_inv_hd
                                        SET
                                            TaxBy = '$UserId',
                                            TaxDate = now(),
                                            StatusInvHd = 'b'
                                        WHERE
                                            IdInvHd  = '$IdInvHd' AND
                                            StatusInvHd = 'c'
                                    ");

        if ($q1 == true) {
            //update tr_fakturpajak O --> C
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_fakturpajak
                                            SET
                                                NoSeriFull = null,
                                                StatusFaktur = 'O'
                                            WHERE
                                                NoFaktur = '$NoFaktur' AND
                                                StatusFaktur = 'U'
                                        ");

            if ($q2 = true) {
                echo "<script>window.alert ('Data reopen successfully, Silahkan ulangi kembali'); document.location.href='../../../../media?page=d252&$a'; </script>";
            } else {
                $gagal_q1 = mysqli_query($koneksi, "UPDATE
                                            tr_inv_hd
                                        SET
                                            TaxBy = '$UserId',
                                            TaxDate = now(),
                                            StatusInvHd = 'c'
                                        WHERE
                                            IdInvHd  = '$IdInvHd' AND
                                            StatusInvHd = 'b'
                                    ");
                echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali'); document.location.href='../../../../media?page=d252&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali'); document.location.href='../../../../media?page=d252&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('UnSubmit gagal karena status invoice sudah berubah'); document.location.href='../../../../media?page=d252&$a'; </script>";
    }
}

//POSTING INV
if (isset($_POST['SavePosting'])) {
    //tgl tr_invoice_inflow == a
    if ($StatusInvHd == 'c') {
        //cek double input tr_invoice_inflow
        $q2 = mysqli_query($koneksi, "SELECT
                                            IdInvInf 
                                        FROM
                                            tr_invoice_inflow
                                        WHERE
                                            NoTransaksi = '$IdInvHd'
                                    ");
        $ada_q2 = mysqli_num_rows($q2);

        if ($ada_q2 == 0) {

            $q1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_invoice_inflow
                                            (NoTransaksi, Amount, StatusInvInf, IdProject, IdCustomer, LastUpdateBy, LastUpdateDate, InvNo, InvDate, InvDueDate, TypeTransaksi)
                                            VALUES
                                            ('$IdInvHd', '$TotalInv', 'a', '$IdProject', '$IdCustomer', '$UserId', now(), '$IdInvHd', '$TglInvForm', '$InvDueDate', 'INV')
                                    ");

            if ($q1 == true) {
                $q10_ppn = mysqli_query($koneksi, "INSERT INTO tr_tax_hd
                                                    (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, PostingBy, PostingDate, Dpp, TaxAllocate, AloBy, AloDate, DppNilaiLain)
                                                    VALUES
                                                    ('$NoSeriFull', '$TglInvForm', '$IdPpn', 'o', '$IdInvHd', '$NilaiPpn', '0', '$IdInvHd', 'b', '$UserId', now(), '$UserId', now(), '$Gt_Dpp', '$TaxAllo', '$UserId', now(), '$DppNilaiLain')
                
                                                ");

                $q10_pph = mysqli_query($koneksi, "INSERT INTO tr_tax_hd
                                                    (NoFaktur, TglFaktur, IdTax, KeluarMasuk, NoDoc, Amount, IdTaskHd, NoReferensi, StatusTaxHd, InputBy, InputDate, PostingBy, PostingDate, Dpp, TaxAllocate, AloBy, AloDate, DppNilaiLain)
                                                    VALUES
                                                    ('0', '$TglInvForm', '$IdPph', 'o', '$IdInvHd', '$NilaiPph', '0', '$IdInvHd', 'a', '$UserId', now(), '$UserId', now(), '$Gt_Dpp', '$TaxAllo', '$UserId', now(), '$DppNilaiLain')
                                                ");

                if ($q10_pph == true and $q10_ppn == true) {
                    //journal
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
                                                            ('$IdGlHd', '$TglInvForm', '$IdInvHd', 'y', 'Commercial Invoice', 'c', '$UserId', now(), '$UserId', now(), 0)
                                                        ");

                    //JURNAL AR
                    //ar jika faktur pajak 030
                    if ($TransCode_Cek == '03') {
                        $qGlDt_01 = mysqli_query($koneksi, "INSERT INTO
                                                            tr_gl_dt
                                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                            VALUES
                                                            ('$IdGlHd', '$KdCoaPpn030', '$IdProject', 'D', '$NilaiPpn', '$IdInvHd', 'Commercial Invoice', 0)
                                                        ");
                    }

                    $qGlDt_01 = mysqli_query($koneksi, "INSERT INTO
                                                            tr_gl_dt
                                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                            VALUES
                                                            ('$IdGlHd', '$KdCoaDetailAr', '$IdProject', 'D', '$TotalInv', '$IdInvHd', 'Commercial Invoice', 0)
                                                        ");

                    $qGlDt_02 = mysqli_query($koneksi, "INSERT INTO
                                                            tr_gl_dt
                                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                            VALUES
                                                            ('$IdGlHd', '$KdCoaDetail_PpnKeluaran', '$IdProject', 'C', '$NilaiPpn', '$IdInvHd', 'Commercial Invoice', 0)
                                                            ");

                    $qGlDt_03 = mysqli_query($koneksi, "INSERT INTO
                                                            tr_gl_dt
                                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                            VALUES
                                                            ('$IdGlHd', '$KdCoaPph', '$IdProject', 'D', '" . (0 - $NilaiPph) . "', '$IdInvHd', 'Commercial Invoice', 0)
                                                            ");

                    //mengambil coa dari tr_inv_dt
                    $q3 = mysqli_query($koneksi, "SELECT
                                                            KdCoaInvDt,
                                                            SubtotalInvDt
                                                        FROM
                                                            tr_inv_dt
                                                        WHERE
                                                            IdInvHd = '$IdInvHd'
                                                    ");
                    while ($data_q3 = mysqli_fetch_assoc($q3)) {
                        $KdCoaInvDt = $data_q3['KdCoaInvDt'];
                        $SubtotalInvDt = $data_q3['SubtotalInvDt'];


                        if ($SubtotalInvDt > 0) {
                            $qGlDt_04 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_gl_dt
                                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                VALUES
                                                                ('$IdGlHd', '$KdCoaInvDt', '$IdProject', 'C', '$SubtotalInvDt', '$IdInvHd', 'Commercial Invoice', 0)
                                                                ");
                        } else {
                            $qGlDt_04 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_gl_dt
                                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                                VALUES
                                                                ('$IdGlHd', '$KdCoaInvDt', '$IdProject', 'D', '" . (0 - $SubtotalInvDt) . "', '$IdInvHd', 'Commercial Invoice', 0)
                                                                ");
                        }
                    }

                    if ($qGlHd == true and $qGlDt_01 == true and $qGlDt_02 == true and $qGlDt_03 == true and $qGlDt_04 == true) {
                        //update tr_inv_hd c --> d
                        $q4 = mysqli_query($koneksi, "UPDATE
                                                                tr_inv_hd
                                                            SET
                                                                StatusInvHd = 'd',
                                                                PostBy = '$UserId',
                                                                PostDate = now()
                                                            WHERE
                                                                IdInvHd = '$IdInvHd' AND
                                                                StatusInvHd = 'c'
                                                        ");
                        if ($q4 == true) {
                            //all done
                            echo "<script>window.alert ('Invoice posted successfully'); document.location.href='../../../../media?page=d252&$a'; </script>";
                        } else {
                            //gagal q4
                            $gagal_qGlHd = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_gl_hd
                                                                        WHERE
                                                                            IdGlHd = '$IdGlHd' AND
                                                                            NoRef = '$IdInvHd' AND
                                                                            StatusGlHd = 'c' AND
                                                                            LastUpdateBy = '$UserId'
                                                                        ");

                            $gagal_qGlDt = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_gl_dt
                                                                        WHERE
                                                                            IdGlHd = '$IdGlHd' AND
                                                                            IdProject = '$IdProject = ' AND
                                                                            NoRefDt = '$IdInvHd'
                                                                        ");

                            $ggal_q10 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_tax_hd
                                                                        WHERE
                                                                    NoDoc = '$IdInvHd' AND
                                                                    TglFaktur = '$TglFaktur' AND
                                                                    KeluarMasuk = '$aaa' AND
                                                                    NoReferensi = '$IdInvHd' AND
                                                                    IdTaskHd = '0' AND
                                                                    StatusTaxHd = 'b' AND
                                                                    Dpp = '$Gt_Dpp'
                                                                ");

                            $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_invoice_inflow
                                                                    WHERE
                                                                        NoTransaksi = '$IdInvHd' AND
                                                                        Amount = '$TotalInv' AND
                                                                        StatusInvInf = 'a' AND
                                                                        IdProject = '$IdProject' AND
                                                                        IdCustomer = '$IdCustomer' AND
                                                                        LastUpdateBy = '$UserId' 
                                                                    ");

                            echo "<script>window.alert ('Transaksi gagal(q4), Silahkan ulangi kembali'); document.location.href='../../../../media?page=d252&$a'; </script>";
                        }
                    } else {
                        $ggal_q10 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_tax_hd
                                                            WHERE
                                                                NoDoc = '$IdInvHd' AND
                                                                TglFaktur = '$TglFaktur' AND
                                                                KeluarMasuk = '$aaa' AND
                                                                NoReferensi = '$IdInvHd' AND
                                                                IdTaskHd = '0' AND
                                                                StatusTaxHd = 'b' AND
                                                                Dpp = '$Gt_Dpp'
                                                        ");
                        $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_invoice_inflow
                                                                WHERE
                                                                    NoTransaksi = '$IdInvHd' AND
                                                                    Amount = '$TotalInv' AND
                                                                    StatusInvInf = 'a' AND
                                                                    IdProject = '$IdProject' AND
                                                                    IdCustomer = '$IdCustomer' AND
                                                                    LastUpdateBy = '$UserId' 
                                                                ");

                        echo "<script>window.alert ('Transaksi gagal(qGl), Silahkan ulangi kembali'); document.location.href='../../../../media?page=d252&$a'; </script>";
                    }
                } else {
                    //gagal q10
                    $ggal_q10 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_tax_hd
                                                            WHERE
                                                                NoDoc = '$IdInvHd' AND
                                                                TglFaktur = '$TglFaktur' AND
                                                                KeluarMasuk = '$aaa' AND
                                                                NoReferensi = '$IdInvHd' AND
                                                                IdTaskHd = '0' AND
                                                                StatusTaxHd = 'b' AND
                                                                Dpp = '$Gt_Dpp'
                                                        ");

                    $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_invoice_inflow
                                                        WHERE
                                                            NoTransaksi = '$IdInvHd' AND
                                                            Amount = '$TotalInv' AND
                                                            StatusInvInf = 'a' AND
                                                            IdProject = '$IdProject' AND
                                                            IdCustomer = '$IdCustomer' AND
                                                            LastUpdateBy = '$UserId' 
                                                        ");

                    echo "<script>window.alert ('Transaksi gagal(qGl), Silahkan ulangi kembali'); document.location.href='../../../../media?page=d252&$a'; </script>";
                }
            } else {
                //gagal q1
                echo "<script>window.alert ('Transaksi gagal(qGl), Silahkan ulangi kembali'); document.location.href='../../../../media?page=d252&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('Transaksi gagal(q2), Silahkan ulangi kembali'); document.location.href='../../../../media?page=d252&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status Invoice sudah berubah'); document.location.href='../../../../media?page=d252&$a'; </script>";
    }
}

//VOID POSTED INV
if (isset($_POST['SaveVoid'])) {
    if ($StatusInvHd == 'd') {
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

        mysqli_begin_transaction($koneksi);

        try {
            //tgl jurnal asal untuk jurnal void
            $q000 = mysqli_query($koneksi, "SELECT
                                                    tr_gl_hd.TglGlHd as TglGlHd_Asal
                                                FROM
                                                    tr_gl_hd
                                                WHERE
                                                    tr_gl_hd.NoRef = '$IdInvHd' AND
                                                    tr_gl_hd.KetGlHd = 'Commercial Invoice' AND
                                                    tr_gl_hd.StatusGlHd = 'c'
                                                ");
            $data_q000 = mysqli_fetch_assoc($q000);
            $TglGlHd_Asal = $data_q000['TglGlHd_Asal'];
                        
            //=====> ADD JOURNAL HEADER
            $q20 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_hd
                                                (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                            VALUES
                                                ('$IdGlHd_New', '$TglGlHd_Asal', '$IdInvHd', 'y', 'Revoke Invoice $IdInvHd', 'c', '$UserId', now(), '$UserId', now(), 0)
                                            ");

            $q100 = mysqli_query($koneksi, "SELECT
                                                tr_gl_dt.KdCoaDetail AS KdCoa_Asal,
                                                tr_gl_dt.IdProject AS IdProject_Asal,
                                                tr_gl_dt.Posisi AS Posisi_Asal,
                                                tr_gl_dt.NilaiDt AS NilaiDt_Asal
                                            FROM
                                                tr_gl_dt,
                                                tr_gl_hd
                                            WHERE
                                                tr_gl_hd.NoRef = '$IdInvHd' AND
                                                tr_gl_hd.IdGlHd = tr_gl_dt.IdGlHd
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
                                                ('$IdGlHd_New', '$KdCoa_Asal', '$IdProject_Asal', '$Posisi_New', '$NilaiDt_Asal', '$IdInvHd', 'Revoke Invoice $IdInvHd', 0)
                                            ");

                if ($q22 == true) {
                    $JumlahBerhasil_q22++;
                }
            }


            if ($JumlahLine_q100 == $JumlahBerhasil_q22) {
                //tr_tax_hd b --> v
                $q21 = mysqli_query($koneksi, "UPDATE
                                                    tr_tax_hd
                                                SET
                                                    StatusTaxHd = 'v',
                                                    InputBy = '$UserId',
                                                    InputDate = now()
                                                WHERE
                                                    StatusTaxHd in ('b','a') AND
                                                    KeluarMasuk = 'o' AND
                                                    NoReferensi = '$IdInvHd' AND
                                                    NoDoc = '$IdInvHd'
                                            ");

                $q23 = mysqli_query($koneksi, "UPDATE
                                                    tr_invoice_inflow
                                                SET
                                                    StatusInvInf = 'v',
                                                    LastUpdateBy = '$UserId',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    StatusInvInf = 'a' AND
                                                    NoTransaksi = '$IdInvHd' AND
                                                    IdCustomer = '$IdCustomer'
                                            ");

                $q24 = mysqli_query($koneksi, "UPDATE
                                                    tr_inv_hd
                                                SET
                                                    StatusInvHd = 'v'
                                                WHERE
                                                    IdInvHd = '$IdInvHd' AND
                                                    StatusInvHd = 'd' AND
                                                    IdCustomer = '$IdCustomer' 
                                            ");

                if ($q20 && $q21 && $q22 && $q23 && $q23) {
                    mysqli_commit($koneksi);
                    echo "<script>window.alert ('The invoice has been successfully voided. 发票已成功作废。'); document.location.href='../../../../media?page=d252&$a'; </script>";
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
        echo "<script>window.alert ('Transaksi gagal karena status Invoice sudah berubah'); document.location.href='../../../../media?page=d252&$a'; </script>";
    }
}
