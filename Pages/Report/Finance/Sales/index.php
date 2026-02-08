<?php
if (!in_array('172_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Report | Sales</title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm">
                        <h5>REPORT
                            <small class="text-muted">Sales</small>
                        </h5>
                    </div>
                    <div class="col-sm">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Report</a></li>
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Finance</a></li>
                            <li class="breadcrumb-item active">Sales</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <!-- Filter Area -->
                <div class="col-md-10 offset-md-1">
                    <div class="row">
                        <div class="col">
                            <label for="IdBarang_Form" class="col text-xs text-muted">Keywords</label>
                            <input type="text" id="Keywords_FormAdd" class="form-control" placeholder="(OPTIONAL) Invoice No" spellcheck="false" name="Keywords_FormAdd" autocomplete="off">
                        </div>

                        <div class="col-2">
                            <label for="TglAwalFilter_FormAdd" class="col text-xs text-muted">Start</label>
                            <div class="input-group date" id="TglAwalFilter" data-target-input="nearest">
                                <input type="text" class="form-control datepicker-input" data-target="#TglAwalFilter" name="TglAwalFilter_FormAdd" placeholder="Start" autocomplete="off" id="TglAwalFilter_FormAdd" />
                                <div class="input-group-append" data-target="#TglAwalFilter" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-2">
                            <label for="TglAkhirFilter_FormAdd" class="col text-xs text-muted">End</label>
                            <div class="input-group date" id="TglAkhirFilter" data-target-input="nearest">
                                <input type="text" class="form-control datepicker-input" data-target="#TglAkhirFilter" name="TglAkhirFilter_FormAdd" placeholder="End" autocomplete="off" id="TglAkhirFilter_FormAdd" />
                                <div class="input-group-append" data-target="#TglAkhirFilter" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-1">
                            <div class="form-group">
                                <label for="TglFilter_Form" class="col text-xs text-muted">&nbsp;</label>
                                <a class="btn form-contro btn-success col-sm" id="submit">SHOW</a>
                            </div>
                        </div>

                        <div class="col-1">
                            <div class="form-group">
                                <label for="TglFilter_Form" class="col text-xs text-muted">&nbsp;</label>
                                <button type="reset" class="btn form-contro btn-danger col-sm" id="BtnReset_FormList" name="BtnReset_Form">CLEAR</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="Pesan"></div>

                <!-- datetime -->
                <script>
                    $(document).ready(function() {
                        const TglAwalFilter = new tempusDominus.TempusDominus(document.getElementById('TglAwalFilter'), {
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

                        const TglAkhirFilter = new tempusDominus.TempusDominus(document.getElementById('TglAkhirFilter'), {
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

                <!-- tampil -->
                <div id="list" class="text-center">
                    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='60px' width='120px' id="loaderIcon-Broker" style="display:none" />
                    <span id="DataList" class="text-left"></span>
                </div>


                <!-- submit detail data -->
                <script type="text/javascript">
                    $(document).ready(function() {
                        $('#submit').click(function() {
                            var Keywords = $('#Keywords_FormAdd').val();
                            var TglAkhir = $('#TglAkhirFilter_FormAdd').val();
                            var TglAwal = $('#TglAwalFilter_FormAdd').val();

                            $("#loaderIcon-Broker").show();

                            $.ajax({
                                cache: false,
                                type: 'post',
                                url: 'Pages/Report/Finance/Sales/SaveData.php',
                                data: {
                                    d_Keywords: Keywords,
                                    d_TglAwal: TglAwal,
                                    d_TglAkhir: TglAkhir,
                                },
                                success: function(data) {
                                    if (data == 'KosongSemua') {
                                        $('#Pesan').html('<div class="callout callout-danger"> Please enter at least keywords or a date. 请至少填写关键字或日期 </div>');
                                        $("#ResultId").hide();
                                        $("#loaderIcon-Broker").hide();
                                    } else if (data == 'TglPincang') {
                                        $('#Pesan').html('<div class="callout callout-danger"> If you enter one of the dates, you must select both a start and end date. 如果您填写了其中一个日期，则必须选择开始日期和结束日期 </div>');
                                        $("#ResultId").hide();
                                        $("#loaderIcon-Broker").hide();
                                    } else if (data == 'TglKebalik') {
                                        $('#Pesan').html('<div class="callout callout-danger"> The start date must be less than or equal to the end date. 开始日期必须小于或等于结束日期 </div>');
                                        $("#ResultId").hide();
                                        $("#loaderIcon-Broker").hide();
                                    } else if (data == 'false') {
                                        $('#Pesan').html('<div class="callout callout-danger"> Semua filter harus diisi! </div>');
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
                        //menampilkan data saat load
                        FetchRecord();
                    })
                </script>

                <script type="text/javascript">
                    //fetch menampilkan data detail
                    function FetchRecord() {
                        var Keywords = $('#Keywords_FormAdd').val();
                        var TglAkhir = $('#TglAkhirFilter_FormAdd').val();
                        var TglAwal = $('#TglAwalFilter_FormAdd').val();

                        $.ajax({
                            cache: false,
                            type: 'post',
                            url: 'Pages/Report/Finance/Sales/GetData.php',
                            data: {
                                c_Keywords: Keywords,
                                c_TglAwal: TglAwal,
                                c_TglAkhir: TglAkhir,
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
                        $('#BtnReset_FormList').click(function(e) {
                            e.preventDefault();

                            // Kosongkan semua input filter
                            $('#Keywords_FormAdd').val('');
                            $('#TglAwalFilter_FormAdd').val('');
                            $('#TglAkhirFilter_FormAdd').val('');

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