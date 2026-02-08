<div id="Form_EditGroup" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditGroup"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditGroup" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label for="NmGroupDetail_FormEdit" class="text-muted text-sm">Group Name</label>
                                    <textarea class="form-control" id="NmGroupDetail_FormEditGroup" placeholder="Isi Group Pekerjaan" spellcheck="false"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="UrutanGroup_FormEditGroup" class="text-muted text-sm">Urutan Group</label>
                                    <input type="number" class="form-control" id="UrutanGroup_FormEditGroup"  spellcheck="false">
                                </div>


                                <input type="number" id="IdProjectDefault_FormEditGroup" hidden readonly>
                                <input type="text" id="IdSpkUpahHd_FormEditGroup" hidden readonly>
                                <input type="text" id="StatusSpkUpahHd_FormEditGroup" hidden readonly>
                                <input type="text" id="KdPekerjaan_FormEditGroup" hidden readonly>
                                
                                

                                
                            </div>
                        </div>
                    </div>

                    <button type="reset" id="BtnReset_EditGroup"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditGroup">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditGroup" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditGroup" class="btn btn-warning btn-xs col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>