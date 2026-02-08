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
    include('../../../../../../../Function/CompressImage.php');
    
            
    date_default_timezone_set('Asia/Jakarta');
    //

    $NilaiValidasi = trim($_POST['NilaiValidasi']);

    if($NilaiValidasi == 1){
        $IdSpkSubkonHd_DefaultFormPostDetailPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpahHd_DefaultFormPostDetailPekerjaan'])); 
        $IdOpnameSubkonHd_FormPostDetailPekerjaan = mysqli_real_escape_string($koneksi, trim($_POST['IdOpnameUpahHd_FormPostDetailPekerjaan'])); 
        $IdProjectDefault_DefaultFormPost  = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_DefaultFormPost'])); 

        /*
        echo 'IdSpkSubkonHd_DefaultFormPostDetailPekerjaan = '.$IdSpkSubkonHd_DefaultFormPostDetailPekerjaan.'<br>';
        echo 'IdOpnameSubkonHd_FormPostDetailPekerjaan = '.$IdOpnameSubkonHd_FormPostDetailPekerjaan.'<br>';
        echo 'IdProjectDefault_DefaultFormPost = '.$IdProjectDefault_DefaultFormPost.'<br>';
        */

        ?>
            <div class="card border border-success ">
                <div class="card-body bg-black">
                    <table  class="table table-hover table-sm" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th colspan="2">Pekerjaan</th>
                                <th class="text-right">Surat Perintah Kerja</th>
                                <th class="text-right">Sampai Periode Lalu</th>
                                <th class="text-right">Opname saat ini</th>
                                <th class="text-right">Sampai Periode terakhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $no=1;

                                $Gt_SubtotalDpp_Last = 0;
                                $Gt_SubtotalDpp_Opname = 0;

                                $q1 = mysqli_query($koneksi,"SELECT
                                                                tr_opname_subkon_dt.IdOpnameSubkonDt,
                                                                tr_spk_subkon_dt.KdPekerjaanSubkonDt,
                                                                tr_spk_subkon_dt.NmPekerjaanSubkonDt,
                                                                ms_item_satuan.NmMsItemSat,
                                                                tr_spk_subkon_dt.VolLap AS VolSubkonDt,
                                                                tr_spk_subkon_dt.DppSatuan,
                                                                tr_spk_subkon_dt.IdSpkSubkonDt,
                                                                tr_opname_subkon_dt.OpnameVolumeInstall,
                                                                tr_spk_subkon_hd.Retensi,
                                                                tr_spk_subkon_dt.UraianSubkonDt,
                                                                tr_spk_subkon_dt.TypePekerjaan,
                                                                tr_spk_subkon_hd.TotalDpp,
                                                                tr_spk_subkon_dt.AllTotalSubkonDt,
                                                                tr_spk_subkon_dt.Urutan
                                                            FROM
                                                                tr_opname_subkon_dt,
                                                                tr_spk_subkon_dt,
                                                                ms_item_satuan,
                                                                tr_spk_subkon_hd
                                                            WHERE
                                                                tr_opname_subkon_dt.IdOpnameSubkonHd = '".$IdOpnameSubkonHd_FormPostDetailPekerjaan."' AND
                                                                tr_spk_subkon_dt.IdSpkSubkonDt = tr_opname_subkon_dt.IdSpkSubkonDt AND
                                                                tr_spk_subkon_dt.IdMsSatuanSubkonDt = ms_item_satuan.IdMsItemSat  AND
                                                                tr_spk_subkon_dt.StatusSubkonDt = 'b' AND
                                                                tr_spk_subkon_dt.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd 
                                                            ORDER BY
                                                                tr_spk_subkon_dt.TypePekerjaan,
                                                                tr_spk_subkon_dt.Urutan
                                                            ");

                                while($data_q1 = mysqli_fetch_array($q1)){
                                    $IdOpnameSubkonDt = $data_q1['IdOpnameSubkonDt'];
                                    $KdPekerjaanSubkonDt = $data_q1['KdPekerjaanSubkonDt'];
                                    $NmPekerjaanSubkonDt = $data_q1['NmPekerjaanSubkonDt'];
                                    $NmMsItemSat = $data_q1['NmMsItemSat']; 
                                    $IdSpkSubkonDt = $data_q1['IdSpkSubkonDt'];                        
                                    $UraianSubkonDt  = $data_q1['UraianSubkonDt'];
                                    $TypePekerjaan = $data_q1['TypePekerjaan'];

                                    $TotalDppHd = $data_q1['TotalDpp'];
                                    $Retensi = $data_q1['Retensi'];

                                    $Urutan = $data_q1['Urutan'];

                                    //spk
                                        $Vol_Spk = $data_q1['VolSubkonDt'];
                                        $DppSatuan_Spk = $data_q1['DppSatuan'];
                                        $SubtotalDpp_Spk = $data_q1['AllTotalSubkonDt'];
                                        $Progress_Spk = 100;

                                    //last
                                        $q2 =  mysqli_query($koneksi,"SELECT
                                                                        SUM(tr_opname_subkon_dt.OpnameVolumeInstall) AS LastVolInstall
                                                                    FROM
                                                                        tr_opname_subkon_dt,
                                                                        tr_spk_subkon_dt
                                                                    WHERE
                                                                        tr_opname_subkon_dt.IdSpkSubkonDt = '".$IdSpkSubkonDt."' AND
                                                                        tr_opname_subkon_dt.IdSpkSubkonDt =  tr_spk_subkon_dt.IdSpkSubkonDt AND
                                                                        tr_spk_subkon_dt.IdSpkSubkonHd = '".$IdSpkSubkonHd_DefaultFormPostDetailPekerjaan."'  AND 
                                                                        tr_opname_subkon_dt.IdOpnameSubkonHd != '".$IdOpnameSubkonHd_FormPostDetailPekerjaan."'
                                                                ");
                                        $data_q2 = mysqli_fetch_array($q2);
                                        $Vol_Last_cek = $data_q2['LastVolInstall'];

                                        if($Vol_Last_cek){
                                            $Vol_Last = $Vol_Last_cek;
                                            $Progress_Last = ($Vol_Last/$Vol_Spk)*100;
                                        }
                                        else {
                                            $Vol_Last = 0;
                                            $Progress_Last = 0;
                                        }

                                        $SubtotalDpp_Last = $Vol_Last * $DppSatuan_Spk;
                                        $Gt_SubtotalDpp_Last = $Gt_SubtotalDpp_Last+$SubtotalDpp_Last;

                                    //opname
                                        $Vol_Opname = $data_q1['OpnameVolumeInstall'];
                                        $SubtotalDpp_Opname = ($Vol_Opname * $DppSatuan_Spk);
                                        $Progress_Opname = ($Vol_Opname/$Vol_Spk)*100;
                                        $Gt_SubtotalDpp_Opname = $Gt_SubtotalDpp_Opname + $SubtotalDpp_Opname;

                                    //current
                                        $Vol_Current = $Vol_Last + $Vol_Opname;
                                        $SubtotalDpp_Current = $SubtotalDpp_Last + $SubtotalDpp_Opname;
                                        $Progress_Current = $Progress_Last + $Progress_Opname;
                                        $Gt_SubtotalDpp_Current = $Gt_SubtotalDpp_Last + $Gt_SubtotalDpp_Opname;


                                    ?>
                                        <tr>
                                            <td><?php echo $Urutan; ?></td>
                                            <td>
                                                <b><quote class="text-warning"><?php echo strtoupper($TypePekerjaan); ?></quote></b><br>
                                                <b><?php echo $KdPekerjaanSubkonDt.' - '.$NmPekerjaanSubkonDt; ?></b><br><br>
                                                <quote class="text-muted small"><?php echo $UraianSubkonDt; ?></quote>
                                            </td>
                                            <td class="text-right">
                                                vol<br>
                                                <quote class="text-muted">U Price</quote><br>
                                                Subtotal<br>
                                                Progress
                                            </td>

                                            <!-- spk -->
                                            <td class="text-right">
                                                <?php echo $Vol_Spk; ?><br>
                                                <quote class="text-muted"><?php echo number_format($DppSatuan_Spk,2,',','.'); ?></quote><br>
                                                <?php echo number_format($SubtotalDpp_Spk,2,',','.'); ?><br>
                                                <?php echo $Progress_Spk; ?> %
                                            </td>

                                            <!-- Last -->
                                            <td class="text-right">
                                                <?php echo $Vol_Last; ?><br>
                                                <quote class="text-muted"><?php echo number_format($DppSatuan_Spk,2,',','.'); ?></quote><br>
                                                <?php echo number_format($SubtotalDpp_Last,2,',','.'); ?><br>
                                                <?php echo $Progress_Last; ?> %
                                            </td>
                                        
                                            <!-- Opname -->
                                            <td class="text-right">
                                                <?php echo $Vol_Opname; ?><br>
                                                <quote class="text-muted"><?php echo number_format($DppSatuan_Spk,2,',','.'); ?></quote><br>
                                                <?php echo number_format($SubtotalDpp_Opname,2,',','.'); ?><br>
                                                <?php echo $Progress_Opname; ?> %
                                            </td>

                                            <!-- current -->
                                            <td class="text-right">
                                                <?php echo $Vol_Current; ?><br>
                                                <?php echo number_format($DppSatuan_Spk,2,',','.'); ?><br>
                                                <?php echo number_format($SubtotalDpp_Current,2,',','.'); ?><br>
                                                <?php echo $Progress_Current; ?> %
                                            </td>

                                        </tr>
                                    <?php
                                    $no++;
                                }
                                
                                
                                $gt_Progress_Last =  ($Gt_SubtotalDpp_Last / $TotalDppHd)*100;
                                $gt_Progress_Opname =  ($Gt_SubtotalDpp_Opname / $TotalDppHd)*100;
                                $gt_Progress_Current = $gt_Progress_Last + $gt_Progress_Opname;

                                $Gt_SubtotalDpp_Current = $Gt_SubtotalDpp_Last + $Gt_SubtotalDpp_Opname;

                            ?>





                        </tbody>
                        <tfoot>
                            <tr>
                                <th></th>
                                <th colspan="2" class="text-right">
                                    TOTAL <br>
                                    PROGRESS
                                </th>

                                <!-- SPK -->
                                <th class='text-right'>
                                    <?php echo number_format($TotalDppHd,2,',','.'); ?><br>
                                    <?php echo $Progress_Spk; ?> %
                                </th>

                                <!-- Last -->
                                <th class='text-right'>
                                    <?php echo number_format($Gt_SubtotalDpp_Last,2,',','.'); ?><br>
                                    <?php echo $gt_Progress_Last; ?> %
                                </th>

                                <!-- Opname -->
                                <th class='text-right'>
                                    <?php echo number_format($Gt_SubtotalDpp_Opname,2,',','.'); ?><br>
                                    <?php echo $gt_Progress_Opname; ?> %
                                </th>

                                <!-- Currnct -->
                                <th class='text-right'>
                                    <?php echo number_format($Gt_SubtotalDpp_Current,2,',','.'); ?><br>
                                    <?php echo $gt_Progress_Current; ?> %
                                </th>
                            </tr>
                        </tfoot>

                        

                    </table>
                </div>
            </div>

            
            <input type="number" id="TotalInstall_FormPost" value="<?php echo $Gt_SubtotalDpp_Opname;?>" readonly hidden>
            <input type="number" id="TotalOpname_FormPost" value="<?php echo $Gt_SubtotalDpp_Opname;?>" readonly hidden>
            <input type="number" id="ValidasiBuka_FormPost" value="1" readonly hidden>

        <?php
    }
?>
<br>

</div>

