<div id="Form_AddBarang" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddBarang"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddBarang" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Nama Barang</label>
                                    <input type="text" class="form-control form-control-sm" id='NmBarang' placeholder="Item Name" spellcheck="false">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Merek</label>
                                    <select class="form-control form-control-sm select2"  id="IdMsMerek" required style="width: 100%;"> 
                                        <option value="" hidden selected disabled>Choose item brand</option>
                                            <?php
                                                $q1 = mysqli_query($koneksi, "SELECT IdMsMerek, NmMsMerek FROM ms_inventory_merek WHERE StatusMsMerek = 'y' ORDER BY NmMsMerek");
                                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                                        $IdMsMerek = $data_q1['IdMsMerek'];
                                                        $NmMsMerek = $data_q1['NmMsMerek'];

                                                        echo "<option value=" . $IdMsMerek . ">" .$NmMsMerek. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Satuan</label>
                                    <select class="form-control form-control-sm select2"  id="IdMsItemSat" required style="width: 100%;"> 
                                        <option value="" hidden selected disabled>Select Unit</option>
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
                                    <label class="text-muted small">Item Material Account</label>
                                    <select class="form-control form-control-sm select2"  id="KdMsCoaProjectDt" required style="width: 100%;"> 
                                        <option value="" hidden selected disabled>Chart Of Account</option>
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
                                    <textarea class="form-control form-control-sm" rows="3"  required id="KetMsBarang" spellcheck="false" placeholder="Description (Optional)"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    

                    <button type="reset" id="BtnReset_AddBarang"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddBarang" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_AddBarang" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddBarang" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
