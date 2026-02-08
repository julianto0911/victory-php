<!-- ITEM LIST -->
<div class="card card-warning">
    <div class="card-header">
        <h3 class="card-title">Item List</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-hover text-nowrap table-sm" style="width: 100%;">
            <thead>
                <tr>
                    <th>Do #</th>
                    <th>Item Code</th>
                    <th>Brand</th>
                    <th>Item Name</th>
                    <th class='text-right'>Qty</th>
                    <th class='text-right'>Price</th>
                    <th class='text-right'>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php

                //echo 'KoefDpp = ' . $KoefDpp . '<br>';

                $no = 1;
                $TotalDpp = 0;
                $NilaiPpn = 0;

                $q1 = mysqli_query($koneksi, "SELECT 
                                                        tr_po_dt.IdBarang,
                                                        tr_po_request_dt.IdPoReqDt,
                                                        ms_inventory_barang.NmBarang,
                                                        ms_inventory_merek.NmMsMerek,
                                                        tr_po_dt.QtyOrder,
                                                        tr_po_dt.HargaSatuan,
                                                        tr_po_dt.Subtotal,
                                                        tr_po_dt.IdPoDt,
                                                        tr_po_hd.StatusPoHd,
                                                        tr_po_komparasi.IdPpn AS IdPpnKomparasi,
                                                        tr_po_dt.TotalNilaiPpn
                                                    FROM
                                                        tr_po_dt,
                                                        tr_po_request_dt,
                                                        ms_inventory_barang,
                                                        ms_inventory_merek,
                                                        tr_po_hd,
                                                        tr_po_komparasi
                                                    WHERE
                                                        tr_po_dt.IdPoHd = '" . $IdPoHd . "' AND
                                                        tr_po_dt.IdPoReqDt = tr_po_request_dt.IdPoReqDt AND
                                                        ms_inventory_barang.IdBarang = tr_po_dt.IdBarang AND
                                                        ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                                        tr_po_hd.IdPoHd = tr_po_dt.IdPoHd AND
                                                        tr_po_dt.IdPoReqDt = tr_po_komparasi.IdPoReqDt AND
                                                        tr_po_komparasi.IdBarang = tr_po_dt.IdBarang AND
                                                        tr_po_komparasi.Dipilih = 'y'

                                                ");
                while ($data_q1 = mysqli_fetch_array($q1)) {
                    $IdBarang = $data_q1['IdBarang'];
                    $IdPoReqDt = $data_q1['IdPoReqDt'];
                    $NmBarang = $data_q1['NmBarang'];
                    $NmMsMerek = $data_q1['NmMsMerek'];
                    $QtyOrder = $data_q1['QtyOrder'];
                    $HargaSatuan = $data_q1['HargaSatuan'];
                    $Subtotal  = $data_q1['Subtotal'];
                    $IdPoDt  = $data_q1['IdPoDt'];
                    $StatusPoHd = $data_q1['StatusPoHd'];
                    $TotalNilaiPpn = $data_q1['TotalNilaiPpn'];
                    $IdPpnKomparasi = $data_q1['IdPpnKomparasi'];

                    $TotalDpp  = $TotalDpp + $Subtotal;

                    $NilaiPpn = $NilaiPpn + $TotalNilaiPpn;

                    //mengambil ppn
                    $q4 = mysqli_query($koneksi, "SELECT
                                                        NilaiTax,
                                                        KetTax AS KetPpn
                                                    FROM
                                                        ms_tax
                                                    WHERE
                                                        IdTax = '$Ppn_dba'
                                                    ");
                    $data_q4 = mysqli_fetch_array($q4);
                    $NilaiTax_AddBarang = ($data_q4['NilaiTax'] / 100);
                    $KetPpnHd = $data_q4['KetPpn'];

                ?>
                    <tr>
                        <td><?php echo $IdPoReqDt; ?></td>
                        <td><?php echo $IdBarang; ?></td>
                        <td><?php echo $NmMsMerek; ?></td>
                        <td><?php echo $NmBarang; ?></td>
                        <td class='text-right'><?php echo number_format($QtyOrder, 2, ',', '.'); ?></td>
                        <td class='text-right'>
                            <?php echo number_format($HargaSatuan, 2, ',', '.'); ?>
                        </td>
                        <td class='text-right'>
                            <?php echo number_format($Subtotal, 2, ',', '.'); ?>
                        </td>

                        <td class='text-right'>
                            <?php
                            if (in_array('104_y', $ValidasiInput)) {
                                if ($StatusPoHd == 'a') {
                            ?>
                                    <a data-toggle="modal" data-target="#Form_DelBarangPo" onclick="DelBarangPo(<?php echo $no; ?>);" class="btn btn-danger btn-xs">Del</a>
                                <?php
                                } else {
                                ?>
                                    <a class="btn btn-danger btn-xs disabled">Del</a>
                                <?php
                                }
                            } else {
                                ?>
                                <a class="btn btn-danger btn-xs disabled">Del</a>
                            <?php
                            }
                            ?>
                        </td>
                    </tr>

                    <input type="text" id="IdBarang_View-<?php echo $no; ?>" value="<?php echo $IdBarang; ?>" hidden readonly>
                    <input type="text" id="IdPoReqDt_View-<?php echo $no; ?>" value="<?php echo $IdPoReqDt; ?>" hidden readonly>
                    <input type="text" id="IdPoDt_View-<?php echo $no; ?>" value="<?php echo $IdPoDt; ?>" hidden readonly>
                    <input type="text" id="HargaSatuan_View-<?php echo $no; ?>" value="<?php echo $HargaSatuan; ?>" hidden readonly>


                <?php
                    $no++;
                }
                ?>

                <input type="text" id="IdPoHd_View" value="<?php echo $IdPoHd; ?>" hidden readonly>
                <input type="text" id="IdProject_View" value="<?php echo $IdProject; ?>" hidden readonly>
            </tbody>

            <?php

            if ($IdPpnKomparasi == 0) {
                //dpp
                $NilaiPpn = ($TotalDpp * $NilaiTax_AddBarang); //rubah disini
            } else {
                //inc ppn


            }

            //PPH
            if ($PphId == 0) {
                $NilaiPph = 0;
                $PphKata = 'PPH';
            } else {
                $q5 = mysqli_query($koneksi, "SELECT
                                                    NilaiTax,
                                                    KetTax AS KetPph,
                                                    PotPut AS PotPutPph
                                                FROM
                                                    ms_tax
                                                WHERE
                                                    IdTax = '" . $PphId . "'
                                                ");
                $data_q5 = mysqli_fetch_array($q5);
                $PersenTax = $data_q5['NilaiTax'];
                $PphKata = $data_q5['KetPph'];
                $PotPutPph = $data_q5['PotPutPph'];

                if ($PotPutPph == 'pungut') {
                    //pph 22
                    $NilaiPph = (($PersenTax * $TotalDpp) / 100);
                } else {
                    $NilaiPph = 0 - (($PersenTax * $TotalDpp) / 100);
                }
            }


            $GrandTotal = $TotalDpp + $NilaiPpn + $NilaiPph;

            $DppNilaiLain = $TotalDpp * $KoefDpp;


            ?>

            <tfoot>
                <tr>
                    <th colspan="6" class="text-right">
                        DPP Full <br>
                        DPP Atas PPN <br>
                        <?php echo $KetPpnHd; ?><br>
                        <?php echo $PphKata; ?> <br>
                        Total Item
                    </th>
                    <th class='text-right'>
                        <?php echo number_format($TotalDpp, 2, ',', '.'); ?><br>
                        <?php echo number_format($DppNilaiLain, 2, ',', '.'); ?><br>
                        <?php echo number_format($NilaiPpn, 2, ',', '.'); ?><br>
                        <?php echo number_format($NilaiPph, 2, ',', '.'); ?><br>
                        <?php echo number_format($GrandTotal, 2, ',', '.'); ?>
                    </th>
                    <th></th>

                </tr>

                <input type="number" value="<?php echo $TotalDpp; ?>" name="TotalDpp" required readonly hidden>
                <input type="number" value="<?php echo $NilaiPpn; ?>" name="NilaiPpn" required readonly hidden>
                <input type="number" value="<?php echo $NilaiPph; ?>" name="NilaiPph" required readonly hidden>

                <input type="number" value="<?php echo ($GrandTotal); ?>" name="GrandTotal" required readonly hidden> <!-- material only -->
            </tfoot>
        </table>
    </div>
</div>


<!-- COST LIST -->
<div class="card card-success">
    <div class="card-header">
        <h3 class="card-title">Cost List</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <table class="table table-sm table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Description</th>
                            <th>Notes</th>
                            <th class="text-right">DPP Full</th>
                            <th class="text-right">DPP Lain</th>
                            <th class="text-right">PPN</th>
                            <th class="text-right">PPH</th>
                            <th class="text-right">Amount</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $noCost = 1;
                        $Gt_Cost = 0;

                        $Gt_DppCost = 0;
                        $Gt_PpnCost = 0;
                        $Gt_PphCost = 0;

                        $q6 = mysqli_query($koneksi, "SELECT
                                                            ms_general_cost.NmGeneralCost,
                                                            tr_po_cost_dt.JumlahKotor,
                                                            ms_tax.KetTax AS KetTaxCost,
                                                            tr_po_cost_dt.JumlahTax AS JumlahTaxCost,
                                                            tr_po_cost_dt.IdPoCostDt,
                                                            tr_po_cost_dt.KetCostDt,
                                                            tr_po_cost_dt.IdTax AS IdPpn,
                                                            tr_po_cost_dt.IdPph,
                                                            tr_po_cost_dt.JumlahPph,
                                                            tr_po_cost_dt.JumlahBersih
                                                        FROM
                                                            tr_po_cost_dt,
                                                            ms_general_cost,
                                                            ms_tax
                                                        WHERE
                                                            tr_po_cost_dt.IdPoHd = '" . $IdPoHd . "' AND
                                                            tr_po_cost_dt.IdGeneralCost = ms_general_cost.IdGeneralCost AND
                                                            tr_po_cost_dt.IdTax = ms_tax.IdTax
                                                        ");

                        while ($data_q6 = mysqli_fetch_array($q6)) {
                            $NmGeneralCost = $data_q6['NmGeneralCost'];
                            $JumlahKotor = $data_q6['JumlahKotor']; //dpp
                            $KetTaxCost = $data_q6['KetTaxCost'];
                            $JumlahTaxCost = $data_q6['JumlahTaxCost']; //nilai ppn

                            $IdPoCostDt = $data_q6['IdPoCostDt'];
                            $KetCostDt = $data_q6['KetCostDt'];

                            $JumlahPph = $data_q6['JumlahPph'];

                            $NetCost  = $data_q6['JumlahBersih'];
                            $Gt_Cost = $Gt_Cost + $NetCost;

                            $DppCostLain = $JumlahKotor * $KoefDpp;

                            //PPN
                            $IdPpn  = $data_q6['IdPpn'];
                            $qPpn = mysqli_query($koneksi, "SELECT
                                                                KetTax AS KetPpn
                                                            FROM
                                                                ms_tax
                                                            WHERE
                                                                ms_tax.IdTax = '" . $IdPpn . "'
                                                            ");
                            $data_qPpn = mysqli_fetch_array($qPpn);
                            $KetPpn = $data_qPpn['KetPpn'];

                            $IdPph  = $data_q6['IdPph'];
                            $qPph = mysqli_query($koneksi, "SELECT
                                                                KetTax AS KetPph
                                                            FROM
                                                                ms_tax
                                                            WHERE
                                                                ms_tax.IdTax = '" . $IdPph . "'
                                                            ");
                            $data_qPph = mysqli_fetch_array($qPph);
                            $KetPph = $data_qPph['KetPph'];


                            $Gt_DppCost = $Gt_DppCost + $JumlahKotor;
                            $Gt_PpnCost =  $Gt_PpnCost + $JumlahTaxCost;
                            $Gt_PphCost =  $Gt_PphCost + $JumlahPph;
                        ?>
                            <tr>
                                <td><?php echo $noCost; ?></td>
                                <td><?php echo $NmGeneralCost; ?></td>
                                <td><?php echo $KetCostDt; ?></td>
                                <td class="text-right"><?php echo number_format($JumlahKotor, 2, ',', '.'); ?></td>
                                <td class="text-right"><?php echo number_format($DppCostLain, 2, ',', '.'); ?></td>
                                <td class="text-right">
                                    <?php echo number_format($JumlahTaxCost, 2, ',', '.');  ?><br>
                                    <?php echo $KetPpn; ?>
                                </td>
                                <td class="text-right">
                                    <?php echo number_format($JumlahPph, 2, ',', '.'); ?><br>
                                    <?php echo $KetPph; ?>
                                </td>
                                <td class="text-right"><?php echo number_format($NetCost, 2, ',', '.'); ?></td>
                                <td class="text-right col-1">
                                    <?php
                                    if ($StatusPoHd == 'a') {
                                    ?>
                                        <a data-toggle="modal" data-target="#Form_DelOtherCost" onclick="DelOtherCost(<?php echo $noCost; ?>);" class="btn btn-danger btn-xs">Del</a>
                                    <?php
                                    } else {
                                    ?>
                                        <a class="btn btn-danger btn-xs disabled">Del</a>
                                    <?php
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
                            <th colspan="6"></th>
                            <th class="text-right">Total Cost</th>
                            <th class="text-right"><?php echo number_format($Gt_Cost, 2, ',', '.'); ?></th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>

                <input type="number" value="<?php echo $Gt_DppCost; ?>" name="Gt_DppCost" required readonly hidden>
                <input type="number" value="<?php echo $Gt_PpnCost; ?>" name="Gt_PpnCost" required readonly hidden>
                <input type="number" value="<?php echo $Gt_PphCost; ?>" name="Gt_PphCost" required readonly hidden>
                <input type="number" value="<?php echo $Gt_Cost; ?>" name="TotalCost" required readonly hidden>

                <?php
                $GrandTotalPoAll = $GrandTotal + $Gt_Cost;
                ?>

                <input type="text" value="<?php echo $GrandTotalPoAll; ?>" name="GrandTotal" required readonly hidden>

            </div>
        </div>
    </div>
</div>


<!-- TOTAL -->
<div class="card">
    <div class='card-body'>
        <div class="row text-center text-lg">
            <div class="col-sm">
                GRAND TOTAL Rp. <?php echo number_format($GrandTotalPoAll, 2, ',', '.'); ?>
            </div>
        </div>
    </div>
</div>


<!-- delete detail barang -->
<script>
    function DelBarangPo(no) {
        $("#PesanError_DelBarangPo, #BtnReset_DelBarangPo, #Loading_DelBarangPo").hide();
        $("#ModalTitle_DelBarangPo").html("Delete Barang");
        $('#Form_DelBarangPo').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdBarang_View = $("#IdBarang_View-" + no).val();
        $("#IdBarang_FormDel").val(IdBarang_View).attr("readonly", "readonly");

        var IdPoReqDt_View = $("#IdPoReqDt_View-" + no).val();
        $("#IdPoReqDt_FormDel").val(IdPoReqDt_View).attr("readonly", "readonly");

        var IdPoDt_View = $("#IdPoDt_View-" + no).val();
        $("#IdPoDt_FormDel").val(IdPoDt_View).attr("readonly", "readonly");

        var HargaSatuan_View = $("#HargaSatuan_View-" + no).val();
        $("#HargaSatuan_FormDel").val(HargaSatuan_View).attr("readonly", "readonly");

        var IdPoHd_View = $("#IdPoHd_View").val();
        $("#IdPoHd_FormDel").val(IdPoHd_View).attr("readonly", "readonly");

        var IdProject_View = $("#IdProject_View").val();
        $("#IdProject_FormDel").val(IdProject_View).attr("readonly", "readonly");

        var Ppn_Default_View = $("#Ppn_Default_View").val();
        $("#Ppn_Default_FormDel").val(Ppn_Default_View).attr("readonly", "readonly");

        var PphId_View = $("#PphId_View").val();
        $("#PphId_FormDel").val(PphId_View).attr("readonly", "readonly");

        var KoefDpp_View = $("#KoefDpp_View").val();
        $("#KoefDpp_FormDel").val(KoefDpp_View).attr("readonly", "readonly");

    }
</script>

<!-- delete detail cost -->
<script>
    function DelOtherCost(noCost) {
        $("#PesanError_DelOtherCost, #BtnReset_DelOtherCost, #Loading_DelOtherCost").hide();
        $("#ModalTitle_DelOtherCost").html("Delete Other Cost");
        $('#Form_DelOtherCost').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdPoHd_View = $("#IdPoHd_View").val();
        $("#IdPoHd_FormDelOtherCost").val(IdPoHd_View).attr("readonly", "readonly");

        var IdProject_View = $("#IdProject_View").val();
        $("#IdProject_FormDelOtherCost").val(IdProject_View).attr("readonly", "readonly");

        var Ppn_Default_View = $("#Ppn_Default_View").val();
        $("#Ppn_Default_FormDelOtherCost").val(Ppn_Default_View).attr("readonly", "readonly");

        var PphId_View = $("#PphId_View").val();
        $("#PphId_FormDelOtherCost").val(PphId_View).attr("readonly", "readonly");

        //kontent
        var IdPoCostDt_View = $("#IdPoCostDt_View-" + noCost).val();
        $("#IdPoCostDt_FormDelOtherCost").val(IdPoCostDt_View).attr("readonly", "readonly");

        var NmGeneralCost_View = $("#NmGeneralCost_View-" + noCost).val();
        $("#NmGeneralCost_FormDelOtherCost").val(NmGeneralCost_View).attr("readonly", "readonly");

        var KoefDpp_View = $("#KoefDpp_View").val();
        $("#KoefDpp_FormDelOtherCost").val(KoefDpp_View).attr("readonly", "readonly");




    }
</script>