<div id="Form_UtamaSpa" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_UtamaSpa"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_UtamaSpa" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Document No</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="IdSpkAlatHd_Spa_FormSpa" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Project</label>
                            </div> 
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmProject_FormSpa" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Supplier</label>
                            </div> 
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmLawanTrans_FormSpa" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="Switch_FormSpa">
                                        <label class="custom-control-label" for="Switch_FormSpa">View Transaction Detail</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailSpa"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailSpa" style="display:none" />


                    </div>


                    <input type="text" id="TypeTrans_FormSpa" hidden>
                    <input type="text" id="IdProject_FormSpa" hidden>
                    <input type="text" id="IdLawanTrans_FormSpa" hidden>

                    <input type="text" id="TotalDibayar_FormSpa" hidden>
                    <input type="text" id="JumlahPembayaran_FormSpa" hidden>
                    <input type="text" id="SisaPembayaran_FormSpa" hidden>

                    <button type="reset" id="BtnReset_UtamaSpa"></button>

                    <div class="modal-footer">
                        <div id="Loading_UtamaSpa">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnReject_UtamaSpa" class="btn btn-warning btn-sm col-2" value="true">Reject</button>
                        <button type="button" id="BtnClose_UtamaSpa" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_UtamaSpa" class="btn btn-danger btn-sm col-2" value="true">Process</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#Switch_FormSpa").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi_FormSpa =1;
                    var TypeTrans_FormSpa =  $('#TypeTrans_FormSpa').val();
                    var IdProject_FormSpa =  $('#IdProject_FormSpa').val();
                    var IdSpkAlatHd_Spa_FormSpa  =  $('#IdSpkAlatHd_Spa_FormSpa').val();
                    var NmProject_FormSpa  =  $('#NmProject_FormSpa').val();
                    var IdLawanTrans_FormSpa  =  $('#IdLawanTrans_FormSpa').val();
                    var TotalDibayar_FormSpa  =  $('#TotalDibayar_FormSpa').val();
                    var JumlahPembayaran_FormSpa  =  $('#JumlahPembayaran_FormSpa').val();
                    var SisaPembayaran_FormSpa  =  $('#SisaPembayaran_FormSpa').val();

                    
                }
                else {
                    var NilaiValidasi_FormSpa =0;
                }

                $("#loaderIcon-DetailSpa").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Spa/Detail_Spa.php',
                    data: 'NilaiValidasi_FormSpa=' + NilaiValidasi_FormSpa + '&TypeTrans_FormSpa=' + TypeTrans_FormSpa + '&IdProject_FormSpa=' + IdProject_FormSpa + '&IdSpkAlatHd_Spa_FormSpa=' + IdSpkAlatHd_Spa_FormSpa + '&NmProject_FormSpa=' + NmProject_FormSpa + '&IdLawanTrans_FormSpa=' + IdLawanTrans_FormSpa + '&TotalDibayar_FormSpa=' + TotalDibayar_FormSpa + '&JumlahPembayaran_FormSpa=' + JumlahPembayaran_FormSpa + '&SisaPembayaran_FormSpa=' + SisaPembayaran_FormSpa,
                    success: function(data) {

                        $("#DetailSpa").html(data);
                        $("#loaderIcon-DetailSpa").hide();
                    }
                });
            });
        });
    </script>
