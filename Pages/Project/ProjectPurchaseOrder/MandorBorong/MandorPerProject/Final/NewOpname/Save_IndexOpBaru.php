<?php
ini_set('session.cookie_lifetime', 0);
session_start();

date_default_timezone_set('Asia/Jakarta');


//ambil session login
$UserId          = $_SESSION['UserId'];
$UserName        = $_SESSION['UserName'];
$IdUserLevel     = $_SESSION['IdUserLevel'];
$IdSysUserLoc    = $_SESSION['IdSysUserLoc'];

$IdMenu          = $_SESSION['IdMenu'];
$ValidasiAccess  = $_SESSION['ValidasiAccess'];
$ValidasiInput   = $_SESSION['ValidasiInput'];
$ValidasiPost    = $_SESSION['ValidasiPost'];
$ValidasiApprove = $_SESSION['ValidasiApprove'];
$IdProjectAccess = $_SESSION['IdProjectAccess'];

$MyIdDivision    = $_SESSION['MyIdDivision'];
$IdUserLevel     = $_SESSION['IdUserLevel'];
$MyIdJabatan     = $IdUserLevel;

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/DateTigaDigit.php');

// default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_view']));
$IdSpkUpahHd      = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHdDefault_view']));
$TabWindow        = mysqli_real_escape_string($koneksi, trim($_POST['TabWindowDefault_view']));
$NmProject        = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_view']));

// content hd
$JumlahTukang  = mysqli_real_escape_string($koneksi, trim($_POST['JumlahTukang_FormOpen']));
$TglOp         = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['TglOp_FormOpen'])));
$StartOp       = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['StartOp_FormOpen'])));
$EndOp         = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['EndOp_FormOpen'])));
$CatOpnameHd   = mysqli_real_escape_string($koneksi, trim($_POST['CatOpnameHd_FormOpen']));

// content dt
$JumlahData    = (int) mysqli_real_escape_string($koneksi, trim($_POST['JumlahData']));
$IdOpnameUpahHd    = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_Open']));

//cn
$JumlahCn    = (int) mysqli_real_escape_string($koneksi, trim($_POST['JumlahCn']));
$TotalBayarInputKotor = mysqli_real_escape_string($koneksi, trim($_POST['TotalBayarInput']));
$TotalBayarInputKotor1 = str_replace(',', '', $TotalBayarInputKotor); // hapus pemisah ribuan
$TotalCn = (float) $TotalBayarInputKotor1; // ubah ke angka float


$b = ('detail_1=' . $IdOpnameUpahHd . '&detail_2=' . $IdProjectDefault . '&detail_3=' . $TabWindow);

// fungsi helper: konversi input ke angka float
function parseVolume($koneksi, $fieldName)
{
    $val = mysqli_real_escape_string($koneksi, trim($_POST[$fieldName] ?? '0'));
    $val = str_replace(',', '', $val);
    return (float) $val;
}

