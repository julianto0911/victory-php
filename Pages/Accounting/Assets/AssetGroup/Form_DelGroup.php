<div id="Form_DelGroup" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelGroup"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelGroup" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="NmAssetKat_FormDel" class="col-sm-3 col-form-label text-muted">Group Name</label>
                            <div class="col-sm">
                                <input type="text" class="form-control" id="NmAssetKat_FormDel" placeholder="eg : Building, Vehicles, ect" spellcheck="false">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdMsAssetGroup_FormDel" class="col-sm-3 col-form-label text-muted">Category</label>
                            <div class="col-sm">
                                <select class="form-control" id="IdMsAssetGroup_FormDel" required style="width: 100%; pointer-events: none;">
                                    <option value="" hidden selected disabled>Table Penyusutan</option>
                                    <?php
                                    $q4 = mysqli_query($koneksi, "SELECT IdMsAssetGroup, NmMsAssetGroup FROM ms_asset_group WHERE StatusMsAssetGroup = 'y' ORDER BY IdMsAssetGroup");
                                    while ($data_q4 = mysqli_fetch_array($q4)) {
                                        $IdMsAssetGroup = $data_q4['IdMsAssetGroup'];
                                        $NmMsAssetGroup = $data_q4['NmMsAssetGroup'];
                                        echo "<option value=" . $IdMsAssetGroup . ">" . $NmMsAssetGroup . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KdCoaAktiva_FormDel" class="col-sm-3 col-form-label text-muted">Activa Account</label>
                            <div class="col-sm">
                                <select class="form-control" id="KdCoaAktiva_FormDel" required style="width: 100%; pointer-events: none;">
                                    <option value="" hidden selected disabled>Perolehan Aktiva</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT KdCoaDetail, NmCoaDetail FROM mscoa4_detail WHERE StatusCoaDetail = 'y' ORDER BY KdCoaDetail");
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $KdCoaDetail = $data_q1['KdCoaDetail'];
                                        $NmCoaDetail = $data_q1['NmCoaDetail'];
                                        echo "<option value=" . $KdCoaDetail . ">" . $KdCoaDetail . ' - ' . $NmCoaDetail . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KdCoaBiaya_FormDel" class="col-sm-3 col-form-label text-muted">Depresiation Cost</label>
                            <div class="col-sm">
                                <select class="form-control" id="KdCoaBiaya_FormDel" required style="width: 100%; pointer-events: none;">
                                    <option value="" hidden selected disabled>Biaya penyusutan</option>
                                    <?php
                                    $q2 = mysqli_query($koneksi, "SELECT KdCoaDetail AS KdCoaDetail_Biaya, NmCoaDetail AS NmCoaDetail_Biaya FROM mscoa4_detail WHERE StatusCoaDetail = 'y' ORDER BY KdCoaDetail");
                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                        $KdCoaDetail_Biaya = $data_q2['KdCoaDetail_Biaya'];
                                        $NmCoaDetail_Biaya = $data_q2['NmCoaDetail_Biaya'];
                                        echo "<option value=" . $KdCoaDetail_Biaya . ">" . $KdCoaDetail_Biaya . ' - ' . $NmCoaDetail_Biaya . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KdCoaAkum_FormDel" class="col-sm-3 col-form-label text-muted"> Accumulated Depreciation</label>
                            <div class="col-sm">
                                <select class="form-control" id="KdCoaAkum_FormDel" required style="width: 100%; pointer-events: none;">
                                    <option value="" hidden selected disabled>Akumulasi Penyusutan</option>
                                    <?php
                                    $q3 = mysqli_query($koneksi, "SELECT KdCoaDetail AS KdCoaDetail_Akum, NmCoaDetail AS NmCoaDetail_Akum FROM mscoa4_detail WHERE StatusCoaDetail = 'y' ORDER BY KdCoaDetail");
                                    while ($data_q3 = mysqli_fetch_array($q3)) {
                                        $KdCoaDetail_Akum = $data_q3['KdCoaDetail_Akum'];
                                        $NmCoaDetail_Akum = $data_q3['NmCoaDetail_Akum'];
                                        echo "<option value=" . $KdCoaDetail_Akum . ">" . $KdCoaDetail_Akum . ' - ' . $NmCoaDetail_Akum . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetAssetKat_FormDel" class="col-sm-3 col-form-label text-muted"> Description</label>
                            <div class="col-sm">
                                <textarea class="form-control form-control-sm" placeholder="Optional" id="KetAssetKat_FormDel" spellcheck="false" rows="3"></textarea>
                            </div>
                        </div>

                        <input type="number" id="IdAssetKat_FormDel" hidden readonly>

                        <button type="reset" id="BtnReset_DelGroup"></button>

                        <br>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelGroup">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelGroup" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelGroup" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>


                    </div>

                </form>

            </div>

        </div>
    </div>
</div>