<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Report | Daily Transaction</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
</head>

<body>
    <?php
    if (!in_array('162_y', $ValidasiAccess)) {
        echo '<div class="error-content text-center">';
        echo '<br><br>';
        echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
        echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
        echo '</div>';
    } else {
    ?>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm">
                        <h5>REPORT
                            <small class="text-muted">1000 Daily Transaction</small>
                        </h5>
                    </div>
                    <div class="col-sm">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Report</a></li>
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>1000</a></li>
                            <li class="breadcrumb-item active">Daily Transaction</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <!-------- FILTER AREA -------->
                <div class="col-md-8 offset-md-2">
                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <div class="input-group date" id="TglFilterAwal" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input" data-target="#TglFilterAwal" id="TglFilterAwal_Form" placeholder="Start" />
                                    <div class="input-group-append" data-target="#TglFilterAwal" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <div class="input-group date" id="TglFilterAkhir" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input" data-target="#TglFilterAkhir" id="TglFilterAkhir_Form" placeholder="End" />
                                    <div class="input-group-append" data-target="#TglFilterAkhir" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-group">
                                <div class="input-group mb-3">
                                    <div class="input-group-append col">
                                        <select class="form-control select2" id="IdProjectFilter_Form" required style="width: 100%;">
                                            <option value=""></option>
                                            <option value="%">All Project</option>
                                            <?php
                                            $q1 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a' ORDER BY NmProject");
                                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                                $IdProject = $data_q1['IdProject'];
                                                $NmProject = $data_q1['NmProject'];
                                                echo "<option value=" . $IdProject . ">" . $NmProject . "</option>";
                                            }
                                            ?>
                                        </select>

                                        <span class="input-group-text"><i class="fa-solid fa-location-dot"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-1">
                            <div class="form-group">
                                <a class="btn form-contro btn-success col-sm" id="submit">SHOW</a>
                            </div>
                        </div>

                        <div class="col-1">
                            <div class="form-group">
                                <button type="reset" class="btn form-contro btn-danger col-sm" id="BtnReset_FormList" name="BtnReset_Form">CLEAR</button>
                            </div>
                        </div>
                    </div>
                </div>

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
                            var TglFilterAwal_Form = $('#TglFilterAwal_Form').val();
                            var TglFilterAkhir_Form = $('#TglFilterAkhir_Form').val();
                            var IdProjectFilter_Form = $('#IdProjectFilter_Form').val();

                            $("#loaderIcon-Broker").show();

                            $.ajax({
                                cache: false,
                                type: 'post',
                                url: 'Pages/Report/1000/DailyTransaction/SaveData.php',
                                data: {
                                    d_TglFilterAwal: TglFilterAwal_Form,
                                    d_TglFilterAkhir: TglFilterAkhir_Form,
                                    d_IdProjectFilter: IdProjectFilter_Form,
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
                        var TglFilterAwal_Form = $('#TglFilterAwal_Form').val();
                        var TglFilterAkhir_Form = $('#TglFilterAkhir_Form').val();
                        var IdProjectFilter_Form = $('#IdProjectFilter_Form').val();

                        $.ajax({
                            cache: false,
                            type: 'post',
                            url: 'Pages/Report/1000/DailyTransaction/GetData.php',
                            data: {
                                c_TglFilterAwal: TglFilterAwal_Form,
                                c_TglFilterAkhir: TglFilterAkhir_Form,
                                c_IdProjectFilter: IdProjectFilter_Form,
                            },

                            success: function(data) {
                                if (data != '') {
                                    $('#DataList').html(data);
                                }
                            }
                        })
                    }
                </script>

                <script>
                    $('#BtnReset_FormList').on('click', function() {
                        $('#TglFilterAwal_Form').val('');
                        $('#TglFilterAkhir_Form').val('');
                        $('#IdProjectFilter_Form').val('%').trigger('change'); // untuk select2
                        FetchRecord(); // reload tabel
                    });
                </script>

            </div>
        </section>









        <!-- datetime -->
        <script>
            $(document).ready(function() {
                const TglFilterAwal = new tempusDominus.TempusDominus(document.getElementById('TglFilterAwal'), {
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

                const TglFilterAkhir = new tempusDominus.TempusDominus(document.getElementById('TglFilterAkhir'), {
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

    <?php
    }
    ?>
</body>

</html>