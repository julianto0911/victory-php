<div id="Form_AddDoc" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddDoc"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddDoc" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class='row'>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="text-muted small">Vendor</label>
                                    <input type="text" class="form-control form-control-sm" id="IdPoHd_FormAddDoc">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">&nbsp;</label>
                                    <input type="text" class="form-control form-control-sm" id="NmSupplier_FormAddDoc">
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label for="IdMsDoc_FormAddDoc" class="text-muted small">Document Type</label>
                                    <select class="form-control select2" id="IdMsDoc_FormAddDoc" required>
                                        <option value="" hidden selected disabled>Pilih</option>
                                        <?php
                                        // Use documentations passed from index.php
                                        if (isset($activeDocumentations) && is_array($activeDocumentations)) {
                                            foreach ($activeDocumentations as $doc) {
                                                $IdMsDoc = isset($doc['id']) ? $doc['id'] : '';
                                                $NmMsDoc = isset($doc['name']) ? htmlspecialchars($doc['name']) : '';
                                                if ($IdMsDoc && $NmMsDoc) {
                                                    echo "<option value=\"" . htmlspecialchars($IdMsDoc) . "\">" . $NmMsDoc . "</option>";
                                                }
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Upload Document</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="Foto_FormAddDoc">
                                            <label class="custom-file-label" for="Foto_FormAddDoc">Upload your document here</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Note</label>
                                    <textarea class="form-control form-control-sm" placeholder="Optional" rows="3" spellcheck="false" id="KetUpload_FormAddDoc"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>


                    <button type="reset" id="BtnReset_AddDoc"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddDoc">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddDoc" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddDoc" class="btn bg-info btn-xs col-3">Upload</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>