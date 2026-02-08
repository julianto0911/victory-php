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
                        <div class="form-group row">
                            <label for="IdEmployee_FormEdit" class="col-sm col-form-label text-muted">Transaction Date</label>
                            <div class="col-sm-9">
                                <div class="input-group date" id="TglTrTransfer" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglTrTransfer" id="TglTrTransfer_FormEdit" placeholder="Select Date" />
                                    <div class="input-group-append" data-target="#TglTrTransfer" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdEmployee_FormEdit" class="col-sm col-form-label text-muted">Employee Id</label>
                            <div class="col-sm-9">
                                <select class="form-control form-control-sm" id="IdEmployee_FormEdit" required style="pointer-events: none;">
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

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group row">
                                    <label for="IdEmployee_FormEdit" class="col-sm col-form-label text-muted"></label>
                                    <div class="col-sm-9">
                                        <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" id="SwitchDetail1">
                                            <label class="custom-control-label" for="SwitchDetail1">View Detail ?</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailEdit1"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailEdit1" style="display:none" />

                        <div class="form-group row">
                            <label for="TransferType_FormEdit" class="col-sm col-form-label text-muted">Transfer Type</label>
                            <div class="col-sm-9">
                                <select class="form-control form-control-sm" id="TransferType_FormEdit" required>
                                    <option value="" selected disabled>Select</option>
                                    <option value="1">Pindah Cabang</option>
                                    <option value="2">test</option>
                                </select>
                            </div>
                        </div>

                        <span id="DetailEdit2"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailEdit2" style="display:none" />

                        <div class="form-group row">
                            <label for="KetTransfer_FormEdit" class="col-sm col-form-label text-muted">Notes</label>
                            <div class="col-sm-9">
                                <textarea id="KetTransfer_FormEdit" class="form-control form-control-sm" placeholder="Required" spellcheck="false"></textarea>
                            </div>
                        </div>



                        <!-- default value -->
                        <input type="number" id="IdProjectDefault_FormEdit" readonly hidden>
                        <input type="number" id="IdTrTransfer_FormEdit" readonly hidden>

                        <button type="reset" id="BtnReset_Edit"></button>

                    </div>

                    <div class="modal-footer">
                        <div id="Loading_Edit">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_Edit" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_Edit" class="btn btn-warning btn-xs col-3">Update</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<!-- Detail 1 -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#SwitchDetail1").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdEmployee_FormAdd = $('#IdEmployee_FormEdit').val();
                var IdProjectDefault_FormAdd = $('#IdProjectDefault_FormEdit').val();

            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailEdit1").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Payroll/PayrollPerProject/Transaksi/EmpTransfer/Form_EditDetail1.php',
                data: 'IdEmployee_FormAdd=' + IdEmployee_FormAdd + '&IdProjectDefault_FormAdd=' + IdProjectDefault_FormAdd + '&NilaiValidasi=' + NilaiValidasi,

                success: function(data) {
                    $("#DetailEdit1").html(data);
                    $("#loaderIcon-DetailEdit1").hide();
                }
            });
        });
    });
</script>

<!-- detauil 2-->
<script type="text/javascript">
    $(document).ready(function() {
        $('#TransferType_FormEdit').change(function() {

            var IdEmployee_FormAdd = $('#IdEmployee_FormEdit').val();
            var IdProjectDefault_FormAdd = $('#IdProjectDefault_FormEdit').val();
            var TypeTransfer_FormAdd = $('#TransferType_FormEdit').val();


            $("#loaderIcon-DetailEdit2").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Payroll/PayrollPerProject/Transaksi/EmpTransfer/Form_AddDetail2.php',
                data: 'IdEmployee_FormAdd=' + IdEmployee_FormAdd + '&IdProjectDefault_FormAdd=' + IdProjectDefault_FormAdd + '&TypeTransfer_FormAdd=' + TypeTransfer_FormAdd,
                success: function(data) {

                    $("#DetailEdit2").html(data);
                    $("#loaderIcon-DetailEdit2").hide();
                }
            });
        });
    });
</script>

<script>
    $('#TglTrTransfer').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>