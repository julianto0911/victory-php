<div class="row">
    <div class="col-sm">
        <div class="card card-primary">
            <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
                <h3 class="card-title text-sm mb-0">PO Return</h3>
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
                if (!in_array('110_y', $ValidasiAccess)) {
                    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
                } else {
                ?>
                    <!-- detail retur -->
                    <div class="row">
                        <div class="col-sm">
                            <?php
                            $r1 = mysqli_query($koneksi, "SELECT
                                                    tr_po_retur_hd.IdPoReturHd,
                                                    tr_po_retur_hd.TglPoReturHd,
                                                    tr_po_retur_hd.KetPoReturHd,
                                                    tr_po_retur_hd.DppReturHd,
                                                    tr_po_retur_hd.PpnReturHd,
                                                    tr_po_retur_hd.PphReturHd,
                                                    tr_po_retur_hd.GrandTotalRetur,
                                                    tr_po_retur_hd.StatusPoReturHd
                                                FROM
                                                    tr_po_retur_hd
                                                WHERE
                                                    tr_po_retur_hd.IdPoHd = '" . $IdPoHd . "' AND
                                                    tr_po_retur_hd.StatusPoReturHd in ('c','d')
                                            ");
                            while ($data_r1 = mysqli_fetch_assoc($r1)) {
                                $IdPoReturHd  = $data_r1['IdPoReturHd'];
                                $TglPoReturHd  = $data_r1['TglPoReturHd'];
                                $KetPoReturHd  = $data_r1['KetPoReturHd'];

                                $DppReturHd = $data_r1['DppReturHd'];
                                $PpnReturHd = $data_r1['PpnReturHd'];
                                $PphReturHd = $data_r1['PphReturHd'];
                                $GrandTotalRetur = $data_r1['GrandTotalRetur'];

                                $StatusPoReturHd = $data_r1['StatusPoReturHd'];


                            ?>
                                <div class="row">
                                    <div class="col-sm">
                                        <?php
                                        if ($StatusPoReturHd == 'c') {
                                            echo '<i class="fa-solid fa-lock-open"></i> &nbsp; <span class="badge badge-success text-sm">' . $IdPoReturHd . '</span>';
                                        } else {
                                            echo '<i class="fa-solid fa-lock"></i> &nbsp; <span class="badge badge-danger text-sm">' . $IdPoReturHd . '</span>';
                                        }
                                        ?>
                                    </div>
                                    <div class="col-sm">
                                        <?php echo datetoindo($TglPoReturHd); ?>
                                    </div>
                                    <div class="col-sm">
                                        <?php echo $KetPoReturHd; ?>
                                    </div>
                                    <div class="col-sm-1 text-right">
                                        <a href="media?page=J202&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=4&detail_3=' . $IdPoReturHd); ?>">View</a>
                                    </div>
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col-sm">
                                        <table class="table table-sm table-hover" style="width: 100%;">

                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Item Code</th>
                                                    <th>Brand</th>
                                                    <th>Item Name</th>
                                                    <th class="text-right">Qty</th>
                                                    <th class="text-right">Unit Price</th>
                                                    <th class="text-right">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                //MENGAMBIL DETAIL po retur
                                                $No = 1;
                                                $Gt_Dpp = 0;
                                                $q40 = mysqli_query($koneksi, "SELECT
                                                                        tr_po_retur_dt.IdBarang,
                                                                        ms_inventory_barang.NmBarang,
                                                                        ms_inventory_merek.NmMsMerek,
                                                                        tr_po_retur_dt.QtyRetur,
                                                                        tr_po_retur_dt.DppSatuan,
                                                                        tr_po_retur_dt.IdPoReturDt
                                                                    FROM
                                                                        tr_po_retur_dt,
                                                                        ms_inventory_barang,
                                                                        ms_inventory_merek
                                                                    WHERE
                                                                        tr_po_retur_dt.IdPoReturHd = '" . $IdPoReturHd . "' AND
                                                                        tr_po_retur_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                        ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                                                    ORDER BY
                                                                        tr_po_retur_dt.IdPoReturDt

                                ");
                                                while ($data_q40 = mysqli_fetch_assoc($q40)) {
                                                    $IdPoReturDt = $data_q40['IdPoReturDt'];
                                                    $IdBarang = $data_q40['IdBarang'];
                                                    $NmBarang = $data_q40['NmBarang'];
                                                    $NmMsMerek = $data_q40['NmMsMerek'];

                                                    $QtyRetur = $data_q40['QtyRetur'];
                                                    $DppSatuan = $data_q40['DppSatuan'];
                                                    $Subtotal = $QtyRetur * $DppSatuan;


                                                ?>
                                                    <tr>
                                                        <td><?php echo $No; ?></td>
                                                        <td><?php echo $IdBarang; ?></td>
                                                        <td><?php echo $NmMsMerek; ?></td>
                                                        <td><?php echo $NmBarang; ?></td>
                                                        <td class="text-right"><?php echo number_format($QtyRetur, 2, ',', '.'); ?></td>
                                                        <td class="text-right"><?php echo number_format($DppSatuan, 2, ',', '.'); ?></td>
                                                        <td class="text-right"><?php echo number_format($Subtotal, 2, ',', '.'); ?></td>
                                                    </tr>
                                                <?php
                                                    $No++;
                                                }
                                                ?>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="5" class="text-right">
                                                        Subtotal<br>
                                                        <?php echo $KetPpn; ?><br>
                                                        <?php echo $KetPph; ?><br>
                                                        Total Retur
                                                    </th>
                                                    <th class="text-right" colspan="2">
                                                        <?php echo number_format($DppReturHd, 2, ',', '.'); ?><br>
                                                        <?php echo number_format($PpnReturHd, 2, ',', '.'); ?><br>
                                                        <?php echo number_format($PphReturHd, 2, ',', '.'); ?><br>
                                                        <?php echo number_format($GrandTotalRetur, 2, ',', '.'); ?>
                                                    </th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>

                    <!-- matching retur -->
                    <div class="row">
                        <div class="col-sm">
                            <?php
                            if (in_array('110_y', $ValidasiInput) && $StatusPoHd != 'y') {
                                echo '<a data-toggle="modal" data-target="#Form_AddRtrMatch" onclick="AddRtrMatch();" class="btn btn-warning btn-xs">Return Matching</a>';
                            } else {
                                echo '<a class="btn btn-warning btn-xs disabled">Return Matching</a>';
                            }
                            ?>
                        </div>
                    </div>

                    <br>

                    <div class="row">
                        <?php

                        $q5 = mysqli_query($koneksi, "SELECT
                                                            IdPoReturHd AS IdPoReturHd_Pay,
                                                            TglReturPaymant AS TglReturPaymant_Pay,
                                                            InvReturNo AS InvReturNo_Pay,
                                                            TotalDpp AS TotalDpp_Pay,
                                                            TotalPpn AS TotalPpn_Pay,
                                                            TotalPph AS TotalPph_Pay,
                                                            TotalRetur AS TotalRetur_Pay,
                                                            StatusMatReturPayment AS StatusMatReturPayment_Pay,
                                                            IdMatReturPayment  AS IdMatReturPayment_Pay,
                                                            InvReturDate AS InvReturDate_Pay
                                                        FROM
                                                            tr_materialretur_payment
                                                        WHERE
                                                            IdPoHd = '$IdPoHd' 
                                                    ");
                        $ada_q5 = mysqli_num_rows($q5);

                        if ($ada_q5 == 0) {
                            echo '<div class="col-sm">';
                            echo '<i class="fa-solid fa-circle-info"></i> No Data recorded';
                            echo '</div>';
                        } else {
                        ?>
                            <div class="col-sm">
                                <table class="table table-sm table-hover" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Document No</th>
                                            <th>Retur Date</th>
                                            <th>Inv No</th>
                                            <th class='text-right'>Dpp</th>
                                            <th class='text-right'>Ppn</th>
                                            <th class='text-right'>Pph</th>
                                            <th class='text-right'>Total</th>
                                            <th class='text-right'>Status</th>
                                            <th class='text-right'></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $NoRtrPay = 1;
                                        while ($data_q5 = mysqli_fetch_assoc($q5)) {
                                            $IdMatReturPayment_Pay = $data_q5['IdMatReturPayment_Pay'];
                                            $IdPoReturHd_Pay = $data_q5['IdPoReturHd_Pay'];
                                            $TglReturPaymant_Pay = $data_q5['TglReturPaymant_Pay'];
                                            $InvReturNo_Pay = $data_q5['InvReturNo_Pay'];
                                            $TotalDpp_Pay = $data_q5['TotalDpp_Pay'];
                                            $TotalPpn_Pay = $data_q5['TotalPpn_Pay'];
                                            $TotalPph_Pay = $data_q5['TotalPph_Pay'];
                                            $TotalRetur_Pay = $data_q5['TotalRetur_Pay'];
                                            $StatusMatReturPayment_Pay = $data_q5['StatusMatReturPayment_Pay'];
                                            $InvReturDate_Pay = $data_q5['InvReturDate_Pay'];

                                            if ($StatusMatReturPayment_Pay == 'a') {
                                                $StatusMatReturPayment_PayKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                                            } else if ($StatusMatReturPayment_Pay == 'c') {
                                                $StatusMatReturPayment_PayKata = '<i class="fa-solid fa-lock text-purple"></i>  Waiting for inflow';
                                            } else if ($StatusMatReturPayment_Pay == 'd') {
                                                $StatusMatReturPayment_PayKata = '<i class="fa-solid fa-lock text-danger"></i>   Completed';
                                            }


                                        ?>
                                            <tr>
                                                <td><?php echo $NoRtrPay; ?></td>
                                                <td><?php echo $IdPoReturHd_Pay; ?></td>
                                                <td>
                                                    Input Date : <?php echo DateToIndo($TglReturPaymant_Pay); ?><br>
                                                    Return Date : <?php echo datetoindo($InvReturDate_Pay); ?>

                                                </td>
                                                <td><?php echo $InvReturNo_Pay; ?></td>
                                                <td class='text-right'><?php echo number_format($TotalDpp_Pay, 2, ',', '.'); ?></td>
                                                <td class='text-right'><?php echo number_format($TotalPpn_Pay, 2, ',', '.'); ?></td>
                                                <td class='text-right'><?php echo number_format($TotalPph_Pay, 2, ',', '.'); ?></td>
                                                <td class='text-right'><?php echo number_format($TotalRetur_Pay, 2, ',', '.'); ?></td>
                                                <td class='text-right'><?php echo $StatusMatReturPayment_PayKata; ?></td>
                                                <td class='text-right'>
                                                    <?php
                                                    if ($StatusMatReturPayment_Pay == 'a') {
                                                    ?>
                                                        <a data-toggle="modal" data-target="#Form_DelMatchRtr" onclick="DelMatchRtr(<?php echo $NoRtrPay; ?>);" class="btn btn-danger btn-xs">Del</a>
                                                        <a data-toggle="modal" data-target="#Form_PostMatchRtr" onclick="PostMatchRtr(<?php echo $NoRtrPay; ?>);" class="btn btn-success btn-xs">Approve</a>
                                                    <?php
                                                    }
                                                    ?>
                                                </td>
                                            </tr>

                                            <input type="number" id="IdMatReturPayment_view-<?php echo $NoRtrPay; ?>" value="<?php echo $IdMatReturPayment_Pay; ?>" hidden readonly>
                                            <input type="text" id="IdPoReturHd_view-<?php echo $NoRtrPay; ?>" value="<?php echo $IdPoReturHd_Pay; ?>" hidden readonly>
                                            <input type="text" id="InvReturNo_view-<?php echo $NoRtrPay; ?>" value="<?php echo $InvReturNo_Pay; ?>" hidden readonly>

                                        <?php
                                            $NoRtrPay++;
                                        }
                                        ?>
                                    </tbody>
                                </table>

                            </div>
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
</div>


<!-- DelMatchRtr -->
<script>
    function DelMatchRtr(id) {
        $("#PesanError_DelMatchRtr, #BtnReset_DelMatchRtr, #Loading_DelMatchRtr").hide();
        $("#ModalTitle_DelMatchRtr").html("Delete Return Matching");
        $('#Form_DelMatchRtr').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_Form").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdPoHd_view = $("#IdPoHd_view").val();
        $("#IdPoHd_Form").val(IdPoHd_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_Form").val(AsalTransaksi_view).attr("readonly", "readonly");


        //content
        var IdMatReturPayment_view = $("#IdMatReturPayment_view-" + id).val();
        $("#IdMatReturPayment_Form").val(IdMatReturPayment_view).attr("readonly", "readonly");

        var IdPoReturHd_view = $("#IdPoReturHd_view-" + id).val();
        $("#IdPoReturHd_Form").val(IdPoReturHd_view).attr("readonly", "readonly");

        var InvReturNo_view = $("#InvReturNo_view-" + id).val();
        $("#InvReturNo_Form").val(InvReturNo_view).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdSupplier_Form").val(IdSupplier_view).attr("readonly", "readonly");









    }
</script>

<!-- PostMatchRtr -->
<script>
    function PostMatchRtr(id) {
        $("#PesanError_PostMatchRtr, #BtnReset_PostMatchRtr, #Loading_PostMatchRtr").hide();
        $("#ModalTitle_PostMatchRtr").html("Posting Return Matching");
        $('#Form_PostMatchRtr').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormPost").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdPoHd_view = $("#IdPoHd_view").val();
        $("#IdPoHd_FormPost").val(IdPoHd_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormPost").val(AsalTransaksi_view).attr("readonly", "readonly");


        //content
        var IdMatReturPayment_view = $("#IdMatReturPayment_view-" + id).val();
        $("#IdMatReturPayment_FormPost").val(IdMatReturPayment_view).attr("readonly", "readonly");

        var IdPoReturHd_view = $("#IdPoReturHd_view-" + id).val();
        $("#IdPoReturHd_FormPost").val(IdPoReturHd_view).attr("readonly", "readonly");

        var InvReturNo_view = $("#InvReturNo_view-" + id).val();
        $("#InvReturNo_FormPost").val(InvReturNo_view).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdSupplier_FormPost").val(IdSupplier_view).attr("readonly", "readonly");


    }
</script>