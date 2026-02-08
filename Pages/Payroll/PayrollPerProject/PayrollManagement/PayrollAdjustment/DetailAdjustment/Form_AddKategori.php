<div id="Form_AddKategori" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddKategori"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddKategori" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProjectDefault_FormAddKategori" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDefault_FormAddKategori">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdHd_FormAddKategori" class="col-sm col-form-label text-muted">Adjustment ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdHd_FormAddKategori">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="aaaaa" class="col-sm col-form-label text-muted">Category</label>
                            <div class="col-sm-7">
                                <select class="form-control form-control-sm" id="IdCriteria_FormAddKategori">
                                    <option value="" hidden>Choose One</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                        IdMsKatAdj,
                                                                        NmKat
                                                                    FROM
                                                                        ms_kategori_adj
                                                                    WHERE
                                                                        StatusKat = 'Y'
                                                                ");

                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdMsKatAdj = $data_q1['IdMsKatAdj'];
                                        $NmKat = $data_q1['NmKat'];

                                        echo "<option value='$IdMsKatAdj'>$NmKat</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <input type="number" id="IdProjectDefault_FormAddKategori" hidden>
                        <input type="text" id="AsalBack_FormAddKategori" hidden>

                        <button type="reset" id="BtnReset_AddKategori"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddKategori">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AddKategori" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddKategori" class="btn btn-primary btn-xs col-6">Save</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>