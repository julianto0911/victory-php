<div id="Form_AddPayment" class="modal fade">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-purple">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddPayment"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddPayment" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">

                            <!-- left side -->
                            <div class="col-sm">
                                <div class="form-group row">
                                    <label for="IdNcbHd_FormAdd" class="col-sm-4 col-form-label text-muted">Transaction No</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="IdNcbHd_FormAdd">
                                    </div>

                                </div>

                                <div class="form-group row">
                                    <label for="IdMsVoucher_FormAdd" class="col-sm-4 col-form-label text-muted">Voucher No</label>

                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="IdMsVoucher_FormAdd">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="PayDate_FormAdd" class="col-sm-4 col-form-label text-muted">Pay Date</label>
                                    <!--
                                    <div class="col-sm">
                                        <div class="input-group date" id="TglAwalSewa" data-target-input="nearest">
                                            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglAwalSewa" id="PayDate_FormAdd" placeholder="Tgl Bayar" />
                                            <div class="input-group-append" data-target="#TglAwalSewa" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                    -->
                                    <div class="col-sm">
                                        <div class="input-group date" id="TglAwalSewa" data-target-input="nearest">
                                            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#TglAwalSewa" id="PayDate_FormAdd" placeholder="Tgl Bayar" />
                                            <div class="input-group-append" data-target="#TglAwalSewa" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="NoRef_FormAdd" class="col-sm-4 col-form-label text-muted">Reference No</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm" id="NoRef_FormAdd" onkeypress="return event.charCode != 32" style="text-transform:uppercase">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="FotoBukti_FormAdd" class="col-sm-4 col-form-label text-muted">Bukti Bayar</label>
                                    <div class="col-sm">
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="FotoBukti_FormAdd">
                                                <label class="custom-file-label custom-file-label-sm small" for="FotoBukti_FormAdd">Optional</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>


                            <!-- right side -->
                            <div class="col-sm">
                                <div class="form-group row">
                                    <label for="TotalNcbHdKata_FormAdd" class="col-sm-4 col-form-label text-muted">Voucher Amount</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm text-right" id="TotalNcbHdKata_FormAdd">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="BiayaBank_FormAdd" class="col-sm-4 col-form-label text-muted">Bank Cost</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm text-right" id="BiayaBank_FormAdd" value="0" onkeyup="kalkulator()" onfocus="this.value=''">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="TipeSelisihKurs_FormAdd" class="col-sm-4 col-form-label text-muted">Selisih Kurs</label>
                                    <div class="col-sm">
                                        <select class="form-control form-control-sm" id="TipeSelisihKurs_FormAdd" required onchange="kalkulator()">
                                            <option value="NoKurs">None</option>
                                            <option value="Gain">Loss</option>
                                            <option value="Loss">Gain</option>
                                        </select>
                                    </div>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm text-right" id="NilaiSelisihKurs_FormAdd" value="0" onkeyup="kalkulator()" onfocus="this.value=''">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="TipePembulatan_FormAdd" class="col-sm-4 col-form-label text-muted">Pembulatan</label>
                                    <div class="col-sm">
                                        <select class="form-control form-control-sm" id="TipePembulatan_FormAdd" required onchange="kalkulator()">
                                            <option value="NoMisc">None</option>
                                            <option value="Plus">Plus</option>
                                            <option value="Minus">Minus</option>
                                        </select>
                                    </div>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm text-right" id="NilaiPembulatan_FormAdd" value="0" onkeyup="kalkulator()" onfocus="this.value=''">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="TotalPaidNowKata_FormAdd" class="col-sm-4 col-form-label text-muted">Total Payment</label>
                                    <div class="col-sm">
                                        <input type="text" class="form-control form-control-sm text-right border border-warning" id="TotalPaidNowKata_FormAdd" readonly>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>


                    <input type="text" id="Gt_PayKata_FormAdd" value="0" readonly hidden>
                    <input type="number" id="TotalNcbHd_FormAdd" hidden readonly>
                    <input type="text" id="StatusNcbHd_Index_FormAdd" hidden readonly>
                    <input type="text" id="CashBank_Index_FormAdd" hidden readonly>
                    <input type="number" id="IdCashBankDetail_FormAdd" hidden readonly>
                    <input type="text" id="TipeTransHd_FormAdd" hidden readonly>



                    <button type="reset" id="BtnReset_AddPayment"></button>

                    <div class="modal-footer">
                        <div id="Loading_AddPayment">
                            <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                        </div>

                        <button type="button" id="BtnClose_AddPayment" class="btn btn-secondary btn-xs col-2" data-dismiss="modal">Cancel</button>
                        <button type="button" id="BtnSave_AddPayment" class="btn bg-purple btn-xs col-2">Save</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>


