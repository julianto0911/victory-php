<div id="Form_AddLoan" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddLoan"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_AddLoan" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProject_FormAddLoan" class="col-sm col-form-label text-muted">Operating unit</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormAddLoan">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="PeriodeKata_Hd_FormAddLoan" class="col-sm col-form-label text-muted">Periode</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="PeriodeKata_Hd_FormAddLoan">
                            </div>
                        </div>

                        <!--
                        <div class="row form-group">
                            <div class="col-sm">
                                <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                    <input type="checkbox" class="custom-control-input" id="Validasi_FormAddLoan">
                                    <label class="custom-control-label" for="Validasi_FormAddLoan">Check Here to continue</label>
                                </div>
                            </div>
                        </div>


                        <span id="DetailLoan"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailLoan" style="display:none" />
                        -->

                    </div>

                    <input type="text" id="IdProject_FormAddLoan" readonly hidden>
                    <input type="text" id="LastIdPay_FormAddLoan" readonly hidden>
                    <input type="text" id="TabWindow_FormAddLoan" readonly hidden>
                    <input type="text" id="Periode_Hd_FormAddLoan" readonly hidden>

                    <input type="text" id="TglAwal_FormAddLoan" readonly hidden>
                    <input type="text" id="TglAkhir_FormAddLoan" readonly hidden>

                    <input type="text" id="TglCutoff_Hd_FormAddLoan" readonly hidden>

                    <button type="reset" id="BtnReset_AddLoan"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddLoan">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddLoan" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddLoan" class="btn btn-info btn-xs col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>


<!--
<script type="text/javascript">
    $(document).ready(function() {
        $("#Validasi_FormAddLoan").on('change', function() {
            if ($(this).is(':checked')) {
                var Validasi_FormAddLoan = 1;
                var Periode_Hd_FormAddLoan = $('#Periode_Hd_FormAddLoan').val();
                var IdProject_FormAddLoan = $('#IdProject_FormAddLoan').val();
            } else {
                var Validasi_FormAddLoan = 0;
            }

            $("#loaderIcon-DetailLoan").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/Detail_AddLoan.php',
                data: 'Validasi_FormAddLoan=' + Validasi_FormAddLoan + '&Periode_Hd_FormAddLoan=' + Periode_Hd_FormAddLoan + '&IdProject_FormAddLoan=' + IdProject_FormAddLoan,
                success: function(data) {
                    $("#DetailLoan").html(data);
                    $("#loaderIcon-DetailLoan").hide();
                }
            });
        });
    });
</script>
-->