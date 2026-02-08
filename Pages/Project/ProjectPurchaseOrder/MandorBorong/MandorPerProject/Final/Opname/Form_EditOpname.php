<div id="Form_EditOpname" class="modal fade bg-black">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_EditOpname"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_EditOpname" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-warning">SPK No</label>    
                                            <input type="text" id="IdSpkUpahHd_DefaultFormEdit" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-warning">Opname No</label>    
                                            <input type="text" id="IdOpnameUpahHd_FormEdit" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class='col-sm'>
                                            <div class="form-group">
                                                <label class="text-warning">Jumlah Pekerja</label>    
                                                <input type="text" id="JumlahPekerja_FormEdit" class="form-control form-control-sm" placeholder="Saat ini">
                                            </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-warning">Periode Opname Pekerjaan</label>                
                                                <div class="input-group input-group-sm date" id="TglMulaiId-1" data-target-input="nearest">
                                                    <input type="text" class="form-control datetimepicker-input" data-target="#TglMulaiId-1" id="TglMulaiOpname_FormEdit" required placeholder="Akhir" />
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
                                                    <input type="text" class="form-control datetimepicker-input" data-target="#TglSelesaiId-1" id="TglSelesaiOpname_FormEdit" required placeholder="Akhir" />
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
                                            <label class="text-warning">Catatan</label>
                                            <textarea class="form-control form-control-sm" id="CatatanHd_FormEdit" spellcheck="false" placeholder="Optional.." rows="5"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
        
                        
                        
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailPekerjaan">
                                        <label class="custom-control-label" for="LihatDetailPekerjaan">Merubah volume detail pekerjaan</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailDetailPekerjaanEdit"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailDetailPekerjaanEdit" style="display:none" />

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailCreditNoteEdit">
                                        <label class="custom-control-label" for="LihatDetailCreditNoteEdit">Merubah Hutang Mandor</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailCreditNote"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCreditNote" style="display:none" />






                        <input type="number" id="IdProjectDefault_DefaultFormEdit" hidden>
                        <input type="number" id="TabWindowDefault_FormEdit" value = '4' hidden>
                    </div>

                    
                    <button type="reset" id="BtnReset_EditOpname"></button>

                    <div class="modal-footer">
                        <div id="Loading_EditOpname">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_EditOpname" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_EditOpname" class="btn btn-warning btn-sm col-3">Edit</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!--  date picker -->
    <script>
        $('#TglMulaiId-1').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true,
            readonly : true,
        });
        $('#TglSelesaiId-1').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true,
            readonly : true,
        });
    </script>

<!-- detail pekerjaan --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#LihatDetailPekerjaan").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdSpkUpahHd_DefaultFormEditDetailPekerjaan =  $('#IdSpkUpahHd_DefaultFormEdit').val();
                    var IdOpnameUpahHd_FormEditDetailPekerjaan =  $('#IdOpnameUpahHd_FormEdit').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-LihatDetailPekerjaan").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/DetailDetailPekerjaanEdit.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_DefaultFormEditDetailPekerjaan=' + IdSpkUpahHd_DefaultFormEditDetailPekerjaan + '&IdOpnameUpahHd_FormEditDetailPekerjaan=' + IdOpnameUpahHd_FormEditDetailPekerjaan,
                    success: function(data) {

                        $("#DetailDetailPekerjaanEdit").html(data);
                        $("#loaderIcon-LihatDetailPekerjaan").hide();
                    }
                });
            });
        });
    </script>

    
<!-- detail hutang mandor --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#LihatDetailCreditNoteEdit").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdSpkUpahHd_DefaultFormEditDetailPekerjaan =  $('#IdSpkUpahHd_DefaultFormEdit').val();
                    var IdOpnameUpahHd_FormEditDetailPekerjaan =  $('#IdOpnameUpahHd_FormEdit').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailCreditNote").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/DetailCreditNoteEdit.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_DefaultFormEditDetailPekerjaan=' + IdSpkUpahHd_DefaultFormEditDetailPekerjaan + '&IdOpnameUpahHd_FormEditDetailPekerjaan=' + IdOpnameUpahHd_FormEditDetailPekerjaan,
                    success: function(data) {

                        $("#DetailCreditNote").html(data);
                        $("#loaderIcon-DetailCreditNote").hide();
                    }
                });
            });
        });
    </script>
