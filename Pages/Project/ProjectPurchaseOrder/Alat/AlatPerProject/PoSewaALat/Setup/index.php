<?php
if (!in_array('130_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    
    include 'Function/DatePendek.php';

    $IdSpkSewaAlatHd = $_GET['detail_1'];
    $Asal = $_GET['detail_2'];
    $IdProjectDefault = $_GET['detail_3'];
    $TabWindow = $_GET['detail_4'];

    //mengambil data spk
    $q2 = mysqli_query($koneksi, "SELECT
                                        tr_spk_finalsewaalat_hd.TglSpKSewaHd,
                                        tr_spk_finalsewaalat_hd.IdMsAlat,
                                        tr_spk_finalsewaalat_hd.AwalSewa,
                                        tr_spk_finalsewaalat_hd.AkhirSewa,
                                        tr_spk_finalsewaalat_hd.IdSupplier,
                                        ms_supplier.NmSupplier,
                                        tr_spk_finalsewaalat_hd.StatusSPkSewaHd,
                                        tr_spk_finalsewaalat_hd.TotalPpn,
                                        tr_spk_finalsewaalat_hd.TotalPph,
                                        tr_spk_finalsewaalat_hd.TotalDpp,
                                        tr_spk_finalsewaalat_hd.IdTrRapHd,
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        tr_project_setting.TelegramNotif,
                                        tr_spk_finalsewaalat_hd.IdAlatReqDt,
                                        tr_spk_finalsewaalat_hd.KetSpkSewaHd,
                                        tr_project_setting.PakaiRap,
                                        tr_spk_finalsewaalat_hd.KdMsCoaProjectDt,
                                        tr_spk_finalsewaalat_hd.IdPaymentTerm AS IdPaymentTermDba,
                                        tr_spk_finalsewaalat_hd.KetPayTerm AS KetPayTermDba
                                    FROM
                                        tr_spk_finalsewaalat_hd,
                                        ms_supplier,
                                        tr_project,
                                        tr_project_setting
                                    WHERE
                                        tr_spk_finalsewaalat_hd.IdSpkSewaHd = '" . $IdSpkSewaAlatHd . "' AND
                                        tr_spk_finalsewaalat_hd.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_spk_finalsewaalat_hd.IdSupplier = ms_supplier.IdSupplier AND
                                        tr_spk_finalsewaalat_hd.IdProject = tr_project.IdProject AND
                                        tr_spk_finalsewaalat_hd.IdProject = tr_project_setting.IdProject 

                                    ");
    $data_q2 = mysqli_fetch_array($q2);
    $NmProject = $data_q2['NmProject'];
    $AlmtProject = $data_q2['AlmtProject'];
    $TelegramNotif  = $data_q2['TelegramNotif'];

    $TglSpKSewaHd = $data_q2['TglSpKSewaHd'];

    $IdMsAlat = $data_q2['IdMsAlat'];
    $NmMsAlat = $data_q2['NmMsAlat'];

    $AwalSewa = $data_q2['AwalSewa'];
    $AkhirSewa = $data_q2['AkhirSewa'];

    $IdSupplier = $data_q2['IdSupplier'];
    $NmSupplier = $data_q2['NmSupplier'];

    $KdMsCoaProjectDt  = $data_q2['KdMsCoaProjectDt'];

    $StatusSPkSewaHd =  $data_q2['StatusSPkSewaHd'];
    $IdTrRapHdDefault  =  $data_q2['IdTrRapHd'];

    $IdAlatReqDt  =  $data_q2['IdAlatReqDt'];

    $KetSpkSewaHd =  $data_q2['KetSpkSewaHd'];

    $PakaiRap =  $data_q2['PakaiRap'];

    //echo '$PakaiRap = '.$PakaiRap;

    $IdPaymentTermDba =  $data_q2['IdPaymentTermDba'];
    $KetPayTermDba =  $data_q2['KetPayTermDba'];

    if ($PakaiRap == 'y') {
        $q001 = mysqli_query($koneksi, "SELECT
                                            ms_coa_project_dt.NmMsCoaProjectDt
                                        FROM
                                            ms_coa_project_dt
                                        WHERE
                                            ms_coa_project_dt.KdMsCoaProjectDt = '$KdMsCoaProjectDt'
                                    ");
        $data_q001 = mysqli_fetch_assoc($q001);
        $NmMsCoaProjectDt =  $data_q001['NmMsCoaProjectDt'];
    }



    //mengambil budget alat sesuai rap
    $q3 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_project_rap_dt.SubtotalRapDetail) AS TotalBudget_05
                                    FROM
                                        tr_project_rap_hd,
                                        tr_project_rap_dt
                                    WHERE
                                        tr_project_rap_hd.IdTrRapHd = tr_project_rap_dt.IdTrRapHd AND
                                        tr_project_rap_hd.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_project_rap_hd.IdTrRapHd = '" . $IdTrRapHdDefault . "' AND
                                        tr_project_rap_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                        tr_project_rap_hd.StatusTrRapHd = 'd'
                                ");

    $data_q3 = mysqli_fetch_array($q3);
    $TotalBudget_05 = $data_q3['TotalBudget_05'];

    //===================> mengambil budget tepakai (sewa = tr_spk_finalsewaalat_dt) ==> SEWA
    $q4 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_spk_finalsewaalat_dt.TotalDpp) AS TotalBudgetTerpakai_Sewa
                                    FROM
                                        tr_spk_finalsewaalat_hd,
                                        tr_spk_finalsewaalat_dt
                                    WHERE
                                        tr_spk_finalsewaalat_hd.IdTrRapHd = '" . $IdTrRapHdDefault . "' AND
                                        tr_spk_finalsewaalat_hd.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_spk_finalsewaalat_hd.IdSpkSewaHd = tr_spk_finalsewaalat_dt.IdSpkSewaHd AND
                                        tr_spk_finalsewaalat_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                        tr_spk_finalsewaalat_dt.StatusSpkSewaDt = 'b' AND
                                        tr_spk_finalsewaalat_dt.IdSpkSewaHd != '" . $IdSpkSewaAlatHd . "'
                                ");

    $data_q4 = mysqli_fetch_array($q4);
    $TotalBudgetTerpakai_Sewa = $data_q4['TotalBudgetTerpakai_Sewa'];

    //===================> mengambil budget tepakai (beli = tr_spk_alatbeli_dt)
    $q4_2 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_spk_alatbeli_dt.TotalDpp) AS TotalBudgetTerpakai_Beli
                                    FROM
                                        tr_spk_alatbeli_hd,
                                        tr_spk_alatbeli_dt
                                    WHERE
                                        tr_spk_alatbeli_hd.IdTrRapHd = '" . $IdTrRapHdDefault . "' AND
                                        tr_spk_alatbeli_hd.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_spk_alatbeli_hd.IdSpkAlatbeliHd  = tr_spk_alatbeli_dt.IdSpkAlatbeliHd  AND
                                        tr_spk_alatbeli_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                        tr_spk_alatbeli_dt.StatusAlatBeliDt = 'b' AND
                                        tr_spk_alatbeli_dt.IdSpkAlatbeliHd != '" . $IdSpkSewaAlatHd . "'
                                ");
    $data_q4_2 = mysqli_fetch_array($q4_2);
    $TotalBudgetTerpakai_Beli = $data_q4_2['TotalBudgetTerpakai_Beli'];

    //===================> mengambil budget tepakai (maintain = tr_spk_maintainalat_dt)
    $q4_3 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_spk_maintainalat_dt.TotalDpp) AS TotalBudgetTerpakai_Main
                                    FROM
                                        tr_spk_maintainalat_hd,
                                        tr_spk_maintainalat_dt
                                    WHERE
                                        tr_spk_maintainalat_hd.IdTrRapHd = '" . $IdTrRapHdDefault . "' AND
                                        tr_spk_maintainalat_hd.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_spk_maintainalat_hd.IdSpkMainAlatHd   = tr_spk_maintainalat_dt.IdSpkMainAlatHd  AND
                                        tr_spk_maintainalat_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                        tr_spk_maintainalat_dt.IdSpkMainAlatHd != '" . $IdSpkSewaAlatHd . "'
                                ");
    $data_q4_3 = mysqli_fetch_array($q4_3);
    $TotalBudgetTerpakai_Main = $data_q4_3['TotalBudgetTerpakai_Main'];

    //========> Alat COSTS 
    //====> Cost Beli
    $q4_4 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_alat_cost_dt.JumlahKotor) AS TotalBudgetTerpakai_CostBeli
                                    FROM
                                        tr_alat_cost_dt,
                                        tr_spk_alatbeli_hd
                                    WHERE
                                        tr_spk_alatbeli_hd.IdTrRapHd = '" . $IdTrRapHdDefault . "' AND
                                        tr_spk_alatbeli_hd.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_spk_alatbeli_hd.IdSpkAlatbeliHd  = tr_alat_cost_dt.IdSpkAlatbeliHd  AND
                                        tr_alat_cost_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                        tr_alat_cost_dt.IdSpkAlatbeliHd != '" . $IdSpkSewaAlatHd . "'
                                ");
    $data_q4_4 = mysqli_fetch_array($q4_4);
    $TotalBudgetTerpakai_CostBeli = $data_q4_4['TotalBudgetTerpakai_CostBeli'];


    //====> Cost Sewa
    $q4_5 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_alat_cost_dt.JumlahKotor) AS TotalBudgetTerpakai_CostSewa
                                    FROM
                                        tr_alat_cost_dt,
                                        tr_spk_finalsewaalat_hd
                                    WHERE
                                        tr_spk_finalsewaalat_hd.IdTrRapHd = '" . $IdTrRapHdDefault . "' AND
                                        tr_spk_finalsewaalat_hd.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_spk_finalsewaalat_hd.IdSpkSewaHd  = tr_alat_cost_dt.IdSpkAlatbeliHd  AND
                                        tr_alat_cost_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                        tr_alat_cost_dt.IdSpkAlatbeliHd != '" . $IdSpkSewaAlatHd . "'
                                ");
    $data_q4_5 = mysqli_fetch_array($q4_5);
    $TotalBudgetTerpakai_CostSewa = $data_q4_5['TotalBudgetTerpakai_CostSewa'];


    //====> Cost Maintain
    $q4_6 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_alat_cost_dt.JumlahKotor) AS TotalBudgetTerpakai_CostMain
                                    FROM
                                        tr_alat_cost_dt,
                                        tr_spk_maintainalat_hd
                                    WHERE
                                        tr_spk_maintainalat_hd.IdTrRapHd = '" . $IdTrRapHdDefault . "' AND
                                        tr_spk_maintainalat_hd.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_spk_maintainalat_hd.IdSpkMainAlatHd  = tr_alat_cost_dt.IdSpkAlatbeliHd  AND
                                        tr_alat_cost_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                        tr_alat_cost_dt.IdSpkAlatbeliHd != '" . $IdSpkSewaAlatHd . "'
                                ");
    $data_q4_6 = mysqli_fetch_array($q4_6);
    $TotalBudgetTerpakai_CostMain = $data_q4_6['TotalBudgetTerpakai_CostMain'];

    $TotalBudgetTerpakai_AllCost = $TotalBudgetTerpakai_CostBeli + $TotalBudgetTerpakai_CostSewa + $TotalBudgetTerpakai_CostMain;


    //=============> FROM MANUAL BILLS
    $q4_7 = mysqli_query($koneksi, "SELECT
                                        SUM(tr_manualbill_dt.NilaiDpp) AS TotalBudgetTerpakai_Mvb
                                    FROM
                                        tr_manualbill,
                                        tr_manualbill_dt
                                    WHERE
                                        tr_manualbill.IdTrRapHd = '$IdTrRapHdDefault' AND
                                        tr_manualbill.IdProject = '$IdProjectDefault' AND
                                        tr_manualbill.IdMvb  = tr_manualbill_dt.IdMvb  AND
                                        tr_manualbill_dt.KdMsCoaProjectDt = '" . $KdMsCoaProjectDt . "' AND
                                        tr_manualbill_dt.IdMvb != '" . $IdSpkSewaAlatHd . "'
                                ");
    $data_q4_7 = mysqli_fetch_array($q4_7);
    $TotalBudgetTerpakai_Mvb = $data_q4_7['TotalBudgetTerpakai_Mvb'];

    /*
    echo 'TotalBudgetTerpakai_Mvb = ' . $TotalBudgetTerpakai_Mvb . '<br>';
    echo 'TotalBudgetTerpakai_CostBeli = ' . $TotalBudgetTerpakai_CostBeli . '<br>';
    echo 'TotalBudgetTerpakai_CostSewa = ' . $TotalBudgetTerpakai_CostSewa . '<br>';
    echo 'TotalBudgetTerpakai_CostMain = ' . $TotalBudgetTerpakai_CostMain . '<br>';
    echo 'TotalBudgetTerpakai_AllCost = ' . $TotalBudgetTerpakai_AllCost . '<br>';
    echo 'TotalBudgetTerpakai_Mvb = ' . $TotalBudgetTerpakai_Mvb . '<br>';
    */


    //Avaiable budget
    $AvailBudget_05 = $TotalBudget_05 - $TotalBudgetTerpakai_Sewa - $TotalBudgetTerpakai_Beli - $TotalBudgetTerpakai_Main - $TotalBudgetTerpakai_AllCost - $TotalBudgetTerpakai_Mvb;


?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Sewa | <?php echo $IdSpkSewaAlatHd; ?></title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6 ">
                        <?php echo $NmProject; ?><br>
                        <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                    </div>
                    <div class="col-sm-6 text-right">
                        <h4>
                            <small>SPK Sewa Alat Setup</small><br>
                        </h4>
                    </div>
                    <div class="col-sm-12">

                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a href="media?page=c301" style='text-decoration: none; color:aqua'>Alat Dashboard</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=c302&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=4'); ?>"><?php echo $NmProject; ?></a></li>
                            <li class="breadcrumb-item active"><?php echo $IdSpkSewaAlatHd; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <div id="pesan-sukses" class="callout callout-success"></div>

                <?php
                require_once 'Form_AddItemSpk.php';
                require_once 'Form_HapusIsiDraft.php';
                require_once 'Form_RubahUrutan.php';
                ?>

                <form method="post" action="Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Setup/Save_SubmitSpk.php" autocomplete="off">
                    <!-- button -->
                    <div class="row">
                        <div class="col-4">
                            <div class="row">
                                <div class="col-4">
                                    <a onclick="location.href='media?page=c302&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=4'); ?>'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to List</a>
                                </div>

                                <?php
                                if ($StatusSPkSewaHd == 'a') {
                                    if ($Asal == 'Setup') {
                                        echo '
                                            <div class="col-4">
                                                <input type="submit" name="Btn_save" value="Save" class="btn btn-primary btn-xs col" onclick="return confirm(`Apakah anda yakin akan save data ini ?`)" />
                                            </div>

                                            <div class="col-4">
                                                <input type="submit" name="BtnSubmitSetupDraft" value="Submit SPK" class="btn btn-info btn-xs col-12" onclick="return confirm(`Apakah anda yakin akan submit  SPK ini ?`)" />
                                            </div>
                                        ';
                                    }
                                }

                                if ($StatusSPkSewaHd == 'h') {
                                    echo '
                                        <div class="col-4">
                                            <input type="submit" name="Btn_unsubmit" value="Unsubmit" class="btn btn-outline-info btn-xs col" onclick="return confirm(`Apakah anda yakin akan unsubmit data ini ?`)" />
                                        </div>
                                    ';

                                    if (in_array('130_y', $ValidasiPost)) {
                                        echo '
                                            <div class="col-4">
                                                <input type="submit" name="BtnPostingSetupDraft" value="Posting" class="btn bg-fuchsia btn-xs col" onclick="return confirm(`Apakah anda yakin akan posting data ini ?`)" />
                                            </div>
                                        ';
                                    }
                                }

                                if ($StatusSPkSewaHd == 'b') {
                                     if (in_array('130_y', $ValidasiPost) or in_array('130_y', $ValidasiApprove)) {
                                        echo '
                                            <div class="col-4">
                                                <input type="submit" name="BtnUnpost" value="Unpost" class="btn btn-outline-danger btn-xs col" onclick="return confirm(`Apakah anda yakin akan unpost data ini ?`)" />
                                            </div>
                                        ';
                                     }

                                    if (in_array('130_y', $ValidasiApprove)) {
                                        echo '
                                            <div class="col-4">
                                                <input type="submit" name="BtnApproveSetupDraft" value="Approve" class="btn btn-success btn-xs col" onclick="return confirm(`Apakah anda yakin akan approve data ini ?`)" />
                                            </div>
                                        ';
                                    }
                                }
                                ?>
                            </div>
                        </div>

                        <!-- button detail -->
                        <div class="col-4">
                            <?php
                            if ($StatusSPkSewaHd == 'a') {
                                if ($Asal == 'Setup') {
                                    echo '<a data-toggle="modal" data-target="#Form_AddItemSpk" onclick="AddItemSpk();" class="btn btn-outline-warning btn-xs col-4">Add Detail Item</a>';
                                }
                            }

                            if ($StatusSPkSewaHd == 'c') {
                                $aa = ('detail_1=' . $IdSpkSewaAlatHd . '&detail_2=' . $IdProjectDefault . '&detail_3=AdminHo&detail_4=0&detail_5=4');
                                echo "<a href='media?page=C287&$aa' class='btn btn-info btn-xs col-4'>Monitoring</a>";
                            }
                            ?>
                        </div>

                        <!-- Status -->
                        <div class="col-4 ml-auto">
                            <?php
                            if ($StatusSPkSewaHd != 'v') {

                                //STATUS ARROW
                                $statusSteps = [
                                    'a' => 1, // INPUT
                                    'h' => 2, // SUBMIT
                                    'b' => 3, // POSTED
                                    'c' => 4  // APPROVED
                                ];

                                $activeStep = isset($statusSteps[$StatusSPkSewaHd]) ? $statusSteps[$StatusSPkSewaHd] : 0;

                                $labels = ['INPUT', 'SUBMIT', 'POSTED', 'APPROVED'];

                                echo '<div class="row justify-content-end text-right align-items-center">';
                                foreach ($labels as $index => $label) {
                                    $stepNumber = $index + 1;
                                    $badgeClass = ($stepNumber <= $activeStep) ? 'badge-warning' : 'badge-secondary';

                                    echo '
                                            <div class="col-auto">
                                                <span class="badge ' . $badgeClass . ' text-xs col-sm-12">' . $label . '</span>
                                            </div>';

                                    // Tambahkan panah kecuali di akhir
                                    if ($stepNumber < count($labels)) {
                                        echo '<div class="col-sm-1"><i class="fa-solid fa-angles-right"></i></div>';
                                    }
                                }
                                echo '</div>';
                            } else {
                                echo '<div class="row">';
                                echo '  <div class="col text-right">';
                                echo '    <span class="badge badge-danger text-sm">VOID</span>';
                                echo '  </div>';
                                echo '</div>';
                            }
                            ?>

                        </div>
                    </div>

                    <br>

                    <div class="row">
                        <!-- header -->
                        <?php include 'view_header.php'; ?>

                        <!-- detail info -->
                        <div class="col-sm">
                            <div id="view"><?php include "View_DetailFinalSpk.php"; ?></div>
                        </div>

                    </div>

                    <input type="text" id="IdSpkSewaAlatHd_view" name="IdSpkSewaAlatHd_FormSubmit" value="<?php echo $IdSpkSewaAlatHd; ?>" hidden readonly>
                    <input type="text" id="Asal_view" name="Asal_FormSubmit" value="<?php echo $Asal; ?>" hidden readonly>
                    <input type="number" id="IdProjectDefault_view" name="IdProjectDefault_FormSubmit" value="<?php echo $IdProjectDefault; ?>" hidden readonly>

                    <input type="text" id="TelegramNotif_view" name="TelegramNotif_FormSubmit" value="<?php echo $TelegramNotif; ?>" hidden readonly>
                    <input type="text" id="NmProjectDefault_view" name="NmProjectDefault_FormSubmit" value="<?php echo $NmProject; ?>" hidden readonly>

                    <input type="text" id="IdTrRapHdDefault_view" name="IdTrRapHdDefault_FormSubmit" value="<?php echo $IdTrRapHdDefault; ?>" hidden readonly>

                    <input type="text" id="KdMsCoaProjectDt_view" name="KdMsCoaProjectDt_FormSubmit" value="<?php echo $KdMsCoaProjectDt; ?>" hidden readonly>
                    <input type="text" id="AvailBudget_05_view" name="AvailBudget_05_view" value="<?php echo $AvailBudget_05; ?>" hidden readonly>

                    <input type="text" id="PakaiRap_view" name="PakaiRap_view" value="<?php echo $PakaiRap; ?>" hidden readonly>
                </form>
            </div>

            <script src="Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Setup/AjaxFinalSpk.js"></script>
        </section>

    </body>

    </html>
<?php

}
?>

