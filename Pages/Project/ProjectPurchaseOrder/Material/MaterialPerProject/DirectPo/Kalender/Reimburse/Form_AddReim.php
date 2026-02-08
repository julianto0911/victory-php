<div id="Form_AddReim" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddReim"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddReim" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type='text' id="NmProjectDefault_FormReim" readonly class="form-control form-control-sm text-center">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="ShowDataSwitch">
                                        <label class="custom-control-label" for="ShowDataSwitch">Switch on to view detail data</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type='number' id="IdProjectDefault_FormReim" readonly hidden>
                        <input type='text' id="PakaiRapDefault_FormReim" readonly hidden>

                        <br>

                        <span id="Detail_Reim"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-Reim" style="display:none" />

                    </div>

                    <button type="reset" id="BtnReset_AddReim"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddReim">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddReim" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddReim" class="btn btn-warning btn-sm col-3">Apply</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#ShowDataSwitch").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdProjectDefault_FormReim = $('#IdProjectDefault_FormReim').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-Reim").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/DirectPo/Kalender/Reimburse/Detail_Reim.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdProjectDefault_FormReim=' + IdProjectDefault_FormReim,
                success: function(data) {

                    $("#Detail_Reim").html(data);
                    $("#loaderIcon-Reim").hide();
                }
            });
        });
    });
</script>