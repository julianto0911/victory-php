<div id="Form_DelRem" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelRem"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelRem" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdReminderHd_FormDelRem" class="col-sm col-form-label text-muted">ID</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="IdReminderHd_FormDelRem">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdAsset_FormDelRem" class="col-sm col-form-label text-muted">ID Asset</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="IdAsset_FormDelRem">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmAsset_FormDelRem" class="col-sm col-form-label text-muted">Asset Name</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="NmAsset_FormDelRem">
                            </div>
                        </div>

                        <div class="row">
                            <label for="DueDate_FormDelRem" class="col-sm col-form-label text-muted">Due Date</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="DueDate_FormDelRem">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmMsReminder_FormDelRem" class="col-sm col-form-label text-muted">Reminder</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control form-control-sm" id="NmMsReminder_FormDelRem">
                            </div>
                        </div>


                        <div class="row">
                            <label for="IdProjectLokasiAlat_FormDelRem" class="col-sm col-form-label text-muted">Location</label>
                            <div class="col-sm-9">
                                <select class="form-control form-control-sm" id="IdProjectLokasiAlat_FormDelRem" style="pointer-events: none;">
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
                            <label for="CatReminder_FormDelRem" class="col-sm col-form-label text-muted">Description</label>
                            <div class="col-sm-9">
                                <textarea class="form-control form-control-sm" id="CatReminder_FormDelRem" rows="3"></textarea>
                            </div>
                        </div>

                    </div>

                    <button type="reset" id="BtnReset_DelRem"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelRem">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelRem" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelRem" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>