<div id="Form_PostOpname_1" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content ">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostOpname_1"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostOpname_1" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-muted small">SPK No</label>
                                            <input type="text" id="IdSpkUpahHd_DefaultFormPost_1" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-muted small">Opname No</label>
                                            <input type="text" id="IdOpnameUpahHd_FormPost_1" class="form-control form-control-sm">
                                        </div>
                                    </div>
                                    <div class='col-sm'>
                                        <div class="form-group">
                                            <label class="text-muted small">Jumlah Pekerja</label>
                                            <input type="text" id="JumlahPekerja_FormPost_1" class="form-control form-control-sm" placeholder="Saat ini">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="form-group">
                                            <label class="text-muted small">Periode Opname Pekerjaan</label>
                                            <div class="input-group input-group-sm date" id="TglMulaiId-1" data-target-input="nearest">
                                                <input type="text" class="form-control datetimepicker-input" data-target="#TglMulaiId-2" id="TglMulaiOpname_FormPost_1" required placeholder="Akhir" />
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
                                                <input type="text" class="form-control datetimepicker-input" data-target="#TglSelesaiId-2" id="TglSelesaiOpname_FormPost_1" required placeholder="Akhir" />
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
                                            <textarea class="form-control form-control-sm" id="CatatanHd_FormPost_1" spellcheck="false" placeholder="Optional.." rows="5"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailCreditNotePost_1">
                                        <label class="custom-control-label" for="LihatDetailCreditNotePost_1">Mau lihat detail Potongan Mandor ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailCreditNotePost_1"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailCreditNotePost_1" style="display:none" />

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="LihatDetailPekerjaanPost_1">
                                        <label class="custom-control-label" for="LihatDetailPekerjaanPost_1">Mau lihat detail pekerjaan ?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailPekerjaanPost_1"></span>
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailPekerjaanPost_1" style="display:none" />

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label class="text-muted small">Alasan Penolakan</label>
                                    <textarea class="text-sm form-control form-control-sm" placeholder="Wajib diisi jika ditolak, dan kosongkan jika disetujui" rows="2" id="AlasanPenolakanPosting"></textarea>
                                </div>
                            </div>
                        </div>




                        <input type="number" id="IdProjectDefault_DefaultFormPost_1" readonly hidden>
                        <input type="number" id="TabWindowDefault_FormPost_1" value='4' hidden readonly>
                        <input type="text" id="NmProjectDefault_FormPost_1" hidden readonly>
                        <input type="text" id="TelegramNotif_FormPost_1" hidden readonly>
                        <input type="number" id="IdTaskHd_FormPost_1" hidden readonly>
                        <input type="text" id="CatatanHd_FormPost_1" hidden readonly>

                    </div>


                    <button type="reset" id="BtnReset_PostOpname_1"></button>

                    <div class="modal-footer">
                        <div id="Loading_PostOpname_1">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnReject_PostOpname_1" class="btn bg-danger btn-sm col-2">Reject</button>
                        <button type="button" id="BtnClose_PostOpname_1" class="btn btn-secondary btn-sm col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_PostOpname_1" class="btn bg-fuchsia btn-sm col-2">Approve Now</button>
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


<!-- detail pekerjaan -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#LihatDetailPekerjaanPost_1").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdSpkUpahHd_DefaultFormPostDetailPekerjaan = $('#IdSpkUpahHd_DefaultFormPost_1').val();
                var IdOpnameUpahHd_FormPost_DetailPekerjaan = $('#IdOpnameUpahHd_FormPost_1').val();
                var CatatanHd_FormPost_1 = $('#CatatanHd_FormPost_1').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailPekerjaanPost_1").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/DetailPekerjaanPost.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_DefaultFormPostDetailPekerjaan=' + IdSpkUpahHd_DefaultFormPostDetailPekerjaan + '&IdOpnameUpahHd_FormPostDetailPekerjaan=' + IdOpnameUpahHd_FormPost_DetailPekerjaan + '&CatatanHd_FormPost_1=' + CatatanHd_FormPost_1,
                success: function(data) {

                    $("#DetailPekerjaanPost_1").html(data);
                    $("#loaderIcon-DetailPekerjaanPost_1").hide();
                }
            });
        });
    });
</script>

<!-- detail credit note -->
<script type="text/javascript">
    $(document).ready(function() {
        $("#LihatDetailCreditNotePost_1").on('change', function() {
            if ($(this).is(':checked')) {
                var NilaiValidasi = 1;
                var IdSpkUpahHd_DefaultFormPostDetailPekerjaan = $('#IdSpkUpahHd_DefaultFormPost_1').val();
                var IdOpnameUpahHd_FormPost_DetailPekerjaan = $('#IdOpnameUpahHd_FormPost_1').val();
            } else {
                var NilaiValidasi = 0;
            }

            $("#loaderIcon-DetailCreditNotePost_1").show();

            $.ajax({
                type: 'POST',
                url: 'Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/DetailCreditNoteDel.php',
                data: 'NilaiValidasi=' + NilaiValidasi + '&IdSpkUpahHd_DefaultFormPostDetailPekerjaan=' + IdSpkUpahHd_DefaultFormPostDetailPekerjaan + '&IdOpnameUpahHd_FormPostDetailPekerjaan=' + IdOpnameUpahHd_FormPost_DetailPekerjaan,
                success: function(data) {

                    $("#DetailCreditNotePost_1").html(data);
                    $("#loaderIcon-DetailCreditNotePost_1").hide();
                }
            });
        });
    });
</script>