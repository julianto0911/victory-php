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

date_default_timezone_set('Asia/Jakarta');


//Default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_FormOdApproval']));
$IdSpkUpahHd = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_FormOdApproval']));

//kontent
$IdPpn_FormConfTax = mysqli_real_escape_string($koneksi, trim($_POST['IdPpn_FormOdApproval']));
$IdPph_FormConfTax = mysqli_real_escape_string($koneksi, trim($_POST['IdPph_FormOdApproval']));
$MyIdDivision = mysqli_real_escape_string($koneksi, trim($_POST['MyIdDivision_FormOdApproval']));
$MyIdJabatan = mysqli_real_escape_string($koneksi, trim($_POST['MyIdJabatan_FormOdApproval']));


$IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTaskHd_FormOdApproval']));

$TypeTransaksi = substr($IdSpkUpahHd, 4, 3);
$AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormOdApproval']));

//teletrfa
$NmProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['NmProjectDefault_FormOdApproval']));
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormOdApproval']));

//mengambil harga grossup
$IdKetentuan = mysqli_real_escape_string($koneksi, trim($_POST['IdKetentuan_FormOdApproval']));
$q11 = mysqli_query($koneksi, "SELECT
                                            PersenPajak,
                                            PersenGrossup
                                        FROM
                                            ms_ketentuan_harga_tax
                                        WHERE
                                            IdKetentuan = '" . $IdKetentuan . "'
                                    ");
$data_q11 = mysqli_fetch_assoc($q11);
$PersenPajak = $data_q11['PersenPajak'];
$PersenGrossup = $data_q11['PersenGrossup'];
$PersenConvertGU = 1 - ($PersenGrossup / 100); //menjadikan 0.98

//mengambil nilai ppn
$qPpn = mysqli_query($koneksi, "SELECT
                                        NilaiTax AS PersenPpn,
                                        PotPut AS PotPutPpn
                                    FROM
                                        ms_tax
                                    WHERE
                                        ms_tax.IdTax = '" . $IdPpn_FormConfTax . "'
                                ");

$data_qPpn = mysqli_fetch_assoc($qPpn);
$PersenPpnDba = $data_qPpn['PersenPpn'];
$PotPutPpn = $data_qPpn['PotPutPpn'];

if ($PotPutPpn == 'potong') {
    $PersenPpn = 0 - $PersenPpnDba;
} else if ($PotPutPpn == 'pungut') {
    $PersenPpn = $PersenPpnDba;
}

//mengambil nilai pph
$qPph = mysqli_query($koneksi, "SELECT
                                        NilaiTax AS PersenPph,
                                        PotPut AS PotPutPph
                                    FROM
                                        ms_tax
                                    WHERE
                                        ms_tax.IdTax = '" . $IdPph_FormConfTax . "'
                                ");

$data_qPph = mysqli_fetch_array($qPph);
$PersenPphDba = $data_qPph['PersenPph'];
$PotPutPph = $data_qPph['PotPutPph'];

if ($PotPutPph == 'potong') {
    $PersenPph = 0 - $PersenPphDba;
} else if ($PotPutPph == 'pungut') {
    $PersenPph = $PersenPphDba;
}

if ($IdTaskHd != 0) {
    //cek task apa masih tersedia
    $q9 = mysqli_query($koneksi, "SELECT
                                        StatusTaskHd
                                    FROM
                                        tr_task_hd
                                    WHERE
                                        IdTaskHd = '" . $IdTaskHd . "' AND
                                        IdProject =  '" . $IdProjectDefault . "'         
                                ");
    $data_q9 = mysqli_fetch_assoc($q9);
    $StatusTaskHd = $data_q9['StatusTaskHd'];

    if ($StatusTaskHd == 'a') {
        //update task a --> c (tax selesai).
        $q8 = mysqli_query($koneksi, "UPDATE
                                            tr_task_hd
                                        SET
                                            StatusTaskHd = 'c',
                                            DoneBy = '" . $UserId . "',
                                            DoneDate = now()
                                        WHERE
                                            StatusTaskHd = 'a' AND
                                            IdTaskHd = '" . $IdTaskHd . "'
                                    ");

        if ($q8) {
            //update tr_spk_upah_tc a--> b
            $q9 = mysqli_query($koneksi, "UPDATE
                                                tr_spk_upah_tc
                                            SET
                                                StatusSpkUpahTc = 'b'
                                            WHERE
                                                StatusSpkUpahTc = 'a' AND
                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "'      
                                            ");

            if ($q9) {
                //membuat tr_spk_upah_dt baru untuk final spk, 
                //MEBGAMBIL DULU DATA tr_spk_upah_dt dengan status 'a' dan revisi ke 0 ==> draft
                $q10 = mysqli_query($koneksi, "SELECT
                                                                KdPekerjaan,
                                                                NmPekerjaan,
                                                                UraianPekerjaan,
                                                                IdMsItemSat,
                                                                Volume,
                                                                HargaSatuan,
                                                                Subtotal,
                                                                IdTrRapHd,
                                                                KdMsCoaProjectDt,
                                                                UrutanDalamGroup
                                                            FROM
                                                                tr_spk_upah_dt
                                                            WHERE
                                                                StatusSpkUpahDt = 'a' AND
                                                                RevisiKe = 0 AND
                                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                                        ");
                $JumlahData_q10 = mysqli_num_rows($q10);
                $JumlahBerhasilQ12 = 0;
                $Gt_dpp = 0;


                while ($data_q10 = mysqli_fetch_assoc($q10)) {
                    $KdPekerjaan = $data_q10['KdPekerjaan'];
                    
                    $NmPekerjaanCek = $data_q10['NmPekerjaan'];
                    $NmPekerjaan = preg_replace("/[^a-zA-Z0-9 ]/", "", $NmPekerjaanCek); 
                    
                    $UraianPekerjaan = addslashes($data_q10['UraianPekerjaan']);
                    
                    $IdMsItemSat = $data_q10['IdMsItemSat'];
                    $Volume = $data_q10['Volume'];
                    $HargaSatuan = $data_q10['HargaSatuan'];
                    $Subtotal = $data_q10['Subtotal'];
                    $IdTrRapHd = $data_q10['IdTrRapHd'];
                    $KdMsCoaProjectDt = $data_q10['KdMsCoaProjectDt'];
                    $UrutanDalamGroup = $data_q10['UrutanDalamGroup'];


                    //menghitung harga grossup
                    $HargaSatuanNew = round($HargaSatuan / $PersenConvertGU);
                    $SubtotalNew = $HargaSatuanNew * $Volume;

                    //grandtotakl
                    $Gt_dpp = $Gt_dpp + $SubtotalNew;

                    //INSERT tr_spk_upah_dt
                    $q12 = mysqli_query($koneksi, "INSERT INTO
                                                        tr_spk_upah_dt
                                                        (IdSpkUpahHd, KdPekerjaan, NmPekerjaan, UraianPekerjaan, IdMsItemSat, Volume, HargaSatuan, Subtotal, IdTrRapHd, KdMsCoaProjectDt, StatusSpkUpahDt, UrutanDalamGroup, LastUpdateBy, LastUpdateDate, RevisiKe)
                                                        VALUES
                                                        ('" . $IdSpkUpahHd . "', '" . $KdPekerjaan . "', '" . $NmPekerjaan . "', '" . $UraianPekerjaan . "', '" . $IdMsItemSat . "', '" . $Volume . "', '" . $HargaSatuanNew . "', '" . $SubtotalNew . "', '" . $IdTrRapHd . "', '" . $KdMsCoaProjectDt . "', 'b', '" . $UrutanDalamGroup . "', '" . $UserId . "', now(), 0)
                                                        ");


                    if ($q12) {
                        $JumlahBerhasilQ12++;
                    }
                    
                    //echo '$NmPekerjaan = '.$NmPekerjaan.'<br>';
                }
                
                //echo 'JumlahData_q10 = '.$JumlahData_q10.'<br>';
                //echo 'JumlahBerhasilQ12 = '.$JumlahBerhasilQ12.'<br>';
                
                if ($JumlahData_q10 == $JumlahBerhasilQ12) {
                    //update status tr_spk_upah_hd q --> c
                    $NilaiPpn = ($Gt_dpp * $PersenPpn) / 100;
                    $NilaiPph = ($Gt_dpp * $PersenPph) / 100;
                    $TotalSpk = $Gt_dpp + $NilaiPpn + $NilaiPph;

                    $q13 = mysqli_query($koneksi, "UPDATE
                                                                    tr_spk_upah_hd
                                                                SET
                                                                    TotalSpk = '" . $TotalSpk . "',
                                                                    StatusSpkUpahHd = 'c',
                                                                    ApproveBy = '" . $UserId . "',
                                                                    ApproveDate = now(),
                                                                    NilaiPpn = '" . $NilaiPpn . "',
                                                                    NilaiPph = '" . $NilaiPph . "',
                                                                    DppSpk = '" . $Gt_dpp . "'
                                                                WHERE
                                                                    IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                    IdProject = '" . $IdProjectDefault . "' AND
                                                                    StatusSpkUpahHd = 'q'
                                                            ");

                    if ($q13) {
                        ob_start();
                        include "../View_DetailPekerjaanUpah_0.php";
                        $html = ob_get_contents();
                        ob_end_clean();

                        $response = array(
                            'status' => 'sukses',
                            'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                    Draft SPK berhasil di approve. Saat ini SPK final sudah terbit',
                            'html' => $html
                        );
                    } else {
                        $gagal_q12 = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_spk_upah_dt
                                                                            WHERE
                                                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                                KdPekerjaan = '" . $KdPekerjaan . "' AND
                                                                                NmPekerjaan = '" . $NmPekerjaan . "' AND
                                                                                IdMsItemSat = '" . $IdMsItemSat . "' AND
                                                                                Volume = '" . $Volume . "' AND
                                                                                HargaSatuan = '" . $HargaSatuanNew . "' AND
                                                                                Subtotal = '" . $SubtotalNew . "' AND
                                                                                IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                                                KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                                                                StatusSpkUpahDt = 'b' AND
                                                                                UrutanDalamGroup = '" . $UrutanDalamGroup . "' AND
                                                                                LastUpdateBy = '" . $UserId . "' AND
                                                                                RevisiKe = 0
                                                                        ");

                        $gagal_q9 = mysqli_query($koneksi, "UPDATE
                                                                            tr_spk_upah_tc
                                                                        SET
                                                                            StatusSpkUpahTc = 'a'
                                                                        WHERE
                                                                            StatusSpkUpahTc = 'b' AND
                                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "'      
                                                                        ");

                        $gagal_q8 = mysqli_query($koneksi, "UPDATE
                                                                            tr_task_hd
                                                                        SET
                                                                            StatusTaskHd = 'a',
                                                                            DoneBy = null,
                                                                            DoneDate = null
                                                                        WHERE
                                                                            StatusTaskHd = 'c' AND
                                                                            IdTaskHd = '" . $IdTaskHd . "'
                                                                    ");


                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Approval gagal, Silahkan ulangi kembali1',
                        );
                    }
                } else {
                    $gagal_q12 = mysqli_query($koneksi, "DELETE FROM
                                                                        tr_spk_upah_dt
                                                                        WHERE
                                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                                            KdPekerjaan = '" . $KdPekerjaan . "' AND
                                                                            NmPekerjaan = '" . $NmPekerjaan . "' AND
                                                                            IdMsItemSat = '" . $IdMsItemSat . "' AND
                                                                            Volume = '" . $Volume . "' AND
                                                                            HargaSatuan = '" . $HargaSatuanNew . "' AND
                                                                            Subtotal = '" . $SubtotalNew . "' AND
                                                                            IdTrRapHd = '" . $IdTrRapHd . "' AND
                                                                            KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                                                            StatusSpkUpahDt = 'b' AND
                                                                            UrutanDalamGroup = '" . $UrutanDalamGroup . "' AND
                                                                            LastUpdateBy = '" . $UserId . "' AND
                                                                            RevisiKe = 0
                                                                    ");


                    $gagal_q9 = mysqli_query($koneksi, "UPDATE
                                                                        tr_spk_upah_tc
                                                                    SET
                                                                        StatusSpkUpahTc = 'a'
                                                                    WHERE
                                                                        StatusSpkUpahTc = 'b' AND
                                                                        IdSpkUpahHd = '" . $IdSpkUpahHd . "'      
                                                                    ");

                    $gagal_q8 = mysqli_query($koneksi, "UPDATE
                                                                        tr_task_hd
                                                                    SET
                                                                        StatusTaskHd = 'a',
                                                                        DoneBy = null,
                                                                        DoneDate = null
                                                                    WHERE
                                                                        StatusTaskHd = 'c' AND
                                                                        IdTaskHd = '" . $IdTaskHd . "'
                                                                ");


                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Approval gagal, Silahkan ulangi kembali222',
                    );
                }


                
                
            
            } else {
                $gagal_q9 = mysqli_query($koneksi, "UPDATE
                                                            tr_spk_upah_tc
                                                        SET
                                                            StatusSpkUpahTc = 'a'
                                                        WHERE
                                                            StatusSpkUpahTc = 'b' AND
                                                            IdSpkUpahHd = '" . $IdSpkUpahHd . "'      
                                                        ");

                $gagal_q8 = mysqli_query($koneksi, "UPDATE
                                                            tr_task_hd
                                                        SET
                                                            StatusTaskHd = 'a',
                                                            DoneBy = null,
                                                            DoneDate = null
                                                        WHERE
                                                            StatusTaskHd = 'c' AND
                                                            IdTaskHd = '" . $IdTaskHd . "'
                                                    ");


                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Approval gagal, Silahkan ulangi kembali3',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Approval gagal, Silahkan ulangi kembali4',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Task nomor ' . $IdTaskHd . ' sudah tidak aktif lagi.. silahkan refresh browser dan kembali ke task list',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle fa-beat"></i> Silahkan proses transaksi ini melalui task yang tersedia pada my task !',
    );
}

echo json_encode($response);
