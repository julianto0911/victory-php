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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/DatePendek.php');
include('../../../../../../Function/DateTigaDigit.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/TglMysql_Vuk.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefaultDetail_view']));
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindow_view']));
$LastIdShift = mysqli_real_escape_string($koneksi, trim($_POST['LastId_view']));

//contern
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefaultDetail_view']));
$IdSlot = mysqli_real_escape_string($koneksi, trim($_POST['IdSlot_Form']));
$StartDate = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['StartDate_Form'])));
$Ket = mysqli_real_escape_string($koneksi, trim($_POST['Ket_Form']));


$a = ('detail_1=' . $IdProjectDefault . '&detail_2=' . $TabWindow . '&detail_3=' . $LastIdShift);
$b = ('detail_1=' . $IdProjectDefault . '&detail_2=' . $TabWindow);


//======> SAVE
if (isset($_POST['Save_Transkasi'])) {
    //cek status tr_shiftassign_hd == a
    $q00 = mysqli_query($koneksi, "SELECT
                                        StatusShiftAssign
                                    FROM
                                        tr_shiftassign_hd
                                    WHERE
                                        IdShiftAssign = '$LastIdShift'
                                    ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusShiftAssign = $data_q00['StatusShiftAssign'];

    if ($StatusShiftAssign == 'a') {
        mysqli_begin_transaction($koneksi);
        try {
            $q10 = mysqli_query($koneksi, "UPDATE
                                                tr_shiftassign_hd
                                            SET
                                                IdSlot = '$IdSlot',
                                                StartDate = '$StartDate',
                                                LastUpdateBy ='$UserId',
                                                LastUpdateDate = now(),
                                                KetShiftAssign = '$Ket'
                                            WHERE
                                                IdShiftAssign  = '$LastIdShift'
                                        ");
            if ($q10) {
                mysqli_commit($koneksi);
                echo "
                    <script>window.alert ('Transaction has been saved successfully.\\n 交易已成功保存。'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                    ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again1.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                ";
        }
    } else {
        echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../media?page=a430&$a'; </script>
            ";
    }
}

//======> RESET
else if (isset($_POST['Save_Reset'])) {
    //cek status tr_shiftassign_hd == a
    $q00 = mysqli_query($koneksi, "SELECT
                                        StatusShiftAssign
                                    FROM
                                        tr_shiftassign_hd
                                    WHERE
                                        IdShiftAssign = '$LastIdShift'
                                    ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusShiftAssign = $data_q00['StatusShiftAssign'];

    if ($StatusShiftAssign == 'a') {

        mysqli_begin_transaction($koneksi);
        try {
            //DELETE tr_shiftassign_dt
            $q10 = mysqli_query($koneksi, "DELETE FROM
                                            tr_shiftassign_dt
                                        WHERE
                                            IdShiftAssign = '$LastIdShift'
                                    ");
            if ($q10) {
                mysqli_commit($koneksi);
                echo "
                    <script>window.alert ('Transaction has been saved successfully.\\n 交易已成功保存。'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                    ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again1.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=a430&$a'; </script>
                ";
        }
    } else {
        echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../media?page=a430&$a'; </script>
            ";
    }
}

//======> DELETE
else if (isset($_POST['Save_DelAll'])) {
    //cek status tr_shiftassign_hd == a
    $q00 = mysqli_query($koneksi, "SELECT
                                        StatusShiftAssign
                                    FROM
                                        tr_shiftassign_hd
                                    WHERE
                                        IdShiftAssign = '$LastIdShift'
                                    ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusShiftAssign = $data_q00['StatusShiftAssign'];

    if ($StatusShiftAssign == 'a') {
        mysqli_begin_transaction($koneksi);
        try {
            $q10 = mysqli_query($koneksi, "DELETE FROM
                                                tr_shiftassign_dt
                                            WHERE
                                                IdShiftAssign = '$LastIdShift'
                                        ");

            $q11 = mysqli_query($koneksi, "DELETE FROM
                                                tr_shiftassign_hd
                                            WHERE
                                                IdShiftAssign  = '$LastIdShift' and
                                                StatusShiftAssign = 'a'
                                        ");

            if ($q10 && $q11) {
                mysqli_commit($koneksi);
                echo "
                    <script>window.alert ('Transaction has been deleted successfully.\\n 交易已成功保存。'); 
                    document.location.href='../../../../../../media?page=a400&$b'; </script>
                    ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                ";
        }
    } else {
        echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../media?page=a430&$a'; </script>
            ";
    }
}

//======> SUBMIT
else if (isset($_POST['Save_Submit'])) {
    //tr_shiftassign_hd   a --> b
    $q00 = mysqli_query($koneksi, "SELECT
                                        StatusShiftAssign
                                    FROM
                                        tr_shiftassign_hd
                                    WHERE
                                        IdShiftAssign = '$LastIdShift'
                                    ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusShiftAssign = $data_q00['StatusShiftAssign'];

    if ($StatusShiftAssign == 'a') {
        mysqli_begin_transaction($koneksi);
        try {
            $q10 = mysqli_query($koneksi, "UPDATE
                                                tr_shiftassign_hd
                                            SET
                                                StatusShiftAssign = 'b',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now()
                                            WHERE
                                                IdShiftAssign  = '$LastIdShift' AND
                                                StatusShiftAssign = 'a'
                                        ");
            if ($q10) {
                mysqli_commit($koneksi);
                echo "
                        <script>window.alert ('Transaction submitted successfully.\\n 交易提交成功'); 
                        document.location.href='../../../../../../media?page=a430&$a'; </script>
                    ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                ";
        }
    } else {
        echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../media?page=a430&$a'; </script>
            ";
    }
}

//======> UNSUBMIT
else if (isset($_POST['Save_Unsubmit'])) {
    $q00 = mysqli_query($koneksi, "SELECT
                                        StatusShiftAssign
                                    FROM
                                        tr_shiftassign_hd
                                    WHERE
                                        IdShiftAssign = '$LastIdShift'
                                    ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusShiftAssign = $data_q00['StatusShiftAssign'];

    if ($StatusShiftAssign == 'b') {
        mysqli_begin_transaction($koneksi);
        try {
            $q10 = mysqli_query($koneksi, "UPDATE
                                                tr_shiftassign_hd
                                            SET
                                                StatusShiftAssign = 'a',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now()
                                            WHERE
                                                IdShiftAssign  = '$LastIdShift' AND
                                                StatusShiftAssign = 'b'
                                        ");
            if ($q10) {
                mysqli_commit($koneksi);
                echo "
                        <script>window.alert ('Transaction successfully reopened.\\n 交易已成功重新开启'); 
                        document.location.href='../../../../../../media?page=a430&$a'; </script>
                    ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                ";
        }
    } else {
        echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../media?page=a430&$a'; </script>
            ";
    }
}

//======> APPROVE PM LAPANGAN
else if (isset($_POST['Save_Approve'])) {
    $q00 = mysqli_query($koneksi, "SELECT
                                        StatusShiftAssign
                                    FROM
                                        tr_shiftassign_hd
                                    WHERE
                                        IdShiftAssign = '$LastIdShift'
                                    ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusShiftAssign = $data_q00['StatusShiftAssign'];

    if ($StatusShiftAssign == 'b') {
        $SetNoDoc = 'PSA';

        $tgl = date('y/m');
        $query = mysqli_query($koneksi, "SELECT MAX(IdShiftAssignHd) as maxid FROM tr_shiftassign_hd WHERE IdShiftAssignHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
        $result = mysqli_fetch_array($query);
        $maxid = $result['maxid'];
        $no_urut = substr($maxid, -4);
        if ($no_urut == "") {
            $new_urut = 1;
        } else {
            $new_urut = $no_urut + 1;
        }
        $IdShiftAssignHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);

        mysqli_begin_transaction($koneksi);
        try {
            $q10 = mysqli_query($koneksi, "UPDATE
                                                tr_shiftassign_hd
                                            SET
                                                StatusShiftAssign = 'c',
                                                ApproveBy = '$UserId',
                                                ApproveDate = now(),
                                                IdShiftAssignHd = '$IdShiftAssignHd'
                                            WHERE
                                                IdShiftAssign  = '$LastIdShift' AND
                                                StatusShiftAssign = 'b'
                                        ");
            if ($q10) {
                mysqli_commit($koneksi);
                echo "
                        <script>window.alert ('Transaction successfully Approved.\\n 交易成功过账'); 
                        document.location.href='../../../../../../media?page=a430&$a'; </script>
                    ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                ";
        }
    } else {
        echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../media?page=a430&$a'; </script>
            ";
    }
}

//======> VOID
else if (isset($_POST['Save_Void'])) {
    $q00 = mysqli_query($koneksi, "SELECT
                                        StatusShiftAssign
                                    FROM
                                        tr_shiftassign_hd
                                    WHERE
                                        IdShiftAssign = '$LastIdShift'
                                    ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusShiftAssign = $data_q00['StatusShiftAssign'];

    if ($StatusShiftAssign == 'c') {
        mysqli_begin_transaction($koneksi);
        try {
            $q10 = mysqli_query($koneksi, "UPDATE
                                                tr_shiftassign_hd
                                            SET
                                                StatusShiftAssign = 'v',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now()
                                            WHERE
                                                IdShiftAssign  = '$LastIdShift' AND
                                                StatusShiftAssign = 'c'
                                        ");
            if ($q10) {
                mysqli_commit($koneksi);
                echo "
                        <script>window.alert ('Transaction successfully void.\\n 交易成功过账'); 
                        document.location.href='../../../../../../media?page=a430&$a'; </script>
                    ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                ";
        }
    } else {
        echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../media?page=a430&$a'; </script>
            ";
    }
}

//======> MARK AS COMPLETE
else if (isset($_POST['Save_Done'])) {
    $q00 = mysqli_query($koneksi, "SELECT
                                        StatusShiftAssign
                                    FROM
                                        tr_shiftassign_hd
                                    WHERE
                                        IdShiftAssign = '$LastIdShift'
                                    ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusShiftAssign = $data_q00['StatusShiftAssign'];

    if ($StatusShiftAssign == 'c') {
        mysqli_begin_transaction($koneksi);
        try {
            $q10 = mysqli_query($koneksi, "UPDATE
                                                tr_shiftassign_hd
                                            SET
                                                StatusShiftAssign = 'd',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now(),
                                                DoneBy = '$UserId',
                                                DoneDate = now()
                                            WHERE
                                                IdShiftAssign  = '$LastIdShift' AND
                                                StatusShiftAssign = 'c'
                                        ");
            if ($q10) {
                mysqli_commit($koneksi);
                echo "
                        <script>window.alert ('The shift has been successfully completed.\\n 此班次已成功完成'); 
                        document.location.href='../../../../../../media?page=a430&$a'; </script>
                    ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../media?page=a430&$a'; </script>
                ";
        }
    } else {
        echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../media?page=a430&$a'; </script>
            ";
    }
}
