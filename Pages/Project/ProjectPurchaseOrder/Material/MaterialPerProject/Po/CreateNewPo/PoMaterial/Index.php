<?php
if (!in_array('104_y', $ValidasiInput)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    if (!in_array($IdProject, $IdProjectAccess)) {
        echo '<div class="error-content text-center">';
        echo '<br><br>';
        echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Project</h3>';
        echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    } else {

        
        include('Function/DatePendek.php');

        //mengabbil data dari detail po hd
        $q1 = mysqli_query($koneksi, "SELECT
                                        tr_po_hd.IdSupplier,
                                        tr_po_hd.IdPaymentTerm,
                                        tr_po_hd.ShipTo,
                                        tr_po_hd.CatatanPoHd,
                                        tr_po_hd.Ppn,
                                        tr_po_hd.StatusPoHd,
                                        tr_po_hd.PphId,
                                        tr_po_hd.TermPaymentPersen,
                                        tr_po_hd.TermPaymentHari,
                                        tr_po_hd.TglPoHd,
                                        tr_po_hd.IdCurrency,
                                        ms_tax.KoefDpp,
                                        tr_po_hd.IdEmployeePic
                                    FROM
                                        tr_po_hd,
                                        ms_tax
                                    WHERE
                                        tr_po_hd.IdPoHd = '" . $IdPoHd . "' AND
                                        tr_po_hd.IdProject = '" . $IdProject . "' AND
                                        tr_po_hd.Ppn = ms_tax.IdTax
                                    ");

        $data_q1 = mysqli_fetch_array($q1);
        $IdSupplier_Dba = $data_q1['IdSupplier'];
        $IdPaymentTerm_Dba =  $data_q1['IdPaymentTerm'];
        $ShipTo_Dba = $data_q1['ShipTo'];
        $CatatanPoHd_dba = $data_q1['CatatanPoHd'];
        $Ppn_dba = $data_q1['Ppn'];
        $IdCurrency_dba = $data_q1['IdCurrency'];
        $StatusPoHd = $data_q1['StatusPoHd'];
        $PphId = $data_q1['PphId'];
        $TermPaymentPersen = $data_q1['TermPaymentPersen'];
        $TermPaymentHari = $data_q1['TermPaymentHari'];
        $TglPoHd = $data_q1['TglPoHd'];
        $KoefDpp = $data_q1['KoefDpp'];
        $IdEmployeePic_Dba = $data_q1['IdEmployeePic'];
        


?>
        <!doctype html>
        <html>

        <head>
            <meta charset="utf-8">
            <title>PO | <?php echo $IdPoHd; ?></title>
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
                                <?php echo $IdPoHd; ?>
                            </h4>

                        </div>
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                                <li class="breadcrumb-item"><a href="media?page=J000" style='text-decoration: none; color:aqua'>PO Monitoring</a></li>
                                <li class="breadcrumb-item"><a href="media?page=J001&<?php echo ('detail_1=' . $IdProject . '&detail_2=3'); ?>" style='text-decoration: none; color:aqua'><?php echo $NmProject; ?></a></li>
                                <li class="breadcrumb-item active"><?php echo $IdPoHd; ?></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div id="pesan-sukses" class="callout callout-success"></div>

                    <?php
                    require_once 'Form_AddBarangPo.php';
                    require_once 'Form_DelBarangPo.php';

                    //other cost
                    require_once 'Form_AddOtherCost.php';
                    require_once 'Form_DelOtherCost.php';
                    ?>

                    <!-- Form save all PO -->
                    <form method="post" action="../../../../../../../VictoryUtamaKarya/Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/CreateNewPo/PoMaterial/Save_SelesaikanPo.php" autocomplete="off">
                        <div class="row">
                            <div class="col-sm-3">
                                <a onclick="location.href='media?page=J001&<?php echo ('detail_1=' . $IdProject . '&detail_2=3'); ?>'" class="btn bg-gradient-secondary btn-xs col-4"><i class="fa-solid fa-backward"></i> Back to List</a>

                                <?php
                                if ($StatusPoHd == 'a') {
                                    if (in_array('104_y', $ValidasiInput)) {
                                ?>
                                        <input type="submit" name="bttn_SaveAllPoMaterial" value="Save Data" class='btn btn-outline-info btn-xs col-4' onclick="return confirm('Apakah anda yakin akan menyimpan data ini ?');" />
                                    <?php
                                    } else {
                                    ?>
                                        <input class='btn btn-outline-info btn-xs col-4 disabled' value="Submit PO" />
                                    <?php
                                    }
                                } else {
                                    ?>
                                    <input class='btn btn-outline-info btn-xs col-4 disabled' value="Submit PO" />
                                <?php
                                }
                                ?>
                            </div>
                            <div class="col-sm">
                                <?php
                                if ($StatusPoHd == 'a') {
                                    if (in_array('104_y', $ValidasiInput)) {
                                ?>
                                        <a data-toggle="modal" data-target="#Form_AddBarangPo" onclick="AddBarangPo();" class="btn btn-outline-warning btn-xs col-2">Add Item</a>
                                        <a data-toggle="modal" data-target="#Form_AddOtherCost" onclick="AddOtherCost();" class="btn btn-outline-success btn-xs col-2 ">Add Other Cost</a>
                                    <?php
                                    } else {
                                    ?>
                                        <a class="btn btn-outline-warning btn-xs col-2 disabled">Add Item</a>
                                    <?php
                                    }
                                } else {
                                    ?>
                                    <a class="btn btn-outline-warning btn-xs col-2 disabled">Add Item</a>
                                <?php
                                }
                                ?>
                            </div>
                        </div>

                        <br>

                        <!-- KONTEN -->
                        <div class="row">
                            <div class="col-sm-3">
                                <!-- HEADER -->
                                <div class="row">
                                    <div class="col-sm">
                                        <?php include "View_PoHeader.php"; ?>
                                    </div>
                                </div>

                                <!-- term and cond -->
                                <div class="row">
                                    <div class="col-sm">
                                        <?php include "View_Tc.php"; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- DETAIL -->
                            <div class="col-sm">
                                <div id="view"><?php include "View_PoMaterial.php"; ?></div>
                            </div>
                        </div>

                        <input type="text" id="PakaiKomparasiHarga_View" value="<?php echo $PakaiKomparasiHarga; ?>" readonly hidden>
                        <input type="text" id="PakaiRap_View" value="<?php echo $PakaiRap; ?>" readonly hidden>
                        <input type="number" id="IdProject_Default_View" name="IdProject_Default_View" value="<?php echo $IdProject; ?>" readonly hidden>
                        <input type="text" id="IdPoHd_Default_View" value="<?php echo $IdPoHd; ?>" readonly hidden>
                        <input type="text" id="Ppn_Default_View" value="<?php echo $Ppn_dba; ?>" readonly hidden>
                        <input type="text" id="PphId_View" value="<?php echo $PphId; ?>" readonly hidden>
                        <input type="text" id="TglPoHd_View" value="<?php echo $TglPoHd; ?>" readonly hidden>

                        <!-- devault -->
                        <input type="text" id="KoefDpp_View" value="<?php echo $KoefDpp; ?>" readonly hidden>


                        <!-- for telegram -->
                        <input type="text" value="<?php echo $TelegramNotif; ?>" name="TelegramNotif_Viewtele" id="TelegramNotif_Viewtele" readonly hidden>
                        <input type="text" value="<?php echo $NmProject; ?>" name="NmProject_Viewtele" id="NmProject_Viewtele" readonly hidden>

                    </form>

                    <br>

                </div>
                <script src="Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/CreateNewPo/PoMaterial/Ajax_PoMaterial.js"></script>
            </section>
        </body>

        </html>


        <!-- Tambah Barang  -->
        <script>
            function AddBarangPo() {
                $("#PesanError_AddBarangPo, #Loading_AddBarangPo, #BtnReset_AddBarangPo, #Detail_AddBarang_1_div").hide();
                $("#ModalTitle_AddBarangPo").html("Tambah Barang");
                $('#Form_AddBarangPo').modal({
                    backdrop: 'static',
                    keyboard: false
                });

                //default
                var IdProject_Default_View = $("#IdProject_Default_View").val();
                $("#IdProject_Default_FormAdd").val(IdProject_Default_View).attr("readonly", "readonly");

                var IdPoHd_Default_View = $("#IdPoHd_Default_View").val();
                $("#IdPoHd_Default_FormAdd").val(IdPoHd_Default_View).attr("readonly", "readonly");

                var KoefDpp_View = $("#KoefDpp_View").val();
                $("#KoefDpp_FormAdd").val(KoefDpp_View).attr("readonly", "readonly");



                //contetn
                var PakaiRap_View = $("#PakaiRap_View").val();
                $("#PakaiRap_FormAdd").val(PakaiRap_View).attr("readonly", "readonly");

                var PakaiKomparasiHarga_View = $("#PakaiKomparasiHarga_View").val();
                $("#PakaiKomparasiHarga_FormAdd").val(PakaiKomparasiHarga_View).attr("readonly", "readonly");

                var Ppn_Default_View = $("#Ppn_Default_View").val();
                $("#Ppn_Default_FormAdd").val(Ppn_Default_View).attr("readonly", "readonly");

                var PphId_View = $("#PphId_View").val();
                $("#PphId_FormAdd").val(PphId_View).attr("readonly", "readonly");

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
                });

                //default
                var IdProject_Default_View = $("#IdProject_Default_View").val();
                $("#IdProject_Default_FormAddCost").val(IdProject_Default_View).attr("readonly", "readonly");

                var IdPoHd_Default_View = $("#IdPoHd_Default_View").val();
                $("#IdPoHd_Default_FormAddCost").val(IdPoHd_Default_View).attr("readonly", "readonly");

                var Ppn_Default_View = $("#Ppn_Default_View").val();
                $("#Ppn_Default_FormAddCost").val(Ppn_Default_View).attr("readonly", "readonly");

                var PphId_View = $("#PphId_View").val();
                $("#PphId_FormAddCost").val(PphId_View).attr("readonly", "readonly");

                var KoefDpp_View = $("#KoefDpp_View").val();
                $("#KoefDpp_FormAddCost").val(KoefDpp_View).attr("readonly", "readonly");


                //comtemt
                var PakaiRap_View = $("#PakaiRap_View").val();
                $("#PakaiRap_FormAddCost").val(PakaiRap_View).attr("readonly", "readonly");

                var PakaiKomparasiHarga_View = $("#PakaiKomparasiHarga_View").val();
                $("#PakaiKomparasiHarga_FormAddCost").val(PakaiKomparasiHarga_View).attr("readonly", "readonly");


            }
        </script>

<?php
    }
}
?>