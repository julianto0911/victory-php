<div class="card card-info card-outline collapsed-card">
    <div class="card-header">
        <h3 class="card-title text-sm">Vendor Bills List</h3>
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
        <table class="table table-sm table-hover" style="width: 100%;" id="TableVbAtas">
            <thead>
                <tr class="">
                    <th class="">No</th>
                    <th class="text-center">Aging</th>
                    <th class="">Schedule</th>
                    <th class="">Payee</th>
                    <th class="">Reference No</th>
                    <th class="co">Inv Date</th>
                    <th class="">Inv DueDate</th>
                    <th class="text-right">Amount</th>
                    <th class="text-center">Status</th>
                    <th class="text-center col-1">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php

                $TglSekarang = date('Y-m-d');
                $NoUrutInv = 1;

                // -------- FROM TAGIHAN
                $q2 = mysqli_query($koneksi, "SELECT
                                                    tr_finance_invtagihan.InvNo,
                                                    tr_finance_invtagihan.InvDate,
                                                    tr_finance_invtagihan.InvDueDate,
                                                    tr_finance_invtagihan.PaySchDate,
                                                    tr_finance_invtagihan.TotalInv,
                                                    tr_finance_invtagihan.StatusFinInvTag,
                                                    tr_finance_invtagihan.IdTaskHd,
                                                    tr_finance_invtagihan.IdSupplier,
                                                    tr_finance_invtagihan.IdFinInvTag,
                                                    tr_finance_invtagihan.IdTransaksi
                                                FROM
                                                    tr_finance_invtagihan
                                                WHERE
                                                    tr_finance_invtagihan.StatusFinInvTag in('b','c')
                                                ORDER BY
                                                    tr_finance_invtagihan.PaySchDate asc
                                                ");

                while ($data_q2 = mysqli_fetch_assoc($q2)) {
                    $InvNo = $data_q2['InvNo'];
                    $InvDate = $data_q2['InvDate'];
                    $InvDueDate = $data_q2['InvDueDate'];
                    $PaySchDate = $data_q2['PaySchDate'];
                    $TotalInv = $data_q2['TotalInv'];
                    $StatusFinInvTag = $data_q2['StatusFinInvTag'];
                    $IdTaskHd = $data_q2['IdTaskHd'];
                    $IdFinInvTag  = $data_q2['IdFinInvTag'];
                    $IdSupplier_Dba  = $data_q2['IdSupplier'];
                    $IdTransaksi  = $data_q2['IdTransaksi'];

                    //echo 'IdSupplier = ' . $IdSupplier . '<br>';
                    //echo 'InvNo = ' . $InvNo . '<br>';

                    if ($StatusFinInvTag == 'b') {
                        $StatusFinInvTagKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                    } else if ($StatusFinInvTag == 'c') {
                        $StatusFinInvTagKata = '<i class="fa-solid fa-lock text-warning"></i>  On Voucher';
                    }

                    $Jarak = strtotime($PaySchDate) - strtotime($TglSekarang);
                    $SelisihHari = $Jarak / 60 / 60 / 24;
                    
                    if(preg_match("/,/", $IdSupplier_Dba)) {
                        $KasBankKriteia = 'Kas';
                    }
                    else {
                        $KasBankKriteia = 'Other';
                    }
                    
                    //echo '$InvNo = '.$InvNo.'<br>';
                    //echo '$KasBankKriteia = '.$KasBankKriteia.'<br>';

                    if ($KasBankKriteia == 'Kas') {
                        //prelim
                        $Pecah = explode(",", $IdSupplier_Dba);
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
                    } else {
                        $q21 = mysqli_query($koneksi, "SELECT 
                                                            NmSupplier,
                                                            IdSupplier
                                                        FROM
                                                            ms_supplier
                                                        WHERE
                                                            IdSupplier = '" . $IdSupplier_Dba . "'
                                                    ");
                        $data_q21 = mysqli_fetch_assoc($q21);
                        $IdSupplier = $data_q21['IdSupplier'];
                        $NmSupplier = $data_q21['NmSupplier'];
                    }













                ?>
                    <tr>
                        <td><?php echo $NoUrutInv; ?></td>
                        <td class="text-center"><?php echo $SelisihHari; ?></td>
                        <td><?php echo datetoindo($PaySchDate); ?></td>
                        <td><?php echo $NmSupplier; ?></td>
                        <td>
                            <?php
                            if ($InvNo == "PPO") {
                                echo $IdTransaksi;
                            } else {
                                echo $InvNo;
                            }
                            ?>
                        </td>
                        <td><?php echo datetoindo($InvDate); ?></td>
                        <td><?php echo datetoindo($InvDueDate); ?></td>
                        <td class="text-right"><?php echo number_format($TotalInv, 0, ',', '.'); ?></td>
                        <td class="text-center"><?php echo $StatusFinInvTagKata; ?></td>
                        <td class="text-center">
                            <?php
                            if ($SelisihHari > 0 and $StatusFinInvTag == 'b') {
                            ?>
                                <a data-toggle="modal" data-target="#Form_EditVbList" onclick="EditVbList(<?php echo $NoUrutInv; ?>);" class="btn btn-warning btn-xs col-sm">Edit</a>
                            <?php
                            }
                            ?>
                        </td>
                    </tr>
                    <input type="number" value="<?php echo $IdFinInvTag; ?>" id="IdFinInvTag_view-<?php echo $NoUrutInv; ?>" readonly hidden>
                    <input type="text" value="<?php echo $InvNo; ?>" id="InvNo_view-<?php echo $NoUrutInv; ?>" readonly hidden>
                    <input type="text" value="<?php echo DatePendek($InvDate); ?>" id="InvDate_view-<?php echo $NoUrutInv; ?>" readonly hidden>
                    <input type="text" value="<?php echo DatePendek($InvDueDate); ?>" id="InvDueDate_view-<?php echo $NoUrutInv; ?>" readonly hidden>
                    <input type="text" value="<?php echo DatePendek($PaySchDate); ?>" id="PaySchDate_view-<?php echo $NoUrutInv; ?>" readonly hidden>
                    <input type="text" value="<?php echo number_format($TotalInv, 0, ',', '.'); ?>" id="TotalInv_view-<?php echo $NoUrutInv; ?>" readonly hidden>
                    <input type="text" value="<?php echo $NmSupplier; ?>" id="NmSupplier_view-<?php echo $NoUrutInv; ?>" readonly hidden>
                <?php
                    $NoUrutInv++;
                }












                ?>
            </tbody>
        </table>
    </div>
</div>


<!-- table properties -->
<script>
    $(function() {
        $('#TableVbAtas').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": true,
            "responsive": true,
        });
    });
