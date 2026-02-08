<div id="Form_UploadRekor" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_UploadRekor"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_UploadRekor" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="FileCsv_UploadRekor">
                                    <label class="custom-file-label" for="FileCsv_UploadRekor">Upload CSV</label>
                                </div>
                            </div>
                        </div>

                        <!--
                        <div class="form-group row">
                            <input type="text" id="SaldoAwalRekor_UploadRekor" class="form-control form-control-sm" placeholder='Saldo awal sesuai rekening koran'>
                        </div>
-->

                        <div class="form-group row">
                            NOTE : <br><br>
                            1. Contoh file yang compatible untuk auto matching :
                            <ul>
                                <li>BCA : CorpAcctTrxn2024103084927159.csv</li>
                                <li>BTN : AccountStatement-0017601300002612.csv</li>
                                <li>MANDIRI : Acc_Statement_1170070002555_2024-08-01_2024-08-31_20241212161916.csv</li>
                            </ul>

                            2. Pastikan bulan yang dipilih sesuai dengan file csv yang anda import.
                        </div>


                        <input type="text" id="IdTrRekonHd_FormUpload" hidden>
                        <input type="text" id="IdMsBank_FormUpload" hidden>
                        <input type="text" id="Periode_FormUpload" hidden>

                        <button type="reset" id="BtnReset_UploadRekor"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_UploadRekor">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_UploadRekor" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_UploadRekor" class="btn btn-info btn-xs col-6">Upload</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-file-label {
        height: 30px;
        font-size: 12px;
    }
</style>

<!-- Qty format number -->
<script type="text/javascript">
    var rupiah = document.getElementById('SaldoAwalRekor_UploadRekor');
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