<?php
if (!in_array('173_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $TabSet = 21; //direct po
?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Report | Purchase</title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    </head>

    <body>

        <section class="content">
            <div class="container-fluid">
                <!-- Filter Area -->
                <div class="col-md-10 offset-md-1">
                    <div class="row">
                        <div class="col">
                            <label for="Keywords_FormAdd<?php echo $TabSet; ?>" class="col text-xs text-muted">Keywords</label>
                            <input type="text" id="Keywords_FormAdd<?php echo $TabSet; ?>" class="form-control" placeholder="(OPTIONAL) Invoice/PO No" spellcheck="false" name="Keywords_FormAdd<?php echo $TabSet; ?>" autocomplete="off">
                        </div>

                        <div class="col-2">
                            <label for="TglAwalFilter_FormAdd<?php echo $TabSet; ?>" class="col text-xs text-muted">Start</label>
                            <div class="input-group date" id="TglAwalFilter<?php echo $TabSet; ?>" data-target-input="nearest">
                                <input type="text" class="form-control datepicker-input" data-target="#TglAwalFilter<?php echo $TabSet; ?>" name="TglAwalFilter_FormAdd<?php echo $TabSet; ?>" placeholder="Start" autocomplete="off" id="TglAwalFilter_FormAdd<?php echo $TabSet; ?>" />
                                <div class="input-group-append" data-target="#TglAwalFilter<?php echo $TabSet; ?>" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-2">
                            <label for="TglAkhirFilter_FormAdd<?php echo $TabSet; ?>" class="col text-xs text-muted">End</label>
                            <div class="input-group date" id="TglAkhirFilter<?php echo $TabSet; ?>" data-target-input="nearest">
                                <input type="text" class="form-control datepicker-input" data-target="#TglAkhirFilter<?php echo $TabSet; ?>" name="TglAkhirFilter_FormAdd<?php echo $TabSet; ?>" placeholder="End" autocomplete="off" id="TglAkhirFilter_FormAdd<?php echo $TabSet; ?>" />
                                <div class="input-group-append" data-target="#TglAkhirFilter<?php echo $TabSet; ?>" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-1">
                            <div class="form-group">
                                <label for="TglFilter_Form" class="col text-xs text-muted">&nbsp;</label>
                                <a class="btn form-contro btn-success col-sm" id="submit<?php echo $TabSet; ?>">SHOW</a>
                            </div>
                        </div>

                        <div class="col-1">
                            <div class="form-group">
                                <label for="TglFilter_Form" class="col text-xs text-muted">&nbsp;</label>
                                <button type="reset" class="btn form-contro btn-danger col-sm" id="BtnReset_FormList<?php echo $TabSet; ?>" name="BtnReset_Form">CLEAR</button>
                            </div>
                        </div>

                        <input id="TabSet_FormList<?php echo $TabSet; ?>" value="<?php echo $TabSet; ?>" hidden>
                    </div>
                </div>

                <div id="Pesan<?php echo $TabSet; ?>"></div>

                <!-- datetime -->
                <script>
                    $(document).ready(function() {
                        const TglAwalFilter<?php echo $TabSet; ?> = new tempusDominus.TempusDominus(document.getElementById('TglAwalFilter<?php echo $TabSet; ?>'), {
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

                        const TglAkhirFilter<?php echo $TabSet; ?> = new tempusDominus.TempusDominus(document.getElementById('TglAkhirFilter<?php echo $TabSet; ?>'), {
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
                    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='60px' width='120px' id="loaderIcon-Broker<?php echo $TabSet; ?>" style="display:none" />
                    <span id="DataList<?php echo $TabSet; ?>" class="text-left"></span>
                </div>


                <!-- submit detail data -->
                <script type="text/javascript">
                    $(document).ready(function() {
                        $('#submit<?php echo $TabSet; ?>').click(function() {
                            var Keywords = $('#Keywords_FormAdd<?php echo $TabSet; ?>').val();
                            var TglAkhir = $('#TglAkhirFilter_FormAdd<?php echo $TabSet; ?>').val();
                            var TglAwal = $('#TglAwalFilter_FormAdd<?php echo $TabSet; ?>').val();
                            var TabSet = $('#TabSet_FormList<?php echo $TabSet; ?>').val();

                            $("#loaderIcon-Broker<?php echo $TabSet; ?>").show();

                            $.ajax({
                                cache: false,
                                type: 'post',
                                url: 'Pages/Report/Finance/Purchase/DPO/SaveData.php',
                                data: {
                                    d_Keywords: Keywords,
                                    d_TglAwal: TglAwal,
                                    d_TglAkhir: TglAkhir,
                                    d_TabSet: TabSet,
                                },
                                success: function(data) {
                                    if (data == 'KosongSemua') {
                                        $('#Pesan<?php echo $TabSet; ?>').html('<div class="callout callout-danger"> Please enter at least keywords or a date. 请至少填写关键字或日期 </div>');
                                        $("#ResultId<?php echo $TabSet; ?>").hide();
                                        $("#loaderIcon-Broker<?php echo $TabSet; ?>").hide();
                                    } else if (data == 'TglPincang') {
                                        $('#Pesan<?php echo $TabSet; ?>').html('<div class="callout callout-danger"> If you enter one of the dates, you must select both a start and end date. 如果您填写了其中一个日期，则必须选择开始日期和结束日期 </div>');
                                        $("#ResultId<?php echo $TabSet; ?>").hide();
                                        $("#loaderIcon-Broker<?php echo $TabSet; ?>").hide();
                                    } else if (data == 'TglKebalik') {
                                        $('#Pesan<?php echo $TabSet; ?>').html('<div class="callout callout-danger"> The start date must be less than or equal to the end date. 开始日期必须小于或等于结束日期 </div>');
                                        $("#ResultId<?php echo $TabSet; ?>").hide();
                                        $("#loaderIcon-Broker<?php echo $TabSet; ?>").hide();
                                    } else if (data == 'false') {
                                        $('#Pesan<?php echo $TabSet; ?>').html('<div class="callout callout-danger"> Semua filter harus diisi! </div>');
                                        $("#ResultId<?php echo $TabSet; ?>").hide();
                                        $("#loaderIcon-Broker<?php echo $TabSet; ?>").hide();
                                    } else if (data == 'true') {
                                        FetchRecord<?php echo $TabSet; ?>();
                                        $('#Pesan<?php echo $TabSet; ?>').html('');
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
                        FetchRecord<?php echo $TabSet; ?>();
                    })
                </script>

                <script type="text/javascript">
                    //fetch menampilkan data detail
                    function FetchRecord<?php echo $TabSet; ?>() {
                        var Keywords = $('#Keywords_FormAdd<?php echo $TabSet; ?>').val();
                        var TglAkhir = $('#TglAkhirFilter_FormAdd<?php echo $TabSet; ?>').val();
                        var TglAwal = $('#TglAwalFilter_FormAdd<?php echo $TabSet; ?>').val();
                        var TabSet = $('#TabSet_FormList<?php echo $TabSet; ?>').val();

                        $.ajax({
                            cache: false,
                            type: 'post',
                            url: 'Pages/Report/Finance/Purchase/DPO/GetData.php',
                            data: {
                                c_Keywords: Keywords,
                                c_TglAwal: TglAwal,
                                c_TglAkhir: TglAkhir,
                                c_TabSet: TabSet,
                            },

                            success: function(data) {
                                if (data != '') {
                                    $('#DataList<?php echo $TabSet; ?>').html(data);
                                }
                            }
                        })
                    }
                </script>

                <!-- clear -->
                <script type="text/javascript">
                    $(document).ready(function() {
                        $('#BtnReset_FormList<?php echo $TabSet; ?>').click(function(e) {
                            e.preventDefault();

                            // Kosongkan semua input filter
                            $('#Keywords_FormAdd<?php echo $TabSet; ?>').val('');
                            $('#TglAwalFilter_FormAdd<?php echo $TabSet; ?>').val('');
                            $('#TglAkhirFilter_FormAdd<?php echo $TabSet; ?>').val('');

                            // Kosongkan pesan & hasil
                            $('#Pesan<?php echo $TabSet; ?>').html('');
                            $('#DataList<?php echo $TabSet; ?>').html('');

                            // Sembunyikan loader jika masih tampil
                            $("#loaderIcon-Broker<?php echo $TabSet; ?>").hide();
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