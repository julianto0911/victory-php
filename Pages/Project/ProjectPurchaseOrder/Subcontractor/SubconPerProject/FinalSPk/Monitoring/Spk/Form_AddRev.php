<div id="Form_AddRev" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddRev"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddRev" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Spk No</label>
                                    <input type="text" id="IdSpkSubkonHd_FormAddRev" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Vendor</label>
                                    <input type="text" id="NmSupplier_FormAddRev" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="Switch1">
                                        <label class="custom-control-label" for="Switch1">Step 1 : Show your latest spk data</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="Detail_Switch1"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-Switch1" style="display:none" />

                    </div>

                    <input type="number" id="MaxRev_FormAddRev" hidden readonly>
                    <input type="number" id="TotalDppLama_FormAddRev" hidden readonly>
                    <input type="text" id="PakaiRap_FormAddRev"  readonly hidden>
                    <input type="text" id="IdProject_FormAddRev" hidden readonly>
                    <input type="text" id="IdTrRapHd_FormAddRev"  hidden readonly>
                    <input type="text" id="AsalTransaksi_FormAddRev" hidden readonly>
                    <input type="number" id="IdTaskHd_FormAddRev" hidden readonly>




                    <button type="reset" id="BtnReset_AddRev"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddRev">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddRev" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddRev" class="btn btn-success btn-xs col-3">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- switch 1 -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#Switch1").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;

                var a_MaxRev = $('#MaxRev_FormAddRev').val();
                var a_IdSpkSubkonHd = $('#IdSpkSubkonHd_FormAddRev').val();
                var a_TotalDppLama = $('#TotalDppLama_FormAddRev').val();
                var a_PakaiRap = $('#PakaiRap_FormAddRev').val();
                var a_IdProject = $('#IdProject_FormAddRev').val();
                var a_IdTrRapHd = $('#IdTrRapHd_FormAddRev').val();


            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-Switch1").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Monitoring/Spk/AddRev_Step1.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&a_MaxRev=' + a_MaxRev + '&a_IdSpkSubkonHd=' + a_IdSpkSubkonHd + '&a_TotalDppLama=' + a_TotalDppLama + '&a_PakaiRap=' + a_PakaiRap + '&a_IdProject=' + a_IdProject + '&a_IdTrRapHd=' + a_IdTrRapHd,
                success: function(data) {

                    $("#Detail_Switch1").html(data);
                    $("#loaderIcon-Switch1").hide();
                }
            });
        });
    });
</script>