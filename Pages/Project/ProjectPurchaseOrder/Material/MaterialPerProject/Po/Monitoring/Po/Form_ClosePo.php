<div id="Form_ClosePo" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ClosePo"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ClosePo" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-tags"></i></span>
                                    </div>
                                    <input type="text" class="form-control" id='IdPoHd_ClosePo' readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa-solid fa-truck"></i></span>
                                    </div>
                                    <input type="text" class="form-control" id='NmSupplier_ClosePo' readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="Switch_ClosePo">
                                        <label class="custom-control-label" for="Switch_ClosePo">View Items</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="number" id='IdSupplier_ClosePo' readonly hidden>
                        <input type="number" id='IdProject_ClosePo' readonly hidden>
                        <input type="number" id='IdTaskHd_ClosePo' readonly hidden>
                        <input type="text" id='AsalTransaksi_ClosePo' readonly hidden>



                        <span id="Detail_ClosePo"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-ClosePo" style="display:none" />
                    </div>

                    <button type="reset" id="BtnReset_ClosePo"></button>

                    <div class="modal-footer">
                        <div id="Loading_ClosePo">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_ClosePo" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ClosePo" class="btn bg-warning btn-sm col-3">Close PO</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- Detail_Order_2_2 -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#Switch_ClosePo").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdPoHd_ClosePo = $('#IdPoHd_ClosePo').val();
                var IdSupplier_ClosePo = $('#IdSupplier_ClosePo').val();
                var IdProject_ClosePo = $('#IdProject_ClosePo').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-ClosePo").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Po/Detail_ClosePo.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdPoHd_ClosePo=' + IdPoHd_ClosePo + '&IdSupplier_ClosePo=' + IdSupplier_ClosePo + '&IdProject_ClosePo=' + IdProject_ClosePo,
                success: function(data) {

                    $("#Detail_ClosePo").html(data);
                    $("#loaderIcon-ClosePo").hide();
                }
            });
        });
    });
</script>