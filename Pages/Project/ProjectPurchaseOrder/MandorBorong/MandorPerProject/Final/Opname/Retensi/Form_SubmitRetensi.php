<div id="Form_SubmitRetensi" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_SubmitRetensi"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_SubmitRetensi" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input class="form-control form-control-sm border-warning" type="text" value="RETENSI">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input class="form-control form-control-sm" id="IdSpkUpahHd_DefaultFormSubmitRetensi" type="text">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input class="form-control form-control-sm" id="IdOpnameUpahHd_FormSubmitRetensi" type="text">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatSubmitRetensi">
                                        <label class="custom-control-label" for="LihatSubmitRetensi">View Detail</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailRetensiSubmit"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailRetensiSubmit" style="display:none" />

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <i class="text-warning">Dengan submit data ini, anda akan mengirimkan task ke PM</i>
                                </div>
                            </div>
                        </div>

                    </div>




                    <input type="number" id='IdProjectDefault_DefaultFormSubmitRetensi' readonly hidden>
                    <input type="text" id="CatatanHd_FormSubmitRetensi" readonly hidden>
                    <input type="text" id="NmProjectDefault_FormSubmitRetensi" readonly hidden>
                    <input type="text" id="TelegramNotif_FormSubmitRetensi" readonly hidden>

                    <button type="reset" id="BtnReset_SubmitRetensi"></button>

                    <div class="modal-footer">
                        <div id="Loading_SubmitRetensi">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_SubmitRetensi" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_SubmitRetensi" class="btn btn-primary btn-xs col-3">Submit</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch detail -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#LihatSubmitRetensi").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdProjectDefault_FormAddRetensi = $('#IdProjectDefault_DefaultFormSubmitRetensi').val();
                var IdSpkUpahHdDefault_FormAddRetensi = $('#IdSpkUpahHd_DefaultFormSubmitRetensi').val();
                var TabWindowDefault_FormAddRetensi = 0;
                var UpahMaxPayOff_FormAddRetensi = 0;
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailRetensiSubmit").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Retensi/DetailRetensi.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdProjectDefault_FormAddRetensi=' + IdProjectDefault_FormAddRetensi + '&IdSpkUpahHdDefault_FormAddRetensi=' + IdSpkUpahHdDefault_FormAddRetensi + '&TabWindowDefault_FormAddRetensi=' + TabWindowDefault_FormAddRetensi + '&UpahMaxPayOff_FormAddRetensi=' + UpahMaxPayOff_FormAddRetensi,
                success: function(data) {

                    $("#DetailRetensiSubmit").html(data);
                    $("#loaderIcon-DetailRetensiSubmit").hide();
                }
            });
        });
    });
</script>