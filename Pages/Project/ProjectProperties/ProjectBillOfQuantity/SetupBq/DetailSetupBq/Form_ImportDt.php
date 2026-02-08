<div id="Form_ImportDt" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ImportDt"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ImportDt" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="FileImportDt">
                                            <label class="custom-file-label" for="FileImportDt">file excel harus dalam bentuk .xsl</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDuluImport" value="true" required>
                                            <label class="form-check-label" for="CheckDuluImport">
                                                <i class="fa-solid fa-triangle-exclamation text-warning"></i> 
                                                    <quote class="text-warning"> TERMS AND CONDITION
                                                        <li>File yang dapat diimport hanya .xls</li>
                                                        <li>Import data tidak mengecek apakah ada data double atau tidak</li>
                                                        <li>System hanya dapat membaca karakter yang ada pada keyboard</li>
                                                        <li>Special karakter tidak dapat digunakan (Contoh : &#176;, &#8721;, &#8712;, dll)</li>
                                                    </quote>
                                            </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="text" id="IdProjectBqHd_FormImportDt" hidden>
                    <input type="number" id="IdProject_FormImportDt" hidden>
                    <input type="text" id="IdSetupHd_FormImportDt" hidden>
                    <input type="text" id="NmSetupHd_FormImportDt" hidden>



                    <button type="reset" id="BtnReset_ImportDt"></button>

                    <div class="modal-footer">
                        <div id="Loading_ImportDt">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_ImportDt" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ImportDt" class="btn btn-success btn-sm col-3">Import Now</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