<!-- AddIsiDraft Draft button -->
<script>
    function AddItemSpk() {
        $("#PesanError_AddItemSpk, #Loading_AddItemSpk, #BtnReset_AddItemSpk").hide();
        $("#ModalTitle_AddItemSpk").html("Add Detail Item");

        $('#Form_AddItemSpk').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormAddIsiDraft").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkSewaAlatHd_view = $("#IdSpkSewaAlatHd_view").val();
        $("#IdSpkSewaAlatHd_FormAddIsiDraft").val(IdSpkSewaAlatHd_view).attr("readonly", "readonly");

        var Asal_view = $("#Asal_view").val();
        $("#Asal_FormAddIsiDraft").val(Asal_view).attr("readonly", "readonly");

        var AvailBudget_05_view = $("#AvailBudget_05_view").val();
        $("#AvailBudget_FormAddIsiDraft").val(AvailBudget_05_view).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormAddIsiDraft").val(PakaiRap_view).attr("readonly", "readonly");

        //tele
        var TelegramNotif_view = $("#TelegramNotif_view").val();
        $("#TelegramNotif_FormAddIsiDraft").val(TelegramNotif_view).attr("readonly", "readonly");

        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormAddIsiDraft").val(NmProjectDefault_view).attr("readonly", "readonly");

        //Conten
        var KdMsCoaProjectDt_view = $("#KdMsCoaProjectDt_view").val();
        $("#KdMsCoaProjectDt_FormAddIsiDraft").val(KdMsCoaProjectDt_view).attr("readonly", "readonly");



    }
</script>