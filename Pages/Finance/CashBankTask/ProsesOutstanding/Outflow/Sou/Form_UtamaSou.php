<div id="Form_UtamaSou" class="modal fade bg-black">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_UtamaSou"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_UtamaSou" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Document No</label>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="IdOpnameUpahHd_FormSou" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Project</label>
                            </div> 
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmProject_FormSou" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <label class="text-muted">Mandor/Tukang</label>
                            </div> 
                            <div class='col-sm'>
                                <div class="form-group">
                                    <input type="text" id="NmLawanTrans_FormSou" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="Switch_FormSou">
                                        <label class="custom-control-label" for="Switch_FormSou">View Transaction Detail</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailSou"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailSou" style="display:none" />

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDuluReject_FormSou" value="true" required>
                                        <label class="form-check-label" for="CheckDuluReject_FormSou">
                                            <i class="fa-solid fa-triangle-exclamation text-warning"></i> <quote class="text-warning"> Transaksi yang ditolak akan kembali ke approval opname</quote>
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="CheckDuluProses_FormSou" value="true" required>
                                        <label class="form-check-label" for="CheckDuluProses_FormSou">
                                            <i class="fa-solid fa-triangle-exclamation text-fuchsia"></i> <quote class="text-fuchsia"> Transaksi yang diproses akan menuju kas/bank</quote>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                        


                    </div>


                    <input type="text" id="TypeTrans_FormSou" hidden>
                    <input type="text" id="IdProject_FormSou" hidden>
                    <input type="text" id="IdLawanTrans_FormSou" hidden>

                    <input type="text" id="TotalDibayar_FormSou" hidden>
                    <input type="text" id="JumlahPembayaran_FormSou" hidden>
                    <input type="text" id="SisaPembayaran_FormSou" hidden>

                    <button type="reset" id="BtnReset_UtamaSou"></button>

                    <div class="modal-footer">
                        <div id="Loading_UtamaSou">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnReject_UtamaSou" class="btn btn-warning btn-sm col-2" value="true">Reject</button>
                        <button type="button" id="BtnClose_UtamaSou" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_UtamaSou" class="btn btn-danger btn-sm col-2" value="true">Process</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#Switch_FormSou").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi_FormSou =1;
                    var TypeTrans_FormSou =  $('#TypeTrans_FormSou').val();
                    var IdProject_FormSou =  $('#IdProject_FormSou').val();
                    var IdOpnameUpahHd_FormSou  =  $('#IdOpnameUpahHd_FormSou').val();
                    var NmProject_FormSou  =  $('#NmProject_FormSou').val();
                    var IdLawanTrans_FormSou  =  $('#IdLawanTrans_FormSou').val();
                    var TotalDibayar_FormSou  =  $('#TotalDibayar_FormSou').val();
                    var JumlahPembayaran_FormSou  =  $('#JumlahPembayaran_FormSou').val();
                    var SisaPembayaran_FormSou  =  $('#SisaPembayaran_FormSou').val();

                    
                }
                else {
                    var NilaiValidasi_FormSou =0;
                }

                $("#loaderIcon-DetailSou").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/CashBankTask/ProsesOutstanding/Outflow/Sou/Detail_Sou.php',
                    data: 'NilaiValidasi_FormSou=' + NilaiValidasi_FormSou + '&TypeTrans_FormSou=' + TypeTrans_FormSou + '&IdProject_FormSou=' + IdProject_FormSou + '&IdOpnameUpahHd_FormSou=' + IdOpnameUpahHd_FormSou + '&NmProject_FormSou=' + NmProject_FormSou + '&IdLawanTrans_FormSou=' + IdLawanTrans_FormSou + '&TotalDibayar_FormSou=' + TotalDibayar_FormSou + '&JumlahPembayaran_FormSou=' + JumlahPembayaran_FormSou + '&SisaPembayaran_FormSou=' + SisaPembayaran_FormSou,
                    success: function(data) {

                        $("#DetailSou").html(data);
                        $("#loaderIcon-DetailSou").hide();
                    }
                });
            });
        });
    </script>
