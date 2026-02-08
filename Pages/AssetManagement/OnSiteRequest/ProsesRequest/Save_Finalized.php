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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/NotifTelegramVuk.php');

//defauilt
$TabWindow = mysqli_real_escape_string($koneksi, trim($_POST['TabWindow_Final']));
$IdOnsiteReq = mysqli_real_escape_string($koneksi, trim($_POST['IdOnsiteReq_Final']));
$IdSolusi = mysqli_real_escape_string($koneksi, trim($_POST['IdSolusi_Final']));

//content
$IdAssetProject = mysqli_real_escape_string($koneksi, trim($_POST['IdAssetProject_Final']));

$a = ('detail_1=' . $IdOnsiteReq . '&detail_2=' . $TabWindow);
$IdPoReqDtCari = "(Onsite/$IdOnsiteReq)";


//reject
if (isset($_POST['Save_reject'])) {
    //cek statuus tr_onsitereq_hd
    $q00 = mysqli_query($koneksi, "SELECT
                                        StatusOnsiteReq
                                    FROM
                                        tr_onsitereq_hd
                                    WHERE
                                        IdOnsiteReq = '$IdOnsiteReq'
                                ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusOnsiteReq = $data_q00['StatusOnsiteReq'];

    if ($StatusOnsiteReq == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            //tr_onsitereq_hd a --> b
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_onsitereq_hd
                                            SET
                                                StatusOnsiteReq = 'v',
                                                ProsesBy = '$UserId',
                                                ProsesDate = now()
                                            WHERE
                                                StatusOnsiteReq = 'a' AND
                                                IdOnsiteReq  = '$IdOnsiteReq'
                                        ");
            $q3 = mysqli_query($koneksi, "INSERT INTO
                                                tr_history_asset
                                                (IdAssetProject, DescHistory)
                                                VALUES
                                                ('$IdAssetProject','$IdPoReqDtCari')
                                        ");

            if ($q2 && $q3) {
                mysqli_commit($koneksi);

                echo "<script>
                            window.alert('Transaction has been successfully rejected\\n交易已成功被拒绝');
                            document.location.href='../../../../media?page=h102&$a';
                        </script>";
            } else {
                mysqli_rollback($koneksi);

                echo "<script>
                        window.alert('Transaction failed. Please try again 2 \\n交易失败。请重试');
                        document.location.href='../../../../media?page=h102&$a';
                    </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);

            echo "<script>
                window.alert('Transaction failed. Please try again 1 \\n交易失败。请重试');
                document.location.href='../../../../media?page=h102&$a';
            </script>";
        }
    } else {
        echo "<script>
                window.alert('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成');
                document.location.href='../../../../media?page=h102&$a';
            </script>";
    }
}


//finalize
if (isset($_POST['Save_finalize'])) {
    //cek statuus tr_onsitereq_hd
    $q00 = mysqli_query($koneksi, "SELECT
                                        StatusOnsiteReq
                                    FROM
                                        tr_onsitereq_hd
                                    WHERE
                                        IdOnsiteReq = '$IdOnsiteReq'
                                ");
    $data_q00 = mysqli_fetch_assoc($q00);
    $StatusOnsiteReq = $data_q00['StatusOnsiteReq'];

    if ($StatusOnsiteReq == 'a') {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            //MATERIAL DO 2000 tr_po_request_dt h --> b
            if ($IdSolusi == '2000') {
                $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_po_request_dt
                                            SET
                                                StatusPoReq = 'b',
                                                ApprovedBy = '$UserId',
                                                ApproveDate = now()
                                            WHERE
                                                StatusPoReq = 'h' AND
                                                KetPoReq LIKE '" . $IdPoReqDtCari . "%' 
                                            ");
            }

            //dp alat 5000 tr_alat_req_dt a --> b
            else if ($IdSolusi == '5000') {
                $q1 = mysqli_query($koneksi, "UPDATE
                                                tr_alat_req_dt
                                            SET
                                                StatusAlatReqDt = 'b',
                                                ApproveBy = '$UserId',
                                                ApproveDate = now()
                                            WHERE
                                                StatusAlatReqDt = 'a' AND
                                                KetAlatReqDt LIKE '" . $IdPoReqDtCari . "%' 
                                            ");
            }

            //2000 transger
            else if ($IdSolusi == '200T') {
                $q1 = true;
            }


            //tr_onsitereq_hd a --> b
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_onsitereq_hd
                                            SET
                                                StatusOnsiteReq = 'b',
                                                ProsesBy = '$UserId',
                                                ProsesDate = now()
                                            WHERE
                                                StatusOnsiteReq = 'a' AND
                                                IdOnsiteReq  = '$IdOnsiteReq'
                                        ");

            //hoistocr
            $q3 = mysqli_query($koneksi, "INSERT INTO
                                                tr_history_asset
                                                (IdAssetProject, DescHistory)
                                                VALUES
                                                ('$IdAssetProject','$IdPoReqDtCari')
                                        ");

            if ($q1 && $q2 && $q3) {
                mysqli_commit($koneksi);

                echo "<script>
                        window.alert('The transaction was successfully finalized\\n交易已成功最终确认');
                        document.location.href='../../../../media?page=h102&$a';
                    </script>";
            } else {
                mysqli_rollback($koneksi);

                echo "<script>
                        window.alert('Transaction failed. Please try again\\n交易失败。请重试');
                        document.location.href='../../../../media?page=h102&$a';
                    </script>";
            }
        } catch (Exception $e) {
            mysqli_rollback($koneksi);

            echo "<script>
                window.alert('Transaction failed. Please try again\\n交易失败。请重试');
                document.location.href='../../../../media?page=h102&$a';
            </script>";
        }
    } else {
        echo "<script>
                window.alert('The transaction could not be completed as the request status has been updated\\n由于请求状态已发生变更，交易无法完成');
                document.location.href='../../../../media?page=h102&$a';
            </script>";
    }
}
