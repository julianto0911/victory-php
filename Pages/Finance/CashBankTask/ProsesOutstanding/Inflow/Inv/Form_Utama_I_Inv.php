<div id="Form_Utama_I_Inv" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Utama_I_Inv"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Utama_I_Inv" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Document No</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="IdTrans_I_Inv_Form" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Project</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmProject_I_Inv_Form" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Supplier</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmLawanTrans_I_Inv_Form" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="Switch_I_Inv_Form">
                                        <label class="custom-control-label" for="Switch_I_Inv_Form">View Transaction Detail</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailTrans_I_Inv"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTrans_I_Inv" style="display:none" />


                    </div>


                    <input type="text" id="TypeTrans_I_Inv_Form" hidden>
                    <input type="text" id="IdProject_I_Inv_Form" hidden>
                    <input type="text" id="IdLawanTrans_I_Inv_Form1" hidden>

                    <button type="reset" id="BtnReset_Utama_I_Inv"></button>

                    <div class="modal-footer">
                        <div id="Loading_Utama_I_Inv">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_Utama_I_Inv" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_Utama_I_Inv" class="btn btn-success btn-sm col-3">Process</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#Switch_I_Inv_Form").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var TypeTrans_I_Inv_Form =  $('#TypeTrans_I_Inv_Form').val();
                    var IdProject_I_Inv_Form =  $('#IdProject_I_Inv_Form').val();
                    var IdTrans_I_Inv_Form  =  $('#IdTrans_I_Inv_Form').val();
                    var NmProject_I_Inv_Form  =  $('#NmProject_I_Inv_Form').val();
                    var IdLawanTrans_I_Inv_Form1  =  $('#IdLawanTrans_I_Inv_Form1').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailTrans_I_Inv").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/ProsesOutstanding/Inflow/Inv/DetailTrans_I_Inv.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&TypeTrans_I_Inv_Form=' + TypeTrans_I_Inv_Form + '&IdProject_I_Inv_Form=' + IdProject_I_Inv_Form + '&IdTrans_I_Inv_Form=' + IdTrans_I_Inv_Form + '&NmProject_I_Inv_Form=' + NmProject_I_Inv_Form + '&IdLawanTrans_I_Inv_Form1=' + IdLawanTrans_I_Inv_Form1,
                    success: function(data) {

                        $("#DetailTrans_I_Inv").html(data);
                        $("#loaderIcon-DetailTrans_I_Inv").hide();
                    }
                });
            });
        });
    </script>
