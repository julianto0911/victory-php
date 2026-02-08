<div id="Form_EditAcc" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditAcc"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditAcc" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm border-info text-center" id="LockMsKata_FormAcc" spellcheck="false">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Expense Code</label>
                                    <input type="text" class="form-control" id='IdMsPrelim_FormAcc' spellcheck="false">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Status</label>
                                    <select id="StatusMsPrelim_FormAcc" class="form-control" style="pointer-events: none;">
                                        <option value="" disabled>Status</option>
                                        <option value="y">Active</option>
                                        <option value="n">Passive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Expense/Prelim Name</label>
                                    <input type="text" class="form-control" id='NmMsPrelim_FormAcc' placeholder="required" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Accounting Account</label>
                                    <select class="form-control form-control-sm select2" id="KdCoaAcc_FormAcc" required style="width:100%;">
                                        <option value="" hidden selected disabled></option>
                                        <?php
                                        foreach ($accounts as $account) {
                                            $KdMsCoaProjectDt = $account['id'];
                                            $NmMsCoaProjectDt = $account['name'];

                                            echo "<option value=" . $KdMsCoaProjectDt . ">" . $KdMsCoaProjectDt . ' - ' . $NmMsCoaProjectDt . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Keterangan</label>
                                    <textarea class="form-control form-control-sm" rows="3" required id="KetMsPrelim_FormAcc" spellcheck="false" placeholder="Keterangan (Optional)"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>


                    <button type="reset" id="BtnReset_EditAcc"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditAcc">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditAcc" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditAcc" class="btn btn-info btn-sm col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>