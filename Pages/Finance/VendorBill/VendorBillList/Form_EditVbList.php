<div id="Form_EditVbList" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditVbList"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditVbList" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="NmSupplier_FormEditVbList" class="col-sm col-form-label text-muted">Payee</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmSupplier_FormEditVbList">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="TotalInv_FormEditVbList" class="col-sm col-form-label text-muted">Amount</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="TotalInv_FormEditVbList">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="InvNo_FormEditVbList" class="col-sm col-form-label text-muted">Invoice No</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="InvNo_FormEditVbList">
                            </div>
                        </div>                        
                        <div class="form-group row">
                            <label for="InvDate_FormEditVbList" class="col-sm col-form-label text-muted">Invoice Date</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="InvDate" data-target-input="nearest" >
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#InvDate" id="InvDate_FormEditVbList" placeholder="Keperluan Barang"/>
                                    <div class="input-group-append" data-target="#InvDate" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="InvDueDate_FormEditVbList" class="col-sm col-form-label text-muted">Invoice Due Date</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="InvDueDate" data-target-input="nearest" >
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#InvDueDate" id="InvDueDate_FormEditVbList" placeholder="Keperluan Barang"/>
                                    <div class="input-group-append" data-target="#InvDueDate" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="PaySchDate_FormEditVbList" class="col-sm col-form-label text-muted">Payment Schedule</label>
                            <div class="col-sm-8">
                                <div class="input-group date" id="PaySchDate" data-target-input="nearest" >
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#PaySchDate" id="PaySchDate_FormEditVbList" placeholder="Keperluan Barang"/>
                                    <div class="input-group-append" data-target="#PaySchDate" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>

                    <input type="number" id="IdFinInvTag_FormEditVbList" hidden readonly>

                    <button type="reset" id="BtnReset_EditVbList"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditVbList">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditVbList" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditVbList" class="btn btn-warning btn-xs col-3">Edit</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>


<script>
    $('#InvDate').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
    $('#InvDueDate').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
    $('#PaySchDate').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
 
</script>