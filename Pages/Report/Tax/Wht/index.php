<?php
if (!in_array('176_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Report | WHT</title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm">
                        <h5>REPORT
                            <small class="text-muted">Wht</small>
                        </h5>
                    </div>
                    <div class="col-sm">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none;'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none;'>Report</a></li>
                            <li class="breadcrumb-item active">Wht</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>


        <section class="content">
            <div class="container-fluid">

                <!-- Filter Area -->
                <div class="col-md-8 offset-md-2">
                    <div class="row">
                        <div class="col">
                            <label for="IdTaxFilter_Form" class="col text-xs text-muted">Select tax type</label>
                            <select class="form-control select2" style="width: 100%;" id="IdTaxFilter_Form">
                                <option value="%" selected> All PPh</option>
                                <?php
                                $q1 = mysqli_query($koneksi, "SELECT
                                                                    ms_tax.IdTax,
                                                                    ms_tax.KetTax
                                                                FROM
                                                                    ms_tax
                                                                WHERE
                                                                    ms_tax.StatusTax = 'y' AND
                                                                    ms_tax.NmTax = 'PPH' AND
                                                                    ms_tax.IdTax != '101'
                                                                ORDER BY
                                                                    ms_tax.KetTax
                                                            ");
                                while ($data_q1 = mysqli_fetch_assoc($q1)) {
                                    $IdTax = $data_q1['IdTax'];
                                    $KetTax = $data_q1['KetTax'];

                                    echo "<option value='$IdTax'>$KetTax</option>";
                                }

                                ?>
                            </select>
                        </div>

                        <div class="col">
                            <label for="PeriodeFilter_FormAdd" class="col text-xs text-muted">Periode</label>
                            <div class="input-group date" id="PeriodeFilter" data-target-input="nearest">
                                <!-- tampilan ke user -->
                                <input type="text"
                                    class="form-control"
                                    data-target="#PeriodeFilter"
                                    placeholder="MM-YYYY"
                                    autocomplete="off"
                                    id="PeriodeFilter_FormAdd"
                                    readonly>

                                <div class="input-group-append"
                                    data-target="#PeriodeFilter"
                                    data-toggle="datetimepicker">
                                    <div class="input-group-text">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- nilai untuk PHP -->
                            <input type="hidden" id="PeriodeFilter_Value">
                        </div>

                        <div class="col-1">
                            <div class="form-group">
                                <label for="IdTaxFilter_Form" class="col text-xs text-muted">&nbsp;</label>
                                <a class="btn form-contro btn-success col-sm" id="submit">SHOW</a>
                            </div>
                        </div>

                        <div class="col-1">
                            <div class="form-group">
                                <label for="IdTaxFilter_Form" class="col text-xs text-muted">&nbsp;</label>
                                <button type="button"
                                    class="btn form-contro btn-danger col-sm"
                                    id="BtnReset_Form"
                                    name="BtnReset_Form">
                                    CLEAR
                                </button>

                            </div>
                        </div>
                    </div>
                </div>

                <div id="Pesan"></div>

                <!-- datetime -->
                <script>
                    $(document).ready(function() {

                        const picker = new tempusDominus.TempusDominus(
                            document.getElementById('PeriodeFilter'), {
                                localization: {
                                    format: 'MM-yyyy' // tampilan user
                                },
                                display: {
                                    viewMode: 'months', // langsung ke bulan
                                    components: {
                                        decades: false,
                                        year: true,
                                        month: true,
                                        date: false,
                                        clock: false
                                    },
                                    buttons: {
                                        today: false
                                    }
                                }
                            }
                        );

                        /* === Saat bulan dipilih === */
                        document
                            .getElementById('PeriodeFilter')
                            .addEventListener('change.td', function(e) {

                                if (!e.detail.date) return;

                                const d = e.detail.date;

                                const year = d.year;
                                const month = String(d.month + 1).padStart(2, '0');

                                // kirim ke PHP → 2025-11
                                document.getElementById('PeriodeFilter_Value').value =
                                    `${year}-${month}`;
                            });

                    });
                </script>

                <!-- tampil -->
                <div id="list" class="text-center">
                    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='60px' width='120px' id="loaderIcon-Broker" style="display:none" />
                    <span id="DataList" class="text-left"></span>
                </div>

                <!-- submit detail data -->
                <script type="text/javascript">
                    $(document).ready(function() {
                        $('#submit').click(function() {
                            var IdTaxFilter = $('#IdTaxFilter_Form').val();
                            var PeriodeFilter = $('#PeriodeFilter_Value').val();

                            $("#loaderIcon-Broker").show();

                            $.ajax({
                                cache: false,
                                type: 'post',
                                url: 'Pages/Report/Tax/Wht/Save_Tax.php',
                                data: {
                                    d_IdTaxFilter: IdTaxFilter,
                                    d_PeriodeFilter: PeriodeFilter,
                                },
                                success: function(data) {
                                    if (data == 'Kosong') {
                                        $('#Pesan').html('<div class="callout callout-danger"> Please complete all required fields </div>');
                                        $("#ResultId").hide();
                                        $("#loaderIcon-Broker").hide();
                                    } else if (data == 'true') {
                                        FetchRecord();
                                        $('#Pesan').html('');
                                    }
                                }
                            })
                        })
                    })
                </script>

                <!-- fetch data -->
                <script type="text/javascript">
                    $(document).ready(function() {
                        FetchRecord();
                    })
                </script>

                <!-- get data -->
                <script type="text/javascript">
                    function FetchRecord() {
                        var IdTaxFilter = $('#IdTaxFilter_Form').val();
                        var PeriodeFilter = $('#PeriodeFilter_Value').val();

                        $.ajax({
                            cache: false,
                            type: 'post',
                            url: 'Pages/Report/Tax/Wht/GetData.php',
                            data: {
                                c_IdTaxFilter: IdTaxFilter,
                                c_PeriodeFilter: PeriodeFilter,
                            },

                            success: function(data) {
                                if (data != '') {
                                    $('#DataList').html(data);
                                }
                            }
                        })
                    }
                </script>

                <!-- clear -->
                <script type="text/javascript">
                    $(document).ready(function() {
                        $('#BtnReset_Form').click(function(e) {
                            e.preventDefault();

                            // Kosongkan semua input filter
                            $('#IdTaxFilter_Form').val('%').trigger('change');
                            $('#PeriodeFilter_FormAdd').val('');
                            $('#PeriodeFilter_Value').val('');

                            // Kosongkan pesan & hasil
                            $('#Pesan').html('');
                            $('#DataList').html('');

                            // Sembunyikan loader jika masih tampil
                            $("#loaderIcon-Broker").hide();
                        });
                    });
                </script>

            </div>
        </section>
    </body>

    </html>
<?php
}
?>