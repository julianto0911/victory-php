<div id="Form_LockDoc" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_LockDoc"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_LockDoc" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class = 'row'>
                            <div class="col-sm-4">
                                <label class="text-muted">Purchase Order No</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdSpkUpahHd_FormLockDoc">
                                </div>
                            </div>
                        </div>
                        <div class = 'row'>
                            <div class="col-sm-4">
                                <label class="text-muted">Document Type</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm"  id="IdMsDoc_FormLockDoc" required  style="pointer-events: none;">  
                                        <option value="" hidden selected disabled>Pilih</option>
                                            <?php
                                                $q1 = mysqli_query($koneksi, "SELECT IdMsDoc, NmMsDoc FROM ms_project_documentations WHERE StatusMsDoc = 'y' ORDER BY NmMsDoc");
                                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                                        $IdMsDoc = $data_q1['IdMsDoc'];
                                                        $NmMsDoc = $data_q1['NmMsDoc'];
                                                        echo "<option value=" . $IdMsDoc . ">" .$NmMsDoc. "</option>";
                                                    }
                                                ?>
                                    </select>
                                </div>
                            </div>
                        </div>



                    </div>


                    <input type="number" id="IdTrUpload_FormLockDoc"  readonly hidden>
                    <input type="number" id="IdProjectDefault_FormLockDoc"  readonly hidden>
                    <input type="text" id="AsalTransaksi_FormLockDoc"  readonly hidden>
                    <input type="number" id="IdDivPengirim_FormLockDoc"  readonly hidden>


                    <button type="reset" id="BtnReset_LockDoc"></button>

                    <div class="modal-footer">
                        <div id="Loading_LockDoc">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_LockDoc" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_LockDoc" class="btn btn-success btn-sm col-3">Lock</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
