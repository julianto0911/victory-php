<div id="Form_UtamaSps" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><Spsn id="ModalTitle_UtamaSps"></Spsn></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <Spsn aria-hidden="true">&times;</Spsn>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_UtamaSps" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Document No</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="IdSpkSubkonHd_FormSps" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Project</label>
                            </div> 
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmProject_FormSps" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Supplier</label>
                            </div> 
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmLawanTrans_FormSps" class="form-control form-control-sm">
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

                        <Spsn id="DetailSps"></Spsn> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailSps" style="display:none" />


                    </div>


                    <input type="text" id="TypeTrans_FormSps" >
                    <input type="text" id="IdProject_FormSps" >
                    <input type="text" id="IdLawanTrans_FormSps" >

                    <input type="text" id="TotalDibayar_FormSps" >
                    <input type="text" id="JumlahPembayaran_FormSps" >
                    <input type="text" id="SisaPembayaran_FormSps" >

                    <button type="reset" id="BtnReset_UtamaSps"></button>

                    <div class="modal-footer">
                        <div id="Loading_UtamaSps">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnReject_UtamaSps" class="btn btn-warning btn-sm col-2" value="true">Reject</button>
                        <button type="button" id="BtnClose_UtamaSps" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_UtamaSps" class="btn btn-danger btn-sm col-2" value="true">Process</button>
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
                    var IdSpkSubkonHd_FormSps  =  $('#IdSpkSubkonHd_FormSps').val();
                    var NmProject_FormSps  =  $('#NmProject_FormSps').val();
                    var IdLawanTrans_FormSps  =  $('#IdLawanTrans_FormSps').val();
                    var TotalDibayar_FormSps  =  $('#TotalDibayar_FormSps').val();
                    var JumlahPembayaran_FormSps  =  $('#JumlahPembayaran_FormSps').val();
                    var SisaPembayaran_FormSps  =  $('#SisaPembayaran_FormSps').val();

                    
                }
                else {
                    var NilaiValidasi_FormSps =0;
                }

                $("#loaderIcon-DetailSps").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Sps/Detail_Sps.php',
                    data: 'NilaiValidasi_FormSps=' + NilaiValidasi_FormSps + '&TypeTrans_FormSps=' + TypeTrans_FormSps + '&IdProject_FormSps=' + IdProject_FormSps + '&IdSpkSubkonHd_FormSps=' + IdSpkSubkonHd_FormSps + '&NmProject_FormSps=' + NmProject_FormSps + '&IdLawanTrans_FormSps=' + IdLawanTrans_FormSps + '&TotalDibayar_FormSps=' + TotalDibayar_FormSps + '&JumlahPembayaran_FormSps=' + JumlahPembayaran_FormSps + '&SisaPembayaran_FormSps=' + SisaPembayaran_FormSps,
                    success: function(data) {

                        $("#DetailSps").html(data);
                        $("#loaderIcon-DetailSps").hide();
                    }
                });
            });
        });
    </script>
