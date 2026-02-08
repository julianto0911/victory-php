<div class="card card-success">
    <div class="card-header py-1 px-3">
        <h3 class="card-title text-sm">Cost List</h3>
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
        <div class="row">
            <div class="col-sm">
                <?php
                $q6 = mysqli_query($koneksi, "SELECT
                                                    ms_general_cost.NmGeneralCost,
                                                    tr_alat_cost_dt.JumlahKotor,
                                                    tr_alat_cost_dt.JumlahTax AS JumlahTaxCost,
                                                    tr_alat_cost_dt.IdAlatCostDt,
                                                    tr_alat_cost_dt.KetCostDt,
                                                    tr_alat_cost_dt.StatusCostDt,
                                                    tr_alat_cost_dt.NilaiPph AS NilaiPphCost,
                                                    tr_alat_cost_dt.IdTax AS IdPpn,
                                                    tr_alat_cost_dt.IdPph,
                                                    tr_alat_cost_dt.JumlahBersih
                                                FROM
                                                    tr_alat_cost_dt,
                                                    ms_general_cost
                                                WHERE
                                                    tr_alat_cost_dt.IdSpkAlatbeliHd = '" . $IdSpkAlatbeliHd . "' AND
                                                    tr_alat_cost_dt.IdGeneralCost = ms_general_cost.IdGeneralCost 
                                        ");

                $ada_q6 = mysqli_num_rows($q6);

                if ($ada_q6 == 0) {
                    echo 'No Detail Cost';
                } else {
                ?>
                    <table class="table table-sm table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Description</th>
                                <th class="text-right">DPP Full</th>
                                <th class="text-right">DPP Atas PPN</th>
                                <th class="text-center" colspan="2">Taxes</th>
                                <th class="text-right">Net Cost</th>
                                <th style="width: 3%;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            //echo 'IdSpkAlatbeliHd = '.$IdSpkAlatbeliHd;
                            $noCost = 1;

                            $Gt_Cost = 0;
                            $Gt_Ppn = 0;
                            $Gt_Pph = 0;
                            $Gt_NetAmount = 0;


                            while ($data_q6 = mysqli_fetch_assoc($q6)) {
                                $NmGeneralCost = $data_q6['NmGeneralCost'];
                                $JumlahKotor = $data_q6['JumlahKotor'];
                                $JumlahTaxCost = $data_q6['JumlahTaxCost'];

                                $IdPoCostDt = $data_q6['IdAlatCostDt'];
                                $KetCostDt = $data_q6['KetCostDt'];

                                $StatusCostDt = $data_q6['StatusCostDt'];
                                $JumlahBersihCost  = $data_q6['JumlahBersih'];
                                $NilaiPphCost = $data_q6['NilaiPphCost'];


                                //menghitung nilai PPN
                                $IdPpn = $data_q6['IdPpn'];
                                $qPpn = mysqli_query($koneksi, "SELECT
                                                                    KetTax AS KetPpn,
                                                                    KoefDpp AS KoefDppCost
                                                                FROM
                                                                    ms_tax
                                                                WHERE
                                                                    ms_tax.IdTax = '" . $IdPpn . "'
                                                                ");

                                $data_qPpn = mysqli_fetch_array($qPpn);
                                $KetPpn = $data_qPpn['KetPpn'];
                                $KoefDppCost = $data_qPpn['KoefDppCost'];

                                //menghitung nilai PPH
                                $IdPph = $data_q6['IdPph'];
                                $qPph = mysqli_query($koneksi, "SELECT
                                                                                    KetTax AS KetPph
                                                                                FROM
                                                                                    ms_tax
                                                                                WHERE
                                                                                    ms_tax.IdTax = '" . $IdPph . "'
                                                                                ");

                                $data_qPph = mysqli_fetch_array($qPph);
                                $KetPph = $data_qPph['KetPph'];


                                $DppLainCost = $JumlahKotor * $KoefDppCost;


                                $Gt_Amount = $Gt_Amount + $JumlahKotor;
                                $Gt_Ppn = $Gt_Ppn + $JumlahTaxCost;
                                $Gt_Pph = $Gt_Pph + $NilaiPphCost;
                                $Gt_Cost = $Gt_Cost + $JumlahBersihCost;







                                //echo 'NmGeneralCost = '.$NmGeneralCost.'<br>';


                            ?>
                                <tr>
                                    <td><?php echo $noCost; ?></td>
                                    <td>
                                        <?php echo $NmGeneralCost; ?><br>
                                        <quote class="text-muted"><?php echo $KetCostDt; ?></quote>
                                    </td>
                                    <td class="text-right"><?php echo number_format($JumlahKotor, 2, ',', '.'); ?></td>
                                    <td class="text-right"><?php echo number_format($DppLainCost, 2, ',', '.'); ?></td>
                                    <td class="text-right">
                                        <?php echo $KetPpn; ?><br>
                                        <?php echo $KetPph; ?>
                                    </td>
                                    <td class="text-left">
                                        : <?php echo number_format($JumlahTaxCost, 2, ',', '.'); ?><br>
                                        : <?php echo number_format($NilaiPphCost, 2, ',', '.'); ?>
                                    </td>


                                    <td class="text-right"><?php echo number_format($JumlahBersihCost, 2, ',', '.'); ?></td>
                                    <td class="text-right" style="width: 2%;">
                                        <?php
                                        if ($StatusCostDt == 'a' and $Asal == 'Setup') {
                                            if ($StatusSpkAlatbeliHd == 'a') {
                                                echo '<a data-toggle="modal" data-target="#Form_DelOtherCost" onclick="DelOtherCost(' . $noCost . ')" class="btn btn-danger btn-xs"><i class="fa-solid fa-trash-can"></i></a>';
                                            }
                                        }
                                        ?>
                                    </td>
                                </tr>

                                <input type="text" value="<?php echo $IdPoCostDt; ?>" id="IdPoCostDt_View-<?php echo $noCost; ?>" readonly hidden>
                                <input type="text" value="<?php echo $NmGeneralCost; ?>" id="NmGeneralCost_View-<?php echo $noCost; ?>" readonly hidden>

                            <?php
                                $noCost++;
                            }

                            ?>

                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="6">Total</th>
                                <th class="text-right"><?php echo number_format($Gt_Cost, 2, ',', '.'); ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>

<!-- delete detail cost -->
<script>
    function DelOtherCost(noCost) {
        $("#PesanError_DelOtherCost, #BtnReset_DelOtherCost, #Loading_DelOtherCost").hide();
        $("#ModalTitle_DelOtherCost").html("Delete Other Cost");
        $('#Form_DelOtherCost').modal({
            backdrop: 'static',
            keyboard: false
        })


        //default
        var IdPoHd_View = $("#IdSpkAlatbeliHd_View").val();
        $("#IdPoHd_FormDelOtherCost").val(IdPoHd_View).attr("readonly", "readonly");

        var IdProject_View = $("#IdProjectDefault_view").val();
        $("#IdProject_FormDelOtherCost").val(IdProject_View).attr("readonly", "readonly");

        var Asal_view = $("#Asal_view").val();
        $("#Asal_FormDelOtherCost").val(Asal_view).attr("readonly", "readonly");

        var IdTrRapHd_View = $("#IdTrRapHd_View").val();
        $("#IdTrRapHd_FormDelOtherCost").val(IdTrRapHd_View).attr("readonly", "readonly");





        //kontent
        var IdPoCostDt_View = $("#IdPoCostDt_View-" + noCost).val();
        $("#IdPoCostDt_FormDelOtherCost").val(IdPoCostDt_View).attr("readonly", "readonly");

        var NmGeneralCost_View = $("#NmGeneralCost_View-" + noCost).val();
        $("#NmGeneralCost_FormDelOtherCost").val(NmGeneralCost_View).attr("readonly", "readonly");






    }
</script>