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


$LanjutBudget = mysqli_real_escape_string($koneksi, trim($_POST['a_LanjutBudget']));
$LanjutCop = mysqli_real_escape_string($koneksi, trim($_POST['a_LanjutCop']));

if ($LanjutBudget == 'Oke' and $LanjutCop == 'Oke') {
    //default
    $IdProjectDefault = mysqli_real_escape_string($koneksi, trim($_POST['a_IdProject']));
    $IdDraftHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdSpkSubkonHd']));  //IdSpkSubkonHd
    $AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['a_AsalTransaksi']));
    $IdTaskHd = mysqli_real_escape_string($koneksi, trim($_POST['a_IdTaskHd']));
    $TabWindow = 2;
    $PakaiRap = mysqli_real_escape_string($koneksi, trim($_POST['a_PakaiRap']));

    //content
    $JumlahData = mysqli_real_escape_string($koneksi, trim($_POST['JumlahData']));
    $MaxRev  = mysqli_real_escape_string($koneksi, trim($_POST['a_MaxRev']));

    //cek dulu status  tr_spk_subkon_hd == c
    $q1 = mysqli_query($koneksi, "SELECT
                                        *
                                    FROM
                                        tr_spk_subkon_hd
                                    WHERE
                                        IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                        IdProject= '" . $IdProjectDefault . "'
                                ");
    $data_q1 = mysqli_fetch_assoc($q1);

    $IdDraftHdAsli = $data_q1['IdDraftHd'];
    $TglSpkSubkonHd = $data_q1['TglSpkSubkonHd'];
    $IdSupplier = $data_q1['IdSupplier'];
    $KdMsCoaProjectHd = $data_q1['KdMsCoaProjectHd'];
    $NmPekerjaanSubkonHd = $data_q1['NmPekerjaanSubkonHd'];
    $TglMulaiSubkonHd = $data_q1['TglMulaiSubkonHd'];
    $TglSelesaiSubkonHd = $data_q1['TglSelesaiSubkonHd'];
    $Retensi = $data_q1['Retensi'];
    $KetSubkonHd = $data_q1['KetSubkonHd'];

    $TotalDpp = $data_q1['TotalDpp'];
    $TotalPpn = $data_q1['TotalPpn'];
    $TotalPph = $data_q1['TotalPph'];
    $TotalPembulatan = $data_q1['TotalPembulatan'];
    $TotalSubkonHd = $data_q1['TotalSubkonHd'];
    $StatusSubkonHd = $data_q1['StatusSubkonHd'];
    $LastUpdateBy = $data_q1['LastUpdateBy'];
    $LastUpdateDate = $data_q1['LastUpdateDate'];
    $PostBy = $data_q1['PostBy'];
    $PostDate = $data_q1['PostDate'];

    $ApproveBy = $data_q1['ApproveBy'];
    $ApproveDate = $data_q1['ApproveDate'];
    $CloseInputBy = $data_q1['CloseInputBy'];
    $CloseInputDate = $data_q1['CloseInputDate'];
    $CloseApproveBy = $data_q1['CloseApproveBy'];
    $CloseApproveDate = $data_q1['CloseApproveDate'];
    $IdTrRapHd = $data_q1['IdTrRapHd'];

    if ($StatusSubkonHd == 'c' or $StatusSubkonHd == 'b' ) {
        /*
        echo '$MaxRev = '.$MaxRev.'<br>';
        echo '$IdDraftHd = '.$IdDraftHd.'<br>';
        echo '$IdDraftHdAsli = '.$IdDraftHdAsli.'<br>';
        echo '$TglSpkSubkonHd = '.$TglSpkSubkonHd.'<br>';
        echo '$IdProjectDefault = '.$IdProjectDefault.'<br>';
        echo '$IdSupplier = '.$IdSupplier.'<br>';
        echo '$KdMsCoaProjectHd = '.$KdMsCoaProjectHd.'<br>';
        echo '$NmPekerjaanSubkonHd = '.$NmPekerjaanSubkonHd.'<br>';
        
         echo '$TglMulaiSubkonHd = '.$TglMulaiSubkonHd.'<br>';
          echo '$TglSelesaiSubkonHd = '.$TglSelesaiSubkonHd.'<br>';
           echo '$Retensi = '.$Retensi.'<br>';
            echo '$KetSubkonHd = '.$KetSubkonHd.'<br>';
             echo '$TotalDpp = '.$TotalDpp.'<br>';
             echo '$TotalPpn = '.$TotalPpn.'<br>';
             echo '$TotalPph = '.$TotalPph.'<br>';
              echo '$TotalSubkonHd = '.$TotalSubkonHd.'<br>';
              echo '$IdTrRapHd = '.$IdTrRapHd.'<br>';
              
              echo '$LastUpdateBy = '.$LastUpdateBy.'<br>';
              echo '$LastUpdateDate = '.$LastUpdateDate.'<br>';
              echo '$PostBy = '.$PostBy.'<br>';
              echo '$PostDate = '.$PostDate.'<br>';
              echo '$ApproveBy = '.$ApproveBy.'<br>';
              echo '$ApproveDate = '.$ApproveDate.'<br>';
            */
        
        //input ke tr_spk_subkon_rev_hd status a
        $q2 = mysqli_query($koneksi, "INSERT INTO
                                        tr_spk_subkon_rev_hd
                                        (RevKe, IdSpkSubkonHd, TglSpkSubkonHd, IdProject, IdSupplier, KdMsCoaProjectHd, NmPekerjaanSubkonHd, TglMulaiSubkonHd, TglSelesaiSubkonHd, Retensi, KetSubkonHd, TotalDpp, TotalPpn, TotalPph, TotalSubkonHd, StatusSubkonHd, LastUpdateBy, LastUpdateDate,  ApproveBy, ApproveDate, IdTrRapHd)
                                        VALUES
                                        ('$MaxRev', '$IdDraftHd', '" . $TglSpkSubkonHd . "', '" . $IdProjectDefault . "', '" . $IdSupplier . "', '" . $KdMsCoaProjectHd . "', '" . $NmPekerjaanSubkonHd . "', '" . $TglMulaiSubkonHd . "', '" . $TglSelesaiSubkonHd . "', '" . $Retensi . "', '" . $KetSubkonHd . "', '" . $TotalDpp . "', '" . $TotalPpn . "', '" . $TotalPph . "', '" . $TotalSubkonHd . "', 'a','" . $LastUpdateBy . "', '" . $LastUpdateDate . "', '" . $ApproveBy . "', '" . $ApproveDate . "', '" . $IdTrRapHd . "')
                                   ");

        if ($q2) {
            $LanjutQ2 = 'Oke';
        } else {
            $LanjutQ2 = 'NotOke';
        }
        
        //echo '$LanjutQ2 = '.$LanjutQ2;

        if ($LanjutQ2 == 'Oke') {
            //input _spk_subkon_rev_dt  status a
            $q3 = mysqli_query($koneksi, "SELECT
                                                *
                                            FROM
                                                tr_spk_subkon_dt
                                            WHERE
                                                IdSpkSubkonHd = '" . $IdDraftHd . "'
                                        ");
            $JumlahDataQ3 = mysqli_num_rows($q3);
            $BerhasilQ4 = 0;

            while ($data_q3 = mysqli_fetch_assoc($q3)) {
                $IdSpkSubkonDt  = $data_q3['IdSpkSubkonDt'];
                $IdSpkSubkonHd = $data_q3['IdSpkSubkonHd'];
                $KdPekerjaanSubkonDt = $data_q3['KdPekerjaanSubkonDt'];
                $NmPekerjaanSubkonDt = $data_q3['NmPekerjaanSubkonDt'];
                $TypePekerjaan = $data_q3['TypePekerjaan'];

                $UraianSubkonDt = $data_q3['UraianSubkonDt'];
                $IdMsSatuanSubkonDt = $data_q3['IdMsSatuanSubkonDt'];
                $VolSubkonDt = $data_q3['VolSubkonDt'];
                $VolLap = $data_q3['VolLap'];
                $DppSatuan = $data_q3['DppSatuan'];

                $AllTotalSubkonDt = $data_q3['AllTotalSubkonDt'];
                $KdMsCoaProjectDtSubkonDt = $data_q3['KdMsCoaProjectDtSubkonDt'];
                $LastInputBy = $data_q3['LastInputBy'];
                $LastInputDate = $data_q3['LastInputDate'];

                $IdPpn = $data_q3['IdPpn'];
                $IdPph = $data_q3['IdPph'];
                $NilaiPpn = $data_q3['NilaiPpn'];
                $NilaiPph = $data_q3['NilaiPph'];
                $UrutanCek = $data_q3['Urutan'];
                
                if($UrutanCek == ''){
                     $Urutan = 0;
                }
                else {
                    $Urutan = $UrutanCek;
                }
                

                $Rev = $data_q3['Rev'];
                
                
                

                $q4 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_spk_subkon_rev_dt
                                                    (Rev, IdSpkSubkonDt, IdSpkSubkonHd, KdPekerjaanSubkonDt, NmPekerjaanSubkonDt, TypePekerjaan, UraianSubkonDt, IdMsSatuanSubkonDt, VolSubkonDt, VolLap, DppSatuan, AllTotalSubkonDt, KdMsCoaProjectDtSubkonDt, StatusSubkonDt, LastInputBy, LastInputDate, IdPpn, IdPph, NilaiPpn, NilaiPph, Urutan)
                                                    VALUES
                                                    ('" . $MaxRev . "', '" . $IdSpkSubkonDt . "', '" . $IdDraftHd . "', '" . $KdPekerjaanSubkonDt . "', '" . $NmPekerjaanSubkonDt . "', '" . $TypePekerjaan . "', '" . $UraianSubkonDt . "', '" . $IdMsSatuanSubkonDt . "', '" . $VolSubkonDt . "', '" . $VolLap . "', '" . $DppSatuan . "', '" . $AllTotalSubkonDt . "', '" . $KdMsCoaProjectDtSubkonDt . "', 'a', '" . $LastInputBy . "', '" . $LastInputDate . "', '" . $IdPpn . "', '" . $IdPph . "', '" . $NilaiPpn . "', '" . $NilaiPph . "', '" . $Urutan . "')
                                            ");
                if ($q4) {
                    $BerhasilQ4++;
                }
            }
                

            if ($JumlahDataQ3 == $BerhasilQ4) {
                //update  tr_spk_subkon_dt ke data baru
                $BerhasilQ7 = 0;

                $Gt_Dpp_New = 0;
                $Gt_Ppn_New = 0;
                $Gt_Pph_New = 0;
                $Gt_All_New = 0;

                for ($i = 0; $i < $JumlahData; $i++) {
                    $IdSpkSubkonDt = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonDt-' . $i]));

                    $VolNewKotor = mysqli_real_escape_string($koneksi, trim($_POST['VolNew-' . $i]));
                    $VolNewKotor1 = trim(preg_replace("/[^0-9,]/", "", $VolNewKotor), ".,");
                    $VolNew = trim(preg_replace("/[,]/", ".", $VolNewKotor1), ".,");

                    $PriceNewKotor = mysqli_real_escape_string($koneksi, trim($_POST['PriceNew-' . $i]));
                    $PriceNewKotor1 = trim(preg_replace("/[^0-9,]/", "", $PriceNewKotor), ".,");
                    $PriceNew = trim(preg_replace("/[,]/", ".", $PriceNewKotor1), ".,");

                    $TotalDppNew = $VolNew * $PriceNew;


                    //PPN New
                    $q5 = mysqli_query($koneksi, "SELECT
                                                        tr_spk_subkon_dt.IdPpn AS IdPpnNew,
                                                        ms_tax.NilaiTax AS PersenPpnNew
                                                    FROM
                                                        tr_spk_subkon_dt,
                                                        ms_tax
                                                    WHERE
                                                        tr_spk_subkon_dt.IdSpkSubkonDt = '" . $IdSpkSubkonDt . "' AND
                                                        tr_spk_subkon_dt.IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                        ms_tax.IdTax = tr_spk_subkon_dt.IdPpn
                                                ");
                    $data_q5 = mysqli_fetch_assoc($q5);
                    $IdPpnNew = $data_q5['IdPpnNew'];
                    $PersenPpnNew = $data_q5['PersenPpnNew'];
                    $NilaiPpnNew = ($TotalDppNew * $PersenPpnNew) / 100;

                    //PPH NEW
                    $q6 = mysqli_query($koneksi, "SELECT
                                                        tr_spk_subkon_dt.IdPph AS IdPphNew,
                                                        ms_tax.NilaiTax AS PersenPphNew
                                                    FROM
                                                        tr_spk_subkon_dt,
                                                        ms_tax
                                                    WHERE
                                                        tr_spk_subkon_dt.IdSpkSubkonDt = '" . $IdSpkSubkonDt . "' AND
                                                        tr_spk_subkon_dt.IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                        ms_tax.IdTax = tr_spk_subkon_dt.IdPph
                                                ");
                    $data_q6 = mysqli_fetch_assoc($q6);
                    $IdPphNew = $data_q6['IdPphNew'];
                    $PersenPphNew = $data_q6['PersenPphNew'];
                    $NilaiPphNew = 0 - (($TotalDppNew * $PersenPphNew) / 100);

                    //UPDATE tr_spk_subkon_dt
                    $q7 = mysqli_query($koneksi, "UPDATE
                                                        tr_spk_subkon_dt
                                                    SET
                                                        VolLap = '" . $VolNew . "',
                                                        DppSatuan = '" . $PriceNew . "',
                                                        AllTotalSubkonDt = '" . $TotalDppNew . "',
                                                        NilaiPpn = '" . $NilaiPpnNew . "',
                                                        NilaiPph = '" . $NilaiPphNew . "',
                                                        Rev = '" . ($MaxRev + 1) . "'
                                                    WHERE
                                                        IdSpkSubkonDt = '" . $IdSpkSubkonDt . "' AND 
                                                        IdSpkSubkonHd = '" . $IdDraftHd . "' AND 
                                                        Rev = '" . $MaxRev . "'
                                                ");

                    //gt
                    $Gt_Dpp_New = $Gt_Dpp_New +  $TotalDppNew;
                    $Gt_Ppn_New = $Gt_Ppn_New +  $NilaiPpnNew;
                    $Gt_Pph_New = $Gt_Pph_New +  $NilaiPphNew;


                    if ($q7) {
                        $BerhasilQ7++;
                    }
                }

                $Gt_All_New = $Gt_Dpp_New +  $Gt_Ppn_New + $Gt_Pph_New;

                if ($BerhasilQ7 == $JumlahDataQ3) {
                    //update tr_spk_subkon_hd c --> f
                    $q8 = mysqli_query($koneksi, "UPDATE
                                                        tr_spk_subkon_hd
                                                    SET
                                                        TotalDpp = '" . $Gt_Dpp_New . "',
                                                        TotalPpn = '" . $Gt_Ppn_New . "',
                                                        TotalPph = '" . $Gt_Pph_New . "',
                                                        TotalSubkonHd = '" . $Gt_All_New . "',
                                                        StatusSubkonHd = 'f',
                                                        Rev = '" . ($MaxRev + 1) . "'
                                                    WHERE
                                                       IdSpkSubkonHd  = '" . $IdDraftHd . "' AND
                                                       IdProject = '" . $IdProjectDefault . "' AND
                                                       Rev = '" . $MaxRev . "'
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
                                        SPK Addendum ke ' . ($MaxRev + 1) . ' berhasil dibuat .',
                            'html' => $html
                        );
                    } else {
                        $response = array(
                            'status' => 'gagal',
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Save data gagal, Silahkan ulangi kembali 1!',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Save data gagal, Silahkan ulangi kembali 2!',
                    );
                }
            } else {
                //gagal q4
                $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_spk_subkon_rev_hd
                                                    WHERE
                                                        RevKe = '" . $MaxRev . "' AND
                                                        IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                        IdProject = '" . $IdProjectDefault . "' AND
                                                        TotalDpp = '" . $TotalDpp . "' AND
                                                        TotalPpn = '" . $TotalPpn . "' AND
                                                        TotalPph = '" . $TotalPph . "' AND
                                                        TotalSubkonHd = '" . $TotalSubkonHd . "' AND
                                                        StatusSubkonHd = 'a'
                                                    ");

                $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_spk_subkon_rev_dt
                                                    WHERE
                                                        Rev = '" . $MaxRev . "' AND
                                                        IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                        StatusSubkonDt = 'a' 
                                                    ");

                
                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Save data gagal, Silahkan ulangi kembali 4!',
                );
            }
        } else {
            //gagal q2
            $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_spk_subkon_rev_hd
                                                WHERE
                                                    RevKe = '" . $MaxRev . "' AND
                                                    IdSpkSubkonHd = '" . $IdDraftHd . "' AND
                                                    IdSpkSubkonHd = '" . $IdDraftHdAsli . "' AND
                                                    IdProject = '" . $IdProjectDefault . "' AND
                                                    TotalDpp = '" . $TotalDpp . "' AND
                                                    TotalPpn = '" . $TotalPpn . "' AND
                                                    TotalPph = '" . $TotalPph . "' AND
                                                    TotalSubkonHd = '" . $TotalSubkonHd . "' AND
                                                    InputBy = '" . $UserId . "' and
                                                    StatusSubkonHd = 'a'
                                                ");
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Save data gagal, Silahkan ulangi kembali 51!',
            );
        }
    } else {
        $response = array(
            'status' => 'gagal',
            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> save data gagal karena status spk sudah berubah !',
        );
    }
} else {
    $response = array(
        'status' => 'gagal',
        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Validasi gagal !',
    );
}


echo json_encode($response);
