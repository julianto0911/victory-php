<div id="Form_DelAllLoan" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelAllLoan"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div id="PesanError_DelAllLoan" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="NmProject_FormDelAllLoan" class="col-sm col-form-label text-muted">Operating unit</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="NmProject_FormDelAllLoan">
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="PeriodeKata_Hd_FormDelAllLoan" class="col-sm col-form-label text-muted">Periode</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control form-control-sm" id="PeriodeKata_Hd_FormDelAllLoan">
                            </div>
                        </div>


                    </div>

                    <input type="text" id="IdProject_FormDelAllLoan" readonly hidden>
                    <input type="text" id="LastIdPay_FormDelAllLoan" readonly hidden>
                    <input type="text" id="TabWindow_FormDelAllLoan" readonly hidden>
                    <input type="text" id="Periode_Hd_FormDelAllLoan" readonly hidden>
                    <input type="text" id="TglAwal_FormDelAllLoan" readonly hidden>
                    <input type="text" id="TglAkhir_FormDelAllLoan" readonly hidden>
                    <input type="text" id="TglCutoff_Hd_FormDelAllLoan" readonly hidden>

                    <button type="reset" id="BtnReset_DelAllLoan"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelAllLoan">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_DelAllLoan" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelAllLoan" class="btn btn-danger btn-xs col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>


<!--
<script type="text/javascript">
    $(document).ready(function() {
        $("#Validasi_FormDelAllLoan").on('change', function() {
            if ($(this).is(':checked')) {
                var Validasi_FormDelAllLoan = 1;
                var Periode_Hd_FormDelAllLoan = $('#Periode_Hd_FormDelAllLoan').val();
                var IdProject_FormDelAllLoan = $('#IdProject_FormDelAllLoan').val();
            } else {
                var Validasi_FormDelAllLoan = 0;
            }

            $("#loaderIcon-DetailLoan").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Payroll/PayrollPerProject/PayrollManagement/PayrollProcessing/DetailTransaksi/Detail_DelAllLoan.php',
                data: 'Validasi_FormDelAllLoan=' + Validasi_FormDelAllLoan + '&Periode_Hd_FormDelAllLoan=' + Periode_Hd_FormDelAllLoan + '&IdProject_FormDelAllLoan=' + IdProject_FormDelAllLoan,
                success: function(data) {
                    $("#DetailLoan").html(data);
                    $("#loaderIcon-DetailLoan").hide();
                }
            });
        });
    });
</script>
-->