<div id="Form_DelContact" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelContact"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelContact" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-success form-control-sm" id="IdEmployee_FormDelContact">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-success form-control-sm" id="NmEmployee_FormDelContact">
                            </div>
                        </div>

                        
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group row">
                                    <label for="NmConcactTipe_FormDelContact" class="col-sm col-form-label text-muted " >Contact Type</label>
                                    <div class="col-sm-8">
                                        <select class="form-control"  id="NmConcactTipe_FormDelContact" required style="pointer-events: none;">  
                                            <option value="" disabled>Pilih Contact Type</option>
                                            <option value="email">Email</option>
                                            <option value="phone">Phone</option>  
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NoContact_FormDelContact" class="col-sm col-form-label text-muted">Contact Detail</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="NoContact_FormDelContact" placeholder="start with +62 for phone">
                            </div>
                        </div>

                    

                    </div>

                    <input type="number"  id="IdProject_FormDelContact"  readonly hidden>
                    <input type="number"  id="IdPayrollContact_FormDelContact"  readonly hidden>

                    <button type="reset" id="BtnReset_DelContact"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelContact">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelContact" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelContact" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>