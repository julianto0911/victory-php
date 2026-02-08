<div id="Form_AddRetensi" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-purple">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddRetensi"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddRetensi" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">SPK No</label>
                                    <input type="text" id="IdSpkUpahHdDefault_FormAddRetensi" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailRetensi">
                                        <label class="custom-control-label" for="LihatDetailRetensi">View Detail</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailRetensi"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailRetensi" style="display:none" />
                    </div>

                    <button type="reset" id="BtnReset_AddRetensi"></button>

                    <input type="number" id='IdProjectDefault_FormAddRetensi' readonly hidden>
                    <input type="text" id='TabWindowDefault_FormAddRetensi' readonly hidden>
                    <input type="number" id='UpahMaxPayOff_FormAddRetensi' readonly hidden>
                    <input type="text" id="NmProjectDefault_FormAddRetensi" readonly hidden>
                    <input type="text" id="TelegramNotif_FormAddRetensi" readonly hidden>

                    <div class="modal-footer">
                        <div id="Loading_AddRetensi">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddRetensi" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddRetensi" class="btn bg-purple btn-xs col-3">Request</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch detail -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#LihatDetailRetensi").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdProjectDefault_FormAddRetensi = $('#IdProjectDefault_FormAddRetensi').val();
                var IdSpkUpahHdDefault_FormAddRetensi = $('#IdSpkUpahHdDefault_FormAddRetensi').val();
                var TabWindowDefault_FormAddRetensi = $('#TabWindowDefault_FormAddRetensi').val();
                var UpahMaxPayOff_FormAddRetensi = $('#UpahMaxPayOff_FormAddRetensi').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailRetensi").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Retensi/DetailRetensi.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdProjectDefault_FormAddRetensi=' + IdProjectDefault_FormAddRetensi + '&IdSpkUpahHdDefault_FormAddRetensi=' + IdSpkUpahHdDefault_FormAddRetensi + '&TabWindowDefault_FormAddRetensi=' + TabWindowDefault_FormAddRetensi + '&UpahMaxPayOff_FormAddRetensi=' + UpahMaxPayOff_FormAddRetensi,
                success: function(data) {

                    $("#DetailRetensi").html(data);
                    $("#loaderIcon-DetailRetensi").hide();
                }
            });
        });
    });
</script>