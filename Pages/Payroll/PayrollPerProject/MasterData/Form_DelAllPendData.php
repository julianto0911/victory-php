<div id="Form_DelAllPendData" class="modal fade">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger">
        <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelAllPendData"></span></h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="PesanError_DelAllPendData" class="callout callout-warning text-warning"></div>

        <form autocomplete="off">
          <div class="card-body">
            <div class="row">
              <div class="col-sm">
                <div class="form-group">
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="CheckDulu_FormDelAll" value="true" required>
                    <label class="form-check-label" for="CheckDulu_FormDelAll">
                      <i class="fa-solid fa-triangle-exclamation"></i>
                      <quote class=""> seluruh data yang anda simpan pada pending data ini akan dihapus, termasuk foto/file yang sudah diupload sebelumnya</quote>
                    </label>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <input type="number" id="IdProjectDefault_FormDelAllPendData" hidden>

          <button type="reset" id="BtnReset_DelAllPendData"></button>

          <div class="modal-footer">
            <div id="Loading_DelAllPendData">
              <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
            </div>

            <button type="button" id="BtnClose_DelAllPendData" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
            <button type="button" id="BtnSave_DelAllPendData" class="btn btn-danger btn-xs col-3">Delete All</button>
          </div>

        </form>

      </div>

    </div>
  </div>
</div>