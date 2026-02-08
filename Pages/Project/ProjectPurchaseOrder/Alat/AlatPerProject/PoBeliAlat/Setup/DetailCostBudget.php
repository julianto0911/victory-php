<?php session_start(); ?>
<div id="DetailTaxDiv1">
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

    $NilaiValidasi = trim($_POST['NilaiValidasi']);



    if ($NilaiValidasi == 1) {
        $JumlahBiayaKotor_FormAddCost = trim($_POST['JumlahBiayaKotor_FormAddCost']);
        $IdPoHd_Default_FormAddCost = trim($_POST['IdPoHd_Default_FormAddCost']);
        $IdProject_Default_FormAddCost = trim($_POST['IdProject_Default_FormAddCost']);
        $IdTrRapHd_FormAddCost = trim($_POST['IdTrRapHd_FormAddCost']);

        //echo 'JumlahBiayaKotor_FormAddCost = ' . $JumlahBiayaKotor_FormAddCost . '<br>';
        //echo 'IdPoHd_Default_FormAddCost = '.$IdPoHd_Default_FormAddCost.'<br>';
        //echo 'IdProject_Default_FormAddCost = '.$IdProject_Default_FormAddCost.'<br>';
        //echo 'IdTrRapHd_FormAddCost = '.$IdTrRapHd_FormAddCost.'<br>';

        if ($JumlahBiayaKotor_FormAddCost != '' and $JumlahBiayaKotor_FormAddCost > 0) {
            //echo 'JumlahBiayaKotor_FormAddCost = ' . $JumlahBiayaKotor_FormAddCost . '<br>';

            //mengambil coa ongkir ==> diambil dari budget barang
            $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_spk_alatbeli_dt.KdMsCoaProjectDt,
                                                    ms_coa_project_dt.NmMsCoaProjectDt
                                                FROM
                                                    tr_spk_alatbeli_dt,
                                                    tr_spk_alatbeli_hd,
                                                    ms_coa_project_dt
                                                WHERE
                                                    tr_spk_alatbeli_dt.IdSpkAlatbeliHd = '" . $IdPoHd_Default_FormAddCost . "' AND
                                                    tr_spk_alatbeli_dt.IdSpkAlatbeliHd = tr_spk_alatbeli_hd.IdSpkAlatbeliHd AND
                                                    tr_spk_alatbeli_hd.IdTrRapHd = '" . $IdTrRapHd_FormAddCost . "' AND
                                                    tr_spk_alatbeli_hd.IdProject = '" . $IdProject_Default_FormAddCost . "' AND
                                                    tr_spk_alatbeli_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt

                                                ");

            $data_q1 = mysqli_fetch_array($q1);
            $KdMsCoaProjectDt = $data_q1['KdMsCoaProjectDt'];
            $NmMsCoaProjectDt = $data_q1['NmMsCoaProjectDt'];




            //total budget
            $q31 = mysqli_query($koneksi, "SELECT
                                                        SUM(tr_project_rap_dt.SubtotalRapDetail) AS TotalBudget_Rap
                                                    FROM
                                                        tr_project_rap_dt,
                                                        ms_coa_project_dt,
                                                        ms_coa_project_hd,
                                                        tr_project_rap_hd
                                                    WHERE
                                                        tr_project_rap_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt and
                                                        ms_coa_project_dt.KdMsCoaProjectHd = ms_coa_project_hd.KdMsCoaProjectHd and
                                                        ms_coa_project_hd.KdMsCoaProjectHd = 5 AND
                                                        tr_project_rap_dt.IdTrRapHd = tr_project_rap_hd.IdTrRapHd AND
                                                        tr_project_rap_hd.IdProject = '" . $IdProject_Default_FormAddCost . "' AND
                                                        tr_project_rap_hd.StatusTrRapHd = 'd' AND
                                                        tr_project_rap_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                                        tr_project_rap_hd.IdTrRapHd = '" . $IdTrRapHd_FormAddCost . "'
                                                ");

            $data_q31 = mysqli_fetch_array($q31);
            $TotalBudget_Rap_dba = $data_q31['TotalBudget_Rap'];

            if ($TotalBudget_Rap_dba == '') {
                $TotalBudget_Rap = 0;
            } else {
                $TotalBudget_Rap = $TotalBudget_Rap_dba;
            }




            //=====> SEWA
            $q32 = mysqli_query($koneksi, "SELECT
                                                            SUM(tr_spk_finalsewaalat_dt.TotalDpp) AS TotalBudgetTerpakai_Sewa
                                                        FROM
                                                            tr_spk_finalsewaalat_hd,
                                                            tr_spk_finalsewaalat_dt
                                                        WHERE
                                                            tr_spk_finalsewaalat_hd.IdTrRapHd = '" . $IdTrRapHd_FormAddCost . "' AND
                                                            tr_spk_finalsewaalat_hd.IdProject = '" . $IdProject_Default_FormAddCost . "' AND
                                                            tr_spk_finalsewaalat_hd.IdSpkSewaHd = tr_spk_finalsewaalat_dt.IdSpkSewaHd AND
                                                            tr_spk_finalsewaalat_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' 
                                                    ");

            $data_q32 = mysqli_fetch_array($q32);
            $TotalBudgetTerpakai_Sewa_dba = $data_q32['TotalBudgetTerpakai_Sewa'];

            if ($TotalBudgetTerpakai_Sewa_dba == '') {
                $TotalBudgetTerpakai_Sewa = 0;
            } else {
                $TotalBudgetTerpakai_Sewa = $TotalBudgetTerpakai_Sewa_dba;
            }



            //=====> BELI
            $q33 = mysqli_query($koneksi, "SELECT
                                                            SUM(tr_spk_alatbeli_dt.TotalDpp) AS TotalBudgetTerpakai_Beli
                                                        FROM
                                                            tr_spk_alatbeli_hd,
                                                            tr_spk_alatbeli_dt
                                                        WHERE
                                                            tr_spk_alatbeli_hd.IdTrRapHd = '" . $IdTrRapHd_FormAddCost . "' AND
                                                            tr_spk_alatbeli_hd.IdProject = '" . $IdProject_Default_FormAddCost . "' AND
                                                            tr_spk_alatbeli_hd.IdSpkAlatbeliHd = tr_spk_alatbeli_dt.IdSpkAlatbeliHd AND
                                                            tr_spk_alatbeli_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                                            tr_spk_alatbeli_hd.IdSpkAlatbeliHd != '" . $IdPoHd_Default_FormAddCost . "'
                                                    ");
            $data_q33 = mysqli_fetch_array($q33);
            $TotalBudgetTerpakai_Beli_dba = $data_q33['TotalBudgetTerpakai_Beli'];

            if ($TotalBudgetTerpakai_Beli_dba == '') {
                $TotalBudgetTerpakai_Beli = 0;
            } else {
                $TotalBudgetTerpakai_Beli = $TotalBudgetTerpakai_Beli_dba;
            }



            //=====> COST
            $q3_1 = mysqli_query($koneksi, "SELECT
                                                            SUM(tr_alat_cost_dt.JumlahKotor) AS BudgetTerpakaiCost
                                                        FROM
                                                            tr_alat_cost_dt,
                                                            tr_spk_alatbeli_hd
                                                        where
                                                            tr_alat_cost_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                                            tr_alat_cost_dt.IdSpkAlatbeliHd = tr_spk_alatbeli_hd.IdSpkAlatbeliHd AND
                                                            tr_spk_alatbeli_hd.IdProject = '" . $IdProject_Default_FormAddCost . "' AND
                                                            tr_spk_alatbeli_hd.IdTrRapHd = '" . $IdTrRapHd_FormAddCost . "' 
                                                    ");
            $data_q3_1 = mysqli_fetch_array($q3_1);
            $BudgetTerpakaiCost_dba = $data_q3_1['BudgetTerpakaiCost'];

            if ($BudgetTerpakaiCost_dba == '') {
                $BudgetTerpakaiCost = 0;
            } else {
                $BudgetTerpakaiCost = $BudgetTerpakaiCost_dba;
            }
            //echo 'BudgetTerpakaiCost = ' . $BudgetTerpakaiCost . '<br>';

            //====> MAINTAIN
            $q1_maintain = mysqli_query($koneksi, "SELECT
                                                            SUM(tr_spk_maintainalat_dt.TotalDpp) AS UsedBudget_main
                                                        FROM
                                                            tr_spk_maintainalat_dt,
                                                            tr_spk_maintainalat_hd
                                                        WHERE
                                                            tr_spk_maintainalat_dt.IdSpkMainAlatHd  = tr_spk_maintainalat_hd.IdSpkMainAlatHd  AND
                                                            tr_spk_maintainalat_hd.IdTrRapHd = '" . $IdTrRapHd_FormAddCost . "' AND
                                                            tr_spk_maintainalat_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                                            tr_spk_maintainalat_hd.IdProject = '" . $IdProject_Default_FormAddCost . "' 
                                                    ");

            $data_q1_maintain = mysqli_fetch_array($q1_maintain);
            $UsedBudget_main = $data_q1_maintain['UsedBudget_main'];


            //====> MANUAL BILLS
            $q4_7 = mysqli_query($koneksi, "SELECT
                                                    SUM(tr_manualbill_dt.NilaiDpp) AS TotalBudgetTerpakai_Mvb
                                                FROM
                                                    tr_manualbill,
                                                    tr_manualbill_dt
                                                WHERE
                                                    tr_manualbill.IdTrRapHd = '$IdTrRapHd_FormAddCost' AND
                                                    tr_manualbill.IdProject = '$IdProject_Default_FormAddCost' AND
                                                    tr_manualbill.IdMvb  = tr_manualbill_dt.IdMvb  AND
                                                    tr_manualbill_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' 
                                            ");

            $data_q4_7 = mysqli_fetch_array($q4_7);
            $TotalBudgetTerpakai_Mvb = $data_q4_7['TotalBudgetTerpakai_Mvb'];




            //Open limit
            $LimitBudget = $TotalBudget_Rap - $TotalBudgetTerpakai_Beli - $TotalBudgetTerpakai_Sewa - $BudgetTerpakaiCost - $UsedBudget_main - $TotalBudgetTerpakai_Mvb;

            //sisa
            $SelisihPemakaian = $LimitBudget - $JumlahBiayaKotor_FormAddCost;

            //echo 'TotalBudgetTerpakai_PoDt = '.$TotalBudgetTerpakai_PoDt.'<br>';
            //echo 'BudgetTerpakaiCost = '.$BudgetTerpakaiCost.'<br>';
            //echo 'TotalBudgetTerpakai = ' . $TotalBudgetTerpakai . '<br>';

    ?>
            <div class="row">
                <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; COA Connected</div>
                <div class="col-sm text-right text-bold"><?php echo $KdMsCoaProjectDt . ' - ' . $NmMsCoaProjectDt; ?></div>
            </div>
            <div class="row">
                <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; RAP Full Budget</div>
                <div class="col-sm text-right"><?php echo number_format($TotalBudget_Rap, 2, ',', '.'); ?></div>
            </div>
            <div class="row">
                <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; Used(Sewa)</div>
                <div class="col-sm text-right"><?php echo number_format($TotalBudgetTerpakai_Sewa, 2, ',', '.'); ?></div>
            </div>
            <div class="row">
                <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; Used(Beli)</div>
                <div class="col-sm text-right"><?php echo number_format($TotalBudgetTerpakai_Beli, 2, ',', '.'); ?></div>
            </div>
            <div class="row">
                <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; Used(Cost)</div>
                <div class="col-sm text-right"><?php echo number_format($BudgetTerpakaiCost, 2, ',', '.'); ?></div>
            </div>
            <div class="row">
                <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; Used(Maintain)</div>
                <div class="col-sm text-right"><?php echo number_format($UsedBudget_main, 2, ',', '.'); ?></div>
            </div>
            <div class="row">
                <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; Used(Manual Bills)</div>
                <div class="col-sm text-right"><?php echo number_format($TotalBudgetTerpakai_Mvb, 2, ',', '.'); ?></div>
            </div>
            <div class="row">
                <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; Open RAP Limit</div>
                <div class="col-sm text-right"><?php echo number_format($LimitBudget, 2, ',', '.'); ?></div>
            </div>
            <div class="row">
                <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; Total This Order</div>
                <div class="col-sm text-right"><?php echo number_format($JumlahBiayaKotor_FormAddCost, 2, ',', '.'); ?></div>
            </div>

            <div class="row">
                <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; Open Limit(After This Order)</div>
                <div class="col-sm text-right"><?php echo number_format($SelisihPemakaian, 2, ',', '.'); ?></div>
            </div>
            <?php

            if ($SelisihPemakaian >= 0) {
                echo '<li><i class="fa-solid fa-square-check text-success"></i> <i class = "text-success">Validation Passed !!</i></li>';
            ?>
                <input type="number" Id="NilaiValidasi_FormAddCost" value="<?php echo $NilaiValidasi; ?>" readonly hidden>
                <input type="number" Id="TotalSummary_FormAddCost" value="<?php echo $SelisihPemakaian; ?>" readonly hidden>
                <input type="number" Id="TotalThisOrder_FormAddCost" value="<?php echo $JumlahBiayaKotor_FormAddCost; ?>" readonly hidden>
                <input type="number" Id="KdMsCoaProjectDt_FormAddCost" value="<?php echo $KdMsCoaProjectDt; ?>" readonly hidden>
    <?php
            } else {
                echo '<li><i class="fa-solid fa-circle-xmark text-danger"></i> <i class = "text-danger">Validation Failed !!</i></li>';
            }
        } else {
            echo '<quote class = "text-warning"><i class="icon fas fa-exclamation-triangle"></i> Silahkan isi jumlah biaya dulu !</quote>';
        }
    }

    ?>
</div>