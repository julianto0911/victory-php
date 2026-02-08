<div id="Form_AddContact" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddContact"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddContact" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-success form-control-sm" id="IdEmployee_FormAddContact">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                <input type="text" class="form-control text-center border-success form-control-sm" id="NmEmployee_FormAddContact">
                            </div>
                        </div>
                        

                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group row">
                                    <label for="NmConcactTipe_FormAddContact" class="col-sm col-form-label text-muted">Contact Type</label>
                                    <div class="col-sm-8">
                                        <select class="form-control select2"  id="NmConcactTipe_FormAddContact" required>  
                                            <option value="" hidden selected disabled>Pilih Contact Type</option>
                                            <option value="email">Email</option>
                                            <option value="phone">Phone</option>  
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NoContact_FormAddContact" class="col-sm col-form-label text-muted">Contact Detail</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="NoContact_FormAddContact" placeholder="start with +62 for phone">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="CatContact_FormAddContact" class="col-sm col-form-label text-muted">Notes</label>
                            <div class="col-sm-8">
                                <textarea  class="form-control" id="CatContact_FormAddContact" placeholder="Catatan (Optional)" rows="3" spellcheck="false"></textarea>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="AsDefault_FormAddContact" value="true" required>
                                            <label class="form-check-label" for="AsDefault_FormAddContact">
                                                Check disini jika ini adalah default contact. <br> 1 Employee ID hanya boleh memiliki 1 Account default untuk tiap type kontaknyaknya
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number"  id="IdProject_FormAddContact" readonly hidden>

                    <button type="reset" id="BtnReset_AddContact"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddContact">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddContact" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddContact" class="btn btn-info btn-xs col-3">Add Contact</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>