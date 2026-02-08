<div id="Form_DelDoc" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelDoc"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelDoc" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class='row'>
                            <div class="col-sm-4">
                                <label class="text-muted">Purchase Order No</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="NmSupplier_FormDelDoc">
                                </div>
                            </div>
                        </div>
                        <div class='row'>
                            <div class="col-sm-4">
                                <label class="text-muted">Document Type</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="IdMsDoc_FormDelDoc" required style="pointer-events: none;">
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
                    </div>

                    <input type="number" id="IdTrUpload_FormDelDoc" hidden>
                    <input type="text" id="FileLokasi_FormDelDoc" hidden>
                    <input type="text" id="NmFile_FormDelDoc" hidden>

                    <button type="reset" id="BtnReset_DelDoc"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelDoc">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelDoc" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelDoc" class="btn btn-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>