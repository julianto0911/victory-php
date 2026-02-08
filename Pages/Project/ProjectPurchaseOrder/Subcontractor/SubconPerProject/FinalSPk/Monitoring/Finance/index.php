<div class="card card-primary card-collapse">
    <div class="card-header border-0">
        <div class="d-flex justify-content-between">
            <h3 class="card-title text-sm">Finance</h3>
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
    </div>
    <div class="card-body">
        <?php
        if (in_array('92_y', $ValidasiAccess)) {
        ?>
            <?php
            if (in_array('92_y', $ValidasiInput)) {
            ?>
                <div class="row">
                    <div class="col-sm-2">
                        <a data-toggle="modal" data-target="#Form_AddPay" onclick="AddPay();" class="btn btn-warning btn-xs">Matching Payment</a>
                    </div>
                </div>
                <br>
            <?php
            }
            ?>

            <!-- PROGRESS -->
            <quote class="text-warning text-lg"><i>PROGRESS RECORD </i></quote> <br>
            <?php
            $p1 = mysqli_query($koneksi, "SELECT
                                                tr_subkon_payment.IdSubkonPayment AS IdPay_General,
                                                tr_subkon_payment.IdTaskHd AS IdTaskHd_General,
                                                tr_subkon_payment.TglSubPay AS Tgl_General,
                                                tr_subkon_payment.StatusSubPay AS Status_General,
                                                tr_subkon_payment.TotalTagihan AS TotalTagihan_General,
                                                tr_subkon_payment.IdOpnameSubkonHd AS IdOpname_GeneralCek,
                                                tr_subkon_payment.InputBy AS InputBy_General,
                                                tr_subkon_payment.TipePembayaran AS TipePembayaranGeneral,
                                                tr_subkon_payment.DppTagihan AS DppTagihan_General,
                                                tr_subkon_payment.TotalPotonganCn AS TotalCn_General,
                                                tr_subkon_payment.TagihanPph AS TagihanPph_General,
                                                tr_subkon_payment.TagihanPpn AS TagihanPpn_General,
                                                tr_subkon_payment.BiayaLain AS BiayaLain_General,
                                                tr_subkon_payment.NoReffBayar AS NoReffBayar_General
                                            FROM
                                                tr_subkon_payment
                                            WHERE
                                                tr_subkon_payment.TipePembayaran != 3 AND
                                                tr_subkon_payment.IdSpkSubkonHd = '" . $IdDraftHd . "'
                                        ");

            $ada_p1 = mysqli_num_rows($p1);

            if ($ada_p1 <= 0) {
                echo '<i class="fa-solid fa-circle-info"></i> Belum ada record Kasbon untuk SPK subkon ini';
            } else {
            ?>
                <div class="row">
                    <div class="col-sm">
                        <table class="table table-sm table-hover" style="width: 100%;">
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
                                $NoProg = 1;
                                $Gt_Dpp = 0;
                                $Gt_Payment = 0;
                                $Gt_BiayaLain = 0;
                                $Gt_Cn = 0;



                                while ($data_p1 = mysqli_fetch_assoc($p1)) {
                                    $IdPay_General  = $data_p1['IdPay_General'];
                                    $TotalTagihan_General  = $data_p1['TotalTagihan_General'];
                                    $InputBy_General = $data_p1['InputBy_General'];
                                    $Tgl_General = $data_p1['Tgl_General'];
                                    $IdTaskHd_General = $data_p1['IdTaskHd_General'];
                                    $DppTagihan_General = $data_p1['DppTagihan_General'];

                                    $TotalCn_General = $data_p1['TotalCn_General'];
                                    $TagihanPph_General = $data_p1['TagihanPph_General'];
                                    $TagihanPpn_General = $data_p1['TagihanPpn_General'];
                                    $BiayaLain_General = $data_p1['BiayaLain_General'];

                                    $Status_General = $data_p1['Status_General'];
                                    if ($Status_General == 'a') {
                                        $StatusGeneralKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                                    } else if ($Status_General == 'b') {
                                        $StatusGeneralKata = '<i class="fa-solid fa-lock-open text-warning"></i> Wait for Approval';
                                    } else if ($Status_General == 'c') {
                                        $StatusGeneralKata = '<i class="fa-solid fa-lock-open text-purple"></i> Wait for payment';
                                    } else if ($Status_General == 'd') {
                                        $StatusGeneralKata = '<i class="fa-solid fa-lock text-danger"></i> Paid';
                                    }

                                    $PaymentProgress = ($TotalTagihan_General / $TotalSubkonHd) * 100;


                                    $IdOpname_GeneralCek = $data_p1['IdOpname_GeneralCek'];

                                    if ($IdOpname_GeneralCek == '') {
                                        //berasal dari kasbon pakai Id CN pada tr_subkon_cn_dt
                                        $IdOpname_General = $IdDraftHd;
                                    } else {
                                        $IdOpname_General = $IdOpname_GeneralCek;
                                    }

                                    $TipePembayaranGeneral =  $data_p1['TipePembayaranGeneral'];
                                    if ($TipePembayaranGeneral == 1) {
                                        $TipePembayaranGeneralKata = 'Down Payment';
                                    } else if ($TipePembayaranGeneral == 2) {
                                        $TipePembayaranGeneralKata = 'Progress Payment';
                                    } else if ($TipePembayaranGeneral == 4) {
                                        $TipePembayaranGeneralKata = 'Closing Payment';
                                    }


                                    $Gt_Payment = $Gt_Payment + $TotalTagihan_General;

                                    $DppMunculDiProgress = $TotalTagihan_General - $TotalCn_General - $TagihanPpn_General - $TagihanPph_General - $BiayaLain_General;
                                    $Gt_Dpp = $Gt_Dpp + $DppMunculDiProgress;

                                    $Gt_BiayaLain = $Gt_BiayaLain + $BiayaLain_General;

                                    $Gt_Cn = $Gt_Cn + $TotalCn_General;

                                    $NoReffBayar_General = $data_p1['NoReffBayar_General'];

                                    //dpp lain dari sini
                                    $DppMunculDiProgress_Lain_cek = ($KoefDpp * $DppMunculDiProgress);
                                    $PersenPpnNew = (filter_var($KetPpn, FILTER_SANITIZE_NUMBER_INT)) / 100;
                                    $NilaiPpnNew = $DppMunculDiProgress_Lain_cek * $PersenPpnNew;
                                    $SelisihPpnNew = $TagihanPpn_General - $NilaiPpnNew;
                                    $PembulatanDppLain = $SelisihPpnNew / $PersenPpnNew;
                                    $DppMunculDiProgress_Lain = round($DppMunculDiProgress_Lain_cek + $PembulatanDppLain);
                                    //sampai sini



                                    //mengambil data dari tr_finance_invtagihan
                                    $q4 = mysqli_query($koneksi, "SELECT
                                                                        InvNo,
                                                                        InvDate,
                                                                        InvDueDate
                                                                    from
                                                                        tr_finance_invtagihan
                                                                    where
                                                                        IdTransaksi = '$IdDraftHd' AND
                                                                        IdTaskHd = '$IdTaskHd_General' AND
                                                                        IdSupplier = '$IdSupplier'
                                                                        or
                                                                        IdTransaksi = '$IdOpname_GeneralCek' AND
                                                                        IdTaskHd = '$IdTaskHd_General' AND
                                                                        IdSupplier = '$IdSupplier'
                                                                ");

                                    $data_q4 = mysqli_fetch_assoc($q4);
                                    $InvNo = $data_q4['InvNo'];
                                    $InvDate = $data_q4['InvDate'];
                                    $InvDueDate = $data_q4['InvDueDate'];


                                ?>
                                    <tr>
                                        <td><?php echo $NoProg; ?></td>
                                        <td><?php echo $IdPay_General; ?></td>
                                        <td><?php echo $IdTaskHd_General; ?></td>
                                        <td><?php echo $TipePembayaranGeneralKata; ?></td>
                                        <td>
                                            Input : <?php echo datetoindo($Tgl_General); ?><br>
                                            Invoice : <?php echo datetoindo($InvDate); ?><br>
                                            Due : <?php echo datetoindo($InvDueDate); ?>
                                        </td>
                                        <td>
                                            Inv No : <?php echo $InvNo; ?><br>

                                            <?php
                                            if ($Status_General == 'd') {

                                                $q3 = mysqli_query($koneksi, "SELECT
                                                                                tr_ncb_payment.FotoBukti,
                                                                                tr_ncb_hd.IdMsVoucher
                                                                            FROM	
                                                                                tr_subkon_payment,
                                                                                tr_ncb_hd,
                                                                                tr_ncb_payment
                                                                            WHERE	
                                                                                tr_subkon_payment.IdSubkonPayment = '$IdPay_General' AND
                                                                                tr_subkon_payment.NoReffBayar = tr_ncb_hd.IdNcbHd AND
                                                                                tr_ncb_payment.IdNcbHd = tr_ncb_hd.IdNcbHd
                                                                            ");


                                                $data_q3 = mysqli_fetch_assoc($q3);
                                                $FotoBukti = $data_q3['FotoBukti'];
                                                $IdMsVoucher = $data_q3['IdMsVoucher'];

                                                echo '<a href="UploadFile/Finance/BuktiTransfer/' . $FotoBukti . '" rel="noopener" target="_blank" style="text-decoration: none; color:white">Payment : ' . $IdMsVoucher . ' <i class="fa-solid fa-file-arrow-down text-success"></i></a>';
                                            }
                                            ?>
                                        </td>
                                        <td class="text-right">
                                            DPP Full : <?php echo number_format($DppMunculDiProgress, 2, ',', '.'); ?> <br>
                                            PPN <?php echo $KetPpn; ?> <?php echo number_format($TagihanPpn_General, 2, ',', '.'); ?> <br>
                                            PPh : <?php echo number_format($TagihanPph_General, 2, ',', '.'); ?> <br>
                                            <b>Total : <?php echo number_format($TotalTagihan_General, 2, ',', '.'); ?></b>
                                        </td>

                                        <td class="text-right"><?php echo number_format($PaymentProgress, 2, ',', '.'); ?> %</td>
                                        <td class="text-center">
                                            <?php echo $StatusGeneralKata; ?>
                                        </td>
                                        <td class="text-right">
                                            <?php
                                            if ($Status_General == 'a') {
                                            ?>
                                                <div class="row">
                                                    <a class="btn btn-solid btn-danger btn-xs col-sm-12 form-group" data-toggle="modal" data-target="#Form_DelPay" onclick="DelPay(<?php echo $IdPay_General; ?>);">Delete</a>
                                                    <a class="btn btn-solid bg-fuchsia btn-xs col-sm-12 form-group" data-toggle="modal" data-target="#Form_PostPay" onclick="PostPay(<?php echo $IdPay_General; ?>);">Posting</a>
                                                </div>
                                            <?php
                                            } else if ($Status_General == 'b') {
                                            ?>
                                                <a data-toggle="modal" data-target="#Form_ApprovePay" onclick="ApprovePay(<?php echo $IdPay_General; ?>);" class="btn btn-success btn-xs col-sm">Approve</a>
                                            <?php
                                            }
                                            ?>
                                        </td>
                                    </tr>

                                    <!-- kontent -->
                                    <input type="number" id="IdPayGeneral_View-<?php echo $IdPay_General; ?>" value="<?php echo $IdPay_General; ?>" readonly hidden>
                                    <input type="number" id="IdTaskGeneral_View-<?php echo $IdPay_General; ?>" value="<?php echo $IdTaskHd_General; ?>" readonly hidden>
                                    <input type="text" id="TotalTagihan_View-<?php echo $IdPay_General; ?>" value="Rp. <?php echo number_format($TotalTagihan_General, 0, ',', '.'); ?>" readonly hidden>
                                    <input type="text" id="InvNo_View-<?php echo $IdPay_General; ?>" value="<?php echo $InvNo; ?>" readonly hidden>

                                    <!-- form payment -->
                                    <input type="text" id="IdOpnameGeneral_View-<?php echo $IdPay_General; ?>" value="<?php echo $IdOpname_General; ?>" readonly hidden>
                                    <!-- harusmua disini -->
                                    <input type="text" id="TipePembayaranGeneral_View-<?php echo $IdPay_General; ?>" value="<?php echo $TipePembayaranGeneral; ?>" readonly hidden>

                                    <!-- TAX -->
                                    <input type="number" id="TagihanPpnGeneral_View-<?php echo $IdPay_General; ?>" value="<?php echo $TagihanPpn_General; ?>" readonly hidden>


                                <?php
                                    $NoProg++;
                                }

                                //echo 'TotalDpp = ' . $TotalDpp . '<br>';
                                //echo 'TotalDpp = ' . $TotalDpp . '<br>';

                                $Gr_Progress = (($Gt_Dpp) / $TotalDpp) * 100;
                                ?>
                            </tbody>

                            <tfoot>
                                <tr>
                                    <th colspan="6">RESUME PAYMENT</th>
                                    <th class="text-right"><?php echo number_format($Gt_Payment, 2, ',', '.'); ?></th>
                                    <th class="text-right"><?php echo number_format($Gr_Progress, 2, ',', '.'); ?> % </th>
                                    <th colspan="2"></th>
                                </tr>
                            </tfoot>

                        </table>
                    </div>
                </div>
            <?php
            }

            ?>

            <br>
            <br>

            <!-- KASBON -->
            <quote class="text-danger text-lg"><i>KASBON RECORD </i></quote> <br>

            <?php
            $k1 = mysqli_query($koneksi, "SELECT
                                                tr_subkon_payment.IdSubkonPayment AS IdPay_General,
                                                tr_subkon_payment.IdTaskHd AS IdTaskHd_General,
                                                tr_subkon_payment.TglSubPay AS Tgl_General,
                                                tr_subkon_payment.StatusSubPay AS Status_General,
                                                tr_subkon_payment.TotalTagihan AS TotalTagihan_General,
                                                tr_subkon_payment.IdOpnameSubkonHd AS IdOpname_GeneralCek
                                            FROM
                                                tr_subkon_payment
                                            WHERE
                                                tr_subkon_payment.TipePembayaran = 3 AND
                                                IdSpkSubkonHd = '" . $IdDraftHd . "' 
                                        ");
            $ada_DataKasbon = mysqli_num_rows($k1);

            if ($ada_DataKasbon <= 0) {
                echo '<i class="fa-solid fa-circle-info"></i> Belum ada record Kasbon untuk SPK subkon ini';
            } else {

            ?>
                <div class="row">
                    <div class="col-sm">
                        <table class="table table-sm table-hover ">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pay ID</th>
                                    <th>Task ID</th>
                                    <th>Type</th>
                                    <th>Input Date</th>
                                    <th class="text-right">Total</th>
                                    <th class="text-center">Status</th>
                                    <th class="col-1 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $NoKasbon = 1;
                                while ($data_k1 = mysqli_fetch_assoc($k1)) {
                                    $IdPay_General = $data_k1['IdPay_General'];
                                    $IdTaskHd_General = $data_k1['IdTaskHd_General'];
                                    $Tgl_General = $data_k1['Tgl_General'];
                                    $Status_General = $data_k1['Status_General'];

                                    if ($Status_General == 'a') {
                                        $StatusGeneralKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                                    } else if ($Status_General == 'b') {
                                        $StatusGeneralKata = '<i class="fa-solid fa-lock-open text-warning"></i> Wait for Approval';
                                    } else if ($Status_General == 'c') {
                                        $StatusGeneralKata = '<i class="fa-solid fa-lock-open text-purple"></i> Wait for payment';
                                    } else if ($Status_General == 'd') {
                                        $StatusGeneralKata = '<i class="fa-solid fa-lock-open text-danger"></i> Paid';
                                    }

                                    $TotalTagihan_General = $data_k1['TotalTagihan_General'];

                                    $IdOpname_GeneralCek = $data_k1['IdOpname_GeneralCek'];

                                    if ($IdOpname_GeneralCek == '') {
                                        //berasal dari kasbon pakai Id CN pada tr_subkon_cn_dt
                                        $IdOpname_General = $IdDraftHd;
                                    } else {
                                        $IdOpname_General = $IdOpname_GeneralCek;
                                    }


                                ?>
                                    <tr>
                                        <td><?php echo $NoKasbon; ?></td>
                                        <td><?php echo $IdPay_General; ?></td>
                                        <td><?php echo $IdTaskHd_General; ?></td>
                                        <td>Credit Note</td>
                                        <td><?php echo DateToIndo($Tgl_General); ?></td>
                                        <td class="text-right"><?php echo number_format($TotalTagihan_General, 2, ',', '.'); ?></td>
                                        <td class="text-center"><?php echo $StatusGeneralKata; ?></td>
                                        <td class="text-right">
                                            <?php
                                            if ($Status_General == 'a') {
                                            ?>
                                                <div class="btn-group btn-group-sm small">
                                                    <button type="button" class="btn btn-default" data-toggle="dropdown">Action</button>
                                                    <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown"><span class="sr-only">Toggle Dropdown</span></button>
                                                    <div class="dropdown-menu" role="menu">
                                                        <a class="dropdown-item" data-toggle="modal" data-target="#Form_DelPay" onclick="DelPay(<?php echo $IdPay_General; ?>);">Delete</a>
                                                        <a class="dropdown-item" data-toggle="modal" data-target="#Form_PostPay" onclick="PostPay(<?php echo $IdPay_General; ?>);">Posting</a>
                                                    </div>
                                                </div>
                                            <?php
                                            } else if ($Status_General == 'b') {
                                            ?>
                                                <a data-toggle="modal" data-target="#Form_ApprovePay" onclick="ApprovePay(<?php echo $IdPay_General; ?>);" class="btn btn-success btn-xs col-sm">Approve</a>
                                            <?php
                                            } else if ($Status_General == 'c') {
                                                /*
                                            ?>
                                                <a data-toggle="modal" data-target="#Form_ProsesPay" onclick="ProsesPay(<?php echo $IdPay_General; ?>);" class="btn bg-purple btn-xs disabled col-sm">Pay</a>
                                            <?php
                                                */
                                            }
                                            ?>

                                        </td>
                                    </tr>

                                    <!-- kontent -->
                                    <input type="number" id="IdPayGeneral_View-<?php echo $IdPay_General; ?>" value="<?php echo $IdPay_General; ?>" readonly hidden>
                                    <input type="number" id="IdTaskGeneral_View-<?php echo $IdPay_General; ?>" value="<?php echo $IdTaskHd_General; ?>" readonly hidden>
                                    <input type="text" id="TotalTagihan_View-<?php echo $IdPay_General; ?>" value="Rp. <?php echo number_format($TotalTagihan_General, 0, ',', '.'); ?>" readonly hidden>

                                    <!-- form payment -->
                                    <input type="text" id="IdOpnameGeneral_View-<?php echo $IdPay_General; ?>" value="<?php echo $IdOpname_General; ?>" readonly hidden>
                                    <input type="text" id="TipePembayaranGeneral_View-<?php echo $IdPay_General; ?>" value="3" readonly hidden>

                                <?php
                                    $NoKasbon++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php

            }
            ?>

            <!-- default -->
            <input type="number" id="IdProjectDefault_View" value="<?php echo $IdProjectDefault; ?>" readonly hidden>
            <input type="number" id="IdTaskHdDefault_View" value="<?php echo $IdTaskHd; ?>" readonly hidden>
            <input type="number" id="TabWindowDefault_View" value="2" readonly hidden>
            <input type="text" id="AsalTransaksiDefault_View" value="<?php echo $AsalTransaksi; ?>" readonly hidden>
            <input type="text" id="IdDraftHdDefault_View" value="<?php echo $IdDraftHd; ?>" readonly hidden> <!-- IdSpkSubkonHd -->
        <?php
        } else {
            echo 'You dont have access to view this menu';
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

        //default
        var IdSpkSubkonHd_view = $("#IdSpkSubkonHd_view").val();
        $("#IdSpkSubkonHd_FormAddPay").val(IdSpkSubkonHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormAddPay").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormAddPay").val(IdTaskHd_view).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdSupplier_FormAddPay").val(IdSupplier_view).attr("readonly", "readonly");
    }
</script>

<!-- Delete payment -->
<script>
    function DelPay(id) {
        $("#PesanError_DelPay, #BtnReset_DelPay, #Loading_DelPay").hide();
        $("#ModalTitle_DelPay").html("Delete Payment");
        $('#Form_DelPay').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_FormDelPay").val(IdProjectDefault_View).attr("readonly", "readonly");

        var IdTaskHdDefault_View = $("#IdTaskHdDefault_View").val();
        $("#IdTaskHdDefault_FormDelPay").val(IdTaskHdDefault_View).attr("readonly", "readonly");

        var TabWindowDefault_View = $("#TabWindowDefault_View").val();
        $("#TabWindowDefault_FormDelPay").val(TabWindowDefault_View).attr("readonly", "readonly");

        var AsalTransaksiDefault_View = $("#AsalTransaksiDefault_View").val();
        $("#AsalTransaksiDefault_FormDelPay").val(AsalTransaksiDefault_View).attr("readonly", "readonly");

        var IdDraftHdDefault_View = $("#IdDraftHdDefault_View").val();
        $("#IdDraftHdDefault_FormDelPay").val(IdDraftHdDefault_View).attr("readonly", "readonly");

        //default
        var IdPayGeneral_View = $("#IdPayGeneral_View-" + id).val();
        $("#IdPayGeneral_FormDelPay").val(IdPayGeneral_View).attr("readonly", "readonly");

        var IdTaskGeneral_View = $("#IdTaskGeneral_View-" + id).val();
        $("#IdTaskGeneral_FormDelPay").val(IdTaskGeneral_View).attr("readonly", "readonly");

        var TotalTagihan_View = $("#TotalTagihan_View-" + id).val();
        $("#TotalTagihan_FormDelPay").val(TotalTagihan_View).attr("readonly", "readonly");

        var TipePembayaranGeneral_View = $("#TipePembayaranGeneral_View-" + id).val();
        $("#TipePembayaranGeneral_FormDelPay").val(TipePembayaranGeneral_View).attr("readonly", "readonly");

        var IdOpnameGeneral_View = $("#IdOpnameGeneral_View-" + id).val();
        $("#IdOpnameGeneral_FormDelPay").val(IdOpnameGeneral_View).attr("readonly", "readonly");

        //tax
        var TagihanPpnGeneral_View = $("#TagihanPpnGeneral_View-" + id).val();
        $("#TagihanPpnGeneral_FormDelPay").val(TagihanPpnGeneral_View).attr("readonly", "readonly");






    }
</script>

<!-- post payment -->
<script>
    function PostPay(id) {
        $("#PesanError_PostPay, #BtnReset_PostPay, #Loading_PostPay").hide();
        $("#ModalTitle_PostPay").html("Posting Payment");
        $('#Form_PostPay').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_FormPostPay").val(IdProjectDefault_View).attr("readonly", "readonly");

        var IdTaskHdDefault_View = $("#IdTaskHdDefault_View").val();
        $("#IdTaskHdDefault_FormPostPay").val(IdTaskHdDefault_View).attr("readonly", "readonly");

        var TabWindowDefault_View = $("#TabWindowDefault_View").val();
        $("#TabWindowDefault_FormPostPay").val(TabWindowDefault_View).attr("readonly", "readonly");

        var AsalTransaksiDefault_View = $("#AsalTransaksiDefault_View").val();
        $("#AsalTransaksiDefault_FormPostPay").val(AsalTransaksiDefault_View).attr("readonly", "readonly");

        var IdDraftHdDefault_View = $("#IdDraftHdDefault_View").val();
        $("#IdDraftHdDefault_FormPostPay").val(IdDraftHdDefault_View).attr("readonly", "readonly");

        //default
        var IdPayGeneral_View = $("#IdPayGeneral_View-" + id).val();
        $("#IdPayGeneral_FormPostPay").val(IdPayGeneral_View).attr("readonly", "readonly");

        var IdTaskGeneral_View = $("#IdTaskGeneral_View-" + id).val();
        $("#IdTaskGeneral_FormPostPay").val(IdTaskGeneral_View).attr("readonly", "readonly");

        var TotalTagihan_View = $("#TotalTagihan_View-" + id).val();
        $("#TotalTagihan_FormPostPay").val(TotalTagihan_View).attr("readonly", "readonly");

        var InvNo_View = $("#InvNo_View-" + id).val();
        $("#InvNo_FormPostPay").val(InvNo_View).attr("readonly", "readonly");

    }
</script>

<!-- Approve satuan payment -->
<script>
    function ApprovePay(id) {
        $("#PesanError_ApprovePay, #BtnReset_ApprovePay, #Loading_ApprovePay").hide();
        $("#ModalTitle_ApprovePay").html("Approval Payment");
        $('#Form_ApprovePay').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_FormApprovePay").val(IdProjectDefault_View).attr("readonly", "readonly");

        var IdTaskHdDefault_View = $("#IdTaskHdDefault_View").val();
        $("#IdTaskHdDefault_FormApprovePay").val(IdTaskHdDefault_View).attr("readonly", "readonly");

        var TabWindowDefault_View = $("#TabWindowDefault_View").val();
        $("#TabWindowDefault_FormApprovePay").val(TabWindowDefault_View).attr("readonly", "readonly");

        var AsalTransaksiDefault_View = $("#AsalTransaksiDefault_View").val();
        $("#AsalTransaksiDefault_FormApprovePay").val(AsalTransaksiDefault_View).attr("readonly", "readonly");

        var IdDraftHdDefault_View = $("#IdDraftHdDefault_View").val();
        $("#IdDraftHdDefault_FormApprovePay").val(IdDraftHdDefault_View).attr("readonly", "readonly");

        //default
        var IdPayGeneral_View = $("#IdPayGeneral_View-" + id).val();
        $("#IdPayGeneral_FormApprovePay").val(IdPayGeneral_View).attr("readonly", "readonly");

        var IdTaskGeneral_View = $("#IdTaskGeneral_View-" + id).val();
        $("#IdTaskGeneral_FormApprovePay").val(IdTaskGeneral_View).attr("readonly", "readonly");

        var TotalTagihan_View = $("#TotalTagihan_View-" + id).val();
        $("#TotalTagihan_FormApprovePay").val(TotalTagihan_View).attr("readonly", "readonly");

        var TipePembayaranGeneral_View = $("#TipePembayaranGeneral_View-" + id).val();
        $("#TipePembayaranGeneral_FormApprovePay").val(TipePembayaranGeneral_View).attr("readonly", "readonly");

        var IdOpnameGeneral_View = $("#IdOpnameGeneral_View-" + id).val();
        $("#IdOpnameGeneral_FormApprovePay").val(IdOpnameGeneral_View).attr("readonly", "readonly");

        //tax
        var TagihanPpnGeneral_View = $("#TagihanPpnGeneral_View-" + id).val();
        $("#TagihanPpnGeneral_FormApprovePay").val(TagihanPpnGeneral_View).attr("readonly", "readonly");

    }
</script>

<!-- Prossess payment -->
<script>
    function ProsesPay(id) {
        $("#PesanError_ProsesPay, #BtnReset_ProsesPay, #Loading_ProsesPay, #Detail_Sps_div").hide();
        $("#ModalTitle_ProsesPay").html("Input Payment");
        $('#Form_ProsesPay').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProjectDefault_View = $("#IdProjectDefault_View").val();
        $("#IdProjectDefault_FormSps").val(IdProjectDefault_View).attr("readonly", "readonly");

        var IdTaskHdDefault_View = $("#IdTaskHdDefault_View").val();
        $("#IdTaskHdDefault_FormSps").val(IdTaskHdDefault_View).attr("readonly", "readonly");

        var TabWindowDefault_View = $("#TabWindowDefault_View").val();
        $("#TabWindowDefault_FormSps").val(TabWindowDefault_View).attr("readonly", "readonly");

        var AsalTransaksiDefault_View = $("#AsalTransaksiDefault_View").val();
        $("#AsalTransaksiDefault_FormSps").val(AsalTransaksiDefault_View).attr("readonly", "readonly");

        var IdDraftHdDefault_View = $("#IdDraftHdDefault_View").val();
        $("#IdDraftHdDefault_FormSps").val(IdDraftHdDefault_View).attr("readonly", "readonly");

        //default
        var IdPayGeneral_View = $("#IdPayGeneral_View-" + id).val();
        $("#IdPayGeneral_FormSps").val(IdPayGeneral_View).attr("readonly", "readonly");

        var IdTaskGeneral_View = $("#IdTaskGeneral_View-" + id).val();
        $("#IdTaskGeneral_FormSps").val(IdTaskGeneral_View).attr("readonly", "readonly");

        var TotalTagihan_View = $("#TotalTagihan_View-" + id).val();
        $("#TotalTagihan_FormSps").val(TotalTagihan_View).attr("readonly", "readonly");

        //for Payment Form
        var NmProject_view = $("#NmProject_view").val();
        $("#NmProject_FormSps").val(NmProject_view).attr("readonly", "readonly");

        var IdOpnameGeneral_View = $("#IdOpnameGeneral_View-" + id).val();
        $("#IdOpnameGeneral_FormSps").val(IdOpnameGeneral_View).attr("readonly", "readonly");

        var IdSupplier_view = $("#IdSupplier_view").val();
        $("#IdSupplier_FormSps").val(IdSupplier_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormSps").val(NmSupplier_view).attr("readonly", "readonly");

        var TypeTrans_view = $("#TypeTrans_view").val();
        $("#TypeTrans_FormSps").val(TypeTrans_view).attr("readonly", "readonly");

        var TypeTrans_view = $("#TypeTrans_view").val();
        $("#TypeTrans_FormSps").val(TypeTrans_view).attr("readonly", "readonly");

        //DP
        var TipePembayaranGeneral_View = $("#TipePembayaranGeneral_View-" + id).val();
        $("#TipePembayaranGeneral_FormSps").val(TipePembayaranGeneral_View).attr("readonly", "readonly");

    }
</script>