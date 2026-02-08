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

include('../../../../../../Connection/DbaConnection.php');
include('../../../../../../Library/inc.session.php');
include('../../../../../../Function/DateToIndo.php');
include('../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../Function/Enkripsi/function.php');
include('../../../../../../Function/DatePendek.php');


date_default_timezone_set('Asia/Jakarta');


//dedfault
$IdProject_FromAddDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FromAddDetail']));
$IdPrelim1_FromAddDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelim1_FromAddDetail']));
$TglDoc_FromAddDetail  = mysqli_real_escape_string($koneksi, trim($_POST['TglDoc_FromAddDetail']));
$IdPrelimTgl_FromAddDetail = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimTgl_FromAddDetail']));

//content
$IdPrelimReqHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPrelimReqHd'])); //IdMsPrelim

//$NilaiDpp_Kotor = mysqli_real_escape_string($koneksi, trim($_POST['NilaiDpp']));
//$NilaiDpp = preg_replace('/\D/', '', $NilaiDpp_Kotor);

//$NilaiDpp = trim(preg_replace("/[,]/", ".", $NilaiDpp_Kotor), ".,");
$KetPrelimReq = mysqli_real_escape_string($koneksi, trim($_POST['KetPrelimReq']));

//nilai dpp
$NilaiDppKotor = mysqli_real_escape_string($koneksi, trim($_POST['NilaiDpp']));
$NilaiDppKotor1 = trim(preg_replace("/[^0-9,]/", "", $NilaiDppKotor), ".,");
$NilaiDpp = trim(preg_replace("/[,]/", ".", $NilaiDppKotor1), ".,");


//PPN
$IdPpn_cek = mysqli_real_escape_string($koneksi, trim($_POST['IdPpn']));
$PecahPpn = explode(",", $IdPpn_cek);
$IdPpn = $PecahPpn[0];
$PersenPpn = $PecahPpn[1];

//pph
$IdPph_cek = mysqli_real_escape_string($koneksi, trim($_POST['IdPph']));
$PecahPph = explode(",", $IdPph_cek);
$IdPph = $PecahPph[0];
$PersenPph = $PecahPph[1];

//Perhitung
$JumlahPpn =  ($NilaiDpp * $PersenPpn) / 100;
$JumlahPph = 0 - (($NilaiDpp * $PersenPph) / 100);
$JumlahBayar = $NilaiDpp + $JumlahPpn + $JumlahPph;

