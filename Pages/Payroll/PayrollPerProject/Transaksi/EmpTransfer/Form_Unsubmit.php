<div id="Form_Unsubmit" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Unsubmit"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Unsubmit" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="TglTrTransfer_FormUnsubmit" class="col-sm col-form-label text-muted">Transaction Date</label>
                            <div class="col-sm-9">
                                <div class="input-group date" id="TglTrTransfer" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglTrTransfer" id="TglTrTransfer_FormUnsubmit" placeholder="Select Date" />
                                    <div class="input-group-append" data-target="#TglTrTransfer" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="IdEmployee_FormUnsubmit" class="col-sm col-form-label text-muted">Employee Id</label>
                            <div class="col-sm-9">
                                <select class="form-control form-control-sm" id="IdEmployee_FormUnsubmit" required style="pointer-events: none;">
                                    <option value="" hidden selected disabled>Select your employee list</option>
                                    <?php
                                    $q1 = mysqli_query($koneksi, "SELECT IdEmployee, NmEmployee FROM payroll_ms_employee WHERE IdProject = '" . $IdProjectDefault . "' ORDER BY NmEmployee");
                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $IdEmployee = $data_q1['IdEmployee'];
                                        $NmEmployee = $data_q1['NmEmployee'];
                                        echo "<option value=" . $IdEmployee . ">" . $IdEmployee . ' - ' . $NmEmployee . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetTransfer_FormUnsubmit" class="col-sm col-form-label text-muted">Notes</label>
                            <div class="col-sm-9">
                                <textarea id="KetTransfer_FormUnsubmit" class="form-control form-control-sm" placeholder="Required" spellcheck="false"></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group row">
                                    <label for="SwitchDetailUnsubmit" class="col-sm col-form-label text-muted"></label>
                                    <div class="col-sm-9">
                                        <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                            <input type="checkbox" class="custom-control-input" id="SwitchDetailUnsubmit">
                                            <label class="custom-control-label" for="SwitchDetailUnsubmit">View Detail ?</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailUnsubmit"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailUnsubmit" style="display:none" />



                        <!-- default value -->
                        <input type="number" id="IdProjectDefault_FormUnsubmit" readonly hidden>
                        <input type="number" id="IdTrTransfer_FormUnsubmit" readonly hidden>
                        <input type="number" id="TransferType_FormUnsubmit" readonly hidden>
                        <input type="text" id="IdTujuan_FormUnsubmit" readonly hidden>
                        <input type="text" id="NmProjectDefault_FormUnsubmit" readonly hidden>


                        <button type="reset" id="BtnReset_Unsubmit"></button>

                    </div>

                    <div class="modal-footer">
                        <div id="Loading_Unsubmit">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_Unsubmit" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_Unsubmit" class="btn btn-outline-info btn-xs col-3">Unsubmit</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<!-- detail delete -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#SwitchDetailUnsubmit").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdEmployee_FormDel = $('#IdEmployee_FormUnsubmit').val();
                var IdProjectDefault_FormDel = $('#IdProjectDefault_FormUnsubmit').val();
                var IdTrTransfer_FormDel = $('#IdTrTransfer_FormUnsubmit').val();
                var TransferType_FormDel = $('#TransferType_FormUnsubmit').val();
                var IdTujuan_FormDel = $('#IdTujuan_FormUnsubmit').val();
                var NmProjectDefault_FormDel = $('#NmProjectDefault_FormUnsubmit').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailUnsubmit").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Payroll/PayrollPerProject/Transaksi/EmpTransfer/Form_DelDetail.php',
                data: 'IdEmployee_FormDel=' + IdEmployee_FormDel + '&IdProjectDefault_FormDel=' + IdProjectDefault_FormDel + '&NilaiValidasi=' + NilaiValidasi + '&IdTrTransfer_FormDel=' + IdTrTransfer_FormDel + '&TransferType_FormDel=' + TransferType_FormDel + '&IdTujuan_FormDel=' + IdTujuan_FormDel + '&NmProjectDefault_FormDel=' + NmProjectDefault_FormDel,

                success: function(data) {
                    $("#DetailUnsubmit").html(data);
                    $("#loaderIcon-DetailUnsubmit").hide();
                }
            });
        });
    });
</script>