<div class="card card-outline card-warning">
    <div class="card-header">
        <h3 class="card-title text-sm">Taxes</h3>
        <div class="card-tools">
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
        <?php
        if (!in_array('121_y', $ValidasiAccess)) {
            echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
        } else {
            if (in_array('121_y', $ValidasiInput)) {
                //if ($StatusMvbDba == 'a' or $StatusMvbDba == 'b') {
                    echo '
                        <div class="row form-group">
                            <div class="col-sm">
                                <a data-toggle="modal" data-target="#Form_AddTax" onclick="AddTax();" class="btn btn-warning btn-xs col-sm-1">ADD</a>
                            </div>
                        </div>
                    ';
                //}
            }
        ?>
            <div class="row">
                <div class="col-sm">
                    <?php
                    $q1 = mysqli_query($koneksi, "SELECT
                                                    tr_tax_hd.IdTaxHd,
                                                    tr_tax_hd.NoFaktur,
                                                    tr_tax_hd.TglFaktur,
                                                    tr_tax_hd.IdTax,
                                                    tr_tax_hd.KeluarMasuk,
                                                    tr_tax_hd.NoDoc,
                                                    tr_tax_hd.Amount,
                                                    tr_tax_hd.StatusTaxHd,
                                                    tr_tax_hd.InputBy,
                                                    tr_tax_hd.InputDate,
                                                    ms_tax.KetTax,
                                                    tr_tax_hd.Dpp,
                                                    tr_tax_hd.TaxAllocate,
                                                    tr_tax_hd.DppNilaiLain,
                                                    ms_tax.NmTax
                                                FROM
                                                    tr_tax_hd,
                                                    ms_tax
                                                WHERE
                                                    tr_tax_hd.NoReferensi = '$IdMvb' AND
                                                    ms_tax.IdTax = tr_tax_hd.IdTax
                                                ");
                    $ada_q1 = mysqli_num_rows($q1);


                    //menga,mbil dpp manual bills yang tanpa ppn
                    $q2 = mysqli_query($koneksi, "SELECT
                                                        SUM(NilaiDpp) AS DppOnly,
                                                        SUM(NilaiDppLain) AS DppLainOnly
                                                    FROM
                                                        tr_manualbill_dt
                                                    WHERE
                                                        tr_manualbill_dt.IdMvb = '$IdMvb' AND 
                                                        IdPpn != '100' 
                                                        OR
                                                        tr_manualbill_dt.IdMvb = '$IdMvb' AND 
                                                        IdPph != '101' 
                                                ");
                    $data_q2 = mysqli_fetch_assoc($q2);
                    $DppOnly = $data_q2['DppOnly'];
                    $DppLainOnly = $data_q2['DppLainOnly'];


                    if ($ada_q1 == 0) {
                        echo 'No Data Recorded';
                    } else {

                    ?>
                        <table class="table table-sm table-hover" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tax Inv No</th>
                                    <th>Tax Inv Date</th>
                                    <th>Tax Desc</th>
                                    <th>Com Inv</th>
                                    <th class="text-right">Dpp</th>
                                    <th class="text-right">Dpp Atas PPN</th>
                                    <th class="text-right">Tax Amount</th>
                                    <th class="text-center">Allocate</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                    $IdTaxHd = $data_q1['IdTaxHd'];
                                    $NoFaktur = $data_q1['NoFaktur'];
                                    $TglFaktur = $data_q1['TglFaktur'];
                                    $IdTax = $data_q1['IdTax'];
                                    $KeluarMasuk = $data_q1['KeluarMasuk'];
                                    $NoDoc = $data_q1['NoDoc'];
                                    $Amount = $data_q1['Amount'];
                                    $StatusTaxHd = $data_q1['StatusTaxHd'];
                                    $InputBy = $data_q1['InputBy'];
                                    $InputDate = $data_q1['InputDate'];
                                    $KetTax = $data_q1['KetTax'];
                                    $Dpp = $data_q1['Dpp'];
                                    $TaxAllocate  = $data_q1['TaxAllocate'];
                                    $DppNilaiLain = $data_q1['DppNilaiLain'];

                                    $NmTax = $data_q1['NmTax'];


                                    if ($StatusTaxHd == 'a') {
                                        $StatusTaxHdKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                                    } else if ($StatusTaxHd == 'b') {
                                        $StatusTaxHdKata = '<i class="fa-solid fa-lock text-danger"></i> Posted';
                                    } else if ($StatusTaxHd == 'v') {
                                        $StatusTaxHdKata = '<i class="fa-solid fa-ban text-danger"></i> Voided';
                                    } else if ($StatusTaxHd == 'c') {
                                        $StatusTaxHdKata = '<i class="fa-solid fa-lock text-danger"></i> Completed';
                                    }
                                ?>
                                    <tr>
                                        <td><?php echo $IdTaxHd; ?></td>
                                        <td><?php echo $NoFaktur; ?></td>
                                        <td><?php echo datetoindo($TglFaktur); ?></td>
                                        <td><?php echo $KetTax; ?></td>
                                        <td><?php echo $NoDoc; ?></td>
                                        <td class="text-right"><?php echo number_format($Dpp, 2, ',', '.'); ?></td>
                                        <td class="text-right"><?php echo number_format($DppNilaiLain, 2, ',', '.'); ?></td>
                                        <td class="text-right"><?php echo number_format($Amount, 2, ',', '.'); ?></td>
                                        <td class="text-center"><?php echo $TaxAllocate; ?></td>
                                        <td class="text-center"><?php echo $StatusTaxHdKata; ?></td>
                                        <td class="text-center">
                                            <div class="row">
                                                <?php
                                                //if ($StatusTaxHd == 'a' && $NmTax == 'PPN') {
                                                if ($StatusTaxHd == 'a') {
                                                    if (in_array('121_y', $ValidasiInput)) {
                                                        echo '<a data-toggle="modal" data-target="#Form_DelTax" onclick="DelTax(' . $IdTaxHd . ');" class="btn btn-danger btn-xs form-group col-sm">Del </a>';
                                                    }
                                                    if (in_array('121_y', $ValidasiPost)) {
                                                        echo '<a data-toggle="modal" data-target="#Form_EditTax" onclick="EditTax(' . $IdTaxHd . ');" class="btn btn-warning btn-xs form-group col-sm">Allocate</a>';
                                                    }
                                                    if (in_array('121_y', $ValidasiApprove) and  $TaxAllocate != '') {
                                                        echo '<a data-toggle="modal" data-target="#Form_PostTax" onclick="PostTax(' . $IdTaxHd . ');" class="btn bg-fuchsia btn-xs form-group col-sm">Post</a>';
                                                    }
                                                    
                                                }
                                                ?>
                                            </div>
                                        </td>
                                    </tr>

                                    <input type="number" id="IdTaxHd_view-<?php echo $IdTaxHd; ?>" value="<?php echo $IdTaxHd; ?>" readonly hidden>
                                    <input type="text" id="NoFaktur_view-<?php echo $IdTaxHd; ?>" value="<?php echo $NoFaktur; ?>" readonly hidden>
                                    <input type="text" id="TglFaktur_view-<?php echo $IdTaxHd; ?>" value="<?php echo DatePendek($TglFaktur); ?>" readonly hidden>
                                    <input type="number" id="IdTax_view-<?php echo $IdTaxHd; ?>" value="<?php echo $IdTax; ?>" readonly hidden>
                                    <input type="text" id="NoDoc_view-<?php echo $IdTaxHd; ?>" value="<?php echo $NoDoc; ?>" readonly hidden>
                                    <input type="text" id="Amount_view-<?php echo $IdTaxHd; ?>" value="<?php echo number_format($Amount, 0, ',', '.'); ?>" readonly hidden>
                                    <input type="text" id="Dpp_view-<?php echo $IdTaxHd; ?>" value="<?php echo number_format($Dpp, 0, ',', '.'); ?>" readonly hidden>
                                    <input type="text" id="TaxAllocate_view-<?php echo $IdTaxHd; ?>" value="<?php echo $TaxAllocate; ?>" readonly hidden>

                                    <input type="text" id="DppNilaiLain_view-<?php echo $IdTaxHd; ?>" value="<?php echo number_format($DppNilaiLain, 0, ',', '.'); ?>" readonly hidden>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    <?php
                    }
                    ?>

                </div>
            </div>
        <?php
        }
        ?>
    </div>
</div>

<input type="text" id="DppOnly_view" value="<?php echo number_format($DppOnly, 0, ',', '.'); ?>" readonly hidden>
<input type="text" id="DppLainOnly_view" value="<?php echo number_format($DppLainOnly, 0, ',', '.'); ?>" readonly hidden>

<!-- add new doc  -->
<script>
    function AddTax() {
        $("#PesanError_AddTax, #BtnReset_AddTax, #Loading_AddTax").hide();
        $("#ModalTitle_AddTax").html("Add Document");
        $('#Form_AddTax').modal({
            backdrop: 'static',
            keyboard: false
        });

        var TabWindow_Index = $("#TabWindow_Index").val();
        $("#TabWindow_FormAddTax").val(TabWindow_Index).attr("readonly", "readonly");

        var IdMvb_Index = $("#IdMvb_Index").val();
        $("#IdMvb_FormAddTax").val(IdMvb_Index).attr("readonly", "readonly");

        var IdProjectDba_view = $("#IdProjectDba_view").val();
        $("#IdProject_FormAddTax").val(IdProjectDba_view).attr("readonly", "readonly");


        var InvNo = $("#InvNo").val();
        $("#NoDoc_FormAddTax").val(InvNo).attr("readonly", "readonly");

        var InvDate = $("#InvDate").val();
        $("#TglFaktur_FormAddTax").val(InvDate);

        var DppOnly_view = $("#DppOnly_view").val();
        $("#TotalDpp_FormAddTax").val(DppOnly_view);

        var DppLainOnly_view = $("#DppLainOnly_view").val();
        $("#TotalDppLain_FormAddTax").val(DppLainOnly_view);



    }
</script>

<!-- del new task  -->
<script>
    function DelTax(no) {
        $("#PesanError_DelTax, #BtnReset_DelTax, #Loading_DelTax").hide();
        $("#ModalTitle_DelTax").html("Delete Tax");
        $('#Form_DelTax').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var TabWindow_Index = $("#TabWindow_Index").val();
        $("#TabWindow_FormDelTax").val(TabWindow_Index).attr("readonly", "readonly");

        var IdMvb_Index = $("#IdMvb_Index").val();
        $("#IdMvb_FormDelTax").val(IdMvb_Index).attr("readonly", "readonly");

        //content
        var IdProjectDba_view = $("#IdProjectDba_view").val();
        $("#IdProjectDefault_FormDelTax").val(IdProjectDba_view).attr("readonly", "readonly");

        var IdTaxHd_view = $("#IdTaxHd_view-" + no).val();
        $("#IdTaxHd_FormDelTax").val(IdTaxHd_view).attr("readonly", "readonly");

        var NoFaktur_view = $("#NoFaktur_view-" + no).val();
        $("#NoFp_FormDelTax").val(NoFaktur_view).attr("readonly", "readonly");
    }
</script>

<!-- EditTax allocate -->
<script>
    function EditTax(id) {
        $("#PesanError_EditTax, #BtnReset_EditTax, #Loading_EditTax").hide();
        $("#ModalTitle_EditTax").html("Allocate Tax Invoice");
        $('#Form_EditTax').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdMvb_Index = $("#IdMvb_Index").val();
        $("#IdPoHd_FormEditTax").val(IdMvb_Index).attr("readonly", "readonly");

        var IdProjectDba_view = $("#IdProjectDba_view").val();
        $("#IdProjectDefault_FormEditTax").val(IdProjectDba_view).attr("readonly", "readonly");

        var AsalTransaksi_Index = $("#AsalTransaksi_Index").val();
        $("#AsalTransaksi_FormEditTax").val(AsalTransaksi_Index).attr("readonly", "readonly");

        //content
        var NmProjectDba_view = $("#NmProjectDba_view").val();
        $("#NmProject_FormEditTax").val(NmProjectDba_view).attr("readonly", "readonly");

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

        var Amount_view = $("#Amount_view-" + id).val();
        $("#TaxAmount_FormEditTax").val(Amount_view).attr("readonly", "readonly");

        var TaxAllocate_view = $("#TaxAllocate_view-" + id).val();
        $("#TaxAllocate_FormEditTax").val(TaxAllocate_view);


        var DppNilaiLain_view = $("#DppNilaiLain_view-" + id).val();
        $("#DppNilaiLain_FormEditTax").val(DppNilaiLain_view).attr("readonly", "readonly");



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
        var IdMvb_Index = $("#IdMvb_Index").val();
        $("#IdPoHd_FormPostTax").val(IdMvb_Index).attr("readonly", "readonly");

        var IdProjectDba_view = $("#IdProjectDba_view").val();
        $("#IdProjectDefault_FormPostTax").val(IdProjectDba_view).attr("readonly", "readonly");

        var AsalTransaksi_Index = $("#AsalTransaksi_Index").val();
        $("#AsalTransaksi_FormPostTax").val(AsalTransaksi_Index).attr("readonly", "readonly");

        //content
        var NmProjectDba_view = $("#NmProjectDba_view").val();
        $("#NmProject_FormPostTax").val(NmProjectDba_view).attr("readonly", "readonly");

        var IdTaxHd_view = $("#IdTaxHd_view-" + id).val();
        $("#IdTaxHd_FormPostTax").val(IdTaxHd_view).attr("readonly", "readonly");

        var NoDoc_view = $("#NoDoc_view-" + id).val();
        $("#ComInv_FormPostTax").val(NoDoc_view).attr("readonly", "readonly");;

        var NoFaktur_view = $("#NoFaktur_view-" + id).val();
        $("#NoFaktur_FormPostTax").val(NoFaktur_view).attr("readonly", "readonly");

        var TglFaktur_view = $("#TglFaktur_view-" + id).val();
        $("#TglFaktur_FormPostTax").val(TglFaktur_view).attr("readonly", "readonly");

        var IdTax_view = $("#IdTax_view-" + id).val();
        $("#IdTax_FormPostTax").val(IdTax_view).attr("readonly", "readonly");

        var Dpp_view = $("#Dpp_view-" + id).val();
        $("#Dpp_FormPostTax").val(Dpp_view).attr("readonly", "readonly");

        var Amount_view = $("#Amount_view-" + id).val();
        $("#TaxAmount_FormPostTax").val(Amount_view).attr("readonly", "readonly");

        var TaxAllocate_view = $("#TaxAllocate_view-" + id).val();
        $("#TaxAllocate_FormPostTax").val(TaxAllocate_view).attr("readonly", "readonly");

        var DppNilaiLain_view = $("#DppNilaiLain_view-" + id).val();
        $("#DppNilaiLain_FormPostTax").val(DppNilaiLain_view).attr("readonly", "readonly");

    }
</script>