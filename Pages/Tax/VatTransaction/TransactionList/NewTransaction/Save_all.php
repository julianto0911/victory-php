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

$JumlahData_In = mysqli_real_escape_string($koneksi, trim($_POST['JumlahData_In']));
$JumlahData_Out = mysqli_real_escape_string($koneksi, trim($_POST['JumlahData_Out']));

$TaxPeriode = mysqli_real_escape_string($koneksi, trim($_POST['TaxPeriode_Form']));
$IdTaxPphHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaxPphHd']));

$TotalDpp_Out = mysqli_real_escape_string($koneksi, trim($_POST['TotalDpp_Out'])); //net keluarn
$TotalPpn_Out = mysqli_real_escape_string($koneksi, trim($_POST['TotalPpn_Out'])); //net keluarn

$TotalDpp_In = mysqli_real_escape_string($koneksi, trim($_POST['TotalDpp_In'])); //net Masukan
$TotalPpn_In = mysqli_real_escape_string($koneksi, trim($_POST['TotalPpn_In']));  //net Masukan

$SelisihDpp = mysqli_real_escape_string($koneksi, trim($_POST['SelisihDpp']));
$SelisihPpn = mysqli_real_escape_string($koneksi, trim($_POST['SelisihPpn']));

$DppNextKompensasi = mysqli_real_escape_string($koneksi, trim($_POST['DppNextKompensasi']));
$PpnNextKompensasi = mysqli_real_escape_string($koneksi, trim($_POST['PpnNextKompensasi']));

$GtDpp_080_In = mysqli_real_escape_string($koneksi, trim($_POST['GtDpp_080_In']));
$GtPpn_080_In = mysqli_real_escape_string($koneksi, trim($_POST['GtPpn_080_In']));
$GtDpp_030_Out = mysqli_real_escape_string($koneksi, trim($_POST['GtDpp_080_Out']));
$GtPpn_030_Out = mysqli_real_escape_string($koneksi, trim($_POST['GtPpn_080_Out']));

$PpnAkhirKompensasi_Final = mysqli_real_escape_string($koneksi, trim($_POST['PpnAkhirKompensasi_Final']));

$TotalAllPpn_In = $TotalPpn_In + $GtPpn_080_In;
$TotalAllPpn_Out = $TotalPpn_Out + $GtPpn_030_Out;

$a = ('detail_1=2&detail_2=' . $IdTaxPphHd);

