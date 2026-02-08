<?php
if (!in_array('130_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
<?php
} else {
    
    include 'Function/DatePendek.php';
    //include 'Function/DateTigaDigit.php';
    //include 'Function/MixFuncAll.php';

    $IdSpkAlatbeliHd  = $_GET['detail_1'];
    $Asal = $_GET['detail_2'];
    $IdProjectDefault = $_GET['detail_3'];
    $TabWindow = $_GET['detail_4'];

    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        tr_spk_maintainalat_hd.IdAlatReqDt,
                                        tr_spk_maintainalat_hd.TglSpkAlatMainHd,
                                        tr_spk_maintainalat_hd.IdSupplier AS IdSupplierDba,
                                        tr_spk_maintainalat_hd.IdTrRapHd,
                                        tr_spk_maintainalat_hd.IdCurrency AS IdCurrencyDba,
                                        tr_spk_maintainalat_hd.KetAlatMainHd,
                                        tr_project_setting.TelegramNotif,
                                        tr_spk_maintainalat_hd.StatusSpkAlatMainHd,
                                        tr_project_setting.PakaiRap,
                                        sys_currency.NmCurrency,
                                        sys_currency.KetCurrency,
                                        ms_supplier.NmSupplier,
                                        tr_spk_maintainalat_hd.KetPayTerm,
                                        ms_payment_term.NmPaymentTerm
                                    FROM
                                        tr_project,
                                        tr_spk_maintainalat_hd,
                                        tr_project_setting,
                                        sys_currency,
                                        ms_supplier,
                                        ms_payment_term
                                    WHERE
                                        tr_project.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_spk_maintainalat_hd.IdProject = tr_project.IdProject AND
                                        tr_spk_maintainalat_hd.IdSpkMainAlatHd   = '" . $IdSpkAlatbeliHd . "' AND
                                        tr_spk_maintainalat_hd.IdProject = tr_project_setting.IdProject AND
                                        sys_currency.IdCurrency = tr_spk_maintainalat_hd.IdCurrency AND
                                        ms_supplier.IdSupplier = tr_spk_maintainalat_hd.IdSupplier AND
                                        tr_spk_maintainalat_hd.IdPaymentTerm = ms_payment_term.IdPaymentTerm 
                                    ");

    $data_q1 = mysqli_fetch_array($q1);
    //header info
    $NmProject = $data_q1['NmProject'];
    $AlmtProject = $data_q1['AlmtProject'];
    $TelegramNotif = $data_q1['TelegramNotif'];
    $PakaiRap = $data_q1['PakaiRap'];

    //kontent
    $IdAlatReqDt = $data_q1['IdAlatReqDt'];
    $TglSpkAlatMainHd = $data_q1['TglSpkAlatMainHd'];
    $IdSupplierDba = $data_q1['IdSupplierDba'];
    $IdTrRapHd = $data_q1['IdTrRapHd'];
    $IdCurrencyDba = $data_q1['IdCurrencyDba'];
    $KetAlatMainHd = $data_q1['KetAlatMainHd'];
    $StatusSpkAlatMainHd = $data_q1['StatusSpkAlatMainHd'];

    $NmCurrency = $data_q1['NmCurrency'];
    $KetCurrency = $data_q1['KetCurrency'];
    $NmSupplier = $data_q1['NmSupplier'];

    $IdPaymentTermDba = $data_q1['IdPaymentTerm'];
    $KetPayTermDba  = $data_q1['KetPayTerm'];

    $NmPaymentTerm = $data_q1['NmPaymentTerm'];

?>

    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Maintain | <?php echo $IdSpkAlatbeliHd; ?></title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
        <style>
            /* Chrome, Safari, Edge, Opera */
            input::-webkit-outer-spin-button,
            input::-webkit-inner-spin-button {
                -webkit-appearance: none;
                margin: 0;
            }

            /* Firefox */
            input[type=number] {
                -moz-appearance: textfield;
            }
        </style>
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
                            <small>PO Maintenance Alat</small><br>
                        </h4>
                    </div>
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a href="media?page=c301" style='text-decoration: none; color:aqua'>Alat Dashboard</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=c302&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=5'); ?>"><?php echo $NmProject; ?></a></li>
                            <li class="breadcrumb-item active"><?php echo $IdSpkAlatbeliHd; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div id="pesan-sukses" class="callout callout-success"></div>
                <?php
                require_once 'Form_AddItemBeli.php';
                require_once 'Form_AddOtherCost.php';

                require_once 'Form_DelItem.php';
                require_once 'Form_DelOtherCost.php';

                require_once 'Form_RubahUrutan.php';
                ?>

                <form method="post" action="Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Maintain/Setup/SaveSubmit.php" autocomplete="off">
                    <div class="row">

                        <!-- button left -->
                        <div class="col-4">
                            <div class="row">
                                <div class="col-4">
                                    <a onclick="location.href='media?page=c302&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=5'); ?>'" class="btn btn-secondary btn-xs col"><i class="fa-solid fa-backward"></i> Back to List</a>
                                </div>
                                <?php
                                //input
                                if ($StatusSpkAlatMainHd == 'a') {
                                    if (in_array('130_y', $ValidasiInput)) {
                                        echo '
                                                <div class="col-4">
                                                    <input type="submit" name="bttn_Save" value="Save" class="btn btn-primary btn-xs col" onclick="return confirm(`Apakah anda yakin akan save PO ini ?`);" />
                                                </div>
                                            ';

                                        echo '
                                            <div class="col-4">
                                                <input type="submit" name="bttn_SubmitPo" value="Submit PO" class="btn btn-info btn-xs col" onclick="return confirm(`Apakah anda yakin akan submit PO ini ?`);" />
                                            </div>
                                        ';
                                    }
                                }

                                //posting
                                if ($StatusSpkAlatMainHd == 'h') {
                                    if (in_array('130_y', $ValidasiInput) or in_array('130_y', $ValidasiPost)) {
                                        echo '
                                                <div class="col-4">
                                                    <input type="submit" name="bttn_UnsubmitPo" value="Unsubmut" class="btn btn-outline-info btn-xs col" onclick="return confirm(`Apakah anda yakin akan unsubmit PO ini ?`);" />
                                                </div>
                                            ';
                                    }

                                    if (in_array('130_y', $ValidasiPost)) {
                                        echo '
                                                <div class="col-4">
                                                    <input type="submit" name="bttn_PostingPo" value="Posting PO" class="btn bg-fuchsia btn-xs col" onclick="return confirm(`Apakah anda yakin akan Posting PO ini ?`);" />
                                                </div>
                                            ';
                                    }
                                }

                                //approve
                                if ($StatusSpkAlatMainHd == 'b') {
                                    if (in_array('130_y', $ValidasiApprove) or in_array('130_y', $ValidasiPost)) {
                                        echo '
                                                <div class="col-4">
                                                    <input type="submit" name="bttn_UnPostPo" value="Unpost" class="btn btn-outline-danger btn-xs col" onclick="return confirm(`Apakah anda yakin akan unpost PO ini ?`);" />
                                                </div>
                                            ';
                                    }

                                    if (in_array('130_y', $ValidasiApprove)) {
                                        echo '
                                            <div class="col-4">
                                                <input type="submit" name="bttn_ApprovePo" value="Approve PO" class="btn btn-success btn-xs col" onclick="return confirm(`Apakah anda yakin akan Approve PO ini ?`);" />
                                            </div>
                                            ';
                                    }
                                }
                                ?>

                            </div>
                        </div>

                        <div class="col-4">
                            <div class="row">
                                <?php
                                if ($StatusSpkAlatMainHd == 'a') {
                                    echo '
                                            <div class="col-4"><a data-toggle="modal" data-target="#Form_AddItemBeli" onclick="AddItemBeli();" class="btn btn-outline-warning btn-xs col">Add Detail Item</a></div>
                                            <div class="col-4"><a data-toggle="modal" data-target="#Form_AddOtherCost" onclick="AddOtherCost();" class="btn btn-outline-success btn-xs col">Add Other Cost</a></div>
                                        ';
                                }

                                if ($StatusSpkAlatMainHd == 'e') {
                                    $aa = ('detail_1=' . $IdSpkAlatbeliHd . '&detail_2=' . $IdProjectDefault . '&detail_3=AdminHo&detail_4=0&detail_5=5');
                                    echo "<a href='media?page=c293&$aa' class='btn btn-info btn-xs col-4'>Monitoring</a>";
                                }
                                ?>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-4 ml-auto">
                            <?php
                            if ($StatusSpkAlatMainHd != 'v') {

                                //STATUS ARROW
                                $statusSteps = [
                                    'a' => 1, // INPUT
                                    'h' => 2, // SUBMIT
                                    'b' => 3, // POSTED
                                    'e' => 4  // APPROVED
                                ];

                                $activeStep = isset($statusSteps[$StatusSpkAlatMainHd]) ? $statusSteps[$StatusSpkAlatMainHd] : 0;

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
                        <div class="col-4">
                            <?php include 'View_header.php'; ?>
                        </div>
                        <div class="col">
                            <div id="view"><?php include "View_IsiPoBeli.php"; ?></div>
                        </div>
                    </div>


                    <!-- default -->
                    <input type="number" name="IdProjectDefault_FormAddSetup" id="IdProjectDefault_view" value="<?php echo $IdProjectDefault; ?>" readonly hidden>
                    <input type="text" name="IdSpkMainAlatHd_FormAddSetup" id="IdSpkAlatbeliHd_View" value="<?php echo $IdSpkAlatbeliHd; ?>" readonly hidden>
                    <input type="text" name="IdTrRapHd_FormAddSetup" id="IdTrRapHd_View" value="<?php echo $IdTrRapHd; ?>" readonly hidden>
                    <input type="text" name="PakaiRap_FormAddSetup" id="PakaiRap_View" value="<?php echo $PakaiRap; ?>" readonly hidden>

                    <!-- tele -->
                    <input type="text" name="TelegramNotif_FormAddSetup" id="TelegramNotif_view" value="<?php echo $TelegramNotif; ?>" readonly hidden>
                    <input type="text" name="NmProject_FormAddSetup" id="NmProject_view" value="<?php echo $NmProject; ?>" readonly hidden>

                    <!-- kponten -->
                    <input type="text" name="Asal_FormAddSetup" id="Asal_view" value="<?php echo $Asal; ?>" readonly hidden>

                </form>

            </div>

            <script src="Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/Maintain/Setup/AjaxMaintainAlat.js"></script>
        </section>
    </body>
<?php
}

?>

<!-- AddIsiDraft Draft button -->
<script>
    function AddItemBeli() {
        $("#PesanError_AddItemBeli, #Loading_AddItemBeli, #BtnReset_AddItemBeli ,#Formbeli2div, #DetaiiBudget_div").hide();
        $("#ModalTitle_AddItemBeli").html("Add Detail Item");
        $('#Form_AddItemBeli').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormAddItemBeli").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkAlatbeliHd_View = $("#IdSpkAlatbeliHd_View").val();
        $("#IdSpkAlatbeliHd_FormAddItemBeli").val(IdSpkAlatbeliHd_View).attr("readonly", "readonly");

        var Asal_view = $("#Asal_view").val();
        $("#Asal_FormAddItemBeli").val(Asal_view).attr("readonly", "readonly");

        var IdTrRapHd_View = $("#IdTrRapHd_View").val();
        $("#IdTrRapHd_FormAddItemBeli").val(IdTrRapHd_View).attr("readonly", "readonly");

        //tele
        var TelegramNotif_view = $("#TelegramNotif_view").val();
        $("#TelegramNotif_FormAddItemBeli").val(TelegramNotif_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProject_FormAddItemBeli").val(NmProject_view).attr("readonly", "readonly");

    }
</script>

<!-- Tambah Other Cost -->
<script>
    function AddOtherCost() {
        $("#PesanError_AddOtherCost, #Loading_AddOtherCost, #BtnReset_AddOtherCost, #DetailTaxDiv1").hide();
        $("#ModalTitle_AddOtherCost").html("Add Other Costs");
        $('#Form_AddOtherCost').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_Default_FormAddCost").val(IdProjectDefault_view).attr("readonly", "readonly");

        var PakaiRap_View = $("#PakaiRap_View").val();
        $("#PakaiRap_FormAddCost").val(PakaiRap_View).attr("readonly", "readonly");


        var IdSpkAlatbeliHd_View = $("#IdSpkAlatbeliHd_View").val();
        $("#IdPoHd_Default_FormAddCost").val(IdSpkAlatbeliHd_View).attr("readonly", "readonly");

        var IdTrRapHd_View = $("#IdTrRapHd_View").val();
        $("#IdTrRapHd_FormAddCost").val(IdTrRapHd_View).attr("readonly", "readonly");

        var Asal_view = $("#Asal_view").val();
        $("#Asal_FormAddCost").val(Asal_view).attr("readonly", "readonly");

        //tele
        var TelegramNotif_view = $("#TelegramNotif_view").val();
        $("#TelegramNotif_FormAddCost").val(TelegramNotif_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProject_view").val();
        $("#NmProject_FormAddCost").val(NmProject_view).attr("readonly", "readonly");

    }
</script>