<!-- DATETIME -->
<script>
    $(document).ready(function() {
        const TglAwalSewa = new tempusDominus.TempusDominus(document.getElementById('TglAwalSewa'), {
            localization: {
                dateFormats: {
                    L: 'dd-MM-yyyy'
                },
                ordinal: (n) => n,
                format: 'L'
            },
            display: {
                viewMode: 'calendar', // Tampilkan hanya kalender
                buttons: {
                    today: true,
                },
                components: {
                    decades: false, // Nonaktifkan tampilan dekade (opsional)
                    year: true,
                    month: true,
                    date: true,
                    clock: false // Nonaktifkan jam
                }
            }
        });
    });
</script>

<!-- footo input -->
<style>
    .custom-file-label {
        height: 30px;
    }
</style>

<!-- Bank Cost number format -->
<script type="text/javascript">
    var rupiahBc = document.getElementById('BiayaBank_FormAdd');
    rupiahBc.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiahBc.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiahBc = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiahBc += separator + ribuan.join('.');
        }

        rupiahBc = split[1] != undefined ? rupiahBc + ',' + split[1] : rupiahBc;
        return prefix == undefined ? rupiahBc : (rupiahBc ? '' + rupiahBc : '');
    }
</script>

<!-- NilaiSelisihKurs_FormAdd number format -->
<script type="text/javascript">
    var rupiahSk = document.getElementById('NilaiSelisihKurs_FormAdd');
    rupiahSk.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiahSk.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiahSk = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiahSk += separator + ribuan.join('.');
        }

        rupiahSk = split[1] != undefined ? rupiahSk + ',' + split[1] : rupiahSk;
        return prefix == undefined ? rupiahSk : (rupiahSk ? '' + rupiahSk : '');
    }
</script>

<!-- NilaiPembulatan_FormAdd number format -->
<script type="text/javascript">
    var rupiahPm = document.getElementById('NilaiPembulatan_FormAdd');
    rupiahPm.addEventListener('keyup', function(e) {
        // tambahkan 'Rp.' pada saat form di ketik
        // gunakan fungsi formatRupiah() untuk mengubah angka yang di ketik menjadi format angka
        rupiahPm.value = formatRupiah(this.value, '');
    });

    /* Fungsi formatRupiah */
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiahPm = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiahPm += separator + ribuan.join('.');
        }

        rupiahPm = split[1] != undefined ? rupiahPm + ',' + split[1] : rupiahPm;
        return prefix == undefined ? rupiahPm : (rupiahPm ? '' + rupiahPm : '');
    }
</script>


