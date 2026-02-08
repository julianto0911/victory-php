<div class="card">
    <div class="card-header card-outline card-success">
        <h3 class="card-title text-sm">Setting</h3>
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
                //RUBAH BANK TRANSAKSI YG BELUM DIBAYAR

                if ($StatusNcbHd_Index == 'c') {
                    echo '<a data-toggle="modal" data-target="#Form_RubahBank" onclick="RubahBank();" class="btn btn-xs col-sm btn-default form-group"><i class="fa-solid fa-square-check text-success"></i> Change source of fund</a>';
                } else {
                    echo '<a class="btn btn-xs col-sm btn-default disabled form-group"><i class="fa-solid fa-square-check text-danger"></i> Change source of fund</a>';
                }


                //BUKA TRANSAKTI YG SUDAH DI POSTED
                if ($StatusNcbHd_Index == 'c') {
                    echo '<a data-toggle="modal" data-target="#Form_Reopen" onclick="Reopen();" class="btn btn-xs col-sm btn-default form-group"><i class="fa-solid fa-square-check text-success"></i> Reopen this transaction</a>';
                } else {
                    echo '<a class="btn btn-xs col-sm btn-default disabled form-group"><i class="fa-solid fa-square-check text-danger"></i> Reopen this transaction</a>';
                }

                //JIKA TRAKSAKSI SUDAH COMPLETE
                if ($StatusNcbHd_Index == 'e') {
                    echo '<a data-toggle="modal" data-target="#Form_ReopenComplete" onclick="ReopenComplete();" class="btn btn-xs col-sm btn-default form-group"><i class="fa-solid fa-square-check text-success"></i> Void Completed Transaction</a>';
                } else {
                    echo '<a class="btn btn-xs col-sm btn-default disabled form-group"><i class="fa-solid fa-square-check text-danger"></i> Void Completed Transaction</a>';
                }

                ?>
            </div>
        </div>
    </div>
</div>


<!-- change source of fund -->
<script>
    function RubahBank() {
        $("#PesanError_RubahBank, #BtnReset_RubahBank, #Loading_RubahBank").hide();
        $("#ModalTitle_RubahBank").html("Void : Changing Source of fund");
        $('#Form_RubahBank').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdNcbHd = $("#IdNcbHd").val();
        $("#IdNcbHd_FormRubahBank").val(IdNcbHd).attr("readonly", "readonly");


        var IdMsVoucher = $("#IdMsVoucher").val();
        $("#IdMsVoucher_FormRubahBank").val(IdMsVoucher).attr("readonly", "readonly");


        var StatusNcbHd_Index = $("#StatusNcbHd_Index").val();
        $("#StatusNcbHd_Index_FormRubahBank").val(StatusNcbHd_Index).attr("readonly", "readonly");

        var CashBank_Index = $("#CashBank_Index").val();
        $("#CashBank_Index_FormRubahBank").val(CashBank_Index).attr("readonly", "readonly");

        var IdCashBankDetail_Index = $("#IdCashBankDetail_Index").val();
        $("#IdCashBankDetail_FormRubahBank").val(IdCashBankDetail_Index).attr("readonly", "readonly");


        var TipeTransHd = $("#TipeTransHd").val();
        $("#TipeTransHd_FormRubahBank").val(TipeTransHd).attr("readonly", "readonly");

    }
</script>

<!-- Reopen the transaction -->
<script>
    function Reopen() {
        $("#PesanError_Reopen, #BtnReset_Reopen, #Loading_Reopen").hide();
        $("#ModalTitle_Reopen").html("Void : Reopen this transaction");
        $('#Form_Reopen').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdNcbHd = $("#IdNcbHd").val();
        $("#IdNcbHd_FormReopen").val(IdNcbHd).attr("readonly", "readonly");


        var IdMsVoucher = $("#IdMsVoucher").val();
        $("#IdMsVoucher_FormReopen").val(IdMsVoucher).attr("readonly", "readonly");


        var StatusNcbHd_Index = $("#StatusNcbHd_Index").val();
        $("#StatusNcbHd_Index_FormReopen").val(StatusNcbHd_Index).attr("readonly", "readonly");

        var CashBank_Index = $("#CashBank_Index").val();
        $("#CashBank_Index_FormReopen").val(CashBank_Index).attr("readonly", "readonly");

        var IdCashBankDetail_Index = $("#IdCashBankDetail_Index").val();
        $("#IdCashBankDetail_FormReopen").val(IdCashBankDetail_Index).attr("readonly", "readonly");

        var TipeTransHd = $("#TipeTransHd").val();
        $("#TipeTransHd_FormReopen").val(TipeTransHd).attr("readonly", "readonly");

        var IdMsVoucher = $("#IdMsVoucher").val();
        $("#IdMsVoucher_FormReopen").val(IdMsVoucher).attr("readonly", "readonly");



    }
</script>

<!-- ReopenComplete -->
<script>
    function ReopenComplete() {
        $("#PesanError_ReopenComplete, #BtnReset_ReopenComplete, #Loading_ReopenComplete").hide();
        $("#ModalTitle_ReopenComplete").html("Void Completed Transactions");
        $('#Form_ReopenComplete').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdNcbHd = $("#IdNcbHd").val();
        $("#IdNcbHd_FormReopenComplete").val(IdNcbHd).attr("readonly", "readonly");

        var IdMsVoucher = $("#IdMsVoucher").val();
        $("#IdMsVoucher_FormReopenComplete").val(IdMsVoucher).attr("readonly", "readonly");

        var StatusNcbHd_Index = $("#StatusNcbHd_Index").val();
        $("#StatusNcbHd_Index_FormReopenComplete").val(StatusNcbHd_Index).attr("readonly", "readonly");

        var CashBank_Index = $("#CashBank_Index").val();
        $("#CashBank_Index_FormReopenComplete").val(CashBank_Index).attr("readonly", "readonly");

        var IdCashBankDetail_Index = $("#IdCashBankDetail_Index").val();
        $("#IdCashBankDetail_FormReopenComplete").val(IdCashBankDetail_Index).attr("readonly", "readonly");


        var TipeTransHd = $("#TipeTransHd").val();
        $("#TipeTransHd_FormReopenComplete").val(TipeTransHd).attr("readonly", "readonly");


        //Void Prop
        var InputBy_view = $("#InputBy_view").val();
        $("#InputByDba_FormReopenComplete").val(InputBy_view).attr("readonly", "readonly");


        var PostBy_view = $("#PostBy_view").val();
        $("#PostByDba_FormReopenComplete").val(PostBy_view).attr("readonly", "readonly");


    }
</script>