<div id="Form_DelGroup" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelGroup"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelGroup" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label for="NmGroup" class="text-muted text-sm">Group Name</label>
                                    <textarea class="form-control" id="KdPekerjaan2_FormDelGroup" placeholder="Isi Group Pekerjaan"></textarea>
                                </div>

                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="CheckDulu" value="true" required>
                                                    <label class="form-check-label" for="CheckDulu">
                                                        <i class="fa-solid fa-triangle-exclamation text-warning"></i> 
                                                            <quote class="text-warning"> 
                                                                Dengan menghapus group ini, anda juga akan menghapus seluruh detail isinya. Data yang sudah dihapus, tidak dapat dikembalikan lagi.
                                                            </quote>
                                                    </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>






                                <input type="number" id="IdProjectDefault_FormDelGroup" readonly hidden>
                                <input type="text" id="IdSpkUpahHd_FormDelGroup" readonly hidden>
                                <input type="text" id="StatusSpkUpahHd_FormDelGroup" readonly hidden>
                                <input type="text" id="KdPekerjaan_FormDelGroup" readonly hidden>
                                
                                

                                
                            </div>
                        </div>
                    </div>

                    <button type="reset" id="BtnReset_DelGroup"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelGroup">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelGroup" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelGroup" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>