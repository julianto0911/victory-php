<div id="Form_ViewReim" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ViewReim"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ViewReim" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class='form-group'>
                                    <label class="small">Doc No</label>
                                    <input type="text" id="IdPrelimReqHd_FormViewReim" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class='form-group'>
                                    <label class="small">Reimburse Date</label>
                                    <input type="text" id="TglReim_FormViewReim" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class='form-group'>
                                    <label class="small">Reimburse Amount</label>
                                    <input type="text" id="TotalReim_FormViewReim" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class='form-group'>
                                    <textarea class="form-control form-control-sm" id="Keterangan_FormViewReim"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="Validasi_ViewReim">
                                        <label class="custom-control-label" for="Validasi_ViewReim">Lihat Detail</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="Detail_ViewReim"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-PostReim" style="display:none" />



                    </div>



                    <input type="number" id="IdProjectDefault_FormViewReim" hidden readonly>
                    <input type="number" id="Tipe_FormViewReim" hidden readonly>

                    <button type="reset" id="BtnReset_ViewReim"></button>

                    <div class="modal-footer">
                        <div id="Loading_ViewReim" class="col-sm-5">
                            <b class='small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_ViewReim" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Close</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#Validasi_ViewReim").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdPrelimReqHd_Form = $('#IdPrelimReqHd_FormViewReim').val();
                var IdProjectDefault_Form = $('#IdProjectDefault_FormViewReim').val();
                var Tipe_Form = $('#Tipe_FormViewReim').val();
                var Keterangan_Form = $('#Keterangan_FormViewReim').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-ViewReim").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Reimburse/Detail_SubmitReim.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdPrelimReqHd_Form=' + IdPrelimReqHd_Form + '&IdProjectDefault_Form=' + IdProjectDefault_Form + '&Tipe_Form=' + Tipe_Form + '&Keterangan_Form=' + Keterangan_Form,
                success: function(data) {

                    $("#Detail_ViewReim").html(data);
                    $("#loaderIcon-ViewReim").hide();
                }
            });
        });
    });
</script>