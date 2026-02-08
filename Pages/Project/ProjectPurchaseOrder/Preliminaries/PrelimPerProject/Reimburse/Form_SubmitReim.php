<div id="Form_SubmitReim" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_SubmitReim"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_SubmitReim" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row">
                            <div class="col-sm">
                                <div class='form-group'>
                                    <label class="small">Type</label>
                                    <input type="text" id="NmTipe_FormSubmitReim" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class='form-group'>
                                    <label class="small">Doc No</label>
                                    <input type="text" id="IdPrelimReqHd_FormSubmitReim" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class='form-group'>
                                    <label class="small">Date</label>
                                    <input type="text" id="TglReim_FormSubmitReim" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class='form-group'>
                                    <label class="small">Amount</label>
                                    <input type="text" id="TotalReim_FormSubmitReim" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class='form-group'>
                                    <textarea class="form-control form-control-sm" id="Keterangan_FormSubmitReim"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="Validasi_SubmitReim">
                                        <label class="custom-control-label" for="Validasi_SubmitReim">Lihat Detail</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="Detail_SubmitReim"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-PostReim" style="display:none" />

                        <div class="row">
                            <div class="col-sm text-warning">
                                Note : <br>
                                Jika Topup, task akan diarahkan ke PM untuk meminta approval. <br>
                                Jika Reimburse, task akan diarahkan ke finance.
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProjectDefault_FormSubmitReim" hidden readonly>
                    <input type="number" id="Tipe_FormSubmitReim" hidden readonly>
                    <input type="number" id="IdTaskHdInduk_FormSubmitReim" hidden readonly>


                    <button type="reset" id="BtnReset_SubmitReim"></button>

                    <div class="modal-footer">
                        <div id="Loading_SubmitReim">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_SubmitReim" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_SubmitReim" class="btn btn-info btn-sm col-3">Submit</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#Validasi_SubmitReim").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdPrelimReqHd_Form = $('#IdPrelimReqHd_FormSubmitReim').val();
                var IdProjectDefault_Form = $('#IdProjectDefault_FormSubmitReim').val();
                var Tipe_Form = $('#Tipe_FormSubmitReim').val();
                var Keterangan_Form = $('#Keterangan_FormSubmitReim').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DelReim").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Reimburse/Detail_SubmitReim.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdPrelimReqHd_Form=' + IdPrelimReqHd_Form + '&IdProjectDefault_Form=' + IdProjectDefault_Form + '&Tipe_Form=' + Tipe_Form + '&Keterangan_Form=' + Keterangan_Form,
                success: function(data) {

                    $("#Detail_SubmitReim").html(data);
                    $("#loaderIcon-DelReim").hide();
                }
            });
        });
    });
</script>