<div id="Form_AddWorkPerProject" class="modal fade bg-black">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddWorkPerProject"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddWorkPerProject" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Periode Pekerjaan</label>
                                        <div class="input-group date" id="TglAwalProgress" data-target-input="nearest" >
                                            <input type="text" class="form-control datepicker-input" data-target="#TglAwalProgress" id="TglAwalProgress_FormAdd" placeholder="Start"/>
                                            <div class="input-group-append" data-target="#TglAwalProgress" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-primary">&nbsp;</label>
                                        <div class="input-group date" id="TglAkhirProgress" data-target-input="nearest" >
                                            <input type="text" class="form-control datepicker-input" data-target="#TglAkhirProgress" id="TglAkhirProgress_FormAdd" placeholder="End"/>
                                            <div class="input-group-append" data-target="#TglAkhirProgress" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Keterangan</label>
                                    <textarea class="summernote" id="KetPengajuanHd_FormAdd" placeholder="Optional"></textarea>
                                </div>
                            </div>
                        </div>

                    </div>


                    <input type="number" id="IdProject_FormAdd" readonly hidden>
                    <input type="number" id="IdSchDt_FormAdd" readonly hidden>

                    <button type="reset" id="BtnReset_AddWorkPerProject"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddWorkPerProject">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddWorkPerProject" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddWorkPerProject" class="btn btn-warning btn-sm col-3">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- DetailKontrak -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#IdMsDoc_FormAdd').change(function() {

                var IdMsDoc_FormAdd = $('#IdMsDoc_FormAdd').val();
                var IdProject_FormAdd = $('#IdProject_FormAdd').val();

                $("#loaderIcon-DetailKontrak").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectProgress/Work/WorkPerProject/DetailKontrak.php',
                    data: 'IdMsDoc_FormAdd=' + IdMsDoc_FormAdd + '&IdProject_FormAdd=' + IdProject_FormAdd,
                    success: function(data) {

                        $("#DetailKontrak").html(data);
                        $("#loaderIcon-DetailKontrak").hide();
                    }
                });
            });
        });
    </script>

<!-- date -->
    <script>
        $('#TglAwalProgress').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
        $('#TglAkhirProgress').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });
    </script>
