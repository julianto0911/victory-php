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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/NotifTelegramVuk.php');

$JumlahData = mysqli_real_escape_string($koneksi, trim($_POST['JumlahData']));
$TaxPeriode = mysqli_real_escape_string($koneksi, trim($_POST['TaxPeriode']));
$IdTaxPphHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaxPphHd']));

$Gt_NilaiDpp = mysqli_real_escape_string($koneksi, trim($_POST['Gt_NilaiDpp']));
$Gt_NilaiPph = mysqli_real_escape_string($koneksi, trim($_POST['Gt_NilaiPph']));

$a = ('detail_1=4&detail_2=' . $IdTaxPphHd);

//cek apa tax peruiode sudah ada di tr_tax_pph_hd
$q1 = mysqli_query($koneksi, "SELECT
                                    StatusTaxPphHd
                                FROM
                                    tr_tax_pph_hd
                                WHERE
                                    IdTaxPphHd  = '$IdTaxPphHd'
                            ");
$data_q1 = mysqli_fetch_assoc($q1);
$StatusTaxPphHd = $data_q1['StatusTaxPphHd'];

//SAVE
if (isset($_POST['Save_AddNew'])) {
    if ($StatusTaxPphHd == 'a') {

        $Berhasil_q23 = 0;
        for ($i = 1; $i <= $JumlahData; $i++) {
            $IdTaxHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaxHd-' . $i]));

            if($IdTaxHd){
                //MENGUBAH tr_tax_hd a --> b
                $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_tax_hd
                                            SET
                                                StatusTaxHd = 'b',
                                                TaxAllocate = '$TaxPeriode',
                                                AloBy = '$UserId',
                                                AloDate = now(),
                                                IdTaxPphHd = '$IdTaxPphHd'
                                            WHERE
                                                StatusTaxHd = 'a' AND
                                                IdTaxHd = '$IdTaxHd'
                                            ");
    
                //INSERT KE tr_tax_pph_dt
                $q2 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_tax_pph_dt
                                                    (IdTaxPphHd, IdTax)
                                                    VALUES
                                                    ('$IdTaxPphHd', '$IdTaxHd')
                                            ");
            }

            if ($q2 == true and $q3 == true) {
                $Berhasil_q23++;
            }
        }

        if ($Berhasil_q23 == $JumlahData) {
            //mengubah status tr_tax_pph_hd a --> b
            $q4 = mysqli_query($koneksi, "UPDATE
                                                tr_tax_pph_hd
                                            SET
                                                StatusTaxPphHd = 'b',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now(),
                                                TaxPeriode = '$TaxPeriode',
                                                TotalDpp = '$Gt_NilaiDpp',
                                                TotalPajak = '$Gt_NilaiPph'
                                            where
                                                IdTaxPphHd  = '$IdTaxPphHd' AND
                                                StatusTaxPphHd = 'a'
                                        ");
            if ($q4 == true) {
                echo "<script>window.alert ('Data berhasil disimpan'); document.location.href='../../../../../media?page=f302&$a'; </script>";
            } else {
                $gagal_q4 = mysqli_query($koneksi, "UPDATE
                                                        tr_tax_pph_hd
                                                    SET
                                                        StatusTaxPphHd = 'a',
                                                        LastUpdateBy = '$UserId',
                                                        LastUpdateDate = now(),
                                                        TaxPeriode = null,
                                                        TotalDpp = 0,
                                                        TotalPajak = 0
                                                    where
                                                        IdTaxPphHd  = '$IdTaxPphHd' AND
                                                        StatusTaxPphHd = 'b'
                                                ");

                for ($i = 1; $i <= $JumlahData; $i++) {
                    $IdTaxHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaxHd-' . $i]));

                    //MENGUBAH tr_tax_hd a --> b
                    $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                            tr_tax_hd
                                        SET
                                            StatusTaxHd = 'a',
                                            TaxAllocate = null,
                                            AloBy = null,
                                            AloDate = null,
                                            IdTaxPphHd = null
                                        WHERE
                                            StatusTaxHd = 'b' AND
                                            IdTaxHd = '$IdTaxHd'
                                        ");

                    //INSERT KE tr_tax_pph_dt
                    $q2 = mysqli_query($koneksi, "DELETE FROM tr_tax_pph_dt
                                    WHERE
                                        IdTaxPphHd= '$IdTaxPphHd' AND
                                        IdTax = '$IdTaxHd'

                                ");

                    if ($q2 == true and $q3 == true) {
                        $Berhasil_q23++;
                    }
                }

                echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali'); document.location.href='../../../../../media?page=f302&$a'; </script>";
            }
        } else {
            for ($i = 1; $i <= $JumlahData; $i++) {
                $IdTaxHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaxHd-' . $i]));

                //MENGUBAH tr_tax_hd a --> b
                $gagal_q3 = mysqli_query($koneksi, "UPDATE
                                                        tr_tax_hd
                                                    SET
                                                        StatusTaxHd = 'a',
                                                        TaxAllocate = null,
                                                        AloBy = null,
                                                        AloDate = null,
                                                        IdTaxPphHd = null
                                                    WHERE
                                                        StatusTaxHd = 'b' AND
                                                        IdTaxHd = '$IdTaxHd'
                                                    ");

                //INSERT KE tr_tax_pph_dt
                $q2 = mysqli_query($koneksi, "DELETE FROM tr_tax_pph_dt
                                                WHERE
                                                    IdTaxPphHd= '$IdTaxPphHd' AND
                                                    IdTax = '$IdTaxHd'

                                            ");

                if ($q2 == true and $q3 == true) {
                    $Berhasil_q23++;
                }
            }
            echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali'); document.location.href='../../../../../media?page=f302&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status sudah berubah, Silahkan ulangi kembali'); document.location.href='../../../../../media?page=f302&$a'; </script>";
    }
}

//RESET
else if (isset($_POST['Save_Reset'])) {
    if ($StatusTaxPphHd == 'b') {
        //del tr_tax_pph_dt
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                            tr_tax_pph_dt
                                        WHERE
                                            IdTaxPphHd = '$IdTaxPphHd'
                                    ");

        //update tr_tax_hd b --> a
        $q3 = mysqli_query($koneksi, "UPDATE
                                            tr_tax_hd
                                        SET
                                            StatusTaxHd = 'a',
                                            IdTaxPphHd = null,
                                            TaxAllocate = null,
                                            AloBy = null,
                                            AloDate = null
                                        WHERE
                                            IdTaxPphHd = '$IdTaxPphHd' AND
                                            StatusTaxHd = 'b'
                                    ");

        //update tr_tax_pph_hd = b --> a
        $q4 = mysqli_query($koneksi, "UPDATE
                                            tr_tax_pph_hd
                                        SET
                                            StatusTaxPphHd = 'a',
                                            LastUpdateBy = '$UserId',
                                            LastUpdateDate = now()
                                        WHERE
                                            StatusTaxPphHd = 'b' AND
                                            IdTaxPphHd  = '$IdTaxPphHd'
                                    ");

        if ($q2 == true and $q3 == true and $q4 == true) {
            echo "<script>window.alert ('Transaksi berhasil direset'); document.location.href='../../../../../media?page=f302&$a'; </script>";
        } else {
            $q2 = mysqli_query($koneksi, "DELETE FROM
                                                tr_tax_pph_dt
                                            WHERE
                                                IdTaxPphHd = '$IdTaxPphHd'
                                        ");

            //update tr_tax_hd b --> a
            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_tax_hd
                                            SET
                                                StatusTaxHd = 'a',
                                                IdTaxPphHd = null,
                                                TaxAllocate = null,
                                                AloBy = null,
                                                AloDate = null
                                            WHERE
                                                IdTaxPphHd = '$IdTaxPphHd' AND
                                                StatusTaxHd = 'b'
                                        ");

            //update tr_tax_pph_hd = b --> a
            $q4 = mysqli_query($koneksi, "UPDATE
                                                tr_tax_pph_hd
                                            SET
                                                StatusTaxPphHd = 'a',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now()
                                            WHERE
                                                StatusTaxPphHd = 'b' AND
                                                IdTaxPphHd  = '$IdTaxPphHd'
                                        ");

            echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali'); document.location.href='../../../../../media?page=f302&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status sudah berubah, Silahkan ulangi kembali'); document.location.href='../../../../../media?page=f302&$a'; </script>";
    }
}

//FINALIZE
else if (isset($_POST['Save_Finalize'])) {
    if ($StatusTaxPphHd == 'd') {
        //tr_tax_pph_hd d --> e
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_tax_pph_hd
                                        SET
                                            StatusTaxPphHd = 'e'
                                        WHERE
                                            StatusTaxPphHd = 'd' AND
                                            IdTaxPphHd  = '$IdTaxPphHd'
                                    ");
        if ($q2 == true) {
            echo "<script>window.alert ('Transaksi selesai'); document.location.href='../../../../../media?page=f302&$a'; </script>";
        } else {
            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_tax_pph_hd
                                                SET
                                                    StatusTaxPphHd = 'd'
                                                WHERE
                                                    StatusTaxPphHd = 'e' AND
                                                    IdTaxPphHd  = '$IdTaxPphHd'
                                            ");
            echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali'); document.location.href='../../../../../media?page=f302&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status sudah berubah, Silahkan ulangi kembali'); document.location.href='../../../../../media?page=f302&$a'; </script>";
    }
}
