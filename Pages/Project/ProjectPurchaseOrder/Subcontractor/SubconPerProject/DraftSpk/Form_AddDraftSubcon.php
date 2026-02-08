<div id="Form_AddDraftSubcon" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddDraftSubcon"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddDraftSubcon" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Pekerjaan</label>
                                    <input type="text" class="form-control form-control-sm" spellcheck="false" id='NmPekerjaanDraftHd_FormAdd' placeholder="isi pekerjaan utama">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Pakai Budgeting ?</label>
                                        <select class="form-control form-control-sm"  id="PakaiBudgeting_FormAdd" required>  
                                            <option value="" selected disabled>Pilih</option>
                                            <option value="y" >Pakai</option>
                                            <option value="n" >Tidak</option>
                                        </select>
                                </div>
                            </div>
                        </div>

                        <span id="DetailPakaiBudget"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPakaiBudget" style="display:none" />
                        
                        



                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Waktu Pengerjaan</label>
                                    <div class="input-group date input-group-sm" id="MulaiId" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" data-target="#MulaiId"  required placeholder="Mulai" id="TglMulaiDraftHd_FormAdd"/>
                                        <div class="input-group-append" data-target="#MulaiId" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">&nbsp;</label>
                                    <div class="input-group date input-group-sm" id="SelesaiId" data-target-input="nearest">
                                        <input type="text" class="form-control datetimepicker-input" data-target="#SelesaiId"  required placeholder="Selesai" id="TglSelesaiDraftHd_FormAdd"/>
                                        <div class="input-group-append" data-target="#SelesaiId" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Catatan</label>
                                    <textarea class="form-control form-control-sm" rows="4" id="KetDraftHd_FormAdd" placeholder="(optional)" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>


                    </div>

                    <input type="number" id="IdProjectDefault_AddDraftSubcon" hidden readonly>

                    <button type="reset" id="BtnReset_AddDraftSubcon"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddDraftSubcon" class="col-sm-5">
                            <b class = 'small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_AddDraftSubcon" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddDraftSubcon" class="btn btn-info btn-sm col-3">Save Draft</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<script>
    $('#MulaiId').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
    $('#SelesaiId').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true
    });
</script>



<!-- dropdown mode -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#PakaiBudgeting_FormAdd').change(function() {

                var PakaiBudgeting_FormAdd = $('#PakaiBudgeting_FormAdd').val();
                var IdProjectDefault_AddDraftSubcon = $('#IdProjectDefault_AddDraftSubcon').val();

                $("#loaderIcon-DetailPakaiBudget").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/DetailPakaiBudget.php',
                    data: 'PakaiBudgeting_FormAdd=' + PakaiBudgeting_FormAdd + '&IdProjectDefault_AddDraftSubcon=' + IdProjectDefault_AddDraftSubcon,
                    success: function(data) {

                        $("#DetailPakaiBudget").html(data);
                        $("#loaderIcon-DetailPakaiBudget").hide();
                    }
                });
            });
        });
    </script>