//cek apa tax peruiode sudah ada di tr_tax_pph_hd
$q1 = mysqli_query($koneksi, "SELECT
                                    StatusTaxVatHd
                                FROM
                                    tr_tax_vat_hd
                                WHERE
                                    IdTaxVatHd   = '$IdTaxPphHd'
                            ");
$data_q1 = mysqli_fetch_assoc($q1);
$StatusTaxPphHd = $data_q1['StatusTaxVatHd'];

//Jounal seting
$Coa_PpnKeluaran = '20004002';
$Coa_PpnMasukan = '10009100';
$Coa_PajaaDibayarDimuka = '10009199'; //untuk lebuh bayar
//$Coa_PpnMasukan_080 = '60002099'; // biaya
$Coa_PajakDisetorPihakKetiga = '20004999'; //faktr pajak 030 PPN Dipungut Pemungut
$Coa_HutangPajak = '20004998'; //global utang pajak sebelum ke selly untuk kurang bayar


/*
echo 'TaxPeriode = '.$TaxPeriode.'<br>';
echo '$TotalDpp_In = '.$TotalDpp_In.'<br>';
echo '$TotalPpn_In = '.$TotalPpn_In.'<br>';
echo '$TotalDpp_Out = '.$TotalDpp_Out.'<br>';
echo '$TotalPpn_Out = '.$TotalPpn_Out.'<br>';
echo '$SelisihDpp = '.$SelisihDpp.'<br>';
echo '$SelisihPpn = '.$SelisihPpn.'<br>';
echo '$DppNextKompensasi = '.$DppNextKompensasi.'<br>';
echo '$PpnNextKompensasi = '.$PpnNextKompensasi.'<br>';
echo '$IdTaxPphHd = '.$IdTaxPphHd.'<br>';
*/

//SAVE
if (isset($_POST['Save_AddNew'])) {
    if ($StatusTaxPphHd == 'a') {

        //MENGUBAH tr_tax_hd a --> b (IN)
        $Berhasil_q3_in = 0;
        for ($i = 1; $i <= $JumlahData_In; $i++) {
            $IdTaxHdIn = mysqli_real_escape_string($koneksi, trim($_POST['IdTaxHdIn-' . $i]));

            $q3_in = mysqli_query($koneksi, "UPDATE
                                                    tr_tax_hd
                                                SET
                                                    StatusTaxHd = 'c',
                                                    IdTaxPphHd = '$IdTaxPphHd'
                                                WHERE
                                                    StatusTaxHd = 'b' AND
                                                    IdTaxHd = '$IdTaxHdIn'
                                                ");

            //INSERT KE tr_tax_pph_dt
            $q2_in = mysqli_query($koneksi, "INSERT INTO
                                                tr_tax_vat_dt
                                                (IdTaxVatHd, IdTax)
                                                VALUES
                                                ('$IdTaxPphHd', '$IdTaxHdIn')
                                        ");

            if ($q3_in == true and $q2_in == true) {
                $Berhasil_q3_in++;
            }
            //echo 'IdTaxHdIn = ' . $IdTaxHdIn . '<br>';
        }

        //echo '<br>';

        //MENGUBAH tr_tax_hd a --> b (OUT)
        $Berhasil_q3_Out = 0;
        for ($j = 1; $j <= $JumlahData_Out; $j++) {
            $IdTaxHdOut = mysqli_real_escape_string($koneksi, trim($_POST['IdTaxHdOut-' . $j]));

            $q3_out = mysqli_query($koneksi, "UPDATE
                                                    tr_tax_hd
                                                SET
                                                    StatusTaxHd = 'c',
                                                    IdTaxPphHd = '$IdTaxPphHd'
                                                WHERE
                                                    StatusTaxHd = 'b' AND
                                                    IdTaxHd = '$IdTaxHdOut'
                                                ");

            $q2_out = mysqli_query($koneksi, "INSERT INTO
                                                    tr_tax_vat_dt
                                                    (IdTaxVatHd, IdTax)
                                                    VALUES
                                                    ('$IdTaxPphHd', '$IdTaxHdOut')
                                                ");

            if ($q3_out == true and $q2_out == true) {
                $Berhasil_q3_Out++;
            }
            //echo 'IdTaxHdOut = ' . $IdTaxHdOut . '<br>';
        }


        if (($Berhasil_q3_in == $JumlahData_In) and ($Berhasil_q3_Out == $JumlahData_Out)) {
            //mengubah status tr_tax_vat_hd a --> b
            $q4 = mysqli_query($koneksi, "UPDATE
                                                tr_tax_vat_hd
                                            SET
                                                StatusTaxVatHd = 'b',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now(),
                                                TaxPeriode = '$TaxPeriode',
                                                TotalDpp_In = '$TotalDpp_In',
                                                TotalPpn_In = '$TotalPpn_In',
                                                TotalDpp_Out = '$TotalDpp_Out',
                                                TotalPpn_Out = '$TotalPpn_Out',
                                                SelisihDpp = '$SelisihDpp',
                                                SelisihPpn = '$SelisihPpn',
                                                DppAkhirKompensasi = '$DppNextKompensasi',
                                                PpnAkhirKompensasi = '$PpnNextKompensasi',
                                                TotalDpp_080_in = '$GtDpp_080_In',
                                                TotalPpn_080_in = '$GtPpn_080_In',
                                                TotalDpp_030_out = '$GtDpp_030_Out',
                                                TotalPpn_030_out = '$GtPpn_030_Out'
                                            WHERE
                                                IdTaxVatHd  = '$IdTaxPphHd' AND
                                                StatusTaxVatHd = 'a'
                                        ");

            if ($q4) {
                echo "<script>window.alert ('Transaksi berhasil disimpan.'); document.location.href='../../../../../media?page=f402&$a'; </script>";
            } else {
                //gagal q4
                for ($i = 1; $i <= $JumlahData_In; $i++) {
                    $IdTaxHdIn = mysqli_real_escape_string($koneksi, trim($_POST['IdTaxHdIn-' . $i]));

                    $q3_in = mysqli_query($koneksi, "UPDATE
                                            tr_tax_hd
                                        SET
                                            StatusTaxHd = 'b',
                                            IdTaxPphHd = null
                                        WHERE
                                            StatusTaxHd = 'c' AND
                                            IdTaxHd = '$IdTaxHdIn'
                                        ");

                    $q2_in = mysqli_query($koneksi, "DELETE FROM tr_tax_vat_dt
                                        WHERE
                                            IdTaxVatHd= '$IdTaxPphHd' AND
                                            IdTax = '$IdTaxHdIn'
                                    ");
                }

                for ($j = 1; $j <= $JumlahData_Out; $j++) {
                    $IdTaxHdOut = mysqli_real_escape_string($koneksi, trim($_POST['IdTaxHdOut-' . $j]));

                    $q3_out = mysqli_query($koneksi, "UPDATE
                                            tr_tax_hd
                                        SET
                                            StatusTaxHd = 'b',
                                            IdTaxPphHd = null
                                        WHERE
                                            StatusTaxHd = 'c' AND
                                            IdTaxHd = '$IdTaxHdOut'
                                        ");

                    $q2_out = mysqli_query($koneksi, "DELETE FROM tr_tax_vat_dt
                                        WHERE
                                            IdTaxVatHd= '$IdTaxPphHd' AND
                                            IdTax = '$IdTaxHdOut'
                                        ");
                }

                echo "<script>window.alert ('Transaksi gagal karena status sudah berubah, Silahkan ulangi kembali'); document.location.href='../../../../../media?page=f402&$a'; </script>";
            }
        } else {
            //gagal q3
            for ($i = 1; $i <= $JumlahData_In; $i++) {
                $IdTaxHdIn = mysqli_real_escape_string($koneksi, trim($_POST['IdTaxHdIn-' . $i]));

                $q3_in = mysqli_query($koneksi, "UPDATE
                                                        tr_tax_hd
                                                    SET
                                                        StatusTaxHd = 'b',
                                                        IdTaxPphHd = null
                                                    WHERE
                                                        StatusTaxHd = 'c' AND
                                                        IdTaxHd = '$IdTaxHdIn'
                                                    ");

                $q2_in = mysqli_query($koneksi, "DELETE FROM tr_tax_vat_dt
                                                    WHERE
                                                        IdTaxVatHd= '$IdTaxPphHd' AND
                                                        IdTax = '$IdTaxHdIn'
                                                ");
            }

            for ($j = 1; $j <= $JumlahData_Out; $j++) {
                $IdTaxHdOut = mysqli_real_escape_string($koneksi, trim($_POST['IdTaxHdOut-' . $j]));

                $q3_out = mysqli_query($koneksi, "UPDATE
                                                        tr_tax_hd
                                                    SET
                                                        StatusTaxHd = 'b',
                                                        IdTaxPphHd = null
                                                    WHERE
                                                        StatusTaxHd = 'c' AND
                                                        IdTaxHd = '$IdTaxHdOut'
                                                    ");

                $q2_out = mysqli_query($koneksi, "DELETE FROM tr_tax_vat_dt
                                                    WHERE
                                                        IdTaxVatHd= '$IdTaxPphHd' AND
                                                        IdTax = '$IdTaxHdOut'
                                                    ");
            }

            echo "<script>window.alert ('Transaksi gagal karena status sudah berubah, Silahkan ulangi kembali'); document.location.href='../../../../../media?page=f402&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status sudah berubah, Silahkan ulangi kembali'); document.location.href='../../../../../media?page=f402&$a'; </script>";
    }
}

//RESET
else if (isset($_POST['Save_Reset'])) {
    if ($StatusTaxPphHd == 'b') {
        //del tr_tax_pph_dt
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                            tr_tax_vat_dt
                                        WHERE
                                            IdTaxVatHd = '$IdTaxPphHd'
                                    ");

        //update tr_tax_hd b --> a
        $q3 = mysqli_query($koneksi, "UPDATE
                                            tr_tax_hd
                                        SET
                                            StatusTaxHd = 'b',
                                            IdTaxPphHd = null
                                        WHERE
                                            IdTaxPphHd = '$IdTaxPphHd' AND
                                            StatusTaxHd = 'c'
                                    ");

        //update tr_tax_pph_hd = b --> a
        $q4 = mysqli_query($koneksi, "UPDATE
                                            tr_tax_vat_hd
                                        SET
                                            StatusTaxVatHd = 'a',
                                            LastUpdateBy = '$UserId',
                                            LastUpdateDate = now(),
                                            TaxPeriode = null,
                                            IdBilling = null,
                                            FotoIdBilling = null,
                                            NoReffBayar = null,
                                            TotalDpp_In = 0,
                                            TotalPpn_In = 0,
                                            TotalDpp_Out = 0,
                                            TotalPpn_Out = 0,
                                            SelisihDpp = 0,
                                            SelisihPpn = 0,
                                            DppAkhirKompensasi = 0,
                                            PpnAkhirKompensasi = 0,
                                            TotalDpp_080_in = 0,
                                            TotalPpn_080_in = 0,
                                            TotalDpp_030_out = 0,
                                            TotalPpn_030_out= 0
                                        WHERE 
                                            StatusTaxVatHd = 'b' AND
                                            IdTaxVatHd  = '$IdTaxPphHd'
                                    ");

        if ($q2 == true and $q3 == true and $q4 == true) {
            echo "<script>window.alert ('Transaksi berhasil direset'); document.location.href='../../../../../media?page=f402&$a'; </script>";
        } else {
            $q2 = mysqli_query($koneksi, "DELETE FROM
                                                tr_tax_vat_dt
                                            WHERE
                                                IdTaxVatHd = '$IdTaxPphHd'
                                        ");

            //update tr_tax_hd b --> a
            $q3 = mysqli_query($koneksi, "UPDATE
                                            tr_tax_hd
                                        SET
                                            StatusTaxHd = 'b',
                                            IdTaxPphHd = null
                                        WHERE
                                            IdTaxPphHd = '$IdTaxPphHd' AND
                                            StatusTaxHd = 'c'
                                    ");

            //update tr_tax_pph_hd = b --> a
            $q4 = mysqli_query($koneksi, "UPDATE
                                            tr_tax_vat_hd
                                        SET
                                            StatusTaxVatHd = 'a',
                                            LastUpdateBy = '$UserId',
                                            LastUpdateDate = now()
                                        WHERE
                                            StatusTaxVatHd = 'b' AND
                                            IdTaxVatHd  = '$IdTaxPphHd'
                                    ");

            echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali'); document.location.href='../../../../../media?page=f402&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status sudah berubah, Silahkan ulangi kembali'); document.location.href='../../../../../media?page=f402&$a'; </script>";
    }
}

//FINALIZE
else if (isset($_POST['Save_Finalize'])) {
    //Jika kurang bayar
    if ($SelisihPpn < 0) {
        if ($StatusTaxPphHd == 'd') {
            $Lanjut = 'OKE';
            $StatusAsal = 'd';
        } else {
            $Lanjut = 'NOTOKE';
        }
    } else {
        if ($StatusTaxPphHd == 'b') {
            $Lanjut = 'OKE';
            $StatusAsal = 'b';
        } else {
            $Lanjut = 'NOTOKE';
        }
    }

    if ($Lanjut == 'OKE') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            //JURNAL
            //Kurang Bayar
            if ($SelisihPpn < 0) {
                $q100 = true;
                $q101 = true;
                $q102 = true;
                $qGlHd = true;
            }

            //Lebih Bayar
            else {
                //autonumern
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
                $IdGlHd  = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);
                $KetGlHd = 'SPT Masa PPN ' . $IdTaxPphHd;

                //HD
                $qGlHd = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_hd
                                            (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '" . date('Y-m-d') . "', '$IdTaxPphHd', 'y', '$KetGlHd', 'c', '$UserId', now(), '$UserId', now(), 0)
                                        ");

                //jurnal rekon
                $q100 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$Coa_PpnKeluaran', '0', 'D', '$TotalAllPpn_Out', '$IdTaxPphHd', '$KetGlHd', 0)
                                                "); //oke

                $q101 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$Coa_PpnMasukan', '0', 'C', '$TotalPpn_In', '$IdTaxPphHd', '$KetGlHd', 0)
                                                    "); //jumlah net saja

                $q102 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$Coa_PajaaDibayarDimuka', '0', 'D', '" . ($SelisihPpn - $PpnAkhirKompensasi_Final) . "', '$IdTaxPphHd', '$KetGlHd', 0)
                                                    ");


                //jurnal untuk 030
                if ($GtPpn_030_Out > 0) {
                    $q104 = mysqli_query($koneksi, "INSERT INTO
                                        tr_gl_dt
                                        (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                        VALUES
                                        ('$IdGlHd', '$Coa_PajakDisetorPihakKetiga', '0', 'C', '$GtPpn_030_Out', '$IdTaxPphHd', '$KetGlHd', 0)
                                    ");
                } else {
                    $q104 = true;
                }
            }

            //status tr_tax_vat_hd
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_tax_vat_hd
                                            SET
                                                StatusTaxVatHd = 'e'
                                            WHERE
                                                StatusTaxVatHd = '$StatusAsal' AND
                                                IdTaxVatHd  = '$IdTaxPphHd'
                                        ");

            if ($qGlHd && $q100 && $q101 && $q102 && $q2) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Transaksi Berhasil'); document.location.href='../../../../../media?page=f402&$a'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaksi gagal karena status sudah berubah, Silahkan ulangi kembali'); document.location.href='../../../../../media?page=f402&$a'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaksi gagal karena status sudah berubah, Silahkan ulangi kembali'); document.location.href='../../../../../media?page=f402&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('Transaksi gagal karena status sudah berubah, Silahkan ulangi kembali'); document.location.href='../../../../../media?page=f402&$a'; </script>";
    }
}
