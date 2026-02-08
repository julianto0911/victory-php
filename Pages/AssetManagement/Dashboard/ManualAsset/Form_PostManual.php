<div id="Form_PostManual" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostManual"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostManual" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted">Asset Code</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="IdAssetProject_PostManual" class="form-control form-control-sm" spellcheck="false" placeholder="Nama Asset">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted">Asset Name</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmAsset_PostManual" class="form-control form-control-sm" spellcheck="false" placeholder="Nama Asset">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Categories</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="IdAssetGroup_PostManual" required style="pointer-events: none;">
                                        <option value="" hidden selected disabled>Code Group</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdAssetGroup, NmAssetGroup FROM ms_assetgroup WHERE StatusAssetGroup = 'y' ORDER BY NmAssetGroup");
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdAssetGroup = $data_q1['IdAssetGroup'];
                                            $NmAssetGroup = $data_q1['NmAssetGroup'];
                                            echo "<option value=" . $IdAssetGroup . ">" . $NmAssetGroup . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="IdAssetKat_PostManual" required style="pointer-events: none;">
                                        <option value="" hidden selected disabled>Asset Group</option>
                                        <?php
                                        $q4 = mysqli_query($koneksi, "SELECT IdAssetKat, NmAssetKat FROM ms_asset_kategori WHERE StatusAssetKat = 'y' ORDER BY NmAssetKat");
                                        while ($data_q4 = mysqli_fetch_array($q4)) {
                                            $IdAssetKat = $data_q4['IdAssetKat'];
                                            $NmAssetKat = $data_q4['NmAssetKat'];
                                            echo "<option value=" . $IdAssetKat . ">" . $NmAssetKat . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class='col-sm-3'>
                                <label class="text-muted">Acquisition</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <div class="input-group date" id="TanggalPerolehan3" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TanggalPerolehan3" id="TanggalPerolehan_PostManual" placeholder="Date" />
                                        <div class="input-group-append" data-target="#TanggalPerolehan3" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" id="HargaPerolehan_PostManual" class="form-control form-control-sm" spellcheck="false" placeholder="Price(DPP)">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted">Quantity</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" placeholder="Qty" spellcheck="false" id="Qty_PostManual">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="IdMsItemSat_PostManual" required style="pointer-events: none;">
                                        <option value="" hidden selected disabled>Uom</option>
                                        <?php
                                        $q2 = mysqli_query($koneksi, "SELECT IdMsItemSat, NmMsItemSat FROM ms_item_satuan WHERE StatusIdMsItemSat = 'y' ORDER BY NmMsItemSat");
                                        while ($data_q2 = mysqli_fetch_array($q2)) {
                                            $IdMsItemSat = $data_q2['IdMsItemSat'];
                                            $NmMsItemSat = $data_q2['NmMsItemSat'];
                                            echo "<option value=" . $IdMsItemSat . ">" . $NmMsItemSat . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted">Owner</label>
                            </div>

                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="IdProject_PostManual" required style="pointer-events: none;">
                                        <option value="" hidden selected disabled>Choose Project</option>
                                        <?php
                                        $q3 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject != 'z' AND IdProject != 0 ORDER BY IdProject");
                                        while ($data_q3 = mysqli_fetch_array($q3)) {
                                            $IdProject = $data_q3['IdProject'];
                                            $NmProject = $data_q3['NmProject'];
                                            echo "<option value=" . $IdProject . ">#" . $IdProject . ' - ' . $NmProject . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-3">
                                <label class="text-muted">Loacation</label>
                            </div>

                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control form-control-sm" id="IdProjectLocation_PostManual" required style="pointer-events: none;">
                                        <option value="" hidden selected disabled></option>
                                        <?php
                                        $q5 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject != 'z' AND IdProject != 0 ORDER BY IdProject");
                                        while ($data_q5 = mysqli_fetch_array($q5)) {
                                            $IdProject = $data_q5['IdProject'];
                                            $NmProject = $data_q5['NmProject'];
                                            echo "<option value=" . $IdProject . ">#" . $IdProject . ' - ' . $NmProject . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <input type="number" id="IdTrAsset_PostManual" hidden readonly>
                        <input type="text" id="NmProject_PostManual" readonly hidden>
                    </div>

                    <button type="reset" id="BtnReset_PostManual"></button>

                    <div class="modal-footer">
                        <div id="Loading_PostManual">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_PostManual" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_PostManual" class="btn bg-fuchsia btn-xs col-3">Posting</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- tanggal skuisisi -->
<script>
    $('#TanggalPerolehan3').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>