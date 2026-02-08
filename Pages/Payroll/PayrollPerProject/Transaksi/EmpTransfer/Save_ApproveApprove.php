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
$MyIdJabatan  = $IdUserLevel;

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectAsal']));

//contetnt
$IdEmployee = mysqli_real_escape_string($koneksi, trim($_POST['a_IdEmployee']));
$IdTrTransfer = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTrTransfer']));

//cek statuys
$q1 = mysqli_query($koneksi, "SELECT
                                    payroll_tr_transfer.StatusTrTransaksi,
                                    payroll_tr_transfer.TglTrTransfer,
                                    payroll_tr_transfer.IdProjectAsal,
                                    tr_project.NmProject AS NmProjectAsal,
                                    payroll_tr_transfer.TransferType,
                                    payroll_tr_transfer.IdTujuan AS IdProjectTujuan
                                FROM
                                    payroll_tr_transfer,
                                    tr_project
                                WHERE
                                    IdTrTransfer = '" . $IdTrTransfer . "' AND
                                    payroll_tr_transfer.IdProjectAsal = tr_project.IdProject 

                                ");
$data_q1 = mysqli_fetch_assoc($q1);
$StatusTrTransaksi = $data_q1['StatusTrTransaksi'];
$TglTrTransfer = $data_q1['TglTrTransfer'];

//project
$IdProjectAsal = $data_q1['IdProjectAsal'];
$NmProjectAsal = $data_q1['NmProjectAsal'];

$TransferType = $data_q1['TransferType'];
$IdProjectTujuan = $data_q1['IdProjectTujuan'];

if ($TransferType == 1) {
    //pindah cabang
    $NoDoc = 'ET1/'; //employee transfer pindah cabang
    $DetailKeterangan = 'Transfer From '; //employee transfer pindah cabang
    $q4 = mysqli_query($koneksi, "SELECT
                                    NmProject AS NmProjectTujuan
                                FROM
                                    tr_project
                                WHERE
                                    IdProject = '" . $IdProjectTujuan . "'
                                ");
}

$data_q4 = mysqli_fetch_assoc($q4);
$NmProjectTujuan = $data_q4['NmProjectTujuan'];



//SETTING

$IdRefTransaksi = $NoDoc . $IdTrTransfer;
$KetTransfer = $DetailKeterangan . $IdProjectAsal . '-' . $NmProjectAsal . ' to ' . $IdProjectTujuan . '-' . $NmProjectTujuan;

/*
echo 'IdRefTransaksi = ' . $IdRefTransaksi . '<br>';
echo 'IdProjectAsal = ' . $IdProjectAsal . '<br>';
echo 'NmProjectAsal = ' . $NmProjectAsal . '<br>';
echo 'IdProjectTujuan = ' . $IdProjectTujuan . '<br>';
echo 'NmProjectTujuan = ' . $NmProjectTujuan . '<br>';
echo 'KetTransfer = ' . $KetTransfer . '<br>';
*/

if ($StatusTrTransaksi == 'B') {
    //payroll_tr_transfer B --> C
    $q2 = mysqli_query($koneksi, "UPDATE
                                        payroll_tr_transfer
                                    SET
                                        StatusTrTransaksi = 'C',
                                        ApproveBy = '" . $UserId . "',
                                        ApproveDate = now(),
                                        AlasanRejectOd = null
                                    WHERE
                                        StatusTrTransaksi = 'B' AND
                                        IdTrTransfer = '" . $IdTrTransfer . "' AND
                                        IdProjectAsal = '" . $IdProjectDefault . "'
                                ");
    if ($q2) {
        //memasukan dalam table record
        $q3 = mysqli_query($koneksi, "INSERT 
                                            payroll_tr_record
                                            (RecordDate, IdEmployee, IdRefTransaksi, Keterangan)
                                            VALUES
                                            ('" . $TglTrTransfer . "', '" . $IdEmployee . "', '" . $IdRefTransaksi . "', '" . $KetTransfer . "')
                                    ");

        if ($q3) {
            //merubah sesuai kebutuhan
            if ($TransferType == 1) {
                //transfer pindah cabang
                $q5 = mysqli_query($koneksi, "UPDATE
                                                    payroll_ms_employee
                                                SET
                                                    IdProject = '" . $IdProjectTujuan . "',
                                                    LastUpdateBy = '" . $UserId . "',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    IdProject = '" . $IdProjectAsal . "' AND
                                                    IdEmployee = '" . $IdEmployee . "'
                                            ");
            }

            if ($q5) {
                ob_start();
                include "View_EmpTransfer.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => '<i class="fa-solid fa-circle-check fa-beat-fade text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    Data Transfer ID ' . $IdTrTransfer . ' dengan employee id ' . $IdEmployee . ' berhasil diapprove.',
                    'html' => $html
                );
            } else {
                $G2 = mysqli_query($koneksi, "UPDATE
                                                payroll_tr_transfer
                                            SET
                                                StatusTrTransaksi = 'B',
                                                ApproveBy = '" . $UserId . "',
                                                ApproveDate = now(),
                                                AlasanRejectOd = null
                                            WHERE
                                                StatusTrTransaksi = 'C' AND
                                                IdTrTransfer = '" . $IdTrTransfer . "' AND
                                                IdProject = '" . $IdProjectDefault . "'
                                        ");

                $G3 = mysqli_query($koneksi, "DELETE FROM
                                                payroll_tr_record
                                            where
                                                RecordDate = '" . $TglTrTransfer . "' AND
                                                IdEmployee = '" . $IdEmployee . "' AND
                                                IdRefTransaksi = '" . $IdRefTransaksi . "' AND
                                                Keterangan = '" . $KetTransfer . "'
                                        ");

                $G5 = mysqli_query($koneksi, "UPDATE
                                                    payroll_ms_employee
                                                SET
                                                    IdProject = '" . $IdProjectAsal . "',
                                                    LastUpdateBy = '" . $UserId . "',
                                                    LastUpdateDate = now()
                                                WHERE
                                                    IdProject = '" . $IdProjectTujuan . "' AND
                                                    IdEmployee = '" . $IdEmployee . "'
                                            ");
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali 3!',
                );
            }
        } else {
            $G2 = mysqli_query($koneksi, "UPDATE
                                                payroll_tr_transfer
                                            SET
                                                StatusTrTransaksi = 'B',
                                                ApproveBy = '" . $UserId . "',
                                                ApproveDate = now(),
                                                AlasanRejectOd = null
                                            WHERE
                                                StatusTrTransaksi = 'C' AND
                                                IdTrTransfer = '" . $IdTrTransfer . "' AND
                                                IdProject = '" . $IdProjectDefault . "'
                                        ");

            $G3 = mysqli_query($koneksi, "DELETE FROM
                                                payroll_tr_record
                                            where
                                                RecordDate = '" . $TglTrTransfer . "' AND
                                                IdEmployee = '" . $IdEmployee . "' AND
                                                IdRefTransaksi = '" . $IdRefTransaksi . "' AND
                                                Keterangan = '" . $KetTransfer . "'
                                        ");

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
            );
        }
    } else {
        $G2 = mysqli_query($koneksi, "UPDATE
                                            payroll_tr_transfer
                                        SET
                                            StatusTrTransaksi = 'B',
                                            ApproveBy = '" . $UserId . "',
                                            ApproveDate = now(),
                                            AlasanRejectOd = null
                                        WHERE
                                            StatusTrTransaksi = 'C' AND
                                            IdTrTransfer = '" . $IdTrTransfer . "' AND
                                            IdProject = '" . $IdProjectDefault . "'
                                    ");
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Transaksi gagal, Silahkan ulangi kembali !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Posting gagal karena status sudah berubah !',
    );
}


echo json_encode($response);
