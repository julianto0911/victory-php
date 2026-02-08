<div id="Form_DelLoanSat" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelLoanSat"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_DelLoanSat" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProject_FormDelLoanSat" class="col-sm col-form-label text-muted">Operating unit</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormDelLoanSat">
                            </div>
                        </div>

                        <div class="row">
                            <label for="PeriodeKata_Hd_FormDelLoanSat" class="col-sm col-form-label text-muted">Periode</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="PeriodeKata_Hd_FormDelLoanSat">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdRptEmpLoanSatuan_FormDelLoanSat" class="col-sm col-form-label text-muted">Loan ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdRptEmpLoanSatuan_FormDelLoanSat">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdEmpLoanSatuan_FormDelLoanSat" class="col-sm col-form-label text-muted">Employee ID</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="IdEmpLoanSatuan_FormDelLoanSat">
                            </div>
                        </div>

                        <div class="row ">
                            <label for="NmEmpLoanSatuan_FormDelLoanSat" class="col-sm col-form-label text-muted">Employee Name</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmEmpLoanSatuan_FormDelLoanSat">
                            </div>
                        </div>


                    </div>

                    <input type="text" id="IdProject_FormDelLoanSat" readonly hidden>
                    <input type="text" id="LastIdPay_FormDelLoanSat" readonly hidden>
                    <input type="text" id="TabWindow_FormDelLoanSat" readonly hidden>
                    <input type="text" id="Periode_Hd_FormDelLoanSat" readonly hidden>
                    <input type="text" id="TglAwal_FormDelLoanSat" readonly hidden>
                    <input type="text" id="TglAkhir_FormDelLoanSat" readonly hidden>
                    <input type="text" id="TglCutoff_Hd_FormDelLoanSat" readonly hidden>

                    <button type="reset" id="BtnReset_DelLoanSat"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelLoanSat">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelLoanSat" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelLoanSat" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>


<!--
<script type="text/javascript">
    $(document).ready(function() {
        $("#Validasi_FormDelLoanSat").on('change', function() {
            if ($(this).is(':checked')) {
                var Validasi_FormDelLoanSat = 1;
                var Periode_Hd_FormDelLoanSat = $('#Periode_Hd_FormDelLoanSat').val();
                var IdProject_FormDelLoanSat = $('#IdProject_FormDelLoanSat').val();
            } else {
                var Validasi_FormDelLoanSat = 0;
            }

            $("#loaderIcon-DetailLoan").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/Detail_DelLoanSat.php',
                data: 'Validasi_FormDelLoanSat=' + Validasi_FormDelLoanSat + '&Periode_Hd_FormDelLoanSat=' + Periode_Hd_FormDelLoanSat + '&IdProject_FormDelLoanSat=' + IdProject_FormDelLoanSat,
                success: function(data) {
                    $("#DetailLoan").html(data);
                    $("#loaderIcon-DetailLoan").hide();
                }
            });
        });
    });
</script>
-->