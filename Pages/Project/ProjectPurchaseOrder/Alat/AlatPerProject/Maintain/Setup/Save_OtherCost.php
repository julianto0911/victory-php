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


include('../../../../../../../Connection/DbaConnection.php');
include('../../../../../../../Library/inc.session.php');
include('../../../../../../../Function/DateToIndo.php');
include('../../../../../../../Function/TglMysql_Vuk.php');
include('../../../../../../../Function/Enkripsi/function.php');
include('../../../../../../../Function/DatePendek.php');
include('../../../../../../../Function/NotifTelegramVuk.php');



$PakaiRap_FormAddCost  = mysqli_real_escape_string($koneksi, trim($_POST['PakaiRap_FormAddCost']));

//default
$IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['IdProject_Default_FormAddCost']));
$IdSpkAlatbeliHd = mysqli_real_escape_string($koneksi, trim($_POST['IdPoHd_Default_FormAddCost']));
$Asal = mysqli_real_escape_string($koneksi, trim($_POST['Asal_FormAddCost']));
$IdTrRapHd = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAddCost']));

//tele
$TelegramNotif = mysqli_real_escape_string($koneksi, trim($_POST['TelegramNotif_FormAddCost']));
$NmProject = mysqli_real_escape_string($koneksi, trim($_POST['NmProject_FormAddCost']));

//content
$IdGeneralCost_FormAddCost = mysqli_real_escape_string($koneksi, trim($_POST['IdGeneralCost_FormAddCost']));
$JumlahBiayaKotor_FormAddCost = mysqli_real_escape_string($koneksi, trim($_POST['JumlahBiayaKotor_FormAddCost']));
$IdTax_FormAddCost = mysqli_real_escape_string($koneksi, trim($_POST['IdTax_FormAddCost']));  //inppn
$PakaiRap_FormAddCost = mysqli_real_escape_string($koneksi, trim($_POST['PakaiRap_FormAddCost']));
$Ket_FormAddCost = mysqli_real_escape_string($koneksi, trim($_POST['Ket_FormAddCost']));

$NilaiValidasi_FormAddCost = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_FormAddCost']));

$IdPph_FormAddCost =  mysqli_real_escape_string($koneksi, trim($_POST['IdPph_FormAddCost']));

//echo 'IdTrRapHd = ' . $IdTrRapHd;

if ($IdTrRapHd == 'NoRap') {
    $NilaiValidasi_FormAddCost_cek = 1;
    $TotalSummary_FormAddCost = 1;
    $TotalThisOrder_FormAddCost = $JumlahBiayaKotor_FormAddCost;
    $KdMsCoaProjectDt_FormAddCost = 1;
} else {
    $NilaiValidasi_FormAddCost_cek = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasi_FormAddCost']));
    $TotalSummary_FormAddCost = mysqli_real_escape_string($koneksi, trim($_POST['TotalSummary_FormAddCost']));
    $TotalThisOrder_FormAddCost = mysqli_real_escape_string($koneksi, trim($_POST['TotalThisOrder_FormAddCost']));
    $KdMsCoaProjectDt_FormAddCost = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_FormAddCost']));
}

/*
    echo 'IdGeneralCost_FormAddCost = '.$IdGeneralCost_FormAddCost.'<br>';
    echo 'JumlahBiayaKotor_FormAddCost = '.$JumlahBiayaKotor_FormAddCost.'<br>';
    echo 'IdTax_FormAddCost = '.$IdTax_FormAddCost.'<br>';
    echo 'TotalSummary_FormAddCost = '.$TotalSummary_FormAddCost.'<br>';
    echo 'TotalThisOrder_FormAddCost = '.$TotalThisOrder_FormAddCost.'<br>';
    echo 'KdMsCoaProjectDt_FormAddCost = '.$KdMsCoaProjectDt_FormAddCost.'<br>';
*/

//echo 'NilaiValidasi_FormAddCost_cek = ' . $NilaiValidasi_FormAddCost_cek;

