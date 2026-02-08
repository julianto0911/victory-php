<div id="Form_AddLoc" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddLoc"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddLoc" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdAssetProject_FormAddLoc" class="col-sm col-form-label text-muted">Asset Code</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id='IdAssetProject_FormAddLoc'>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="NmAsset_FormAddLoc" class="col-sm col-form-label text-muted">Asset Name</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id='NmAsset_FormAddLoc'>
                            </div>
                        </div>


                        <div class="form-group row">
                            <label for="IdProjectLokasiAlat_FormAddLoc" class="col-sm col-form-label text-muted">Current Location</label>
                            <div class="col-sm-7">
                                <select class="form-control select2 form-control-sm" id="IdProjectLokasiAlat_FormAddLoc" required>
                                    <option value="" hidden selected disabled></option>
                                    <?php
                                    $q5001 = mysqli_query($koneksi, "SELECT IdProject AS IdPro, NmProject AS NmPro FROM tr_project WHERE StatusProject != 'z' AND IdProject != 0 ORDER BY IdProject");
                                    while ($data_q5001 = mysqli_fetch_array($q5001)) {
                                        $IdProject_Loc1 = $data_q5001['IdPro'];
                                        $NmProject_Loc1 = $data_q5001['NmPro'];
                                        echo "<option value=" . $IdProject_Loc1 . ">#" . $IdProject_Loc1 . ' - ' . $NmProject_Loc1 . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>


                        <div class="form-group row">
                            <p>The record history will not be saved if you make changes from here <br> 如果您从这里进行更改，记录历史将不会被保存 </p>
                        </div>

                    </div>


                    <input type="number" id="IdProjectDefault_FormAddLoc" hidden readonly>

                    <button type="reset" id="BtnReset_AddLoc"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddLoc">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddLoc" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddLoc" class="btn btn-info btn-xs col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>