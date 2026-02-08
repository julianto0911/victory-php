<div id="Form_AddBuku" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddBuku"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddBuku" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="row">
                            <label for="NmProjectDefault_FormAddBuku" class="col-sm col-form-label text-muted">Project</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDefault_FormAddBuku">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="IdEmployee_FormAddBuku" class="col-sm col-form-label text-muted">Name</label>
                            <div class="col-sm-8">

                                <select class="form-control form-control-sm select2" style="width: 100%;" id="IdEmployee_FormAddBuku">
                                    <option value="" disabled hidden selected>Search employee name</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                        IdEmployee,
                                                                        NmEmployee
                                                                    FROM
                                                                        payroll_ms_employee
                                                                    WHERE
                                                                        StatusEmployee = 'A' AND
                                                                        IdProject = '$IdProjectDefault'
                                                                ");
                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdEmployee = $data_q1['IdEmployee'];
                                        $NmEmployee = $data_q1['NmEmployee'];

                                        echo "<option value='$IdEmployee'>$IdEmployee - $NmEmployee</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>


                        <input type="number" id="IdProjectDefault_FormAddBuku" hidden readonly>

                        <button type="reset" id="BtnReset_AddBuku"></button>

                        <div class="row form-group">
                            <div class="col-sm text-left">
                                <div id="Loading_AddBuku">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AddBuku" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddBuku" class="btn btn-info btn-xs col-6">Open</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>