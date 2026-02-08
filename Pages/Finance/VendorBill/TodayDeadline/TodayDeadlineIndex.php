<div class="card card-danger card-outline collapsed-card">
    <div class="card-header">
        <h3 class="card-title text-sm">Today & Overdue ( Base on Payment Schedule )</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-plus fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-sm">
                <table class="table table hover" style="width: 100%;" id="TodayTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Aging (Days)</th>
                            <th>Schedule Date</th>
                            <th>Document No</th>
                            <th>Payee</th>
                            <th class="text-right">Amount</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $NoDuedate = 1;
                        $TglSkrg = date('Y-m-d');
                        //FROM VOUCHER
                        $q2 = mysqli_query($koneksi, "SELECT
                                                            tr_finance_voucher_hd.IdVoucherHd AS NoId,
                                                            tr_finance_voucher_hd.IdVoucherHd AS InvNo,
                                                            tr_finance_voucher_hd.DueDateVoucherHd AS SchDate,
                                                            tr_finance_voucher_hd.TotalVoucherHd AS TotalInv,
                                                            tr_finance_voucher_hd.IdSupplier AS IdPayee,
                                                            tr_finance_voucher_hd.TypeVoucher
                                                        FROM
                                                            tr_finance_voucher_hd
                                                        WHERE
                                                            tr_finance_voucher_hd.StatusVoucherHd = 'a' AND
                                                            tr_finance_voucher_hd.DueDateVoucherHd <= '" . $TglSkrg . "'
                                                    ");

                        while ($data_q2 = mysqli_fetch_assoc($q2)) {
                            $NoId = $data_q2['NoId'];
                            $InvNo = $data_q2['InvNo'];
                            $SchDate = $data_q2['SchDate'];
                            $TotalInv = $data_q2['TotalInv'];
                            $IdPayee  = $data_q2['IdPayee'];

                            $Jarak = strtotime($SchDate) - strtotime($TglSkrg);
                            $SelisihHari = $Jarak / 60 / 60 / 24;

                            $TypeVb = 'FromVou';

                            //echo 'InvNo = ' . $InvNo . '<br>';

                            $TypeVoucher = $data_q2['TypeVoucher'];

                            if ($TypeVoucher == 1) {
                                //external payment
                                $q21 = mysqli_query($koneksi, "SELECT 
                                                            NmSupplier,
                                                            IdSupplier
                                                        FROM
                                                            ms_supplier
                                                        WHERE
                                                            IdSupplier = '" . $IdPayee . "'
                                                    ");

                                $data_q21 = mysqli_fetch_assoc($q21);
                                $NmSupplier = $data_q21['NmSupplier'];
                            } else if ($TypeVoucher == 2) {
                                //internal paymant
                                $Pecah = explode(",", $IdPayee);
                                $IdSumber = $Pecah[0];
                                $IdSumberDetail = $Pecah[1];

                                if ($IdSumber == 'cash') {
                                    $q21 = mysqli_query($koneksi, "SELECT
                                                            NmMsKas AS NmPayee
                                                        FROM
                                                            ms_kas
                                                        WHERE
                                                            IdMsKas = '" . $IdSumberDetail . "'
                                                        ");
                                } else {
                                    $q21 = mysqli_query($koneksi, "SELECT
                                                            NmMsBank AS NmPayee
                                                        FROM
                                                            ms_bank
                                                        WHERE
                                                            IdMsBank = '" . $IdSumberDetail . "'
                                                        ");
                                }

                                $data_q21 = mysqli_fetch_assoc($q21);
                                $NmPayee = $data_q21['NmPayee'];

                                $NmSupplier = $NmPayee;
                            }

                            $a1 = ('detail_1=' . $InvNo . '&detail_2=' . $TypeVoucher);

                        ?>
                            <tr>
                                <td><?php echo $NoDuedate; ?></td>
                                <td><?php echo $SelisihHari; ?></td>
                                <td><?php echo datetoindo($SchDate); ?></td>
                                <td><?php echo strtoupper($InvNo); ?></td>
                                <td><?php echo $NmSupplier; ?></td>
                                <td class="text-right"><?php echo number_format($TotalInv, 0, ',', '.'); ?></td>
                                <td class="text-right row">
                                    <a data-toggle="modal" data-target="#Form_DelPay" onclick="DelPay(<?php echo $NoDuedate; ?>);" class="btn bg-danger btn-xs col-sm-4">Del</a>
                                    <a class='btn btn-secondary btn-xs col-sm' href="Pages/Finance/Report/PrintVoucherDraft.php?<?php echo $a1; ?>" target="_new">Draft</a>
                                    <a data-toggle="modal" data-target="#Form_AddPay" onclick="AddPay(<?php echo $NoDuedate; ?>);" class="btn bg-purple btn-xs col-sm-4">Pay</a>
                                </td>
                            </tr>




                            <!-- for func -->
                            <input type="text" value="<?php echo $TypeVb; ?>" id="TypeVb_view-<?php echo $NoDuedate; ?>" hidden readonly>
                            <input type="text" value="<?php echo $NoId; ?>" id="NoId_view-<?php echo $NoDuedate; ?>" hidden readonly>
                            <input type="text" value="<?php echo $IdPayee; ?>" id="IdPayee_view-<?php echo $NoDuedate; ?>" hidden readonly>
                            <input type="text" value="<?php echo $NmSupplier; ?>" id="NmSupplier_view-<?php echo $NoDuedate; ?>" hidden readonly>
                            <input type="text" value="<?php echo $InvNo; ?>" id="InvNo_view-<?php echo $NoDuedate; ?>" hidden readonly>
                            <input type="text" value="<?php echo number_format($TotalInv, 0, ',', '.');  ?>" id="TotalInv_view-<?php echo $NoDuedate; ?>" hidden readonly>
                            <input type="text" value="<?php echo $SchDate; ?>" id="SchDate_view-<?php echo $NoDuedate; ?>" hidden readonly>
                            <input type="number" value="<?php echo $TypeVoucher; ?>" id="TypeVoucher_view-<?php echo $NoDuedate; ?>" hidden readonly>



                        <?php
                            $NoDuedate++;
                        }
                        ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>

<!-- pay now -->
<script>
    function AddPay(id) {
        $("#PesanError_AddPay, #BtnReset_AddPay, #Loading_AddPay, #CashBankDetail_Div").hide();
        $("#ModalTitle_AddPay").html("Add Payment");
        $('#Form_AddPay').modal({
            backdrop: 'static',
            keyboard: false
        });

        var TypeVb_view = $("#TypeVb_view-" + id).val();
        $("#TypeVb_FormAddPay").val(TypeVb_view).attr("readonly", "readonly");

        var NoId_view = $("#NoId_view-" + id).val();
        $("#NoId_FormAddPay").val(NoId_view).attr("readonly", "readonly");

        var IdPayee_view = $("#IdPayee_view-" + id).val();
        $("#IdPayee_FormAddPay").val(IdPayee_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view-" + id).val();
        $("#NmSupplier_FormAddPay").val(NmSupplier_view).attr("readonly", "readonly");

        var InvNo_view = $("#InvNo_view-" + id).val();
        $("#InvNo_FormAddPay").val(InvNo_view).attr("readonly", "readonly");

        var TotalInv_view = $("#TotalInv_view-" + id).val();
        $("#TotalInv_FormAddPay").val(TotalInv_view).attr("readonly", "readonly");

        var SchDate_view = $("#SchDate_view-" + id).val();
        $("#SchDate_FormAddPay").val(SchDate_view).attr("readonly", "readonly");

        var TypeVoucher_view = $("#TypeVoucher_view-" + id).val();
        $("#TypeVoucher_FormAddPay").val(TypeVoucher_view).attr("readonly", "readonly");



    }
</script>

<!-- table properties -->
<script>
    $(function() {
        $('#TodayTable').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
            "order": [
                [2, "asc"],
            ],
        });
    });
</script>


<!-- Delete pay -->
<script>
    function DelPay(id) {
        $("#PesanError_DelPay, #BtnReset_DelPay, #Loading_DelPay").hide();
        $("#ModalTitle_DelPay").html("Delete Voucher");
        $('#Form_DelPay').modal({
            backdrop: 'static',
            keyboard: false
        });

        var InvNo_view = $("#InvNo_view-" + id).val(); //==> voucher no
        $("#InvNo_FormDelPay").val(InvNo_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view-" + id).val();
        $("#NmSupplier_FormDelPay").val(NmSupplier_view).attr("readonly", "readonly");
    }
</script>