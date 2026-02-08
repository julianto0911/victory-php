<div id="Form_EditSpec" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditSpec"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditSpec" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Asset</label>
                            </div>
                            <div class='col-sm-3'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id='IdAssetProject_FormEditSpec'>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id='NmAsset_FormEditSpec'>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Brand</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id='Brand_FormEditSpec' spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Model / Type</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id='Model_FormEditSpec' spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Color</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id='Color_FormEditSpec' spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Dimension</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id='Dimensi_FormEditSpec' placeholder="Length x Width x Height" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Power Source</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id='BahanBakar_FormEditSpec' placeholder="Diesel / Gasoline / Electric / Solar" spellcheck="false">
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Number Plate</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id='NoPol_FormEditSpec' placeholder="Nomor Polisi" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">VIN</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id='NoUnit_FormEditSpec' placeholder="Nomor Unit" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Chassis no</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id='NoRangka_FormEditSpec' placeholder="Nomor Rangka" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Engine no</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id='NoMesin_FormEditSpec' placeholder="Nomor Mesin" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Description</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <textarea class="form-control form-control-sm" id='KetAssetSpec_FormEditSpec' placeholder="Optional" spellcheck="false" rows="4"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                    <input type="number" id="IdProjectDefault_FormEditSpec" hidden>
                    <input type="number" id="IdAssetSpec_FormEditSpec" hidden>


                    <button type="reset" id="BtnReset_EditSpec"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditSpec">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditSpec" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditSpec" class="btn btn-warning btn-sm col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>