<div id="Form_ReqTopUp" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_ReqTopUp"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_ReqTopUp" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">

                        <div class="form-group row">
                            <label for="JumlahRequest_FormReqTopUp" class="col-sm col-form-label text-muted">Request Amount</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="JumlahRequest_FormReqTopUp" placeholder="Jumlah minta" spellcheck="false">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="KetPermintaan_FormReqTopUp" class="col-sm col-form-label text-muted">Request Description</label>
                            <div class="col-sm-9">
                                <textarea class="form-control form-control-sm" placeholder="Isi uraian permintaan yang jelas. Permintaan anda dapat ditolak jika isi permintaan ini tidak jelas" rows="4" id="KetPermintaan_FormReqTopUp" spellcheck="false"></textarea>
                            </div>
                        </div>

                        <i class="fa-solid fa-circle-info  fa-beat"></i> <i class=""> Anda harus submit permintaan ini supaya task anda diteruskan ke Project Manager anda.</i>

                        <input type="number" id="IdProject_FormReqTopUp" readonly hidden>
                        <input type="number" id="IdTaskHdInduk_FormReqTopUp" readonly hidden>

                    </div>

                    <button type="reset" id="BtnReset_ReqTopUp"></button>

                    <div class="modal-footer">
                        <div id="Loading_ReqTopUp">
                            <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_ReqTopUp" class="btn btn-secondary btn-xs col-3" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_ReqTopUp" class="btn btn-warning btn-xs col-3">Send Request</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- JumlahRequest_FormReqTopUp format number -->
<script type="text/javascript">
    var rupiah = document.getElementById('JumlahRequest_FormReqTopUp');
    rupiah.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiah.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? '' + rupiah : '');
    }
</script>