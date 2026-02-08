<?php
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
$MyIdJabatan  = $IdUserLevel;

$StaffAccess = $_SESSION['StaffAccess'];
$ManagerAccess = $_SESSION['ManagerAccess'];
$DirectorAccess = $_SESSION['DirectorAccess'];

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormDelPay']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormDelPay']));
$AsalTransaksi = 'Finance';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormDelPay']));

//konten
$IdMaterialPayment_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['IdMaterialPayment_FormDelPay']));
$TotalTagihan_FormDelPay = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_FormDelPay']));

$IdSupplier = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSupplier']));
$TypePayment = mysqli_real_escape_string($koneksi, trim($_POST['a_TypePayment']));
$InvDate = mysqli_real_escape_string($koneksi, trim($_POST['a_InvDate']));
$InvNo = mysqli_real_escape_string($koneksi, trim($_POST['a_InvNo']));

/*
echo 'IdProjectDefault = ' . $IdProjectDefault . '<br>';
echo 'IdPoHd = ' . $IdPoHd . '<br>';
echo 'AsalTransaksi = ' . $AsalTransaksi . '<br>';
echo 'IdTaskHd = ' . $IdTaskHd . '<br>';

echo 'IdMaterialPayment_FormDelPay = ' . $IdMaterialPayment_FormDelPay . '<br>';
echo 'TotalTagihan_FormDelPay = ' . $TotalTagihan_FormDelPay . '<br>';

echo 'IdSupplier = ' . $IdSupplier . '<br>';
echo 'TypePayment = ' . $TypePayment . '<br>';
echo 'InvDate = ' . $InvDate . '<br>';
echo 'InvNo = ' . $InvNo . '<br>';
*/


if ($IdProjectDefault != '' and $IdPoHd != '' and $AsalTransaksi != '' and $IdTaskHd != '' and $IdMaterialPayment_FormDelPay != '' and $TotalTagihan_FormDelPay != '') {
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusMaterialPay
                                    FROM
                                        tr_material_payment
                                    WHERE
                                        IdMaterialPayment  = '" . $IdMaterialPayment_FormDelPay . "' and
                                        IdPoHd = '" . $IdPoHd . "'
                                    ");

    $data_q1 = mysqli_fetch_array($q1);
    $StatusMaterialPay = $data_q1['StatusMaterialPay'];

    if ($StatusMaterialPay == 'a') {
        $q2 = mysqli_query($koneksi, "DELETE FROM
                                            tr_material_payment
                                        WHERE
                                            IdMaterialPayment = '" . $IdMaterialPayment_FormDelPay . "' and
                                            IdPoHd = '" . $IdPoHd . "' AND
                                            StatusMaterialPay = 'a'
                                        ");
        if ($q2) {
            //update task
            $q3 = mysqli_query($koneksi, "UPDATE
                                            tr_task_hd
                                            SET
                                            StatusTaskHd = 'a',
                                            ProsesBy = null,
                                            ProsesDate = null
                                            WHERE
                                            StatusTaskHd = 'b' AND
                                            IdTaskHd  = '" . $IdTaskHd . "' AND
                                            IdProject = '" . $IdProjectDefault . "' AND
                                            NoTransaksi = '" . $IdPoHd . "'
                                        ");
            if ($q3) {
                //=====> TAX
                $q5 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_tax_hd
                                                        WHERE
                                                            NoDoc = '$InvNo' AND
                                                            NoReferensi = '$IdPoHd'
                                                    ");

                if ($q5) {
                    //=====> FROM DP
                    if ($TypePayment == 2) {
                        $q4 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_finance_invtagihan
                                                            WHERE
                                                                IdTransaksi = '$IdPoHd' AND
                                                                IdTaskHd  = '$IdTaskHd' AND
                                                                IdSupplier  = '$IdSupplier' AND
                                                                StatusFinInvTag = 'a'
                                                            ");
                        $q102 = true;
                    }



                    //===> FROM MATCHING
                    else if ($TypePayment == 100) {
                        $q4 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_finance_invtagihan
                                                            WHERE
                                                                IdTransaksi = '$IdPoHd' AND
                                                                IdTaskHd  = '$IdTaskHd' AND
                                                                IdSupplier  = '$IdSupplier' AND
                                                                StatusFinInvTag = 'y'
                                                            ");

                        $q102 = mysqli_query($koneksi, "UPDATE
                                                            tr_gr_hd
                                                        SET
                                                            StatusGrHd = 'b',
                                                            IdPayment = null
                                                        WHERE
                                                            IdPayment = '$IdMaterialPayment_FormDelPay' AND
                                                            StatusGrHd = 'c' 
                                                        ");
                    }

                    //===> FROM SINLE PAYMENT
                    else if ($TypePayment == 1) {
                        $q4 = mysqli_query($koneksi, "DELETE FROM
                                                                tr_finance_invtagihan
                                                            WHERE
                                                                IdTransaksi = '$IdPoHd' AND
                                                                IdTaskHd  = '$IdTaskHd' AND
                                                                IdSupplier  = '$IdSupplier' AND
                                                                StatusFinInvTag = 'a'
                                                            ");

                        $q102 = mysqli_query($koneksi, "UPDATE
                                                            tr_gr_hd
                                                        SET
                                                            StatusGrHd = 'b',
                                                            IdPayment = null
                                                        WHERE
                                                            IdPayment = '$IdMaterialPayment_FormDelPay' AND
                                                            StatusGrHd = 'c' 
                                                        ");
                    }

                    if ($q4 and $q102) {
                        //del tr_dpoffset
                        $q103 = mysqli_query($koneksi, "DELETE FROM
                                                            tr_dpoffset
                                                        WHERE
                                                            IdTransaksi = '$IdPoHd' AND
                                                            IdPayment = '$IdMaterialPayment_FormDelPay' AND
                                                            StatusDpOffset = 'a'
                                                    ");


                        ob_start();
                        include "../View_MonitoringMaterial.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => 'Payment deleted successfully <br> 付款删除成功',
                            'html' => $html
                        );
                    } else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal dihapus, silahkan ulangi kembali 1!',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal dihapus, silahkan ulangi kembali 2!',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal dihapus, silahkan ulangi kembali 3!',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal dihapus, silahkan ulangi kembali 4!',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Payment gagal dihapus karena status sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
