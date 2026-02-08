<div id="Form_AddGroup" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddGroup"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddGroup" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group">
                            <label for="NmGroup_FormAddGroup" class="text-muted">Group Name</label>
                            <textarea class="form-control" id="NmGroup_FormAddGroup" placeholder="Isi Group Pekerjaan" spellcheck="false"></textarea>
                        </div>


                        <input type="number" id="IdProject_FormAddGroup" readonly hidden>
                        <input type="text" id="IdSpkUpahHd_FormAddGroup" readonly hidden>
                        <input type="text" id="StatusSpkUpahHd_FormAddGroup" readonly hidden>

                    </div>

                    <button type="reset" id="BtnReset_AddGroup"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddGroup">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddGroup" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddGroup" class="btn btn-warning btn-xs col-3">Add Group</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>