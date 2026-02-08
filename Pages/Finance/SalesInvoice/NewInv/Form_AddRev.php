<div id="Form_AddRev" class="modal fade">
    <div class="modal-dialog modal-xxl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddRev"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddRev" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <label for="IdInvHd_FormAddRev" class="col-sm col-form-label text-muted">Invoice No</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="IdInvHd_FormAddRev">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="ValidasiStep1">
                                        <label class="custom-control-label" for="ValidasiStep1">Step 1</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailStep1"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailStep1" style="display:none" />

                        <input type="text" id="AsalTransaksi_FormAddRev" hidden readonly>

                        <button type="reset" id="BtnReset_AddRev"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddRev">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AddRev" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddRev" class="btn btn-warning btn-xs col-4">Save</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- switch Mode -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#ValidasiStep1").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasiStep1 = 1;
                var IdInvHd_FormAddRev = $('#IdInvHd_FormAddRev').val();
                var AsalTransaksi_FormAddRev = $('#AsalTransaksi_FormAddRev').val();
            } else {
                var NilaiValidasiStep1 = 0;
            }

            $("#loaderIcon-DetailStep1").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Finance/SalesInvoice/NewInv/Detail_Rev_Step1.php',
                data: 'NilaiValidasiStep1=' + NilaiValidasiStep1 + '&IdInvHd_FormAddRev=' + IdInvHd_FormAddRev + '&AsalTransaksi_FormAddRev=' + AsalTransaksi_FormAddRev,
                success: function(data) {

                    $("#DetailStep1").html(data);
                    $("#loaderIcon-DetailStep1").hide();
                }
            });
        });
    });
</script>

<style>
    .modal-xxl {
        max-width: 98% !important;
        /* atau 100% jika perlu full */
    }
</style>