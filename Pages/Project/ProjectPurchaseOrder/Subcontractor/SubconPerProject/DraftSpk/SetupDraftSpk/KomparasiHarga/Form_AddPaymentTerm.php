<div id="Form_AddPay" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100 text-sm"><span id="ModalTitle_AddPay"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddPay" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmSupplierChoose_FormAddPay" class="form-control form-control-sm" placeholder="Keterangan" spellcheck="false">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Type</label>
                                    <select class="form-control form-control-sm"  id="TypePay_FormAddPay" required>  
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
                                    <input type="text" id="NmTerm_FormAddPay" class="form-control form-control-sm" placeholder="Keterangan" spellcheck="false">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Percent ( Progresive )</label>
                                    <input type="number" id="PersenPay_FormAddPay" class="form-control form-control-sm" placeholder="Dalam %" spellcheck="false">
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProjectDefault_FormAddPay" readonly hidden>
                    <input type="text" id="IdDraftHd_FormAddPay" readonly hidden>
                    <input type="text" id="IdTrRapHd_FormAddPay" readonly hidden>
                    <input type="number" id="IdTaskHd_FormAddPay" readonly hidden>
                    <input type="text" id="IdSubkonKompHd_FormAddPay" readonly hidden>
                    <input type="number" id="IdSupplierChoose_FormAddPay" readonly hidden>

                    <button type="reset" id="BtnReset_AddPay"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddPay">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddPay" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddPay" class="btn btn-info btn-xs col-3">Add</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>