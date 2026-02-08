<div id="Form_ApproveOpname" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-success">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ApproveOpname"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ApproveOpname" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-suddexx">SPK No</label>    
                                            <input type="text" id="IdSpkUpahHd_DefaultFormApprove" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-suddexx">Opname No</label>    
                                            <input type="text" id="IdOpnameUpahHd_FormApprove" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-suddexx">Jumlah Pekerja</label>    
                                            <input type="text" id="JumlahTukang_FormApprove" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-suddexx">Periode Opname Pekerjaan</label>                
                                                <div class="input-group input-group-sm date" id="TglMulaiId-1" data-target-input="nearest">
                                                    <input type="text" class="form-control datetimepicker-input" data-target="#TglMulaiId-2" id="TglMulaiOpname_FormApprove" required placeholder="Akhir" />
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
                                                    <input type="text" class="form-control datetimepicker-input" data-target="#TglSelesaiId-2" id="TglSelesaiOpname_FormApprove" required placeholder="Akhir" />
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
                                            <label class="text-suddexx">Catatan</label>
                                            <textarea class="form-control form-control-sm" id="CatatanHd_FormApprove" spellcheck="false" placeholder="Optional.." rows="5"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailCreditNoteApproval">
                                        <label class="custom-control-label" for="LihatDetailCreditNoteApproval">Mau lihat detail hutang mandor ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailCreditNoteApproval"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCreditNoteApproval" style="display:none" />

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailPekerjaanApprove">
                                        <label class="custom-control-label" for="LihatDetailPekerjaanApprove">Mau lihat detail pekerjaan ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailPekerjaanApprove"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPekerjaanApprove" style="display:none" />


                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Alasan Penolakan</label>
                                    <textarea class="text-sm form-control form-control-sm" placeholder="Wajib diisi jika ditolak, dan kosongkan jika disetujui" rows="2" id="AlasanPenolakanApproval"></textarea>
                                </div>
                            </div>
                        </div>





                        <input type="number" id="IdProjectDefault_DefaultFormApprove" readonly hidden>
                        <input type="number" id="TabWindowDefault_FormApprove" value = '2' readonly hidden>
                        <input type="text" id="AsalTransaksi_FormApprove" readonly hidden>
                        <input type="number" id="IdTaskHd_FormApprove" readonly hidden>


                        <input type="text" id="NmProject_FormApprove" readonly hidden>
                        <input type="text" id="TelegramNotif_FormApprove" readonly hidden>
                        
                    </div>

                    
                    <button type="reset" id="BtnReset_ApproveOpname"></button>

                    <div class="modal-footer">
                        <div id="Loading_ApproveOpname">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnSave_RejectOpname" class="btn btn-danger btn-sm col-2" >Reject</button>
                        <button type="button" id="BtnClose_ApproveOpname" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ApproveOpname" class="btn btn-success btn-sm col-2" >Approve</button>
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
            $("#LihatDetailPekerjaanApprove").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdSpkUpahHd_DefaultFormPostDetailPekerjaan =  $('#IdSpkUpahHd_DefaultFormApprove').val();
                    var IdOpnameUpahHd_FormPostDetailPekerjaan =  $('#IdOpnameUpahHd_FormApprove').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailPekerjaanApprove").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/DetailPekerjaanPost.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_DefaultFormPostDetailPekerjaan=' + IdSpkUpahHd_DefaultFormPostDetailPekerjaan + '&IdOpnameUpahHd_FormPostDetailPekerjaan=' + IdOpnameUpahHd_FormPostDetailPekerjaan,
                    success: function(data) {

                        $("#DetailPekerjaanApprove").html(data);
                        $("#loaderIcon-DetailPekerjaanApprove").hide();
                    }
                });
            });
        });
    </script>

<!-- detail hutang mandor --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#LihatDetailCreditNoteApproval").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var IdSpkUpahHd_DefaultFormPostDetailPekerjaan =  $('#IdSpkUpahHd_DefaultFormApprove').val();
                    var IdOpnameUpahHd_FormPostDetailPekerjaan =  $('#IdOpnameUpahHd_FormApprove').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailCreditNoteApproval").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/DetailCreditNoteDel.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_DefaultFormPostDetailPekerjaan=' + IdSpkUpahHd_DefaultFormPostDetailPekerjaan + '&IdOpnameUpahHd_FormPostDetailPekerjaan=' + IdOpnameUpahHd_FormPostDetailPekerjaan,
                    success: function(data) {

                        $("#DetailCreditNoteApproval").html(data);
                        $("#loaderIcon-DetailCreditNoteApproval").hide();
                    }
                });
            });
        });
    </script>
