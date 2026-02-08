<?php session_start(); ?>
<div id="DetaiiBudget_div">
    <?php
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

    $KdMsCoaProjectDt_FormAddItem = mysqli_real_escape_string($koneksi, trim($_POST['KdMsCoaProjectDt_FormAddItem']));
    $IdProjectDefault_FormAdditem = mysqli_real_escape_string($koneksi, trim($_POST['IdProjectDefault_FormAdditem2']));
    $IdSpkUpaIdSpkAlatHd_FormAdditem = mysqli_real_escape_string($koneksi, trim($_POST['IdSpkUpaIdSpkAlatHd_FormAdditem']));
    $IdTrRapHd_FormAddItem  = mysqli_real_escape_string($koneksi, trim($_POST['IdTrRapHd_FormAddItem']));

    //$Subtotal_FormAddItem_kotor  = mysqli_real_escape_string($koneksi, trim($_POST['Subtotal_FormAddItem'])); 
    //$Subtotal_FormAddItem = preg_replace('/\D/','',$Subtotal_FormAddItem_kotor);
    $Subtotal_FormAddItem = mysqli_real_escape_string($koneksi, trim($_POST['Subtotal_FormAddItem']));

    //$Qty_FormAddItem_kotor  = mysqli_real_escape_string($koneksi, trim($_POST['Qty_FormAddItem'])); 
    //$Qty_FormAddItem = preg_replace('/\D/','',$Qty_FormAddItem_kotor);
    $Qty_FormAddItem = mysqli_real_escape_string($koneksi, trim($_POST['Qty_FormAddItem']));

    //$HargaSatuan_FormAddItem_kotor  = mysqli_real_escape_string($koneksi, trim($_POST['HargaSatuan_FormAddItem'])); 
    //$HargaSatuan_FormAddItem = preg_replace('/\D/','',$HargaSatuan_FormAddItem_kotor);
    $HargaSatuan_FormAddItem = mysqli_real_escape_string($koneksi, trim($_POST['HargaSatuan_FormAddItem']));

    $IdCurrency_FormAdditem  = mysqli_real_escape_string($koneksi, trim($_POST['IdCurrency_FormAdditem']));

    /*
        echo 'HargaSatuan_FormAddItem = '.$HargaSatuan_FormAddItem.'<br>';
        echo 'Qty_FormAddItem = '.$Qty_FormAddItem.'<br>';
        echo 'IdTrRapHd_FormAddItem = '.$IdTrRapHd_FormAddItem.'<br>';
        echo 'KdMsCoaProjectDt_FormAddItem = '.$KdMsCoaProjectDt_FormAddItem.'<br>';
       
        */

    //total budget
    if ($HargaSatuan_FormAddItem != '' and $Qty_FormAddItem != '' and   $IdTrRapHd_FormAddItem != 'null' and  $KdMsCoaProjectDt_FormAddItem != 'null' and  $Subtotal_FormAddItem != 'null') {



    ?>
        <div class="callout callout-info">
            <div class="row">
                <div class="col-sm-12">
                    <?php
                    //mengambil deetail budget
                    $TotalBudget = 0;
                    $q1 = mysqli_query($koneksi, "SELECT
                                                        IdTrRapDt,
                                                        NmRapDetail,
                                                        SubtotalRapDetail
                                                    FROM
                                                        tr_project_rap_dt
                                                    WHERE
                                                        IdTrRapHd = '" . $IdTrRapHd_FormAddItem . "' AND
                                                        KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_FormAddItem . "'
                                                ");
                    while ($data_q1 = mysqli_fetch_array($q1)) {
                        $IdTrRapDt = $data_q1['IdTrRapDt'];
                        $NmRapDetail = $data_q1['NmRapDetail'];
                        $SubtotalRapDetail = $data_q1['SubtotalRapDetail'];

                        $TotalBudget = $TotalBudget + $SubtotalRapDetail;

                    ?>
                        <div class="row">
                            <div class="col-sm">
                                <?php echo $NmRapDetail; ?>
                            </div>
                            <div class="col-sm">

                            </div>
                            <div class="col-sm text-right">
                                <?php echo number_format($SubtotalRapDetail, 0, ',', '.'); ?>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                    <div class="row">
                        <div class="col-sm">TOTAL BUDGET</div>
                        <div class="col-sm"></div>
                        <div class="col-sm text-right">
                            <?php echo number_format($TotalBudget, 0, ',', '.'); ?>
                        </div>
                    </div>
                </div>
            </div>

            <hr />

            <div class="row">
                <div class="col-sm-12">
                    <?php
                    //mengambil budget tepakai (sewa = tr_spk_finalsewaalat_dt)
                    
                    //=====> SEWA
                        $q32 = mysqli_query($koneksi, "SELECT
                                                                SUM(tr_spk_finalsewaalat_dt.TotalDpp) AS TotalBudgetTerpakai_Sewa
                                                            FROM
                                                                tr_spk_finalsewaalat_hd,
                                                                tr_spk_finalsewaalat_dt
                                                            WHERE
                                                                tr_spk_finalsewaalat_hd.IdTrRapHd = '" . $IdTrRapHd_FormAddItem . "' AND
                                                                tr_spk_finalsewaalat_hd.IdProject = '" . $IdProjectDefault_FormAdditem . "' AND
                                                                tr_spk_finalsewaalat_hd.IdSpkSewaHd = tr_spk_finalsewaalat_dt.IdSpkSewaHd AND
                                                                tr_spk_finalsewaalat_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_FormAddItem . "' AND
                                                                tr_spk_finalsewaalat_dt.StatusSpkSewaDt != 'r'
                                                        ");
                                                        
    
                        $data_q32 = mysqli_fetch_array($q32);
                        $TotalBudgetTerpakai_Sewa_dba = $data_q32['TotalBudgetTerpakai_Sewa'];
    
                        if ($TotalBudgetTerpakai_Sewa_dba == '') {
                            $TotalBudgetTerpakai_Sewa = 0;
                        } else {
                            $TotalBudgetTerpakai_Sewa = $TotalBudgetTerpakai_Sewa_dba;
                        }

                    //====> BELI
                        $q33 = mysqli_query($koneksi, "SELECT
                                                            SUM(tr_spk_alatbeli_dt.TotalDpp) AS TotalBudgetTerpakai_Beli
                                                        FROM
                                                            tr_spk_alatbeli_hd,
                                                            tr_spk_alatbeli_dt
                                                        WHERE
                                                            tr_spk_alatbeli_hd.IdTrRapHd = '" . $IdTrRapHd_FormAddItem . "' AND
                                                            tr_spk_alatbeli_hd.IdProject = '" . $IdProjectDefault_FormAdditem . "' AND
                                                            tr_spk_alatbeli_hd.IdSpkAlatbeliHd = tr_spk_alatbeli_dt.IdSpkAlatbeliHd AND
                                                            tr_spk_alatbeli_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_FormAddItem . "' AND
                                                            tr_spk_alatbeli_hd.IdSpkAlatbeliHd != '" . $IdSpkAlatbeliHd . "' AND
                                                            tr_spk_alatbeli_dt.StatusAlatBeliDt != 'r'
                                                    ");
                                                    
                        $data_q33 = mysqli_fetch_array($q33);
                        $TotalBudgetTerpakai_Beli_dba = $data_q33['TotalBudgetTerpakai_Beli'];
    
                        if ($TotalBudgetTerpakai_Beli_dba == '') {
                            $TotalBudgetTerpakai_Beli = 0;
                        } else {
                            $TotalBudgetTerpakai_Beli = $TotalBudgetTerpakai_Beli_dba;
                        }
                    
                    
                    //====> MAINTAIN
                        $q1_maintain = mysqli_query($koneksi, "SELECT
                                                                    SUM(tr_spk_maintainalat_dt.TotalDpp) AS UsedBudget_main
                                                                FROM
                                                                    tr_spk_maintainalat_dt,
                                                                    tr_spk_maintainalat_hd
                                                                WHERE
                                                                    tr_spk_maintainalat_dt.IdSpkMainAlatHd  = tr_spk_maintainalat_hd.IdSpkMainAlatHd  AND
                                                                    tr_spk_maintainalat_hd.IdTrRapHd = '" . $IdTrRapHd_FormAddItem . "' AND
                                                                    tr_spk_maintainalat_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_FormAddItem . "' AND
                                                                    tr_spk_maintainalat_hd.IdProject = '" . $IdProjectDefault_FormAdditem . "' AND
                                                                    tr_spk_maintainalat_dt.StatusMainAlatDt != 'r'
                                                            ");
                                                            
                        $data_q1_maintain = mysqli_fetch_array($q1_maintain);
                        $UsedBudget_main = $data_q1_maintain['UsedBudget_main'];
                                                        
                                                        
                    //====> COSTING
                        $q4_4 = mysqli_query($koneksi, "SELECT
                                                                SUM(tr_alat_cost_dt.JumlahKotor) AS TotalBudgetTerpakai_CostBeli
                                                            FROM
                                                                tr_alat_cost_dt,
                                                                tr_spk_alatbeli_hd
                                                            WHERE
                                                                tr_spk_alatbeli_hd.IdTrRapHd = '" . $IdTrRapHd_FormAddItem . "' AND
                                                                tr_spk_alatbeli_hd.IdProject = '" . $IdProjectDefault_FormAdditem . "' AND
                                                                tr_spk_alatbeli_hd.IdSpkAlatbeliHd  = tr_alat_cost_dt.IdSpkAlatbeliHd  AND
                                                                tr_alat_cost_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_FormAddItem . "' AND
                                                                tr_alat_cost_dt.IdSpkAlatbeliHd != '" . $IdSpkUpaIdSpkAlatHd_FormAdditem . "' AND
                                                                tr_spk_alatbeli_hd.StatusSpkAlatbeliHd != 'r'
                                                        ");
                                                        
                        $data_q4_4 = mysqli_fetch_array($q4_4);
                        $TotalBudgetTerpakai_CostBeli = $data_q4_4['TotalBudgetTerpakai_CostBeli'];
                        
                        
                        
                    //====> MANUAL BILLS
                        $q4_7 = mysqli_query($koneksi, "SELECT
                                                            SUM(tr_manualbill_dt.NilaiDpp) AS TotalBudgetTerpakai_Mvb
                                                        FROM
                                                            tr_manualbill,
                                                            tr_manualbill_dt
                                                        WHERE
                                                            tr_manualbill.IdTrRapHd = '$IdTrRapHd_FormAddItem' AND
                                                            tr_manualbill.IdProject = '$IdProjectDefault_FormAdditem' AND
                                                            tr_manualbill.IdMvb  = tr_manualbill_dt.IdMvb  AND
                                                            tr_manualbill_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt_FormAddItem . "' 
                                                    ");
                                                    
                        $data_q4_7 = mysqli_fetch_array($q4_7);
                        $TotalBudgetTerpakai_Mvb = $data_q4_7['TotalBudgetTerpakai_Mvb'];

                    
                        //echo 'TotalBudgetTerpakai_CostBeli = '.$TotalBudgetTerpakai_CostBeli.'<br>';
                    


                    $SisaLimit = $TotalBudget - $TotalBudgetTerpakai_Beli  - $TotalBudgetTerpakai_Sewa - $Subtotal_FormAddItem - $UsedBudget_main - $TotalBudgetTerpakai_CostBeli - $TotalBudgetTerpakai_Mvb;
                    ?>


                    <div class="row">
                        <div class="col-sm">
                            <div class="row">
                                <div class="col-sm">
                                    Total Budget
                                </div>
                                <div class="col-sm text-right">
                                    <?php echo number_format($TotalBudget, 0, ',', '.'); ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    Used Budget (Sewa)
                                </div>
                                <div class="col-sm text-right">
                                    <?php echo number_format($TotalBudgetTerpakai_Sewa, 0, ',', '.'); ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    Used Budget (Beli)
                                </div>
                                <div class="col-sm text-right">
                                    <?php echo number_format($TotalBudgetTerpakai_Beli, 0, ',', '.'); ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    Used Budget (Maintain)
                                </div>
                                <div class="col-sm text-right">
                                    <?php echo number_format($UsedBudget_main, 0, ',', '.'); ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    This Order
                                </div>
                                <div class="col-sm text-right">
                                    <?php echo number_format($Subtotal_FormAddItem, 0, ',', '.'); ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    Other Cost
                                </div>
                                <div class="col-sm text-right">
                                    <?php echo number_format($TotalBudgetTerpakai_CostBeli, 0, ',', '.'); ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    Finance manual Bills
                                </div>
                                <div class="col-sm text-right">
                                    <?php echo number_format($TotalBudgetTerpakai_Mvb, 0, ',', '.'); ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm">
                                    Sisa Limit
                                </div>
                                <div class="col-sm text-right">
                                    <?php echo number_format($SisaLimit, 0, ',', '.'); ?>
                                </div>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-sm text-center">
                                    <?php
                                    if ($SisaLimit < 0) {
                                        echo '<quote class="text-danger"><b>VALIDATION FAILED !!</b></quote>';
                                    ?>
                                        <input type="number" value="0" id="HasilValidasiRap_FormAddItem" hidden>
                                    <?php
                                    } else {
                                        echo '<quote class="text-success"><b>VALIDATION PASSED !!</b></quote>';
                                    ?>
                                        <input type="number" value="1" id="HasilValidasiRap_FormAddItem" hidden>
                                    <?php
                                    }
                                    ?>


                                </div>

                            </div>
                        </div>
                    </div>


                </div>
            </div>

        </div>
    <?php

    } else {
        echo '<quote class = "text-danger">Silahkan isi detail qty, harga satuan, Rap dan budget account</quote>';
    }








    ?>















</div>