<div id="Form_Proses" class="modal fade bg-black">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_Proses"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_Proses" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Project</label>
                                    <input type="text" id="NmProject_FormProses" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Type Request</label>
                                    <input type="text" id="TypeRequest_FormProses" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Nomor Referensi</label>
                                    <input type="text" id="NoRequest_FormProses" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Request Date</label>
                                    <input type="text" id="ReqInvoiceDate_FormProses" class="form-control form-control-sm">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class='col-sm'>
                                <div class="form-group">
                                    <label class="text-muted small">Keterangan</label>
                                    <textarea type="text" id="KetInv_FormProses" class="form-control form-control-sm" placeholder="(Optional) Isi keterangan ini akan muncul pada Commercial Invoice" rows="3" spellcheck="false"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                                        <input type="checkbox" class="custom-control-input" id="DetailTransaksiSwitch">
                                        <label class="custom-control-label" for="DetailTransaksiSwitch">View transaction detail</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span id="DetailTransaksi"></span> 
                        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailTransaksi" style="display:none" />
                        
                    </div>

                    <input type="text" id="IdProject_FormProses" hidden>
                    <input type="text" id="CekType_FormProses" hidden>
                    <input type="text" id="DppNilaiKontrak_FormProses" hidden>

                    <button type="reset" id="BtnReset_Proses"></button>

                    <div class="modal-footer">
                        <div id="Loading_Proses">
                            <b class = 'small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_Proses" class="btn btn-secondary btn-sm col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_Proses" class="btn btn-warning btn-sm col-3">Process</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- switch Mode --> 
    <script type="text/javascript">
        $(document).ready(function() {
            $("#DetailTransaksiSwitch").on('change', function() {
                if ($(this).is(':checked')) {
                    var NilaiValidasi =1;
                    var NoRequest_FormProses =  $('#NoRequest_FormProses').val();
                    var CekType_FormProses =  $('#CekType_FormProses').val();
                    var IdProject_FormProses =  $('#IdProject_FormProses').val();
                    var DppNilaiKontrak_FormProses =  $('#DppNilaiKontrak_FormProses').val();
                }
                else {
                    var NilaiValidasi =0;
                }

                $("#loaderIcon-DetailTransaksi").show();

                $.ajax({
                    type: 'POST',
                    url: 'Pages/Finance/Invoicing/Project/NewRequest/DetailTransaksi.php',
                    data: 'NilaiValidasi=' + NilaiValidasi + '&NoRequest_FormProses=' + NoRequest_FormProses + '&CekType_FormProses=' + CekType_FormProses + '&IdProject_FormProses=' + IdProject_FormProses + '&DppNilaiKontrak_FormProses=' + DppNilaiKontrak_FormProses,
                    success: function(data) {

                        $("#DetailTransaksi").html(data);
                        $("#loaderIcon-DetailTransaksi").hide();
                    }
                });
            });
        });
    </script>
