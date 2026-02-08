<div id="Form_AddDetail" class="modal fade bg-black">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddDetail"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddDetail" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Document No</label>
                                    <input type="text" id="IdTrCashBankHd_FormAddDetail" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Flow Type</label>
                                    <input type="text" id="NmHeader_FormAddDetail" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Sumber Dana</label>
                                    <input type="text" id="KetMasukDana_FormAddDetail" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="SwitchLanjut">
                                        <label class="custom-control-label" for="SwitchLanjut">Click disini untuk menambah peruntukan transaksi ini</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="text" id="KeluarMasuk_FormAddDetail" hidden>

                        <span id="DetailAddDetail"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailAddDetail" style="display:none" />


                    </div>

                    <button type="reset" id="BtnReset_AddDetail"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddDetail">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddDetail" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddDetail" class="btn btn-warning btn-sm col-3">Add</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

                        
<!-- switch Mode --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#SwitchLanjut").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var KeluarMasuk_FormAddDetail =  $('#KeluarMasuk_FormAddDetail').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailAddDetail").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/Bank/Manual/DetailAddDetail.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&KeluarMasuk_FormAddDetail=' + KeluarMasuk_FormAddDetail,
                    success: function(data) {

                        $("#DetailAddDetail").html(data);
                        $("#loaderIcon-DetailAddDetail").hide();
                    }
                });
            });
        });
    </script>
