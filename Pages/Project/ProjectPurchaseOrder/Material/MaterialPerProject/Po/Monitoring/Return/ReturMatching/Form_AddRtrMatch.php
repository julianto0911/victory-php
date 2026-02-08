<div id="Form_AddRtrMatch" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddRtrMatch"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddRtrMatch" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Project</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmProject_FormAddRtrMatch">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Document No</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdPoHd_FormAddRtrMatch">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-6'>
                                <label class="text-muted">Vendor Name</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmSupplier_FormAddRtrMatch">
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="SwichCekRtr">
                                        <label class="custom-control-label" for="SwichCekRtr">Check Transaction</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailCekRtr"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCekRtr" style="display:none" />

                    </div>

                    <input type="number" id="IdProjectDefault_FormAddRtrMatch" readonly hidden>
                    <input type="number" id="IdTaskHd_FormAddRtrMatch" readonly hidden>
                    <input type="number" id="IdPaymentTerm_FormAddRtrMatch" readonly hidden>
                    <input type="text" id="IdSupplier_FormAddRtrMatch" readonly hidden>

                    <button type="reset" id="BtnReset_AddRtrMatch"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddRtrMatch">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddRtrMatch" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddRtrMatch" class="btn btn-warning btn-sm col-3">Save matching</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch DetailCekTrans  -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#SwichCekRtr").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdPoHd_FormAddRtrMatch = $('#IdPoHd_FormAddRtrMatch').val();
                var IdProjectDefault_FormAddRtrMatch = $('#IdProjectDefault_FormAddRtrMatch').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailCekRtr").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Return/ReturMatching/Detail_Pay.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdPoHd_FormAddRtrMatch=' + IdPoHd_FormAddRtrMatch + '&IdProjectDefault_FormAddRtrMatch=' + IdProjectDefault_FormAddRtrMatch,
                success: function(data) {

                    $("#DetailCekRtr").html(data);
                    $("#loaderIcon-DetailCekRtr").hide();
                }
            });
        });
    });
</script>