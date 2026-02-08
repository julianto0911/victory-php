<div id="Form_PostOpname" class="modal fade">
    <!-- INI UNTUK SUBMIT -->
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostOpname"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostOpname" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-muted small">SPK No</label>
                                            <input type="text" id="IdSpkUpahHd_DefaultFormPost" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-muted small">Opname No</label>
                                            <input type="text" id="IdOpnameUpahHd_FormPost" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label class="text-muted small">Jumlah Pekerja</label>
                                            <input type="text" id="JumlahPekerja_FormPost" class="form-control form-control-sm" placeholder="Saat ini">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-muted small">Periode Opname Pekerjaan</label>
                                            <div class="input-group input-group-sm date" id="TglMulaiId-1" data-target-input="nearest">
                                                <input type="text" class="form-control datetimepicker-input" data-target="#TglMulaiId-2" id="TglMulaiOpname_FormPost" required placeholder="Akhir" />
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
                                                <input type="text" class="form-control datetimepicker-input" data-target="#TglSelesaiId-2" id="TglSelesaiOpname_FormPost" required placeholder="Akhir" />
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
                                            <textarea class="form-control form-control-sm" id="CatatanHd_FormPost" spellcheck="false" placeholder="Optional.." rows="5"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailCreditNotePost">
                                        <label class="custom-control-label" for="LihatDetailCreditNotePost">Mau lihat detail Potongan Mandor ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailCreditNotePost"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCreditNotePost" style="display:none" />

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailPekerjaanPost">
                                        <label class="custom-control-label" for="LihatDetailPekerjaanPost">Mau lihat detail pekerjaan ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailPekerjaanPost"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPekerjaanPost" style="display:none" />




                        <input type="number" id="IdProjectDefault_DefaultFormPost" hidden readonly>
                        <input type="number" id="TabWindowDefault_FormPost" value='4' hidden readonly>
                        <input type="text" id="NmProjectDefault_FormPost" hidden readonly>
                        <input type="text" id="TelegramNotif_FormPost" hidden readonly>
                    </div>


                    <button type="reset" id="BtnReset_PostOpname"></button>

                    <div class="modal-footer">
                        <div id="Loading_PostOpname" class="col-sm-5">
                            <b class='small'>Processing .. </b>
                        </div>

                        <button type="button" id="BtnClose_PostOpname" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_PostOpname" class="btn btn-primary btn-sm col-3">Submit</button>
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
        readonly: true,
    });
    $('#TglSelesaiId-2').datetimepicker({
        format: 'DD-MM-YYYY',
        autoclose: true,
        todayHighlight: true,
        readonly: true,
    });
</script>


<!-- detail foto -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#LihatFotoPost").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdSpkUpahHd_DefaultFormPost = $('#IdSpkUpahHd_DefaultFormPost').val();
                var IdOpnameUpahHd_FormPost = $('#IdOpnameUpahHd_FormPost').val();
                var IdProjectDefault_DefaultFormPost = $('#IdProjectDefault_DefaultFormPost').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailLihatFotoPost").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/ProjectSide/Upah/Opname/DetailLihatFotoPost.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_DefaultFormPost=' + IdSpkUpahHd_DefaultFormPost + '&IdOpnameUpahHd_FormPost=' + IdOpnameUpahHd_FormPost + '&IdProjectDefault_DefaultFormPost=' + IdProjectDefault_DefaultFormPost,
                success: function(data) {

                    $("#DetailLihatFotoPost").html(data);
                    $("#loaderIcon-DetailLihatFotoPost").hide();
                }
            });
        });
    });
</script>


<!-- detail pekerjaan -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#LihatDetailPekerjaanPost").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdSpkUpahHd_DefaultFormPostDetailPekerjaan = $('#IdSpkUpahHd_DefaultFormPost').val();
                var IdOpnameUpahHd_FormPostDetailPekerjaan = $('#IdOpnameUpahHd_FormPost').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailPekerjaanPost").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/DetailPekerjaanPost.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_DefaultFormPostDetailPekerjaan=' + IdSpkUpahHd_DefaultFormPostDetailPekerjaan + '&IdOpnameUpahHd_FormPostDetailPekerjaan=' + IdOpnameUpahHd_FormPostDetailPekerjaan,
                success: function(data) {

                    $("#DetailPekerjaanPost").html(data);
                    $("#loaderIcon-DetailPekerjaanPost").hide();
                }
            });
        });
    });
</script>

<!-- detail credit note -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#LihatDetailCreditNotePost").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdSpkUpahHd_DefaultFormPostDetailPekerjaan = $('#IdSpkUpahHd_DefaultFormPost').val();
                var IdOpnameUpahHd_FormPostDetailPekerjaan = $('#IdOpnameUpahHd_FormPost').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailCreditNotePost").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/DetailCreditNoteDel.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_DefaultFormPostDetailPekerjaan=' + IdSpkUpahHd_DefaultFormPostDetailPekerjaan + '&IdOpnameUpahHd_FormPostDetailPekerjaan=' + IdOpnameUpahHd_FormPostDetailPekerjaan,
                success: function(data) {

                    $("#DetailCreditNotePost").html(data);
                    $("#loaderIcon-DetailCreditNotePost").hide();
                }
            });
        });
    });
</script>