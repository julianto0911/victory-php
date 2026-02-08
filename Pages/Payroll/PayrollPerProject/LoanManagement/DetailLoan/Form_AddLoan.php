<div id="Form_AddLoan" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h6 class="modal-title text-center w-100"><span id="ModalTitle_AddLoan"></span></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="PesanError_AddLoan" class="callout callout-warning text-warning"></div>

                <form autocomplete="off">
                    <div class="card-body">
                        <div class="row">
                            <label for="SaldoAwal_FormAddLoan" class="col-sm col-form-label text-muted text-sm">Opening Balance</label>
                            <div class="col-sm-7">
                                <div class='custom-control custom-checkbox'>
                                    <input type='checkbox' name='SaldoAwal_FormAddLoan' id='SaldoAwal_FormAddLoan' class='custom-control-input' value="true">
                                    <label for='SaldoAwal_FormAddLoan' class='custom-control-label'></label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdEmpLoan_FormAddLoan" class="col-sm col-form-label text-muted text-sm">ID Loan Ledger</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdEmpLoan_FormAddLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmProjectDefault_FormAddLoan" class="col-sm col-form-label text-muted text-sm">Project</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmProjectDefault_FormAddLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="IdEmployee_FormAddLoan" class="col-sm col-form-label text-muted text-sm">Employee ID</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="IdEmployee_FormAddLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="NmEmployee_FormAddLoan" class="col-sm col-form-label text-muted text-sm">Employee Name</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="NmEmployee_FormAddLoan">
                            </div>
                        </div>

                        <div class="row">
                            <label for="JumlahKasbon_FormAddLoan" class="col-sm col-form-label text-muted text-sm">Loan Amount</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="JumlahKasbon_FormAddLoan" onkeyup="kalkulator()" placeholder="Jumlah Pinjaman">
                            </div>
                        </div>

                        <div class="row">
                            <label for="BayarBerapaKali_FormAddLoan" class="col-sm col-form-label text-muted text-sm">Repayment Installment</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="BayarBerapaKali_FormAddLoan" onkeyup="kalkulator()" placeholder="Cicilan (kali)">
                            </div>
                        </div>

                        <div class="row">
                            <label for="CicilanPerBulan_FormAddLoan" class="col-sm col-form-label text-muted text-sm">Monthly Deduction</label>
                            <div class="col-sm-7">
                                <input type="text" class="form-control form-control-sm" id="CicilanPerBulan_FormAddLoan" placeholder="Cicilan Perbulan" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <label for="FirstInstalment_FormAddLoan" class="col-sm col-form-label text-muted text-sm">First installment</label>
                            <div class="col-sm-7">
                                <div class="input-group date" id="Periode" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input form-control-sm" data-target="#Periode" id="FirstInstalment_FormAddLoan" placeholder="Potongan gaji perjama" />
                                    <div class="input-group-append" data-target="#Periode" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row form-group">
                            <label for="TujuanKasbon_FormAddLoan" class="col-sm col-form-label text-muted text-sm">loan Purpose</label>
                            <div class="col-sm-7">
                                <textarea class="form-control form-control-sm" id="TujuanKasbon_FormAddLoan" placeholder="Tujuan Peminjaman" rows="3"></textarea>
                            </div>
                        </div>


                        <input type="number" id="IdProjectDefault_FormAddLoan" hidden readonly>

                        <button type="reset" id="BtnReset_AddLoan"></button>

                        <div class="row">
                            <div class="col-sm text-left">
                                <div id="Loading_AddLoan">
                                    <b class='small'><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" style="width: 70px; height: 30px;"></b>
                                </div>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="button" id="BtnClose_AddLoan" class="btn btn-secondary btn-xs col-5" data-dismiss="modal">Cancel</button>
                                <button type="button" id="BtnSave_AddLoan" class="btn btn-info btn-xs col-6">Save</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        var rupiah = document.getElementById('JumlahKasbon_FormAddLoan');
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

    <!-- fungsi calculator subtotal -->
    <script>
        function kalkulator() {
            var JumlahKasbonKotor = document.getElementById('JumlahKasbon_FormAddLoan').value;
            var BayarBerapaKaliKotor = document.getElementById('BayarBerapaKali_FormAddLoan').value;

            // Hapus semua karakter selain angka dan koma
            var JumlahKasbonBersih = JumlahKasbonKotor.replace(/[^\d,]/g, '').replace(',', '.');
            var BayarBerapaKaliBersih = BayarBerapaKaliKotor.replace(/[^\d,]/g, '').replace(',', '.');

            var JumlahKasbon = parseFloat(JumlahKasbonBersih);
            var BayarBerapaKali = parseFloat(BayarBerapaKaliBersih);

            // Validasi input
            if (isNaN(JumlahKasbon) || isNaN(BayarBerapaKali) || BayarBerapaKali === 0) {
                document.getElementById('CicilanPerBulan_FormAddLoan').value = '';
                return;
            }

            var CicilanPerBulan = JumlahKasbon / BayarBerapaKali;

            // Format ke format ribuan Indonesia
            var rupiah = CicilanPerBulan.toLocaleString('id-ID', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });

            document.getElementById('CicilanPerBulan_FormAddLoan').value = rupiah;
        }
    </script>

    <!-- DATETIME -->
    <script>
        $(document).ready(function() {
            const Periode = new tempusDominus.TempusDominus(document.getElementById('Periode'), {
                localization: {
                    dateFormats: {
                        L: 'MM-yyyy'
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
                        date: false,
                        clock: false // Nonaktifkan jam
                    }
                }
            });
        });
    </script>


</div>