<div id="Form_AddOpname" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddOpname"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddOpname" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        
                        <div class="row">

                            <!-- header left -->
                            <div class='col-sm'>
                                <div class="row">
                                    <div class="col-sm-8">
                                        <div class="form-group">
                                            <label class="text-muted small">SPK No</label>    
                                            <input type="text" id="IdSpkUpahHdDefault_FormAdd" class="form-control">
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-muted small">Jumlah Tukang</label>    
                                            <input type="number" id="JumlahTukang_FormAdd" class="form-control" placeholder="Saat opname ini">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-muted small">Periode Opname Pekerjaan</label>                
                                                <div class="input-group date" id="TglMulaiId" data-target-input="nearest">
                                                    <input type="text" class="form-control datepicker-input" data-target="#TglMulaiId" id="TglMulaiOpname" required placeholder="Akhir" />
                                                    <div class="input-group-append" data-target="#TglMulaiId" data-toggle="datetimepicker">
                                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-muted small">&nbsp;</label>                
                                                <div class="input-group date" id="TglSelesaiId" data-target-input="nearest">
                                                    <input type="text" class="form-control datepicker-input" data-target="#TglSelesaiId" id="TglSelesaiOpname" required placeholder="Akhir" />
                                                    <div class="input-group-append" data-target="#TglSelesaiId" data-toggle="datetimepicker">
                                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label class="text-muted small">Catatan</label>
                                            <textarea class="form-control" id="CatOpnameHd" spellcheck="false" placeholder="Optional.." rows="4"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="number" id= 'IdProjectDefault_FormAdd' hidden>
                        <input type="text" id= 'TabWindowDefault_FormAdd' hidden>
                        <input type="number" id= 'UpahMaxPayOff_FormAdd' hidden>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetail">
                                        <label class="custom-control-label" for="LihatDetail">Lihat Detail Pekerjaan</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="Detail_Pekerjaan"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPekerjaan" style="display:none" />
                        

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-warning">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailCn">
                                        <label class="custom-control-label" for="LihatDetailCn">Cek Potongan Mandor</label>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <span id="DetailCn"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCn" style="display:none" />


                    </div>

                    <input type="text" id="NmProjectDefault_FormAdd" hidden readonly>
                    <input type="text" id="TelegramNotif_FormAdd" hidden readonly>

                    <button type="reset" id="BtnReset_AddOpname"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddOpname">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddOpname" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddOpname" class="btn btn-info btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!--  date picker -->
    <script>
        $('#TglMulaiId').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
        $('#TglSelesaiId').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
    </script>

                        
<!-- switch pekerjaan --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#LihatDetail").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdProjectDefault_FormAdd =  $('#IdProjectDefault_FormAdd').val();
                    var IdSpkUpahHdDefault_FormAdd =  $('#IdSpkUpahHdDefault_FormAdd').val();
                    var TabWindowDefault_FormAdd  =  $('#TabWindowDefault_FormAdd').val();
                    var TglMulaiOpname  =  $('#TglMulaiOpname').val();
                    var TglSelesaiOpname  =  $('#TglSelesaiOpname').val();
                    var UpahMaxPayOff_FormAdd  =  $('#UpahMaxPayOff_FormAdd').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailPekerjaan").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Detail_Pekerjaan.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdProjectDefault_FormAdd=' + IdProjectDefault_FormAdd + '&IdSpkUpahHdDefault_FormAdd=' + IdSpkUpahHdDefault_FormAdd + '&TabWindowDefault_FormAdd=' + TabWindowDefault_FormAdd + '&TglMulaiOpname=' + TglMulaiOpname+ '&TglSelesaiOpname=' + TglSelesaiOpname+ '&UpahMaxPayOff_FormAdd=' + UpahMaxPayOff_FormAdd,
                    success: function(data) {

                        $("#Detail_Pekerjaan").html(data);
                        $("#loaderIcon-DetailPekerjaan").hide();
                    }
                });
            });
        });
    </script>

<!-- switch Mode --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#LihatDetailCn").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdProjectDefault_FormAdd =  $('#IdProjectDefault_FormAdd').val();
                    var IdSpkUpahHdDefault_FormAdd =  $('#IdSpkUpahHdDefault_FormAdd').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailCn").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/DetailCreditNote.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdProjectDefault_FormAdd=' + IdProjectDefault_FormAdd + '&IdSpkUpahHdDefault_FormAdd=' + IdSpkUpahHdDefault_FormAdd,
                    success: function(data) {

                        $("#DetailCn").html(data);
                        $("#loaderIcon-DetailCn").hide();
                    }
                });
            });
        });
    </script>

