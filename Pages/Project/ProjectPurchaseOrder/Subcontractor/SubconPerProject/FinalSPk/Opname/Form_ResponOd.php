<div id="Form_ResponOd" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ResponOd"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                
            </div>
            <div class="modal-body">
                <div id="PesanError_ResponOd" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-muted small">SPK No</label>    
                                            <input type="text" id="IdSpkUpahHd_DefaultFormResponOd" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-muted small">Opname No</label>    
                                            <input type="text" id="IdOpnameUpahHd_FormResponOd" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-muted small">Periode Opname Pekerjaan</label>                
                                                <div class="input-group input-group-sm date" id="TglMulaiId-1" data-target-input="nearest">
                                                    <input type="text" class="form-control datetimepicker-input" data-target="#TglMulaiId-2" id="TglMulaiOpname_FormResponOd" required placeholder="Akhir" />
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
                                                    <input type="text" class="form-control datetimepicker-input" data-target="#TglSelesaiId-2" id="TglSelesaiOpname_FormResponOd" required placeholder="Akhir" />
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
                                            <textarea class="form-control form-control-sm" id="CatatanHd_FormResponOd" spellcheck="false" placeholder="Optional.." rows="5"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailPekerjaanOd">
                                        <label class="custom-control-label" for="LihatDetailPekerjaanOd">Mau lihat detail pekerjaan ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailPekerjaanOd"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPekerjaanOd" style="display:none" />

                        


                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailCreditNoteOd">
                                        <label class="custom-control-label" for="LihatDetailCreditNoteOd">Mau lihat detail Potongan Subkon ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailCreditNoteOd"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCreditNoteOd" style="display:none" />

                        <div class="row">
                            <div class="col-sm">
                                <i>
                                    <i class="fa-solid fa-backward text-danger"></i> REJECT, Opname akan kembali ke Qs.<br>
                                    <i class="fa-solid fa-forward text-success"></i> SUBMIT, Opname diarahkan ke Finance <br>
                                </i>
                            </div>
                        </div>

                        <br>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted">Alasan Penolakan</label>
                                    <textarea class="form-control form-control-sm" rows="3" placeholder="(required) Hanya diisi jika memilih reject" spellcheck="false" id="AlasanPenolakan_FormResponOd"></textarea>
                                </div>
                            </div>
                        </div>


                        <input type="number" id="IdProjectDefault_DefaultFormResponOd" hidden readonly>
                        <input type="number" id="TabWindowDefault_FormResponOd" hidden readonly>
                        <input type="number" id="IdTaskHdDefault_FormResponOd" hidden readonly>
                    </div>

                    
                    <button type="reset" id="BtnReset_ResponOd"></button>

                    <div class="modal-footer">
                        <div id="Loading_ResponOd">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnSave_RejectOd" class="btn bg-danger btn-sm col-2">Reject</button>
                        <button type="button" id="BtnClose_ResponOd" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApproveOd" class="btn bg-success btn-sm col-2">Approve</button>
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
            $("#LihatDetailPekerjaanOd").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdSpkUpahHd_DefaultFormResponOd =  $('#IdSpkUpahHd_DefaultFormResponOd').val();
                    var IdOpnameUpahHd_FormResponOd =  $('#IdOpnameUpahHd_FormResponOd').val();
                    var IdProjectDefault_DefaultFormResponOd =  $('#IdProjectDefault_DefaultFormResponOd').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailPekerjaanOd").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/DetailPekerjaanPost.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_DefaultFormPostDetailPekerjaan=' + IdSpkUpahHd_DefaultFormResponOd + '&IdOpnameUpahHd_FormPostDetailPekerjaan=' + IdOpnameUpahHd_FormResponOd+ '&IdProjectDefault_DefaultFormPost=' + IdProjectDefault_DefaultFormResponOd,
                    success: function(data) {

                        $("#DetailPekerjaanOd").html(data);
                        $("#loaderIcon-DetailPekerjaanOd").hide();
                    }
                });
            });
        });
    </script>

<!-- detail credit note --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#LihatDetailCreditNoteOd").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdSpkUpahHd_DefaultFormResponOd =  $('#IdSpkUpahHd_DefaultFormResponOd').val();
                    var IdOpnameUpahHd_FormResponOd =  $('#IdOpnameUpahHd_FormResponOd').val();
                    var IdProjectDefault_DefaultFormResponOd =  $('#IdProjectDefault_DefaultFormResponOd').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailCreditNoteOd").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/DetailCreditNoteDel.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_DefaultFormPostDetailPekerjaan=' + IdSpkUpahHd_DefaultFormResponOd + '&IdOpnameUpahHd_FormPostDetailPekerjaan=' + IdOpnameUpahHd_FormResponOd + '&IdProjectDefault_DefaultFormPost=' + IdProjectDefault_DefaultFormResponOd,
                    success: function(data) {

                        $("#DetailCreditNoteOd").html(data);
                        $("#loaderIcon-DetailCreditNoteOd").hide();
                    }
                });
            });
        });
    </script>
