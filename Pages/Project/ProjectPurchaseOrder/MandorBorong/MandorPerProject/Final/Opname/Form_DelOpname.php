<div id="DetailCreditNoteDel-Id">
<div id="Form_DelOpname" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelOpname"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelOpname" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-danger">SPK No</label>    
                                            <input type="text" id="IdSpkUpahHd_DefaultFormDel" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-danger">Opname No</label>    
                                            <input type="text" id="IdOpnameUpahHd_FormDel" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label class="text-danger">Jumlah Pekerja</label>    
                                            <input type="text" id="JumlahPekerja_FormDel" class="form-control form-control-sm" placeholder="Saat ini">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-danger">Periode Opname Pekerjaan</label>                
                                                <div class="input-group input-group-sm date" id="TglMulaiId-3" data-target-input="nearest">
                                                    <input type="text" class="form-control datetimepicker-input" data-target="#TglMulaiId-3" id="TglMulaiOpname_FormDel" required placeholder="Akhir" />
                                                    <div class="input-group-append" data-target="#TglMulaiId-3" data-toggle="datetimepicker">
                                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-warning">&nbsp;</label>                
                                                <div class="input-group input-group-sm date" id="TglSelesaiId-3" data-target-input="nearest">
                                                    <input type="text" class="form-control datetimepicker-input" data-target="#TglSelesaiId-3" id="TglSelesaiOpname_FormDel" required placeholder="Akhir" />
                                                    <div class="input-group-append" data-target="#TglSelesaiId-3" data-toggle="datetimepicker">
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
                                            <label class="text-danger">Catatan</label>
                                            <textarea class="form-control form-control-sm" id="CatatanHd_FormDel" spellcheck="false" placeholder="Optional.." rows="5"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        
                        
                        

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailCreditNoteDel">
                                        <label class="custom-control-label" for="LihatDetailCreditNoteDel">Mau lihat detail hutang Mandor ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailCreditNoteDel"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCreditNoteDel" style="display:none" />

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailPekerjaanDel">
                                        <label class="custom-control-label" for="LihatDetailPekerjaanDel">Mau lihat detail pekerjaan ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailPekerjaanDel"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPekerjaanDel" style="display:none" />


                        <input type="number" id="IdProjectDefault_DefaultFormDel" hidden>
                        <input type="number" id="TabWindowDefault_FormDel" value = '4' hidden>
                    </div>

                    
                    <button type="reset" id="BtnReset_DelOpname"></button>

                    <div class="modal-footer">
                        <div id="Loading_DelOpname" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_DelOpname" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_DelOpname" class="btn bg-danger btn-sm col-3">Delete</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!--  date picker -->
    <script>
        $('#TglMulaiId-3').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true,
            readonly : true,
        });
        $('#TglSelesaiId-3').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true,
            readonly : true,
        });
    </script>

                        


<!-- detail pekerjaan --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#LihatDetailPekerjaanDel").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdSpkUpahHd_DefaultFormPostDetailPekerjaan =  $('#IdSpkUpahHd_DefaultFormDel').val();
                    var IdOpnameUpahHd_FormPostDetailPekerjaan =  $('#IdOpnameUpahHd_FormDel').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailPekerjaanDel").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/DetailPekerjaanPost.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_DefaultFormPostDetailPekerjaan=' + IdSpkUpahHd_DefaultFormPostDetailPekerjaan + '&IdOpnameUpahHd_FormPostDetailPekerjaan=' + IdOpnameUpahHd_FormPostDetailPekerjaan,
                    success: function(data) {

                        $("#DetailPekerjaanDel").html(data);
                        $("#loaderIcon-DetailPekerjaanDel").hide();
                    }
                });
            });
        });
    </script>

<!-- detail Credfit note --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#LihatDetailCreditNoteDel").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdSpkUpahHd_DefaultFormPostDetailPekerjaan =  $('#IdSpkUpahHd_DefaultFormDel').val();
                    var IdOpnameUpahHd_FormPostDetailPekerjaan =  $('#IdOpnameUpahHd_FormDel').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailCreditNoteDel").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/DetailCreditNoteDel.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_DefaultFormPostDetailPekerjaan=' + IdSpkUpahHd_DefaultFormPostDetailPekerjaan + '&IdOpnameUpahHd_FormPostDetailPekerjaan=' + IdOpnameUpahHd_FormPostDetailPekerjaan,
                    success: function(data) {

                        $("#DetailCreditNoteDel").html(data);
                        $("#loaderIcon-DetailCreditNoteDel").hide();
                    }
                });
            });
        });
    </script>
</div>
