<div id="Form_ApproveInv" class="modal fade bg-black">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ApproveInv"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ApproveInv" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Inv No</label>
                                    <input type="text" class="form-control form-control-sm" id="IdInv_FormApproveInv">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Inv Date</label>
                                    <input type="text" class="form-control form-control-sm" id="DateInv_FormApproveInv">
                                </div>
                            </div>
                        </div>  
                                
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Project</label>
                                    <input type="text" class="form-control form-control-sm" id="NmProject_FormApproveInv">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Inv No</label>
                                    <input type="text" class="form-control form-control-sm" id="InvoiceTo_FormApproveInv">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Keterangan (akan muncul pada commercial invoice)</label>
                                    <textarea class="form-control form-control-sm" id="KetInv_FormApproveInv"></textarea>

                                </div>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="SwitchDetailInvoiceApprove">
                                        <label class="custom-control-label" for="SwitchDetailInvoiceApprove">View Detail Invoice</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br>

                        <span id="DetailInvoiceApprove"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailInvoiceApprove" style="display:none" />



                        

                    </div>

                    <input type="number" id="IdProject_FormApproveInv" hidden>
                    <input type="text" id="TypeTransaksi_FormApproveInv" hidden>
                    <input type="text" id="NoReferensi_FormApproveInv" hidden>

                    <button type="reset" id="BtnReset_ApproveInv"></button>

                    <div class="modal-footer">
                        <div id="Loading_ApproveInv">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnSave_RejectApprove" class="btn btn-warning btn-sm col-2" value="true">Reject</button>
                        <button type="button" id="BtnClose_ApproveInv" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApproveInv" class="btn btn-success btn-sm col-2">Approve</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#SwitchDetailInvoiceApprove").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdInv_FormApproveInv =  $('#IdInv_FormApproveInv').val();
                    var TypeTransaksi_FormApproveInv =  $('#TypeTransaksi_FormApproveInv').val();
                    var IdProject_FormApproveInv  =  $('#IdProject_FormApproveInv').val();
                    var InvoiceTo_FormApproveInv  =  $('#InvoiceTo_FormApproveInv').val();
                    var NoReferensi_FormApproveInv =  $('#NoReferensi_FormApproveInv').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailInvoiceApprove").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/Invoicing/Project/InvPerProject/DetailController.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdInv_FormAddInv=' + IdInv_FormApproveInv + '&TypeTransaksi_FormAddInv=' + TypeTransaksi_FormApproveInv + '&IdProject_FormAddInv=' + IdProject_FormApproveInv + '&InvoiceTo_FormAddInv=' + InvoiceTo_FormApproveInv+ '&NoReferensi_FormAddInv=' + NoReferensi_FormApproveInv,
                    success: function(data) {

                        $("#DetailInvoiceApprove").html(data);
                        $("#loaderIcon-DetailInvoiceApprove").hide();
                    }
                });
            });
        });
    </script>
