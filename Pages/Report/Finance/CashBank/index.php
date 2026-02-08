<?php
if (!in_array('137_y', $ValidasiAccess)) {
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
        <meta charset="utf-8">
        <title>Report | Cash Bank</title>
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
                            <small class="text-muted">Cash & Bank</small>
                        </h5>
                    </div>
                    <div class="col-sm">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Report</a></li>
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Finance</a></li>
                            <li class="breadcrumb-item active">Casg Bank</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <form method="post" id="AddDetailId" autocomplete="off">
                    <!-- Filter Area -->
                    <div class="col-md-8 offset-md-2">
                        <div class="row">

                            <div class="col-sm-4">
                                <div class="form-group">
                                    <select class="form-control select2" id="MixBankFilter_FormAdd" required>
                                        <option value="" hidden selected disabled>Choose one</option>
                                        <option value="1">INFLOW</option>
                                        <option value="2">OUTFLOW</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="input-group date" id="TglAwalFilter" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input" data-target="#TglAwalFilter" name="TglAwalFilter_FormAdd" id="TglAwalFilter_FormAdd" placeholder="Start" required />
                                        <div class="input-group-append" data-target="#TglAwalFilter" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm">
                                <div class="form-group">
                                    <div class="input-group date" id="TglAkhirFilter" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input" data-target="#TglAkhirFilter" name="TglAkhirFilter_FormAdd" id="TglAkhirFilter_FormAdd" placeholder="End" required />
                                        <div class="input-group-append" data-target="#TglAkhirFilter" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-sm-1">
                                <div class="form-group">
                                    <a class="btn form-contro btn-success col-sm" id="submit">SHOW</a>
                                </div>
                            </div>

                            <div class="col-sm-1">
                                <div class="form-group">
                                    <button type="reset" class="btn form-contro btn-danger col-sm" id="BtnReset_AddDetail" name="BtnReset_AddDetail">CLEAR</button>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>

                <div id="Pesan"></div>

                <!-- tampil -->
                <div id="list">
                    <div class="text-center"><img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='60px' width='120px' id="loaderIcon-Broker" style="display:none" /></div>
                    <span id="DataList" class="text-left"></span>
                </div>

                <!-- submit detail data -->
                <script type="text/javascript">
                    $(document).ready(function() {
                        $('#submit').click(function() {
                            var TglAwalFilter_FormAdd = $('#TglAwalFilter_FormAdd').val();
                            var TglAkhirFilter_FormAdd = $('#TglAkhirFilter_FormAdd').val();
                            var MixBankFilter_FormAdd = $('#MixBankFilter_FormAdd').val();

                            $("#loaderIcon-Broker").show();

                            $.ajax({
                                cache: false,
                                type: 'post',
                                url: 'Pages/Report/Finance/CashBank/SaveData.php',
                                data: {
                                    d_TglAwalFilter: TglAwalFilter_FormAdd,
                                    d_TglAkhirFilter: TglAkhirFilter_FormAdd,
                                    d_MixBankFilter_FormAdd: MixBankFilter_FormAdd,
                                },
                                success: function(data) {
                                    if (data == 'false') {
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


            </div>


            <!-- DATETIME -->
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
                    var TglAwalFilter_FormAdd = $('#TglAwalFilter_FormAdd').val();
                    var TglAkhirFilter_FormAdd = $('#TglAkhirFilter_FormAdd').val();
                    var MixBankFilter_FormAdd = $('#MixBankFilter_FormAdd').val();

                    $.ajax({
                        cache: false,
                        type: 'post',
                        url: 'Pages/Report/Finance/CashBank/GetData.php',
                        data: {
                            c_TglAwalFilter: TglAwalFilter_FormAdd,
                            c_TglAkhirFilter: TglAkhirFilter_FormAdd,
                            c_MixBankFilter_FormAdd: MixBankFilter_FormAdd,
                        },

                        success: function(data) {
                            if (data != '') {
                                $('#DataList').html(data);
                            }
                        }
                    })
                }
            </script>

        </section>
    </body>

    </html>

<?php
}
