<div id="Form_Add" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Add"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Add" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row">
                            <label for="NmKas_Form" class="col-sm col-form-label text-muted">Cash Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmKas_Form" spellcheck="false">
                            </div>
                        </div>

                        <div class="row mb-1">
                            <label for="IdProject_Form" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-8">
                                <select id="IdProject_Form" class="form-control select2">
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
                            <label for="KdCoaAcc_Form" class="col-sm col-form-label text-muted">Account</label>

                            <div class="col-sm-8">
                                <select id="KdCoaAcc_Form" class="form-control select2">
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
                            <label for="Ket_Form" class="col-sm col-form-label text-muted">Description</label>
                            <div class="col-8">
                                <textarea class="form-control form-control-sm" id="Ket_Form" placeholder="Optional" rows="3"></textarea>
                            </div>
                        </div>

                        <button type="reset" id="BtnReset_Add"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_Add">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_Add" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_Add" class="btn btn-primary btn-xs col-6">Save</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>