<div class="form-group row">
    <label for="TotalTagihan_FormAddPay" class="col-sm col-form-label text-muted">Total Pembayaran</label>
    <div class="col-sm-9">
        <input type="text" class="form-control form-control-sm" id="TotalTagihan_FormAddPay" placeholder="Total Pembayaran">
    </div>
</div>
<div class="form-group row">
    <label for="InvNo_FormPay" class="col-sm-3 col-form-label text-muted">References</label>
    <div class="col-sm">
        <label for="InvNo_FormPay" class="col-sm col-form-label text-muted text-xs">Doc No</label>
        <input type="text" class="form-control form-control-sm" id="InvNo_FormPay" placeholder="Pro/Inv No" onkeypress="return event.charCode != 32" style="text-transform:uppercase">
    </div>
    <div class="col-sm">
        <label for="InvDate_FormPay" class="col-sm col-form-label text-muted text-xs">Doc Date</label>
        <div class="input-group date" id="InvDate" data-target-input="nearest">
            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#InvDate" id="InvDate_FormPay" placeholder="Tanggal Invoice" />
            <div class="input-group-append" data-target="#InvDate" data-toggle="datetimepicker">
                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
            </div>
        </div>
    </div>
</div>


<div class="form-group row">
    <label class="col-sm-3 col-form-label text-muted"></label>
    <div class="col-sm">
        <label for="InvDueDate_FormPay" class="col-sm col-form-label text-muted text-xs">Invoice Duedate</label>
        <div class="input-group date" id="InvDueDate" data-target-input="nearest">
            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#InvDueDate" id="InvDueDate_FormPay" placeholder="Tanggal Jatuh Tempo Inv" />
            <div class="input-group-append" data-target="#InvDueDate" data-toggle="datetimepicker">
                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm">
        <label for="DatePaySchedule_FormPay" class="col-sm col-form-label text-muted text-xs">Payment Schedule</label>
        <div class="input-group date" id="DatePaySchedule" data-target-input="nearest">
            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#DatePaySchedule" id="DatePaySchedule_FormPay" placeholder="Tanggal rencana bayar" />
            <div class="input-group-append" data-target="#DatePaySchedule" data-toggle="datetimepicker">
                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
            </div>
        </div>
    </div>
</div>

<input type='number' id='Dpp_FormAddPay' value='0' readonly hidden>
<input type='number' id='Ppn_FormAddPay' value='0' readonly hidden>
<input type='number' id='Fix_FormAddPay' value='0' readonly hidden>
<input type='number' id='Pph_FormAddPay' value='0' readonly hidden>



<!-- format rupiah -->
<script type="text/javascript">
    var rupiah = document.getElementById('TotalTagihan_FormAddPay');
    rupiah.addEventListener('keyup', function(e) {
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

<!-- datepicker -->
<script>
    $(document).ready(function() {
        const datetimepicker_PaySchDate = new tempusDominus.TempusDominus(document.getElementById('DatePaySchedule'), {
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

        const datetimepicker_InvDueDate = new tempusDominus.TempusDominus(document.getElementById('InvDueDate'), {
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

        const datetimepicker_InvDate = new tempusDominus.TempusDominus(document.getElementById('InvDate'), {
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

        const datetimepicker_TglFp = new tempusDominus.TempusDominus(document.getElementById('TglFp'), {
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