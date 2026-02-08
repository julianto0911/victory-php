<div id="Form_ProsesRem" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ProsesRem"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ProsesRem" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdReminderHd_FormProsesRem" class="col-sm col-form-label text-muted">ID</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="IdReminderHd_FormProsesRem">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdAsset_FormProsesRem" class="col-sm col-form-label text-muted">ID Asset</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="IdAsset_FormProsesRem">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmAsset_FormProsesRem" class="col-sm col-form-label text-muted">Asset Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="NmAsset_FormProsesRem">
                            </div>
                        </div>

                        <div class="row">
                            <label for="DueDate_FormProsesRem" class="col-sm col-form-label text-muted">Due Date</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="DueDate_FormProsesRem">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmMsReminder_FormProsesRem" class="col-sm col-form-label text-muted">Reminder</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="NmMsReminder_FormProsesRem">
                            </div>
                        </div>


                        <div class="row">
                            <label for="IdProjectLokasiAlat_FormProsesRem" class="col-sm col-form-label text-muted">Location</label>
                            <div class="col-sm-9">
                                <select class="form-control form-control-sm" id="IdProjectLokasiAlat_FormProsesRem" style="pointer-events: none;">
                                    <option value="" disabled hidden selected>No Location Detected</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                        tr_project.IdProject AS IdProjectOwner,
                                                                        tr_project.NmProject AS NmProjectOwner
                                                                    FROM
                                                                        tr_project
                                                                    WHERE
                                                                        tr_project.StatusProject = 'a'
                                                                ");
                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdProjectOwner = $data_q1['IdProjectOwner'];
                                        $NmProjectOwner = $data_q1['NmProjectOwner'];

                                        echo '<option value="' . $IdProjectOwner . '">' . $NmProjectOwner . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <label for="CatReminder_FormProsesRem" class="col-sm col-form-label text-muted">Description</label>
                            <div class="col-sm-9">
                                <textarea class="form-control form-control-sm" id="CatReminder_FormProsesRem" rows="3"></textarea>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <span><i class="fa-solid fa-circle-info fa-beat text-warning"></i> This transaction will be forwarded as a service and maintenance request</span>
                            </div>
                        </div>

                    </div>

                    <button type="reset" id="BtnReset_ProsesRem"></button>

                    <div class="modal-footer">
                        <div id="Loading_ProsesRem">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_ProsesRem" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ProsesRem" class="btn btn-info btn-xs col-3">Process Now</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>