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
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormPostPay']));
$IdPoHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_FormPostPay']));
$AsalTransaksi = 'Finance';
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormPostPay'])); //task bawaan

//konten
$TotalTagihan_Finance_FormPostPay = mysqli_real_escape_string($koneksi, trim($_POST['TotalTagihan_Finance_FormPostPay']));
$IdMaterialPayment_FormPostPay = mysqli_real_escape_string($koneksi, trim($_POST['IdMaterialPayment_FormPostPay']));

//tele
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormPostPay']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormPostPay']));

//task dari form posting
$IdTaskHd_Finance_FormPostPay = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_Finance_FormPostPay']));

//tax
$IdPpn = mysqli_real_escape_string($koneksi, trim($_POST['IdPpn_FormPostPay']));
$IdPph = mysqli_real_escape_string($koneksi, trim($_POST['IdPph_FormPostPay']));
$InvNo = mysqli_real_escape_string($koneksi, trim($_POST['InvNo_FormPostPay']));

$TypePayment_FormPostPay = mysqli_real_escape_string($koneksi, trim($_POST['TypePayment_FormPostPay']));


if ($IdProjectDefault != '' and  $IdPoHd != '' and $AsalTransaksi != '' and $IdTaskHd != '' and $TotalTagihan_Finance_FormPostPay != '' and $IdMaterialPayment_FormPostPay != '') {
    //cek apa ini mengandung pajak
    $q4 = mysqli_query($koneksi, "SELECT
                                        IdTaxHd
                                    FROM
                                        tr_tax_hd
                                    WHERE
                                        NoDoc = '$InvNo' AND
                                        NoReferensi = '$IdPoHd' AND
                                        IdTax = '$IdPpn'
                                ");
    $ada_q4 = mysqli_num_rows($q4);


    if ($ada_q4 == 0) {
        if ($TypePayment_FormPostPay == 100) {
            //from matching
            $LanjutTask = 'Oke';
        } else {
            if ($IdTaskHd == $IdTaskHd_Finance_FormPostPay) {
                $LanjutTask = 'Oke';
            } else {
                $LanjutTask = 'NotOke';
            }
        }


        if ($LanjutTask == 'Oke') {
            //cek status tr_material_payment == a
            $q1 = mysqli_query($koneksi, "SELECT
                                                StatusMaterialPay,
                                                TypePayment,
                                                TotalTagihan,
                                                KetMaterialPay
                                            FROM
                                                tr_material_payment
                                            WHERE
                                                IdPoHd = '" . $IdPoHd . "' AND
                                                IdMaterialPayment = '" . $IdMaterialPayment_FormPostPay . "'
                                            ");
            $data_q1 = mysqli_fetch_array($q1);
            $StatusMaterialPay = $data_q1['StatusMaterialPay'];
            $TypePayment = $data_q1['TypePayment'];
            $TotalTagihan = $data_q1['TotalTagihan'];
            $KetMaterialPay = $data_q1['KetMaterialPay'];

            if ($StatusMaterialPay == 'a') {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                mysqli_begin_transaction($koneksi);

                try {

                    if ($TypePayment == '4') {
                        //RETUR
                        $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_material_payment
                                            SET
                                                StatusMaterialPay = 'c',
                                                PostBy = '" . $UserId . "',
                                                PostDate = now()
                                            WHERE
                                                IdPoHd = '" . $IdPoHd . "' AND
                                                IdMaterialPayment = '" . $IdMaterialPayment_FormPostPay . "'  AND
                                                StatusMaterialPay = 'a'
                                            ");

                        $q3 = mysqli_query($koneksi, "UPDATE
                                                tr_task_hd
                                            SET
                                                StatusTaskHd = 'b',
                                                ProsesBy = null,
                                                ProsesDate = null
                                            WHERE
                                                StatusTaskHd = 'a' AND
                                                IdTaskHd  = '" . $IdTaskHd . "' AND
                                                IdProject = '" . $IdProjectDefault . "' AND
                                                NoTransaksi = '" . $IdPoHd . "'
                                        ");
                    } else {
                        $q2 = mysqli_query($koneksi, "UPDATE
                                            tr_material_payment
                                        SET
                                            StatusMaterialPay = 'b',
                                            PostBy = '" . $UserId . "',
                                            PostDate = now()
                                        WHERE
                                            IdPoHd = '" . $IdPoHd . "' AND
                                            IdMaterialPayment = '" . $IdMaterialPayment_FormPostPay . "'  AND
                                            StatusMaterialPay = 'a'
                                        ");
                        $q3 = true;
                    }

                    //journal
                    if ($TypePayment == '4') {
                        //RETUR --> create journal
                        $KdCoa_Hutang = '20001000';
                        $KdCoa_Gr = '10007999';

                        //membuat oauto number gl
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


                        //jurnal header
                        $qj1 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_hd
                                                    (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, IdTaskHd)
                                                    VALUES
                                                    ('" . $IdGlHd . "', '" . date('Y-m-d') . "', '" . $KetMaterialPay . "', 'y', 'Invoice Return $IdPoHd', 'c', '" . $UserId . "', now(), '" . $IdTaskHd . "')
                                                ");
                        //JURNAL GR PADA AP
                        $qj2 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('" . $IdGlHd . "', '" . $KdCoa_Hutang . "', '" . $IdProjectDefault . "', 'D', '" . $TotalTagihan . "', '" . $KetMaterialPay . "', 'Invoice Return', '" . $IdTaskHd . "')
                                                    ");

                        $qj3 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('" . $IdGlHd . "', '" . $KdCoa_Gr . "', '" . $IdProjectDefault . "', 'C', '" . $TotalTagihan . "', '" . $KetMaterialPay . "', 'Invoice Return', '" . $IdTaskHd . "')
                                                    ");
                    } else {
                        $qj1 = true;
                        $qj2 = true;
                        $qj3 = true;
                    }

                    if ($q2 && $q3 && $qj1 && $qj2 && $qj3) {
                        mysqli_commit($koneksi);

                        ob_start();
                        include "../View_MonitoringMaterial.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => 'Payment posted successfully <br> 付款发布成功',
                            'html' => $html
                        );
                    } else {
                        mysqli_rollback($koneksi);

                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
                        );
                    }
                } catch (Exception $e) {
                    mysqli_rollback($koneksi);
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试 ',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed because the data status has changed. <br> 交易失败，因为数据状态已更改。',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Task yang ada pilih tidak sesuai dengan task yang anda posting !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PO ini terdapat unsur pajak, hanya divisi tax yang dapat posting !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang diperlukan !',
    );
}

echo json_encode($response);
