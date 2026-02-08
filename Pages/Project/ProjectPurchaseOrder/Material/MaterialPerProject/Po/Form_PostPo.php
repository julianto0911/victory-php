<div id="Form_PostPo" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostPo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostPo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-hashtag"></i></span>
                                    </div>
                                    <input type="text" class="form-control bg-secondary form-control-sm" id='IdPoHd_form_posting' spellcheck="false" readonly>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-truck-field"></i></span>
                                    </div>
                                    <input type="text" class="form-control bg-secondary form-control-sm" id='NmSupplier_form_posting' spellcheck="false" readonly>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-rupiah-sign"></i></span>
                                    </div>
                                    <input type="text" class="form-control bg-secondary form-control-sm" id='GrandTotalPoHd_form_posting' spellcheck="false" readonly>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="View_DetailItems">
                                        <label class="custom-control-label" for="View_DetailItems">View Detail Items</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailItemsPosting"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailItemsPosting" style="display:none" />

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="Switch_DetailTc">
                                        <label class="custom-control-label" for="Switch_DetailTc">View Terms and Condition</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailTc"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTc" style="display:none" />


                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDulu_form_posting" value="true" required>
                                        <label class="form-check-label" for="CheckDulu_form_posting">
                                            <i class="fa-solid fa-triangle-exclamation text-warning"></i>
                                            <quote class="text-warning"> PO yang sudah diposting tidak dapat dirubah kembali.</quote>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="number" id='IdProject_form_posting' readonly hidden>
                        <input type="text" id='NmProject_form_posting' readonly hidden>
                        <input type="text" id='PakaiRapDefault_form_posting' readonly hidden>



                    </div>

                    <button type="reset" id="BtnReset_PostPo"></button>

                    <div class="modal-footer">
                        <div id="Loading_PostPo">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_PostPo" class="btn btn-secondary btn-xs col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_PostPo" class="btn bg-primary btn-xs col-2">Submit</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- View Detail Items -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#View_DetailItems").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi_DetailItems = 1;
                var IdPoHd_form_posting = $('#IdPoHd_form_posting').val();
                var IdProject_form_posting = $('#IdProject_form_posting').val();
            } else {
                var NilaiValidasi_DetailItems = 0;
            }

            $("#loaderIcon-DetailItemsPosting").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/DetailItems.php',
                data: 'NilaiValidasi_DetailItems=' + NilaiValidasi_DetailItems + '&IdPoHd_form_approve=' + IdPoHd_form_posting + '&IdProject=' + IdProject_form_posting,
                success: function(data) {

                    $("#DetailItemsPosting").html(data);
                    $("#loaderIcon-DetailItemsPosting").hide();
                }
            });
        });
    });
</script>

<!-- View Tc -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#Switch_DetailTc").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi_DetailTc = 1;
                var IdPoHd_DetailTc = $('#IdPoHd_form_posting').val();
            } else {
                var NilaiValidasi_DetailTc = 0;
            }

            $("#loaderIcon-DetailTc").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/DetailTc.php',
                data: 'NilaiValidasi_DetailTc=' + NilaiValidasi_DetailTc + '&IdPoHd_DetailTc=' + IdPoHd_DetailTc,
                success: function(data) {

                    $("#DetailTc").html(data);
                    $("#loaderIcon-DetailTc").hide();
                }
            });
        });
    });
</script>