<?php session_start(); ?>
<div id="DetailRapDiv">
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
    
    date_default_timezone_set('Asia/Jakarta');
    

    $KdMsCoaProjectDt_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_FormAddIsiDraft'])); 
    $IdProjectDefault_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAddIsiDraft'])); 
    $VolumeDraftDt_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['VolumeDraftDt_FormAddIsiDraft'])); 
    $IdDraftHd_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['IdDraftHd_FormAddIsiDraft'])); 
    $IdTrRapHd_FormAddIsiDraft = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAddIsiDraft']));  


    if($VolumeDraftDt_FormAddIsiDraft != ''){
        //mengecek Coa sebelumnbya
        $q3 = mysqli_query($koneksi,"SELECT
                                        KdMsCoaProjectDtSubkonDt AS KdMsCoaProjectDtSubkonDt_Cek
                                    FROM
                                        tr_spk_subkon_dt
                                    WHERE
                                        IdSpkSubkonHd = '".$IdDraftHd_FormAddIsiDraft."' AND
                                        StatusSubkonDt = 'm'
                                    ");
        $data_q3 = mysqli_fetch_assoc($q3);
        $KdMsCoaProjectDtSubkonDt_Cek = $data_q3['KdMsCoaProjectDtSubkonDt_Cek'];

        if(($KdMsCoaProjectDtSubkonDt_Cek == $KdMsCoaProjectDt_FormAddIsiDraft) OR $KdMsCoaProjectDtSubkonDt_Cek == ''){
            $q1 = mysqli_query($koneksi,"SELECT
                                                tr_project_rap_dt.IdTrRapDt,
                                                ms_coa_project_dt.NmMsCoaProjectDt,
                                                tr_project_rap_dt.NmRapDetail,
                                                tr_project_rap_dt.SubtotalRapDetail
                                            FROM
                                                tr_project_rap_dt,
                                                tr_project_rap_hd,
                                                ms_coa_project_dt
                                            WHERE       
                                                tr_project_rap_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt_FormAddIsiDraft."' AND
                                                tr_project_rap_dt.IdTrRapHd = tr_project_rap_hd.IdTrRapHd AND
                                                tr_project_rap_hd.IdProject = '".$IdProjectDefault_FormAddIsiDraft."' AND
                                                tr_project_rap_hd.StatusTrRapHd = 'd' AND
                                                tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                tr_project_rap_hd.IdTrRapHd = '".$IdTrRapHd_FormAddIsiDraft."'
                                        ");
            $ada_q1 = mysqli_num_rows($q1);

            if($ada_q1 > 0) {

                ?>
                    <div class="callout callout-warning">
                        
                        Detail Budget Account <?php echo $KdMsCoaProjectDt_FormAddIsiDraft; ?> : <br>
                        <?php
                            
                            
                            $TotalBudget = 0;

                            while($data_q1 = mysqli_fetch_array($q1)){
                                $NmMsCoaProjectDt = $data_q1['NmMsCoaProjectDt'];
                                $IdTrRapDt = $data_q1['IdTrRapDt'];
                                $NmRapDetail = $data_q1['NmRapDetail'];
                                $SubtotalRapDetail = $data_q1['SubtotalRapDetail'];

                                $TotalBudget = $TotalBudget + $SubtotalRapDetail;

                                ?>
                                    <div class="row">
                                        <div class="col-sm-2">
                                            <li># <?php echo $IdTrRapDt; ?></li>
                                        </div>
                                        <div class="col-sm">
                                            <?php echo $NmRapDetail; ?>
                                        </div>
                                        <div class="col-sm text-right">
                                            <?php echo number_format($SubtotalRapDetail,0,',','.'); ?></li>
                                        </div>
                                    </div>
                                <?php
                            }
                        ?>  

                        <?php
                            //========> Subkon
                            $q2 = mysqli_query($koneksi,"SELECT
                                                                SUM(tr_spk_subkon_dt.AllTotalSubkonDt) AS UsedBudget
                                                            FROM
                                                                tr_spk_subkon_dt,
                                                                tr_spk_subkon_hd
                                                            WHERE
                                                                tr_spk_subkon_dt.KdMsCoaProjectDtSubkonDt = '".$KdMsCoaProjectDt_FormAddIsiDraft."' AND
                                                                tr_spk_subkon_dt.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd AND
                                                                tr_spk_subkon_hd.IdProject = '".$IdProjectDefault_FormAddIsiDraft."' AND
                                                                tr_spk_subkon_hd.KdMsCoaProjectHd = 3 AND
                                                                tr_spk_subkon_hd.IdTrRapHd = '$IdTrRapHd_FormAddIsiDraft'
                                                        ");
                                             
                            $data_q2 = mysqli_fetch_array($q2);
                            $UsedBudget = $data_q2['UsedBudget'];
                            
                            
                            //=====> Manual Bills
                            $q3_Mvb = mysqli_query($koneksi, "SELECT
                                                                    SUM(tr_manualbill_dt.NilaiDpp) AS UsedBudget_Mvb
                                                                FROM
                                                                    tr_manualbill,
                                                                    tr_manualbill_dt
                                                                WHERE
                                                                    tr_manualbill.IdTrRapHd = '$IdTrRapHd_FormAddIsiDraft' AND
                                                                    tr_manualbill.IdProject = '$IdProjectDefault_FormAddIsiDraft' AND
                                                                    tr_manualbill.IdMvb  = tr_manualbill_dt.IdMvb  AND
                                                                    tr_manualbill_dt.KdMsCoaProjectDt = '$KdMsCoaProjectDt_FormAddIsiDraft' 
                                                            ");
                                                            
                            $Data_Mvb = mysqli_fetch_array($q3_Mvb);
                            $UsedBudget_Mvb = $Data_Mvb['UsedBudget_Mvb'];
                            

                            $AvailBudget = $TotalBudget - $UsedBudget - $UsedBudget_Mvb;

                        ?>

                        
                        <div class="row">
                            <div class="col-sm-2">
                            </div>
                            <div class="col-sm-4">
                                Total RAP Budget
                            </div>
                            <div class="col-sm text-right">
                                <?php
                                    echo number_format($TotalBudget,0,',','.'); 
                                ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-2">
                            </div>
                            <div class="col-sm-4">
                                Total Used Budget
                            </div>
                            <div class="col-sm  text-right">
                                <?php
                                    echo number_format($UsedBudget,0,',','.'); 
                                ?>
                            </div>
                        </div>

                        <?php
                            if($AvailBudget >=0){
                                ?>
                                    <div class="row">
                                        <div class="col-sm-2">
                                        </div>
                                        <div class="col-sm-4 text-success">
                                            Available Budget
                                        </div>
                                        <div class="col-sm text-success text-right">
                                            <?php
                                                echo number_format($AvailBudget,0,',','.'); 
                                            ?>
                                        </div>
                                    </div>
                                <?php
                            }
                            else {
                                ?>
                                    <div class="row">
                                        <div class="col-sm-2">
                                        </div>
                                        <div class="col-sm-4 text-danger">
                                            Available Budget
                                        </div>
                                        <div class="col-sm text-danger text-right">
                                            <?php
                                                echo number_format($AvailBudget,0,',','.'); 
                                            ?>
                                        </div>
                                    </div>
                                <?php
                            }
                        ?>

                    </div>

                <?php
            }
            else {
                ?>
                    <div class="callout callout-danger">
                        <div class="row">
                            <div class="col-sm">
                                <p>Tidak ada data !</p>
                            </div>
                        </div>
                    </div>
                <?php
            }
        }
        else {
            ?>
                <div class="callout callout-danger">
                    Silahkan gunakan Coa Budget <?php echo $KdMsCoaProjectDtSubkonDt_Cek; ?> untuk membuat SPK ini.
                </div>
            <?php
        }
    }
    else {
        ?>
            <div class="callout callout-danger">
                Silahkan isi Harga satuan install, Harga Satuan Supply, dan volume pekerjaan dulu.
            </div>
        <?php
    }

?>
<input type="number" id="AvailBudget_Form" value="<?php echo $AvailBudget; ?>" hidden>
</div>

