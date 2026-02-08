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

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');
include('../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//dedfault
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_view']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_view']));
$IdHd = mysqli_real_escape_string($koneksi, trim($_POST['IdHd_view']));
$AsalBack = mysqli_real_escape_string($koneksi, trim($_POST['AsalBack_view']));

$a = ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdHd . '&detail_3=' . $AsalBack);
$b = ('detail_1=' . $IdProjectDefault);

//=====> STATUS
$q00 = mysqli_query($koneksi, "SELECT
                                    StatuslPayrollAdj
                                FROM
                                    tr_payroll_adjustment
                                WHERE
                                    IdHd = '$IdHd'
                                ");
$data_q00 = mysqli_fetch_assoc($q00);
$StatuslPayrollAdj = $data_q00['StatuslPayrollAdj'];


//=====> DELETE ALL
if (isset($_POST['Save_DelAll'])) {
    if ($StatuslPayrollAdj == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "DELETE FROM
                                                tr_emp_adj_dt
                                            WHERE
                                                IdHd = '$IdHd'
                                        ");

            $q2 = mysqli_query($koneksi, "DELETE FROM
                                                tr_payroll_even_dt
                                            WHERE
                                                IdHd = '$IdHd' AND 
                                                StatusEvenDt = 'a'
                                        ");

            $q3 = mysqli_query($koneksi, "DELETE FROM
                                                tr_payroll_adjustment
                                            WHERE
                                                IdHd  = '$IdHd' AND
                                                StatuslPayrollAdj = 'a'
                                        ");
            if ($q1 && $q2 && $q3) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Transaction has been saved successfully\\n 交易已成功保存'); document.location.href='../../../../../media?page=a500&$b'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); document.location.href='../../../../../media?page=a600&$a'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); document.location.href='../../../../../media?page=a600&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); document.location.href='../../../../../media?page=a600&$a'; </script>";
    }
}

//=====> RESET
if (isset($_POST['Save_Reset'])) {
    if ($StatuslPayrollAdj == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q1 = mysqli_query($koneksi, "DELETE FROM
                                                tr_emp_adj_dt
                                            WHERE
                                                IdHd = '$IdHd'
                                        ");
            if ($q1) {
                mysqli_commit($koneksi);
                echo "<script>window.alert ('Transaction has been saved successfully\\n 交易已成功保存'); document.location.href='../../../../../media?page=a600&$a'; </script>";
            } else {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); document.location.href='../../../../../media?page=a600&$a'; </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "<script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); document.location.href='../../../../../media?page=a600&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); document.location.href='../../../../../media?page=a600&$a'; </script>";
    }
}

//=====> SUMBIT
if (isset($_POST['Save_Submit'])) {
    if ($StatuslPayrollAdj == 'a') {
        //cek dulu data di tr_emp_adj_dt harus ada
        $q4 = mysqli_query($koneksi, "SELECT
                                        IdEmpAdjDt
                                    FROM
                                        tr_emp_adj_dt
                                    WHERE
                                        tr_emp_adj_dt.IdHd = '$IdHd'
                                    ");
        $Ada_q4 = mysqli_num_rows($q4);

        if ($Ada_q4 > 0) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_payroll_adjustment
                                            SET
                                                StatuslPayrollAdj = 'b',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now()
                                            WHERE
                                                IdHd = '$IdHd' AND
                                                IdProject = '$IdProjectDefault' AND
                                                StatuslPayrollAdj = 'a'
                                        ");
                if ($q1) {
                    mysqli_commit($koneksi);
                    echo "<script>window.alert ('Transaction has been saved successfully\\n 交易已成功保存'); document.location.href='../../../../../media?page=a600&$a'; </script>";
                } else {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); document.location.href='../../../../../media?page=a600&$a'; </script>";
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); document.location.href='../../../../../media?page=a600&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('There is no data yet in the Employees affected by force majeure table\\n 受不可抗力影响员工表中尚无数据'); document.location.href='../../../../../media?page=a600&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); document.location.href='../../../../../media?page=a600&$a'; </script>";
    }
}

//=====> UNSUBMIT
if (isset($_POST['Save_Unsubmit'])) {
    if ($StatuslPayrollAdj == 'b') {
        //cek dulu data di tr_emp_adj_dt harus ada
        $q4 = mysqli_query($koneksi, "SELECT
                                        IdEmpAdjDt
                                    FROM
                                        tr_emp_adj_dt
                                    WHERE
                                        tr_emp_adj_dt.IdHd = '$IdHd'
                                    ");
        $Ada_q4 = mysqli_num_rows($q4);

        if ($Ada_q4 > 0) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_payroll_adjustment
                                            SET
                                                StatuslPayrollAdj = 'a',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now()
                                            WHERE
                                                IdHd = '$IdHd' AND
                                                IdProject = '$IdProjectDefault' AND
                                                StatuslPayrollAdj = 'b'
                                        ");
                if ($q1) {
                    mysqli_commit($koneksi);
                    echo "<script>window.alert ('Transaction has been saved successfully\\n 交易已成功保存'); document.location.href='../../../../../media?page=a600&$a'; </script>";
                } else {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); document.location.href='../../../../../media?page=a600&$a'; </script>";
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); document.location.href='../../../../../media?page=a600&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('There is no data yet in the Employees affected by force majeure table\\n 受不可抗力影响员工表中尚无数据'); document.location.href='../../../../../media?page=a600&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); document.location.href='../../../../../media?page=a600&$a'; </script>";
    }
}

//=====> PM POSTING
if (isset($_POST['Save_Post'])) {
    if ($StatuslPayrollAdj == 'b') {
        $q4 = mysqli_query($koneksi, "SELECT
                                        IdEmpAdjDt
                                    FROM
                                        tr_emp_adj_dt
                                    WHERE
                                        tr_emp_adj_dt.IdHd = '$IdHd'
                                    ");
        $Ada_q4 = mysqli_num_rows($q4);

        if ($Ada_q4 > 0) {
            //create auto number
            $SetNoDoc = 'PAD';

            $tgl = date('y/m');
            $query = mysqli_query($koneksi, "SELECT MAX(IdPayrollAdj) as maxid FROM  tr_payroll_adjustment WHERE IdPayrollAdj LIKE 'VUK/$SetNoDoc/$tgl/%'");
            $result = mysqli_fetch_array($query);
            $maxid = $result['maxid'];
            $no_urut = substr($maxid, -4);
            if ($no_urut == "") {
                $new_urut = 1;
            } else {
                $new_urut = $no_urut + 1;
            }
            $IdPayrollAdj = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);



            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_payroll_adjustment
                                            SET
                                                StatuslPayrollAdj = 'c',
                                                PostBy = '$UserId',
                                                PostDate = now(),
                                                IdPayrollAdj = '$IdPayrollAdj'
                                            WHERE
                                                IdHd = '$IdHd' AND
                                                IdProject = '$IdProjectDefault' AND
                                                StatuslPayrollAdj = 'b'
                                        ");
                if ($q1) {
                    mysqli_commit($koneksi);
                    echo "<script>window.alert ('Transaction has been saved successfully\\n 交易已成功保存'); document.location.href='../../../../../media?page=a600&$a'; </script>";
                } else {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); document.location.href='../../../../../media?page=a600&$a'; </script>";
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); document.location.href='../../../../../media?page=a600&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('There is no data yet in the Employees affected by force majeure table\\n 受不可抗力影响员工表中尚无数据'); document.location.href='../../../../../media?page=a600&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); document.location.href='../../../../../media?page=a600&$a'; </script>";
    }
}

