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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdHd = mysqli_real_escape_string($koneksi, trim($_POST['IdHd_Form']));
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_Form']));
$TabWindow = 5;
$IdTaskHd = 0;

//setiing
$KdCoa_inventory = '10007000';

$q0 = mysqli_query($koneksi, "SELECT
                                    tr_persediaan_hd.StatusPersHd,
                                    tr_persediaan_hd.PersDateHd,
                                    ms_logistik_setting.KdCoaDetail AS KdCoa_Log,
                                    tr_persediaan_hd.TotalAmount
                                FROM
                                    tr_persediaan_hd
                                    JOIN ms_logistik_setting ON tr_persediaan_hd.IdLogSet = ms_logistik_setting.IdLogSet
                                WHERE
                                    tr_persediaan_hd.IdHd = '$IdHd'
                            ");


$data_q0 = mysqli_fetch_assoc($q0);
$StatusPersHd = $data_q0['StatusPersHd'];
$PersDateHd  = $data_q0['PersDateHd'];
$KdCoa_Log = $data_q0['KdCoa_Log']; //migration

//content
$Gt_all = mysqli_real_escape_string($koneksi, trim($_POST['Gt_all']));

$a = ('detail_1=' . $IdProject . '&detail_2=' . $TabWindow . '&detail_3=' . $IdHd);
$b = ('detail_1=' . $IdProject . '&detail_2=' . $TabWindow);

if (isset($_POST['Save_Submit'])) {
    if ($StatusPersHd == 'a') {
        if ($Gt_all > 0) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $q1 = mysqli_query($koneksi, "UPDATE
                                            tr_persediaan_hd
                                        SET
                                            StatusPersHd = 'b',
                                            LastUpdateBy = '$UserId',
                                            LastUpdateDate = now(),
                                            TotalAmount = '$Gt_all'
                                        WHERE
                                            StatusPersHd = 'a' AND
                                            IdHd = '$IdHd' 
                                    ");
                if ($q1) {
                    mysqli_commit($koneksi);
                    echo "
                    <script>window.alert ('Transaction has been saved successfully.\\n 交易已成功保存。'); 
                    document.location.href='../../../../../../media?page=c236&$a'; </script>
                ";
                } else {
                    mysqli_rollback($koneksi);
                    echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=c236&$a'; </script>
                ";
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=c236&$a'; </script>
                ";
            }
        } else {
            echo "
                <script>window.alert ('Cannot be submitted because the transaction has no details yet\\n无法提交，因为该交易尚无明细。'); 
                document.location.href='../../../../../../media?page=c236&$a'; </script>
            ";
        }
    } else {
        echo "
            <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
            document.location.href='../../../../../../media?page=c236&$a'; </script>
        ";
    }
}

if (isset($_POST['Save_UnSubmit'])) {
    if ($StatusPersHd == 'b') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "UPDATE
                                            tr_persediaan_hd
                                        SET
                                            StatusPersHd = 'a',
                                            LastUpdateBy = '$UserId',
                                            LastUpdateDate = now(),
                                            TotalAmount = null
                                        WHERE
                                            StatusPersHd = 'b' AND
                                            IdHd = '$IdHd' 
                                    ");
            if ($q1) {
                mysqli_commit($koneksi);
                echo "
                    <script>window.alert ('Transaction has been saved successfully.\\n 交易已成功保存。'); 
                    document.location.href='../../../../../../media?page=c236&$a'; </script>
                ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=c236&$a'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                document.location.href='../../../../../../media?page=c236&$a'; </script>
            ";
        }
    } else {
        echo "
            <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
            document.location.href='../../../../../../media?page=c236&$a'; </script>
        ";
    }
}

if (isset($_POST['Save_ClearDetail'])) {
    if ($StatusPersHd == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "DELETE FROM
                                                tr_persediaan_dt
                                            WHERE
                                                StatusPersDt = 'a' AND
                                                IdHd = '$IdHd' 
                                        ");
            if ($q1) {
                mysqli_commit($koneksi);
                echo "
                    <script>window.alert ('Transaction has been reset successfully.'); 
                    document.location.href='../../../../../../media?page=c236&$a'; </script>
                ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=c236&$a'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                document.location.href='../../../../../../media?page=c236&$a'; </script>
            ";
        }
    } else {
        echo "
            <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
            document.location.href='../../../../../../media?page=c236&$a'; </script>
        ";
    }
}

