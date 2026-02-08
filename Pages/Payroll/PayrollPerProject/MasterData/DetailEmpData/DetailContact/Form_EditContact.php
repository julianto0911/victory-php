<div id="Form_EditContact" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditContact"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditContact" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-success form-control-sm" id="IdEmployee_FormEditContact">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-success form-control-sm" id="NmEmployee_FormEditContact">
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group row">
                                    <label for="StatusContact_FormEditContact" class="col-sm col-form-label text-muted">Status</label>
                                    <div class="col-sm-8">
                                        <select class="form-control"  id="StatusContact_FormEditContact" required>  
                                            <option value="" disabled>Status</option>
                                            <option value="y">ACTIVE</option>
                                            <option value="n">PASSIVE</option>  
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group row">
                                    <label for="NmConcactTipe_FormEditContact" class="col-sm col-form-label text-muted">Contact Type</label>
                                    <div class="col-sm-8">
                                        <select class="form-control"  id="NmConcactTipe_FormEditContact" required>  
                                            <option value="" disabled>Pilih Contact Type</option>
                                            <option value="email">Email</option>
                                            <option value="phone">Phone</option>  
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NoContact_FormEditContact" class="col-sm col-form-label text-muted">Contact Detail</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="NoContact_FormEditContact" placeholder="start with +62 for phone">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="CatContact_FormEditContact" class="col-sm col-form-label text-muted">Notes</label>
                            <div class="col-sm-8">
                                <textarea  class="form-control" id="CatContact_FormEditContact" placeholder="Catatan (Optional)" rows="3" spellcheck="false"></textarea>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="AsDefault_FormEditContact" value="true" required>
                                            <label class="form-check-label" for="AsDefault_FormEditContact">
                                                Check disini jika ini adalah default contact. <br> 1 Employee ID hanya boleh memiliki 1 Account default untuk tiap type kontaknyaknya
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    
                    <input type="number"  id="IdProject_FormEditContact" readonly hidden >
                    <input type="number"  id="IdPayrollContact_FormEditContact" readonly hidden >

                    <button type="reset" id="BtnReset_EditContact"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditContact">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditContact" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditContact" class="btn btn-warning btn-xs col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>