//mengabil kode kas kecil proyek ini
$q3 = mysqli_query($koneksi, "SELECT
                                    IdMsKas,
                                    NmMsKas
                                FROM
                                    ms_kas
                                WHERE
                                    IdProject = '" . $IdProject_FromAddDetail . "' AND
                                    StatusMsKas = 'y'
                                ");
$data_q3 = mysqli_fetch_assoc($q3);
$IdMsKas = $data_q3['IdMsKas'];
$NmMsKas = $data_q3['NmMsKas'];


if ($IdProject_FromAddDetail != '' and $IdPrelim1_FromAddDetail != '' and $IdPrelimReqHd != '' and $TglDoc_FromAddDetail != '' and $IdPrelimTgl_FromAddDetail != '' and $NilaiDpp > 0) {
    //cek status tr_prelim status masih == a
    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_prelim.StatusTrPrelim
                                    FROM
                                        tr_prelim
                                    WHERE
                                        tr_prelim.IdPrelimTgl = '" . $IdPrelimTgl_FromAddDetail . "'
                                    ");
    $data_q1 = mysqli_fetch_assoc($q1);
    $StatusTrPrelim = $data_q1['StatusTrPrelim'];

    if ($StatusTrPrelim == 'a') {
        //cek over limit atau tidak
        //=== SALDO AWAL KAS
        $q5 = mysqli_query($koneksi, "SELECT
                                        TotalNilaiDt AS TotalNilaiDt_Debet
                                        FROM
                                        view_pettycash
                                        WHERE
                                        IdProject = '" . $IdProject_FromAddDetail . "' AND
                                        Posisi = 'd'
                                        ");
        $data_q5 = mysqli_fetch_array($q5);
        $TotalNilaiDt_Debet = $data_q5['TotalNilaiDt_Debet'];

        $q6 = mysqli_query($koneksi, "SELECT
                                        TotalNilaiDt AS TotalNilaiDt_Credit
                                        FROM
                                        view_pettycash
                                        WHERE
                                        IdProject = '" . $IdProject_FromAddDetail . "' AND
                                        Posisi = 'c'
                                        ");

        $data_q6 = mysqli_fetch_array($q6);
        $TotalNilaiDt_Credit = $data_q6['TotalNilaiDt_Credit'];

        $JumlahOpeningBalanceKas = $TotalNilaiDt_Debet - $TotalNilaiDt_Credit;

        //=== JUMLAH ON HOLD
        /*
        $q1 = mysqli_query($koneksi, "SELECT
                                            SUM(JumlahKeluar) AS JumlahKasOnHold
                                        FROM
                                            tr_prelim_request_dt
                                        WHERE
                                            Idproject = '" . $IdProject_FromAddDetail . "' AND
                                            KdMsCoaProjectHd = 1 AND
                                            SumberDana = 'kas' AND
                                            StatusPrelimReq in ('a','b')
                                        ");
        $data_q1 = mysqli_fetch_array($q1);
        $JumlahKasOnHold = $data_q1['JumlahKasOnHold'];
        

        //=== JUMLAH ON REIMBURSE
        $q2 = mysqli_query($koneksi, "SELECT
                                            SUM(JumlahKeluar) AS JumlahKasOnReim
                                        FROM
                                            tr_prelim_request_dt
                                        WHERE
                                            Idproject = '" . $IdProject_FromAddDetail . "' AND
                                            KdMsCoaProjectHd = 1 AND
                                            SumberDana = 'kas' AND
                                            StatusPrelimReq in ('c','d','e')
                                        ");
        $data_q2 = mysqli_fetch_array($q2);
        $JumlahKasOnReim = $data_q2['JumlahKasOnReim'];

        //mengambil data tr_prelim yang tidak dimasukan dalam pettycash saldo
        $q77 = mysqli_query($koneksi, "SELECT
                                            SUM(TotalRupiahPengajuan) AS JumlahPengajuan
                                        FROM
                                            tr_prelim
                                        WHERE
                                            Idproject = '" . $IdProject_FromAddDetail . "' AND
                                            StatusTrPrelim in ('f','g','h')
                                        ");

        $data_q77 = mysqli_fetch_assoc($q77);
        $JumlahPengajuan = $data_q77['JumlahPengajuan'];
        
        //=== AVAILABE BALACE
        $JumlahAvailableKas = $JumlahOpeningBalanceKas - $JumlahKasOnHold - $JumlahKasOnReim + $JumlahPengajuan;
        */
        
        //JumlahKasOnHold
        $q1 = mysqli_query($koneksi, "SELECT
                                            SUM(tr_prelim_request_dt.JumlahKeluar) AS JumlahKasOnHold
                                        FROM
                                            tr_prelim_request_dt,
                                            tr_prelim_1,
                                            tr_prelim
                                        WHERE
                                            tr_prelim_request_dt.Idproject = '" . $IdProject_FromAddDetail . "' AND
                                            tr_prelim_request_dt.KdMsCoaProjectHd = 1 AND
                                            tr_prelim_request_dt.SumberDana = 'kas' AND
                                            tr_prelim_request_dt.IdPrelim1 = tr_prelim_1.IdPrelim1 AND
                                            tr_prelim_1.IdPrelimTgl = tr_prelim.IdPrelimTgl AND
                                            tr_prelim.StatusTrPrelim not in('g','h','w','v') AND
                                            tr_prelim_1.StatusPrelim1 = 'a'
                                        ");
        
        $data_q1 = mysqli_fetch_array($q1);
        $JumlahKasOnHold = $data_q1['JumlahKasOnHold'];
        
        //JumlahKasOnReim
        $q2 = mysqli_query($koneksi, "SELECT
                                                    SUM(tr_prelim_request_dt.JumlahKeluar) AS JumlahKasOnReim
                                                FROM
                                                    tr_prelim_request_dt,
                                                    tr_prelim_1,
                                                    tr_prelim
                                                WHERE
                                                    tr_prelim_request_dt.Idproject = '" . $IdProject_FromAddDetail . "' AND
                                                    tr_prelim_request_dt.KdMsCoaProjectHd = 1 AND
                                                    tr_prelim_request_dt.SumberDana = 'kas' AND
                                                    tr_prelim_request_dt.IdPrelim1 = tr_prelim_1.IdPrelim1 AND
                                                    tr_prelim_1.IdPrelimTgl = tr_prelim.IdPrelimTgl AND
                                                    tr_prelim.StatusTrPrelim = 'g' AND
                                                    tr_prelim_1.StatusPrelim1 = 'a'
                                                ");
        $data_q2 = mysqli_fetch_array($q2);
        $JumlahKasOnReim = $data_q2['JumlahKasOnReim'];
        
        
        //mengambil data tr_prelim yang tidak dimasukan dalam pettycash saldo
        $q7 = mysqli_query($koneksi, "SELECT
                                            SUM(TotalRupiahPengajuan) AS JumlahPengajuan
                                        FROM
                                            tr_prelim
                                        WHERE
                                            Idproject = '" . $IdProject_FromAddDetail . "' AND
                                            StatusTrPrelim in ('f','g')
                                    ");
        $data_q7 = mysqli_fetch_assoc($q7);
        $JumlahPengajuan = $data_q7['JumlahPengajuan'];
        
        $JumlahAvailableKas = $JumlahOpeningBalanceKas - $JumlahKasOnHold - $JumlahKasOnReim + $JumlahPengajuan;

        //echo '$JumlahOpeningBalanceKas = '.$JumlahOpeningBalanceKas.'<br>';
        //echo '$JumlahKasOnHold = '.$JumlahKasOnHold.'<br>';
        //echo '$JumlahKasOnReim = '.$JumlahKasOnReim.'<br>';
        //echo '$JumlahPengajuan = '.$JumlahPengajuan.'<br>';

        //echo '$JumlahAvailableKas = '.$JumlahAvailableKas.'<br>';
        //echo '$JumlahBayar = '.$JumlahBayar.'<br>';
        

        if ($JumlahBayar <= $JumlahAvailableKas) {
            //cek status tr_prelim_1 == a
            $q3 = mysqli_query($koneksi, "SELECT
                                                StatusPrelim1
                                            FROM
                                                tr_prelim_1
                                            WHERE
                                                IdPrelim1 = '" . $IdPrelim1_FromAddDetail . "'
                                        ");
            $data_q3 = mysqli_fetch_assoc($q3);
            $StatusPrelim1 = $data_q3['StatusPrelim1'];

            if ($StatusPrelim1 == 'a') {
                //check budget
                //cek apa project pakai budget
                $q7 = mysqli_query($koneksi, "SELECT
                                                    PakaiRap
                                                FROM
                                                    tr_project_setting
                                                WHERE
                                                    IdProject = '" . $IdProject_FromAddDetail . "' 
                                            ");
                $data_q7 = mysqli_fetch_assoc($q7);
                $PakaiRap = $data_q7['PakaiRap'];

                if ($PakaiRap == 'y') {
                    //mengambil coa barang
                    $q11 = mysqli_query($koneksi, "SELECT
                                                        ms_project_prelim.KdMsCoaProjectDt AS CoaBudgetBiaya
                                                    FROM
                                                        ms_project_prelim
                                                    WHERE
                                                        ms_project_prelim.IdMsPrelim = '" . $IdPrelimReqHd . "' AND
                                                        ms_project_prelim.StatusMsPrelim = 'y' 
                                                    ");

                    $data_q11 = mysqli_fetch_assoc($q11);
                    $CoaBudgetBiaya = $data_q11['CoaBudgetBiaya'];

                    //mengambil budget rap
                    $q22 = mysqli_query($koneksi, "SELECT
                                                        SUM(tr_project_rap_dt.SubtotalRapDetail) as TotalRap
                                                    FROM
                                                        tr_project_rap_dt,
                                                        tr_project_rap_hd
                                                    WHERE
                                                        tr_project_rap_hd.IdTrRapHd = tr_project_rap_dt.IdTrRapHd AND
                                                        tr_project_rap_hd.IdProject = '" . $IdProject_FromAddDetail . "' AND
                                                        tr_project_rap_hd.StatusTrRapHd = 'd' AND
                                                        tr_project_rap_dt.KdMsCoaProjectDt = '" . $CoaBudgetBiaya . "'
                                                    ");
                    $data_q22 = mysqli_fetch_array($q22);
                    $TotalRap_Dba = $data_q22['TotalRap'];

                    if ($TotalRap_Dba == '') {
                        $TotalRap = 0;
                    } else {
                        $TotalRap = $TotalRap_Dba;
                    }

                    //PRELIM TERPAKAI
                    $q3 = mysqli_query($koneksi, "SELECT
                                                        SUM(tr_prelim_request_dt.NilaiDpp) AS TotalBudgetTerpakai
                                                    FROM
                                                        tr_prelim_request_dt,
                                                        ms_project_prelim
                                                    WHERE
                                                        tr_prelim_request_dt.IdProject = '" . $IdProject_FromAddDetail . "' AND
                                                        tr_prelim_request_dt.KdMsCoaProjectHd = '1' AND
                                                        tr_prelim_request_dt.IdMsPrelim = ms_project_prelim.IdMsPrelim AND
                                                        ms_project_prelim.KdMsCoaProjectDt = '" . $CoaBudgetBiaya . "'
                                                ");
                                                
                    $data_q3 = mysqli_fetch_array($q3);
                    $TotalBudgetTerpakai_cek = $data_q3['TotalBudgetTerpakai'];

                    if ($TotalBudgetTerpakai_cek == '') {
                        $TotalBudgetTerpakai = 0;
                    } else {
                        $TotalBudgetTerpakai = $TotalBudgetTerpakai_cek;
                    }
                    
                    //MANUAL BILL TERPAKAI
                    $q1_Mvb = mysqli_query($koneksi, "SELECT
                                                            SUM(tr_manualbill_dt.NilaiDpp) AS UsedBudget_Mvb
                                                        FROM
                                                            tr_manualbill,
                                                            tr_manualbill_dt
                                                        WHERE
                                                            tr_manualbill.IdProject = '$IdProject_FromAddDetail' AND
                                                            tr_manualbill.IdMvb  = tr_manualbill_dt.IdMvb  AND
                                                            tr_manualbill_dt.KdMsCoaProjectDt = '" . $CoaBudgetBiaya . "' 
                                                    ");
                    $Data_Mvb = mysqli_fetch_array($q1_Mvb);
                    $UsedBudget_MvbCek = $Data_Mvb['UsedBudget_Mvb'];
                    
                    if ($UsedBudget_MvbCek == '') {
                        $UsedBudgetMvb = 0;
                    } else {
                        $UsedBudgetMvb = $UsedBudget_MvbCek;
                    }
                    
                    
                    

                    $LimitBudget = $TotalRap - $TotalBudgetTerpakai - $UsedBudgetMvb;
                    $SelisihPemakaian = $LimitBudget - $NilaiDpp;

                    if ($SelisihPemakaian >= 0) {
                        $ValidasiRap = 'Pass';
                    } else {
                        $ValidasiRap = 'Fail';
                    }
                } else {
                    $ValidasiRap = 'Pass';
                }


                if ($ValidasiRap == 'Pass') {
                    //insert tr_prelim_request_dt 
                    $q2 = mysqli_query($koneksi, "INSERT INTO tr_prelim_request_dt
                                                                (IdPrelim1, IdProject, IdMsPrelim, KdMsCoaProjectHd, JumlahKeluar, SumberDana, IdSumberDanaDetail, KetPrelimReq, StatusPrelimReq, LastUpdateBy, LastUpdateDate, NilaiDpp, IdPpn, IdPph, NilaiPpn, NilaiPph)
                                                                VALUES
                                                                ('" . $IdPrelim1_FromAddDetail . "', '" . $IdProject_FromAddDetail . "', '" . $IdPrelimReqHd . "', 1, '" . $JumlahBayar . "', 'kas', '" . $IdMsKas . "', '" . $KetPrelimReq . "', 'a', '" . $UserId . "', now(), '" . $NilaiDpp . "', '" . $IdPpn . "', '" . $IdPph . "', '" . $JumlahPpn . "', '" . $JumlahPph . "')
                                                            ");

                    if ($q2) {
                        echo 'true';
                    } else {
                        //gagal q2
                        $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                                    tr_prelim_request_dt
                                                                WHERE
                                                                    IdPrelim1 = '" . $IdPrelim1 . "' AND
                                                                    IdProject = '" . $IdProject . "' AND
                                                                    IdMsPrelim = '" . $IdMsPrelim . "' AND
                                                                    KdMsCoaProjectHd = '" . $KdMsCoaProjectHd . "' AND
                                                                    JumlahKeluar = '" . $aaaaaaa . "' AND
                                                                    SumberDana = '" . $aaaaaaa . "' AND
                                                                    IdSumberDanaDetail = '" . $aaaaaaa . "' AND
                                                                    KetPrelimReq = '" . $aaaaaaa . "' AND
                                                                    StatusPrelimReq = '" . $aaaaaaa . "' AND
                                                                    LastUpdateBy = '" . $aaaaaaa . "' AND
                                                                    NilaiDpp = '" . $aaaaaaa . "' AND
                                                                    IdPpn = '" . $aaaaaaa . "' AND
                                                                    IdPph = '" . $aaaaaaa . "' AND
                                                                    NilaiPpn = '" . $aaaaaaa . "' AND
                                                                    NilaiPph = '" . $aaaaaaa . "'
                            
                            
                                                                ");



                        echo 'false';
                    }
                } else {
                    echo 'StatusRapFail';
                }
            } else {
                echo 'StatusFotoBerubah';
            }
        } else {
            //kas tidak tersedia
            echo 'KasHabis';
        }
    } else {
        echo 'StatusBerubah';
    }
} else {
    //data kosong
    echo 'kosong';
}
