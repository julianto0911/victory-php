<div id="Form_Matching" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Matching"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Matching" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Project</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmProject_FormMatching">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Document No</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdPoHd_FormMatching">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Vendor Name</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmSupplier_FormMatching">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Payment Term</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="PayTermKata_FormMatching">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="SwichCekTransMatching">
                                        <label class="custom-control-label" for="SwichCekTransMatching">Check Transaction</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailCekTransMatching"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCekTransMatching" style="display:none" />

                    </div>

                    <input type="number" id="IdProjectDefault_FormMatching" readonly hidden>
                    <!--<input type="number" id="IdTaskHd_FormMatching" readonly > -->
                    <input type="number" id="IdPaymentTerm_FormMatching" readonly hidden>
                    <input type="text" id="IdSupplier_FormMatching" readonly hidden>
                    <input type="text" id="IdMaterialPayment_FormMatching" readonly hidden>
                    <input type="text" id="FromMatchingData" readonly hidden value="Y">
                    <input type="number" id="IdFinInvTag_FormMatching" readonly hidden>
                    
                     <input type="number" id="IdTaskHd_FormMatching" readonly hidden>
                    
                    
                    


                    <button type="reset" id="BtnReset_Matching"></button>

                    <div class="modal-footer">
                        <div id="Loading_Matching">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_Matching" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_Matching" class="btn btn-warning btn-xs col-3">Process</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch DetailCekTrans -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#SwichCekTransMatching").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdPoHd_FormAddPay = $('#IdPoHd_FormMatching').val();
                var IdProjectDefault_FormAddPay = $('#IdProjectDefault_FormMatching').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailCekTransMatching").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Finance/Matching/Detail_Matching.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdPoHd_FormAddPay=' + IdPoHd_FormAddPay + '&IdProjectDefault_FormAddPay=' + IdProjectDefault_FormAddPay,
                success: function(data) {

                    $("#DetailCekTransMatching").html(data);
                    $("#loaderIcon-DetailCekTransMatching").hide();
                }
            });

        });
    });
</script>