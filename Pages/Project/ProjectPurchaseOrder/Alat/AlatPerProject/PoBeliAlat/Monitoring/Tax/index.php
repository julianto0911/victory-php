<div class="card card-primary">
    <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
        <h3 class="card-title text-sm mb-0">Tax</h3>
        <div class="card-tools ml-auto d-flex align-items-center">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <?php
            if (!in_array('131_y', $ValidasiAccess)) {
                echo '<div class="col-sm">';
                echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
                echo '</div>';
            } else {
            ?>
                <div class="col-sm">
                    <?php
                    $q1 = mysqli_query($koneksi, "SELECT
                                                tr_tax_hd.IdTaxHd,
                                                tr_tax_hd.NoFaktur,
                                                tr_tax_hd.TglFaktur,
                                                ms_tax.KetTax,
                                                tr_tax_hd.NoDoc,
                                                tr_tax_hd.Amount,
                                                tr_tax_hd.StatusTaxHd,
                                                tr_tax_hd.Dpp,
                                                tr_tax_hd.IdTax,
                                                tr_tax_hd.TaxAllocate,
                                                tr_tax_hd.KeluarMasuk,
                                                ms_tax.NmTax,
                                                tr_tax_hd.DppNilaiLain
                                            FROM
                                                tr_tax_hd,
                                                ms_tax
                                            WHERE
                                                tr_tax_hd.NoReferensi = '" . $IdSpkAlatbeliHd . "' AND
                                                tr_tax_hd.IdTax = ms_tax.IdTax
                                        ");
                    $AdaDataTax = mysqli_num_rows($q1);

                    if ($AdaDataTax == 0) {
                        echo '<i class="fa-solid fa-circle-info"></i> No data ';
                    } else {
                    ?>

                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tax Inv No</th>
                                    <th>Tax Inv Date</th>
                                    <th>Tax Description</th>
                                    <th>Commercial Inv No</th>
                                    <th>Type</th>
                                    <th class="text-right">DPP Full</th>
                                    <th class="text-right">DPP atas PPN</th>
                                    <th class="text-right">Tax Amount</th>
                                    <th class="text-center">Allocate</th>
                                    <th class="text-center">Status</th>
                                    <th class=""></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $NoTax = 1;

                                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                    $IdTaxHd = $data_q1['IdTaxHd'];
                                    $NoFaktur = $data_q1['NoFaktur'];
                                    $TglFaktur = $data_q1['TglFaktur'];
                                    $KetTax = $data_q1['KetTax'];
                                    $NoDoc = $data_q1['NoDoc'];
                                    $Amount = $data_q1['Amount'];
                                    $StatusTaxHd = $data_q1['StatusTaxHd'];
                                    $Dpp  = $data_q1['Dpp'];
                                    $IdTax  = $data_q1['IdTax'];
                                    $TaxAllocate  = $data_q1['TaxAllocate'];
                                    $KeluarMasuk = $data_q1['KeluarMasuk'];
                                    $NmTax  = $data_q1['NmTax'];
                                    $DppNilaiLain = $data_q1['DppNilaiLain'];

                                    if ($StatusTaxHd == 'a') {
                                        $StatusTaxKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                                    } else if ($StatusTaxHd == 'b') {
                                        $StatusTaxKata = '<i class="fa-solid fa-lock text-danger"></i>  Posted';
                                    } else if ($StatusTaxHd == 'v') {
                                        $StatusTaxKata = '<i class="fa-solid fa-ban text-danger"></i>  Void';
                                    } else if ($StatusTaxHd == 'c') {
                                        $StatusTaxKata = '<i class="fa-solid fa-square-check text-danger"></i>   Completed';
                                    }


                                    if ($Dpp > 0) {
                                        $KeluarMasukKata = '<span class="badge badge-success col-sm"> Purchase</span>';
                                    } else {
                                        $KeluarMasukKata = '<span class="badge badge-danger col-sm"> Return</span>';
                                    }

                                    /*
                                    if ($NmTax == 'PPN') {
                                        $DppFull = '-';
                                        $DppLain = number_format($Dpp, 0, ',', '.');
                                    } else {
                                        $DppFull = number_format($Dpp, 0, ',', '.');
                                        $DppLain = '-';
                                    }
                                        */

                                ?>
                                    <tr>
                                        <td><?php echo $IdTaxHd; ?></td>
                                        <td><?php echo $NoFaktur; ?></td>
                                        <td><?php echo datetoindo($TglFaktur); ?></td>
                                        <td><?php echo $KetTax; ?></td>
                                        <td><?php echo $NoDoc; ?></td>
                                        <td><?php echo $KeluarMasukKata; ?></td>
                                        <td class="text-right"><?php echo number_format($Dpp, 0, ',', '.'); ?></td>
                                        <td class="text-right"><?php echo number_format($DppNilaiLain, 0, ',', '.'); ?></td>
                                        <td class="text-right"><?php echo number_format($Amount, 0, ',', '.'); ?></td>
                                        <td class="text-center"><?php echo $TaxAllocate; ?></td>
                                        <td class="text-center"><?php echo $StatusTaxKata; ?></td>
                                        <td class="text-right" style="width: 3%;">
                                            <?php
                                            if ($StatusTaxHd == 'a' and $NmTax == 'PPN') {
                                                if (in_array('131_y', $ValidasiInput)) {
                                                    echo '<a data-toggle="modal" data-target="#Form_EditTax" onclick="EditTax(' . $NoTax . ');" class="btn btn-warning btn-xs col-sm mb-2" title="Tax Periode Allocate"><i class="fa-solid fa-a"></i></a>';
                                                }
                                                if (in_array('131_y', $ValidasiPost) and $TaxAllocate != '') {
                                                    echo '<a data-toggle="modal" data-target="#Form_PostTax" onclick="PostTax(' . $NoTax . ');" class="btn bg-fuchsia btn-xs col-sm mb-2" title="Tax Allocate Posting"><i class="fa-solid fa-p"></i></a>';
                                                }
                                            }

                                            //revise
                                            else {
                                                if (in_array('131_y', $ValidasiPost) and $StatusTaxHd != 'v') {
                                                    echo '<a data-toggle="modal" data-target="#Form_RevTax" onclick="RevTax(' . $NoTax . ');" class="btn btn-danger btn-xs col-sm mb-2" title="Revision"><i class="fa-solid fa-gear"></i></a>';
                                                }
                                            }
                                            ?>
                                        </td>
                                    </tr>

                                    <input type="number" id="IdTaxHd_view-<?php echo $NoTax; ?>" value="<?php echo $IdTaxHd; ?>" hidden readonly>
                                    <input type="text" id="NoDoc_view-<?php echo $NoTax; ?>" value="<?php echo $NoDoc; ?>" hidden readonly>
                                    <input type="text" id="NoFaktur_view-<?php echo $NoTax; ?>" value="<?php echo $NoFaktur; ?>" hidden readonly>
                                    <input type="text" id="TglFaktur_view-<?php echo $NoTax; ?>" value="<?php echo DatePendek($TglFaktur); ?>" hidden readonly>
                                    <input type="number" id="IdTax_view-<?php echo $NoTax; ?>" value="<?php echo $IdTax; ?>" hidden readonly>
                                    <input type="text" id="Dpp_view-<?php echo $NoTax; ?>" value="<?php echo number_format($Dpp, 0, ',', '.'); ?>" hidden readonly>
                                    <input type="text" id="TaxAmount_view-<?php echo $NoTax; ?>" value="<?php echo number_format($Amount, 0, ',', '.'); ?>" hidden readonly>
                                    <input type="text" id="TaxAllocate_view-<?php echo $NoTax; ?>" value="<?php echo $TaxAllocate; ?>" hidden readonly>

                                    <input type="text" id="DppLain_view-<?php echo $NoTax; ?>" value="<?php echo number_format($DppNilaiLain, 0, ',', '.'); ?>" hidden readonly>

                                <?php
                                    $NoTax++;
                                }
                                ?>
                            </tbody>
                        </table>

                    <?php
                    }
                    ?>

                </div>
            <?php
            }
            ?>
        </div>
    </div>
