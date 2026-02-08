<div id="Form_EditBq" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditBq"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditBq" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Document Number</label>
                                    <input type="text" class="form-control form-control-sm" id="IdProjectBqHd_FormEdit">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small"> Project</label>
                                    <select class="form-control form-control-sm"  id="IdProject_FormEdit" required style="pointer-events: none;">  
                                        <option value="" hidden selected disabled>Choose Project</option>
                                            <?php
                                                $q2 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a' ORDER BY NmProject");
                                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                                        $IdProject = $data_q2['IdProject'];
                                                        $NmProject = $data_q2['NmProject'];

                                                        echo "<option value=" . $IdProject . ">" .$NmProject. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small"> Keterangan</label>
                                    <textarea class="form-control  form-control-sm" rows="3"  required id="KetProjectBqHd_FormEdit" spellcheck="false" placeholder="Keterangan (Optional)"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="reset" id="BtnReset_EditBq"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditBq">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditBq" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditBq" class="btn btn-warning btn-sm col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
