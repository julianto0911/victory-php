<div id="Form_ResponPm" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ResponPm"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                
            </div>
            <div class="modal-body">
                <div id="PesanError_ResponPm" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-muted small">SPK No</label>    
                                            <input type="text" id="IdSpkUpahHd_DefaultFormResponPm" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-muted small">Opname No</label>    
                                            <input type="text" id="IdOpnameUpahHd_FormResponPm" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-muted small">Periode Opname Pekerjaan</label>                
                                                <div class="input-group input-group-sm date" id="TglMulaiId-1" data-target-input="nearest">
                                                    <input type="text" class="form-control datetimepicker-input" data-target="#TglMulaiId-2" id="TglMulaiOpname_FormResponPm" required placeholder="Akhir" />
                                                    <div class="input-group-append" data-target="#TglMulaiId-1" data-toggle="datetimepicker">
                                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-warning">&nbsp;</label>                
                                                <div class="input-group input-group-sm date" id="TglSelesaiId-1" data-target-input="nearest">
                                                    <input type="text" class="form-control datetimepicker-input" data-target="#TglSelesaiId-2" id="TglSelesaiOpname_FormResponPm" required placeholder="Akhir" />
                                                    <div class="input-group-append" data-target="#TglSelesaiId-1" data-toggle="datetimepicker">
                                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="row">
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label class="text-muted small">Catatan</label>
                                            <textarea class="form-control form-control-sm" id="CatatanHd_FormResponPm" spellcheck="false" placeholder="Optional.." rows="5"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailPekerjaanPm">
                                        <label class="custom-control-label" for="LihatDetailPekerjaanPm">Mau lihat detail pekerjaan ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailPekerjaanPm"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPekerjaanPm" style="display:none" />

                        


                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailCreditNotePm">
                                        <label class="custom-control-label" for="LihatDetailCreditNotePm">Mau lihat detail Potongan Subkon ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailCreditNotePm"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCreditNotePm" style="display:none" />

                        <div class="row">
                            <div class="col-sm">
                                <i>
                                    <i class="fa-solid fa-backward text-danger"></i> REJECT, Opname akan kembali ke Qs commercial.<br>
                                    <i class="fa-solid fa-forward text-success"></i> SUBMIT, Opname diarahkan ke OD <br>
                                </i>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted">Alasan Penolakan</label>
                                    <textarea class="form-control form-control-sm" rows="3" placeholder="(required) Hanya diisi jika memilih reject" spellcheck="false" id="AlasanPenolakan_FormResponPm"></textarea>
                                </div>
                            </div>
                        </div>


                        <input type="number" id="IdProjectDefault_DefaultFormResponPm" hidden readonly>
                        <input type="number" id="TabWindowDefault_FormResponPm" hidden readonly>
                        <input type="number" id="IdTaskHdDefault_FormResponPm" hidden readonly>
                    </div>

                    
                    <button type="reset" id="BtnReset_ResponPm"></button>

                    <div class="modal-footer">
                        <div id="Loading_ResponPm">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnSave_RejectPm" class="btn bg-danger btn-sm col-2">Reject</button>
                        <button type="button" id="BtnClose_ResponPm" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApprovePm" class="btn btn-success btn-sm col-2">Approve</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!--  date picker -->
    <script>
        $('#TglMulaiId-2').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true,
            readonly : true,
        });
        $('#TglSelesaiId-2').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true,
            readonly : true,
        });
    </script>
                        
<!-- detail pekerjaan --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#LihatDetailPekerjaanPm").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdSpkUpahHd_DefaultFormResponPm =  $('#IdSpkUpahHd_DefaultFormResponPm').val();
                    var IdOpnameUpahHd_FormResponPm =  $('#IdOpnameUpahHd_FormResponPm').val();
                    var IdProjectDefault_DefaultFormResponPm =  $('#IdProjectDefault_DefaultFormResponPm').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailPekerjaanPm").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/DetailPekerjaanPost.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_DefaultFormPostDetailPekerjaan=' + IdSpkUpahHd_DefaultFormResponPm + '&IdOpnameUpahHd_FormPostDetailPekerjaan=' + IdOpnameUpahHd_FormResponPm+ '&IdProjectDefault_DefaultFormPost=' + IdProjectDefault_DefaultFormResponPm,
                    success: function(data) {

                        $("#DetailPekerjaanPm").html(data);
                        $("#loaderIcon-DetailPekerjaanPm").hide();
                    }
                });
            });
        });
    </script>

<!-- detail credit note --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#LihatDetailCreditNotePm").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdSpkUpahHd_DefaultFormResponPm =  $('#IdSpkUpahHd_DefaultFormResponPm').val();
                    var IdOpnameUpahHd_FormResponPm =  $('#IdOpnameUpahHd_FormResponPm').val();
                    var IdProjectDefault_DefaultFormResponPm =  $('#IdProjectDefault_DefaultFormResponPm').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailCreditNotePm").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/DetailCreditNoteDel.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_DefaultFormPostDetailPekerjaan=' + IdSpkUpahHd_DefaultFormResponPm + '&IdOpnameUpahHd_FormPostDetailPekerjaan=' + IdOpnameUpahHd_FormResponPm + '&IdProjectDefault_DefaultFormPost=' + IdProjectDefault_DefaultFormResponPm,
                    success: function(data) {

                        $("#DetailCreditNotePm").html(data);
                        $("#loaderIcon-DetailCreditNotePm").hide();
                    }
                });
            });
        });
    </script>
