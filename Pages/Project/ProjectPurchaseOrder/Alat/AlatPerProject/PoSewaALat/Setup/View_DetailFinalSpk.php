<div class="card card-warning">
    <div class="card-header py-1 px-3">
        <h3 class="card-title text-sm">Item List</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand fa-xs"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus fa-xs"></i></button>
            <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times fa-xs"></i></button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <?php


            $q1 = mysqli_query($koneksi, "SELECT
                                                tr_spk_finalsewaalat_dt.NmAlatSewaDt,
                                                tr_spk_finalsewaalat_dt.QtySewaDt,
                                                tr_spk_finalsewaalat_dt.UraianSewaDt,
                                                tr_spk_finalsewaalat_dt.DppSatuan,
                                                tr_spk_finalsewaalat_dt.TotalDpp,
                                                tr_spk_finalsewaalat_dt.IdPpn,
                                                tr_spk_finalsewaalat_dt.IdPph,
                                                tr_spk_finalsewaalat_dt.IdSpkSewaDt,
                                                ms_item_satuan.NmMsItemSat,
                                                tr_spk_finalsewaalat_dt.NilaiPpn,
                                                tr_spk_finalsewaalat_dt.NilaiPph,
                                                tr_spk_finalsewaalat_dt.NetAmountDt,
                                                tr_spk_finalsewaalat_dt.UrutanDt,
                                                tr_spk_finalsewaalat_dt.StatusSpkSewaDt,
                                                tr_spk_finalsewaalat_hd.StatusSpkSewaHd AS StatusSpkSewaHdDetail
                                            FROM
                                                tr_spk_finalsewaalat_dt,
                                                ms_item_satuan,
                                                tr_spk_finalsewaalat_hd
                                            WHERE
                                                tr_spk_finalsewaalat_dt.IdSpkSewaHd = '" . $IdSpkSewaAlatHd . "' AND
                                                tr_spk_finalsewaalat_dt.IdMsItemSat    = ms_item_satuan.IdMsItemSat AND
                                                tr_spk_finalsewaalat_hd.IdSpkSewaHd = tr_spk_finalsewaalat_dt.IdSpkSewaHd
                                            ORDER BY
                                                tr_spk_finalsewaalat_dt.UrutanDt
                                        ");
            $ada_q1 = mysqli_num_rows($q1);

            if ($ada_q1 == 0) {
                echo '<div class="row">';
                echo '<div class="col-sm">';
                echo '<i class="fa-solid fa-circle-info"></i> No data';
                echo '</div>';
                echo '</div>';
            } else {
            ?>
                <div class="col-sm">
                    <table class="table table-hover table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Desciption</th>
                                <th class="text-right">Qty</th>
                                <th class="text-center">Amount</th>
                                <th class="text-right">Net Amount</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $Gt_Dpp = 0;
                            $Gt_Ppn = 0;
                            $Gt_Pph = 0;

                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                $NmAlatSewaDt = $data_q1['NmAlatSewaDt'];
                                $UraianSewaDt  = $data_q1['UraianSewaDt'];
                                $QtySewaDt  = $data_q1['QtySewaDt'];
                                $DppSatuan = $data_q1['DppSatuan'];
                                $IdSpkSewaDt = $data_q1['IdSpkSewaDt'];
                                $TotalDpp = $data_q1['TotalDpp'];
                                $NmMsItemSat = $data_q1['NmMsItemSat'];

                                $UrutanDt = $data_q1['UrutanDt'];

                                $StatusSpkSewaDt = $data_q1['StatusSpkSewaDt'];
                                $StatusSpkSewaHdDetail  = $data_q1['StatusSpkSewaHdDetail'];

                                //ppn
                                $IdPpn = $data_q1['IdPpn'];
                                $qPpn = mysqli_query($koneksi, "SELECT
                                                                    KetTax AS KetPpn,
                                                                    NilaiTax AS PersenPpn,
                                                                    KoefDpp
                                                                FROM
                                                                    ms_tax
                                                                WHERE
                                                                    ms_tax.IdTax = '" . $IdPpn . "'
                                                                ");

                                $data_qPpn = mysqli_fetch_array($qPpn);
                                $KetPpn = $data_qPpn['KetPpn'];
                                $PersenPpn = $data_qPpn['PersenPpn'];
                                $KoefDpp = $data_qPpn['KoefDpp'];

                                if ($PersenPpn == 0) {
                                    $KetPpn = 'NO PPN';
                                }


                                //pph
                                $IdPph = $data_q1['IdPph'];
                                $qPph = mysqli_query($koneksi, "SELECT
                                                                    KetTax AS KetPph,
                                                                    NilaiTax AS PersenPph
                                                                FROM
                                                                    ms_tax
                                                                WHERE
                                                                    ms_tax.IdTax = '" . $IdPph . "'
                                                                ");
                                $data_qPph = mysqli_fetch_array($qPph);
                                $KetPph = $data_qPph['KetPph'];
                                $PersenPph = $data_qPph['PersenPph'];

                                if ($PersenPph == 0) {
                                    $KetPph = 'NO PPH';
                                }

                                $NetAmount = $data_q1['NetAmountDt'];
                                $NilaiPpn = $data_q1['NilaiPpn'];
                                $NilaiPph = $data_q1['NilaiPph'];

                                $Gt_Dpp = $Gt_Dpp + $TotalDpp;
                                $Gt_Ppn = $Gt_Ppn + $NilaiPpn;
                                $Gt_Pph = $Gt_Pph + $NilaiPph;


                            ?>
                                <tr>
                                    <td><?php echo $UrutanDt; ?></td>
                                    <td>
                                        ID # <?php echo $IdSpkSewaDt; ?><br>
                                        <?php echo ucwords($NmAlatSewaDt); ?><br>
                                        <quote class="text-muted"><?php echo ucwords($UraianSewaDt); ?></quote>
                                    </td>
                                    <td class="text-right">
                                        <?php echo number_format($QtySewaDt, 2, ',', '.'); ?><br>
                                        <quote class="text-muted"><?php echo $NmMsItemSat; ?></quote>
                                    </td>
                                    <td class="text-right">
                                        <div class="row">
                                            <div class="col-sm">
                                                Unit Price (DPP)
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($DppSatuan, 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm">
                                                Subtotal (DPP)
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($TotalDpp, 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                        <div class="row text-warning">
                                            <div class="col-sm">
                                                <?php echo $KetPpn; ?>
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($NilaiPpn, 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                        <div class="row text-warning">
                                            <div class="col-sm">
                                                <?php echo $KetPph; ?>
                                            </div>
                                            <div class="col-sm">
                                                <?php echo number_format($NilaiPph, 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-right"><?php echo number_format($NetAmount, 2, ',', '.'); ?></td>
                                    <td class="text-right" style="width:3%">
                                        <?php
                                        if ($Asal == 'Setup' and $StatusSpkSewaHdDetail == 'a') {
                                            echo '<a data-toggle="modal" data-target="#Form_HapusIsiDraft" onclick="HapusIsiDraft(' . $no . ')" class="btn btn-danger btn-xs col form-group"><i class="fa-solid fa-trash-can"></i></a>';
                                            echo '<a data-toggle="modal" data-target="#Form_RubahUrutan" onclick="RubahUrutan(' . $no . ');" class="btn btn-warning btn-xs"><i class="fa-solid fa-arrow-down-wide-short"></i></a>';
                                        }
                                        ?>
                                    </td>
                                </tr>

                                <input type="text" id="NmAlatSewaDt_view-<?php echo $no; ?>" value="<?php echo $NmAlatSewaDt; ?>" hidden readonly>
                                <input type="number" id="IdSpkSewaDt_view-<?php echo $no; ?>" value="<?php echo $IdSpkSewaDt; ?>" hidden readonly>
                                <input type="number" id="UrutanDt_view-<?php echo $no; ?>" value="<?php echo $UrutanDt; ?>" hidden readonly>


                            <?php
                                $no++;
                            }


                            $NilaiAkhirPpn = ($Gt_Ppn);
                            $NilaiAkhirPph = ($Gt_Pph);
                            $NilaiAkhirTotal = $Gt_Dpp + $NilaiAkhirPpn + $NilaiAkhirPph;

                            $Summarybudget = $AvailBudget_05 - $Gt_Dpp;


                            //DPP NILAI LAIN
                            $DppNilaiLainCek =  ($Gt_Dpp * $KoefDpp);
                            $PersenPpnNew = filter_var($KetPpn, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) / 100;
                            $NilaiPpnNew = $DppNilaiLainCek * $PersenPpnNew;
                            $SelisihPpnNew = $NilaiAkhirPpn - $NilaiPpnNew;
                            $PembulatanDppLain = $SelisihPpnNew / $PersenPpnNew;
                            $DppNilaiLain = round($DppNilaiLainCek + $PembulatanDppLain);

                            /*
                            echo 'DppNilaiLainCek = ' . $DppNilaiLainCek . '<br>';
                            echo 'PersenPpnNew = ' . $PersenPpnNew . '<br>';
                            echo 'NmTax = ' . $NmTax . '<br>';
                            echo 'DppNilaiLainCek = ' . $DppNilaiLainCek . '<br>';
                            echo 'DppNilaiLainCek = ' . $DppNilaiLainCek . '<br>';
                            */

                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3">
                                    <?php
                                    if ($PakaiRap == 'y') {
                                    ?>
                                        <div class="row">
                                            <div class="col-sm">
                                                Budget used for this order
                                            </div>
                                            <div class="col-sm text-right">
                                                <?php echo number_format($Gt_Dpp, 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm">
                                                Available budget (After this order)
                                            </div>
                                            <div class="col-sm text-right">
                                                <?php echo number_format($Summarybudget, 2, ',', '.'); ?>
                                            </div>
                                        </div>
                                    <?php
                                    } else {
                                        echo 'Open Budget';
                                    }
                                    ?>


                                    <div class="row">
                                        <div class="col-sm">
                                            <?php
                                            if ($Summarybudget >= 0 or $PakaiRap == 'n') {
                                            ?>
                                                <input type="checkbox" name="Validasi_FormSubmit" required checked onclick="return false;">
                                                <quote class="text-success">Validation Passed </quote>
                                            <?php
                                            } else {
                                            ?>
                                                <input type="checkbox" name="Validasi_FormSubmit" required onclick="return false;">
                                                <quote class="text-danger">Validation Failed </quote>
                                            <?php
                                            }

                                            ?>
                                        </div>
                                    </div>
                                </td>



                                <th class="text-right">
                                    DPP Full <br>
                                    Dpp Atas PPN <br>
                                    PPN <br>
                                    PPH <br>
                                    Grand Total
                                </th>



                                <th class="text-right">
                                    <?php echo number_format($Gt_Dpp, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($DppNilaiLain, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($NilaiAkhirPpn, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($NilaiAkhirPph, 2, ',', '.'); ?> <br>
                                    <?php echo number_format($NilaiAkhirTotal, 2, ',', '.'); ?> <br>
                                </th>
                            </tr>
                        </tfoot>


                        <input type="text" name="Summarybudget_FormSubmit" value="<?php echo $Summarybudget; ?>" readonly hidden>
                        <input type="text" name="Gt_Dpp_FormSubmit" value="<?php echo $Gt_Dpp; ?>" readonly hidden>
                        <input type="text" name="Gt_DppLain_FormSubmit" value="<?php echo $DppNilaiLain; ?>" readonly hidden>
                        <input type="text" name="NilaiAkhirPpn_FormSubmit" value="<?php echo $NilaiAkhirPpn; ?>" readonly hidden>
                        <input type="text" name="NilaiAkhirPph_FormSubmit" value="<?php echo $NilaiAkhirPph; ?>" readonly hidden>
                        <input type="text" name="NilaiAkhirTotal_FormSubmit" value="<?php echo $NilaiAkhirTotal; ?>" readonly hidden>
                        <input type="text" name="PakaiRap_FormSubmit" value="<?php echo $PakaiRap; ?>" readonly id="PakaiRap_view" hidden>

                    </table>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</div>

<!-- hapus isi Draft button -->
<script>
    function HapusIsiDraft(no) {
        $("#PesanError_HapusIsiDraft, #Loading_HapusIsiDraft, #BtnReset_HapusIsiDraft").hide();
        $("#ModalTitle_HapusIsiDraft").html("Delete Detail Item");
        $('#Form_HapusIsiDraft').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormHapusIsiDraft").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkSewaAlatHd_view = $("#IdSpkSewaAlatHd_view").val();
        $("#IdSpkSewaAlatHd_FormHapusIsiDraft").val(IdSpkSewaAlatHd_view).attr("readonly", "readonly");

        var Asal_view = $("#Asal_view").val();
        $("#Asal_FormHapusIsiDraft").val(Asal_view).attr("readonly", "readonly");

        var AvailBudget_05_view = $("#AvailBudget_05_view").val();
        $("#AvailBudget_FormHapusIsiDraft").val(AvailBudget_05_view).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormHapusIsiDraft").val(PakaiRap_view).attr("readonly", "readonly");


        //tele
        var TelegramNotif_view = $("#TelegramNotif_view").val();
        $("#TelegramNotif_FormHapusIsiDraft").val(TelegramNotif_view).attr("readonly", "readonly");

        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormHapusIsiDraft").val(NmProjectDefault_view).attr("readonly", "readonly");

        //Conten
        var KdMsCoaProjectDt_view = $("#KdMsCoaProjectDt_view").val();
        $("#KdMsCoaProjectDt_FormHapusIsiDraft").val(KdMsCoaProjectDt_view).attr("readonly", "readonly");

        var NmAlatSewaDt_view = $("#NmAlatSewaDt_view-" + no).val();
        $("#NmAlatSewaDt_FormHapusIsiDraft").val(NmAlatSewaDt_view).attr("readonly", "readonly");

        var IdSpkSewaDt_view = $("#IdSpkSewaDt_view-" + no).val();
        $("#IdSpkSewaDt_FormHapusIsiDraft").val(IdSpkSewaDt_view).attr("readonly", "readonly");
    }
</script>

<!-- Change urutan -->
<script>
    function RubahUrutan(no) {
        $("#PesanError_RubahUrutan, #BtnReset_RubahUrutan, #Loading_RubahUrutan").hide();
        $("#ModalTitle_RubahUrutan").html("Rubah Urutan");
        $('#Form_RubahUrutan').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormRubahUrutan").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkSewaAlatHd_view = $("#IdSpkSewaAlatHd_view").val();
        $("#IdSpkSewaAlatHd_FormRubahUrutan").val(IdSpkSewaAlatHd_view).attr("readonly", "readonly");

        var Asal_view = $("#Asal_view").val();
        $("#Asal_FormRubahUrutan").val(Asal_view).attr("readonly", "readonly");

        var AvailBudget_05_view = $("#AvailBudget_05_view").val();
        $("#AvailBudget_FormRubahUrutan").val(AvailBudget_05_view).attr("readonly", "readonly");

        var PakaiRap_view = $("#PakaiRap_view").val();
        $("#PakaiRap_FormRubahUrutan").val(PakaiRap_view).attr("readonly", "readonly");


        //kontent
        var IdSpkSewaDt_view = $("#IdSpkSewaDt_view-" + no).val();
        $("#IdSpkSewaDt_FormRubahUrutan").val(IdSpkSewaDt_view).attr("readonly", "readonly");

        var NmAlatSewaDt_view = $("#NmAlatSewaDt_view-" + no).val();
        $("#NmAlatSewaDt_FormRubahUrutan").val(NmAlatSewaDt_view).attr("readonly", "readonly");

        var UrutanDt_view = $("#UrutanDt_view-" + no).val();
        $("#UrutanDt_FormRubahUrutan").val(UrutanDt_view);

    }
</script>