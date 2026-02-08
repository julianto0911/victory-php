<div class="card card-primary">
    <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
        <h3 class="card-title text-sm mb-0">Finance</h3>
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
        if (in_array('71_y', $ValidasiAccess)) {
        ?>
            <div class="row">
                <div class="col-sm">
                    <?php
                    if ($AsalTransaksi == 'Finance') {
                        if ($StatusSpkAlatbeliHd != 'z') {
                            if (in_array('71_y', $ValidasiInput)) {
                                echo '<a data-toggle="modal" data-target="#Form_AddPay" onclick="AddPay();" class="btn btn-warning btn-xs" title="Add New Payment Matching"><i class="fa-solid fa-plus"></i> NEW</a>';
                            }
                        }
                    }
                    ?>
                </div>
            </div>

            <br>

            <?php
            $q6 = mysqli_query($koneksi, "SELECT
                                                tr_sewaalat_payment.IdTaskHd As IdTaskHd_Finance,
                                                tr_sewaalat_payment.TglSewaPay AS Tgl_Finane,
                                                ms_user.UserName AS UserName_Finance,
                                                tr_sewaalat_payment.StatusSewaPay AS StatusPay_Finance,
                                                tr_sewaalat_payment.IdSewaPayment   AS IdPayment_Finance,
                                                tr_sewaalat_payment.TotalTagihan AS TotalTagihan_Finance,
                                                tr_sewaalat_payment.TipePembayaran,
                                                tr_sewaalat_payment.DppTagihan AS DppTagihan_Finance,
                                                tr_sewaalat_payment.PpnTagihan AS PpnTagihan_Finance,
                                                tr_sewaalat_payment.PphTagihan AS PphTagihan_Finance,
                                                tr_sewaalat_payment.FixCost AS FixCost_Finance,
                                                tr_sewaalat_payment.Misc  AS Misc_Finance
                                            FROM
                                                tr_sewaalat_payment,
                                                ms_user
                                            WHERE
                                                tr_sewaalat_payment.IdSpkSewaHd = '" . $IdSpkAlatbeliHd . "' AND
                                                tr_sewaalat_payment.InputBy = ms_user.UserId 
                                            ORDER BY
                                                tr_sewaalat_payment.IdSewaPayment
                                        ");
            $ada_q3 = mysqli_num_rows($q6);

            if ($ada_q3 <= 0) {
                echo '<i class="fa-solid fa-circle-info"></i> Belum ada record pembayaran untuk PO Alat ini';
            } else {
            ?>
                <div class="row">
                    <div class="col-sm">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pay Id</th>
                                    <th>Task Id</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Document</th>
                                    <th class="text-right">Amount</th>
                                    <th class="text-right">Progress</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $NoFinance = 1;
                                $Gt_ResumePayment = 0;
                                $Gt_Cn = 0;
                                $Gt_all = 0;
                                $Gt_AdaYangDp = 0;
                                $Gt_StatusPaid = 0;

                                while ($data_q6 = mysqli_fetch_array($q6)) {
                                    $IdTaskHd_Finance = $data_q6['IdTaskHd_Finance'];
                                    $Tgl_Finane = $data_q6['Tgl_Finane'];
                                    $UserName_Finance  = $data_q6['UserName_Finance'];

                                    $Misc_Finance = $data_q6['Misc_Finance'];

                                    $TipePembayaran = $data_q6['TipePembayaran'];
                                    if ($TipePembayaran == 1) {
                                        $TipePembayaran_kata = 'Down Payment';
                                    } else if ($TipePembayaran == 2) {
                                        $TipePembayaran_kata = 'Single Payment';
                                    } else if ($TipePembayaran == 3) {
                                        $TipePembayaran_kata = 'Cicilan / Termin';
                                    } else if ($TipePembayaran == 100) {
                                        $TipePembayaran_kata = 'Invoice Matching';
                                    } else if ($TipePembayaran == 5) {
                                        $TipePembayaran_kata = 'Vendor Refund';
                                    }


                                    $StatusPay_Finance = $data_q6['StatusPay_Finance'];
                                    if ($StatusPay_Finance == 'a') {
                                        if ($TipePembayaran == 100) {
                                            $StatusGeneralKata = '<i class="fa-solid fa-lock-open text-success"></i> Open <br>From Pay ID : ' . $IdPayment_Finance;
                                        } else {
                                            $StatusGeneralKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                                        }
                                    } else if ($StatusPay_Finance == 'b') {
                                        $StatusGeneralKata = '<i class="fa-solid fa-lock-open text-warning"></i> Wait for Approval';
                                    } else if ($StatusPay_Finance == 'c') {
                                        $StatusGeneralKata = '<i class="fa-solid fa-lock-open text-purple"></i> Wait for payment';
                                    } else if ($StatusPay_Finance == 'd') {
                                        if ($TipePembayaran == 100) {
                                            $StatusGeneralKata = '<i class="fa-solid fa-lock text-danger"></i> Matching Completed <br>From Pay ID : ' . $IdPayment_Finance;
                                        } else {
                                            $StatusGeneralKata = '<i class="fa-solid fa-lock text-danger"></i> Paid';
                                        }
                                    } else if ($StatusPay_Finance == 'v') {
                                        $StatusGeneralKata = '<i class="fa-solid fa-ban text-danger"></i> Void';
                                    }

                                    $IdPayment_Finance  = $data_q6['IdPayment_Finance'];

                                    if ($TipePembayaran != '5') {
                                        $DppTagihan_Finance = $data_q6['DppTagihan_Finance'];
                                        $PpnTagihan_Finance = $data_q6['PpnTagihan_Finance'];
                                        $PphTagihan_Finance = $data_q6['PphTagihan_Finance'];
                                        $FixCost_Finance = $data_q6['FixCost_Finance'];
                                        $TotalTagihan_Finance = $data_q6['TotalTagihan_Finance'];
                                    } else {
                                        $DppTagihan_Finance = 0 - $data_q6['DppTagihan_Finance'];
                                        $PpnTagihan_Finance = 0 - $data_q6['PpnTagihan_Finance'];
                                        $PphTagihan_Finance = 0 - $data_q6['PphTagihan_Finance'];
                                        $TotalTagihan_Finance = 0 - $data_q6['TotalTagihan_Finance'];
                                    }

                                    if ($StatusPay_Finance != 'v') {
                                        $PersenProgress_Finance = ($TotalTagihan_Finance / $TotalSpkAlat) * 100;
                                    } else {
                                        $PersenProgress_Finance = 0;
                                    }

                                    $Gt_all = $Gt_all + $TotalTagihan_Finance;

                                    //untuk elimitate void and matching
                                    if ($TipePembayaran == 100) {
                                        $TotalTagihan_FinancePakai = 0;
                                    } else {
                                        if ($StatusPay_Finance == 'v') {
                                            $TotalTagihan_FinancePakai = 0;
                                        } else {
                                            $TotalTagihan_FinancePakai = $TotalTagihan_Finance;
                                        }
                                    }


                                    $Gt_ResumePayment = $Gt_ResumePayment + $TotalTagihan_FinancePakai;

                                    $Gt_ProgresPayment = ($Gt_ResumePayment / $TotalSpkAlat) * 100;

                                    $q4 = mysqli_query($koneksi, "SELECT
                                                                        InvNo,
                                                                        InvDate,
                                                                        InvDueDate
                                                                    from
                                                                        tr_finance_invtagihan
                                                                    where
                                                                        IdTransaksi = '$IdSpkAlatbeliHd' AND
                                                                        IdTaskHd = '$IdTaskHd_Finance' 
                                                                ");

                                    $data_q4 = mysqli_fetch_assoc($q4);
                                    $InvNo = $data_q4['InvNo'];
                                    $InvDate = $data_q4['InvDate'];
                                    $InvDueDate = $data_q4['InvDueDate'];

                                    //echo 'IdSpkAlatbeliHd = ' . $IdSpkAlatbeliHd . '<br>';
                                    //echo 'InvNo = ' . $InvNo . '<br>';
                                    //echo 'InvDate = ' . $InvDate . '<br>';

                                    //untuk matching
                                    if ($TipePembayaran == 1) {
                                        $Gt_AdaYangDp++;
                                    }
                                    if ($StatusPay_Finance == 'd') {
                                        $Gt_StatusPaid++;
                                    }

                                    //new
                                ?>
                                    <tr>
                                        <td class=""><?php echo $NoFinance; ?></td>
                                        <td class=""><?php echo $IdPayment_Finance; ?></td>
                                        <td class="">
                                            <?php 
                                                if($TipePembayaran == 100){
                                                    echo '-';
                                                }
                                                else {
                                                    echo $IdTaskHd_Finance;
                                                }
                                            
                                             ?>
                                        </td>
                                        <td class=""><?php echo $TipePembayaran_kata; ?></td>
                                        <td>
                                            <?php
                                            if ($TipePembayaran == 100) {
                                                echo 'Matched date : ' . datetoindo($Tgl_Finane);
                                            } else {
                                                echo 'Input : ' . datetoindo($Tgl_Finane) . '<br>';

                                                if ($TipePembayaran != 5) {
                                                    echo 'Invoice : ' . datetoindo($InvDate) . '<br>';
                                                    echo 'Due : ' . datetoindo($InvDueDate) . '<br>';
                                                }
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            if ($TipePembayaran == 100) {
                                                $q000 = mysqli_query($koneksi, "SELECT 
                                                                                        tr_finance_invtagihan.InvDate AS InvDate_100,
                                                                                        tr_finance_invtagihan.InvNo AS InvNo_100,
                                                                                        tr_finance_invtagihan.PaySchDate AS PaidDate_100
                                                                                    FROM
                                                                                        tr_finance_invtagihan
                                                                                    WHERE
                                                                                        tr_finance_invtagihan.IdTransaksi = '" . $IdSpkAlatbeliHd . "' AND
                                                                                        tr_finance_invtagihan.TotalInv = '" . $TotalTagihan_Finance . "' AND
                                                                                        tr_finance_invtagihan.IdSupplier = '" . $IdSupplier . "' AND
                                                                                        tr_finance_invtagihan.IdProject = '" . $IdProjectDefault . "' AND
                                                                                        tr_finance_invtagihan.IdTaskHd = '" . $IdTaskHd_Finance . "' AND
                                                                                        tr_finance_invtagihan.StatusFinInvTag = 'y' 
                                                                                ");

                                                $data_q000 = mysqli_fetch_assoc($q000);
                                                $InvDate_100 = $data_q000['InvDate_100'];
                                                $InvNo = $data_q000['InvNo_100'];
                                                $PaidDate_100 = $data_q000['PaidDate_100'];


                                                echo 'Inv No : ' . $InvNo . '<br>';
                                                echo 'Invoice Date : ' . datetoindo($InvDate_100) . '<br>';
                                                echo 'Paid Date : ' . datetoindo($PaidDate_100) . '<br>';
                                            } else {
                                                if ($TipePembayaran != '5') {
                                            ?>
                                                    Inv No : <?php echo $InvNo; ?><br>

                                            <?php
                                                    if ($StatusPay_Finance == 'd' and $TipePembayaran != 100) {

                                                        $q3 = mysqli_query($koneksi, "SELECT
                                                                                tr_ncb_payment.FotoBukti,
                                                                                tr_ncb_hd.IdMsVoucher
                                                                            FROM	
                                                                                tr_sewaalat_payment,
                                                                                tr_ncb_hd,
                                                                                tr_ncb_payment
                                                                            WHERE	
                                                                                tr_sewaalat_payment.IdSewaPayment = '$IdPayment_Finance' AND
                                                                                tr_sewaalat_payment.NoReffBayar = tr_ncb_hd.IdNcbHd AND
                                                                                tr_ncb_payment.IdNcbHd = tr_ncb_hd.IdNcbHd
                                                                            ");


                                                        $data_q3 = mysqli_fetch_assoc($q3);
                                                        $FotoBukti = $data_q3['FotoBukti'];
                                                        $IdMsVoucher = $data_q3['IdMsVoucher'];

                                                        echo '<a href="UploadFile/Finance/BuktiTransfer/' . $FotoBukti . '" rel="noopener" target="_blank" style="text-decoration: none; color:white">Payment : ' . $IdMsVoucher . ' <i class="fa-solid fa-file-arrow-down text-success"></i></a>';
                                                    }
                                                }
                                            }
                                            ?>
                                        </td>
                                        <td class="text-right">
                                            <?php

                                            //DP or cicilan
                                            if ($TipePembayaran == 1 or $TipePembayaran == 3 or  $TipePembayaran == 5) {
                                                echo 'Total : ' . fmtQty2($TotalTagihan_Finance);
                                            }

                                            //MATCHING
                                            else if ($TipePembayaran == 100 or $TipePembayaran == 2) {
                                                echo 'DPP : ' . fmtQty2($DppTagihan_Finance) . '<br>';
                                                echo 'PPN : ' . fmtQty2($PpnTagihan_Finance) . '<br>';
                                                echo 'PPH : ' . fmtQty2($PphTagihan_Finance) . '<br>';
                                                echo 'Cost : ' . fmtQty2($FixCost_Finance) . '<br>';
                                                echo 'Misc : ' . fmtQty2($Misc_Finance) . '<br>';
                                                echo '<b>Total : ' . fmtQty2($TotalTagihan_Finance) . '</b>';
                                            }


                                            ?>
                                        </td>
                                        <td class="text-right">
                                            <?php
                                            echo fmtQty2($PersenProgress_Finance) . ' %';
                                            ?>
                                        </td>
                                        <td class="text-center">
                                            <?php echo $StatusGeneralKata; ?><br>
                                        </td>
                                        <td class="" style="width: 3%;">
                                            <?php
                                            if ($TipePembayaran == 1 and $StatusPay_Finance == 'd') {
                                                echo '<a class="btn btn-xs btn-solid btn-warning  form-group col-sm" data-toggle="modal" data-target="#Form_MatchPay" onclick="MatchPay(' . $NoFinance . ')" title="Matching DP"><i class="fa-solid fa-rotate"></i></a>';
                                            }

                                            if ($StatusPay_Finance == 'a') {
                                                if (in_array('71_y', $ValidasiInput)) {
                                                    echo '<a class="btn btn-danger btn-xs col-sm mb-2" data-toggle="modal" data-target="#Form_DelPay" onclick="DelPay(' . $NoFinance . ')" title="Delete"><i class="fa-solid fa-trash-can"></i></a>';
                                                }
                                                if (in_array('71_y', $ValidasiPost)) {
                                                    echo '<a class="btn btn-xs bg-fuchsia  col-sm mb-2 " data-target="#Form_PostPay" onclick="PostPay(' . $NoFinance . ')" title="Posting"><i class="fa-solid fa-p"></i></a>';
                                                }
                                            } else if ($StatusPay_Finance == 'b') {
                                                if (in_array('71_y', $ValidasiApprove)) {
                                                    echo '<a class="btn btn-xs btn-success col-sm mb-2 " data-toggle="modal" data-target="#Form_ApprovePay" onclick="ApprovePay(' . $NoFinance . ')" title="Approve"><i class="fa-solid fa-a"></i></a>';
                                                }
                                            }

                                            //VOID MATCHIBG
                                            if ($TipePembayaran == 100) {
                                                if ($StatusPay_Finance == 'd') {
                                                    if (in_array('71_y', $ValidasiApprove)) {
                                                        echo '<a data-toggle="modal" data-target="#Form_VoidMatching" onclick="VoidMatching(' . $NoFinance . ');" class="btn btn-danger btn-xs col-sm mb-2" title="Void"><i class="fa-solid fa-gear"></i></a>';
                                                    }
                                                }
                                            } else {
                                                if ($StatusPay_Finance == 'd' or $StatusPay_Finance == 'c') {
                                                    if (in_array('71_y', $ValidasiApprove)) {
                                                        echo '<a data-toggle="modal" data-target="#Form_VoidPayment" onclick="VoidPayment(' . $NoFinance . ');" class="btn btn-danger btn-xs col-sm mb-2" title="Void"><i class="fa-solid fa-gear"></i></a>';
                                                    }
                                                }
                                            }
                                            ?>
                                        </td>
                                    </tr>

                                    <input type="number" id="IdPayment_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo $IdPayment_Finance; ?>" readonly hidden>
                                    <input type="text" id="TotalTagihan_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo number_format($TotalTagihan_Finance, 0, ',', '.'); ?>" readonly hidden>
                                    <input type="text" id="IdTaskHd_Finance_view-<?php echo $NoFinance; ?>" value="<?php echo $IdTaskHd_Finance; ?>" readonly hidden> <!-- form -->
                                    <input type="text" id="IdTaskHd_view-<?php echo $NoFinance; ?>" value="<?php echo $IdTaskHd; ?>" readonly hidden><!-- task -->
                                    <input type="number" id="TipePembayaran_view-<?php echo $NoFinance; ?>" value="<?php echo $TipePembayaran; ?>" readonly hidden>
                                    <input type="text" id="InvNo_view-<?php echo $NoFinance; ?>" value="<?php echo $InvNo; ?>" readonly hidden>

                                    <input type="text" id="PpnTagihan_view-<?php echo $NoFinance; ?>" value="<?php echo $PpnTagihan_Finance; ?>" readonly hidden>
                                    <input type="text" id="InvDate_view-<?php echo $NoFinance; ?>" value="<?php echo $InvDate; ?>" readonly hidden>
                                    <input type="text" id="DppTagihan_view-<?php echo $NoFinance; ?>" value="<?php echo $DppTagihan_Finance; ?>" readonly hidden>

                                    <input type="text" id="PphTagihan_view-<?php echo $NoFinance; ?>" value="<?php echo $PphTagihan_Finance; ?>" readonly hidden>
                                    <input type="text" id="Misc_view-<?php echo $NoFinance; ?>" value="<?php echo $Misc_Finance; ?>" readonly hidden>

                                <?php
                                    $NoFinance++;
                                }
                                ?>
                            </tbody>

                            <tfoot>
                                <tr>
                                    <th colspan="6" class="">
                                        RESUME PAYMENT
                                    </th>
                                    <th class="text-right">
                                        <?php echo fmtQty2($Gt_ResumePayment); ?>
                                    </th>
                                    <th class="text-right">
                                        <?php echo fmtQty2($Gt_ProgresPayment); ?> %
                                    </th>

                                    <th colspan="2">
                                    </th>
                                </tr>
                            </tfoot>

                        </table>
                    </div>
                </div>
            <?php
            }

            ?>

        <?php
        } else {
            echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
        }
        ?>

    </div>
</div>

<!-- add payment -->
<script>
    function AddPay() {
        $("#PesanError_AddPay, #BtnReset_AddPay, #Loading_AddPay, #DetailPay_Div").hide();
        $("#ModalTitle_AddPay").html("Add Payment");
        $('#Form_AddPay').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkAlatbeliHd_view = $("#IdSpkAlatbeliHd_view").val();
        $("#IdSpkUpahHd_FormAddPay").val(IdSpkAlatbeliHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormAddPay").val(IdProjectDefault_view).attr("readonly", "readonly");

        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormAddPay").val(NmProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormAddPay").val(IdTaskHd_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormAddPay").val(AsalTransaksi_view).attr("readonly", "readonly");

        var TelegramNotif_view = $("#TelegramNotif_view").val();
        $("#TelegramNotif_FormAddPay").val(TelegramNotif_view).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdMandor_FormAddPay").val(IdSupplier_view).attr("readonly", "readonly");

    }
</script>

<!-- Delete payment -->
<script>
    function DelPay(NoFinance) {
        $("#PesanError_DelPay, #BtnReset_DelPay, #Loading_DelPay").hide();
        $("#ModalTitle_DelPay").html("Delete Payment");
        $('#Form_DelPay').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkAlatbeliHd_view = $("#IdSpkAlatbeliHd_view").val();
        $("#IdSpkUpahHd_FormDelPay").val(IdSpkAlatbeliHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormDelPay").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_Finance_view = $("#IdTaskHd_Finance_view-" + NoFinance).val();
        $("#IdTaskHd_FormDelPay").val(IdTaskHd_Finance_view).attr("readonly", "readonly");


        var TotalTagihan_Finance_view = $("#TotalTagihan_Finance_view-" + NoFinance).val();
        $("#TotalTagihan_FormDelPay").val(TotalTagihan_Finance_view).attr("readonly", "readonly");

        var IdPayment_Finance_view = $("#IdPayment_Finance_view-" + NoFinance).val();
        $("#IdPayment_FormDelPay").val(IdPayment_Finance_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormDelPay").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdMandor_FormDelPay").val(IdSupplier_view).attr("readonly", "readonly");

        var TipePembayaran_view = $("#TipePembayaran_view-" + NoFinance).val();
        $("#TipePembayaran_FormDelPay").val(TipePembayaran_view).attr("readonly", "readonly");

        var InvNo_view = $("#InvNo_view-" + NoFinance).val();
        $("#InvNo_FormDelPay").val(InvNo_view).attr("readonly", "readonly");

        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormDelPay").val(NmProjectDefault_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmMandor_FormDelPay").val(NmSupplier_view).attr("readonly", "readonly");

    }
</script>

<!-- post payment -->
<script>
    function PostPay(NoFinance) {
        $("#PesanError_PostPay, #BtnReset_PostPay, #Loading_PostPay").hide();
        $("#ModalTitle_PostPay").html("Posting Payment");
        $('#Form_PostPay').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkAlatbeliHd_view = $("#IdSpkAlatbeliHd_view").val();
        $("#IdSpkUpahHd_FormPostPay").val(IdSpkAlatbeliHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormPostPay").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_Finance_view = $("#IdTaskHd_Finance_view-" + NoFinance).val(); //form yang dikerjakan
        $("#IdTaskHd_FormPostPay").val(IdTaskHd_Finance_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view-" + NoFinance).val(); //form task 
        $("#IdTaskHdAsal_FormPostPay").val(IdTaskHd_view).attr("readonly", "readonly");


        var TotalTagihan_Finance_view = $("#TotalTagihan_Finance_view-" + NoFinance).val();
        $("#TotalTagihan_FormPostPay").val(TotalTagihan_Finance_view).attr("readonly", "readonly");

        var IdPayment_Finance_view = $("#IdPayment_Finance_view-" + NoFinance).val();
        $("#IdPayment_FormPostPay").val(IdPayment_Finance_view).attr("readonly", "readonly");

        var TipePembayaran_view = $("#TipePembayaran_view-" + NoFinance).val();
        $("#TipePembayaran_FormPostPay").val(TipePembayaran_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormPostPay").val(AsalTransaksi_view).attr("readonly", "readonly");

        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormPostPay").val(NmProjectDefault_view).attr("readonly", "readonly");

        var TelegramNotif_view = $("#TelegramNotif_view").val();
        $("#TelegramNotif_FormPostPay").val(TelegramNotif_view).attr("readonly", "readonly");

        var InvNo_view = $("#InvNo_view-" + NoFinance).val();
        $("#InvNo_FormPostPay").val(InvNo_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmMandor_FormPostPay").val(NmSupplier_view).attr("readonly", "readonly");

    }
</script>

<!-- Approve payment -->
<script>
    function ApprovePay(NoFinance) {
        $("#PesanError_ApprovePay, #BtnReset_ApprovePay, #Loading_ApprovePay").hide();
        $("#ModalTitle_ApprovePay").html("Approve Payment");
        $('#Form_ApprovePay').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkAlatbeliHd_view = $("#IdSpkAlatbeliHd_view").val();
        $("#IdSpkUpahHd_FormApprovePay").val(IdSpkAlatbeliHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormApprovePay").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_Finance_view = $("#IdTaskHd_Finance_view-" + NoFinance).val(); //form
        $("#IdTaskHd_FormApprovePay").val(IdTaskHd_Finance_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view-" + NoFinance).val(); //task asal 
        $("#IdTaskHdAsal_FormApprovePay").val(IdTaskHd_view).attr("readonly", "readonly");


        var TotalTagihan_Finance_view = $("#TotalTagihan_Finance_view-" + NoFinance).val();
        $("#TotalTagihan_FormApprovePay").val(TotalTagihan_Finance_view).attr("readonly", "readonly");

        var IdPayment_Finance_view = $("#IdPayment_Finance_view-" + NoFinance).val();
        $("#IdPayment_FormApprovePay").val(IdPayment_Finance_view).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdMandor_FormApprovePay").val(IdSupplier_view).attr("readonly", "readonly");

        //keperluan norif
        var TelegramNotif_view = $("#TelegramNotif_view").val();
        $("#TelegramNotif_FormApprovePay").val(TelegramNotif_view).attr("readonly", "readonly");

        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormApprovePay").val(NmProjectDefault_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormApprovePay").val(AsalTransaksi_view).attr("readonly", "readonly");


        var TipePembayaran_view = $("#TipePembayaran_view-" + NoFinance).val();
        $("#TipePembayaran_FormApprovePay").val(TipePembayaran_view).attr("readonly", "readonly");

        var InvNo_view = $("#InvNo_view-" + NoFinance).val();
        $("#InvNo_FormApprovePay").val(InvNo_view).attr("readonly", "readonly");

        var PpnTagihan_view = $("#PpnTagihan_view-" + NoFinance).val();
        $("#PpnTagihan_FormApprovePay").val(PpnTagihan_view).attr("readonly", "readonly");

        var InvDate_view = $("#InvDate_view-" + NoFinance).val();
        $("#InvDate_FormApprovePay").val(InvDate_view).attr("readonly", "readonly");

        var DppTagihan_view = $("#DppTagihan_view-" + NoFinance).val();
        $("#DppTagihan_FormApprovePay").val(DppTagihan_view).attr("readonly", "readonly");


        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmMandor_FormApprovePay").val(NmSupplier_view).attr("readonly", "readonly");

        var PphTagihan_view = $("#PphTagihan_view-" + NoFinance).val();
        $("#PphTagihan_FormApprovePay").val(PphTagihan_view).attr("readonly", "readonly");

        var Misc_view = $("#Misc_view-" + NoFinance).val();
        $("#Misc_FormApprovePay").val(Misc_view).attr("readonly", "readonly");
    }
</script>

<!-- Matching payment -->
<script>
    function MatchPay(NoFinance) {
        $("#PesanError_MatchPay, #BtnReset_MatchPay, #Loading_MatchPay, #DetailMatch_Div").hide();
        $("#ModalTitle_MatchPay").html("Matching Data");
        $('#Form_MatchPay').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdSpkAlatbeliHd_view = $("#IdSpkAlatbeliHd_view").val();
        $("#IdSpkUpahHd_FormMatchPay").val(IdSpkAlatbeliHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormMatchPay").val(IdProjectDefault_view).attr("readonly", "readonly");



        var TotalTagihan_Finance_view = $("#TotalTagihan_Finance_view-" + NoFinance).val();
        $("#TotalTagihan_FormMatchPay").val(TotalTagihan_Finance_view).attr("readonly", "readonly");

        var IdPayment_Finance_view = $("#IdPayment_Finance_view-" + NoFinance).val();
        $("#IdPayment_FormMatchPay").val(IdPayment_Finance_view).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdMandor_FormMatchPay").val(IdSupplier_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmMandor_FormMatchPay").val(NmSupplier_view).attr("readonly", "readonly");

        var NmProjectDefault_view = $("#NmProjectDefault_view").val();
        $("#NmProjectDefault_FormMatchPay").val(NmProjectDefault_view).attr("readonly", "readonly");

        var TypeTrans_view = $("#TypeTrans_view").val();
        $("#TypeTrans_FormMatchPay").val(TypeTrans_view).attr("readonly", "readonly");


        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormMatchPay").val(AsalTransaksi_view).attr("readonly", "readonly");

        var TelegramNotif_view = $("#TelegramNotif_view").val();
        $("#TelegramNotif_FormMatchPay").val(TelegramNotif_view).attr("readonly", "readonly");

    }
</script>

<!-- Void waiting 4 Payment -->
<script>
    function VoidPayment(NoFinance) {
        $("#PesanError_VoidPayment, #BtnReset_VoidPayment, #Loading_VoidPayment, #DetailPay_VoidPayment").hide();
        $("#ModalTitle_VoidPayment").html("Payment Void");
        $('#Form_VoidPayment').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdSpkAlatbeliHd_view = $("#IdSpkAlatbeliHd_view").val();
        $("#IdPoHd_FormVoidPayment").val(IdSpkAlatbeliHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormVoidPayment").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_Finance_view = $("#IdTaskHd_Finance_view-" + NoFinance).val();
        $("#IdTaskHd_FormVoidPayment").val(IdTaskHd_Finance_view).attr("readonly", "readonly");

        //cpontent
        var IdPayment_view = $("#IdPayment_Finance_view-" + NoFinance).val();
        $("#IdPayment_FormVoidPayment").val(IdPayment_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormVoidPayment").val(NmSupplier_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProjectDefault_view").val();
        $("#NmProject_FormVoidPayment").val(NmProject_view).attr("readonly", "readonly");

        var InvNo_Finance_view = $("#InvNo_view-" + NoFinance).val();
        $("#InvNo_FormVoidPayment").val(InvNo_Finance_view).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdMandor_FormVoidPayment").val(IdSupplier_view).attr("readonly", "readonly");

    }
</script>

<!-- Void matching -->
<script>
    function VoidMatching(NoFinance) {
        $("#PesanError_VoidMatching, #BtnReset_VoidMatching, #Loading_VoidMatching, #DetailPay_VoidDiv").hide();
        $("#ModalTitle_VoidMatching").html("Matching Void");
        $('#Form_VoidMatching').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdSpkAlatbeliHd_view = $("#IdSpkAlatbeliHd_view").val();
        $("#IdPoHd_FormVoidMatching").val(IdSpkAlatbeliHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormVoidMatching").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_Finance_view = $("#IdTaskHd_Finance_view-" + NoFinance).val();
        $("#IdTaskHd_FormVoidMatching").val(IdTaskHd_Finance_view).attr("readonly", "readonly");

        //cpontent
        var IdPayment_view = $("#IdPayment_Finance_view-" + NoFinance).val();
        $("#IdPayment_FormVoidMatching").val(IdPayment_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormVoidMatching").val(NmSupplier_view).attr("readonly", "readonly");

        var NmProject_view = $("#NmProjectDefault_view").val();
        $("#NmProject_FormVoidMatching").val(NmProject_view).attr("readonly", "readonly");

        var InvNo_Finance_view = $("#InvNo_view-" + NoFinance).val();
        $("#InvNo_FormVoidMatching").val(InvNo_Finance_view);

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdMandor_FormVoidMatching").val(IdSupplier_view).attr("readonly", "readonly");
    }
</script>