<?php session_start(); ?>
<div id="DetailTaxDiv1">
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
    

    $NilaiValidasi = trim($_POST['NilaiValidasi']);

    if ($NilaiValidasi == 1) {
        $JumlahBiayaKotor_FormAddCost = trim($_POST['JumlahBiayaKotor_FormAddCost']);
        $IdPoHd_Default_FormAddCost = trim($_POST['IdPoHd_Default_FormAddCost']);
        $IdProject_Default_FormAddCost = trim($_POST['IdProject_Default_FormAddCost']);

        //echo 'JumlahBiayaKotor_FormAddCost = '.$JumlahBiayaKotor_FormAddCost;

        if ($JumlahBiayaKotor_FormAddCost != '' and $JumlahBiayaKotor_FormAddCost > 0) {

            //mengambil coa ongkir ==> diambil dari budget barang
            $q1 = mysqli_query($koneksi, "SELECT
                                                    ms_inventory_barang.KdMsCoaProjectDt
                                                FROM
                                                    tr_po_dt,
                                                    ms_inventory_barang
                                                WHERE
                                                    tr_po_dt.IdPoHd = '" . $IdPoHd_Default_FormAddCost . "' AND
                                                    tr_po_dt.IdBarang = ms_inventory_barang.IdBarang 
                                                ");

            $data_q1 = mysqli_fetch_array($q1);
            $KdMsCoaProjectDt = $data_q1['KdMsCoaProjectDt'];


            //mengambil budget rap
            $q2 = mysqli_query($koneksi, "SELECT
                                                    SUM(tr_project_rap_dt.SubtotalRapDetail) as TotalRap
                                                FROM
                                                    tr_project_rap_dt,
                                                    tr_project_rap_hd
                                                WHERE
                                                    tr_project_rap_hd.IdTrRapHd = tr_project_rap_dt.IdTrRapHd AND
                                                    tr_project_rap_hd.IdProject = '" . $IdProject_Default_FormAddCost . "' AND
                                                    tr_project_rap_hd.StatusTrRapHd = 'd' AND
                                                    tr_project_rap_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "'
                                                ");

            $data_q2 = mysqli_fetch_array($q2);
            $TotalRap_Dba = $data_q2['TotalRap'];

            if ($TotalRap_Dba == '') {
                $TotalRap = 0;
            } else {
                $TotalRap = $TotalRap_Dba;
            }

            //mengambil budget yang sudah terpakai di po
            $TotalBudgetTerpakai_dba = 0;
            $q3 = mysqli_query($koneksi, "SELECT
                                                        tr_po_dt.Subtotal AS BudgetTerpakai,
                                                        tr_po_hd.Ppn As PpnTerpakai
                                                    FROM
                                                        tr_po_dt,
                                                        ms_inventory_barang,
                                                        tr_po_hd
                                                    WHERE
                                                        tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                        ms_inventory_barang.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                                        tr_po_dt.IdPoHd = tr_po_hd.IdPoHd AND
                                                        tr_po_hd.IdProject = '" . $IdProject_Default_FormAddCost . "'
                                                ");
            while ($data_q3 = mysqli_fetch_array($q3)) {
                $BudgetTerpakai = $data_q3['BudgetTerpakai'];
                $PpnTerpakai = $data_q3['PpnTerpakai'];

                if ($PpnTerpakai == 'n') {
                    //ppn
                    $q5 = mysqli_query($koneksi, "SELECT NilaiTax FROM ms_tax where NmTax = 'PPN' and StatusTax = 'y'");
                    $data_q5 = mysqli_fetch_array($q5);
                    $NilaiPpn_terpakai = $data_q5['NilaiTax'];

                    $DppTerpakai = floor($BudgetTerpakai / ((100 + $NilaiPpn_terpakai) / 100));
                } else {
                    $DppTerpakai = $BudgetTerpakai;
                }

                $TotalBudgetTerpakai_dba = $TotalBudgetTerpakai_dba + $DppTerpakai;
            }

            if ($TotalBudgetTerpakai_dba == '') {
                $TotalBudgetTerpakai_PoDt = 0;
            } else {
                $TotalBudgetTerpakai_PoDt = $TotalBudgetTerpakai_dba;
            }

            //mengambil total budget terpakai pada other cost
            $q3_1 = mysqli_query($koneksi, "SELECT
                                                        SUM(tr_po_cost_dt.JumlahKotor) AS BudgetTerpakaiCost
                                                    FROM
                                                        tr_po_cost_dt,
                                                        tr_po_hd
                                                    where
                                                        tr_po_cost_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                                        tr_po_cost_dt.IdPoHd = tr_po_hd.IdPoHd AND
                                                        tr_po_hd.IdProject = '" . $IdProject_Default_FormAddCost . "'
                                                ");
            $data_q3_1 = mysqli_fetch_array($q3_1);
            $BudgetTerpakaiCost_dba = $data_q3_1['BudgetTerpakaiCost'];

            if ($BudgetTerpakaiCost_dba == '') {
                $BudgetTerpakaiCost = 0;
            } else {
                $BudgetTerpakaiCost = $BudgetTerpakaiCost_dba;
            }

            //total
            $TotalBudgetTerpakai = $TotalBudgetTerpakai_PoDt + $BudgetTerpakaiCost;

            $LimitBudget = $TotalRap - $TotalBudgetTerpakai;
            $SelisihPemakaian = $LimitBudget - $JumlahBiayaKotor_FormAddCost;

            //echo 'TotalBudgetTerpakai_PoDt = '.$TotalBudgetTerpakai_PoDt.'<br>';
            //echo 'BudgetTerpakaiCost = '.$BudgetTerpakaiCost.'<br>';
            //echo 'TotalBudgetTerpakai = '.$TotalBudgetTerpakai.'<br>';

    ?>
            <div class="row">
                <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; COA Connected</div>
                <div class="col-sm text-right text-bold"><?php echo $KdMsCoaProjectDt; ?></div>
            </div>
            <div class="row">
                <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; RAP Full Budget</div>
                <div class="col-sm text-right"><?php echo number_format($TotalRap, 2, ',', '.'); ?></div>
            </div>
            <div class="row">
                <div class="col-sm"><i class="fa-solid fa-caret-right"></i> &nbsp; RAP Budget Used</div>
                <div class="col-sm text-right"><?php echo number_format($TotalBudgetTerpakai, 2, ',', '.'); ?></div>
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