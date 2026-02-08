<div id="Form_AddPrelim" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddPrelim"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddPrelim" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Expense/Preliminaries Name</label>
                                    <input type="text" class="form-control" id='NmMsPrelim' placeholder="required" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Budget Account</label>

                                    <select class="form-control  form-control-sm select2" id="KdMsCoaProjectDt" required style="width:100%">
                                        <option value="" hidden selected disabled>Chart Of Account</option>
                                        <?php
                                        foreach ($coas as $coa) {
                                            $KdMsCoaProjectDt = $coa['id'];
                                            $NmMsCoaProjectDt = $coa['name'];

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
                                    <label class="text-muted small">Description</label>
                                    <textarea class="form-control form-control-sm" rows="3" required id="KetMsPrelim" spellcheck="false" placeholder="Optional.."></textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                    <button type="reset" id="BtnReset_AddPrelim"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddPrelim">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddPrelim" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddPrelim" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>