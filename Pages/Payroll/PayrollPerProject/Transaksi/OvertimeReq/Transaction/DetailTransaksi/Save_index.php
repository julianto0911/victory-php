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

include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//dedfault
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefaultDetail_view']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefaultDetail_view']));
$TabWindow = '2';
$IdJobdescMain_Header = mysqli_real_escape_string($koneksi, trim($_POST['IdJobdescMain_view']));

//content
$LastId = mysqli_real_escape_string($koneksi, trim($_POST['LastId_view']));
$DateDetail_Form = TglMysql_Vuk(mysqli_real_escape_string($koneksi, trim($_POST['DateDetail_Form'])));
$IdMandor_Form = mysqli_real_escape_string($koneksi, trim($_POST['IdMandor_Form']));

//cek status tr_overtime_hd 
$q00 = mysqli_query($koneksi, "SELECT
                                    tr_overtime_hd.StatusOvertimeHd
                                FROM
                                    tr_overtime_hd
                                WHERE
                                    tr_overtime_hd.Id = '$LastId'
                            ");
$data_q00 = mysqli_fetch_assoc($q00);
$StatusOvertimeHd = $data_q00['StatusOvertimeHd'];


$a = ('detail_1=' . $IdProjectDefault . '&detail_2=' . $TabWindow . '&detail_3=' . $LastId);
$b = ('detail_1=' . $IdProjectDefault . '&detail_2=' . $TabWindow);


//======> SAVE
if (isset($_POST['Save_Transkasi'])) {
    if ($LastId && $DateDetail_Form != '--' && $DateDetail_Form != '0000-00-00' && $DateDetail_Form != ''  && $IdMandor_Form != 'null') {
        if ($StatusOvertimeHd == 'a') {

            mysqli_begin_transaction($koneksi);
            try {
                $q10 = mysqli_query($koneksi, "UPDATE
                                                tr_overtime_hd
                                            SET
                                                IdMandor = '$IdMandor_Form',
                                                OvertimeDate = '$DateDetail_Form',
                                                LastUpdateBy = '$UserId',
                                                LastUpdateDate = now()
                                            WHERE
                                                Id = '$LastId' AND
                                                StatusOvertimeHd = 'a'
                                            ");

                if ($q10) {
                    mysqli_commit($koneksi);
                    echo "
                    <script>window.alert ('Transaction has been saved successfully.\\n 交易已成功保存。'); 
                    document.location.href='../../../../../../../media?page=a220&$a'; </script>
                ";
                } else {
                    mysqli_rollback($koneksi);
                    echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=a220&$a'; </script>
                ";
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=a220&$a'; </script>
            ";
            }
        } else {
            echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../../media?page=a220&$a'; </script>
            ";
        }
    } else {
        echo "
            <script>window.alert ('ThPlease complete all required fields.\\n 请完整填写所有所需资料。'); 
            document.location.href='../../../../../../../media?page=a220&$a'; </script>
        ";
    }
}

//======> RESET
else if (isset($_POST['Save_Reset'])) {
    if ($StatusOvertimeHd == 'a') {
        mysqli_begin_transaction($koneksi);
        try {
            $q10 = mysqli_query($koneksi, "DELETE FROM 
                                                tr_overtime_dt
                                            WHERE
                                                IdHd = '$LastId'
                                            ");

            if ($q10) {
                mysqli_commit($koneksi);
                echo "
                    <script>window.alert ('The transaction has been successfully reset.\\n 交易已成功重置'); 
                    document.location.href='../../../../../../../media?page=a220&$a'; </script>
                ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=a220&$a'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=a220&$a'; </script>
            ";
        }
    } else {
        echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../../media?page=a220&$a'; </script>
        ";
    }
}

//======> SUBMIT
else if (isset($_POST['Save_Submit'])) {
    if ($LastId && $DateDetail_Form != '--' && $DateDetail_Form != '0000-00-00' && $DateDetail_Form != ''  && $IdMandor_Form != 'null') {
        if ($StatusOvertimeHd == 'a') {
            mysqli_begin_transaction($koneksi);
            try {
                $q10 = mysqli_query($koneksi, "UPDATE
                                                    tr_overtime_hd
                                                SET
                                                    StatusOvertimeHd = 'b',
                                                    IdMandor = '$IdMandor_Form',
                                                    OvertimeDate = '$DateDetail_Form',
                                                    LastUpdateBy = '$UserId',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    Id = '$LastId' AND
                                                    StatusOvertimeHd = 'a'
                                            ");

                if ($q10) {
                    mysqli_commit($koneksi);
                    echo "
                        <script>window.alert ('Transaction submitted successfully.\\n 交易提交成功'); 
                        document.location.href='../../../../../../../media?page=a220&$a'; </script>
                    ";
                } else {
                    mysqli_rollback($koneksi);
                    echo "
                        <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                        document.location.href='../../../../../../../media?page=a220&$a'; </script>
                    ";
                }
            } catch (Exception $e) {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=a220&$a'; </script>
                ";
            }
        } else {
            echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../../media?page=a220&$a'; </script>
            ";
        }
    } else {
        echo "
            <script>window.alert ('Please complete all required fields.\\n 请完整填写所有所需资料。'); 
            document.location.href='../../../../../../../media?page=a220&$a'; </script>
        ";
    }
}

//======> UNSUBMIT
else if (isset($_POST['Save_Unsubmit'])) {
    if ($StatusOvertimeHd == 'b') {
        mysqli_begin_transaction($koneksi);
        try {
            $q10 = mysqli_query($koneksi, "UPDATE
                                                    tr_overtime_hd
                                                SET
                                                    StatusOvertimeHd = 'a',
                                                    LastUpdateBy = '$UserId',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    Id = '$LastId' AND
                                                    StatusOvertimeHd = 'b'
                                            ");

            if ($q10) {
                mysqli_commit($koneksi);
                echo "
                        <script>window.alert ('Transaction successfully reopened.\\n 交易已成功重新开启'); 
                        document.location.href='../../../../../../../media?page=a220&$a'; </script>
                    ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                        <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                        document.location.href='../../../../../../../media?page=a220&$a'; </script>
                    ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=a220&$a'; </script>
                ";
        }
    } else {
        echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../../media?page=a220&$a'; </script>
            ";
    }
}


//======> POSTING
else if (isset($_POST['Save_Post'])) {
    if ($StatusOvertimeHd == 'b') {
        mysqli_begin_transaction($koneksi);
        try {
            $q10 = mysqli_query($koneksi, "UPDATE
                                                    tr_overtime_hd
                                                SET
                                                    StatusOvertimeHd = 'c',
                                                    PostBy = '$UserId',
                                                    PostDate = now()
                                                WHERE
                                                    Id = '$LastId' AND
                                                    StatusOvertimeHd = 'b'
                                            ");

            if ($q10) {
                mysqli_commit($koneksi);
                echo "
                        <script>window.alert ('Transaction successfully posted.\\n 交易成功过账'); 
                        document.location.href='../../../../../../../media?page=a220&$a'; </script>
                    ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                        <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                        document.location.href='../../../../../../../media?page=a220&$a'; </script>
                    ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=a220&$a'; </script>
                ";
        }
    } else {
        echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../../media?page=a220&$a'; </script>
            ";
    }
}

//======> UNPOST
else if (isset($_POST['Save_Unspost'])) {
    if ($StatusOvertimeHd == 'c') {
        mysqli_begin_transaction($koneksi);
        try {
            $q10 = mysqli_query($koneksi, "UPDATE
                                                    tr_overtime_hd
                                                SET
                                                    StatusOvertimeHd = 'b',
                                                    PostBy = null,
                                                    PostDate = null
                                                WHERE
                                                    Id = '$LastId' AND
                                                    StatusOvertimeHd = 'c'
                                            ");

            if ($q10) {
                mysqli_commit($koneksi);
                echo "
                        <script>window.alert ('Transaction successfully unposted.\\n 交易成功过账'); 
                        document.location.href='../../../../../../../media?page=a220&$a'; </script>
                    ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                        <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                        document.location.href='../../../../../../../media?page=a220&$a'; </script>
                    ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=a220&$a'; </script>
                ";
        }
    } else {
        echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../../media?page=a220&$a'; </script>
            ";
    }
}

//======> APPROVE
else if (isset($_POST['Save_Approve'])) {
    //create auto number
    $SetNoDoc = 'OTR';

    $tgl = date('y/m');
    $query = mysqli_query($koneksi, "SELECT MAX(IdOvertimeHd) as maxid FROM tr_overtime_hd WHERE IdOvertimeHd LIKE 'VUK/$SetNoDoc/$tgl/%'");
    $result = mysqli_fetch_array($query);
    $maxid = $result['maxid'];
    $no_urut = substr($maxid, -4);
    if ($no_urut == "") {
        $new_urut = 1;
    } else {
        $new_urut = $no_urut + 1;
    }
    $IdOvertimeHd = "VUK/$SetNoDoc/" . $tgl . "/" . sprintf("%04s", $new_urut);


    if ($StatusOvertimeHd == 'c') {
        mysqli_begin_transaction($koneksi);
        try {
            $q10 = mysqli_query($koneksi, "UPDATE
                                                tr_overtime_hd
                                            SET
                                                StatusOvertimeHd = 'd',
                                                ApproveBy = '$UserId',
                                                ApproveDate = now(),
                                                IdOvertimeHd = '$IdOvertimeHd'
                                            WHERE
                                                Id = '$LastId' AND
                                                StatusOvertimeHd = 'c'
                                        ");

            if ($q10) {
                mysqli_commit($koneksi);
                echo "
                        <script>window.alert ('Transaction successfully Approved.\\n 交易成功过账'); 
                        document.location.href='../../../../../../../media?page=a220&$a'; </script>
                    ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                        <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                        document.location.href='../../../../../../../media?page=a220&$a'; </script>
                    ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=a220&$a'; </script>
                ";
        }
    } else {
        echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../../media?page=a220&$a'; </script>
            ";
    }
}

//======> VOID
else if (isset($_POST['Save_Void'])) {
    if ($StatusOvertimeHd == 'd') {
        mysqli_begin_transaction($koneksi);
        try {
            $q10 = mysqli_query($koneksi, "UPDATE
                                                    tr_overtime_hd
                                                SET
                                                    StatusOvertimeHd = 'v',
                                                    LastUpdateBy = '$UserId',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    Id = '$LastId' AND
                                                    StatusOvertimeHd = 'd'
                                            ");

            if ($q10) {
                mysqli_commit($koneksi);
                echo "
                        <script>window.alert ('Transaction successfully void.\\n 交易成功过账'); 
                        document.location.href='../../../../../../../media?page=a220&$a'; </script>
                    ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                        <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                        document.location.href='../../../../../../../media?page=a220&$a'; </script>
                    ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=a220&$a'; </script>
                ";
        }
    } else {
        echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../../media?page=a220&$a'; </script>
            ";
    }
}


//======> DELETE ALL
if (isset($_POST['Save_DelAll'])) {
    if ($StatusOvertimeHd == 'a') {

        mysqli_begin_transaction($koneksi);
        try {
            $q10 = mysqli_query($koneksi, "DELETE FROM 
                                                tr_overtime_hd
                                            WHERE
                                                Id = '$LastId' AND
                                                StatusOvertimeHd = 'a'
                                            ");

            $q11 = mysqli_query($koneksi, "DELETE FROM 
                                                tr_overtime_dt
                                            WHERE
                                                IdHd = '$LastId' 
                                            ");

            if ($q10 &&  $q11) {
                mysqli_commit($koneksi);
                echo "
                    <script>window.alert ('Transaction has been Deleted successfully.\\n 交易已成功保存。'); 
                    document.location.href='../../../../../../../media?page=a200&$b'; </script>
                ";
            } else {
                mysqli_rollback($koneksi);
                echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=a220&$a'; </script>
                ";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);
            echo "
                    <script>window.alert ('Transaction failed. Please try again.\\n 交易失败。请重试'); 
                    document.location.href='../../../../../../../media?page=a220&$a'; </script>
            ";
        }
    } else {
        echo "
                <script>window.alert ('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成'); 
                document.location.href='../../../../../../../media?page=a220&$a'; </script>
            ";
    }
}
