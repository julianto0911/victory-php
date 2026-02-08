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

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');
include('../../../../Function/DateToIndo.php');
include('../../../../Function/TglMysql_Vuk.php');
include('../../../../Function/Enkripsi/function.php');
include('../../../../Function/DatePendek.php');
include('../../../../Function/CompressImage.php');

date_default_timezone_set('Asia/Jakarta');


//dedfault
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['c_IdProject']));

//contetn
$TglHariIni = mysqli_real_escape_string($koneksi, trim($_POST['c_TglHariIni']));


?>
<div class="row">
    <div class="col-sm text-center text-warning">
        <h5>Attendance Recorded</h5>
    </div>
</div>
<table class="table table-sm table-hover" style="width: 100%;">
    <thead>
        <tr>
            <th></th>
            <th>ID</th>
            <th>Name</th>
            <th class="text-center">Time</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $q300 = mysqli_query($koneksi, "SELECT
                                            tr_absen_dt.IdAbsenDt,
                                            tr_absen_dt.IdEmployee,
                                            tr_absen_dt.JamAbsen,
                                            tr_transaksi_upload.NmFile,
                                            tr_transaksi_upload.FileLokasi,
                                            payroll_ms_employee.NmEmployee
                                        FROM
                                            tr_absen_dt
                                            JOIN tr_transaksi_upload ON tr_absen_dt.IdEmployee = tr_transaksi_upload.DocNumber AND tr_transaksi_upload.IdMsDoc = 29 AND tr_transaksi_upload.TypeTransaksi = 'EMP'
                                            JOIN payroll_ms_employee ON tr_absen_dt.IdEmployee = payroll_ms_employee.IdEmployee
                                        WHERE
                                            tr_absen_dt.TglAbsen = '$TglHariIni' AND
                                            tr_absen_dt.IdProject = '$IdProjectDefault'
                                        ORDER BY
                                            tr_absen_dt.JamAbsen DESC
                                    ");
        $no = 1;
        while ($data_q300 = mysqli_fetch_assoc($q300)) {
            $IdAbsenDt = $data_q300['IdAbsenDt'];
            $IdEmployee = $data_q300['IdEmployee'];
            $NmEmployee  = $data_q300['NmEmployee'];
            $JamAbsen = $data_q300['JamAbsen'];

            $NmFile = $data_q300['NmFile'];
            $FileLokasi = $data_q300['FileLokasi'];

            $Foto = $FileLokasi . $NmFile;


            echo "
                    <tr>
                        <td>" . ($no == 1 ? "<i class='fa-solid fa-play text-warning'></i>" : "") . "</td>
                        <td>$IdEmployee</td>
                        <td>" . ucwords(strtolower($NmEmployee)) . "</td>
                        <td class='text-center'>$JamAbsen</td>
                    </tr>
                ";

            if ($no == 1) {
                echo "
                    <tr>
                        <td colspan = '4'>
                            <img src='$Foto' style='width: 100%; height: auto;'>
                        </td>
                    </tr>
                ";
            }



            $no++;
        }
        ?>

    </tbody>
</table>