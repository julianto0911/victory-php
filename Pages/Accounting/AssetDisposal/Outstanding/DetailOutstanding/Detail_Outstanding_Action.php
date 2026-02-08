<div class="card card-primary">
    <div class="card-header py-2 px-3 d-flex align-items-center">
        <h3 class="card-title text-sm mb-0">Action</h3>
        <div class="card-tools ml-auto d-flex">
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

    <div class="card-body" style="height: 350px;">
        <?php

        //button
        if ($StatusDisposalHd == 'b') {
            echo '
                <div class="row mb-2">
                    <a data-toggle="modal" data-target="#Form_AddAction" onclick="AddAction();" class="btn btn-primary btn-xs col-3 mr-1">Add</a>
                    <a data-toggle="modal" data-target="#Form_RejectOutstanding" onclick="RejectOutstanding();" class="btn btn-danger btn-xs col-3">Reject Req</a>
                </div>

                <div class="row mt-4">
                    <i>No action recorded</i>
                </div>
            ';
        } else if ($StatusDisposalHd == 'c') {
            //<a data-toggle="modal" data-target="#Form_EditAction" onclick="EditAction();" class="btn btn-outline-warning btn-xs col-3 mr-1">Edit</a>
            echo '
                <div class="row mb-2">
                    <a data-toggle="modal" data-target="#Form_DelAction" onclick="DelAction();" class="btn btn-outline-danger btn-xs col-3 mr-1">Del</a>
                    <a data-toggle="modal" data-target="#Form_SubmitAction" onclick="SubmitAction();" class="btn btn-primary btn-xs col-3 mr-1">Submit</a>
                </div>
            ';
        } else if ($StatusDisposalHd == 'd') {
            echo '
                <div class="row mb-2">
                    <a data-toggle="modal" data-target="#Form_UnsubmitAction" onclick="UnsubmitAction();" class="btn btn-outline-primary btn-xs col-3 mr-1">Unsubmit</a>
                    <a data-toggle="modal" data-target="#Form_PostingAction" onclick="PostingAction();" class="btn bg-fuchsia btn-xs col-3">Posting</a>
                </div>
            ';
        }

        //isi data
        if ($StatusDisposalHd == 'c' or $StatusDisposalHd == 'd' or $StatusDisposalHd == 'e' or $StatusDisposalHd == 'f') {
            if ($StatusDisposalHd == 'e' or $StatusDisposalHd == 'f') {
                echo '
                        <div class="row mt-3 hover-row mb-2">
                            <div class="col-4 text-muted">
                                Transaction No
                            </div>
                            <div class="col text-center">
                                :
                            </div>
                            <div class="col-7 text-right">
                                ' . $NoTransaksiFinal . '
                            </div>
                        </div>
                    ';
            }

            echo '
                <div class="row mb-2 hover-row mb-2">
                    <div class="col-4 text-muted">
                        Disposal Date
                    </div>
                    <div class="col text-center">
                        :
                    </div>
                    <div class="col-7 text-right">
                        ' . DateToIndo($AccTglDisposal) . '
                    </div>
                </div>

                <div class="row mb-2 hover-row">
                    <div class="col-4 text-muted ">
                        Categories
                    </div>
                    <div class="col text-center">
                        :
                    </div>
                    <div class="col-7 text-right">
                        ' . $AccActionKata . '
                    </div>
                </div>

                <div class="row mb-2 hover-row">
                    <div class="col-4 text-muted">
                        Remark
                    </div>
                    <div class="col text-center">
                        :
                    </div>
                    <div class="col-7 text-right">
                        ' . $AccRemark . '
                    </div>
                </div>

                <div class="row mb-2 hover-row">
                    <div class="col-4 text-muted">
                        Input By
                    </div>
                    <div class="col text-center ">
                        :
                    </div>
                    <div class="col-7 text-right">
                        ' . $AccInputBy . '  @' . $AccInputDate . '
                    </div>
                </div>

                <div class="row mb-2 hover-row">
                    <div class="col">
                        <hr style="border: none; border-top: 1px solid #ffeeba; transform: scaleY(0.3); margin: 0px 0;">
                    </div>
                </div>

                <div class="row mb-2 hover-row">
                    <div class="col-4 text-muted">
                        DPP
                    </div>
                    <div class="col text-center">
                        :
                    </div>
                    <div class="col-7 text-right">
                        ' . number_format($DppFull, 2) . '
                    </div>
                </div>

                <div class="row mb-2 hover-row">
                    <div class="col-4 text-muted">
                        DPP Nilai Lain
                    </div>
                    <div class="col text-center">
                        :
                    </div>
                    <div class="col-7 text-right">
                        ' . number_format($DppLain, 2) . '
                    </div>
                </div>

                <div class="row mb-2 hover-row">
                    <div class="col-4 text-muted">
                        ' . $KetPpn . '
                    </div>
                    <div class="col text-center">
                        :
                    </div>
                    <div class="col-7 text-right">
                        ' . number_format($NilaiPpn, 2) . '
                    </div>
                </div>

                <div class="row mb-2 hover-row">
                    <div class="col-4 text-muted">
                        Net Amount
                    </div>
                    <div class="col text-center">
                        :
                    </div>
                    <div class="col-7 text-right">
                        ' . number_format($NetAmount, 2) . '
                    </div>
                </div>
            ';
        } else if ($StatusDisposalHd == 'r') {
            echo '
                <div class="row mt-3 hover-row mb-3">
                    <div class="col">
                        <i class="fa-solid fa-circle-info text-warning"></i> This request has been rejected
                    </div>
                </div>

                <div class="row mb-2 hover-row">
                    <div class="col-4 text-muted ">
                        Reason for rejection
                    </div>
                    <div class="col text-center">
                        :
                    </div>
                    <div class="col-7 text-right">
                        ' . $AlasanReject . '
                    </div>
                </div>

                <div class="row mb-2 hover-row">
                    <div class="col-4 text-muted ">
                        Rejected By
                    </div>
                    <div class="col text-center">
                        :
                    </div>
                    <div class="col-7 text-right">
                        ' . $RejectBy . ' @ ' . $RejectDate . '
                    </div>
                </div>
            ';
        }

        ?>

    </div>
