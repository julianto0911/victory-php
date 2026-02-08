<div id="Form_Edit" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Edit"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Edit" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row">
                            <label for="IdCash_FormEdit" class="col-sm col-form-label text-muted">ID Cash</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdCash_FormEdit" spellcheck="false">
                            </div>
                        </div>

                        <div class="row">
                            <label for="Status_FormEdit" class="col-sm col-form-label text-muted">Status</label>
                            <div class="col-sm-8">
                                <select class="form-control form-control-sm" id="Status_FormEdit">
                                    <option value="y">Active</option>
                                    <option value="n">Passive</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmKas_FormEdit" class="col-sm col-form-label text-muted">Cash Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmKas_FormEdit" spellcheck="false">
                            </div>
                        </div>

                        <div class="row mb-1">
                            <label for="IdProject_FormEdit" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-8">
                                <select id="IdProject_FormEdit" class="form-control select2">
                                    <option class="hidden selected disabled"></option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                        IdProject,
                                                                        NmProject
                                                                    FROM
                                                                        tr_project
                                                                    WHERE
                                                                        StatusProject != 'y'
                                                                ");
                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdProject = $data_q1['IdProject'];
                                        $NmProject = $data_q1['NmProject'];

                                        echo "<option value='$IdProject'>$IdProject - $NmProject</option>";
                                    }

                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-1">
                            <label for="KdCoa_FormEdit" class="col-sm col-form-label text-muted">Account</label>

                            <div class="col-sm-8">
                                <select id="KdCoa_FormEdit" class="form-control select2">
                                    <option class="hidden selected disabled"></option>

                                    <?php
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                        KdCoaDetail,
                                                                        NmCoaDetail
                                                                    FROM
                                                                        mscoa4_detail
                                                                    WHERE
                                                                        StatusCoaDetail = 'y'
                                                                ");
                                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                        $KdCoaDetail = $data_q2['KdCoaDetail'];
                                        $NmCoaDetail = $data_q2['NmCoaDetail'];

                                        echo "<option value='$KdCoaDetail'>$KdCoaDetail - $NmCoaDetail</option>";
                                    }

                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="Ket_FormEdit" class="col-sm col-form-label text-muted">Description</label>
                            <div class="col-8">
                                <textarea class="form-control form-control-sm" id="Ket_FormEdit" placeholder="Optional" rows="3"></textarea>
                            </div>
                        </div>

                        <button type="reset" id="BtnReset_Edit"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_Edit">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_Edit" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_Edit" class="btn btn-warning btn-xs col-6">Update</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>