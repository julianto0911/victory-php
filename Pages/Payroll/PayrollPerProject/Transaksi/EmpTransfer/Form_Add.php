<div id="Form_Add" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Add"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Add" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <label for="IdEmployee_FormEdit" class="col-sm col-form-label text-muted">Transaction Date</label>
                            <div class="col-sm-9">
                                <div class="input-group date" id="TglTrTransferAdd" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglTrTransferAdd" id="TglTrTransfer_FormAdd" placeholder="Select Date" />
                                    <div class="input-group-append" data-target="#TglTrTransferAdd" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdEmployee_FormAdd" class="col-sm col-form-label text-muted">Employee Id</label>
                            <div class="col-sm-9">
                                <select class="form-control select2" id="IdEmployee_FormAdd" required>
                                    <option value="" hidden selected disabled>Select your employee list</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT IdEmployee, NmEmployee FROM payroll_ms_employee WHERE StatusEmployee = 'A' AND IdProject = '" . $IdProjectDefault . "' ORDER BY NmEmployee");
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $IdEmployee = $data_q1['IdEmployee'];
                                        $NmEmployee = $data_q1['NmEmployee'];
                                        echo "<option value=" . $IdEmployee . ">" . $IdEmployee . ' - ' . $NmEmployee . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <span id="DetailAdd1"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailAdd1" style="display:none" />

                        <div class="form-group row">
                            <label for="TypeTransfer_FormAdd" class="col-sm col-form-label text-muted">Transfer Type</label>
                            <div class="col-sm-9">
                                <select class="form-control form-control-sm" id="TypeTransfer_FormAdd" required>
                                    <option value="" selected disabled>Select</option>
                                    <option value="1">Pindah Cabang</option>
                                    <option value="2">test</option>
                                </select>
                            </div>
                        </div>

                        <span id="DetailAdd2"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailAdd2" style="display:none" />

                        <div class="form-group row">
                            <label for="KetTransfer_FormAdd" class="col-sm col-form-label text-muted">Notes</label>
                            <div class="col-sm-9">
                                <textarea id="KetTransfer_FormAdd" class="form-control form-control-sm" placeholder="Required" spellcheck="false"></textarea>
                            </div>
                        </div>




                        <!-- default value -->
                        <input type="number" id="IdProjectDefault_FormAdd" hidden readonly>

                        <button type="reset" id="BtnReset_Add"></button>

                    </div>
                    <div class="modal-footer">
                        <div id="Loading_Add">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_Add" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_Add" class="btn btn-info btn-xs col-3">Save</button>
                    </div>

                    <!-- Detail 1 employee -->
                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#IdEmployee_FormAdd').change(function() {

                                var IdEmployee_FormAdd = $('#IdEmployee_FormAdd').val();
                                var IdProjectDefault_FormAdd = $('#IdProjectDefault_FormAdd').val();

                                $("#loaderIcon-DetailAdd1").show();

                                $.ajax({
                                    type: 'POST',
                                    url: 'Pages/Payroll/PayrollPerProject/Transaksi/EmpTransfer/Form_AddDetail1.php',
                                    data: 'IdEmployee_FormAdd=' + IdEmployee_FormAdd + '&IdProjectDefault_FormAdd=' + IdProjectDefault_FormAdd,
                                    success: function(data) {

                                        $("#DetailAdd1").html(data);
                                        $("#loaderIcon-DetailAdd1").hide();
                                    }
                                });
                            });
                        });
                    </script>

                    <!-- Detail 2 Mutasi type -->
                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#TypeTransfer_FormAdd').change(function() {

                                var IdEmployee_FormAdd = $('#IdEmployee_FormAdd').val();
                                var IdProjectDefault_FormAdd = $('#IdProjectDefault_FormAdd').val();
                                var TypeTransfer_FormAdd = $('#TypeTransfer_FormAdd').val();


                                $("#loaderIcon-DetailAdd2").show();

                                $.ajax({
                                    type: 'POST',
                                    url: 'Pages/Payroll/PayrollPerProject/Transaksi/EmpTransfer/Form_AddDetail2.php',
                                    data: 'IdEmployee_FormAdd=' + IdEmployee_FormAdd + '&IdProjectDefault_FormAdd=' + IdProjectDefault_FormAdd + '&TypeTransfer_FormAdd=' + TypeTransfer_FormAdd,
                                    success: function(data) {

                                        $("#DetailAdd2").html(data);
                                        $("#loaderIcon-DetailAdd2").hide();
                                    }
                                });
                            });
                        });
                    </script>

                    <script>
                        $('#TglTrTransferAdd').datetimepicker({
                            format: 'DD-MM-YYYY',
                            autoclose: true,
                            todayHighlight: true
                        });
                    </script>


                </form>

            </div>

        </div>
    </div>
</div>