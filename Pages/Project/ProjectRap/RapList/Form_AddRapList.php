<div id="Form_AddRapList" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddRapList"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddRapList" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small"> Project</label>
                                    <select class="form-control select2"  id="IdProject" required style="width: 100%;">  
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
                                    <textarea class="form-control" rows="5"  required id="KetTrRapHd" spellcheck="false" placeholder="Keterangan (Optional)"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="reset" id="BtnReset_AddRapList"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddRapList" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_AddRapList" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddRapList" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>
