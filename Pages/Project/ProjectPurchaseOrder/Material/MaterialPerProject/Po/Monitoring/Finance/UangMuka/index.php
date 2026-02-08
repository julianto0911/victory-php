<div class="row">
    <div class="col-sm-3">

    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label class="text-muted">Total Payment</label>
        </div>
    </div>
    <div class="col-sm">
        <div class="form-group">
            <input type="text" class="form-control form-control-sm text-right" id="TotalPembayaran_FormAddPay">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-3">

    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label class="text-muted">Document No</label>
        </div>
    </div>
    <div class="col-sm">
        <div class="form-group">
            <input type="text" class="form-control form-control-sm" id="NoInv_FormAddPay" onkeypress="return event.charCode != 32" style="text-transform:uppercase">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-3">

    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label class="text-muted">Document Date</label>
        </div>
    </div>
    <div class="col-sm">
        <div class="form-group">
            <div class="input-group date" id="InvDate" data-target-input="nearest">
                <input type="text" class="form-control form-control-sm datepicker-input" data-target="#InvDate" id="InvDate_FormAddPay" />
                <div class="input-group-append" data-target="#InvDate" data-toggle="datetimepicker_InvDate">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-3">

    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label class="text-muted">Payment Due Date</label>
        </div>
    </div>
    <div class="col-sm">
        <div class="form-group">
            <div class="input-group date" id="InvDueDate" data-target-input="nearest">
                <input type="text" class="form-control form-control-sm datepicker-input" data-target="#InvDueDate" id="InvDueDate_FormAddPay" />
                <div class="input-group-append" data-target="#InvDueDate" data-toggle="datetimepicker_InvDueDate">
                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-3">

    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label class="text-muted">Payment Schedule</label>
        </div>
    </div>
    <div class="col-sm">
        <div class="input-group date" id="PaySchDate" data-target-input="nearest">
            <input type="text" class="form-control datepicker-input form-control-sm" data-target="#PaySchDate" id="PaySchDate_FormAddPay" placeholder="" />
            <div class="input-group-append" data-target="#PaySchDate" data-toggle="datetimepicker_PaySchDate">
                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-3">

    </div>
    <div class="col-sm-3">
        <div class="form-group">
            <label class="text-muted">Other</label>
        </div>
    </div>
    <div class="col-sm">
        <div class="custom-control custom-checkbox">
            <input class="custom-control-input custom-control-input-success" type="checkbox" id="DpOffset" value="true">
            <label for="DpOffset" class="custom-control-label">This DP will be offset with another payment</label>
        </div>
    </div>
</div>

<!-- DppTagihan_FormAddPay  -->
<script type="text/javascript">
    var rupiah = document.getElementById('TotalPembayaran_FormAddPay');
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

<!-- datepicker -->
<script>
    $(document).ready(function() {
        const datetimepicker_PaySchDate = new tempusDominus.TempusDominus(document.getElementById('PaySchDate'), {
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
    });
</script>