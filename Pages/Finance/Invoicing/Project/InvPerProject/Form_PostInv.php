<div id="Form_PostInv" class="modal fade bg-black">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostInv"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostInv" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Inv No</label>
                                    <input type="text" class="form-control form-control-sm" id="IdInv_FormAddInv">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Inv Date</label>
                                    <input type="text" class="form-control form-control-sm" id="DateInv_FormAddInv">
                                </div>
                            </div>
                        </div>  
                                
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Project</label>
                                    <input type="text" class="form-control form-control-sm" id="NmProject_FormAddInv">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Inv No</label>
                                    <input type="text" class="form-control form-control-sm" id="InvoiceTo_FormAddInv">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Keterangan (akan muncul pada commercial invoice)</label>
                                    <textarea class="form-control form-control-sm" id="KetInv_FormAddInv"></textarea>

                                </div>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="SwitchDetailInvoice">
                                        <label class="custom-control-label" for="SwitchDetailInvoice">View Detail Invoice</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br>

                        <span id="DetailInvoice"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailInvoice" style="display:none" />



                        

                    </div>

                    <input type="number" id="IdProject_FormAddInv" hidden>
                    <input type="text" id="TypeTransaksi_FormAddInv" hidden>
                    <input type="text" id="NoReferensi_FormAddInv" hidden>

                    <button type="reset" id="BtnReset_PostInv"></button>

                    <div class="modal-footer">
                        <div id="Loading_PostInv">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnSave_RejectInv" class="btn btn-warning btn-sm col-2" value="true">Reject</button>
                        <button type="button" id="BtnClose_PostInv" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_PostInv" class="btn bg-fuchsia btn-sm col-2" value="true">Posting</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#SwitchDetailInvoice").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdInv_FormAddInv =  $('#IdInv_FormAddInv').val();
                    var TypeTransaksi_FormAddInv =  $('#TypeTransaksi_FormAddInv').val();
                    var IdProject_FormAddInv  =  $('#IdProject_FormAddInv').val();
                    var InvoiceTo_FormAddInv  =  $('#InvoiceTo_FormAddInv').val();
                    var NoReferensi_FormAddInv =  $('#NoReferensi_FormAddInv').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailInvoice").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/Invoicing/Project/InvPerProject/DetailController.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdInv_FormAddInv=' + IdInv_FormAddInv + '&TypeTransaksi_FormAddInv=' + TypeTransaksi_FormAddInv + '&IdProject_FormAddInv=' + IdProject_FormAddInv + '&InvoiceTo_FormAddInv=' + InvoiceTo_FormAddInv+ '&NoReferensi_FormAddInv=' + NoReferensi_FormAddInv,
                    success: function(data) {

                        $("#DetailInvoice").html(data);
                        $("#loaderIcon-DetailInvoice").hide();
                    }
                });
            });
        });
    </script>
