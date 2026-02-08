<div id="Form_ApprovePo" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ApprovePo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ApprovePo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-hashtag"></i></span>
                                    </div>
                                    <input type="text" class="form-control bg-secondary form-control-sm" id='IdPoHd_form_approve' spellcheck="false" readonly>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-truck-field"></i></span>
                                    </div>
                                    <input type="text" class="form-control bg-secondary form-control-sm" id='NmSupplier_form_approve' spellcheck="false" readonly>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-rupiah-sign"></i></span>
                                    </div>
                                    <input type="text" class="form-control bg-secondary form-control-sm" id='GrandTotalPoHd_form_approve' spellcheck="false" readonly>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="View_DetailItemsApprove">
                                        <label class="custom-control-label" for="View_DetailItemsApprove">View Detail Items</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailItems"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailItems" style="display:none" />

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="Switch_DetailTcApprove">
                                        <label class="custom-control-label" for="Switch_DetailTcApprove">View Terms and Condition</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailTcApprove"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTcApprove" style="display:none" />

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_form_approve" value="true" required>
                                        <label class="form-check-label" for="CheckDulu_form_approve">
                                            <i class="fa-solid fa-triangle-exclamation text-warning"></i>
                                            <quote class="text-warning">
                                                Click untuk approval. PO yang sudah diapprove dapat langsung dikirimkan ke supplier.
                                            </quote>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" rows="2" required id="AlasanTolak" spellcheck="false" placeholder="Masukan alasan tolak disini"></textarea>
                                </div>
                            </div>
                        </div>

                        <input type="number" id='IdProject_form_approve' readonly hidden>
                        <input type="text" id='NmProject_form_approve' readonly hidden>
                        <input type="text" id='PakaiRapDefault_form_approve' readonly hidden>


                    </div>

                    <button type="reset" id="BtnReset_ApprovePo"></button>

                    <div class="modal-footer">
                        <div id="Loading_ApprovePo">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnSave_RejectOd" class="btn btn-danger btn-xs col-2">Reject</button>
                        <button type="button" id="BtnClose_ApprovePo" class="btn btn-secondary btn-xs col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApprovePo" class="btn btn-success btn-xs col-2">Approve</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- View Detail Items -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#View_DetailItemsApprove").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi_DetailItems = 1;
                var IdPoHd_form_approve = $('#IdPoHd_form_approve').val();
                var IdProject_form_approve = $('#IdProject_form_approve').val();
            } else {
                var NilaiValidasi_DetailItems = 0;
            }

            $("#loaderIcon-DetailItems").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/DetailItems.php',
                data: 'NilaiValidasi_DetailItems=' + NilaiValidasi_DetailItems + '&IdPoHd_form_approve=' + IdPoHd_form_approve + '&IdProject=' + IdProject_form_approve,
                success: function(data) {

                    $("#DetailItems").html(data);
                    $("#loaderIcon-DetailItems").hide();
                }
            });
        });
    });
</script>

<!-- View Tc -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#Switch_DetailTcApprove").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi_DetailTc = 1;
                var IdPoHd_DetailTc = $('#IdPoHd_form_approve').val();
            } else {
                var NilaiValidasi_DetailTc = 0;
            }

            $("#loaderIcon-DetailTcApprove").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/DetailTc.php',
                data: 'NilaiValidasi_DetailTc=' + NilaiValidasi_DetailTc + '&IdPoHd_DetailTc=' + IdPoHd_DetailTc,
                success: function(data) {

                    $("#DetailTcApprove").html(data);
                    $("#loaderIcon-DetailTcApprove").hide();
                }
            });
        });
    });
</script>