//=====> VOID
if (isset($_POST['Save_Void'])) {
    if ($StatuslPayrollAdj == 'c') {
        $q4 = mysqli_query($koneksi, "SELECT
                                        IdEmpAdjDt
                                    FROM
                                        tr_emp_adj_dt
                                    WHERE
                                        tr_emp_adj_dt.IdHd = '$IdHd'
                                    ");
        $Ada_q4 = mysqli_num_rows($q4);

        if ($Ada_q4 > 0) {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            mysqli_begin_transaction($koneksi);

            try {
                $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_payroll_adjustment
                                            SET
                                                StatuslPayrollAdj = 'v',
                                                PostBy = '$UserId',
                                                PostDate = now()
                                            WHERE
                                                IdHd = '$IdHd' AND
                                                IdProject = '$IdProjectDefault' AND
                                                StatuslPayrollAdj = 'c'
                                        ");
                if ($q1) {
                    mysqli_commit($koneksi);
                    echo "<script>window.alert ('Transaction has been saved successfully\\n 交易已成功保存'); document.location.href='../../../../../media?page=a600&$a'; </script>";
                } else {
                    mysqli_rollback($koneksi);
                    echo "<script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); document.location.href='../../../../../media?page=a600&$a'; </script>";
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "<script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); document.location.href='../../../../../media?page=a600&$a'; </script>";
            }
        } else {
            echo "<script>window.alert ('There is no data yet in the Employees affected by force majeure table\\n 受不可抗力影响员工表中尚无数据'); document.location.href='../../../../../media?page=a600&$a'; </script>";
        }
    } else {
        echo "<script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); document.location.href='../../../../../media?page=a600&$a'; </script>";
    }
}



/*
echo "<script>window.alert ('Transaction has been saved successfully.\\n 交易已成功保存。'); document.location.href='../../../../../media?page=a600&$a'; </script>";

echo 'IdProjectDefault = ' . $IdProjectDefault . '<br>';
echo 'NmProject = ' . $NmProject . '<br>';
echo 'IdHd = ' . $IdHd . '<br>';
*/
