<div id="Form_MatchPay" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_MatchPay"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_MatchPay" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Project</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmProjectDefault_FormMatchPay">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Document No</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdSpkUpahHd_FormMatchPay">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Vendor Name</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmMandor_FormMatchPay">
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="SwichCekTransMatch">
                                        <label class="custom-control-label" for="SwichCekTransMatch">Check Transaction</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailCekTransMatch"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCekTransMatch" style="display:none" />

                    </div>

                    <input type="number" id="IdProjectDefault_FormMatchPay" readonly hidden>
                    <input type="number" id="IdTaskHd_FormMatchPay" readonly value="0" hidden>
                    <input type="text" id="AsalTransaksi_FormMatchPay" readonly hidden>
                    <input type="text" id="TelegramNotif_FormMatchPay" readonly hidden>
                    <input type="text" id="IdMandor_FormMatchPay" readonly hidden> <!-- id supplier -->

                    <input type="number" id="IdPayment_FormMatchPay" readonly hidden>


                    <button type="reset" id="BtnReset_MatchPay"></button>

                    <div class="modal-footer">
                        <div id="Loading_MatchPay">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_MatchPay" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_MatchPay" class="btn btn-warning btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch DetailCekTransMatch -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#SwichCekTransMatch").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdSpkUpahHd_FormMatchPay = $('#IdSpkUpahHd_FormMatchPay').val();
                var IdProjectDefault_FormMatchPay = $('#IdProjectDefault_FormMatchPay').val();
                var IdTaskHd_FormMatchPay = $('#IdTaskHd_FormMatchPay').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailCekTransMatch").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Finance/Matching/DetailMatching.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_FormMatchPay=' + IdSpkUpahHd_FormMatchPay + '&IdProjectDefault_FormMatchPay=' + IdProjectDefault_FormMatchPay + '&IdTaskHd_FormMatchPay=' + IdTaskHd_FormMatchPay,
                success: function(data) {

                    $("#DetailCekTransMatch").html(data);
                    $("#loaderIcon-DetailCekTransMatch").hide();
                }
            });
        });
    });
</script>