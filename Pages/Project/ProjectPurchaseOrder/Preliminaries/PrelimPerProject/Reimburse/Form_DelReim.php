<div id="Form_DelReim" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelReim"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelReim" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class='form-group'>
                                    <label class="small">Doc No</label>
                                    <input type="text" id="IdPrelimReqHd_FormDelReim" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class='form-group'>
                                    <label class="small">Date</label>
                                    <input type="text" id="TglReim_FormDelReim" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class='form-group'>
                                    <label class="small">Amount</label>
                                    <input type="text" id="TotalReim_FormDelReim" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class='form-group'>
                                    <textarea class="form-control form-control-sm" id="Keterangan_FormDelReim"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="Validasi_DelReim">
                                        <label class="custom-control-label" for="Validasi_DelReim">Lihat Detail</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="Detail_DelReim"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-PostReim" style="display:none" />



                    </div>



                    <input type="number" id="IdProjectDefault_FormDelReim" hidden readonly>
                    <input type="number" id="Tipe_FormDelReim" hidden readonly>
                    <input type="number" id="IdTaskHdInduk_FormDelReim" hidden readonly>

                    <button type="reset" id="BtnReset_DelReim"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelReim">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelReim" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelReim" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#Validasi_DelReim").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdPrelimReqHd_Form = $('#IdPrelimReqHd_FormDelReim').val();
                var IdProjectDefault_Form = $('#IdProjectDefault_FormDelReim').val();
                var Tipe_Form = $('#Tipe_FormDelReim').val();
                var Keterangan_Form = $('#Keterangan_FormDelReim').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DelReim").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Preliminaries/PrelimPerProject/Reimburse/Detail_SubmitReim.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdPrelimReqHd_Form=' + IdPrelimReqHd_Form + '&IdProjectDefault_Form=' + IdProjectDefault_Form + '&Tipe_Form=' + Tipe_Form + '&Keterangan_Form=' + Keterangan_Form,
                success: function(data) {

                    $("#Detail_DelReim").html(data);
                    $("#loaderIcon-DelReim").hide();
                }
            });
        });
    });
</script>