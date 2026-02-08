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

date_default_timezone_set('Asia/Jakarta');


//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
$IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpkSubkonHd'])); //IdSpkSubkonHd
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['a_AsalTransaksi']));
$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHd']));
$TabWindow = 2;
$PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRap']));

//content
$MaxRev = mysqli_real_escape_string($koneksi, trim($_POST['a_MaxRev'])); //revisi terakhir yang akan direvisi
$RevSebelumnya = $MaxRev - 1; //mengambalikan revisi sebelumbya ke data awal

//CEK tr_spk_subkon_hd == f and Rev == $MaxRev
$q1 = mysqli_query($koneksi, "SELECT
                                    StatusSubkonHd
                                FROM
                                    tr_spk_subkon_hd
                                WHERE
                                    IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                    IdProject = '" . $IdProjectDefault . "' AND
                                    Rev = '" . $MaxRev . "'
                            ");
$data_q1 = mysqli_fetch_assoc($q1);
$StatusSubkonHd = $data_q1['StatusSubkonHd'];

if ($StatusSubkonHd == 'f') {
    //mengambil data induk tr_spk_subkon_dt
    $q2 = mysqli_query($koneksi, "SELECT
                                        IdSpkSubkonDt AS IdSpkSubkonDt_Default
                                    FROM
                                        tr_spk_subkon_dt
                                    WHERE
                                        IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                        Rev = '" . $MaxRev . "'
                                ");
    $JumlahDataDtDefault = mysqli_num_rows($q2);
    $BerhasilQ4 = 0;



    while ($data_q2 = mysqli_fetch_assoc($q2)) {
        $IdSpkSubkonDt_Default = $data_q2['IdSpkSubkonDt_Default'];

        //mengambil data tr_spk_subkon_rev_dt status == a, rev == $RevSebelumnya
        $q3 = mysqli_query($koneksi, "SELECT
                                            VolLap AS VolLap_Rev,
                                            DppSatuan AS DppSatuan_Rev,
                                            AllTotalSubkonDt AS AllTotalSubkonDt_Rev,
                                            NilaiPpn AS NilaiPpn_Rev,
                                            NilaiPph AS NilaiPph_Rev
                                        FROM
                                            tr_spk_subkon_rev_dt
                                        WHERE
                                            IdSpkSubkonDt = '" . $IdSpkSubkonDt_Default . "' and
                                            Rev = '" . $RevSebelumnya . "' and
                                            IdSpkSubkonHd = '" . $IdDraftHd . "'
                                    ");
        $data_q3 = mysqli_fetch_assoc($q3);
        $VolLap_Rev = $data_q3['VolLap_Rev'];
        $DppSatuan_Rev = $data_q3['DppSatuan_Rev'];
        $AllTotalSubkonDt_Rev = $data_q3['AllTotalSubkonDt_Rev'];
        $NilaiPpn_Rev = $data_q3['NilaiPpn_Rev'];
        $NilaiPph_Rev = $data_q3['NilaiPph_Rev'];

        //UDPATE tr_spk_subkon_dt 

        $q4 = mysqli_query($koneksi, "UPDATE
                                            tr_spk_subkon_dt
                                        SET
                                            VolLap = '" . $VolLap_Rev . "',
                                            DppSatuan = '" . $DppSatuan_Rev . "',
                                            AllTotalSubkonDt = '" . $AllTotalSubkonDt_Rev . "',
                                            NilaiPpn = '" . $NilaiPph_Rev . "',
                                            NilaiPph = '" . $NilaiPpn_Rev . "',
                                            Rev = '" . $RevSebelumnya . "'
                                        WHERE
                                            IdSpkSubkonHd  = '" . $IdDraftHd . "' AND
                                            IdSpkSubkonDt = '" . $IdSpkSubkonDt_Default . "' AND
                                            Rev = '" . $MaxRev . "'
                                    ");

        if ($q4) {
            $BerhasilQ4++;
        }
    }

    //echo 'JumlahDataDtDefault = ' . $JumlahDataDtDefault . '<br>';
    //echo 'BerhasilQ4 = ' . $BerhasilQ4 . '<br>';

    if ($BerhasilQ4 == $JumlahDataDtDefault) {
        //mngambil detail tr_spk_subkon_rev_hd status == a, Revke == RevSebelumnya
        $q5 = mysqli_query($koneksi, "SELECT
                                           TotalDpp AS TotalDpp_Rev,
                                           TotalPpn AS TotalPpn_Rev,
                                           TotalPph AS TotalPph_Rev,
                                           TotalSubkonHd AS TotalSubkonHd_Rev
                                        FROM
                                            tr_spk_subkon_rev_hd
                                        WHERE
                                            RevKe = '" . $RevSebelumnya . "' AND
                                            IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                            IdProject = '" . $IdProjectDefault . "' AND
                                            StatusSubkonHd = 'a'
                                    ");
        $data_q5 = mysqli_fetch_assoc($q5);
        $TotalDpp_Rev = $data_q5['TotalDpp_Rev'];
        $TotalPpn_Rev = $data_q5['TotalPpn_Rev'];
        $TotalPph_Rev = $data_q5['TotalPph_Rev'];
        $TotalSubkonHd_Rev = $data_q5['TotalSubkonHd_Rev'];

        //uppdate tr_spk_subkon_hd
        $q6 = mysqli_query($koneksi, "UPDATE
                                            tr_spk_subkon_hd
                                        SET
                                            TotalDpp  = '" . $TotalDpp_Rev . "',
                                            TotalPpn = '" . $TotalPpn_Rev . "',
                                            TotalPph = '" . $TotalPph_Rev . "',
                                            TotalSubkonHd = '" . $TotalSubkonHd_Rev . "',
                                            StatusSubkonHd = 'c',
                                            Rev = '" . $RevSebelumnya . "'
                                        WHERE
                                            IdSpkSubkonHd  = '" . $IdDraftHd . "' AND
                                            IdProject = '" . $IdProjectDefault . "' AND
                                            StatusSubkonHd = 'f' AND
                                            Rev = '" . $MaxRev . "'
                                    ");
        if ($q6) {
            //tr_spk_subkon_rev_hd delete
            $q7 = mysqli_query($koneksi, "DELETE FROM
                                                tr_spk_subkon_rev_hd
                                            WHERE
                                                IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                IdProject = '" . $IdProjectDefault . "' AND
                                                StatusSubkonHd = 'a' AND
                                                RevKe = '" . $RevSebelumnya . "' 
                                        ");

            if ($q7) {
                $q8 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_spk_subkon_rev_dt
                                                WHERE
                                                    Rev = '" . $RevSebelumnya . "' AND
                                                    IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                    StatusSubkonDt = 'a' 
                                            ");
                if ($q8) {
                    //success all
                    ob_start();
                    include "../View_MonitoringSubkon.php";
                    $html = ob_get_contents();
                    ob_end_clean();

                    $response = array(
                        'status' => 'sukses',
                        'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                    SPK Addendum ke ' . $MaxRev . ' berhasil dihapus .',
                        'html' => $html
                    );
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Addendum gagal dihapus silahkan ulangi kembali 1!',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Addendum gagal dihapus silahkan ulangi kembali2 !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Addendum gagal dihapus silahkan ulangi kembali3 !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Addendum gagal dihapus silahkan ulangi kembali4 !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Addendum gagal dihapus karena status sudah berubah !',
    );
}

echo json_encode($response);
