<div id="Form_AddPay" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddPay"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddPay" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Project</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmProject_FormAddPay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Document No</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdPoHd_FormAddPay">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Vendor Name</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmSupplier_FormAddPay">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Payment Term</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="PayTermKata_FormAddPay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="SwichCekTrans">
                                        <label class=" custom-control-label" for="SwichCekTrans">Check Transaction</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailCekTrans"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCekTrans" style="display:none" />

                    </div>

                    <input type="number" id="IdProjectDefault_FormAddPay" readonly hidden>
                    <input type="number" id="IdTaskHd_FormAddPay" readonly hidden>
                    <input type="number" id="IdPaymentTerm_FormAddPay" readonly hidden>
                    <input type="text" id="IdSupplier_FormAddPay" readonly hidden>

                    <input type="text" id="KoefDpp_FormAddPay" readonly hidden>


                    <button type="reset" id="BtnReset_AddPay"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddPay">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddPay" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddPay" class="btn btn-warning btn-sm col-3">Add Payment</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch DetailCekTrans -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#SwichCekTrans").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdPoHd_FormAddPay = $('#IdPoHd_FormAddPay').val();
                var IdProjectDefault_FormAddPay = $('#IdProjectDefault_FormAddPay').val();
                //var KoefDpp_FormAddPay = $('#KoefDpp_FormAddPay').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailCekTrans").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Finance/Detail_Pay.php',
                //data: 'NilaiValidasi=' + NilaiValidasi + '&IdPoHd_FormAddPay=' + IdPoHd_FormAddPay + '&IdProjectDefault_FormAddPay=' + IdProjectDefault_FormAddPay + '&KoefDpp_FormAddPay=' + KoefDpp_FormAddPay,
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdPoHd_FormAddPay=' + IdPoHd_FormAddPay + '&IdProjectDefault_FormAddPay=' + IdProjectDefault_FormAddPay,
                success: function(data) {

                    $("#DetailCekTrans").html(data);
                    $("#loaderIcon-DetailCekTrans").hide();
                }
            });
        });
    });
</script>