<!-- fungsi calculator subtotal -->
<script>
    function kalkulator() {
        var TotalVoucherKotor = document.getElementById('TotalNcbHdKata_FormAdd').value;
        var TotalVoucherKotor1 = TotalVoucherKotor.replace(/[^\d,]+/g, '');
        var TotalVoucher = TotalVoucherKotor1.replace(/,/g, '.');

        var BiayaBankKotor = document.getElementById('BiayaBank_FormAdd').value;
        var BiayaBankKotor1 = BiayaBankKotor.replace(/[^\d,]+/g, '');
        var BiayaBank = BiayaBankKotor1.replace(/,/g, '.');


        //seleisih kurs 
        var NilaiSelisihKursKotor = document.getElementById('NilaiSelisihKurs_FormAdd').value;
        var NilaiSelisihKursKotor1 = NilaiSelisihKursKotor.replace(/[^\d,]+/g, '');
        var NilaiSelisihKurs = NilaiSelisihKursKotor1.replace(/,/g, '.');

        var TipeSelisihKurs = document.getElementById('TipeSelisihKurs_FormAdd').value;
        if (TipeSelisihKurs == 'Gain') {
            NilaiSelisihKursNew = NilaiSelisihKurs;
        } else if (TipeSelisihKurs == 'Loss') {
            NilaiSelisihKursNew = 0 - NilaiSelisihKurs;
        } else {
            NilaiSelisihKursNew = 0;
            document.getElementById('NilaiSelisihKurs_FormAdd').value = '0';
        }


        //pembulatan
        var NilaiPembulatanKotor = document.getElementById('NilaiPembulatan_FormAdd').value;
        var NilaiPembulatanKotor1 = NilaiPembulatanKotor.replace(/[^\d,]+/g, '');
        var NilaiPembulatan = NilaiPembulatanKotor1.replace(/,/g, '.');

        var TipePembulatan = document.getElementById('TipePembulatan_FormAdd').value;
        if (TipePembulatan == 'Plus') {
            NilaiPembulatanNew = NilaiPembulatan;
        } else if (TipePembulatan == 'Minus') {
            NilaiPembulatanNew = 0 - NilaiPembulatan;
        } else {
            NilaiPembulatanNew = 0;
            document.getElementById('NilaiPembulatan_FormAdd').value = '0';
        }


        /*
        SubtotalRapDetail = parseFloat(TotalVoucher) + parseFloat(BiayaBank) + parseFloat(NilaiSelisihKursNew) + parseFloat(NilaiPembulatanNew);

        var number_string = SubtotalRapDetail.toString(),
            split = number_string.split('.'),
            belakangKoma = split[1],

            sisa = number_string.length % 3,
            rupiah = number_string.substr(0, sisa),
            ribuan = number_string.substr(sisa).match(/\d{3}/g);


        if (ribuan) {
            separator = sisa ? '.' : '';
            if (belakangKoma) {
                rupiah += separator + ribuan.join('.') + ',' + belakangKoma;
            } else {
                rupiah += separator + ribuan.join('.');
            }
        }



        document.getElementById('TotalPaidNowKata_FormAdd').value = '' + rupiah;
        */



        function formatRupiah(angka) {
            let number_string = angka.toFixed(2).toString(); // pastikan 2 desimal
            let split = number_string.split('.');
            let sisa = split[0].length % 3;
            let rupiah = split[0].substr(0, sisa);
            let ribuan = split[0].substr(sisa).match(/\d{3}/g);

            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah += ',' + split[1]; // tambahkan desimal pakai koma
            return rupiah;
        }

        // Pemakaian:
        let SubtotalRapDetail =
            parseFloat(TotalVoucher) +
            parseFloat(BiayaBank) +
            parseFloat(NilaiSelisihKursNew) +
            parseFloat(NilaiPembulatanNew);

        document.getElementById('TotalPaidNowKata_FormAdd').value = formatRupiah(SubtotalRapDetail);




    }
