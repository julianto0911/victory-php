<div class="row">
    <div class="col-sm">
        <div class="card card-outline card-danger">
            <div class="card-header">
                <h3 class="card-title text-sm">Payment Record</h3>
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
                <?php
                $q40 = mysqli_query($koneksi, "SELECT
                                                        tr_ncb_payment.IdNcbPayment,
                                                        tr_ncb_payment.TglBayar,
                                                        tr_ncb_payment.TotalBayar,
                                                        tr_ncb_payment.BiayaBank,
                                                        tr_ncb_payment.NoReff,
                                                        tr_ncb_payment.FotoBukti,
                                                        tr_ncb_payment.StatusNcbPayment,
                                                        tr_ncb_payment.InputBy,
                                                        tr_ncb_payment.InputDate,
                                                        tr_ncb_payment.PostBy,
                                                        tr_ncb_payment.PostDate,
                                                        tr_ncb_payment.TypeKurs,
                                                        tr_ncb_payment.NilaiKurs,
                                                        tr_ncb_payment.TypePembulatan,
                                                        tr_ncb_payment.NilaiPembulatan
                                                    FROM
                                                        tr_ncb_payment
                                                    WHERE
                                                        tr_ncb_payment.IdNcbHd = '$IdNcbHd' 
                                                    ");
                $ada_q40 = mysqli_num_rows($q40);

                if ($ada_q40 <= 0) {
                    echo 'No data recorded';
                } else {
                ?>
                    <table class="table table-sm table-hover" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID</th>
                                <th>Payment Date</th>
                                <th class="text-center">Payment Details</th>
                                <th class="text-center">Reference No</th>
                                <th class="text-center">Document</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $No = 1;
                            $Gt_Pay = 0;
                            $Gt_BiayaBank = 0;
                            $Gt_Progress = 0;

                            while ($data_q40 = mysqli_fetch_assoc($q40)) {
                                $IdNcbPayment = $data_q40['IdNcbPayment'];
                                $TglBayar = $data_q40['TglBayar'];
                                $TotalBayar = $data_q40['TotalBayar'];
                                $BiayaBank = $data_q40['BiayaBank'];
                                $NoReff = $data_q40['NoReff'];
                                $FotoBukti = $data_q40['FotoBukti'];
                                $InputBy = $data_q40['InputBy'];
                                $InputDate = $data_q40['InputDate'];
                                $PostBy = $data_q40['PostBy'];
                                $PostDate = $data_q40['PostDate'];


                                $StatusNcbPayment = $data_q40['StatusNcbPayment'];
                                if ($StatusNcbPayment == 'a') {
                                    $StatusNcbPaymentKata = '<i class="fa-solid fa-lock-open text-success"></i> Open';
                                } else if ($StatusNcbPayment == 'b') {
                                    $StatusNcbPaymentKata = '<i class="fa-solid fa-lock text-danger"></i> Posted';
                                } else if ($StatusNcbPayment == 'v') {
                                    $StatusNcbPaymentKata = '<i class="fa-solid fa-ban text-danger"></i> Void';
                                }

                                $Progress = ($TotalBayar / $TotalNcbHd_Index) * 100;
                                $Gt_Progress = $Gt_Progress + $Progress;

                                $Gt_BiayaBank = $Gt_BiayaBank + $BiayaBank;
                                $Gt_Pay = $Gt_Pay + $TotalBayar;


                                //seleisih kurs
                                $TypeKurs = $data_q40['TypeKurs'];
                                $NilaiKursCek = $data_q40['NilaiKurs'];
                                if ($TypeKurs == 'Gain') {
                                    $NilaiKurs = $NilaiKursCek;
                                } else if ($TypeKurs == 'Loss') {
                                    $NilaiKurs = 0 - $NilaiKursCek;
                                } else {
                                    $NilaiKurs = 0;
                                }

                                //Pembulatan
                                $TypePembulatan = $data_q40['TypePembulatan'];
                                $NilaiPembulatanCek = $data_q40['NilaiPembulatan'];
                                if ($TypePembulatan == 'Plus') {
                                    $NilaiPembulatan = $NilaiPembulatanCek;
                                } else if ($TypePembulatan == 'Minus') {
                                    $NilaiPembulatan = 0 - $NilaiPembulatanCek;
                                } else {
                                    $NilaiPembulatan = 0;
                                }

                            ?>
                                <tr>
                                    <td scope="row"><?php echo $No; ?></td>
                                    <td><?php echo $IdNcbPayment; ?></td>
                                    <td><?php echo datetoindo($TglBayar); ?></td>
                                    <td class="">
                                        <div class="row">
                                            <div class="col-sm text-left">
                                                Voucher <br>
                                                Bank Cost <br>
                                                Selisih Kurs <br>
                                                Pembulatan <br>
                                                <b>Total Payment</b>
                                            </div>
                                            <div class="col-sm text-right">
                                                <?php echo number_format($TotalNcbHd_Index, 2, ',', '.'); ?><br>
                                                <?php echo number_format($BiayaBank, 2, ',', '.'); ?> <br>
                                                <?php echo number_format($NilaiKurs, 2, ',', '.'); ?> <br>
                                                <?php echo number_format($NilaiPembulatan, 2, ',', '.'); ?><br>
                                                <b><?php echo number_format($TotalBayar, 2, ',', '.'); ?></b>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm text-warning">
                                                <i>
                                                    <?php
                                                    echo "Input By " . $InputBy . " @ " . $InputDate . "<br>";

                                                    if ($StatusNcbPayment == 'b') {
                                                        echo "Post By " . $PostBy . " @ " . $PostDate . "<br>";
                                                    }

                                                    if ($StatusNcbPayment == 'v') {
                                                        $q41 = mysqli_query($koneksi, "SELECT
                                                                                            VoidBy,
                                                                                            VoidDate,
                                                                                            KetVoid
                                                                                        FROM
                                                                                            tr_void
                                                                                        WHERE
                                                                                            IdUnik = '$IdNcbPayment'
                                                                                    ");
                                                        $data_q41 = mysqli_fetch_assoc($q41);
                                                        $VoidBy = $data_q41['VoidBy'];
                                                        $VoidDate = $data_q41['VoidDate'];
                                                        $KetVoid = $data_q41['KetVoid'];

                                                        echo "Void By " . $VoidBy . " @ " . $VoidDate . "- " . $KetVoid . "<br>";
                                                    }
                                                    ?>
                                                </i>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center"><?php echo $NoReff; ?></td>
                                    <td class="text-center">
                                        <a href="UploadFile/Finance/BuktiTransfer/<?php echo $FotoBukti; ?>" target="_new">Click Here</a>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                        echo $StatusNcbPaymentKata; ?>
                                    </td>
                                    <td class="text-center" style="width: 3%;">
                                        <?php
                                        if ($StatusNcbPayment == 'a') {
                                            echo "<a data-toggle='modal' data-target='#Form_DelPayment' onclick='DelPayment($No)' class='btn btn-danger btn-xs col-sm mb-2' title='Delete'><i class='fa-solid fa-trash-can'></i></a>";
                                            echo "<a data-toggle='modal' data-target='#Form_PostPayment' onclick='PostPayment($No)' class='btn bg-fuchsia btn-xs col-sm mb-2' title='Posting'><i class='fa-solid fa-p'></i></a>";
                                        } else  if ($StatusNcbPayment == 'b' && in_array('111_y', $ValidasiPost)) {
                                            echo "<a data-toggle='modal' data-target='#Form_VoidPayment' onclick='VoidPayment($No)' class='btn btn-danger btn-xs col-sm mb-2'><i class='fa-solid fa-gear'></i></a>";
                                        }
                                        ?>
                                    </td>
                                </tr>

                                <input type=" number" id="IdNcbPayment_view-<?php echo $No; ?>" value="<?php echo $IdNcbPayment; ?>" hidden>
                                <input type="text" id="FotoBukti_view-<?php echo $No; ?>" value="<?php echo $FotoBukti; ?>" hidden>
                                <input type="text" id="TglBayar_view-<?php echo $No; ?>" value="<?php echo $TglBayar; ?>" hidden>
                                <input type="number" id="TotalBayar_view-<?php echo $No; ?>" value="<?php echo $TotalBayar; ?>" hidden>
                                <input type="number" id="BiayaBank_view-<?php echo $No; ?>" value="<?php echo $BiayaBank; ?>" hidden>

                                <input type="text" id="TypeKurs_view-<?php echo $No; ?>" value="<?php echo $TypeKurs; ?>" hidden>
                                <input type="text" id="NilaiKurs_view-<?php echo $No; ?>" value="<?php echo $NilaiKurs; ?>" hidden>
                                <input type="text" id="TypePembulatan_view-<?php echo $No; ?>" value="<?php echo $TypePembulatan; ?>" hidden>
                                <input type="text" id="NilaiPembulatan_view-<?php echo $No; ?>" value="<?php echo $NilaiPembulatan; ?>" hidden>

                                <input type="text" id="InputBy_view" value="<?php echo $InputBy; ?>" hidden>
                                <input type="text" id="PostBy_view" value="<?php echo $PostBy; ?>" hidden>

                                <input type="text" id="TotalBayarKata_view-<?php echo $No; ?>" value="<?php echo number_format($TotalBayar); ?>" hidden>

                            <?php
                                $No++;
                            }
                            ?>
                        </tbody>
                    </table>
                <?php
                }
                ?>

            </div>
        </div>
    </div>
</div>


<?php
//echo 'Gt_Pay = ' . $Gt_Pay;
if ($Gt_Pay) {
    echo '<input type="text" id="Gt_PayKata" value="' . number_format($Gt_Pay, 0, ',', '.') . '" hidden>';
} else {
    echo '<input type="text" id="Gt_PayKata" value="0" hidden>';
}
?>

<!-- Add make payment -->
<script>
    function AddPayment() {
        $("#PesanError_AddPayment, #BtnReset_AddPayment, #Loading_AddPayment").hide();
        $("#ModalTitle_AddPayment").html("Make A Payment");
        $('#Form_AddPayment').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdNcbHd = $("#IdNcbHd").val();
        $("#IdNcbHd_FormAdd").val(IdNcbHd).attr("readonly", "readonly");

        var IdMsVoucher = $("#IdMsVoucher").val();
        $("#IdMsVoucher_FormAdd").val(IdMsVoucher).attr("readonly", "readonly");

        var TotalNcbHd = $("#TotalNcbHd").val();
        $("#TotalNcbHd_FormAdd").val(TotalNcbHd).attr("readonly", "readonly");

        var TotalNcbHdKata = $("#TotalNcbHdKata").val();
        $("#TotalNcbHdKata_FormAdd").val(TotalNcbHdKata).attr("readonly", "readonly");

        var StatusNcbHd_Index = $("#StatusNcbHd_Index").val();
        $("#StatusNcbHd_Index_FormAdd").val(StatusNcbHd_Index).attr("readonly", "readonly");

        var IdCashBankDetail_Index = $("#IdCashBankDetail_Index").val();
        $("#IdCashBankDetail_FormAdd").val(IdCashBankDetail_Index).attr("readonly", "readonly");

        var CashBank_Index = $("#CashBank_Index").val();
        $("#CashBank_Index_FormAdd").val(CashBank_Index).attr("readonly", "readonly");

        var TotalPaidNow = $("#TotalPaidNow").val();
        $("#TotalPaidNow_FormAdd").val(TotalPaidNow).attr("readonly", "readonly");

        var TotalNcbHdKata_FormAdd = $("#TotalNcbHdKata_FormAdd").val();
        $("#TotalPaidNowKata_FormAdd").val(TotalNcbHdKata_FormAdd).attr("readonly", "readonly");

        var TipeTransHd = $("#TipeTransHd").val();
        $("#TipeTransHd_FormAdd").val(TipeTransHd).attr("readonly", "readonly");

    }
</script>

<!-- Del make payment -->
<script>
    function DelPayment(id) {
        $("#PesanError_DelPayment, #BtnReset_DelPayment, #Loading_DelPayment").hide();
        $("#ModalTitle_DelPayment").html("Delete Payment");
        $('#Form_DelPayment').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdNcbHd = $("#IdNcbHd").val();
        $("#IdNcbHd_FormDel").val(IdNcbHd).attr("readonly", "readonly");

        var IdMsVoucher = $("#IdMsVoucher").val();
        $("#IdMsVoucher_FormDel").val(IdMsVoucher).attr("readonly", "readonly");

        var TotalNcbHd = $("#TotalNcbHd").val();
        $("#TotalNcbHd_FormDel").val(TotalNcbHd).attr("readonly", "readonly");

        var TotalNcbHdKata = $("#TotalNcbHdKata").val();
        $("#TotalNcbHdKata_FormDel").val(TotalNcbHdKata).attr("readonly", "readonly");

        var StatusNcbHd_Index = $("#StatusNcbHd_Index").val();
        $("#StatusNcbHd_Index_FormDel").val(StatusNcbHd_Index).attr("readonly", "readonly");

        var CashBank_Index = $("#CashBank_Index").val();
        $("#CashBank_Index_FormDel").val(CashBank_Index).attr("readonly", "readonly");

        var IdCashBankDetail_Index = $("#IdCashBankDetail_Index").val();
        $("#IdCashBankDetail_FormDel").val(IdCashBankDetail_Index).attr("readonly", "readonly");

        var IdNcbPayment_view = $("#IdNcbPayment_view-" + id).val();
        $("#IdNcbPayment_FormDel").val(IdNcbPayment_view).attr("readonly", "readonly");

        var FotoBukti_view = $("#FotoBukti_view-" + id).val();
        $("#FotoBukti_FormDel").val(FotoBukti_view).attr("readonly", "readonly");

        var TipeTransHd = $("#TipeTransHd").val();
        $("#TipeTransHd_FormDel").val(TipeTransHd).attr("readonly", "readonly");





    }
</script>

<!-- post make payment -->
<script>
    function PostPayment(id) {
        $("#PesanError_PostPayment, #BtnReset_PostPayment, #Loading_PostPayment").hide();
        $("#ModalTitle_PostPayment").html("Posting Payment");
        $('#Form_PostPayment').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdNcbHd = $("#IdNcbHd").val();
        $("#IdNcbHd_FormPost").val(IdNcbHd).attr("readonly", "readonly");

        var IdMsVoucher = $("#IdMsVoucher").val();
        $("#IdMsVoucher_FormPost").val(IdMsVoucher).attr("readonly", "readonly");

        var TotalNcbHd = $("#TotalNcbHd").val();
        $("#TotalNcbHd_FormPost").val(TotalNcbHd).attr("readonly", "readonly");

        var TotalNcbHdKata = $("#TotalNcbHdKata").val();
        $("#TotalNcbHdKata_FormPost").val(TotalNcbHdKata).attr("readonly", "readonly");

        var StatusNcbHd_Index = $("#StatusNcbHd_Index").val();
        $("#StatusNcbHd_Index_FormPost").val(StatusNcbHd_Index).attr("readonly", "readonly");

        var CashBank_Index = $("#CashBank_Index").val();
        $("#CashBank_Index_FormPost").val(CashBank_Index).attr("readonly", "readonly");

        var IdCashBankDetail_Index = $("#IdCashBankDetail_Index").val();
        $("#IdCashBankDetail_FormPost").val(IdCashBankDetail_Index).attr("readonly", "readonly");

        var IdNcbPayment_view = $("#IdNcbPayment_view-" + id).val();
        $("#IdNcbPayment_FormPost").val(IdNcbPayment_view).attr("readonly", "readonly");

        var FotoBukti_view = $("#FotoBukti_view-" + id).val();
        $("#FotoBukti_FormPost").val(FotoBukti_view).attr("readonly", "readonly");

        var TglBayar_view = $("#TglBayar_view-" + id).val();
        $("#TglBayar_FormPost").val(TglBayar_view).attr("readonly", "readonly");

        var IdMsVoucher = $("#IdMsVoucher").val();
        $("#IdMsVoucher_FormPost").val(IdMsVoucher).attr("readonly", "readonly");

        var KdCoaSumberDana_Index = $("#KdCoaSumberDana_Index").val();
        $("#KdCoaSumberDana_Index_FormPost").val(KdCoaSumberDana_Index).attr("readonly", "readonly");

        var TotalBayar_view = $("#TotalBayar_view-" + id).val();
        $("#TotalBayar_FormPost").val(TotalBayar_view).attr("readonly", "readonly");

        var BiayaBank_view = $("#BiayaBank_view-" + id).val();
        $("#BiayaBank_FormPost").val(BiayaBank_view).attr("readonly", "readonly");

        var TipeTransHd = $("#TipeTransHd").val();
        $("#TipeTransHd_FormPost").val(TipeTransHd).attr("readonly", "readonly");

        var TypeKurs_view = $("#TypeKurs_view-" + id).val();
        $("#TypeKurs_FormPost").val(TypeKurs_view).attr("readonly", "readonly");

        var NilaiKurs_view = $("#NilaiKurs_view-" + id).val();
        $("#NilaiKurs_FormPost").val(NilaiKurs_view).attr("readonly", "readonly");

        var TypePembulatan_view = $("#TypePembulatan_view-" + id).val();
        $("#TypePembulatan_FormPost").val(TypePembulatan_view).attr("readonly", "readonly");

        var NilaiPembulatan_view = $("#NilaiPembulatan_view-" + id).val();
        $("#NilaiPembulatan_FormPost").val(NilaiPembulatan_view).attr("readonly", "readonly");






    }
</script>

<!-- void payment -->
<script>
    function VoidPayment(id) {
        $("#PesanError_VoidPayment, #BtnReset_VoidPayment, #Loading_VoidPayment").hide();
        $("#ModalTitle_VoidPayment").html("Void A Payment");
        $('#Form_VoidPayment').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdNcbHd = $("#IdNcbHd").val();
        $("#IdNcbHd_FormVoidPayment").val(IdNcbHd).attr("readonly", "readonly");

        var TipeTransHd = $("#TipeTransHd").val();
        $("#TipeTransHd_FormVoidPayment").val(TipeTransHd).attr("readonly", "readonly");

        var StatusNcbHd_Index = $("#StatusNcbHd_Index").val();
        $("#StatusNcbHd_FormVoidPayment").val(StatusNcbHd_Index).attr("readonly", "readonly");

        var CashBank_Index = $("#CashBank_Index").val();
        $("#CashBank_FormVoidPayment").val(CashBank_Index).attr("readonly", "readonly");

        var IdCashBankDetail_Index = $("#IdCashBankDetail_Index").val();
        $("#IdCashBankDetail_FormVoidPayment").val(IdCashBankDetail_Index).attr("readonly", "readonly");




        //content
        var IdNcbPayment_view = $("#IdNcbPayment_view-" + id).val();
        $("#IdNcbPayment_FormVoidPayment").val(IdNcbPayment_view).attr("readonly", "readonly");

        var TotalBayarKata_view = $("#TotalBayarKata_view-" + id).val();
        $("#TotalBayarKata_FormVoidPayment").val(TotalBayarKata_view).attr("readonly", "readonly");

        var IdMsVoucher = $("#IdMsVoucher").val();
        $("#IdMsVoucher_FormVoidPayment").val(IdMsVoucher).attr("readonly", "readonly");







    }
</script>