</div>

<!-- add action -->
<script>
    function AddAction() {
        $("#PesanError_AddAction, #BtnReset_AddAction, #Loading_AddAction").hide();
        $("#ModalTitle_AddAction").html("Add Action");
        $('#Form_AddAction').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdDisposalHd_view = $("#IdDisposalHd_view").val();
        $("#IdDisposalHd_FormAction").val(IdDisposalHd_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormAction").val(TabWindow_view).attr("readonly", "readonly");

        //coentent
        var TanggalPenyusutanAkhirGlobal_view = $("#TanggalPenyusutanAkhirGlobal_view").val();
        $("#TanggalPenyusutanAkhirGlobal_FormAction").val(TanggalPenyusutanAkhirGlobal_view).attr("readonly", "readonly");

        $("#NilaiJual_FormAction").attr("readonly", "readonly");
        $("#NilaiPpn_FormAction").attr("readonly", "readonly");
        $("#DppLain_FormAction").attr("readonly", "readonly");
    }
</script>

<!-- Del action -->
<script>
    function DelAction() {
        $("#PesanError_DelAction, #BtnReset_DelAction, #Loading_DelAction").hide();
        $("#ModalTitle_DelAction").html("Del Action");
        $('#Form_DelAction').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdDisposalHd_view = $("#IdDisposalHd_view").val();
        $("#IdDisposalHd_FormDelAction").val(IdDisposalHd_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormDelAction").val(TabWindow_view).attr("readonly", "readonly");

    }
</script>

<!-- edit action -->
<script>
    function EditAction() {
        $("#PesanError_EditAction, #BtnReset_EditAction, #Loading_EditAction").hide();
        $("#ModalTitle_EditAction").html("Edit Action");
        $('#Form_EditAction').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdDisposalHd_view = $("#IdDisposalHd_view").val();
        $("#IdDisposalHd_FormEditAction").val(IdDisposalHd_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormEditAction").val(TabWindow_view).attr("readonly", "readonly");

        //coentent
        var TanggalPenyusutanAkhirGlobal_view = $("#TanggalPenyusutanAkhirGlobal_view").val();
        $("#TanggalPenyusutanAkhirGlobal_FormEditAction").val(TanggalPenyusutanAkhirGlobal_view).attr("readonly", "readonly");

        var AccTglDisposal_view = $("#AccTglDisposal_view").val();
        $("#TglDisposal_FormEditAction").val(AccTglDisposal_view);

        var AccAction_view = $("#AccAction_view").val();
        $("#AccAction_FormEditAction").val(AccAction_view);

        var AccRemark_view = $("#AccRemark_view").val();
        $("#AccRemark_FormEditAction").val(AccRemark_view);

    }
</script>

<!-- Submit action -->
<script>
    function SubmitAction() {
        $("#PesanError_SubmitAction, #BtnReset_SubmitAction, #Loading_SubmitAction").hide();
        $("#ModalTitle_SubmitAction").html("Submit Action");
        $('#Form_SubmitAction').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdDisposalHd_view = $("#IdDisposalHd_view").val();
        $("#IdDisposalHd_FormSubmitAction").val(IdDisposalHd_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormSubmitAction").val(TabWindow_view).attr("readonly", "readonly");

        //content
        var BookValue_view = $("#BookValue_view").val();
        $("#BookValue_FormSubmitAction").val(BookValue_view).attr("readonly", "readonly");

        var HargaPerolehan_view = $("#HargaPerolehan_view").val();
        $("#HargaPerolehan_FormSubmitAction").val(HargaPerolehan_view).attr("readonly", "readonly");

        var IdProjectOwner_view = $("#IdProjectOwner_view").val();
        $("#IdProjectOwner_FormSubmitAction").val(IdProjectOwner_view).attr("readonly", "readonly");

        var Coa_AkumPenyusutan_view = $("#Coa_AkumPenyusutan_view").val();
        $("#Coa_AkumPenyusutan_FormSubmitAction").val(Coa_AkumPenyusutan_view).attr("readonly", "readonly");

        var TotalAkumulasiPenyusutan_view = $("#TotalAkumulasiPenyusutan_view").val();
        $("#TotalAkumulasiPenyusutan_FormSubmitAction").val(TotalAkumulasiPenyusutan_view).attr("readonly", "readonly");

        var Coa_Aktiva_view = $("#Coa_Aktiva_view").val();
        $("#Coa_Aktiva_FormSubmitAction").val(Coa_Aktiva_view).attr("readonly", "readonly");

        var AccTglDisposalPakai_view = $("#AccTglDisposalPakai_view").val();
        $("#AccTglDisposalPakai_FormSubmitAction").val(AccTglDisposalPakai_view).attr("readonly", "readonly");

    }
</script>

<!-- UnSubmit action -->
<script>
    function UnsubmitAction() {
        $("#PesanError_UnsubmitAction, #BtnReset_UnsubmitAction, #Loading_UnsubmitAction").hide();
        $("#ModalTitle_UnsubmitAction").html("Unsubmit Action");
        $('#Form_UnsubmitAction').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdDisposalHd_view = $("#IdDisposalHd_view").val();
        $("#IdDisposalHd_FormUnsubmitAction").val(IdDisposalHd_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormUnsubmitAction").val(TabWindow_view).attr("readonly", "readonly");

        //CONTENT
        var IdProjectOwner_view = $("#IdProjectOwner_view").val();
        $("#IdProjectOwner_FormUnsubmitAction").val(IdProjectOwner_view).attr("readonly", "readonly");

    }
</script>


<!-- Posting action -->
<script>
    function PostingAction() {
        $("#PesanError_PostingAction, #BtnReset_PostingAction, #Loading_PostingAction").hide();
        $("#ModalTitle_PostingAction").html("Posting Action");
        $('#Form_PostingAction').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdDisposalHd_view = $("#IdDisposalHd_view").val();
        $("#IdDisposalHd_FormPostingAction").val(IdDisposalHd_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormPostingAction").val(TabWindow_view).attr("readonly", "readonly");

        //content
        var IdProjectOwner_view = $("#IdProjectOwner_view").val();
        $("#IdProjectOwner_FormPostingAction").val(IdProjectOwner_view).attr("readonly", "readonly");

        var AccTglDisposalPakai_view = $("#AccTglDisposalPakai_view").val();
        $("#AccTglDisposalPakai_FormPostingAction").val(AccTglDisposalPakai_view).attr("readonly", "readonly");


    }
</script>


<!-- reject -->
<script>
    function RejectOutstanding() {
        $("#PesanError_RejectOutstanding, #BtnReset_RejectOutstanding, #Loading_RejectOutstanding").hide();
        $("#ModalTitle_RejectOutstanding").html("Reject Request");
        $('#Form_RejectOutstanding').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdDisposalHd_view = $("#IdDisposalHd_view").val();
        $("#IdDisposalHd_FormReject").val(IdDisposalHd_view).attr("readonly", "readonly");

        var TabWindow_view = $("#TabWindow_view").val();
        $("#TabWindow_FormReject").val(TabWindow_view).attr("readonly", "readonly");
    }
</script>