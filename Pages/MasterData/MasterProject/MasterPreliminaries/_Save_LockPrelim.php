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

$MyIdDivision = $_SESSION['MyIdDivision'];
$IdUserLevel = $_SESSION['IdUserLevel'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../Connection/DbaConnection.php');
include('../../../../Library/inc.session.php');

date_default_timezone_set('Asia/Jakarta');


$IdMsPrelim_FormDel = mysqli_real_escape_string($koneksi, trim($_POST['IdMsPrelim_FormAdd']));
$NmMsPrelim_FormDel = ucwords(strtolower(mysqli_real_escape_string($koneksi, trim($_POST['NmMsPrelim_FormAdd']))));


//cek status lock 
$q2 = mysqli_query($koneksi, "SELECT
                                LockMs AS LockMsDba,
                                KdMsCoaProjectDt AS KdCoaBudgetDba,
                                KdCoaDetail AS KdCoaAccDba
                            FROM
                                ms_project_prelim
                            WHERE
                                IdMsPrelim  = '" . $IdMsPrelim_FormDel . "'
                            ");
$data_q2 = mysqli_fetch_assoc($q2);
$LockMsDba = $data_q2['LockMsDba'];
$KdCoaBudgetDba = $data_q2['KdCoaBudgetDba'];
$KdCoaAccDba = $data_q2['KdCoaAccDba'];

if ($KdCoaBudgetDba and $KdCoaAccDba) {
    if ($LockMsDba == 'n') {
        //database belum di lock
        $Cek1 = true;
    } else if ($LockMsDba == 'y') {
        //database sudah lock
        //cek dulu data sudah terpakai ?
        $qCek1 = mysqli_query($koneksi, "SELECT
                                        IdPrelimReqDt
                                    FROM
                                        tr_prelim_request_dt
                                    WHERE
                                        IdMsPrelim = '" . $IdMsPrelim_FormDel . "'
                                    ");
        $adaCek1 = mysqli_num_rows($qCek1);

        if ($adaCek1 == 0) {
            $Cek1 = true;
        } else {
            $Cek1 = false;
        }
    }

    if ($Cek1) {

        if ($LockMsDba == 'n') {
            $q1 = mysqli_query($koneksi, "UPDATE
                                    ms_project_prelim
                                SET
                                    LockMs = 'y'
                                WHERE
                                    LockMs = 'n' AND
                                    IdMsPrelim  = '" . $IdMsPrelim_FormDel . "'
                            ");
        } else {
            $q1 = mysqli_query($koneksi, "UPDATE
                                    ms_project_prelim
                                SET
                                    LockMs = 'n'
                                WHERE
                                    LockMs = 'y' AND
                                    IdMsPrelim  = '" . $IdMsPrelim_FormDel . "'
                            ");
        }

        if ($q1) {
            ob_start();
            include "View_Prelim.php";
            $html = ob_get_contents();
            ob_end_clean();

            $response = array(
                'status' => 'sukses',
                'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                        Master data ' . $IdMsPrelim_FormDel . '(' . $NmMsPrelim_FormDel . ') berhasil dilock/Unlock',
                'html' => $html
            );
        } else {
            if ($LockMsDba == 'n') {
                //unlock
                $g1 = mysqli_query($koneksi, "UPDATE
                                        ms_project_prelim
                                    SET
                                        LockMs = 'n'
                                    WHERE
                                        LockMs = 'y' AND
                                        IdMsPrelim  = '" . $IdMsPrelim_FormDel . "'
                                ");
            } else if ($LockMsDba == 'y') {
                //unlock
                $g1 = mysqli_query($koneksi, "UPDATE
                                        ms_project_prelim
                                    SET
                                        LockMs = 'y'
                                    WHERE
                                        LockMs = 'b' AND
                                        IdMsPrelim  = '" . $IdMsPrelim_FormDel . "'
                                ");
            }

            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Lock data gagal, Silahkan ulangi kembali !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Unload gagal karena ID Prelim sudah pernah terpakai di transaksi.',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Data belum dapat dilock karena entry belum lengkap.',
    );
}


echo json_encode($response);
