<div id="Form_EditTax" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditTax"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditTax" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <label for="IdProject_FormEditTax" class="col-sm-2 col-form-label">Project</label>
                                <div class="col-sm-5">
                                    <input type="number" class="form-control form-control-sm border-danger" id="IdProject_FormEditTax">
                                </div>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm border-danger" id="NmProject_FormEditTax">
                                </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdEmp_FormEditTax" class="col-sm-2 col-form-label">Employee</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control form-control-sm border-danger" id="IdEmp_FormEditTax">
                                </div>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm border-danger" id="NmTax_FormEditTax" placeholder="employee name">
                                </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdSubjectPajak_FormEditTax" class="col-sm-2 col-form-label">Status Pajak</label>
                                <div class="col-sm-5">
                                    <select class="form-control form-control-sm"  id="IdSubjectPajak_FormEditTax" required>  
                                        <option value="" selected disabled>Subject Pajak</option>
                                        <option value="1">Pegawai Tetap</option>
                                        <option value="2">Pegawai Tidak Tetap</option>  
                                    </select>
                                </div>
                                <div class="col-sm">
                                    <select class="form-control form-control-sm"  id="IdStatusPtkp_FormEditTax" required>  
                                        <option value="" selected disabled>Status PTKP</option>
                                            <?php
                                                $q1 = mysqli_query($koneksi, "SELECT IdStatusPtkp, NmStatusPtkp FROM ms_status_ptkp WHERE StatusId = 'y' ORDER BY IdStatusPtkp");
                                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                                        $IdStatusPtkp = $data_q1['IdStatusPtkp'];
                                                        $NmStatusPtkp = $data_q1['NmStatusPtkp'];
                                                        echo "<option value=" . $IdStatusPtkp . ">" .$NmStatusPtkp. "</option>";
                                                    }
                                            ?>
                                    </select>
                                    </select>
                                </div>
                                
                        </div>

                        <div class="form-group row">
                            <label for="Npwp_FormEditTax" class="col-sm-2 col-form-label">Npwp</label>
                                <div class="col-sm">
                                    <input type="text" class="form-control form-control-sm" id="Npwp_FormEditTax">
                                </div>
                        </div>
                    </div>


                    <button type="reset" id="BtnReset_EditTax"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditTax">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditTax" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditTax" class="btn btn-warning btn-xs col-3">Edit NPWP</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>