//ambil status opname
$q0 = mysqli_query($koneksi, "SELECT
                                    StatusOpnameUpahHd
                                FROM
                                    tr_opname_upah_hd
                                WHERE
                                    IdOpnameUpahHd = '$IdOpnameUpahHd' AND
                                    IdSpkUpahHd = '$IdSpkUpahHd'
                            ");
$data_q0 = mysqli_fetch_assoc($q0);
$StatusOpnameUpahHd = $data_q0['StatusOpnameUpahHd'];

//setting
//save to submit
$DivTujuanPm = 6; //lapangan proyek
$IdJabatanPm = 2; //manager
$TypeTransaksi = 'SOU';

//submit to posting
$DivTujuanOd = 7; //lapangan HO
$IdJabatanOd = 5; //Director //userlevel

//Approve to finance
$DivTujuanFin = 2; //finance division
$IdJabatanAll = 100; //All jabatan //userlevel
$TypeTransaksiToFinance = 'MSU';


// SAVE
if (isset($_POST['Save_OpBaru'])) {
    if ($StatusOpnameUpahHd == 'a' or $StatusOpnameUpahHd == 'f') {
        $JumlahSama = 1;
        for ($i = 1; $i < $JumlahData; $i++) {
            $Vol_SaatIni   = parseVolume($koneksi, "Vol_SaatIni-$i");
            $Vol_TotalLalu = parseVolume($koneksi, "Vol_TotalLalu-$i");

            if ($Vol_SaatIni == $Vol_TotalLalu) {
                $JumlahSama++;
            }
        }

        if ($JumlahSama != $JumlahData) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                //==> opname
                $BerhasilQ1 = true;
                for ($i = 1; $i < $JumlahData; $i++) {
                    $IdSpkUpahDt   = mysqli_real_escape_string($koneksi, trim($_POST["IdSpkUpahDt_OpenDet-$i"]));
                    $Vol_SaatIni   = parseVolume($koneksi, "Vol_SaatIni-$i");
                    $Vol_TotalLalu = parseVolume($koneksi, "Vol_TotalLalu-$i");

                    $Vol_Opname =  $Vol_SaatIni - $Vol_TotalLalu;

                    if ($StatusOpnameUpahHd == 'a') {
                        $q1 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_opname_upah_dt
                                                        (IdOpnameUpahHd, IdSpkUpahDt, OpnameVolume)
                                                        VALUES
                                                        ('$IdOpnameUpahHd','$IdSpkUpahDt','$Vol_Opname')
                                                ");
                    } else  if ($StatusOpnameUpahHd == 'f') {
                        $q1 = mysqli_query($koneksi, "UPDATE
                                                        tr_opname_upah_dt
                                                    SET
                                                        OpnameVolume = '$Vol_Opname'
                                                    WHERE
                                                        IdOpnameUpahHd = '$IdOpnameUpahHd' AND
                                                        IdSpkUpahDt = '$IdSpkUpahDt' 
                                                ");
                    }

                    if (!$q1) {
                        $BerhasilQ1 = false;
                    }
                }

                if ($StatusOpnameUpahHd == 'a') {
                    $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_opname_upah_hd
                                            SET
                                                TglDoc = '$TglOp',
                                                TglMulaiOpname = '$StartOp',
                                                TglSelesaiOpname = '$EndOp',
                                                JumlahTukang = '$JumlahTukang',
                                                CatatanHd = '$CatOpnameHd',
                                                InputBy = '$UserId',
                                                InputDate = now(),
                                                StatusOpnameUpahHd = 'f'
                                            where
                                                IdOpnameUpahHd  = '$IdOpnameUpahHd' AND
                                                IdSpkUpahHd = '$IdSpkUpahHd' AND
                                                StatusOpnameUpahHd = 'a'
                                        ");
                } else {
                    $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_opname_upah_hd
                                            SET
                                                TglDoc = '$TglOp',
                                                TglMulaiOpname = '$StartOp',
                                                TglSelesaiOpname = '$EndOp',
                                                JumlahTukang = '$JumlahTukang',
                                                CatatanHd = '$CatOpnameHd',
                                                InputBy = '$UserId',
                                                InputDate = now()
                                            where
                                                IdOpnameUpahHd  = '$IdOpnameUpahHd' AND
                                                IdSpkUpahHd = '$IdSpkUpahHd' AND
                                                StatusOpnameUpahHd = 'f'
                                        ");
                }

                //==> CN
                if ($JumlahCn == 0) {
                    $BerhasilQ3 = true;
                } else {
                    $AdaPembayaran_Cn = 0;
                    for ($k = 1; $k < $JumlahCn; $k++) {
                        $Bayar_Cn   = parseVolume($koneksi, "Bayar_Cn-$k");

                        if ($Bayar_Cn > 0) {
                            $AdaPembayaran_Cn++;
                        }
                    }
                    if ($AdaPembayaran_Cn == 0) {
                        $BerhasilQ3 = true;
                    } else {
                        $BerhasilQ3 = true;
                        for ($k = 1; $k < $JumlahCn; $k++) {
                            $IdSpkUpahHd_Cn  = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_Cn-' . $k]));
                            $Bayar_Cn   = parseVolume($koneksi, "Bayar_Cn-$k");

                            if ($StatusOpnameUpahHd == 'a') {
                                $q3 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_upah_cn_pay
                                                                (IdSpkUpahHd, NoTransaksi, JumlahBayar, StatusUpahCnPay)
                                                                VALUES
                                                                ('$IdSpkUpahHd_Cn', '$IdOpnameUpahHd', '$Bayar_Cn', 'a')
                                                        ");
                            } else {
                                $q3 = mysqli_query($koneksi, "UPDATE
                                                                tr_upah_cn_pay
                                                            SET
                                                                JumlahBayar = '$Bayar_Cn'
                                                            WHERE
                                                                IdSpkUpahHd = '$IdSpkUpahHd_Cn' AND
                                                                NoTransaksi = '$IdOpnameUpahHd' AND
                                                                StatusUpahCnPay = 'a'
                                                        ");
                            }

                            if (!$q3) {
                                $BerhasilQ3 = false;
                            }
                        }
                    }
                }





                if ($BerhasilQ1 && $q2 && $BerhasilQ3) {
                    mysqli_commit($koneksi);
                    echo "
                        <script>window.alert ('Opname berhasil disimpan.'); 
                        document.location.href='../../../../../../../media?page=c400&$b'; </script>
                    ";
                } else {
                    mysqli_rollback($koneksi);
                    echo "
                    <script>window.alert ('Transaction failed. Please try again 2.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=c400&$b'; </script>
                ";
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again 1.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=c400&$b'; </script>
                ";
            }
        } else {
            echo "
                <script>
                    window.alert('Opname gagal disimpan karena Volume opname sampai dengan saat ini tidak ada yang berubah dari volume periode lalu');
                    document.location.href='../../../../../../../media?page=c400&$b';
                </script>
            ";
        }
    } else {
        echo "
                <script>
                    window.alert('Opname gagal disimpan karena Status opname sudah berubah');
                    document.location.href='../../../../../../../media?page=c400&$b';
                </script>
            ";
    }
}

//SUBMIT
else if (isset($_POST['Submit_OpBaru'])) {
    if ($StatusOpnameUpahHd == 'f') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            //langsung submuit tanpa save
            $Berhasilq10 = true;
            for ($i = 1; $i < $JumlahData; $i++) {
                $IdSpkUpahDt   = mysqli_real_escape_string($koneksi, trim($_POST["IdSpkUpahDt_OpenDet-$i"]));
                $Vol_SaatIni   = parseVolume($koneksi, "Vol_SaatIni-$i");
                $Vol_TotalLalu = parseVolume($koneksi, "Vol_TotalLalu-$i");

                $Vol_Opname =  $Vol_SaatIni - $Vol_TotalLalu;


                $q10 = mysqli_query($koneksi, "UPDATE
                                                        tr_opname_upah_dt
                                                    SET
                                                        OpnameVolume = '$Vol_Opname'
                                                    WHERE
                                                        IdOpnameUpahHd = '$IdOpnameUpahHd' AND
                                                        IdSpkUpahDt = '$IdSpkUpahDt' 
                                                ");


                if (!$q10) {
                    $Berhasilq10 = false;
                }
            }

            //CN
            $q40 = mysqli_query($koneksi, "SELECT
                                                IdUpahCnPay 
                                            from
                                                tr_upah_cn_pay 
                                            WHERE
                                                NoTransaksi = '$IdOpnameUpahHd'
                                            ");
            $ada_q40 = mysqli_num_rows($q40);

            $Berhasilq30 = true;
            for ($k = 1; $k < $JumlahCn; $k++) {
                $IdSpkUpahHd_Cn  = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_Cn-' . $k]));
                $Bayar_Cn   = parseVolume($koneksi, "Bayar_Cn-$k");

                if ($ada_q40 > 0) {
                    $q30 = mysqli_query($koneksi, "UPDATE
                                                    tr_upah_cn_pay
                                                SET
                                                    JumlahBayar = '$Bayar_Cn'
                                                WHERE
                                                    IdSpkUpahHd = '$IdSpkUpahHd_Cn' AND
                                                    NoTransaksi = '$IdOpnameUpahHd' AND
                                                    StatusUpahCnPay = 'a'
                                            ");
                } else {
                    $q30 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_upah_cn_pay
                                                                (IdSpkUpahHd, NoTransaksi, JumlahBayar, StatusUpahCnPay)
                                                                VALUES
                                                                ('$IdSpkUpahHd_Cn', '$IdOpnameUpahHd', '$Bayar_Cn', 'a')
                                                        ");
                }


                if (!$q30) {
                    $Berhasilq30 = false;
                }
            }


            $q1 = mysqli_query($koneksi, "UPDATE 
                                                tr_spk_upah_hd
                                            SET
                                                StatusSpkUpahHd = 'd'
                                            WHERE
                                                StatusSpkUpahHd = 'c' AND
                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                IdProject = '" . $IdProjectDefault . "' 
                                            ");

            //Mengamboil total opname
            $Gt_Opname = 0;
            $q20 = mysqli_query($koneksi, "SELECT
                                                tr_spk_upah_dt.HargaSatuan,
                                                tr_opname_upah_dt.OpnameVolume
                                            FROM
                                                tr_spk_upah_dt
                                                JOIN tr_opname_upah_dt ON tr_spk_upah_dt.IdSpkUpahDt = tr_opname_upah_dt.IdSpkUpahDt
                                            WHERE
                                                tr_opname_upah_dt.IdOpnameUpahHd = '$IdOpnameUpahHd' AND
                                                tr_spk_upah_dt.IdSpkUpahHd = '$IdSpkUpahHd'
                                        ");
            while ($data_q20 = mysqli_fetch_assoc($q20)) {
                $HargaSatuan = $data_q20['HargaSatuan'];
                $OpnameVolume = $data_q20['OpnameVolume'];

                $Subtotal = $HargaSatuan * $OpnameVolume;
                $Gt_Opname = $Gt_Opname + $Subtotal;
            }
            $SisaTagihan =  $Gt_Opname - $TotalCn;

            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_opname_upah_hd
                                            SET
                                                TglDoc = '$TglOp',
                                                TglMulaiOpname = '$StartOp',
                                                TglSelesaiOpname = '$EndOp',
                                                JumlahTukang = '$JumlahTukang',
                                                CatatanHd = '$CatOpnameHd',
                                                StatusOpnameUpahHd = 'd',
                                                InputBy = '$UserId',
                                                InputDate = now(),
                                                TotalOpname = '$Gt_Opname',
                                                TotalPotongCn = '$TotalCn',
                                                SisaTagihan = '$SisaTagihan'
                                            WHERE
                                                IdOpnameUpahHd = '$IdOpnameUpahHd' AND
                                                IdSpkUpahHd = '$IdSpkUpahHd' AND
                                                StatusOpnameUpahHd = 'f'
                                        ");

            $q3 = mysqli_query($koneksi, "INSERT INTO
                                            tr_task_hd
                                                (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                VALUES
                                                ('$MyIdDivision', '$DivTujuanPm', '$IdProjectDefault', '$TypeTransaksi', '$IdSpkUpahHd', 'Silahkan Setujui atau tolak Opname mandor ini-$IdOpnameUpahHd', 'a', '$MyIdJabatan', '$IdJabatanPm', '$UserId', now())
                                            ");

            if ($q1 && $q2 && $q3 && $Berhasilq10 && $Berhasilq30) {
                mysqli_commit($koneksi);
                echo "
                        <script>window.alert ('Opname berhasil disubmit.'); 
                        document.location.href='../../../../../../../media?page=c400&$b'; </script>
                    ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again 1.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=c400&$b'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again 1.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=c400&$b'; </script>
                ";
        }
    } else {
        echo "
                <script>
                    window.alert('Opname gagal disimpan karena Status opname sudah berubah');
                    document.location.href='../../../../../../../media?page=c400&$b';
                </script>
            ";
    }
}

//UNSUBMIT
else if (isset($_POST['UnSubmit_OpBaru'])) {
    if ($StatusOpnameUpahHd == 'd') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            /*
            $q1 = mysqli_query($koneksi, "UPDATE 
                                                tr_spk_upah_hd
                                            SET
                                                StatusSpkUpahHd = 'c'
                                            WHERE
                                                StatusSpkUpahHd = 'd' AND
                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                IdProject = '" . $IdProjectDefault . "' 
                                            ");
            */

            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_opname_upah_hd
                                            SET
                                                StatusOpnameUpahHd = 'f',
                                                InputBy = '$UserId',
                                                InputDate = now(),
                                                TotalOpname = null,
                                                TotalPotongCn = null,
                                                SisaTagihan = null
                                            WHERE
                                                IdOpnameUpahHd = '$IdOpnameUpahHd' AND
                                                IdSpkUpahHd = '$IdSpkUpahHd' AND
                                                StatusOpnameUpahHd = 'd'
                                        ");

            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_task_hd
                                            SET
                                                StatusTaskHd = 'c',
                                                DoneBy = '$UserId',
                                                DoneDate = now()
                                            WHERE
                                                StatusTaskHd = 'a' AND
                                                IdDiv_Tujuan = '$DivTujuanPm' AND
                                                IdProject = '$IdProjectDefault' AND
                                                TypeTransaksi = '$TypeTransaksi' AND
                                                NoTransaksi = '$IdSpkUpahHd' AND
                                                KetTaskHd = 'Silahkan Setujui atau tolak Opname mandor ini-$IdOpnameUpahHd' AND
                                                IdJabatan_Tujuan = '$IdJabatanPm'
                                        ");

            if ($q2 && $q3) {
                mysqli_commit($koneksi);
                echo "
                        <script>window.alert ('Unsubmit berhasil.'); 
                        document.location.href='../../../../../../../media?page=c400&$b'; </script>
                    ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again 1.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=c400&$b'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again 1.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=c400&$b'; </script>
                ";
        }
    } else {

        echo "
                <script>
                    window.alert('Opname gagal disimpan karena Status opname sudah berubah 1');
                    document.location.href='../../../../../../../media?page=c400&$b';
                </script>
            ";
    }
}

//POSTING
else if (isset($_POST['Post_OpBaru'])) {
    if ($StatusOpnameUpahHd == 'd') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_opname_upah_hd
                                            SET
                                                StatusOpnameUpahHd = 'b',
                                                PostBy = '$UserId',
                                                PostDate = now()
                                            WHERE
                                                IdOpnameUpahHd = '$IdOpnameUpahHd' AND
                                                IdSpkUpahHd = '$IdSpkUpahHd' AND
                                                StatusOpnameUpahHd = 'd'
                                        ");

            //MENUTUTP TASK LAMA
            $q10 = mysqli_query($koneksi, "SELECT
                                                tr_task_hd.IdTaskHd AS IdTaskHd_SubmuitToPost
                                            FROM
                                                tr_task_hd
                                            WHERE
                                                IdDiv_Tujuan = '$DivTujuanPm' AND
                                                IdProject = '$IdProjectDefault' AND
                                                TypeTransaksi = '$TypeTransaksi' AND
                                                NoTransaksi = '$IdSpkUpahHd' AND
                                                KetTaskHd = 'Silahkan Setujui atau tolak Opname mandor ini-$IdOpnameUpahHd' AND
                                                IdJabatan_Tujuan = '$IdJabatanPm' AND
                                                StatusTaskHd = 'a' 
                                        ");
            $data_q10 = mysqli_fetch_assoc($q10);
            $IdTaskHd_SubmuitToPost = $data_q10['IdTaskHd_SubmuitToPost'];

            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_task_hd
                                            SET
                                                StatusTaskHd = 'c',
                                                DoneBy = '$UserId',
                                                DoneDate = now()
                                            WHERE
                                                StatusTaskHd = 'a' AND
                                                IdProject = '$IdProjectDefault' AND
                                                TypeTransaksi = '$TypeTransaksi' AND
                                                NoTransaksi = '$IdSpkUpahHd' AND
                                                IdTaskHd = '$IdTaskHd_SubmuitToPost' AND
                                                KetTaskHd = 'Silahkan Setujui atau tolak Opname mandor ini-$IdOpnameUpahHd'
                                        ");

            //MEMBUAT TASK BARU PM ==> OD
            $q3 = mysqli_query($koneksi, "INSERT INTO
                                                tr_task_hd
                                                    (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                    VALUES
                                                    ('$MyIdDivision', '$DivTujuanOd', '$IdProjectDefault', '$TypeTransaksi', '$IdSpkUpahHd', 'Silahkan Setujui atau tolak Opname mandor ini (2)-$IdOpnameUpahHd', 'a', '$MyIdJabatan', '$IdJabatanOd', '$UserId', now())
                                            ");

            if ($q1 && $q2 && $q3) {
                mysqli_commit($koneksi);
                echo "
                    <script>window.alert ('Posting Opname berhasil.'); 
                    document.location.href='../../../../../../../media?page=c400&$b'; </script>
                ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again 1.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=c400&$b'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again 1.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=c400&$b'; </script>
                ";
        }
    } else {
        echo "
                <script>
                    window.alert('Opname gagal disimpan karena Status opname sudah berubah 1');
                    document.location.href='../../../../../../../media?page=c400&$b';
                </script>
            ";
    }
}

//UPPOST
else if (isset($_POST['UnPost_OpBaru'])) {
    if ($StatusOpnameUpahHd == 'b') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_opname_upah_hd
                                            SET
                                                StatusOpnameUpahHd = 'f',
                                                InputBy = '$UserId',
                                                InputDate = now(),
                                                TotalOpname = null,
                                                TotalPotongCn = null,
                                                SisaTagihan = null
                                            WHERE
                                                IdOpnameUpahHd = '$IdOpnameUpahHd' AND
                                                IdSpkUpahHd = '$IdSpkUpahHd' AND
                                                StatusOpnameUpahHd = 'b'
                                        ");

            $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_task_hd
                                            SET
                                                StatusTaskHd = 'c',
                                                DoneBy = '$UserId',
                                                DoneDate = now()
                                            WHERE
                                                StatusTaskHd = 'a' AND
                                                IdDiv_Tujuan = '$DivTujuanOd' AND
                                                IdProject = '$IdProjectDefault' AND
                                                TypeTransaksi = '$TypeTransaksi' AND
                                                NoTransaksi = '$IdSpkUpahHd' AND
                                                KetTaskHd = 'Silahkan Setujui atau tolak Opname mandor ini (2)-$IdOpnameUpahHd' AND
                                                IdJabatan_Tujuan = '$IdJabatanOd'
                                        ");

            if ($q2 && $q3) {
                mysqli_commit($koneksi);
                echo "
                        <script>window.alert ('Unpost berhasil.'); 
                        document.location.href='../../../../../../../media?page=c400&$b'; </script>
                    ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again 1.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=c400&$b'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again 1.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=c400&$b'; </script>
                ";
        }
    } else {
        echo "
                <script>
                    window.alert('Opname gagal disimpan karena Status opname sudah berubah 1');
                    document.location.href='../../../../../../../media?page=c400&$b';
                </script>
            ";
    }
}

//APPROVE
else if (isset($_POST['Approve_OpBaru'])) {
    if ($StatusOpnameUpahHd == 'b') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_opname_upah_hd
                                            SET
                                                StatusOpnameUpahHd = 'c',
                                                ApproveBy = '$UserId',
                                                ApproveDate = now()
                                            WHERE
                                                IdOpnameUpahHd = '$IdOpnameUpahHd' AND
                                                IdSpkUpahHd = '$IdSpkUpahHd' AND
                                                StatusOpnameUpahHd = 'b'
                                        ");


            //MENUTUTP TASK LAMA
            $q10 = mysqli_query($koneksi, "SELECT
                                                tr_task_hd.IdTaskHd AS IdTaskHd_PostToApprove
                                            FROM
                                                tr_task_hd
                                            WHERE
                                                IdDiv_Tujuan = '$DivTujuanOd' AND
                                                IdProject = '$IdProjectDefault' AND
                                                TypeTransaksi = '$TypeTransaksi' AND
                                                NoTransaksi = '$IdSpkUpahHd' AND
                                                KetTaskHd = 'Silahkan Setujui atau tolak Opname mandor ini (2)-$IdOpnameUpahHd' AND
                                                IdJabatan_Tujuan = '$IdJabatanOd' AND
                                                StatusTaskHd = 'a' 
                                        ");
            $data_q10 = mysqli_fetch_assoc($q10);
            $IdTaskHd_PostToApprove = $data_q10['IdTaskHd_PostToApprove'];

            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_task_hd
                                            SET
                                                StatusTaskHd = 'c',
                                                DoneBy = '$UserId',
                                                DoneDate = now()
                                            WHERE
                                                StatusTaskHd = 'a' AND
                                                IdProject = '$IdProjectDefault' AND
                                                TypeTransaksi = '$TypeTransaksi' AND
                                                NoTransaksi = '$IdSpkUpahHd' AND
                                                IdTaskHd = '$IdTaskHd_PostToApprove' AND
                                                KetTaskHd = 'Silahkan Setujui atau tolak Opname mandor ini (2)-$IdOpnameUpahHd'
                                        ");

            //MEMBUAT TASK BARU OD ==> FINANCE
            $IsiPerminataan =  'Mohon Bayarkan Opname No ' . strtoupper($IdOpnameUpahHd) . ' Sesuai Cop dan bukti transaksi yang ada.';
            $q3 = mysqli_query($koneksi, "INSERT INTO
                                                tr_task_hd
                                                    (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                    VALUES
                                                    ('$MyIdDivision', '$DivTujuanFin', '$IdProjectDefault', '$TypeTransaksiToFinance', '$IdSpkUpahHd', '$IsiPerminataan' , 'a', '$MyIdJabatan', '$IdJabatanAll', '$UserId', now())
                                            ");

            if ($q1 && $q2 && $q3) {
                mysqli_commit($koneksi);
                echo "
                    <script>window.alert ('Approval Opname berhasil.'); 
                    document.location.href='../../../../../../../media?page=c400&$b'; </script>
                ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again 1.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=c400&$b'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again 1.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=c400&$b'; </script>
                ";
        }
    } else {
        echo "
                <script>
                    window.alert('Opname gagal disimpan karena Status opname sudah berubah 1');
                    document.location.href='../../../../../../../media?page=c400&$b';
                </script>
            ";
    }
}