if (isset($_POST['Save_DelAll'])) {
    if ($StatusPersHd == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "DELETE FROM
                                                tr_persediaan_dt
                                            WHERE
                                                StatusPersDt = 'a' AND
                                                IdHd = '$IdHd' 
                                        ");

            $q2 = mysqli_query($koneksi, "DELETE FROM
                                                tr_persediaan_hd
                                            WHERE
                                                StatusPersHd = 'a' AND
                                                IdHd = '$IdHd' 
                                        ");
            if ($q1 && $q2) {
                mysqli_commit($koneksi);
                echo "
                    <script>window.alert ('Transaction has been deleted successfully.'); 
                    document.location.href='../../../../../../media?page=c225&$b'; </script>
                ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=c236&$a'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                document.location.href='../../../../../../media?page=c236&$a'; </script>
            ";
        }
    } else {
        echo "
            <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
            document.location.href='../../../../../../media?page=c236&$a'; </script>
        ";
    }
}

if (isset($_POST['Save_Posting'])) {
    if ($StatusPersHd == 'b') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {

            //autonumber persediaan
            $SetNoDoc = 'IPR';
            $tgl = date('y/m');
            $query = mysqli_query($koneksi, "SELECT MAX(IdPersHd) as maxid FROM  tr_persediaan_hd WHERE IdPersHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -4);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdPersHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);


            //Jourtnal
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


            //GL Header
            $q3 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_hd
                                            (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$PersDateHd', '$IdPersHd', 'y', '$KetGlHd', 'c', '$UserId', now(), '$UserId', now(), '0')
                                        ");

            //add stock card
            $Done_q2 = true;
            $q1 = mysqli_query($koneksi, "SELECT
                                                Qty,
                                                Hpp,
                                                IdBarang,
                                                MasukKeluar,
                                                IdOwner
                                            FROM
                                                tr_persediaan_dt
                                            WHERE
                                                IdHd = '$IdHd' 
                                        ");
            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $Qty = $data_q1['Qty'];
                $Hpp = $data_q1['Hpp'];
                $IdBarang = $data_q1['IdBarang'];
                $MasukKeluar = $data_q1['MasukKeluar'];
                if ($MasukKeluar == 'M') {
                    $MasukKeluar_sc = 'i';
                } else if ($MasukKeluar == 'K') {
                    $MasukKeluar_sc = 'o';
                }
                $IdOwner = $data_q1['IdOwner'];

                $SubtotalHpp = $Qty * $Hpp;


                $q2 = mysqli_query($koneksi, "INSERT INTO
                                                    rpt_stockcard
                                                    (TglRecord, IdBarang, IdProject, KeluarMasuk, Qty, Hpp, StatusFifo, DocNo, SisaQty, LastUpdateBy, lastUpdateDate, Adjustment, IdOwner)
                                                    VALUES
                                                    ('$PersDateHd', '$IdBarang', '$IdProject', '$MasukKeluar_sc', '$Qty', '$Hpp', 'y', '$IdPersHd', '$Qty', '$UserId', now(), 'n', '$IdOwner') 
                                        ");


                //GL detail
                $KetGlHd = 'Opening Balance ' . $IdBarang;
                $q5 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_dt
                                            (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$KdCoa_inventory', '$IdOwner', 'D', '$SubtotalHpp', '$IdPersHd', '$KetGlHd', 0)
                                        ");


                if (!$q2 and !$q5) {
                    $Done_q2 = false;
                    break;
                }
            }

            $q4 = mysqli_query($koneksi, "INSERT INTO
                                                tr_gl_dt
                                                (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                VALUES
                                                ('$IdGlHd', '$KdCoa_Log', '0', 'C', '$Gt_all', '$IdPersHd', '$KetGlHd', 0)
                                            ");

            $q6 = mysqli_query($koneksi, "UPDATE
                                                tr_persediaan_hd
                                            SET
                                                StatusPersHd = 'c',
                                                PostBy = '$UserId',
                                                PostDate = now(),
                                                IdPersHd = '$IdPersHd'
                                            WHERE
                                                IdHd = '$IdHd' AND
                                                StatusPersHd = 'b'
                                        ");

            if ($Done_q2 && $q3 && $q4 && $q5 && $q6) {
                mysqli_commit($koneksi);
                echo "
                    <script>window.alert ('Transaction has been posted successfully.'); 
                    document.location.href='../../../../../../media?page=c236&$a'; </script>
                ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again 2.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=c236&$a'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);

            $errorMsg = $e->getMessage(); // ambil pesan error dari exception

            echo "
                    <script>
                        window.alert('Transaction failed. Please try again.\\n错误信息: $errorMsg'); 
                        document.location.href='../../../../../../media?page=c236&$a';
                    </script>
                ";
        }
    } else {
        echo "
            <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
            document.location.href='../../../../../../media?page=c236&$a'; </script>
        ";
    }
}
