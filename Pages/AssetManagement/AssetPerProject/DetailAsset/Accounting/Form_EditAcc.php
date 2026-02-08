<div id="Form_EditAcc" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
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
                            <div class='col-sm-3'>
                                <label class="text-muted">Asset Code</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id='IdAssetProject_FormEditAcc'>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Asset name</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id='NmAsset_FormEditAcc'>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Asset Group</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm select2"  id="IdMsAssetGroup_FormEditAcc" required>  
                                        <option value="" hidden selected disabled>Pilih</option>
                                            <?php
                                                $q2 = mysqli_query($koneksi, "SELECT IdMsAssetGroup, NmMsAssetGroup FROM ms_asset_group WHERE StatusMsAssetGroup = 'y' ORDER BY IdMsAssetGroup");
                                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                                        $IdMsAssetGroup = $data_q2['IdMsAssetGroup'];
                                                        $NmMsAssetGroup = $data_q2['NmMsAssetGroup'];
                                                        echo "<option value=" . $IdMsAssetGroup . ">" .$NmMsAssetGroup. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Chart Of Acc</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm select2"  id="KdCoaDetail_FormEditAcc" required>  
                                        <option value="" hidden selected disabled>Pilih</option>
                                            <?php
                                                $q1 = mysqli_query($koneksi, "SELECT KdCoaDetail, NmCoaDetail FROM mscoa4_detail WHERE StatusCoaDetail = 'y' ORDER BY KdCoaDetail");
                                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                                        $KdCoaDetail = $data_q1['KdCoaDetail'];
                                                        $NmCoaDetail = $data_q1['NmCoaDetail'];
                                                        echo "<option value=".$KdCoaDetail.">".$KdCoaDetail.' - '.$NmCoaDetail."</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="number" id="IdProjectDefault_FormEditAcc" hidden>

                    <button type="reset" id="BtnReset_EditAcc"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditAcc">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditAcc" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditAcc" class="btn btn-warning btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
