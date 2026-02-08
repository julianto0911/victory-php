<div id="Form_DelPay" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelPay"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelPay" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">Doc No</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="IdPayGeneral_FormDelPay">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">Total Payment</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="TotalTagihan_FormDelPay">
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- default -->
                    <input type="number" id="IdProjectDefault_FormDelPay" readonly hidden>
                    <input type="number" id="IdTaskHdDefault_FormDelPay" readonly hidden>
                    <input type="number" id="TabWindowDefault_FormDelPay" readonly hidden>
                    <input type="text" id="AsalTransaksiDefault_FormDelPay" readonly hidden>
                    <input type="text" id="IdDraftHdDefault_FormDelPay" readonly hidden>
                    <input type="text" id="IdOpnameGeneral_FormDelPay" readonly hidden>
                    

                    <!-- content -->
                    <input type="number" id="IdTaskGeneral_FormDelPay" readonly hidden> <!-- task berasal dari transaksi yang akan dikerjakan -->
                    <input type="number" id="TipePembayaranGeneral_FormDelPay" readonly hidden>

                    <!-- tax -->
                    <input type="number" id="TagihanPpnGeneral_FormDelPay" readonly hidden>

                    


                    
                    <button type="reset" id="BtnReset_DelPay"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelPay">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelPay" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelPay" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
