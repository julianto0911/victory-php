<div id="Form_DelTerm" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100 text-sm"><span id="ModalTitle_DelTerm"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelTerm" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmSupplier_FormDelTerm" class="form-control form-control-sm" placeholder="Keterangan" spellcheck="false">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Type</label>
                                    <select class="form-control form-control-sm"  id="TypePay_FormDelTerm" required>  
                                        <option value="" hidden selected disabled>Pilih</option>
                                        <option value="a">Down Payment</option>
                                        <option value="b">Progress</option>
                                        <option value="c">Retensi</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Description</label>
                                    <input type="text" id="NmTerm_FormDelTerm" class="form-control form-control-sm" placeholder="Keterangan" spellcheck="false">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Percent ( Progresive )</label>
                                    <input type="number" id="PersenPay_FormDelTerm" class="form-control form-control-sm" placeholder="Dalam %" spellcheck="false">
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProjectDefault_FormDelTerm" readonly hidden>
                    <input type="text" id="IdDraftHd_FormDelTerm" readonly hidden>
                    <input type="text" id="IdTrRapHd_FormDelTerm" readonly hidden>
                    <input type="number" id="IdTaskHd_FormDelTerm" readonly hidden>
                    <input type="number" id="IdPayTerm_FormDelTerm" readonly hidden>

                    <button type="reset" id="BtnReset_DelTerm"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelTerm">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelTerm" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelTerm" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>