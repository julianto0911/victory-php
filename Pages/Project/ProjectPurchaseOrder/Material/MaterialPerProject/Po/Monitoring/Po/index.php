<div class="row">
    <div class="col-sm">
        <div class="card card-primary">
            <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
                <h3 class="card-title text-sm mb-0">Item Detail</h3>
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
                <?php
                if (in_array('57_y', $ValidasiAccess)) {
                ?>
                    <div class="row">
                        <div class="col-sm">
                            <?php
                            if ($StatusPoHd == 'e') {

                                if (in_array('57_y', $ValidasiInput)) {
                            ?>
                                    <a data-toggle="modal" data-target="#Form_ClosePo" onclick="ClosePo();" class="btn bg-warning btn-xs">Close Po</a>
                            <?php
                                }
                            }

                            ?>
                        </div>
                    </div>

                    <br>

                    <div class="row">
                        <div class="col-sm">
                            <caption>
                                <quote class="text-warning"><i>Item List</i></quote>
                            </caption>
                            <table class="table table-sm table-hover" id="TablePo" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th>Code</th>
                                        <th>Brand</th>
                                        <th>Product Description</th>
                                        <th>Unit</th>
                                        <th class='text-right' style="width: 10%;">Qty</th>
                                        <th class='text-right' style="width: 15%;">Unit Price</th>
                                        <th class='text-right' style="width: 15%;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $TotalQtyOrder = 0;
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                                tr_po_dt.IdBarang,
                                                                                ms_inventory_barang.NmBarang,
                                                                                ms_item_satuan.NmMsItemSat,
                                                                                tr_po_dt.QtyOrder,
                                                                                tr_po_dt.HargaSatuan,
                                                                                tr_po_dt.Subtotal,
                                                                                ms_inventory_merek.NmMsMerek
                                                                            FROM
                                                                                tr_po_dt,
                                                                                ms_inventory_barang,
                                                                                ms_item_satuan,
                                                                                ms_inventory_merek
                                                                            WHERE
                                                                                tr_po_dt.IdPoHd = '" . $IdPoHd . "' AND
                                                                                tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                                ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                                                                ms_inventory_merek.IdMsMerek = ms_inventory_barang.IdMsMerek
                                                                            ");
                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                        $IdBarang = $data_q2['IdBarang'];
                                        $NmBarang = $data_q2['NmBarang'];
                                        $NmMsItemSat = $data_q2['NmMsItemSat'];
                                        $QtyOrder = $data_q2['QtyOrder'];
                                        $HargaSatuan = $data_q2['HargaSatuan'];
                                        $Subtotal = $data_q2['Subtotal'];
                                        $NmMsMerek = $data_q2['NmMsMerek'];

                                        $TotalQtyOrder = $TotalQtyOrder + $QtyOrder;

                                    ?>
                                        <tr>
                                            <td><?php echo $no; ?></td>
                                            <td><?php echo $IdBarang; ?></td>
                                            <td><?php echo $NmMsMerek; ?></td>
                                            <td><?php echo $NmBarang; ?></td>
                                            <td><?php echo $NmMsItemSat; ?></td>
                                            <td class='text-right'><?php echo number_format($QtyOrder, 2, ',', '.'); ?></td>
                                            <td class='text-right'><?php echo number_format($HargaSatuan, 2, ',', '.'); ?></td>
                                            <td class='text-right'><?php echo number_format($Subtotal, 2, ',', '.'); ?></td>
                                        </tr>
                                    <?php
                                        $no++;
                                    }

                                    $TotalItemOrder = $TotalDpp + $NilaiPpn + $NilaiPph;
                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="7" class="text-right">
                                            Dpp Full <br>
                                            Dpp Atas PPN<br>
                                            <?php echo $KetPpn; ?> <br>
                                            <?php echo $KetPph; ?> <br>
                                            Total Items Order
                                        </th>
                                        <th class="text-right">
                                            <?php echo number_format($TotalDpp, 2, ',', '.'); ?><br>
                                            <?php echo number_format($DppNilaiLain, 2, ',', '.'); ?><br>
                                            <?php echo number_format($NilaiPpn, 2, ',', '.'); ?><br>
                                            <?php echo number_format($NilaiPph, 2, ',', '.'); ?><br>
                                            <?php echo number_format($TotalItemOrder, 2, ',', '.'); ?>
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>


                            <caption>
                                <quote class="text-warning"><i>Other Costs</i></quote>
                            </caption>
                            <table class="table table-sm table-hover" style="width: 100%;">
                                <tbody>
                                    <?php
                                    $NoCost = 1;
                                    $Gt_Cost_Bersih = 0;
                                    $q3 = mysqli_query($koneksi, "SELECT
                                                                        tr_po_cost_dt.JumlahKotor,
                                                                        ms_general_cost.NmGeneralCost,
                                                                        tr_po_cost_dt.KetCostDt,
                                                                        tr_po_cost_dt.JumlahTax,
                                                                        tr_po_cost_dt.JumlahBersih,
                                                                        tr_po_cost_dt.IdTax AS IdPpnCost,
                                                                        tr_po_cost_dt.IdPph AS IdPphCost,
                                                                        tr_po_cost_dt.JumlahPph
                                                                    FROM
                                                                        tr_po_cost_dt,
                                                                        ms_general_cost
                                                                    WHERE
                                                                        tr_po_cost_dt.IdPoHd = '" . $IdPoHd . "' AND
                                                                        ms_general_cost.IdGeneralCost = tr_po_cost_dt.IdGeneralCost
                                                                ");

                                    while ($data_q3 = mysqli_fetch_array($q3)) {
                                        $NmGeneralCost = $data_q3['NmGeneralCost'];
                                        $KetCostDt = $data_q3['KetCostDt'];
                                        $JumlahTax  = $data_q3['JumlahTax']; //jumlah ppn
                                        $JumlahBersih  = $data_q3['JumlahBersih']; //total berseih
                                        $JumlahKotor  = $data_q3['JumlahKotor']; //dpp

                                        $JumlahPph = $data_q3['JumlahPph']; //pph

                                        $DppCostLain = $JumlahKotor * $KoefDpp;

                                        $Gt_Cost_Bersih = $Gt_Cost_Bersih + $JumlahBersih;

                                        //PPN
                                        $IdPpnCost  = $data_q3['IdPpnCost'];
                                        $qPpn = mysqli_query($koneksi, "SELECT
                                                                            KetTax AS KetPpnCost
                                                                        FROM
                                                                            ms_tax
                                                                        WHERE
                                                                            ms_tax.IdTax = '" . $IdPpnCost . "'
                                                                        ");
                                        $data_qPpn = mysqli_fetch_assoc($qPpn);
                                        $KetPpnCost = $data_qPpn['KetPpnCost'];

                                        $IdPphCost  = $data_q3['IdPphCost'];
                                        $qPph = mysqli_query($koneksi, "SELECT
                                                                            KetTax AS KetPphCost
                                                                        FROM
                                                                            ms_tax
                                                                        WHERE
                                                                            ms_tax.IdTax = '" . $IdPphCost . "'
                                                                        ");

                                        $data_qPph = mysqli_fetch_array($qPph);
                                        $KetPphCost = $data_qPph['KetPphCost'];

                                        //echo 'IdPphCost = ' . $IdPphCost;

                                    ?>
                                        <tr>
                                            <td style="width: 5%;"><?php echo $NoCost; ?></td>
                                            <td style="width: 15%;">
                                                <?php echo $NmGeneralCost; ?><br>
                                                <quote class="text-muted"><i><?php echo $KetCostDt; ?></i></quote>
                                            </td>
                                            <td class="text-right" style="width: 10%;"><?php echo number_format($JumlahKotor, 2, ',', '.'); ?></td>
                                            <td class="text-right" style="width: 10%;"><?php echo number_format($DppCostLain, 2, ',', '.'); ?></td>
                                            <td class="text-right">
                                                <?php echo number_format($JumlahTax, 2, ',', '.'); ?><br>
                                                <?php echo $KetPpnCost; ?>
                                            </td>

                                            <td class="text-right">
                                                <?php echo number_format($JumlahPph, 2, ',', '.');  ?><br>
                                                <?php echo $KetPph; ?>
                                            </td>
                                            <td class="text-right" style="width: 15%;"><?php echo number_format($JumlahBersih, 2, ',', '.');  ?></td>
                                        </tr>
                                    <?php
                                        $NoCost++;
                                    }
                                    ?>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="6" class="text-right">
                                            Total Cost<br><br>
                                            <quote class="text-lg">GRAND TOTAL</quote>
                                        </th>
                                        <th class="text-right">
                                            <?php echo number_format($Gt_Cost_Bersih, 2, ',', '.'); ?><br><br>
                                            <quote class="text-lg"><?php echo number_format($GrandTotalpoHd, 2, ',', '.'); ?></quote>
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                <?php
                } else {
                    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Close -->
<script>
    function ClosePo() {
        $("#PesanError_ClosePo, #BtnReset_ClosePo, #Loading_ClosePo, #Detail_ClosePo_div").hide();
        $("#ModalTitle_ClosePo").html("Close Purchase Order");
        $('#Form_ClosePo').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdPoHd_view = $("#IdPoHd_view").val();
        $("#IdPoHd_ClosePo").val(IdPoHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProject_ClosePo").val(IdProjectDefault_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_ClosePo").val(NmSupplier_view).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdSupplier_ClosePo").val(IdSupplier_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_ClosePo").val(IdTaskHd_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_ClosePo").val(AsalTransaksi_view).attr("readonly", "readonly");

    }
</script>

<script>
    $(function() {
        $('#TablePo').DataTable({
            "paging": false,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": false,
            "autoWidth": true,
            "responsive": true,
        });
    });
</script>