</div>

<!-- EditTax -->
<script>
    function EditTax(id) {
        $("#PesanError_EditTax, #BtnReset_EditTax, #Loading_EditTax").hide();
        $("#ModalTitle_EditTax").html("Allocate Tax Invoice");
        $('#Form_EditTax').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdSpkAlatbeliHd_view = $("#IdSpkAlatbeliHd_view").val();
        $("#IdPoHd_FormEditTax").val(IdSpkAlatbeliHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormEditTax").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormEditTax").val(IdTaskHd_view).attr("readonly", "readonly");

        //content
        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProject_FormEditTax").val(NmProjectDefault_view).attr("readonly", "readonly");

        var IdTaxHd_view = $("#IdTaxHd_view-" + id).val();
        $("#IdTaxHd_FormEditTax").val(IdTaxHd_view).attr("readonly", "readonly");

        var NoDoc_view = $("#NoDoc_view-" + id).val();
        $("#ComInv_FormEditTax").val(NoDoc_view);

        var NoFaktur_view = $("#NoFaktur_view-" + id).val();
        $("#NoFaktur_FormEditTax").val(NoFaktur_view);

        var TglFaktur_view = $("#TglFaktur_view-" + id).val();
        $("#TglFaktur_FormEditTax").val(TglFaktur_view);

        var IdTax_view = $("#IdTax_view-" + id).val();
        $("#IdTax_FormEditTax").val(IdTax_view).attr("readonly", "readonly");

        var Dpp_view = $("#Dpp_view-" + id).val();
        $("#Dpp_FormEditTax").val(Dpp_view).attr("readonly", "readonly");

        var TaxAmount_view = $("#TaxAmount_view-" + id).val();
        $("#TaxAmount_FormEditTax").val(TaxAmount_view).attr("readonly", "readonly");

        var TaxAllocate_view = $("#TaxAllocate_view-" + id).val();
        $("#TaxAllocate_FormEditTax").val(TaxAllocate_view);

        var DppLain_view = $("#DppLain_view-" + id).val();
        $("#DppLain_FormEditTax").val(DppLain_view).attr("readonly", "readonly");




    }