if ($NilaiValidasi_FormAddCost_cek == 1) {
    if ($IdGeneralCost_FormAddCost != 'null' and $JumlahBiayaKotor_FormAddCost != '' and $IdTax_FormAddCost != 'null' and $IdPph_FormAddCost != 'null'  and $TotalSummary_FormAddCost != '' and $TotalThisOrder_FormAddCost != '' and $KdMsCoaProjectDt_FormAddCost != '') {
        if ($JumlahBiayaKotor_FormAddCost == $TotalThisOrder_FormAddCost) {
            if ($TotalSummary_FormAddCost >= 0) {
                //cek id ppn sama
                //cek ppn dan pph harus sama
                $q4 = mysqli_query($koneksi, "SELECT
                                                    IdPpn AS IdPpnBefore
                                                FROM
                                                    tr_spk_maintainalat_dt
                                                WHERE
                                                    IdSpkMainAlatHd = '$IdSpkAlatbeliHd'
                                            ");
                $data_q4 = mysqli_fetch_assoc($q4);
                $IdPpnBefore = $data_q4['IdPpnBefore'];

                if ($IdPpnBefore == $IdTax_FormAddCost or $IdGeneralCost_FormAddCost == 100) {





                    //cek apa status po alat masih tr_spk_alatbeli_hd == a
                    $q1 = mysqli_query($koneksi, "SELECT
                                                    StatusSpkAlatMainHd
                                                FROM
                                                    tr_spk_maintainalat_hd
                                                WHERE
                                                    IdSpkMainAlatHd  = '" . $IdSpkAlatbeliHd . "'
                                                ");
                    $data_q1 = mysqli_fetch_array($q1);
                    $StatusSpkAlatbeliHd = $data_q1['StatusSpkAlatMainHd'];

                    if ($StatusSpkAlatbeliHd == 'a') {
                        //cek apa sudah ada kode biaya yang sama tr_alat_cost_dt
                        $q2 = mysqli_query($koneksi, "SELECT
                                                            IdAlatCostDt 
                                                        FROM
                                                            tr_alat_cost_dt
                                                        WHERE
                                                            IdSpkAlatbeliHd = '" . $IdSpkAlatbeliHd . "' AND
                                                            IdGeneralCost = '" . $IdGeneralCost_FormAddCost . "'
                                                    ");
                        $ada_q2 = mysqli_num_rows($q2);

                        if ($ada_q2 == 0) {
                            //menghitung nilai PPN
                            $qPpn = mysqli_query($koneksi, "SELECT
                                                                        NilaiTax AS PersenPpn,
                                                                        PotPut AS PotPutPpn
                                                                    FROM
                                                                        ms_tax
                                                                    WHERE
                                                                        ms_tax.IdTax = '" . $IdTax_FormAddCost . "'
                                                                    ");
                            $data_qPpn = mysqli_fetch_array($qPpn);
                            $PersenPpn = $data_qPpn['PersenPpn'];
                            $NilaiPpn_dba = ($JumlahBiayaKotor_FormAddCost * $PersenPpn) / 100;

                            $PotPutPpn = $data_qPpn['PotPutPpn'];

                            if ($PotPutPpn == 'potong') {
                                $NilaiPpn = 0 - $NilaiPpn_dba;
                            } else if ($PotPutPpn == 'pungut') {
                                $NilaiPpn = $NilaiPpn_dba;
                            }

                            //menghitung nilai pph
                            $qPph = mysqli_query($koneksi, "SELECT
                                                                        NilaiTax AS PersenPph,
                                                                        PotPut AS PotPutPph
                                                                    FROM
                                                                        ms_tax
                                                                    WHERE
                                                                        ms_tax.IdTax = '" . $IdPph_FormAddCost . "'
                                                                    ");

                            $data_qPph = mysqli_fetch_array($qPph);
                            $PersenPph = $data_qPph['PersenPph'];
                            $NilaiPph_dba = ($JumlahBiayaKotor_FormAddCost * $PersenPph) / 100;

                            $PotPutPph = $data_qPph['PotPutPph'];

                            if ($PotPutPph == 'potong') {
                                $NilaiPph = 0 - $NilaiPph_dba;
                            } else if ($PotPutPph == 'pungut') {
                                $NilaiPph = $NilaiPph_dba;
                            }



                            $JumlahTax = $NilaiPpn;
                            $JumlahBersih = $JumlahTax + $JumlahBiayaKotor_FormAddCost + $NilaiPph;


                            $q3 = mysqli_query($koneksi, "INSERT INTO
                                                                tr_alat_cost_dt
                                                                (IdSpkAlatbeliHd, IdGeneralCost, JumlahKotor, IdTax, JumlahTax, IdPph, NilaiPph, JumlahBersih, StatusCostDt, KetCostDt, KdMsCoaProjectDt)
                                                                VALUES
                                                                ('" . $IdSpkAlatbeliHd . "', '" . $IdGeneralCost_FormAddCost . "', '" . $JumlahBiayaKotor_FormAddCost . "', '" . $IdTax_FormAddCost . "', '" . $JumlahTax . "', '" . $IdPph_FormAddCost . "', '" . $NilaiPph . "', '" . $JumlahBersih . "', 'a', '" . $Ket_FormAddCost . "', '" . $KdMsCoaProjectDt_FormAddCost . "')
                                                            ");

                            if ($q3) {
                                ob_start();
                                include "View_IsiPoBeli.php";
                                $html = ob_get_contents();
                                ob_end_clean();

                                $response = array(
                                    'status' => 'sukses',
                                    'pesan' => '<i class="fa-regular fa-circle-check text-success"></i> Transaksi terakhir @ ' . date("Y-m-d H:i:s") . ' : <br>
                                                    Cost sebesar ' . number_format($JumlahBersih) . ' berhasil ditambahkan pada PO ini',
                                    'html' => $html
                                );
                            } else {
                                $data_q3 = mysqli_query($koneksi, "DELETE FROM
                                                                            tr_alat_cost_dt
                                                                        WHERE
                                                                            tr_alat_cost_dt = '" . $IdSpkAlatbeliHd . "' AND
                                                                            IdGeneralCost = '" . $IdGeneralCost_FormAddCost . "' AND
                                                                            JumlahKotor = '" . $JumlahBiayaKotor_FormAddCost . "' AND
                                                                            IdTax = '" . $IdTax_FormAddCost . "' AND
                                                                            JumlahTax = '" . $JumlahTax . "' AND
                                                                            JumlahBersih = '" . $JumlahBersih . "' AND
                                                                            StatusCostDt = 'a' AND
                                                                            KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_FormAddCost . "' 
                                                                    ");
                                $response = array(
                                    'status' => 'gagal',
                                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Penambahan cost gagal, silahkan ulangi kembali !',
                                );
                            }
                        } else {
                            $response = array(
                                'status' => 'gagal',
                                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Biaya yang sama sudah ada dalam PO ini !',
                            );
                        }
                    } else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Insert cost gagal karena status po ini sudah berubah. Silhakan rfresh browser anda !',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> PPN Harus sama dalam 1 SPK !',
                    );
                }
            } else {
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Tidak ada budget untuk item ini !',
                );
            }
        } else {
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Validasi gagal, Silahkan validasi ulang !',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan isi data yang tersedia !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Silahkan validasi lebih dulu !',
    );
}

echo json_encode($response);