</script>

<!-- edit vendorbill list -->
<script>
    function EditVbList(id) {
        $("#PesanError_EditVbList, #BtnReset_EditVbList, #Loading_EditVbList").hide();
        $("#ModalTitle_EditVbList").html("Edit data");
        $('#Form_EditVbList').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdFinInvTag_view = $("#IdFinInvTag_view-" + id).val();
        $("#IdFinInvTag_FormEditVbList").val(IdFinInvTag_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view-" + id).val();
        $("#NmSupplier_FormEditVbList").val(NmSupplier_view).attr("readonly", "readonly");

        var InvNo_view = $("#InvNo_view-" + id).val();
        $("#InvNo_FormEditVbList").val(InvNo_view);

        var InvDate_view = $("#InvDate_view-" + id).val();
        $("#InvDate_FormEditVbList").val(InvDate_view);

        var InvDueDate_view = $("#InvDueDate_view-" + id).val();
        $("#InvDueDate_FormEditVbList").val(InvDueDate_view);

        var PaySchDate_view = $("#PaySchDate_view-" + id).val();
        $("#PaySchDate_FormEditVbList").val(PaySchDate_view);

        var TotalInv_view = $("#TotalInv_view-" + id).val();
        $("#TotalInv_FormEditVbList").val(TotalInv_view).attr("readonly", "readonly");

    }
</script>