<div id="Form_AddTrDoc" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddTrDoc"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddTrDoc" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-hotel"></i></span>
                                    </div>
                                    <select class="form-control select2"  id="IdProject" required style="width: 90%;">  
                                                <option value="" hidden selected disabled>Project</option>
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
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-book"></i></span>
                                    </div>
                                    <select class="form-control select2"  id="IdMsDoc" required style="width: 90%;">  
                                                <option value="" hidden selected disabled>Type  Document</option>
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
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-upload"></i></span>
                                            </div>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="FileTrProjectDoc">
                                                <label class="custom-file-label">Upload file</label>
                                            </div>
                                        </div>
                                </div>  
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-info-circle"></i></span>
                                    </div>
                                    <textarea class="form-control" rows="5"  required id="KetTrProjectDoc" spellcheck="false" placeholder="Keterangan (optional)"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>


                    <button type="reset" id="BtnReset_AddTrDoc"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddTrDoc" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_AddTrDoc" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddTrDoc" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

