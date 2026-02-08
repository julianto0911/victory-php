<div id="Form_AddPay" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddPay"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddPay" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted">Document No</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" class="form-control form-control-sm" id="IdSpkUpahHd_FormAddPay">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="SwichCekTrans">
                                        <label class="custom-control-label" for="SwichCekTrans">Check Transaction</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailCekTrans"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCekTrans" style="display:none" />

                    </div>

                    <input type="number" id="IdProjectDefault_FormAddPay" readonly hidden>
                    <input type="number" id="IdTaskHd_FormAddPay" readonly hidden>
                    <input type="text" id="AsalTransaksi_FormAddPay" readonly hidden>
                    <input type="text" id="NmProjectDefault_FormAddPay" readonly hidden>
                    <input type="text" id="TelegramNotif_FormAddPay" readonly hidden>
                    <input type="text" id="IdMandor_FormAddPay" readonly hidden> <!-- id supplier -->


                    <button type="reset" id="BtnReset_AddPay"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddPay">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddPay" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddPay" class="btn btn-warning btn-sm col-3">Add Payment</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch DetailCekTrans -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#SwichCekTrans").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdSpkUpahHd_FormAddPay = $('#IdSpkUpahHd_FormAddPay').val();
                var IdProjectDefault_FormAddPay = $('#IdProjectDefault_FormAddPay').val();
                var IdTaskHd_FormAddPay = $('#IdTaskHd_FormAddPay').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailCekTrans").show();

            $.ajax({
                cache: false,
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/Finance/Detail_Pay.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_FormAddPay=' + IdSpkUpahHd_FormAddPay + '&IdProjectDefault_FormAddPay=' + IdProjectDefault_FormAddPay + '&IdTaskHd_FormAddPay=' + IdTaskHd_FormAddPay,
                success: function(data) {

                    $("#DetailCekTrans").html(data);
                    $("#loaderIcon-DetailCekTrans").hide();
                }
            });
        });
    });
</script>