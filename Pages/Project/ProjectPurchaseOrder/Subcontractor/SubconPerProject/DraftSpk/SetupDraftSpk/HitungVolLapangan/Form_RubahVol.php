<div id="Form_RubahVol" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_RubahVol"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_RubahVol" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">No Draft</label>
                                    <input type="text" id="IdDraftHd_FormRubahVol" class="form-control form-control-sm">
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Kode Pekerjaan</label>
                                    <input type="text" id="KdPekerjaan_FormRubahVol" class="form-control form-control-sm">
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Nama Pekerjaan</label>
                                    <input type="text" id="NmPekerjaan_FormRubahVol" class="form-control form-control-sm">
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Volume Estimasi</label>
                                    <input type="number" id="VolumeDraft_FormRubahVol" class="form-control text-lg">
                                </div>

                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">&nbsp; </label>
                                    
                                    <select class="form-control text-lg"  id="IdMsSatuan_FormRubahVol" required style="pointer-events: none;">  
                                        <option value="" hidden selected disabled>Pilih</option>
                                            <?php
                                                $q1 = mysqli_query($koneksi, "SELECT IdMsItemSat, NmMsItemSat FROM ms_item_satuan WHERE StatusIdMsItemSat = 'y' ORDER BY NmMsItemSat");
                                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                                        $IdMsItemSat = $data_q1['IdMsItemSat'];
                                                        $NmMsItemSat = $data_q1['NmMsItemSat'];
                                                        echo "<option value=" . $IdMsItemSat . ">" .$NmMsItemSat. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Volume Lapangan</label>
                                    <input type="number" id="Vol_FormRubahVol" class="form-control text-lg"  onfocus="this.value=''">
                                </div>

                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">&nbsp; </label>
                                    
                                    <select class="form-control text-lg select2"  id="IdMsSatuanRubah_FormRubahVol" required>  
                                        <option value="" hidden selected disabled>Pilih</option>
                                            <?php
                                                $q2 = mysqli_query($koneksi, "SELECT IdMsItemSat, NmMsItemSat FROM ms_item_satuan WHERE StatusIdMsItemSat = 'y' ORDER BY NmMsItemSat");
                                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                                        $IdMsItemSat = $data_q2['IdMsItemSat'];
                                                        $NmMsItemSat = $data_q2['NmMsItemSat'];
                                                        echo "<option value=" . $IdMsItemSat . ">" .$NmMsItemSat. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>


                    <input type="number" id="IdProjectDefault_FormRubahVol" hidden readonly>
                    <input type="number" id="IdDraftDt_FormRubahVol" hidden readonly>
                    <input type="number" id="IdTaskHd_FormRubahVol" hidden readonly>

                    <button type="reset" id="BtnReset_RubahVol"></button>

                    <div class="modal-footer">
                        <div id="Loading_RubahVol" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_RubahVol" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_RubahVol" class="btn btn-warning btn-sm col-3">Update Vol</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
