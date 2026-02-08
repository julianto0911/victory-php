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

include('../../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../../Library/inc.session.php');
include('../../../../../../../../Function/DateToIndo.php');
include('../../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../../Function/DatePendek.php');
include('../../../../../../../../Function/NotifTelegramVuk.php');
include('../../../../../../../../Function/DateTigaDigit.php');
include('../../../../../../../../Function/MixFuncAll.php');

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$IdSpkSewaHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpkSewaHd']));
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['a_AsalTransaksi']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHd']));

//content
$IdAlatReturHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAlatReturHd']));
$IdAlatReturPayment = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAlatReturPayment']));
$InvReturNo = mysqli_real_escape_string($koneksi, trim($_POST['a_InvReturNo']));
$IdSpkAlatbeliHd = $IdSpkSewaHd;


if ($IdAlatReturHd) {
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_alat_retur_hd.StatusAlatReturHd,
                                        tr_alatretur_payment.Solusi,
                                        tr_alatretur_payment.TotalDpp
                                    FROM
                                        tr_alat_retur_hd
                                        JOIN tr_alatretur_payment ON tr_alat_retur_hd.IdAlatReturHd = tr_alatretur_payment.IdSpkReturHd
                                    WHERE
                                        tr_alat_retur_hd.IdAlatReturHd = '$IdAlatReturHd' AND
                                        tr_alatretur_payment.StatusAlatReturPayment != 'v'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusAlatReturHd = $data_q1['StatusAlatReturHd'];
    $Solusi = $data_q1['Solusi'];
    $TotalDpp =   0 - $data_q1['TotalDpp'];

    //echo 'StatusAlatReturHd = ' . $StatusAlatReturHd . '<br>';
    //echo 'Solusi = ' . $Solusi . '<br>';

    if ($StatusAlatReturHd == 'c') {
        //JURNAL NUMBER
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

        //ambil jurnal lama
        $q2 = mysqli_query($koneksi, "SELECT
                                            tr_gl_hd.TglGlHd AS TglGlHd_Awal,
                                            tr_gl_hd.IdGlHd AS IdGlHd_Awal
                                        FROM
                                            tr_gl_hd
                                        WHERE
                                            NoRef = '$IdAlatReturHd' AND
                                            StatusGlHd = 'c' AND
                                            KetGlHd = 'PO Return $IdSpkAlatbeliHd'
                                        ORDER BY tr_gl_hd.IdGlHd desc
                                        LIMIT 1
                                    ");

        $data_q2 = mysqli_fetch_assoc($q2);
        $TglGlHd_Awal = $data_q2['TglGlHd_Awal'];
        $IdGlHd_Awal = $data_q2['IdGlHd_Awal'];

        //echo 'TglGlHd_Awal = ' . $TglGlHd_Awal . '<br>';
        //echo 'IdGlHd_Awal = ' . $IdGlHd_Awal . '<br>';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            //====> JOURNAL HEADER
            $q3 = mysqli_query($koneksi, "INSERT INTO
                                            tr_gl_hd
                                            (IdGlHd, TglGlHd, NoRef, AutoJurnal, KetGlHd, StatusGlHd, LastUpdateBy, LastUpdateDate, PostBy, PostDate, IdTaskHd)
                                            VALUES
                                            ('$IdGlHd', '$TglGlHd_Awal', '$IdAlatReturHd', 'y', '   Void PO Return $IdSpkAlatbeliHd', 'c', '$UserId', now(), '$UserId', now(), 0)
                                        ");

            //====> JOURNAL DETAIL
            $Berhasil_q5 = true;
            $q4 = mysqli_query($koneksi, "SELECT
                                                tr_gl_dt.KdCoaDetail AS KdCoaDetail_Asal,
                                                tr_gl_dt.IdProject AS IdProject_Asal,
                                                tr_gl_dt.Posisi AS Posisi_Asal,
                                                tr_gl_dt.NilaiDt AS NilaiDt_Asal,
                                                tr_gl_dt.IdTaskHd AS IdTaskHd_Asal
                                            FROM
                                                tr_gl_dt
                                            WHERE
                                                tr_gl_dt.IdGlHd = '$IdGlHd_Awal' AND
                                                tr_gl_dt.NoRefDt = '$IdAlatReturHd'
                                        ");
            while ($data_q4 = mysqli_fetch_assoc($q4)) {
                $KdCoaDetail_Asal = $data_q4['KdCoaDetail_Asal'];
                $IdProject_Asal = $data_q4['IdProject_Asal'];
                $Posisi_Asal = $data_q4['Posisi_Asal'];
                $NilaiDt_Asal = $data_q4['NilaiDt_Asal'];
                $IdTaskHd_Asal = $data_q4['IdTaskHd_Asal'];

                if ($Posisi_Asal == 'D') {
                    $Posisi_Akhir = 'C';
                } else {
                    $Posisi_Akhir = 'D';
                }


                $q5 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_gl_dt
                                                    (IdGlHd, KdCoaDetail, IdProject, Posisi, NilaiDt, NoRefDt, KetGlDt, IdTaskHd)
                                                    VALUES
                                                    ('$IdGlHd', '$KdCoaDetail_Asal', '$IdProject_Asal', '$Posisi_Akhir', '$NilaiDt_Asal', '$IdAlatReturHd', 'Void PO Return $IdSpkAlatbeliHd', '$IdTaskHd_Asal')
                                            ");
                if (!$q5) {
                    $Berhasil_q5 = false;
                    break;
                }
            }


            //====> INFLOW/OUTFLOW
            if ($Solusi == 'Refund') {
                $q6 = mysqli_query($koneksi, "UPDATE
                                                    tr_invoice_inflow
                                                SET
                                                    StatusInvInf = 'v'
                                                WHERE
                                                    StatusInvInf = 'a' AND
                                                    NoTransaksi = '$IdSpkAlatbeliHd' AND
                                                    TypeTransaksi = 'SPR'
                                            ");
            } else if ($Solusi == 'Potong') {
                $q6 = mysqli_query($koneksi, "UPDATE
                                                    tr_finance_invtagihan
                                                SET
                                                    StatusFinInvTag = 'v'
                                                WHERE
                                                    StatusFinInvTag = 'b' AND
                                                    IdTransaksi = '$IdSpkAlatbeliHd' AND
                                                    TypeTransaksiFinInvTag = 'MPR' AND
                                                    IdProject = '$IdProjectDefault' AND
                                                    InvNo = '$InvReturNo'
                                            ");
            }

            //====> TAX
            $q7 = mysqli_query($koneksi, "UPDATE
                                                tr_tax_hd
                                            SET
                                                StatusTaxHd = 'v'
                                            WHERE
                                                StatusTaxHd = 'a' AND
                                                KeluarMasuk = 'i' AND
                                                NoDoc = '$InvReturNo' AND
                                                NoReferensi = '$IdSpkAlatbeliHd' AND
                                                Dpp = $TotalDpp 
                                        ");

            //=====> ALAT PAYMENR RETUR
            $q8 = mysqli_query($koneksi, "UPDATE
                                                tr_alatretur_payment
                                            SET
                                                StatusAlatReturPayment = 'v'
                                            WHERE
                                                StatusAlatReturPayment = 'c' AND
                                                IdSpkHd = '$IdSpkAlatbeliHd' AND
                                                IdSpkReturHd = '$IdAlatReturHd' AND
                                                InvReturNo = '$InvReturNo' AND
                                                Solusi = '$Solusi'
                                        ");

            //=====> tr_alat_retur_hd
            $q9 = mysqli_query($koneksi, "UPDATE
                                                tr_alat_retur_hd
                                            SET
                                                StatusAlatReturHd = 'b'
                                            WHERE
                                                StatusAlatReturHd = 'c' AND
                                                IdAlatReturHd = '$IdAlatReturHd' AND
                                                IdProject = '$IdProjectDefault' AND
                                                IdSpkAlatHd = '$IdSpkAlatbeliHd'
                                        ");


            if ($q3 && $Berhasil_q5 && $q6 && $q7 && $q8 && $q9) {
                mysqli_commit($koneksi);

                ob_start();
                include "../View_MonitoringSewa.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'return Matching voided succefully',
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
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> The transaction could not be completed as the request status has been updated. <br> 由于请求状态已发生变更，交易无法完成。',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaction failed. Please try again. <br> 交易失败。请重试',
    );
}

echo json_encode($response);
