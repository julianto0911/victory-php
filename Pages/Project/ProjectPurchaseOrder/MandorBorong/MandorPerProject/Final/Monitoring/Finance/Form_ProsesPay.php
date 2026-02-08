<div id="Form_ProsesPay" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-purple">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ProsesPay"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ProsesPay" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm-4'>
                                <label class="text-muted"> Pay ID</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="number"  class="form-control form-control-sm"   id="IdPayment_FormSps" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <label class="text-muted">Project</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text"  class="form-control form-control-sm"   id="NmProject_FormSps" >
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-sm-4">
                                <label class="text-muted">No SPK</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text"  class="form-control form-control-sm"   id="IdSpkUpahHd_FormSps" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <label class="text-muted">No Opname</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text"  class="form-control form-control-sm"   id="IdOpnameHd_FormSps" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <label class="text-muted">Vendor</label>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <input type="text"  class="form-control form-control-sm"   id="NmMandor_FormSps" >
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="Switch_FormSps">
                                        <label class="custom-control-label" for="Switch_FormSps">View Transaction Detail</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailSps"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailSps" style="display:none" />

                        
                    </div>



                    <input type="text" id="TypeTrans_FormSps" readonly hidden>
                    <input type="number" id="IdProject_FormSps" readonly hidden>
                    <input type="text" id="IdLawanTrans_FormSps" readonly hidden>
                    <input type="text" id="TotalTagihan_FormSps" readonly hidden>
                    <input type="number" id="IdTaskHd_FormSps" readonly hidden>
                    <input type="text" id="AsalTransaksi_FormSps" readonly hidden>
                    <input type="text" id="TelegramNotif_FormSps" readonly hidden>
                    

                    


                    <button type="reset" id="BtnReset_ProsesPay"></button>

                    <div class="modal-footer">
                        <div id="Loading_ProsesPay">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_ProsesPay" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ProsesPay" class="btn bg-purple btn-sm col-3">Proses</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#Switch_FormSps").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi_FormSps =1;
                    var TypeTrans_FormSps =  $('#TypeTrans_FormSps').val();
                    var IdProject_FormSps =  $('#IdProject_FormSps').val();
                    var IdPayment_FormSps  =  $('#IdPayment_FormSps').val(); //id dari payment
                    var IdSpkUpahHd_FormSps  =  $('#IdSpkUpahHd_FormSps').val(); //no ref
                    var NmProject_FormSps  =  $('#NmProject_FormSps').val();
                    var IdLawanTrans_FormSps  =  $('#IdLawanTrans_FormSps').val();
                    var TotalTagihan_FormSps  =  $('#TotalTagihan_FormSps').val();
                }
                else {
                    var NilaiValidasi_FormSps =0;
                }

                $("#loaderIcon-DetailSps").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Finance/Detail_ProsesPaySps.php',
                    data: 'NilaiValidasi_FormSps=' + NilaiValidasi_FormSps + '&TypeTrans_FormSps=' + TypeTrans_FormSps + '&IdProject_FormSps=' + IdProject_FormSps + '&IdPayment_FormSps=' + IdPayment_FormSps + '&IdSpkUpahHd_FormSps=' + IdSpkUpahHd_FormSps + '&NmProject_FormSps=' + NmProject_FormSps + '&IdLawanTrans_FormSps=' + IdLawanTrans_FormSps + '&TotalTagihan_FormSps=' + TotalTagihan_FormSps,
                    success: function(data) {

                        $("#DetailSps").html(data);
                        $("#loaderIcon-DetailSps").hide();
                    }
                });
            });
        });
    </script>
