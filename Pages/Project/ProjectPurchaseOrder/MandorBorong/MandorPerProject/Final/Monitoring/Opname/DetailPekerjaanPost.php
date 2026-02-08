<?php session_start(); ?>
<div id='DetailPekerjaanPost-Id'>
<?php
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];

    include('../../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../../Function/Enkripsi/function.php');
    
            
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = trim($_POST['NilaiValidasi']);

    if($NilaiValidasi == 1){
        $IdSpkUpahHd_DefaultFormPostDetailPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormPostDetailPekerjaan'])); 
        $IdOpnameUpahHd_FormPostDetailPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormPostDetailPekerjaan'])); 

        ?>
            <table  class="table table-striped table-hover" style="width: 100%;">
                <thead>
                    <tr>
                        <th class="align-middle">No</th>
                        <th class="align-middle">Pekerjaan</th>
                        <th colspan="2" class="text-center align-middle">Unit</th>
                        <th class="text-right">
                            Surat <br>
                            Perintah <br>
                            Kerja
                        </th>
                        <th class="text-right">
                            Sampai <br>
                            Periode <br>
                            Terakhir
                        </th>
                        <th class="text-right">
                            Opname <br>
                            Saat <br>
                            Ini
                        </th>
                        <th class="text-right">
                            Sampai <br>
                            Hari <br>
                            Ini
                        </th>
                        <th class="text-right align-middle">Sisa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        //mengambil data
                        //Grandtotal
                        $gt_spk = 0;
                        $gt_last = 0;
                        $gt_opname = 0;
                        $gt_current = 0;
                        $gt_sisa = 0;

                        $no=1;
                        $q1 = mysqli_query($koneksi,"SELECT
                                                        tr_opname_upah_dt.IdOpnameUpahDt,
                                                        tr_spk_upah_dt.KdPekerjaan,
                                                        tr_spk_upah_dt.NmPekerjaan,
                                                        ms_item_satuan.NmMsItemSat,
                                                        tr_spk_upah_dt.Volume,
                                                        tr_spk_upah_dt.HargaSatuan,
                                                        tr_spk_upah_dt.IdSpkUpahDt,
                                                        tr_opname_upah_dt.OpnameVolume,
                                                        tr_spk_upah_hd.Retensi,
                                                        tr_spk_upah_dt.KdMsCoaProjectDt,
                                                        ms_coa_project_dt.NmMsCoaProjectDt,
                                                        tr_opname_upah_hd.JumlahTukang,
                                                        tr_spk_upah_dt.UraianPekerjaan
                                                    FROM
                                                        tr_opname_upah_dt,
                                                        tr_spk_upah_dt,
                                                        ms_item_satuan,
                                                        tr_spk_upah_hd,
                                                        ms_coa_project_dt,
                                                        tr_opname_upah_hd
                                                    WHERE
                                                        tr_opname_upah_dt.IdOpnameUpahHd = '".$IdOpnameUpahHd_FormPostDetailPekerjaan."' AND
                                                        tr_spk_upah_dt.IdSpkUpahDt = tr_opname_upah_dt.IdSpkUpahDt AND
                                                        tr_spk_upah_dt.IdMsItemSat = ms_item_satuan.IdMsItemSat  AND
                                                        tr_spk_upah_dt.StatusSpkUpahDt = 'b' AND
                                                        tr_spk_upah_dt.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                                        tr_spk_upah_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                        tr_opname_upah_hd.IdOpnameUpahHd = tr_opname_upah_dt.IdOpnameUpahHd
                                                    ORDER BY
                                                        tr_opname_upah_dt.IdOpnameUpahDt
                                                    ");

                        while($data_q1 = mysqli_fetch_array($q1)){
                            $IdOpnameUpahDt = $data_q1['IdOpnameUpahDt'];
                            $KdPekerjaan = $data_q1['KdPekerjaan'];
                            $NmPekerjaan = $data_q1['NmPekerjaan'];
                            $NmMsItemSat = $data_q1['NmMsItemSat']; 
                            $VolSpk = $data_q1['Volume'];
                            $IdSpkUpahDt = $data_q1['IdSpkUpahDt'];
                            $VolOpname =  $data_q1['OpnameVolume'];
                            $HargaSatuan =  $data_q1['HargaSatuan']; 
                            $KdMsCoaProjectDt  =  $data_q1['KdMsCoaProjectDt']; 
                            $NmMsCoaProjectDt =  $data_q1['NmMsCoaProjectDt']; 
                            $JumlahTukang =  $data_q1['JumlahTukang'];
                            $UraianPekerjaan = $data_q1['UraianPekerjaan'];

                            //mengambil last vol
                            $q2 =  mysqli_query($koneksi,"SELECT
                                                        SUM(tr_opname_upah_dt.OpnameVolume) AS LastVol
                                                    FROM
                                                        tr_opname_upah_dt,
                                                        tr_spk_upah_dt
                                                    WHERE
                                                        tr_opname_upah_dt.IdSpkUpahDt = '".$IdSpkUpahDt."' AND
                                                        tr_opname_upah_dt.IdSpkUpahDt =  tr_spk_upah_dt.IdSpkUpahDt AND
                                                        tr_spk_upah_dt.IdSpkUpahHd = '".$IdSpkUpahHd_DefaultFormPostDetailPekerjaan."' AND
                                                        tr_opname_upah_dt.IdOpnameUpahHd != '".$IdOpnameUpahHd_FormPostDetailPekerjaan."'

                                                ");
                            $data_q2 = mysqli_fetch_array($q2);
                            $LastVol_cek = $data_q2['LastVol'];

                            if($LastVol_cek){
                            $LastVol = $LastVol_cek;
                            }
                            else {
                            $LastVol = 0;
                            }

                            $MaxVol = $VolSpk-$LastVol;


                            $VolSisa = $VolSpk-$LastVol-$VolOpname;

                            $SubtotalSpk = floor($VolSpk*$HargaSatuan);
                            $SubtotalLast = floor($LastVol*$HargaSatuan);
                            $SubtotalOpname = floor($VolOpname*$HargaSatuan);


                            //CURRENT
                            $CurrentVol = $LastVol+$VolOpname;
                            $CurrentSubtotal = $SubtotalLast + $SubtotalOpname;

                            $SubtotalSisa = $SubtotalSpk - $CurrentSubtotal;
                          
                            //PROGFRESS
                            $ProgLast = round((($LastVol/$VolSpk)*100),2);
                            $ProgOpname = round(($VolOpname/$VolSpk)*100,2);
                            $ProgCurrent = round(($CurrentVol/$VolSpk)*100,2);
                            $ProgSisa = 100-$ProgCurrent;

                            //HEADER
                            $Retensi = $data_q1['Retensi'];
                            $gt_spk = $gt_spk+$SubtotalSpk;
                            $gt_last = $gt_last + $SubtotalLast;
                            $gt_opname = $gt_opname + $SubtotalOpname;
                            $gt_current = $gt_current + $CurrentSubtotal;
                            $gt_sisa = $gt_sisa + $SubtotalSisa;

                            
                            

                                ?>
                                    <tr>
                                        <td><?php echo $no; ?></td>
                                        <td>
                                            <?php echo $KdPekerjaan; ?><br>
                                            <?php echo $NmPekerjaan; ?><br>
                                            <quote class="text-muted"><?php echo $UraianPekerjaan; ?></quote>
                                        </td>
                                        <td class="text-right">
                                            <?php echo $NmMsItemSat; ?><br>                                            
                                            <?php echo number_format($HargaSatuan,2,',','.'); ?><br>
                                            
                                        </td>
                                        <td>
                                            <quote class="text-lime">Volume</quote><br>
                                            <quote class="text-warning">Subtotal</quote><br>
                                            <quote>Progress</quote>
                                        </td>
                                        <td class="text-right">
                                            <quote class="text-lime"><?php echo number_format($VolSpk,2,',','.'); ?></quote><br>
                                            <quote class="text-warning"><?php echo number_format($SubtotalSpk,2,',','.'); ?></quote><br>
                                            <quote >100%</quote>
                                        </td>
                                        <td class="text-right">
                                            <quote class="text-lime"><?php echo number_format($LastVol,2,',','.'); ?></quote><br>
                                            <quote class="text-warning"><?php echo number_format($SubtotalLast,2,',','.'); ?></quote><br>
                                            <?php echo number_format($ProgLast,2,',','.'); ?> %
                                        </td>
                                        <td class="text-right">
                                            <quote class="text-lime"><?php echo number_format($VolOpname,2,',','.'); ?></quote><br>
                                            <quote class="text-warning"><?php echo number_format($SubtotalOpname,2,',','.'); ?></quote><br>
                                            <?php echo number_format($ProgOpname,2,',','.'); ?> %
                                        </td>
                                        <td class="text-right">
                                            <quote class="text-lime"><?php echo number_format($CurrentVol,2,',','.'); ?></quote><br>
                                            <quote class="text-warning"><?php echo number_format($CurrentSubtotal,2,',','.'); ?></quote><br>
                                            <?php echo number_format($ProgCurrent,2,',','.'); ?> %
                                        </td>
                                        <td class="text-right">
                                           <quote class="text-lime"><?php echo number_format($VolSisa,2,',','.'); ?></quote><br>
                                           <quote class="text-warning"><?php echo number_format($SubtotalSisa,2,',','.'); ?></quote><br>
                                           <?php echo number_format($ProgSisa,2,',','.'); ?> %
                                        </td>
                                    </tr>
                                <?php
                            $no++;
                        }

                        $gt_retensi_spk = floor(($Retensi*$gt_spk)/100);
                        $gt_TotalBesar_spk = $gt_spk - $gt_retensi_spk;

                        $gt_retensi_last = floor(($Retensi*$gt_last)/100);
                        $gt_TotalBesar_last = $gt_last - $gt_retensi_last;

                        $gt_retensi_opname = floor(($Retensi*$gt_opname)/100);
                        $gt_TotalBesar_opname = $gt_opname - $gt_retensi_opname;

                        $gt_retensi_current = floor(($Retensi*$gt_current)/100);
                        $gt_TotalBesar_current = $gt_current - $gt_retensi_current;

                        $gt_retensi_sisa = $gt_retensi_spk - $gt_retensi_current;
                        $gt_TotalBesar_sisa = $gt_TotalBesar_spk - $gt_TotalBesar_current;




                    ?>

                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="4" class="text-right">
                            Total<br>
                            <?php echo $Retensi; ?> % Retensi<br>
                            TOTAL BESAR
                        </th>
                        <th class="text-right">
                            <?php echo number_format($gt_spk,2,',','.'); ?><br>
                            <?php echo number_format($gt_retensi_spk,2,',','.'); ?><br>
                            <?php echo number_format($gt_TotalBesar_spk,2,',','.'); ?>
                        </th>
                        <th class="text-right">
                            <?php echo number_format($gt_last,2,',','.'); ?><br>
                            <?php echo number_format($gt_retensi_last,2,',','.'); ?><br>
                            <?php echo number_format($gt_TotalBesar_last,2,',','.'); ?>
                        </th>
                        <th class="text-right">
                            <?php echo number_format($gt_opname,2,',','.'); ?><br>
                            <?php echo number_format($gt_retensi_opname,2,',','.'); ?><br>
                            <?php echo number_format($gt_TotalBesar_opname,2,',','.'); ?>
                        </th>
                        <th class="text-right">
                            <?php echo number_format($gt_current,2,',','.'); ?><br>
                            <?php echo number_format($gt_retensi_current,2,',','.'); ?><br>
                            <?php echo number_format($gt_TotalBesar_current,2,',','.'); ?>
                        </th>
                        <th class="text-right">
                            <?php echo number_format($gt_sisa,2,',','.'); ?><br>
                            <?php echo number_format($gt_retensi_sisa,2,',','.'); ?><br>
                            <?php echo number_format($gt_TotalBesar_sisa,2,',','.'); ?>
                        </th>
                    </tr>
                </tfoot>
            </table>


            <div class="row">
                <div class="col-sm">
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="CheckDulu_FormApprove" value="true" required>
                                <label class="form-check-label" for="CheckDulu_FormApprove">
                                    <i class="fa-solid fa-triangle-exclamation"></i> CATATAN
                                    <li> Estimasi pebayaran adalah Rp. <?php echo number_format(($gt_TotalBesar_opname/$JumlahTukang),0,',','.'); ?> per tukang. (Belum termasuk retensi dan belum termasuk credit note)</li>
                                    <li> Dengan Approve transaksi ini, otomatis akan terbentuk certificate of payment</li>
                                    <li> Dengan Reject transaksi ini, transaksi akan kembali ke project untuk di opname kembali</li>
                                </label>
                        </div>
                    </div>
                </div>
            </div>

        <?php
    }
?>

<!-- remove arrow @ input text -->
<style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
</div>
