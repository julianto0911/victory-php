<div id="Form_ApproveCloseSpk" class="modal fade bg-black">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-purple">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_CloseSpk"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_CloseSpk" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="small">SPK No</label>
                                    <input type="text" class="form-control form-control-sm" id="IdSpkUpahHd_CloseSpkForm">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <label class="small">Mandor</label>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="NmMandor_CloseSpkForm">
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="IdMandor_CloseSpkForm">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailSpk">
                                        <label class="custom-control-label" for="LihatDetailSpk">Lihat Detail SPK ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailSpk"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailSpk" style="display:none" />


                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-warning">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailOpname">
                                        <label class="custom-control-label" for="LihatDetailOpname">Lihat Detail Opname ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailOpname"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailOpname" style="display:none" />





                    </div>

                    <input type="text" id="IdProjectDefault_CloseSpkForm" hidden readonly>
                    <input type="text" id="AsalTransaksi_CloseSpkForm" hidden readonly>
                    <input type="text" id="IdTaskHd_CloseSpkForm" hidden readonly>
                    <input type="text" id="IdDivPengirim_CloseSpkForm" hidden readonly>
                    <input type="text" id="NmProjectDefault_CloseSpkForm" hidden readonly>
                    <input type="text" id="TelegramNotif_CloseSpkForm" hidden readonly>

                    
                    <button type="reset" id="BtnReset_CloseSpk"></button>

                    <div class="modal-footer">
                        <div id="Loading_CloseSpk">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_ApproveSpk" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApproveSpk" class="btn bg-purple btn-sm col-3">Approve Closing SPK</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- Switch Detail Spk --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#LihatDetailSpk").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdSpkUpahHd_CloseSpkForm =  $('#IdSpkUpahHd_CloseSpkForm').val();
                    var IdMandor_CloseSpkForm =  $('#IdMandor_CloseSpkForm').val();
                    var IdProjectDefault_CloseSpkForm =  $('#IdProjectDefault_CloseSpkForm').val();
                    
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailSpk").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/ProjectSide/Upah/DetailSpk.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_CloseSpkForm=' + IdSpkUpahHd_CloseSpkForm + '&IdMandor_CloseSpkForm=' + IdMandor_CloseSpkForm + '&IdProjectDefault_CloseSpkForm=' + IdProjectDefault_CloseSpkForm,
                    success: function(data) {

                        $("#DetailSpk").html(data);
                        $("#loaderIcon-DetailSpk").hide();
                    }
                });
            });
        });
    </script>


<!-- Switch Detail Opname --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#LihatDetailOpname").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdSpkUpahHd_CloseSpkForm =  $('#IdSpkUpahHd_CloseSpkForm').val();
                    var IdMandor_CloseSpkForm =  $('#IdMandor_CloseSpkForm').val();
                    var IdProjectDefault_CloseSpkForm =  $('#IdProjectDefault_CloseSpkForm').val();
                    
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailOpname").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/ProjectSide/Upah/DetailOpname.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_CloseSpkForm=' + IdSpkUpahHd_CloseSpkForm + '&IdMandor_CloseSpkForm=' + IdMandor_CloseSpkForm + '&IdProjectDefault_CloseSpkForm=' + IdProjectDefault_CloseSpkForm,
                    success: function(data) {

                        $("#DetailOpname").html(data);
                        $("#loaderIcon-DetailOpname").hide();
                    }
                });
            });
        });
    </script>
