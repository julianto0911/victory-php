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

$MyIdDivision = $_SESSION['MyIdDivision'];
$MyIdJabatan  = $IdUserLevel;

include('../../../../../Connection/DbaConnection.php');
include('../../../../../Library/inc.session.php');
include('../../../../../Function/DateToIndo.php');
include('../../../../../Function/TglMysql_Vuk.php');
include('../../../../../Function/Enkripsi/function.php');
include('../../../../../Function/DatePendek.php');

date_default_timezone_set('Asia/Jakarta');


//defayult
$IdProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProjectDefault']));
$IdAssetProject = mysqli_real_escape_string($koneksi, trim($_POST['a_IdAssetProject']));
$TabWindow = 7;

//kontent
$NmAsset = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['a_NmAsset'])));
$KetReq = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['a_KetReq'])));
$IdDisposalHd = strtoupper(mysqli_real_escape_string($koneksi, trim($_POST['a_IdDisposalHd'])));

//setting task
$IdDivTujuanFin = '2'; //Finance
$IdJabatanTujuanFin = '100'; //all staff
$TypeTransaksi = 'ASD'; //asset doisposal
$KetTask = 'Asset Disposal request for ' . $IdAssetProject . ' -  ' . $NmAsset;

if ($IdDisposalHd) {
    //cek dulu apa alat sudah didisposal
    $q1 = mysqli_query($koneksi, "SELECT
                                        StatusDisposalHd
                                    FROM
                                        tr_asset_disposal_hd
                                    WHERE
                                        IdDisposalHd  = '$IdDisposalHd' 
                                ");

    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusDisposalHd = $data_q1['StatusDisposalHd'];


    if ($StatusDisposalHd == 'a') {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($koneksi);

        try {
            $q2 = mysqli_query($koneksi, "UPDATE
                                                tr_asset_disposal_hd
                                            SET
                                                StatusDisposalHd = 'b',
                                                PostBy = '$UserId',
                                                PostDate = now()
                                            WHERE
                                                IdDisposalHd = '$IdDisposalHd' AND
                                                StatusDisposalHd = 'a'
                                        ");


            $q3 = mysqli_query($koneksi, "INSERT INTO 
                                                tr_task_hd
                                                (IdDiv_Asal, IdDiv_Tujuan, IdProject, TypeTransaksi, NoTransaksi, KetTaskHd, StatusTaskHd, IdJabatan_Asal, IdJabatan_Tujuan, InputBy, InputDate)
                                                VALUES
                                                ('$MyIdDivision','$IdDivTujuanFin','$IdProject','$TypeTransaksi','$IdDisposalHd','$KetTask','a','$MyIdJabatan','$IdJabatanTujuanFin','" . $UserId . "',now())
                                            ");

            if ($q2 && $q3) {
                mysqli_commit($koneksi);

                ob_start();
                include "../ViewDetailAsset.php";
                $html = ob_get_contents();
                ob_end_clean();

                $response = array(
                    'status' => 'sukses',
                    'pesan' => 'Disposal Request has been posted successfully.',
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
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> ID Asset sudah pernah di disposal',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Please complete all required fields. <br> 请完整填写所有所需资料。',
    );
}
echo json_encode($response);