</script>

<!-- PostTax -->
<script>
    function PostTax(id) {
        $("#PesanError_PostTax, #BtnReset_PostTax, #Loading_PostTax").hide();
        $("#ModalTitle_PostTax").html("Posting Tax Invoice");
        $('#Form_PostTax').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdSpkAlatbeliHd_view = $("#IdSpkAlatbeliHd_view").val();
        $("#IdPoHd_FormPostTax").val(IdSpkAlatbeliHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormPostTax").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormPostTax").val(IdTaskHd_view).attr("readonly", "readonly");

        //content
        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProject_FormPostTax").val(NmProjectDefault_view).attr("readonly", "readonly");

        var IdTaxHd_view = $("#IdTaxHd_view-" + id).val();
        $("#IdTaxHd_FormPostTax").val(IdTaxHd_view).attr("readonly", "readonly");

        var NoDoc_view = $("#NoDoc_view-" + id).val();
        $("#ComInv_FormPostTax").val(NoDoc_view).attr("readonly", "readonly");

        var NoFaktur_view = $("#NoFaktur_view-" + id).val();
        $("#NoFaktur_FormPostTax").val(NoFaktur_view).attr("readonly", "readonly");

        var TglFaktur_view = $("#TglFaktur_view-" + id).val();
        $("#TglFaktur_FormPostTax").val(TglFaktur_view).attr("readonly", "readonly");

        var IdTax_view = $("#IdTax_view-" + id).val();
        $("#IdTax_FormPostTax").val(IdTax_view).attr("readonly", "readonly");

        var Dpp_view = $("#Dpp_view-" + id).val();
        $("#Dpp_FormPostTax").val(Dpp_view).attr("readonly", "readonly");

        var TaxAmount_view = $("#TaxAmount_view-" + id).val();
        $("#TaxAmount_FormPostTax").val(TaxAmount_view).attr("readonly", "readonly");

        var TaxAllocate_view = $("#TaxAllocate_view-" + id).val();
        $("#TaxAllocate_FormPostTax").val(TaxAllocate_view).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdSupplier_FormPostTax").val(IdSupplier_view).attr("readonly", "readonly");


        var DppLain_view = $("#DppLain_view-" + id).val();
        $("#DppLain_FormPostTax").val(DppLain_view).attr("readonly", "readonly");

    }
</script>

<!--- Revise -->
<script>
    function RevTax(id) {
        $("#PesanError_RevTax, #BtnReset_RevTax, #Loading_RevTax").hide();
        $("#ModalTitle_RevTax").html("Revise");
        $('#Form_RevTax').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdSpkAlatbeliHd_view = $("#IdSpkAlatbeliHd_view").val();
        $("#IdPoHd_FormRevTax").val(IdSpkAlatbeliHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormRevTax").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormRevTax").val(IdTaskHd_view).attr("readonly", "readonly");

        //content
        var NmProject_view = $("#NmProjectDefault_view").val();
        $("#NmProject_FormRevTax").val(NmProject_view).attr("readonly", "readonly");

        var IdTaxHd_view = $("#IdTaxHd_view-" + id).val();
        $("#IdTaxHd_FormRevTax").val(IdTaxHd_view).attr("readonly", "readonly");

        var NoDoc_view = $("#NoDoc_view-" + id).val();
        $("#ComInv_FormRevTax").val(NoDoc_view);

        var NoFaktur_view = $("#NoFaktur_view-" + id).val();
        $("#NoFaktur_FormRevTax").val(NoFaktur_view);

        var TglFaktur_view = $("#TglFaktur_view-" + id).val();
        $("#TglFaktur_FormRevTax").val(TglFaktur_view);

        var IdTax_view = $("#IdTax_view-" + id).val();
        $("#IdTax_FormRevTax").val(IdTax_view);

        var Dpp_view = $("#Dpp_view-" + id).val();
        $("#Dpp_FormRevTax").val(Dpp_view);

        var TaxAmount_view = $("#TaxAmount_view-" + id).val();
        $("#TaxAmount_FormRevTax").val(TaxAmount_view);

        var TaxAllocate_view = $("#TaxAllocate_view-" + id).val();
        $("#TaxAllocate_FormRevTax").val(TaxAllocate_view);

        var DppLain_view = $("#DppLain_view-" + id).val();
        $("#DppNilaiLain_FormRevTax").val(DppLain_view);

    }
</script>