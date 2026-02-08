<div id="Form_EditBarang" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditBarang"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditBarang" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Kode Barang</label>
                                    <input type="text" class="form-control form-control-sm" id='IdBarangForm' spellcheck="false">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Status</label>
                                    <select class="form-control form-control-sm" id="StatusBarangForm" required>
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
                                    <label class="text-muted small">Nama Merek</label>
                                    <input type="text" class="form-control form-control-sm" id='NmMsMerekForm' spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Nama Barang</label>
                                    <input type="text" class="form-control form-control-sm" id='NmBarangForm' spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Satuan</label>
                                    <select class="form-control form-control-sm select2"  id="IdMsItemSatForm" required style="width:100%;"> 
                                        <option value="" hidden selected disabled>Select UoM</option>
                                            <?php
                                                $q3 = mysqli_query($koneksi, "SELECT IdMsItemSat, NmMsItemSat FROM ms_item_satuan WHERE StatusIdMsItemSat = 'y' ORDER BY NmMsItemSat");
                                                    while ($data_q3 = mysqli_fetch_array($q3)) {
                                                        $IdMsItemSat = $data_q3['IdMsItemSat'];
                                                        $NmMsItemSat = $data_q3['NmMsItemSat'];

                                                        echo "<option value=" . $IdMsItemSat . ">".$NmMsItemSat. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Item Material Account </label>
                                    <select class="form-control form-control-sm select2"  id="KdMsCoaProjectDtForm" required style="width:100%;"> 
                                        <option value="" hidden selected disabled>Select Account</option>
                                            <?php
                                                $q2 = mysqli_query($koneksi, "SELECT KdMsCoaProjectDt, NmMsCoaProjectDt FROM ms_coa_project_dt WHERE StatusMsCoaProjectDt = 'y' AND KdMsCoaProjectHd=2 ORDER BY NmMsCoaProjectDt");
                                                    while ($data_q2 = mysqli_fetch_array($q2)) {
                                                        $KdMsCoaProjectDt = $data_q2['KdMsCoaProjectDt'];
                                                        $NmMsCoaProjectDt = $data_q2['NmMsCoaProjectDt'];

                                                        echo "<option value=" . $KdMsCoaProjectDt . ">".$KdMsCoaProjectDt.' - '.$NmMsCoaProjectDt. "</option>";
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
                                    <textarea class="form-control form-control-sm" rows="3"  required id="KetBarangForm" spellcheck="false" placeholder="Description (Optional)"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="reset" id="BtnReset_EditBarang"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditBarang" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_EditBarang" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditBarang" class="btn btn-warning btn-sm col-3">Update</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
