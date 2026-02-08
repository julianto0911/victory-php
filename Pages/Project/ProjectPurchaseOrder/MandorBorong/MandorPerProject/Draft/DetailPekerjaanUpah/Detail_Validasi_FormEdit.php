<?php session_start(); ?>
<div id='Detail_Validasi_div'>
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

    include('../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../Library/inc.session.php');
    include('../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../Function/DatePendek.php');
            
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = trim($_POST['NilaiValidasi']);
    

    if($NilaiValidasi == 1){
        $KdPekerjaan = trim($_POST['KdPekerjaan']);
        $NmPekerjaan = trim($_POST['NmPekerjaan']);
        $IdMsItemSat = trim($_POST['IdMsItemSat']);
        $Volume = trim($_POST['Volume']);
        $HargaSatuan = trim($_POST['HargaSatuan']);
        $Subtotal = trim($_POST['Subtotal']);
        $IdTrRapHd = trim($_POST['IdTrRapHd']);
        $KdMsCoaProjectDt = trim($_POST['KdMsCoaProjectDt_fe']);
        $IdProjectDefault = trim($_POST['IdProjectDefault']);
        $IdSpkUpahDtDetail = trim($_POST['IdSpkUpahDtDetail']);
        $IdSpkUpahHd  = trim($_POST['IdSpkUpahHd']);


        if($KdPekerjaan != '' AND $NmPekerjaan != '' AND $IdMsItemSat !='null' AND $Volume > 0 AND $HargaSatuan != '' AND $Subtotal !='' AND $IdTrRapHd != 'null' AND $KdMsCoaProjectDt != 'undefined' AND $KdMsCoaProjectDt != 'null' AND $IdProjectDefault != ''){
            //mengambil dulu subtotal tr_spk_upah_dt sesuai database
            $q3 = mysqli_query($koneksi,"SELECT
                                            Subtotal AS Subtotal_Dba
                                        FROM
                                            tr_spk_upah_dt
                                        WHERE
                                            IdSpkUpahDt = '".$IdSpkUpahDtDetail."'
                                        ");
            $data_q3 = mysqli_fetch_assoc($q3);
            $Subtotal_Dba = $data_q3['Subtotal_Dba'];


            
            ?>
                <div class="row">
                    <div class="col-sm">
                        <div class="card border border-danger">
                            <div class="card-body">
                                <h6>COA Structure of <?php echo $KdMsCoaProjectDt; ?></h6>
                                <?php
                                    $TotalBudget = 0;
                                    $q1 = mysqli_query($koneksi,"SELECT
                                                                    IdTrRapDt,
                                                                    NmRapDetail,
                                                                    SubtotalRapDetail
                                                                FROM
                                                                    tr_project_rap_dt
                                                                WHERE
                                                                    IdTrRapHd = '".$IdTrRapHd."' AND
                                                                    KdMsCoaProjectDt = '".$KdMsCoaProjectDt."'
                                                                ");
                                    while($data_q1 = mysqli_fetch_array($q1)){
                                        $IdTrRapDt = $data_q1['IdTrRapDt'];
                                        $NmRapDetail = $data_q1['NmRapDetail'];
                                        $SubtotalRapDetail = $data_q1['SubtotalRapDetail'];

                                        $TotalBudget = $TotalBudget + $SubtotalRapDetail;

                                        ?>
                                            
                                                <div class="row">
                                                    <div class="col-sm">
                                                        <li># <?php echo $IdTrRapDt; ?>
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
                                <div class="row">
                                    <div class="col-sm text-right text-bold">
                                        <?php echo number_format($TotalBudget,0,',','.'); ?>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm">
                        <div class="card border border-warning">
                            <div class="card-body">
                                <h6>Budgeting Status</h6>
                                <?php
                                    //budget yang sudah gerpakai
                                    /*
                                    $q2 = mysqli_query($koneksi,"SELECT
                                                                    SUM(tr_spk_upah_dt.Subtotal) AS BudgetTerpakai
                                                                FROM
                                                                    tr_spk_upah_dt
                                                                WHERE
                                                                    tr_spk_upah_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                                    tr_spk_upah_dt.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                    tr_spk_upah_dt.StatusSpkUpahDt = 'b'
                                                                ");
                                    $data_q2 = mysqli_fetch_array($q2);
                                    $BudgetTerpakai_dba = $data_q2['BudgetTerpakai'];

                                    if($BudgetTerpakai_dba ==''){
                                        $BudgetTerpakai = 0;
                                    }
                                    else {
                                        $BudgetTerpakai = $BudgetTerpakai_dba-$Subtotal_Dba;
                                    }
                                    */
                                    
                                    //budget yang sudah gerpakai di selain spk ini
                                    $q2 = mysqli_query($koneksi,"SELECT
                                                                    SUM(tr_spk_upah_dt.Subtotal) AS BudgetTerpakai
                                                                FROM
                                                                    tr_spk_upah_dt
                                                                WHERE
                                                                    tr_spk_upah_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                                    tr_spk_upah_dt.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                    tr_spk_upah_dt.StatusSpkUpahDt = 'b'
                                                                ");
                                    $data_q2 = mysqli_fetch_array($q2);
                                    $BudgetTerpakai_dba = $data_q2['BudgetTerpakai'];

                                    if($BudgetTerpakai_dba ==''){
                                        $BudgetTerpakai_All = 0;
                                    }
                                    else {
                                        $BudgetTerpakai_All = $BudgetTerpakai_dba;
                                    }
                                    
                                   
                                    //budget yang sudah gerpakai di spk ini
                                    $q3 = mysqli_query($koneksi,"SELECT
                                                                    SUM(tr_spk_upah_dt.Subtotal) AS BudgetTerpakaiDiSpkIni
                                                                FROM
                                                                    tr_spk_upah_dt
                                                                WHERE
                                                                    tr_spk_upah_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                                    tr_spk_upah_dt.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                    tr_spk_upah_dt.StatusSpkUpahDt = 'a' AND
                                                                    tr_spk_upah_dt.IdSpkUpahHd = '$IdSpkUpahHd'
                                                                ");
                                    $data_q3 = mysqli_fetch_array($q3);
                                    $BudgetTerpakaiDiSpkIni_Dba = $data_q3['BudgetTerpakaiDiSpkIni'];
                                    
                                    if($BudgetTerpakaiDiSpkIni_Dba ==''){
                                        $BudgetTerpakai_SpkIni = 0;
                                    }
                                    else {
                                        $BudgetTerpakai_SpkIni = $BudgetTerpakaiDiSpkIni_Dba;
                                    }
                                    

                                     //mengambil budget id ini
                                     $q4 = mysqli_query($koneksi,"SELECT
                                                                    SUM(tr_spk_upah_dt.Subtotal) AS BudgetTerpakaiSpkDtId
                                                                FROM
                                                                    tr_spk_upah_dt
                                                                WHERE
                                                                    tr_spk_upah_dt.KdMsCoaProjectDt = '".$KdMsCoaProjectDt."' AND
                                                                    tr_spk_upah_dt.IdTrRapHd = '".$IdTrRapHd."' AND
                                                                    tr_spk_upah_dt.StatusSpkUpahDt = 'a' AND
                                                                    tr_spk_upah_dt.IdSpkUpahHd = '$IdSpkUpahHd' AND
                                                                    tr_spk_upah_dt.IdSpkUpahDt = '$IdSpkUpahDtDetail'
                                                                ");
                                    $data_q4 = mysqli_fetch_array($q4);
                                    $BudgetTerpakaiSpkDtId = $data_q4['BudgetTerpakaiSpkDtId'];
                                    
                                    if($BudgetTerpakaiSpkDtId ==''){
                                        $BudgetTerpakaiSpkDt = 0;
                                    }
                                    else {
                                        $BudgetTerpakaiSpkDt = $BudgetTerpakaiSpkDtId;
                                    }
                                     
                                     
                                     $BudgetTerpakai = $BudgetTerpakai_All + $BudgetTerpakai_SpkIni - $BudgetTerpakaiSpkDt;
                                    
                                    
                                     //echo '$IdSpkUpahHd = '.$IdSpkUpahHd.'<br>';
                                    //echo '$BudgetTerpakai_All = '.$BudgetTerpakai_All.'<br>';
                                    //echo '$BudgetTerpakai_SpkIni = '.$BudgetTerpakai_SpkIni.'<br>';
                                     //echo '$BudgetTerpakaiSpkDt = '.$BudgetTerpakaiSpkDt.'<br>';
                                      

                                    $OpenLimit = $TotalBudget-$BudgetTerpakai;
                                    $SelisihPemakaian = $OpenLimit-$Subtotal;
                                    
                                    /*
                                    echo '$TotalBudget = '.$TotalBudget.'<br>';
                                    echo '$BudgetTerpakai = '.$BudgetTerpakai.'<br>';
                                    echo '$BudgetTerpakaiSpkDt = '.$BudgetTerpakaiSpkDt.'<br>';
                                    echo '$OpenLimit = '.$OpenLimit.'<br>';
                                    */
                                    

                                    ?>

                                        <div class="row">
                                            <div class="col-sm">
                                                <li>RAP Full Budget
                                            </div>
                                            <div class="col-sm text-right">
                                                <?php echo number_format($TotalBudget,2,',','.');  ?></li>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm">
                                                <li>RAP Rudget Used
                                            </div>
                                            <div class="col-sm text-right">
                                                <?php echo number_format($BudgetTerpakai,2,',','.');  ?></li>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm">
                                                <li>Open RAP Limit
                                            </div>
                                            <div class="col-sm text-right">
                                                <?php echo number_format($OpenLimit,2,',','.');  ?></li>
                                            </div>
                                        </div>    
                                        <div class="row">
                                            <div class="col-sm">
                                                <li>Total This Order
                                            </div>
                                            <div class="col-sm text-right">
                                                <?php echo number_format($Subtotal,2,',','.');  ?></li>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <li>Open Limit(After This Order)
                                            </div>
                                            <div class="col-sm text-right">
                                                <?php echo number_format($SelisihPemakaian,2,',','.');  ?></li>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm">
                                                <li>
                                                <?php
                                                    //hasil validasi
                                                    if($SelisihPemakaian >=0){
                                                        echo '<i class="fa-solid fa-square-check text-success"></i> <i class = "text-success">Validation Passed !!</i>';
                                                        ?>
                                                            <input type="number" Id="NilaiValidasi" value="<?php echo $NilaiValidasi; ?>"  readonly hidden>
                                                            <input type="number" Id="SelisihPemakaian" value="<?php echo $SelisihPemakaian; ?>"  readonly hidden>
                                                            <input type="number" Id="TotalBudget" value="<?php echo $TotalBudget; ?>"  readonly hidden>
                                                        <?php
                                                    }
                                                    else {
                                                        echo '<i class="fa-solid fa-circle-xmark text-danger"></i> <i class = "text-danger">Validation Failed !!</i>';
                                                        ?>
                                                            <input type="number" Id="NilaiValidasi" value="<?php echo $NilaiValidasi; ?>"  readonly hidden>
                                                            <input type="number" Id="SelisihPemakaian" value="<?php echo $SelisihPemakaian; ?>"  readonly hidden>
                                                        <?php
                                                    }
                                                ?>
                                                </li>
                                            </div>
                                            <div class="col-sm">
                                                
                                            </div>
                                        </div>
                                       
                            </div>
                        </div>
                    </div>
                </div>
            <?php
        }
        else {
            echo '<i class="fa-solid fa-triangle-exclamation text-warning"></i>  <quote class="text-warning"> Lengkapi dulu semua data sebelum melakukan validasi. Pastikan juga volume tidak boleh minus</quote>';
        }
    }
    else{
        echo '';
    }
    
?>
</div>