</script><div id="Form_DelPayment" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_DelPayment"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_DelPayment" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdNcbHd_FormAdd" class="col-sm-4 col-form-label text-muted">Payment ID</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="IdNcbPayment_FormDel">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                Are you sure you want to delete this payment ?
                            </div>
                        </div>

                        <input type="text" id="IdNcbHd_FormDel" hidden readonly>
                        <input type="text" id="TotalNcbHd_FormDel" hidden readonly>
                        <input type="text" id="StatusNcbHd_Index_FormDel" hidden readonly>
                        <input type="text" id="CashBank_Index_FormDel" hidden readonly>
                        <input type="text" id="IdCashBankDetail_FormDel" hidden readonly>
                        <input type="text" id="TipeTransHd_FormDel" hidden readonly>
                        <input type="text" id="FotoBukti_FormDel" hidden readonly>

                        <button type="reset" id="BtnReset_DelPayment"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_DelPayment">
                                    <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_DelPayment" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_DelPayment" class="btn btn-danger btn-xs col-6">Delete</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div><div id="Form_PostPayment" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-fuchsia">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_PostPayment"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_PostPayment" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="form-group row">
                            <label for="IdNcbHd_FormAdd" class="col-sm-4 col-form-label text-muted">Payment ID</label>
                            <div class="col-sm">
                                <input type="text" class="form-control form-control-sm" id="IdNcbPayment_FormPost">
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-sm">
                                Are you sure you want to post this payment ?
                            </div>
                        </div>

                        <input type="text" id="IdNcbHd_FormPost" hidden readonly>

                        <input type="text" id="StatusNcbHd_Index_FormPost" hidden readonly>
                        <input type="text" id="CashBank_Index_FormPost" hidden readonly>
                        <input type="text" id="IdCashBankDetail_FormPost" hidden readonly>
                        <input type="text" id="IdMsVoucher_FormPost" hidden readonly>
                        <input type="text" id="TglBayar_FormPost" hidden readonly>
                        <input type="text" id="KdCoaSumberDana_Index_FormPost" hidden readonly>

                        <input type="text" id="TipeTransHd_FormPost" hidden readonly>
                        <input type="text" id="FotoBukti_FormPost" hidden readonly>

                        <input type="text" id="TotalNcbHd_FormPost" readonly hidden>
                        <input type="text" id="BiayaBank_FormPost" hidden readonly>
                        <input type="text" id="TypeKurs_FormPost" readonly hidden>
                        <input type="text" id="NilaiKurs_FormPost" readonly hidden>
                        <input type="text" id="TypePembulatan_FormPost" readonly hidden>
                        <input type="text" id="NilaiPembulatan_FormPost" readonly hidden>
                        <input type="text" id="TotalBayar_FormPost" readonly hidden>



                        <button type="reset" id="BtnReset_PostPayment"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_PostPayment">
                                    <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_PostPayment" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_PostPayment" class="btn bg-fuchsia btn-xs col-6">Posting</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div><div id="Form_VoidPayment" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_VoidPayment"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_VoidPayment" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="IdNcbHd_FormVoidPayment" class="col-sm col-form-label text-muted">Transaction No</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdNcbHd_FormVoidPayment">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdNcbPayment_FormVoidPayment" class="col-sm col-form-label text-muted">Payment ID</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="IdNcbPayment_FormVoidPayment">
                            </div>
                        </div>

                        <div class="row">
                            <label for="TotalBayarKata_FormVoidPayment" class="col-sm col-form-label text-muted">Amount</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" id="TotalBayarKata_FormVoidPayment">
                            </div>
                        </div>

                        <div class="row">
                            <label for="TotalBayarKata_FormVoidPayment" class="col-sm col-form-label text-muted">KPI Score</label>
                            <div class="col-7">
                                <input type="text" class="form-control form-control-sm" value="-28" readonly>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col">
                                <textarea class="form-control form-control-sm" placeholder="Alasan Void (Required)" rows="3" id="AlasanVoid_FormVoidPayment" spellcheck="false"></textarea>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="CheckDulu" value="true" required>
                                    <label class="form-check-label" for="CheckDulu">
                                        <quote class="text-warning"> Dengan void transaksi ini, anda akan membuat jurnal pembalik.</quote>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <input id="TipeTransHd_FormVoidPayment" hidden>
                        <input id="StatusNcbHd_FormVoidPayment" hidden>
                        <input id="CashBank_FormVoidPayment" hidden>
                        <input id="IdCashBankDetail_FormVoidPayment" hidden>
                        <input id="IdMsVoucher_FormVoidPayment" hidden>

                        <button type="reset" id="BtnReset_VoidPayment"></button>

                        <div class="row">
                            <div class="col text-left">
                                <div id="Loading_VoidPayment">
                                    <b class='small'><img src="Image/Tools/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-6 text-right">
                                <button type="button" id="BtnClose_VoidPayment" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_VoidPayment" class="btn btn-danger btn-xs col-6">Void</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>