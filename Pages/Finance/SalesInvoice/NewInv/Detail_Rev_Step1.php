<?php
session_start();
?>
<div id="IdDiv1">
    <?php

    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];
    $IdProjectAccess = $_SESSION['IdProjectAccess'];

    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    include('../../../../Connection/DbaConnection.php');
    include('../../../../Library/inc.session.php');
    include('../../../../Function/DateToIndo.php');
    include('../../../../Function/TglMysql_Vuk.php');
    include('../../../../Function/Enkripsi/function.php');
    include('../../../../Function/DatePendek.php');
    include('../../../../Function/CompressImage.php');

    date_default_timezone_set('Asia/Jakarta');
    

    //default
    $IdInvHd = mysqli_real_escape_string($koneksi, trim($_POST['IdInvHd_FormAddRev']));
    $AsalTransaksi = mysqli_real_escape_string($koneksi, trim($_POST['AsalTransaksi_FormAddRev']));

    //cpntent
    $NilaiValidasiStep1 = mysqli_real_escape_string($koneksi, trim($_POST['NilaiValidasiStep1']));

    if ($NilaiValidasiStep1 == 1) {
        //cek ppn terpakai
        $q000 = mysqli_query($koneksi, "SELECT
                                            ms_tax.IdTax AS IdTaxCek
                                        FROM
                                            ms_tax
                                        WHERE
                                            ms_tax.NmTax = 'PPN' AND
                                            ms_tax.NilaiTax > 0
                                        ");
        $IdTaxCek = [];
        while ($data_q000 = mysqli_fetch_assoc($q000)) {
            $IdTaxCek[] = $data_q000['IdTaxCek'];
        }

        $IdTaxCekString = "'" . implode("','", $IdTaxCek) . "'";

        $q001 = mysqli_query($koneksi, "SELECT
                                            tr_tax_hd.IdTaxHd AS IdTaxHdCek
                                        FROM
                                            tr_tax_hd
                                        WHERE
                                            KeluarMasuk = 'o' AND
                                            NoDoc = '$IdInvHd' AND
                                            NoReferensi = '$IdInvHd' AND
                                            IdTax in ($IdTaxCekString) AND
                                            StatusTaxHd = 'c'
                                        ");
        $ada_q001 = mysqli_num_rows($q001);

        if ($ada_q001 > 0) {
            echo 'Faktur pajak sudah dipakai atau sudah masuk dalam daftar transaksi vat';
            echo '<input type="text" id="PpnTerpakai_Form" value="Y" hidden>';
        } else {
            echo 'Faktur pajak belum dipakai';
            echo '<input type="text" id="PpnTerpakai_Form" value="N" hidden>';
        }


        //cek revisi ke 
        $q00 = mysqli_query($koneksi, "SELECT
                                            RevKe AS RevKeCek
                                        FROM
                                            tr_inv_hd_rev
                                        WHERE
                                            IdInvHd = '$IdInvHd'
                                        ORDER BY
                                            RevKe desc
                                        LIMIT 1
                                    ");
        $data_q1 = mysqli_fetch_assoc($q00);
        $RevKeCek = $data_q1['RevKeCek'];
        $RevKePakai = $RevKeCek + 1;

        echo '<input type="text" id="RevKePakai_FormAddRev" readonly value="' . $RevKePakai . '" hidden>';

        //helper

        function getCoaOptions($koneksi)
        {
            $q = mysqli_query($koneksi, "SELECT KdCoaDetail, NmCoaDetail FROM mscoa4_detail WHERE StatusCoaDetail = 'y'");
            $html = "<option value=''></option>";
            while ($d = mysqli_fetch_assoc($q)) {
                $html .= "<option value='{$d['KdCoaDetail']}'>{$d['KdCoaDetail']} - {$d['NmCoaDetail']}</option>";
            }
            return $html;
        }

        function getUomOptions($koneksi)
        {
            $q = mysqli_query($koneksi, "SELECT IdMsItemSat, NmMsItemSat FROM ms_item_satuan WHERE StatusIdMsItemSat = 'y'");
            $html = "<option value=''></option>";
            while ($d = mysqli_fetch_assoc($q)) {
                $html .= "<option value='{$d['IdMsItemSat']}'>{$d['NmMsItemSat']}</option>";
            }
            return $html;
        }

        //ambil data dari tr_inv_dt
        $q10 = mysqli_query($koneksi, "SELECT
                                            tr_inv_dt.KdCoaInvDt,
                                            tr_inv_dt.NmInvDt,
                                            tr_inv_dt.IdMsItemSat,
                                            tr_inv_dt.QtyInvDt,
                                            tr_inv_dt.UnitPriceInvDt,
                                            tr_inv_dt.SubtotalInvDt,
                                            tr_inv_dt.NoKontrak,
                                            tr_inv_dt.IdInvDt
                                        FROM
                                            tr_inv_dt
                                        WHERE
                                            tr_inv_dt.IdInvHd = '$IdInvHd'
                                        ");

        echo '<div id="coaContainer">';

    ?>

        <div id='wasaStep1'>
            <div class="row form-group">
                <div class="col-sm text-right">
                    <button type="button" class="btn btn-xs btn-success col-sm-1 btnAddRowc" id="btnAddRow">Add</button>
                </div>
            </div>

            <table class="table table-sm table-hover" style="width: 100%;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Account</th>
                        <th>Desc</th>
                        <th>Contract</th>
                        <th>Uom</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Line Amount</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="coaTableBody">
                    <?php
                    $total_subtotal = 0;
                    $no = 1;
                    while ($data_q10 = mysqli_fetch_assoc($q10)) {
                        $KdCoaInvDt = $data_q10['KdCoaInvDt'];
                        $NmInvDt = $data_q10['NmInvDt'];
                        $IdMsItemSat = $data_q10['IdMsItemSat'];
                        $QtyInvDt = $data_q10['QtyInvDt'];
                        $UnitPriceInvDt = $data_q10['UnitPriceInvDt'];
                        $SubtotalInvDt = $data_q10['SubtotalInvDt'];
                        $NoKontrak = $data_q10['NoKontrak'];
                        $IdInvDt  = $data_q10['IdInvDt'];

                        $total_subtotal += (float)$SubtotalInvDt;

                    ?>
                        <tr>
                            <td>
                                <span class="row-number"><?php echo $no; ?></span>
                                <input type='text' name='IdInvDt[]' id='IdInvDt-<?php echo $no; ?>' value="<?php echo $IdInvDt; ?>" spellcheck="false" hidden>
                            </td>
                            <td>
                                <select class="form-control form-control-sm select2" style="width: 100%;" name='KdCoaInvDt[]' id='KdCoaInvDt-<?php echo $no; ?>'>
                                    <?php
                                    $q20 = mysqli_query($koneksi, "SELECT
                                                                    mscoa4_detail.KdCoaDetail AS KdCoaDetailNew,
                                                                    mscoa4_detail.NmCoaDetail AS NmCoaDetailNew
                                                                FROM
                                                                    mscoa4_detail
                                                                WHERE
                                                                    mscoa4_detail.StatusCoaDetail = 'y'
                                                            ");
                                    while ($data_q20 = mysqli_fetch_assoc($q20)) {
                                        $KdCoaDetailNew = $data_q20['KdCoaDetailNew'];
                                        $NmCoaDetailNew  = $data_q20['NmCoaDetailNew'];



                                        if ($KdCoaDetailNew == $KdCoaInvDt) {
                                            echo "<option value='$KdCoaDetailNew' selected>$KdCoaDetailNew - $NmCoaDetailNew</option>";
                                        } else {
                                            echo "<option value='$KdCoaDetailNew'>$KdCoaDetailNew - $NmCoaDetailNew</option>";
                                        }
                                    }

                                    ?>
                                </select>

                            </td>
                            <td><input type='text' class='form-control form-control-sm' name='NmInvDt[]' id='NmInvDt-<?php echo $no; ?>' value="<?php echo $NmInvDt; ?>" spellcheck="false" placeholder="NmInvDt-<?php echo $no; ?>"></td>
                            <td><input type='text' class='form-control form-control-sm' name='NoKontrak[]' id='NoKontrak-<?php echo $no; ?>' value="<?php echo $NoKontrak; ?>" spellcheck="false"></td>
                            <td>
                                <select class="form-control form-control-sm select2" style="width: 100%;" name='IdMsItemSat[]' id='IdMsItemSat-<?php echo $no; ?>'>
                                    <?php
                                    $q30 = mysqli_query($koneksi, "SELECT
                                                                    ms_item_satuan.IdMsItemSat  AS IdMsItemSatNew,
                                                                    ms_item_satuan.NmMsItemSat AS NmMsItemSatNew
                                                                FROM
                                                                    ms_item_satuan
                                                                WHERE
                                                                    ms_item_satuan.StatusIdMsItemSat = 'y'
                                                            ");
                                    while ($data_q30 = mysqli_fetch_assoc($q30)) {
                                        $IdMsItemSatNew = $data_q30['IdMsItemSatNew'];
                                        $NmMsItemSatNew  = $data_q30['NmMsItemSatNew'];



                                        if ($IdMsItemSatNew == $IdMsItemSat) {
                                            echo "<option value='$IdMsItemSatNew' selected>$NmMsItemSatNew</option>";
                                        } else {
                                            echo "<option value='$IdMsItemSatNew'>$NmMsItemSatNew</option>";
                                        }
                                    }

                                    ?>
                                </select>
                            </td>
                            <td><input type='text' class='form-control form-control-sm text-right' name='QtyInvDt[]' id='QtyInvDt-<?php echo $no; ?>' value="<?php echo $QtyInvDt; ?>" spellcheck="false"></td>
                            <td><input type='text' class='form-control form-control-sm text-right' name='UnitPriceInvDt[]' id='UnitPriceInvDt-<?php echo $no; ?>' value="<?php echo number_format($UnitPriceInvDt, 0, ',', '.'); ?>" spellcheck="false"></td>
                            <td><input type='text' class='form-control form-control-sm text-right' name='SubtotalInvDt[]' id='SubtotalInvDt-<?php echo $no; ?>' value="<?php echo number_format($SubtotalInvDt, 0, ',', '.'); ?>" spellcheck="false"></td>
                            <td class="text-center"><button type='button' class='btn btn-xs btn-danger btnRemoveRow'>Del</button></td>
                        </tr>

                    <?php
                        $no++;
                    }
                    ?>
                </tbody>
            </table>

            <div class="text-right mt-2">
                <strong>Total Subtotal: Rp <span id="totalSubtotalLabel">0</span></strong>
                <input type="text" id="totalSubtotalInput" class="form-control form-control-sm" hidden>
            </div>

            <script>
                $(document).ready(function() {
                    let rowCount = $('#coaTableBody tr').length;

                    // Inisialisasi awal Select2
                    $('.select2').each(function() {
                        $(this).select2({
                            dropdownParent: $('#Form_AddRev'),
                            width: '100%' // agar width tetap penuh
                        });
                    });


                    // Fungsi tambah baris
                    $('#btnAddRow').click(function() {
                        rowCount++;

                        const newRow = `
                                    <tr>
                                        <td>
                                            ${rowCount}
                                            <input type='text' name='IdInvDt[]' id="IdInvDt-${rowCount}" value="0" hidden>
                                        </td>
                                        <td>
                                            <select class="form-control form-control-sm select2-coa" name="KdCoaInvDt[]" id="KdCoaInvDt-${rowCount}">
                                                <?= getCoaOptions($koneksi); ?>
                                            </select>
                                        </td>
                                        <td><input type="text" class="form-control form-control-sm" name="NmInvDt[]" id="NmInvDt-${rowCount}" placeholder="NmInvDt-${rowCount}"></td>
                                        <td><input type="text" class="form-control form-control-sm" name="NoKontrak[]" id="NoKontrak-${rowCount}"></td>
                                        <td>
                                            <select class="form-control form-control-sm select2-uom" name="IdMsItemSat[]" id="IdMsItemSat-${rowCount}">
                                                <?= getUomOptions($koneksi); ?>
                                            </select>
                                        </td>
                                        <td><input type="text" class="form-control form-control-sm text-right qty" name="QtyInvDt[]" id="QtyInvDt-${rowCount}"></td>
                                        <td><input type="text" class="form-control form-control-sm text-right price" name="UnitPriceInvDt[]" id="UnitPriceInvDt-${rowCount}"></td>
                                        <td><input type="text" class="form-control form-control-sm text-right subtotal" name="SubtotalInvDt[]" id="SubtotalInvDt-${rowCount}"></td>
                                        <td><button type="button" class="btn btn-xs btn-danger btnRemoveRow">Del</button></td>
                                    </tr>
                                `;

                        $('#coaTableBody').append(newRow);

                        // Inisialisasi select2 untuk elemen baru
                        $(`#KdCoaInvDt-${rowCount}, #IdMsItemSat-${rowCount}`).select2({
                            dropdownParent: $('#Form_AddRev'),
                            width: '100%'
                        });
                    });

                    // Fungsi hapus baris
                    $('#coaTableBody').on('click', '.btnRemoveRow', function() {
                        $(this).closest('tr').remove();

                        // Perbarui penomoran
                        $('#coaTableBody tr').each(function(index) {
                            $(this).find('span.row-number').text(index + 1);
                        });


                        rowCount = $('#coaTableBody tr').length;
                    });
                });
            </script>

            <script>
                function cleanNumber(val) {
                    return parseFloat(val.replace(/\./g, '').replace(',', '.')) || 0;
                }


                function hitungTotalSubtotal() {
                    let total = 0;
                    $('input[name="SubtotalInvDt[]"]').each(function() {
                        let val = cleanNumber($(this).val());
                        total += val;
                    });

                    // Ganti label tampilan (span)
                    $('#totalSubtotalLabel').text(
                        total.toLocaleString('id-ID', {
                            minimumFractionDigits: 0,
                            maximumFractionDigits: 0
                        })
                    );

                    // Ganti input field jika mau input manual (opsional)
                    $('#totalSubtotalInput').val(
                        total.toLocaleString('id-ID', {
                            minimumFractionDigits: 0,
                            maximumFractionDigits: 0
                        })
                    );

                }

                $(document).ready(function() {
                    // Hitung saat load
                    hitungTotalSubtotal();

                    // Hitung ulang saat ada perubahan nilai
                    $('#coaTableBody').on('input', 'input[name="SubtotalInvDt[]"]', function() {
                        hitungTotalSubtotal();
                    });

                    // Juga panggil ulang setelah tambah/hapus baris
                    $('#btnAddRow').click(function() {
                        setTimeout(hitungTotalSubtotal, 100);
                    });

                    $('#coaTableBody').on('click', '.btnRemoveRow', function() {
                        setTimeout(hitungTotalSubtotal, 100);
                    });
                });


                $(document).on('keyup', 'input[name="QtyInvDt[]"], input[name="UnitPriceInvDt[]"]', function() {
                    let tr = $(this).closest('tr');
                    let qty = cleanNumber(tr.find('input[name="QtyInvDt[]"]').val());
                    let price = cleanNumber(tr.find('input[name="UnitPriceInvDt[]"]').val());
                    let subtotal = qty * price;
                    tr.find('input[name="SubtotalInvDt[]"]').val(formatRupiah(subtotal.toString(), ''));

                    // Tambahkan ini:
                    hitungTotalSubtotal();
                });
            </script>

            <script>
                /*
                its not allow minus
                function formatRupiah(angka, prefix) {
                    var number_string = angka.replace(/[^,\d]/g, '').toString(),
                        split = number_string.split(','),
                        sisa = split[0].length % 3,
                        rupiah = split[0].substr(0, sisa),
                        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                    if (ribuan) {
                        separator = sisa ? '.' : '';
                        rupiah += separator + ribuan.join('.');
                    }

                    rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
                    return prefix !== undefined ? (rupiah ? prefix + rupiah : '') : rupiah;
                }
                */
                
                function formatRupiah(angka, prefix) {
                    // izinkan tanda minus
                    var isNegative = angka.toString().startsWith('-');
                    var number_string = angka.replace(/[^,\d]/g, '').toString(),
                        split = number_string.split(','),
                        sisa = split[0].length % 3,
                        rupiah = split[0].substr(0, sisa),
                        ribuan = split[0].substr(sisa).match(/\d{3}/gi);
                
                    if (ribuan) {
                        separator = sisa ? '.' : '';
                        rupiah += separator + ribuan.join('.');
                    }
                
                    rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
                    rupiah = (isNegative ? '-' : '') + rupiah; // tambahkan kembali tanda minus
                    return prefix !== undefined ? (rupiah ? prefix + rupiah : '') : rupiah;
                }


                $(document).ready(function() {
                    // Format saat ketik Unit Price atau Subtotal
                    $('#coaTableBody').on('keyup', 'input[name="UnitPriceInvDt[]"], input[name="SubtotalInvDt[]"]', function() {
                        this.value = formatRupiah(this.value, '');
                    });
                });

                /*
                its not allow minus
                function cleanNumber(val) {
                    return parseFloat(val.replace(/\./g, '').replace(',', '.')) || 0;
                }
                */
                function cleanNumber(val) {
                    val = val.replace(/[^\d,\-]/g, ''); // izinkan minus
                    return parseFloat(val.replace(/\./g, '').replace(',', '.')) || 0;
                }


                $(document).on('keyup', 'input[name="QtyInvDt[]"], input[name="UnitPriceInvDt[]"]', function() {
                    let tr = $(this).closest('tr');
                    let qty = cleanNumber(tr.find('input[name="QtyInvDt[]"]').val());
                    let price = cleanNumber(tr.find('input[name="UnitPriceInvDt[]"]').val());
                    let subtotal = qty * price;
                    tr.find('input[name="SubtotalInvDt[]"]').val(formatRupiah(subtotal.toString(), ''));
                });
            </script>
        </div>

        <!-- STEP 2 -->
        <div class="form-group row">
            <div class="col-sm">
                <div class="form-group">
                    <div class="custom-control custom-switch custom-switch-off-danger custom-switch-on-success">
                        <input type="checkbox" class="custom-control-input" id="ValidasiStep2">
                        <label class="custom-control-label" for="ValidasiStep2">Step 2</label>
                    </div>
                </div>
            </div>
        </div>

        <span id="DetailStep2"></span>
        <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='30px' width='60px' id="loaderIcon-DetailStep2" style="display:none" />


        <!-- switch Mode -->
        <script type="text/javascript">
            $(document).ready(function() {
                $("#ValidasiStep2").on('change', function() {
                    if ($(this).is(':checked')) {
                        var NilaiValidasiStep2 = 1;
                        var totalSubtotalInput = $('#totalSubtotalInput').val();
                        var RevKePakai_FormAddRev = $('#RevKePakai_FormAddRev').val();

                        //disable
                        $('#wasaStep1 input').prop("readonly", "readonly");
                        $('#wasaStep1 select').on('select2:opening select2:unselecting', function(e) {
                            e.preventDefault();
                        });
                        $('.btnRemoveRow').prop('disabled', true);
                        $('.btnAddRowc').prop('disabled', true);


                    } else {
                        var NilaiValidasiStep2 = 0;
                        $('#wasaStep1 input').prop("readonly", "");
                        $('#wasaStep1 select').off('select2:opening select2:unselecting');
                    }

                    $("#loaderIcon-DetailStep2").show();

                    $.ajax({
                        cache: false,
                        type: 'POST',
                        url: 'Pages/Finance/SalesInvoice/NewInv/Detail_Rev_Step2.php',
                        data: 'NilaiValidasiStep2=' + NilaiValidasiStep2 + '&totalSubtotalInput=' + totalSubtotalInput + '&RevKePakai_FormAddRev=' + RevKePakai_FormAddRev,
                        success: function(data) {

                            $("#DetailStep2").html(data);
                            $("#loaderIcon-DetailStep2").hide();
                        }
                    });
                });
            });
        </script>



    <?php
    }
    ?>