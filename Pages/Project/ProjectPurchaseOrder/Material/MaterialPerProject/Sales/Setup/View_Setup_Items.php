<div class="card card-primary">
    <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
        <h3 class="card-title text-sm mb-0">Items</h3>
        <div class="card-tools ml-auto d-flex align-items-center">
            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                <i class="fas fa-expand fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus fa-xs"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times fa-xs"></i>
            </button>
        </div>
    </div>

    <div class="card-body">

        <!-- FILTER AREA -->
        <?php
        if ($StatusSalesHd == 'a') {
        ?>
            <div class="row p-0">
                <!-- BRAND -->
                <div class="col-2">
                    <select class="form-control form-control-sm select2" style="width: 100%;" id="IdMerek_Filter">
                        <option value="" hidden disabled selected> Select Brand</option>
                        <?php
                        $q221 = mysqli_query($koneksi, "SELECT
                                                            IdMsMerek,
                                                            NmMsMerek
                                                        FROM
                                                            ms_inventory_merek
                                                        WHERE
                                                            StatusMsMerek = 'y'
                                                    ");

                        while ($data_q221 = mysqli_fetch_assoc($q221)) {
                            $IdMsMerek = htmlspecialchars(trim($data_q221['IdMsMerek']));
                            $NmMsMerek = htmlspecialchars(trim($data_q221['NmMsMerek']));

                            $IdMsMerekFormatted = str_pad($IdMsMerek, 4, '0', STR_PAD_LEFT);

                            echo "
                                    <option value='$IdMsMerek'>$IdMsMerekFormatted - $NmMsMerek</option>
                                ";
                        }
                        ?>
                    </select>
                </div>

                <!-- PILIH BARANG -->
                <div class="col-4">
                    <select class="form-control form-control-sm select2" id="IdBarang_Filter" style="width: 100%;">
                        <option value="" hidden disabled selected>Select Item</option>
                    </select>
                </div>

                <div class="col">
                    <input type="text" class="form-control  text-center" id="Qoh_Filter" placeholder="Qoh" readonly>
                </div>

                <div class="col">
                    <input type="text" class="form-control  text-center" id="QtyOrder_Filter" placeholder="Order" readonly>
                </div>


                <div class="col-2">
                    <input type="text" class="form-control  text-center" id="UnitPrice_Filter" placeholder="Price" readonly>
                </div>


                <div class="col-1">
                    <button type="button" class="btn btn-success col-sm" id="submit">ADD</button>
                </div>
            </div>
            <br>
        <?php
        }
        ?>

        <div id="Pesan"></div>

        <!-- tampil -->
        <div id="list" class="text-center">
            <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='60px' width='120px' id="loaderIcon-Broker" style="display:none" />
            <span id="DataList" class="text-left"></span>
        </div>

        <!-- submit detail data -->
        <script type="text/javascript">
            $(document).ready(function() {
                $('#submit').click(function() {
                    var IdBarang = $('#IdBarang_Filter').val();
                    var Qoh = $('#Qoh_Filter').val();
                    var QtyOrder = $('#QtyOrder_Filter').val();
                    var IdDraftHd = $('#IdDraftHd_view').val();
                    var UnitPrice_Filter = $('#UnitPrice_Filter').val();


                    $("#loaderIcon-Broker").show();

                    $.ajax({
                        cache: false,
                        type: 'post',
                        url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/Save_DetailBarang.php',
                        data: {
                            d_IdBarang: IdBarang,
                            d_Qoh: parseAngkaEropa($('#Qoh_Filter').val()), // kirim angka mentah
                            d_QtyOrder: parseAngkaEropa($('#QtyOrder_Filter').val()), // kirim angka mentah
                            d_IdDraftHd: IdDraftHd,
                            d_UnitPrice: parseAngkaEropa($('#UnitPrice_Filter').val()), // kirim angka mentah
                        },

                        success: function(data) {
                            if (data == 'false') {
                                $('#Pesan').html('<div class="callout callout-danger"> Please complete all required fields </div>');
                                $("#ResultId").hide();
                                $("#loaderIcon-Broker").hide();
                            } else if (data == 'QohGakCukup') {
                                $('#Pesan').html('<div class="callout callout-danger"> Requested quantity exceeds available stock </div>');
                                $("#ResultId").hide();
                                $("#loaderIcon-Broker").hide();
                            } else if (data == 'StatusHdBerubah') {
                                $('#Pesan').html('<div class="callout callout-danger"> The Header status has changed </div>');
                                $("#ResultId").hide();
                                $("#loaderIcon-Broker").hide();
                            } else if (data == 'BarangDouble') {
                                $('#Pesan').html('<div class="callout callout-danger"> This item already exists in the current draft </div>');
                                $("#ResultId").hide();
                                $("#loaderIcon-Broker").hide();
                            }
                            /*
                            else if (data == 'true') {
                                FetchRecord();
                                $('#Pesan').html('<div class="callout callout-success"> ' + IdBarang + ' has been added successfully </div>');
                                $("#loaderIcon-Broker").hide();
                            }
                            */
                            else if (data == 'true') {
                                // Refresh tampilan list
                                FetchRecord();

                                // Tampilkan pesan sukses
                                $('#Pesan').html('<div class="callout callout-success"> ' + IdBarang + ' has been added successfully </div>');

                                // === RESET FILTER AREA KE DEFAULT ===
                                $('#IdMerek_Filter').val('').trigger('change'); // reset select2 Brand
                                $('#IdBarang_Filter').val('').trigger('change'); // reset select2 Item

                                // kosongkan field lain
                                $('#Qoh_Filter').val('0,00').attr('placeholder', 'Qoh').prop('readonly', true);
                                $('#QtyOrder_Filter').val('0,00').attr('placeholder', 'Order').prop('readonly', true);
                                $('#UnitPrice_Filter').val('0,00').attr('placeholder', 'Price').prop('readonly', true);

                                // matikan tombol ADD lagi
                                $('#submit').prop('disabled', true);

                                // sembunyikan loader
                                $("#loaderIcon-Broker").hide();
                            }

                        }
                    })

                })
            })
        </script>

        <!-- fetch data -->
        <script type="text/javascript">
            $(document).ready(function() {
                //menampilkan data saat load
                FetchRecord();
            })
        </script>

        <script type="text/javascript">
            //fetch menampilkan data detail
            function FetchRecord() {
                var IdBarang = $('#IdBarang_Filter').val();
                var Qoh = $('#Qoh_Filter').val();
                var QtyOrder = $('#QtyOrder_Filter').val();
                var IdDraftHd = $('#IdDraftHd_view').val();

                $.ajax({
                    cache: false,
                    type: 'post',
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/GetData_DetailBarang.php',
                    data: {
                        c_IdBarang: IdBarang,
                        c_Qoh: Qoh,
                        c_QtyOrder: QtyOrder,
                        c_IdDraftHd: IdDraftHd,
                    },

                    success: function(data) {
                        if (data != '') {
                            $('#DataList').html(data);
                        }
                    }
                })
            }
        </script>

        <!-- Qty format number -->
        <script type="text/javascript">
            var rupiah = document.getElementById('Qoh_Filter');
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
    </div>
</div>

<!-- chain combobox -->
<script type="text/javascript">
    // Fungsi untuk memformat angka ke format 1.250,25
    function formatAngkaEropa(angka) {
        if (!angka || angka === '' || isNaN(parseFloat(angka))) return '0,00';

        var number = parseFloat(angka);
        var parts = number.toFixed(2).split('.');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        return parts.join(',');
    }

    // Fungsi untuk mengembalikan format ke angka biasa (parse)
    function parseAngkaEropa(angkaString) {
        if (!angkaString) return 0;
        // Hapus titik sebagai pemisah ribuan, ganti koma dengan titik sebagai desimal
        var cleaned = angkaString.replace(/\./g, '').replace(',', '.');
        return parseFloat(cleaned) || 0;
    }

    $(document).ready(function() {
        // Disable tombol ADD di awal
        $('#submit').prop('disabled', true);

        // Saat Merek berubah
        $('#IdMerek_Filter').on('change', function() {
            var id_merek = $(this).val();
            $('#IdBarang_Filter').html('<option value="">Loading...</option>');
            $('#Qoh_Filter').val('');
            $('#QtyOrder_Filter').val('').prop('readonly', true);
            $('#UnitPrice_Filter').val('').prop('readonly', true);
            $('#submit').prop('disabled', true); // kunci tombol

            if (id_merek !== '') {
                $.ajax({
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/View_Setup_Items_GetBarang.php',
                    type: 'POST',
                    data: {
                        id_merek: id_merek
                    },
                    success: function(response) {
                        $('#IdBarang_Filter').html(response);
                        $('#IdBarang_Filter').trigger('change');
                    },
                    error: function() {
                        $('#IdBarang_Filter').html('<option value="">Error mengambil data</option>');
                    }
                });
            } else {
                $('#IdBarang_Filter').html('<option value="">-- Pilih Barang --</option>');
            }
        });

        // Saat Barang berubah → ambil QOH
        $('#IdBarang_Filter').on('change', function() {
            var id_barang = $(this).val();
            var id_project = '<?php echo $IdProjectDefault; ?>'; // dari PHP

            $('#Qoh_Filter').val('');
            $('#QtyOrder_Filter').val('').prop('readonly', true);
            $('#UnitPrice_Filter').val('').prop('readonly', true);
            $('#submit').prop('disabled', true); // default: disable tombol

            if (id_barang !== '') {
                $('#Qoh_Filter').val('...');
                $.ajax({
                    url: 'Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Sales/Setup/View_Setup_Items_GetQoh.php',
                    type: 'POST',
                    data: {
                        id_barang: id_barang,
                        id_project: id_project
                    },
                    success: function(response) {
                        var qoh = parseFloat(response) || 0;
                        $('#Qoh_Filter').val(formatAngkaEropa(qoh));

                        if (qoh > 0) {
                            // Aktifkan input QtyOrder & tombol ADD
                            $('#QtyOrder_Filter')
                                .prop('readonly', false)
                                .attr('placeholder', 'Order')
                                .val('0,00');

                            $('#UnitPrice_Filter')
                                .prop('readonly', false)
                                .attr('placeholder', 'Unit Price')
                                .val('0,00');

                            $('#submit').prop('disabled', false); // aktifkan tombol
                        } else {
                            // Jika stok habis
                            $('#QtyOrder_Filter')
                                .val('')
                                .prop('readonly', true)
                                .attr('placeholder', 'Out of stock');

                            $('#UnitPrice_Filter')
                                .val('')
                                .prop('readonly', true)
                                .attr('placeholder', 'Out of stock');

                            $('#submit').prop('disabled', true); // nonaktifkan tombol
                        }
                    },
                    error: function() {
                        $('#Qoh_Filter').val('ERR');
                        $('#QtyOrder_Filter').val('').prop('readonly', true);
                        $('#UnitPrice_Filter').val('').prop('readonly', true);
                        $('#submit').prop('disabled', true);
                    }
                });
            } else {
                $('#Qoh_Filter').val('');
                $('#QtyOrder_Filter').val('').prop('readonly', true);
                $('#UnitPrice_Filter').val('').prop('readonly', true);
                $('#submit').prop('disabled', true);
            }
        });

        // Saat user mengetik, jangan langsung format
        $('#QtyOrder_Filter').on('input', function() {
            // hanya izinkan angka dan koma
            this.value = this.value.replace(/[^0-9,]/g, '');
        });

        // Saat selesai mengetik (blur), baru format
        $('#QtyOrder_Filter').on('blur', function() {
            var parsed = parseAngkaEropa($(this).val());
            var max = parseFloat($('#Qoh_Filter').val().replace(/\./g, '').replace(',', '.')) || 0;

            if (parsed > max) parsed = max;
            if (parsed < 0) parsed = 0;

            $(this).val(formatAngkaEropa(parsed));
        });


        // Event untuk UnitPrice_Filter dengan format
        $('#UnitPrice_Filter').on('input', function() {
            this.value = this.value.replace(/[^0-9,]/g, '');
        });

        $('#UnitPrice_Filter').on('blur', function() {
            var parsed = parseAngkaEropa($(this).val());
            if (parsed < 0) parsed = 0;
            $(this).val(formatAngkaEropa(parsed));
        });

    });
</script>