<?php
$q2 = mysqli_query($koneksi, "SELECT
                                    ms_logistik_setting.NmLogSet,
                                    tr_persediaan_hd.StatusPersHd,
                                    tr_persediaan_hd.KetPersHd,
                                    ms_logistik_setting.KdCoaDetail AS KdCoa_LogSet,
                                    tr_persediaan_hd.PersDateHd,
                                    ms_logistik_setting.IdLogSet,
                                    tr_persediaan_hd.IdPersHd
                                FROM
                                    tr_persediaan_hd
                                    JOIN ms_logistik_setting ON tr_persediaan_hd.IdLogSet = ms_logistik_setting.IdLogSet
                                WHERE
                                    tr_persediaan_hd.IdHd = '$IdHd'
                            ");
$data_q2 = mysqli_fetch_assoc($q2);
$NmLogSet = $data_q2['NmLogSet'];
$KdCoa_LogSet = $data_q2['KdCoa_LogSet'];

$KetPersHd = $data_q2['KetPersHd'];
$PersDateHd  = $data_q2['PersDateHd'];

$IdLogSet = $data_q2['IdLogSet'];
$IdPersHd = $data_q2['IdPersHd'];

$StatusPersHd = $data_q2['StatusPersHd'];
if ($StatusPersHd == 'a') {
    $StatusPersHdKata = 'Open';
} else if ($StatusPersHd == 'b') {
    $StatusPersHdKata = 'Submitted ';
} else if ($StatusPersHd == 'c') {
    $StatusPersHdKata = 'Posted ';
} else if ($StatusPersHd == 'v') {
    $StatusPersHdKata = 'Voided ';
}

echo "<input id='IdLogSet_Form' value='$IdLogSet' hidden readonly>";
echo "<input id='StatusPersHd_Form' value='$StatusPersHd' hidden readonly>";


?>

<div class="row">
    <div class="col">
        <div class="row form-group">
            <div class="col-2">
                <a onclick="location.href='media?page=c225&<?php echo ('detail_1=' . $IdProject . '&detail_2=5'); ?>'" class="btn btn-secondary btn-xs col"><i class="fa-solid fa-backward"></i> Back</a>
            </div>
            <?php
            if ($StatusPersHd == 'a' && in_array('158_y', $ValidasiInput)) {
                echo '
                        <div class="col-2">
                            <input type="submit" name="Save_DelAll" value="Delete All" class="btn btn-danger btn-xs col" onclick="return confirm(`This action will permanently delete all data. Are you sure?\n此操作将永久删除所有数据。您确定吗`);" />
                        </div>

                        <div class="col-2">
                            <input type="submit" name="Save_ClearDetail" value="Clear Detail" class="btn btn-outline-danger btn-xs col" onclick="return confirm(`Are you sure want to clear all detail data ?`);" />
                        </div>
                    
                        <div class="col-2">
                            <input type="submit" name="Save_Submit" value="Submit" class="btn btn-primary btn-xs col" onclick="return confirm(`Are you sure want to submit this transaction ?`);" />
                        </div>
                    ';
            }
            if ($StatusPersHd == 'b') {
                if (in_array('158_y', $ValidasiInput)) {
                    echo '
                            <div class="col-2">
                                <input type="submit" name="Save_UnSubmit" value="Unsubmit" class="btn btn-outline-info btn-xs col" onclick="return confirm(`Are you sure want to unsubmit this transaction ?`);" />
                            </div>
                        ';
                }
                if (in_array('158_y', $ValidasiPost)) {
                    echo '
                            <div class="col-2">
                                <input type="submit" name="Save_Posting" value="Posting" class="btn bg-fuchsia btn-xs col" onclick="return confirm(`Are you sure want to posting this transaction ?`);" />
                            </div>
                        ';
                }
            }
            if ($StatusPersHd == 'c') {
                echo '
                    <div class="col-2">
                        <a href="#?' . ('detail_1=' . $IdHd) . '" class="btn btn-default btn-xs col" target="_new">' . $IdPersHd . '</a>
                    </div>
                ';
            }
            ?>

        </div>
    </div>

    <div class="col-4 ml-auto">
        <?php
        if ($StatusPersHd != 'v') {

            //STATUS ARROW
            $statusSteps = [
                'a' => 1, // INPUT
                'b' => 2, // SUBMIT
                'c' => 3, // POSTED
            ];

            $activeStep = isset($statusSteps[$StatusPersHd]) ? $statusSteps[$StatusPersHd] : 0;

            $labels = ['INPUT', 'SUBMIT', 'POSTED'];

            echo '<div class="row justify-content-end text-right align-items-center">';
            foreach ($labels as $index => $label) {
                $stepNumber = $index + 1;
                $badgeClass = ($stepNumber <= $activeStep) ? 'badge-warning' : 'badge-secondary';

                echo '
                    <div class="col-auto">
                        <span class="badge ' . $badgeClass . ' text-xs col-sm-12">' . $label . '</span>
                    </div>';

                // Tambahkan panah kecuali di akhir
                if ($stepNumber < count($labels)) {
                    echo '<div class="col-sm-1"><i class="fa-solid fa-angles-right"></i></div>';
                }
            }
            echo '</div>';
        } else {
            echo '<div class="row">';
            echo '  <div class="col text-right">';
            echo '    <span class="badge badge-danger text-sm">VOID</span>';
            echo '  </div>';
            echo '</div>';
        }
        ?>
    </div>
</div>

<div class="row">
    <!-- LEFT SIDE -->
    <div class="col-3">
        <!-- header -->
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-3">Status</div>
                            <div class="col-1">:</div>
                            <div class="col"><?php echo $StatusPersHdKata; ?></div>
                        </div>
                        <div class="row">
                            <div class="col-3">Draft ID</div>
                            <div class="col-1">:</div>
                            <div class="col"><?php echo $IdHd; ?></div>
                        </div>
                        <div class="row">
                            <div class="col-3">Acc Date</div>
                            <div class="col-1">:</div>
                            <div class="col"><?php echo datetoindo($PersDateHd); ?></div>
                        </div>
                        <div class="row">
                            <div class="col-3">Transaction</div>
                            <div class="col-1">:</div>
                            <div class="col"><?php echo $NmLogSet; ?></div>
                        </div>
                        <div class="row">
                            <div class="col-3">Description</div>
                            <div class="col-1">:</div>
                            <div class="col"><?php echo $KetPersHd; ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php
        if ($StatusPersHd == 'a') {
        ?>
            <!-- Item search -->
            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-body">

                            <!-- Brand Dropdown -->
                            <div class="row mb-2">
                                <div class="col">
                                    <select id="IdBrand_Form" class="form-control select2" style="width: 100%;">
                                        <option value="" hidden disabled selected>Select Brand</option>
                                        <?php
                                        $q3 = mysqli_query($koneksi, "SELECT IdMsMerek, NmMsMerek FROM ms_inventory_merek WHERE StatusMsMerek = 'y'");
                                        while ($data_q3 = mysqli_fetch_assoc($q3)) {
                                            echo "<option value='{$data_q3['IdMsMerek']}'>{$data_q3['IdMsMerek']} - {$data_q3['NmMsMerek']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Barang Dropdown -->
                            <div class="row mb-2">
                                <div class="col">
                                    <select id="IdBarang_Form" class="form-control select2" style="width: 100%;">
                                        <option value="" hidden selected>Select Item</option>
                                        <!-- Akan diisi lewat AJAX -->
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col">
                                    <select id="MasukKeluar_Form" class="form-control" style="width: 100%;">
                                        <option value="">Position</option>
                                        <option value="M">IN</option>
                                        <option value="K">OUT</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col">
                                    <select id="IdOwner_Form" class="form-control select2" style="width: 100%;">
                                        <option value="" hidden disabled selected>Owner</option>
                                        <?php
                                        $q4 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a'");
                                        while ($data_q4 = mysqli_fetch_assoc($q4)) {
                                            echo "<option value='{$data_q4['IdProject']}'>{$data_q4['IdProject']} - {$data_q4['NmProject']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col">
                                    <textarea class="form-control form-control-sm" id="KetPersDt_Form" placeholder="Desctiption : optional" disabled></textarea>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa-solid fa-q"></i></span>
                                        </div>
                                        <input type="text" id="Qty_Form" class="form-control text-center" placeholder="Qty">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fa-solid fa-rupiah-sign"></i></span>
                                        </div>
                                        <input type="text" id="Hpp_Form" class="form-control text-center" placeholder="Unit Price">
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col">
                                    <button type="button" class="btn btn-danger col" id="BtnReset_FormList">CLEAR</button>
                                </div>
                                <div class="col">
                                    <a class="btn  btn-success col" id="submit">ADD</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div id="Pesan"></div>
                </div>
            </div>
        <?php
        }
        ?>
    </div>

    <!-- RIGHT SIDE -->
    <div class="col">
        <!-- tampil -->
        <div id="list">
            <!--<img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='60px' width='120px' id="loaderIcon-Broker" style="display:none" />-->
            <span id="DataList" class="text-left"></span>
        </div>

        <?php
        if ($StatusPersHd == 'c' or $StatusPersHd == 'v') {
        ?>
            <div class="card">
                <div class="card-body">
                    <?php include 'DetailJurnal.php'; ?>
                </div>
            </div>
        <?php
        }
        ?>

    </div>
</div>


<script>
    //qty dan hpp readonly
    $(document).ready(function() {
        // Awalnya disable input
        $('#Qty_Form, #Hpp_Form').prop('disabled', true);

        function checkFormFields() {
            const brand = $('#IdBrand_Form').val();
            const item = $('#IdBarang_Form').val();
            const posisi = $('#MasukKeluar_Form').val();

            const semuaTerisi = brand && item && posisi;

            $('#Qty_Form, #Hpp_Form').prop('disabled', !semuaTerisi);
            $('#KetPersDt_Form').prop('disabled', !semuaTerisi); // <- aktifkan textarea
        }


        // Jalankan pengecekan setiap kali ada perubahan pada dropdown
        $('#IdBrand_Form, #IdBarang_Form, #MasukKeluar_Form').on('change', function() {
            checkFormFields();
        });
    });

    //cpombobox
    $(document).ready(function() {
        // Inisialisasi Select2
        $('.select2').select2();

        // Disable dropdown MasukKeluar_Form & sembunyikan tombol
        $('#MasukKeluar_Form').prop('disabled', true);
        $('#BtnReset_FormList, #submit').hide();

        function updateFormState() {
            const brand = $('#IdBrand_Form').val();
            const barang = $('#IdBarang_Form').val();
            const masukKeluar = $('#MasukKeluar_Form').val();
            const IdOwner = $('#IdOwner_Form').val();

            // Aktifkan MasukKeluar_Form jika brand dan barang sudah dipilih
            if (brand && barang) {
                $('#MasukKeluar_Form').prop('disabled', false);
            } else {
                $('#MasukKeluar_Form').val('').prop('disabled', true);
            }

            // Tampilkan tombol jika ketiganya terisi
            if (brand && barang && masukKeluar && masukKeluar && IdOwner) {
                $('#BtnReset_FormList, #submit').show();
            } else {
                $('#BtnReset_FormList, #submit').hide();
            }
        }

        // Jalankan saat dropdown berubah
        $('#IdBrand_Form, #IdBarang_Form, #MasukKeluar_Form, #IdOwner_Form').on('change', updateFormState);

        // Reset tombol dan form saat klik CLEAR
        $('#BtnReset_FormList').on('click', function() {
            $('#IdBrand_Form').val('').trigger('change');
            $('#IdBarang_Form').val('').trigger('change');
            $('#MasukKeluar_Form').val('').prop('disabled', true);
            updateFormState();
        });
    });

    //combobox brand --> item
    $(document).ready(function() {
        $('#IdBrand_Form').change(function() {
            var brandId = $(this).val();
            if (brandId) {
                $.ajax({
                    type: 'POST',
                    url: 'Pages/Project/ProjectLogistik/LogistikPerProject/TransaksiPersediaan/DetailPersediaan/get_barang_by_brand.php',
                    data: {
                        IdMsMerek: brandId
                    },
                    success: function(response) {
                        $('#IdBarang_Form').html(response);
                    }
                });
            } else {
                $('#IdBarang_Form').html('<option value="">Pilih Barang</option>');
            }
        });
    });

    //cpombobox
    $('#BtnReset_FormList').on('click', function() {
        $('#IdBrand_Form').val(null).trigger('change');
        $('#IdBarang_Form').html('<option value="" hidden selected>Select Item</option>').val(null).trigger('change');
        $('#MasukKeluar_Form').val(null).trigger('change');

        $('#Qty_Form').val('').prop('disabled', true);
        $('#Hpp_Form').val('').prop('disabled', true);
        $('#KetPersDt_Form').val('').prop('disabled', true);
    });

    //submit
    $('#submit').click(function() {
        var IdBrand_Form = $('#IdBrand_Form').val();
        var IdBarang_Form = $('#IdBarang_Form').val();
        var MasukKeluar_Form = $('#MasukKeluar_Form').val();
        var IdHd_Form = $('#IdHd_Form').val();
        var Qty_Form = ($('#Qty_Form').val()) || 0;
        var Hpp_Form = ($('#Hpp_Form').val()) || 0;
        var IdProject_Form = $('#IdProject_Form').val();

        var IdLogSet_Form = $('#IdLogSet_Form').val();
        var IdOwner = $('#IdOwner_Form').val();



        // Validasi Qty dan HPP
        if (Qty_Form <= 0 || Hpp_Form <= 0) {
            $('#Pesan').html('<div class="callout callout-warning">Qty dan HPP harus diisi dan lebih dari 0!</div>');
            return; // stop
        }

        var KetPersDt_Form = $('#KetPersDt_Form').val();


        $.ajax({
            cache: false,
            type: 'post',
            url: 'Pages/Project/ProjectLogistik/LogistikPerProject/TransaksiPersediaan/DetailPersediaan/Save_DetPers.php',
            data: {
                d_IdBrand: IdBrand_Form,
                d_IdBarang: IdBarang_Form,
                d_MasukKeluar: MasukKeluar_Form,
                d_IdHd: IdHd_Form,
                d_Qty: Qty_Form,
                d_Hpp: Hpp_Form,
                d_IdProject: IdProject_Form,
                d_KetPersDt: KetPersDt_Form,
                d_IdLogSet: IdLogSet_Form,
                d_IdOwner: IdOwner,

            },
            success: function(data) {
                if (data == 'false') {
                    $('#Pesan').html('<div class="callout callout-danger"> Please complete all required fields. <br> 请完整填写所有所需资料 </div>');
                } else if (data == 'SudahAda') {
                    $('#Pesan').html('<div class="callout callout-danger"> This item already exists in the transaction details. <br> 该商品已存在于此交易明细中。</div>');
                } else if (data == 'SaOut') {
                    $('#Pesan').html('<div class="callout callout-danger">Opening balance transactions are only allowed to select inbound stock items. <br>期初余额交易仅允许选择入库库存项目。</div>');
                } else if (data == 'AdaDiStockcard') {
                    $('#Pesan').html('<div class="callout callout-danger">Barang udah ada dalam mutasi stockcard.</div>');
                } else if (data == 'true') {
                    FetchRecord();
                    $('#Pesan').html('');
                    $('#BtnReset_FormList').trigger('click'); // Reset form setelah sukses
                }
            }
        });
    });


    //fetch data
    $(document).ready(function() {
        //menampilkan data saat load
        FetchRecord();
    })

    //fetch menampilkan data detail
    function FetchRecord() {
        var IdHd_Form = $('#IdHd_Form').val();
        var StatusPersHd_Form = $('#StatusPersHd_Form').val();


        $.ajax({
            cache: false,
            type: 'post',
            url: 'Pages/Project/ProjectLogistik/LogistikPerProject/TransaksiPersediaan/DetailPersediaan/GetData.php',
            data: {
                c_IdHd: IdHd_Form,
                c_StatusPersHd: StatusPersHd_Form,
            },

            success: function(data) {
                if (data != '') {
                    $('#DataList').html(data);
                }
            }
        })
    }


    //start numbering
    var qtyInput = document.getElementById('Qty_Form');
    var hppInput = document.getElementById('Hpp_Form');

    // Event untuk Qty_Form
    qtyInput.addEventListener('keyup', function(e) {
        qtyInput.value = formatRupiah(this.value, '');
    });

    // Event untuk Hpp_Form
    hppInput.addEventListener('keyup', function(e) {
        hppInput.value = formatRupiah(this.value, '');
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



    //end numbering
</script>

<style>
    blockquote.quote-info {
        border-left: 3px solid #17a2b8;
        padding-left: 1rem;
        margin: 1rem 0;
    }

    blockquote.quote-danger {
        border-left: 3px solid #17a2b8;
        padding-left: 1rem;
        margin: 1rem 0;
    }
</style>