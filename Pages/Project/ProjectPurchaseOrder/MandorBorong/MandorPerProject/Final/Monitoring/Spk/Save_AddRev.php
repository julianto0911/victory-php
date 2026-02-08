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
$LanjutOpname = mysqli_real_escape_string($koneksi, trim($_POST['a_LanjutOpname']));
$LanjutPerubahan = mysqli_real_escape_string($koneksi, trim($_POST['a_LanjutPerubahan']));

if ($LanjutBudget == 'Oke' and $LanjutCop == 'Oke' and $LanjutOpname == 'Oke' and $LanjutPerubahan == 'Oke') {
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
                                        tr_spk_upah_hd
                                    WHERE
                                        IdSpkUpahHd = '" . $IdDraftHd . "' AND
                                        IdProject= '" . $IdProjectDefault . "' AND
                                        StatusSpkUpahHd in('c','d')
                                    ");
    $data_q1 = mysqli_fetch_assoc($q1);

    $IdDraftHdAsli = $data_q1['IdSpkUpahHd']; //Id Lama
    $TglSpkSubkonHd = $data_q1['TglCreateSpkUpahHd'];
    $IdJenisPekerjaan  = $data_q1['IdJenisPekerjaan'];
    $NmPekerjaanSubkonHd = $data_q1['NmPekerjaan'];
    $IdSupplier = $data_q1['IdMandor'];
    $Retensi = $data_q1['Retensi'];
    $JumlahPekerja = $data_q1['JumlahPekerja'];
    $TglMulaiSubkonHd = $data_q1['TglMulai'];

    $TglSelesaiSubkonHd = $data_q1['TglSelesai'];
    $TotalSubkonHd = $data_q1['TotalSpk'];
    $SpkUtama = $data_q1['SpkUtama'];
    $StatusSubkonHd = $data_q1['StatusSpkUpahHd'];
    $KdMsCoaProjectHd = $data_q1['KdMsCoaProjectHd'];
    $KetSubkonHd = $data_q1['KetSpkUpahHd'];
    $LastUpdateBy = $data_q1['lastUpdateBy'];
    $LastUpdateDate = $data_q1['LastUpdateDate'];
    $TaxConfirmBy = $data_q1['TaxConfirmBy'];

    $TaxConfirmDate = $data_q1['TaxConfirmDate'];
    $PostBy = $data_q1['PostBy'];
    $PostDate = $data_q1['PostDate'];
    $ApproveBy = $data_q1['ApproveBy'];
    $ApproveDate = $data_q1['ApproveDate'];
    $CloseInputBy = $data_q1['CloseInputBy'];
    $CloseInputDate = $data_q1['CloseInputDate'];
    $CloseApproveBy = $data_q1['CloseApproveBy'];
    $CloseApproveDate = $data_q1['CloseApproveDate'];
    $IdKetentuan = $data_q1['IdKetentuan'];

    $IdPpn = $data_q1['IdPpn'];
    $IdPph = $data_q1['IdPph'];
    $TotalPpn = $data_q1['NilaiPpn'];
    $TotalPph = $data_q1['NilaiPph'];
    $TotalDpp = $data_q1['DppSpk'];

    //echo '$IdDraftHd = ' . $IdDraftHd;

    if ($StatusSubkonHd == 'c' or  $StatusSubkonHd == 'd') {
        
        
        $q2 = mysqli_query($koneksi, "INSERT INTO 
                                            tr_spk_upah_rev_hd 
                                        VALUES
                                            (NULL,'$MaxRev','$IdDraftHd','$TglSpkSubkonHd','$IdJenisPekerjaan','$NmPekerjaanSubkonHd','$IdSupplier','$Retensi','$JumlahPekerja','$TglMulaiSubkonHd'
                                            ,'$TglSelesaiSubkonHd','$TotalSubkonHd','$SpkUtama','a','$IdProjectDefault','$KdMsCoaProjectHd','$KetSubkonHd','$LastUpdateBy','$LastUpdateDate','$TaxConfirmBy'
                                            ,'$TaxConfirmDate','$PostBy','$PostDate','$ApproveBy','$ApproveDate',NULL,NULL,NULL,NULL,'$IdKetentuan'
                                            ,'$IdPpn','$IdPph','$TotalPpn','$TotalPph','$TotalDpp')
                                    ");
        
         
        
        if ($q2) {
            $LanjutQ2 = 'Oke';
        } else {
            $LanjutQ2 = 'NotOke';
        }
        
        
        
        if ($LanjutQ2 == 'Oke') {
            //input tr_spk_upah_rev_dt  status a
            $q3 = mysqli_query($koneksi, "SELECT
                                                *
                                            FROM
                                                tr_spk_upah_dt
                                            WHERE
                                                IdSpkUpahHd = '" . $IdDraftHd . "' AND
                                                StatusSpkUpahDt = 'b'
                                        ");
            $JumlahDataQ3 = mysqli_num_rows($q3);
            $BerhasilQ4 = 0;

            while ($data_q3 = mysqli_fetch_assoc($q3)) {
                $IdSpkUpahDt  = $data_q3['IdSpkUpahDt'];
                $IdSpkUpahHd = $data_q3['IdSpkUpahHd'];
                $KdPekerjaan = $data_q3['KdPekerjaan'];
                $NmPekerjaan = $data_q3['NmPekerjaan'];
                $UraianPekerjaan = $data_q3['UraianPekerjaan'];
                $IdMsItemSat = $data_q3['IdMsItemSat'];
                $Volume = $data_q3['Volume'];
                $HargaSatuan = $data_q3['HargaSatuan'];
                $Subtotal = $data_q3['Subtotal'];
                $IdTrRapHd = $data_q3['IdTrRapHd'];

                $KdMsCoaProjectDt = $data_q3['KdMsCoaProjectDt'];
                $StatusSpkUpahDt = $data_q3['StatusSpkUpahDt'];
                $UrutanDalamGroupCek  = $data_q3['UrutanDalamGroup'];
                $LastUpdateBy = $data_q3['LastUpdateBy'];
                $LastUpdateDate = $data_q3['LastUpdateDate'];
                $RevisiKe = $data_q3['RevisiKe'];
                
                if($UrutanDalamGroupCek == ''){
                    $UrutanDalamGroup = 0;
                }
                else {
                     $UrutanDalamGroup = $UrutanDalamGroupCek;
                }


                //INSERT TO 
                $q4 = mysqli_query($koneksi, "INSERT INTO
                                                    tr_spk_upah_rev_dt
                                                    VALUES
                                                    (NULL, '" . $MaxRev . "', '" . $IdSpkUpahDt . "', '" . $IdDraftHd . "', '" . $KdPekerjaan . "', 
                                                    '" . $NmPekerjaan . "', '" . $UraianPekerjaan . "', '" . $IdMsItemSat . "', '" . $Volume . "', '" . $HargaSatuan . "', '" . $Subtotal . "', 
                                                    '" . $IdTrRapHd . "', '" . $KdMsCoaProjectDt . "', 'a', '" . $UrutanDalamGroup . "', '" . $LastUpdateBy . "', 
                                                    '" . $LastUpdateDate . "')
                                            ");

                if ($q4) {
                    $BerhasilQ4++;
                }
            }

            if ($JumlahDataQ3 == $BerhasilQ4) {
                //update  tr_spk_upah_dt ke data baru
                $BerhasilQ7 = 0;

                $Gt_Dpp_New = 0;
                $Gt_All_New = 0;

                for ($i = 0; $i < $JumlahData; $i++) {
                    $IdSpkUpahDt = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkSubkonDt-' . $i]));

                    $VolNewKotor = mysqli_real_escape_string($koneksi, trim($_POST['VolNew-' . $i]));
                    $VolNewKotor1 = trim(preg_replace("/[^0-9,]/", "", $VolNewKotor), ".,");
                    $Volume = trim(preg_replace("/[,]/", ".", $VolNewKotor1), ".,");

                    $PriceNewKotor = mysqli_real_escape_string($koneksi, trim($_POST['PriceNew-' . $i]));
                    $PriceNewKotor1 = trim(preg_replace("/[^0-9,]/", "", $PriceNewKotor), ".,");
                    $HargaSatuan = trim(preg_replace("/[,]/", ".", $PriceNewKotor1), ".,");

                    $Subtotal = $Volume * $HargaSatuan;

                    //UPDATE tr_spk_upah_dt
                    $q7 = mysqli_query($koneksi, "UPDATE
                                                        tr_spk_upah_dt
                                                    SET
                                                        Volume = '" . $Volume . "',
                                                        HargaSatuan = '" . $HargaSatuan . "',
                                                        Subtotal = '" . $Subtotal . "',
                                                        LastUpdateBy = '" . $UserId . "',
                                                        LastUpdateDate = now(),
                                                        RevisiKe = '" . ($MaxRev + 1) . "'
                                                    WHERE
                                                        IdSpkUpahDt = '" . $IdSpkUpahDt . "' AND 
                                                        IdSpkUpahHd = '" . $IdDraftHd . "' AND 
                                                        RevisiKe = '" . $MaxRev . "' AND
                                                        StatusSpkUpahDt = 'b'
                                                ");

                    //gt
                    $Gt_Dpp_New = $Gt_Dpp_New +  $Subtotal;


                    if ($q7) {
                        $BerhasilQ7++;
                    }
                }





                //echo 'BerhasilQ7 = ' . $BerhasilQ7 . '<br>';
                //echo 'JumlahDataQ3 = ' . $JumlahDataQ3 . '<br>';

                if ($BerhasilQ7 == $JumlahDataQ3) {
                    //mangambil nilai ppn dan pph
                    //PPN New
                    $q5 = mysqli_query($koneksi, "SELECT
                                                        ms_tax.NilaiTax AS PersenPpnNew
                                                    FROM
                                                        ms_tax
                                                    WHERE
                                                        ms_tax.IdTax = '" . $IdPpn . "'
                                                ");
                    $data_q5 = mysqli_fetch_assoc($q5);
                    $PersenPpnNew = $data_q5['PersenPpnNew'];
                    $NilaiPpnNew = ($Gt_Dpp_New * $PersenPpnNew) / 100;

                    //PPH New
                    $q6 = mysqli_query($koneksi, "SELECT
                                                        ms_tax.NilaiTax AS PersenPphNew
                                                    FROM
                                                        ms_tax
                                                    WHERE
                                                        ms_tax.IdTax = '" . $IdPph . "'
                                                ");
                    $data_q6 = mysqli_fetch_assoc($q6);
                    $PersenPphNew = $data_q6['PersenPphNew'];
                    $NilaiPphNew = 0 - (($Gt_Dpp_New * $PersenPphNew) / 100);


                    $Gt_All_New = $Gt_Dpp_New + $NilaiPpnNew + $NilaiPphNew;

                    //update tr_spk_upah_hd c/d --> f
                    $q8 = mysqli_query($koneksi, "UPDATE
                                                        tr_spk_upah_hd
                                                    SET
                                                        NilaiPpn = '" . $NilaiPpnNew . "',
                                                        NilaiPph = '" . $NilaiPphNew . "',
                                                        DppSpk = '" . $Gt_Dpp_New . "',
                                                        TotalSpk = '" . $Gt_All_New . "',
                                                        StatusSpkUpahHd = 'f',
                                                        RevisiKe = '" . ($MaxRev + 1) . "'
                                                    WHERE
                                                       IdSpkUpahHd   = '" . $IdDraftHd . "' AND
                                                       IdProject = '" . $IdProjectDefault . "' AND
                                                       RevisiKe = '" . $MaxRev . "' AND
                                                       StatusSpkUpahHd in('c', 'd') AND
                                                       IdMandor = '" . $IdSupplier . "'
                                                ");
                    if ($q8) {
                        //success all
                        ob_start();
                        include "../View_MonitoringUpah.php";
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
                            'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Save data gagal, Silahkan ulangi kembali !',
                        );
                    }
                } else {
                    $response = array(
                        'status' => 'gagal',
                        'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Save data gagal, Silahkan ulangi kembali !1',
                    );
                }
            } else {
                $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_spk_upah_rev_hd
                                                WHERE
                                                    RevKe = '" . $MaxRev . "' AND
                                                    IdSpkUpahHd = '" . $IdDraftHd . "' AND
                                                    IdMandor = '" . $IdSupplier . "' AND
                                                    DppSpk = '" . $TotalDpp . "'
                                            ");

                $gagal_q4 = mysqli_query($koneksi, "DELETE FROM
                                                        tr_spk_upah_rev_dt
                                                    WHERE
                                                        Rev = '" . $MaxRev . "' AND 
                                                        IdSpkUpahHd = '" . $IdDraftHd . "' AND 
                                                        IdTrRapHd = '" . $IdTrRapHd . "' AND 
                                                        StatusSpkUpahDt = 'a' AND 
                                                        LastUpdateBy = '" . $LastUpdateBy . "'
                                                ");

                $response = array(
                    'status' => 'gagal',
                    'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Save data gagal, Silahkan ulangi kembali !2',
                );
            }
        } else {
            $gagal_q2 = mysqli_query($koneksi, "DELETE FROM
                                                    tr_spk_upah_rev_hd
                                                WHERE
                                                    RevKe = '" . $MaxRev . "' AND
                                                    IdSpkUpahHd = '" . $IdDraftHd . "' AND
                                                    IdMandor = '" . $IdSupplier . "' AND
                                                    DppSpk = '" . $TotalDpp . "'
                                            ");
            $response = array(
                'status' => 'gagal',
                'pesan' => '<i class="icon fas fa-exclamation-triangle"></i> Save data gagal, Silahkan ulangi kembali !301',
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
