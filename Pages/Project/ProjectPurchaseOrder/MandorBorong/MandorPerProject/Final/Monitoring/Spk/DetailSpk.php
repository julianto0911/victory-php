<?php
$RevShow = $i - 1;
//echo 'tab ini = i = ' . $i . '<br>'; //tab yang sedang show
//echo 'RevShow = ' . $RevShow . '<br>'; //RevId yang sedang dilihat
//echo 'SPK revisi terakhir = MaxRev = ' . $MaxRev . '<br>'; //SPK revisi terakhir
//echo 'PakaiRap = ' . $PakaiRap . '<br>';
//echo '$TotalSpk = ' . $TotalSpk;

if ($RevShow == $MaxRev) {
    //Main tab
?>
    <div class="row">
        <div class="col-sm">
            <?php
            $GrandTotalSpk = 0;;
            $q1 = mysqli_query($koneksi, "SELECT
                                                KdPekerjaan,
                                                NmGroup,
                                                Urutan
                                            FROM
                                                tr_spk_upah_group_dt
                                            WHERE
                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                            ORDER BY
                                                Urutan ASC
                                            ");
            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $KdPekerjaan = $data_q1['KdPekerjaan'];
                $NmGroup = $data_q1['NmGroup'];
                $Urutan = $data_q1['Urutan'];

                $q2 = mysqli_query($koneksi, "SELECT
                                                    tr_spk_upah_dt.NmPekerjaan,
                                                    ms_item_satuan.NmMsItemSat,
                                                    tr_spk_upah_dt.Volume,
                                                    tr_spk_upah_dt.HargaSatuan,
                                                    tr_spk_upah_dt.Subtotal,
                                                    tr_spk_upah_dt.UraianPekerjaan,
                                                    ms_coa_project_dt.NmMsCoaProjectDt,
                                                    tr_spk_upah_dt.KdMsCoaProjectDt,
                                                    tr_spk_upah_hd.StatusSpkUpahHd,
                                                    tr_spk_upah_dt.IdSpkUpahDt,
                                                    tr_spk_upah_dt.UrutanDalamGroup,
                                                    tr_spk_upah_dt.IdMsItemSat
                                                FROM
                                                    tr_spk_upah_dt,
                                                    ms_item_satuan,
                                                    ms_coa_project_dt,
                                                    tr_spk_upah_hd
                                                WHERE
                                                    tr_spk_upah_dt.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                    tr_spk_upah_dt.KdPekerjaan = '" . $KdPekerjaan . "' AND
                                                    tr_spk_upah_dt.IdMsItemSat  = ms_item_satuan.IdMsItemSat AND
                                                    tr_spk_upah_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                    tr_spk_upah_dt.IdSpkUpahHd = tr_spk_upah_hd.IdSpkUpahHd AND
                                                    tr_spk_upah_dt.StatusSpkUpahDt = 'b'
                                                ORDER BY
                                                tr_spk_upah_dt.UrutanDalamGroup
                                            ");

                $ada_q2 = mysqli_num_rows($q2);

            ?>
                <div class="callout callout-warning">
                    <h6 class="text-bold text-warning"><i><?php echo strtoupper($NmGroup); ?></i></h6>
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th class="col-4">Nama Pekerjaan</th>
                                <th class="col-1">Budget</th>
                                <th class="text-right col-1">Volume</th>
                                <th class="text-right col-2">Unit Price</th>
                                <th class="text-right col-2">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $noDetail = 1;
                            $RowTotal = 0;
                            while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                $NmPekerjaan = $data_q2['NmPekerjaan'];
                                $NmMsItemSat = $data_q2['NmMsItemSat'];
                                $Volume = $data_q2['Volume'];
                                $HargaSatuan = $data_q2['HargaSatuan'];
                                $Subtotal = $data_q2['Subtotal'];
                                $UraianPekerjaan = $data_q2['UraianPekerjaan'];

                                $KdMsCoaProjectDt = $data_q2['KdMsCoaProjectDt'];
                                $NmMsCoaProjectDt = $data_q2['NmMsCoaProjectDt'];

                                $StatusSpkUpahHd = $data_q2['StatusSpkUpahHd'];
                                $IdSpkUpahDt = $data_q2['IdSpkUpahDt'];

                                $IdMsItemSat = $data_q2['IdMsItemSat'];

                                $UrutanRealDalamGroup  = $data_q2['UrutanDalamGroup'];
                                $RowTotal = $RowTotal + $Subtotal;



                            ?>

                                <tr>
                                    <td class="align-middle"><?php echo $UrutanRealDalamGroup; ?></td>
                                    <td class="align-middle">
                                        <?php echo $NmPekerjaan; ?><br>
                                        <quote class="text-muted"><?php echo $UraianPekerjaan; ?></quote>
                                    </td>
                                    <td class="align-middle"><?php echo $KdMsCoaProjectDt . ' <br> ' . $NmMsCoaProjectDt; ?></td>
                                    <td class="text-right align-middle"><?php echo number_format($Volume, 2, ',', '.'); ?><br>
                                        <quote class="text-muted"><?php echo $NmMsItemSat; ?></quote>
                                    </td>
                                    <td class="text-right align-middle"><?php echo number_format($HargaSatuan, 2, ',', '.'); ?></td>
                                    <td class="text-right align-middle"><?php echo number_format($Subtotal, 2, ',', '.'); ?></td>

                                </tr>



                            <?php

                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5">Group Total</th>
                                <th class="text-right"><?php echo number_format($RowTotal, 2, ',', '.'); ?></th>

                            </tr>
                        </tfoot>


                    </table>
                </div>
            <?php
            }
            ?>
        </div>
    </div>

    <div class="row text-bold">
        <div class="col-sm">
            <div class="row">
                <div class="col-sm">
                    Retensi
                </div>
                <div class="col-sm text-right">
                    <?php echo number_format($PersenRetensi, 2, ',', '.'); ?> %
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-sm">
                    Total DPP
                </div>
                <div class="col-sm text-right">
                    <?php echo number_format($DppSpk, 2, ',', '.'); ?>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    <?php echo $KetPpn; ?>
                </div>
                <div class="col-sm text-right">
                    <?php echo number_format($NilaiPpn, 2, ',', '.'); ?>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    <?php echo $KetPph; ?>
                </div>
                <div class="col-sm text-right">
                    <?php echo number_format($NilaiPph, 2, ',', '.'); ?>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    Total SPK
                </div>
                <div class="col-sm text-right">
                    <?php echo number_format($TotalSpk, 2, ',', '.'); ?>
                </div>
            </div>
        </div>
    </div>

    <input type="number" id="TotalDppLama_view" value="<?php echo $DppSpk; ?>" readonly hidden>
    <input type="text" id="PakaiRap_view" value="<?php echo $PakaiRap; ?>" readonly hidden>

<?php
} else {
    //OTHERS TAB
?>
    <div class="row">
        <div class="col-sm">
            <?php
            $GrandTotalSpk = 0;;
            $q1 = mysqli_query($koneksi, "SELECT
                                                KdPekerjaan,
                                                NmGroup,
                                                Urutan
                                            FROM
                                                tr_spk_upah_group_dt
                                            WHERE
                                                IdSpkUpahHd = '" . $IdSpkUpahHd . "'
                                            ORDER BY
                                                Urutan ASC
                                            ");
            while ($data_q1 = mysqli_fetch_assoc($q1)) {
                $KdPekerjaan = $data_q1['KdPekerjaan'];
                $NmGroup = $data_q1['NmGroup'];
                $Urutan = $data_q1['Urutan'];

                $q2 = mysqli_query($koneksi, "SELECT
                                                    tr_spk_upah_rev_dt.NmPekerjaan,
                                                    ms_item_satuan.NmMsItemSat,
                                                    tr_spk_upah_rev_dt.Volume,
                                                    tr_spk_upah_rev_dt.HargaSatuan,
                                                    tr_spk_upah_rev_dt.Subtotal,
                                                    tr_spk_upah_rev_dt.UraianPekerjaan,
                                                    ms_coa_project_dt.NmMsCoaProjectDt,
                                                    tr_spk_upah_rev_dt.KdMsCoaProjectDt,
                                                    tr_spk_upah_rev_hd.StatusSpkUpahHd,
                                                    tr_spk_upah_rev_dt.IdSpkUpahDt,
                                                    tr_spk_upah_rev_dt.UrutanDalamGroup,
                                                    tr_spk_upah_rev_dt.IdMsItemSat,
                                                    tr_spk_upah_rev_hd.IdPpn AS IdPpnRev,
                                                    tr_spk_upah_rev_hd.IdPph AS IdPphRev,
                                                    tr_spk_upah_rev_hd.DppSpk AS DppSpkRev,
                                                    tr_spk_upah_rev_hd.NilaiPpn AS NilaiPpnRev,
                                                    tr_spk_upah_rev_hd.NilaiPph AS NilaiPphRev,
                                                    tr_spk_upah_rev_hd.TotalSpk AS TotalSpkRev
                                                    
                                                FROM
                                                    tr_spk_upah_rev_dt,
                                                    ms_item_satuan,
                                                    ms_coa_project_dt,
                                                    tr_spk_upah_rev_hd
                                                WHERE
                                                    tr_spk_upah_rev_dt.IdSpkUpahHd = '" . $IdSpkUpahHd . "' AND
                                                    tr_spk_upah_rev_dt.KdPekerjaan = '" . $KdPekerjaan . "' AND
                                                    tr_spk_upah_rev_dt.IdMsItemSat  = ms_item_satuan.IdMsItemSat AND
                                                    tr_spk_upah_rev_dt.KdMsCoaProjectDt = ms_coa_project_dt.KdMsCoaProjectDt AND
                                                    tr_spk_upah_rev_dt.IdSpkUpahHd = tr_spk_upah_rev_hd.IdSpkUpahHd AND
                                                    tr_spk_upah_rev_dt.StatusSpkUpahDt in ('a','b') AND
                                                    tr_spk_upah_rev_hd.RevKe = '" . $RevShow . "' AND
                                                    tr_spk_upah_rev_dt.Rev =  '" . $RevShow . "'
                                                ORDER BY
                                                    tr_spk_upah_rev_dt.UrutanDalamGroup
                                            ");

                $ada_q2 = mysqli_num_rows($q2);
            ?>
                <div class="callout callout-warning">
                    <h6 class="text-bold text-warning"><i><?php echo strtoupper($NmGroup); ?></i></h6>
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th style="width: 5%;">No</th>
                                <th class="col-4">Nama Pekerjaan</th>
                                <th class="col-1">Budget</th>
                                <th class="text-right col-1">Volume</th>
                                <th class="text-right col-2">Unit Price</th>
                                <th class="text-right col-2">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $noDetail = 1;
                            $RowTotal = 0;
                            while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                $NmPekerjaan = $data_q2['NmPekerjaan'];
                                $NmMsItemSat = $data_q2['NmMsItemSat'];
                                $Volume = $data_q2['Volume'];
                                $HargaSatuan = $data_q2['HargaSatuan'];
                                $Subtotal = $data_q2['Subtotal'];
                                $UraianPekerjaan = $data_q2['UraianPekerjaan'];

                                $KdMsCoaProjectDt = $data_q2['KdMsCoaProjectDt'];
                                $NmMsCoaProjectDt = $data_q2['NmMsCoaProjectDt'];

                                $StatusSpkUpahHd = $data_q2['StatusSpkUpahHd'];
                                $IdSpkUpahDt = $data_q2['IdSpkUpahDt'];

                                $IdMsItemSat = $data_q2['IdMsItemSat'];

                                $UrutanRealDalamGroup  = $data_q2['UrutanDalamGroup'];
                                $RowTotal = $RowTotal + $Subtotal;

                                $IdPpnRev = $data_q2['IdPpnRev'];
                                $IdPphRev = $data_q2['IdPphRev'];

                                $DppSpkRev = $data_q2['DppSpkRev'];
                                $NilaiPpnRev = $data_q2['NilaiPpnRev'];
                                $NilaiPphRev = $data_q2['NilaiPphRev'];
                                $TotalSpkRev = $data_q2['TotalSpkRev'];

                                //echo 'DppSpkRev = ' . $DppSpkRev . '<br>';
                            ?>

                                <tr>
                                    <td class="align-middle"><?php echo $UrutanRealDalamGroup; ?></td>
                                    <td class="align-middle">
                                        <?php echo $NmPekerjaan; ?><br>
                                        <quote class="text-muted"><?php echo $UraianPekerjaan; ?></quote>
                                    </td>
                                    <td class="align-middle"><?php echo $KdMsCoaProjectDt . ' <br> ' . $NmMsCoaProjectDt; ?></td>
                                    <td class="text-right align-middle"><?php echo number_format($Volume, 2, ',', '.'); ?><br>
                                        <quote class="text-muted"><?php echo $NmMsItemSat; ?></quote>
                                    </td>
                                    <td class="text-right align-middle"><?php echo number_format($HargaSatuan, 2, ',', '.'); ?></td>
                                    <td class="text-right align-middle"><?php echo number_format($Subtotal, 2, ',', '.'); ?></td>

                                </tr>



                            <?php

                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5">Group Total</th>
                                <th class="text-right"><?php echo number_format($RowTotal, 2, ',', '.'); ?></th>

                            </tr>
                        </tfoot>


                    </table>
                </div>
            <?php
            }
            ?>
        </div>
    </div>

    <div class="row text-bold">
        <div class="col-sm">
            <div class="row">
                <div class="col-sm">
                    Retensi
                </div>
                <div class="col-sm text-right">
                    <?php echo number_format($PersenRetensi, 2, ',', '.'); ?> %
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-sm">
                    Total DPP
                </div>
                <div class="col-sm text-right">
                    <?php echo number_format($DppSpkRev, 2, ',', '.'); ?>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    <?php echo $KetPpn; ?>
                </div>
                <div class="col-sm text-right">
                    <?php echo number_format($NilaiPpnRev, 2, ',', '.'); ?>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    <?php echo $KetPph; ?>
                </div>
                <div class="col-sm text-right">
                    <?php echo number_format($NilaiPphRev, 2, ',', '.'); ?>
                </div>
            </div>
            <div class="row">
                <div class="col-sm">
                    Total SPK
                </div>
                <div class="col-sm text-right">
                    <?php echo number_format($TotalSpkRev, 2, ',', '.'); ?>
                </div>
            </div>
        </div>
    </div>

<?php
}
?>


<!-- add new rev -->
<script>
    function AddRev() {
        $("#PesanError_AddRev, #BtnReset_AddRev, #Loading_AddRev, #DetailRev1").hide();
        $("#ModalTitle_AddRev").html("Add Addendum");
        $('#Form_AddRev').modal({
            backdrop: 'static',
            keyboard: false
        });

        //devault
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_FormAddRev").val(IdProjectDefault_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormAddRev").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormAddRev").val(IdTaskHd_view).attr("readonly", "readonly");



        //content
        var MaxRev_view = $("#MaxRev_view").val();
        $("#MaxRev_FormAddRev").val(MaxRev_view).attr("readonly", "readonly");


        var IdSpkUpahHd_view = $("#IdSpkUpahHd_view").val();
        $("#IdSpkSubkonHd_FormAddRev").val(IdSpkUpahHd_view).attr("readonly", "readonly");

        var TotalDppLama_view = $("#TotalDppLama_view").val();
        $("#TotalDppLama_FormAddRev").val(TotalDppLama_view).attr("readonly", "readonly");

        var NmMandor_view = $("#NmMandor_view").val();
        $("#NmSupplier_FormAddRev").val(NmMandor_view).attr("readonly", "readonly");


        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormAddRev").val(PakaiRap_view).attr("readonly", "readonly");

        var IdTrRapHd_view = $("#IdTrRapHd_view").val();
        $("#IdTrRapHd_FormAddRev").val(IdTrRapHd_view).attr("readonly", "readonly");

    }
</script>

<!-- Del new rev -->
<script>
    function DelRev() {
        $("#PesanError_DelRev, #BtnReset_DelRev, #Loading_DelRev").hide();
        $("#ModalTitle_DelRev").html("Delete Addendum");
        $('#Form_DelRev').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_FormDelRev").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkUpahHd_view = $("#IdSpkUpahHd_view").val();
        $("#IdSpkSubkonHd_FormDelRev").val(IdSpkUpahHd_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormDelRev").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormDelRev").val(IdTaskHd_view).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormDelRev").val(PakaiRap_view).attr("readonly", "readonly");


        //content
        var MaxRev_view = $("#MaxRev_view").val();
        $("#MaxRev_FormDelRev").val(MaxRev_view).attr("readonly", "readonly");



        var TotalDppLama_view = $("#TotalDppLama_view").val();
        $("#TotalDppLama_FormDelRev").val(TotalDppLama_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormDelRev").val(NmSupplier_view).attr("readonly", "readonly");

        var IdTrRapHd_view = $("#IdTrRapHd_view").val();
        $("#IdTrRapHd_FormDelRev").val(IdTrRapHd_view).attr("readonly", "readonly");

    }
</script>

<!-- Submit rev -->
<script>
    function SubmitRev() {
        $("#PesanError_SubmitRev, #BtnReset_SubmitRev, #Loading_SubmitRev").hide();
        $("#ModalTitle_SubmitRev").html("Submit Addendum");
        $('#Form_SubmitRev').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_FormSubmitRev").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkUpahHd_view = $("#IdSpkUpahHd_view").val();
        $("#IdSpkSubkonHd_FormSubmitRev").val(IdSpkUpahHd_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormSubmitRev").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormSubmitRev").val(IdTaskHd_view).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormSubmitRev").val(PakaiRap_view).attr("readonly", "readonly");


        //content
        var MaxRev_view = $("#MaxRev_view").val();
        $("#MaxRev_FormSubmitRev").val(MaxRev_view).attr("readonly", "readonly");

        var TotalDppLama_view = $("#TotalDppLama_view").val();
        $("#TotalDppLama_FormSubmitRev").val(TotalDppLama_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormSubmitRev").val(NmSupplier_view).attr("readonly", "readonly");

        var IdTrRapHd_view = $("#IdTrRapHd_view").val();
        $("#IdTrRapHd_FormSubmitRev").val(IdTrRapHd_view).attr("readonly", "readonly");

    }
</script>

<!-- PM Response rev -->
<script>
    function PmRev() {
        $("#PesanError_PmRev, #BtnReset_PmRev, #Loading_PmRev").hide();
        $("#ModalTitle_PmRev").html("PM Response Addendum");
        $('#Form_PmRev').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_FormPmRev").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkUpahHd_view = $("#IdSpkUpahHd_view").val();
        $("#IdSpkSubkonHd_FormPmRev").val(IdSpkUpahHd_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormPmRev").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormPmRev").val(IdTaskHd_view).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormPmRev").val(PakaiRap_view).attr("readonly", "readonly");


        //content
        var MaxRev_view = $("#MaxRev_view").val();
        $("#MaxRev_FormPmRev").val(MaxRev_view).attr("readonly", "readonly");

        var TotalDppLama_view = $("#TotalDppLama_view").val();
        $("#TotalDppLama_FormPmRev").val(TotalDppLama_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormPmRev").val(NmSupplier_view).attr("readonly", "readonly");

        var IdTrRapHd_view = $("#IdTrRapHd_view").val();
        $("#IdTrRapHd_FormPmRev").val(IdTrRapHd_view).attr("readonly", "readonly");

    }
</script>

<!-- OD Response rev -->
<script>
    function OdRev() {
        $("#PesanError_OdRev, #BtnReset_OdRev, #Loading_OdRev").hide();
        $("#ModalTitle_OdRev").html("OD Response Addendum");
        $('#Form_OdRev').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_FormOdRev").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkUpahHd_view = $("#IdSpkUpahHd_view").val();
        $("#IdSpkSubkonHd_FormOdRev").val(IdSpkUpahHd_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormOdRev").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormOdRev").val(IdTaskHd_view).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormOdRev").val(PakaiRap_view).attr("readonly", "readonly");


        //content
        var MaxRev_view = $("#MaxRev_view").val();
        $("#MaxRev_FormOdRev").val(MaxRev_view).attr("readonly", "readonly");

        var TotalDppLama_view = $("#TotalDppLama_view").val();
        $("#TotalDppLama_FormOdRev").val(TotalDppLama_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormOdRev").val(NmSupplier_view).attr("readonly", "readonly");

        var IdTrRapHd_view = $("#IdTrRapHd_view").val();
        $("#IdTrRapHd_FormOdRev").val(IdTrRapHd_view).attr("readonly", "readonly");

    }
</script>