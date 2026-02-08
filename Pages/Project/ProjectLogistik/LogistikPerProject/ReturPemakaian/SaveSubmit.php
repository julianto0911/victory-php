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
$MyIdJabatan = $IdUserLevel;

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


$IdReturPemakaianHd = mysqli_real_escape_string($koneksi, trim($_POST['IdReturPemakaianHd']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject']));
$IdBarang =  mysqli_real_escape_string($koneksi, trim($_POST['IdBarang']));

$a = ('detail_1=' . $IdProject . '&detail_2=3&detail_5=0&detail_6=' . $IdReturPemakaianHd); //ke index retur
$b = ('detail_1=' . $IdProject . '&detail_2=3'); //ke index logistics

//cek status hd tr_retur_pemakaian_hd
$q00 = mysqli_query($koneksi, "SELECT
                                    StatusRetur
                                FROM
                                    tr_retur_pemakaian_hd
                                WHERE
                                    IdReturPemakaianHd = '" . $IdReturPemakaianHd . "' AND
                                    IdProject = '" . $IdProject . "'
                            ");
$data_q00 = mysqli_fetch_assoc($q00);
$StatusRetur = $data_q00['StatusRetur'];


if (isset($_POST['SaveSubmit'])) {
    if ($StatusRetur == 'a') {
        $JumlahData = mysqli_real_escape_string($koneksi, trim($_POST['JumlahData']));
        $Keterangan =  ucfirst(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['Keterangan']))));

        for ($i = 1; $i <= $JumlahData; $i++) {

            $IdStockcard = mysqli_real_escape_string($koneksi, trim($_POST['IdStockcard-' . $i]));

            $HppOut = mysqli_real_escape_string($koneksi, trim($_POST['HppOut-' . $i]));
            $KdCoaAccOut = mysqli_real_escape_string($koneksi, trim($_POST['KdCoaAccOut-' . $i]));


            $QtyReturKotor = mysqli_real_escape_string($koneksi, trim($_POST['QtyRetur-' . $i]));
            $QtyReturKotor1 = trim(preg_replace("/[^0-9,]/", "", $QtyReturKotor), ".,");
            $QtyRetur = trim(preg_replace("/[,]/", ".", $QtyReturKotor1), ".,");

            if ($IdStockcard) {
                $q1 = mysqli_query($koneksi, "INSERT INTO
                                            tr_retur_pemakaian_dt
                                            VALUES
                                            (NULL,'$IdReturPemakaianHd','$IdStockcard','$QtyRetur','$HppOut','$KdCoaAccOut')
                                    ");
                if ($q1) {
                    $BerhasilQ1++;
                }
            }
        }

        if ($BerhasilQ1 > 0) {
            //Update header
            $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_retur_pemakaian_hd 
                                        SET
                                            IdBarang = '$IdBarang',
                                            KetRetur = '$Keterangan',
                                            InputBy = '$UserId',
                                            InputDate = now()
                                        WHERE
                                            IdReturPemakaianHd = '$IdReturPemakaianHd' AND
                                            IdProject = '$IdProject' AND
                                            StatusRetur = 'a'
                                    ");
            if ($q2) {
                mysqli_close($koneksi);
                echo "<script>window.alert ('Retur berhasil di save.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
            } else {
                $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                tr_retur_pemakaian_dt
                                            WHERE
                                                IdReturPemakaianHd = '" . $IdReturPemakaianHd . "'
                                            ");

                $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_retur_pemakaian_hd 
                                                SET
                                                    IdBarang = null,
                                                    KetRetur = null,
                                                    InputBy = '$UserId',
                                                    InputDate = now()
                                                WHERE
                                                    IdReturPemakaianHd = '$IdReturPemakaianHd' AND
                                                    IdProject = '$IdProject' AND
                                                    StatusRetur = 'a'
                                            ");
                mysqli_close($koneksi);
                echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali 2.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
            }
        } else {
            $gagal_q1 = mysqli_query($koneksi, "DELETE FROM
                                                tr_retur_pemakaian_dt
                                            WHERE
                                                IdReturPemakaianHd = '" . $IdReturPemakaianHd . "'
                                            ");
            mysqli_close($koneksi);
            echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali 3.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
        }
    } else {
        mysqli_close($koneksi);
        echo "<script>window.alert ('Transaksi gagal, status sudah berubah.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
    }
}

if (isset($_POST['BttnReset'])) {
    if ($StatusRetur == 'a') {
        $q1 = mysqli_query($koneksi, "DELETE FROM
                                            tr_retur_pemakaian_dt
                                        WHERE
                                            IdReturPemakaianHd = '$IdReturPemakaianHd'
                                    ");

        if ($q1) {
            $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_retur_pemakaian_hd
                                        SET
                                            KetRetur = NULL,
                                            IdBarang = NULL
                                        WHERE
                                            StatusRetur = 'a' AND
                                            IdReturPemakaianHd  = '$IdReturPemakaianHd' AND
                                            IdProject = '$IdProject' AND
                                            IdBarang = '$IdBarang'
                                        ");

            if ($q2) {
                mysqli_close($koneksi);
                echo "<script>window.alert ('Transaksi berhasil di reset.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
            } else {
                mysqli_close($koneksi);
                echo "<script>window.alert ('Transaksi gagal, Silakkan ulangi kembali.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
            }
        } else {
            mysqli_close($koneksi);
            echo "<script>window.alert ('Transaksi gagal, Silakkan ulangi kembali.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
        }
    } else {
        mysqli_close($koneksi);
        echo "<script>window.alert ('Transaksi gagal, status sudah berubah.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
    }
}

if (isset($_POST['BttnDelete'])) {
    if ($StatusRetur == 'a') {
        $q1 = mysqli_query($koneksi, "DELETE FROM
                                                tr_retur_pemakaian_dt
                                            WHERE
                                                IdReturPemakaianHd = '$IdReturPemakaianHd'
                                        ");

        if ($q1) {
            $q2 = mysqli_query($koneksi, "DELETE FROM
                                                tr_retur_pemakaian_hd
                                            WHERE
                                                StatusRetur = 'a' AND
                                                IdReturPemakaianHd  = '$IdReturPemakaianHd' AND
                                                IdProject = '$IdProject' AND
                                                IdBarang = '$IdBarang'
                                        ");
            if ($q2) {
                mysqli_close($koneksi);
                echo "<script>window.alert ('Transaksi berhasil dihapus, anda akan diarahkan ke halaman index logistics.'); document.location.href='../../../../../media?page=c225&$b'; </script>";
            } else {
                mysqli_close($koneksi);
                echo "<script>window.alert ('Transaksi gagal, Silakkan ulangi kembali.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
            }
        } else {
            mysqli_close($koneksi);
            echo "<script>window.alert ('Transaksi gagal, Silakkan ulangi kembali.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
        }
    } else {
        mysqli_close($koneksi);
        echo "<script>window.alert ('Transaksi gagal, status sudah berubah.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
    }
}

if (isset($_POST['BttnSubmit'])) {
    if ($StatusRetur == 'a') {
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_retur_pemakaian_hd
                                        SET
                                            StatusRetur = 'b',
                                            InputBy = '$UserId',
                                            InputDate = now()
                                        WHERE
                                            StatusRetur = 'a' AND
                                            IdReturPemakaianHd  = '$IdReturPemakaianHd' AND
                                            IdProject = '$IdProject' AND
                                            IdBarang = '$IdBarang'
                                        ");

        if ($q2) {
            mysqli_close($koneksi);
            echo "<script>window.alert ('Transaksi berhasil disubmit. Selanjutnya transaksi ini menunggu posting kepala gudang'); document.location.href='../../../../../media?page=c229&$a'; </script>";
        } else {
            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_retur_pemakaian_hd
                                                SET
                                                    StatusRetur = 'a',
                                                    InputBy = '$UserId',
                                                    InputDate = now()
                                                WHERE
                                                    StatusRetur = 'b' AND
                                                    IdReturPemakaianHd  = '$IdReturPemakaianHd' AND
                                                    IdProject = '$IdProject' AND
                                                    IdBarang = '$IdBarang'
                                                ");
            mysqli_close($koneksi);
            echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali 4.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
        }
    } else {
        mysqli_close($koneksi);
        echo "<script>window.alert ('Transaksi gagal, status sudah berubah.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
    }
}

if (isset($_POST['BttnUnsubmit'])) {
    if ($StatusRetur == 'b') {
        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_retur_pemakaian_hd
                                        SET
                                            StatusRetur = 'a',
                                            InputBy = '$UserId',
                                            InputDate = now()
                                        WHERE
                                            StatusRetur = 'b' AND
                                            IdReturPemakaianHd  = '$IdReturPemakaianHd' AND
                                            IdProject = '$IdProject' AND
                                            IdBarang = '$IdBarang'
                                        ");

        if ($q2) {
            mysqli_close($koneksi);
            echo "<script>window.alert ('Transaksi berhasil dibuka kembali.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
        } else {
            $gagal_q2 = mysqli_query($koneksi, "UPDATE
                                                    tr_retur_pemakaian_hd
                                                SET
                                                    StatusRetur = 'b',
                                                    InputBy = '$UserId',
                                                    InputDate = now()
                                                WHERE
                                                    StatusRetur = 'a' AND
                                                    IdReturPemakaianHd  = '$IdReturPemakaianHd' AND
                                                    IdProject = '$IdProject' AND
                                                    IdBarang = '$IdBarang'
                                                ");
            mysqli_close($koneksi);
            echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali 5.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
        }
    } else {
        mysqli_close($koneksi);
        echo "<script>window.alert ('Transaksi gagal, status sudah berubah.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
    }
}

if (isset($_POST['BttnPost'])) {
    if ($StatusRetur == 'b') {
        //SETTING
        $KdCoa_Persediaan = '10007000';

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


        //insert journal HD
        $q4 = mysqli_query($koneksi, "INSERT
                                            tr_gl_hd
                                            (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '" . date('Y-m-d') . "', '$IdReturPemakaianHd', 'y', 'Retur pemakaian gudang', 'c', '$UserId', now(), 0)
                                    ");

        if ($q4) {
            //megmabil DETAIL data barang yang diretur
            $q1 = mysqli_query($koneksi, "SELECT
                                            tr_retur_pemakaian_dt.IdStockcard,
                                            tr_retur_pemakaian_dt.QtyRetur,
                                            tr_retur_pemakaian_dt.HppSatuan,
                                            tr_retur_pemakaian_dt.KdCoaDetail
                                        FROM
                                            tr_retur_pemakaian_dt
                                        WHERE
                                            tr_retur_pemakaian_dt.IdReturPemakaianHd = '$IdReturPemakaianHd'
                                    ");

            $JumlahBarangRetur = mysqli_num_rows($q1);
            $Berhasil_q2 = 0;
            $Gt_Retur = 0;

            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $IdStockcard = $data_q1['IdStockcard'];
                $QtyRetur = $data_q1['QtyRetur'];
                $HppSatuan = $data_q1['HppSatuan'];
                $KdCoaDetail = $data_q1['KdCoaDetail'];
                $SubtotalRetur = $QtyRetur * $HppSatuan;


                //memasukan kembali stoock card
                $q2 = mysqli_query($koneksi, "INSERT INTO
                                                rpt_stockcard
                                                (TglRecord, IdBarang, IdProject, KeluarMasuk, Qty, Hpp, StatusFifo, DocNo, SisaQty, LastUpdateBy, lastUpdateDate, Adjustment, IdOwner)
                                                VALUES
                                                ('" . date('Y-m-d') . "', '$IdBarang', '$IdProject', 'i', '$QtyRetur', '$HppSatuan', 'y', '$IdReturPemakaianHd', '$QtyRetur', '$UserId', now(), 'y', '$IdProject')
                                        ");

                //insert joutnakl dt
                if ($KdCoaDetail != 0) {
                    $Gt_Retur = $$Gt_Retur + $SubtotalRetur;
                    $q3 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('" . $IdGlHd . "', '" . $KdCoaDetail . "', '" . $IdProject . "', 'C', '" . $SubtotalRetur . "', '" . $IdBarang . "', 'Retur pemakaian gudang', 0)
                                        ");
                } else {
                    $q3 = true;
                }


                if ($q2 and $q3) {
                    $Berhasil_q2++;
                }
            }

            if ($Berhasil_q2 == $JumlahBarangRetur) {
                //jurnal DT
                $q3 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('" . $IdGlHd . "', '" . $KdCoa_Persediaan . "', '" . $IdProject . "', 'D', '" . $Gt_Retur . "', '" . $IdBarang . "', 'Retur pemakaian gudang', 0)
                                        ");
                if ($q3) {
                    //update tr_retur_pemakaian_hd b --> c
                    $q5 =  mysqli_query($koneksi, "UPDATE
                                                        tr_retur_pemakaian_hd
                                                    SET
                                                        StatusRetur = 'c',
                                                        PostBy = '$UserId',
                                                        PostDate = now()
                                                    WHERE
                                                        StatusRetur = 'b' AND
                                                        IdReturPemakaianHd  = '$IdReturPemakaianHd' AND
                                                        IdProject = '$IdProject' AND
                                                        IdBarang = '$IdBarang'
                                                    ");

                    if ($q5) {
                        mysqli_close($koneksi);
                        echo "<script>window.alert ('Transaksi berhasil diposting.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
                    } else {
                        $gagal_q5 =  mysqli_query($koneksi, "UPDATE
                                                                tr_retur_pemakaian_hd
                                                            SET
                                                                StatusRetur = 'b',
                                                                PostBy = null,
                                                                PostDate = null
                                                            WHERE
                                                                StatusRetur = 'c' AND
                                                                IdReturPemakaianHd  = '$IdReturPemakaianHd' AND
                                                                IdProject = '$IdProject' AND
                                                                IdBarang = '$IdBarang'
                                                            ");

                        $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                                rpt_stockcard
                                                            WHERE
                                                                IdBarang = '$IdBarang' AND
                                                                IdProject = '$IdProject' AND
                                                                KeluarMasuk = 'i' AND
                                                                StatusFifo = 'y' AND
                                                                DocNo = '$IdReturPemakaianHd' 
                                                            ");

                        $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_gl_dt
                                                            WHERE
                                                                IdGlHd = '" . $IdGlHd . "' AND
                                                                IdProject = '" . $IdProject . "' AND
                                                                KetGlDt = 'Retur pemakaian gudang'  AND
                                                                IdTaskHd = 0
                                                            ");

                        mysqli_close($koneksi);
                        echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali1.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
                    }
                } else {
                    $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                    rpt_stockcard
                                                WHERE
                                                    IdBarang = '$IdBarang' AND
                                                    IdProject = '$IdProject' AND
                                                    KeluarMasuk = 'i' AND
                                                    StatusFifo = 'y' AND
                                                    DocNo = '$IdReturPemakaianHd' 
                                                ");

                    $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_gl_dt
                                                WHERE
                                                    IdGlHd = '" . $IdGlHd . "' AND
                                                    IdProject = '" . $IdProject . "' AND
                                                    KetGlDt = 'Retur pemakaian gudang'  AND
                                                    IdTaskHd = 0
                                                ");

                    mysqli_close($koneksi);
                    echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali1.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
                }
            } else {
                $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                    rpt_stockcard
                                                WHERE
                                                    IdBarang = '$IdBarang' AND
                                                    IdProject = '$IdProject' AND
                                                    KeluarMasuk = 'i' AND
                                                    StatusFifo = 'y' AND
                                                    DocNo = '$IdReturPemakaianHd' 
                                                ");

                $gagal_q3 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_gl_dt
                                                WHERE
                                                    IdGlHd = '" . $IdGlHd . "' AND
                                                    IdProject = '" . $IdProject . "' AND
                                                    KetGlDt = 'Retur pemakaian gudang'  AND
                                                    IdTaskHd = 0
                                                ");

                mysqli_close($koneksi);
                echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali1.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
            }
        } else {
            $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_gl_hd
                                                WHERE
                                                    IdGlHd  = '" . $IdGlHd . "' AND
                                                    StatusGlHd = 'c' AND
                                                    NoRef = '$IdReturPemakaianHd' AND
                                                    KetGlHd = 'Retur pemakaian gudang' AND
                                                    LastUpdateBy = '" . $UserId . "' 
                                                ");
            mysqli_close($koneksi);
            echo "<script>window.alert ('Transaksi gagal, Silahkan ulangi kembali 6.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
        }
    } else {
        mysqli_close($koneksi);
        echo "<script>window.alert ('Transaksi gagal, status sudah berubah.'); document.location.href='../../../../../media?page=c229&$a'; </script>";
    }
}
