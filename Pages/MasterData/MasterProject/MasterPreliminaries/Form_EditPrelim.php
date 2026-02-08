<div id="Form_EditPrelim" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditPrelim"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditPrelim" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm border-warning text-center" id="LockMsKata_FormAdd" spellcheck="false">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Expense Code</label>
                                    <input type="text" class="form-control" id='IdMsPrelim_FormAdd' spellcheck="false">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Status</label>
                                    <select id="StatusMsPrelim_FormAdd" class="form-control">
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
                                    <input type="text" class="form-control" id='NmMsPrelim_FormAdd' placeholder="required" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Preliminaries Account</label>
                                    <select class="form-control form-control-sm select2" id="KdMsCoaProjectDt_FormAdd" required style="width:100%;">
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
                                    <label class="text-muted small">Keterangan</label>
                                    <textarea class="form-control form-control-sm" rows="3" required id="KetMsPrelim_FormAdd" spellcheck="false" placeholder="Keterangan (Optional)"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <p class="text-warning"><i class="fa-solid fa-circle-info"></i> Jika data sudah Lock, Perubahan hanya akan berdampak pada aktive/Passive dan keterangan saja</p>

                                </div>
                            </div>
                        </div>

                    </div>


                    <button type="reset" id="BtnReset_EditPrelim"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditPrelim">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditPrelim" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditPrelim" class="btn btn-warning btn-sm col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>