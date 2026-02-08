<div id="Form_AddSales" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddSales"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddSales" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row form-group">
                            <label for="NmProjectDefault_FormAddSales" class="col-sm text-muted col-form-label text-xs">Sales Under Project</label>
                            <div class="col-12">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDefault_FormAddSales">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="IdCustomer_FormAddSales" class="col-sm col-form-label text-muted text-xs">Customer</label>
                            <div class="col-12">
                                <select class="form-control select2" style="width: 100%;" id="IdCustomer_FormAddSales">
                                    <option value="" hidden selected disabled>Select One</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                    IdCustomer,
                                                                    NmCustomer
                                                                FROM
                                                                    ms_customer
                                                                WHERE
                                                                    StatusCust = 'y'
                                                                ORDER BY
                                                                    IdCustomer
                                                            ");
                                    while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                        $IdCustomer = $data_q1['IdCustomer'];
                                        $NmCustomer = $data_q1['NmCustomer'];

                                        echo "<option value = $IdCustomer>$IdCustomer - $NmCustomer</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <input type="text" id="PakaiRapDefault_FormAddSales" hidden readonly>
                        <input type="number" id="IdProjectDefault_FormAddSales" hidden readonly>

                        <button type="reset" id="BtnReset_AddSales"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddSales">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AddSales" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddSales" class="btn btn-warning btn-xs col-6">Create</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>