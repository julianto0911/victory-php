<?php
if (!in_array('165_y', $ValidasiAccess)) {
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
        <title>Report | Attendance List</title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm">
                        <h5>REPORT
                            <small class="text-muted">Attendance List </small>
                        </h5>
                    </div>
                    <div class="col-sm">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none;'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a href="?page=r200" style='text-decoration: none;'>eReport</a></li>
                            <li class="breadcrumb-item active">Attendance List</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <form method="post" id="AddDetailId" autocomplete="off">
                    <!-- Filter Area -->
                    <div class="container form-group">
                        <div class="row">

                            <!-- Project -->
                            <div class="col-12 col-md-4 mb-2">
                                <div class="form-group">
                                    <div class="input-group">
                                        <!-- select2 wrapper -->
                                        <div class="flex-grow-1">
                                            <select class="form-control select2"
                                                id="IdProjectFilter_FormAdd"
                                                name="IdProjectFilter_FormAdd[]"
                                                multiple="multiple"
                                                style="width: 100%;">
                                                <option disabled hidden>Select Projects</option> <!-- kosong untuk placeholder -->
                                                <?php
                                                $q1 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a' ORDER BY NmProject");
                                                while ($data_q1 = mysqli_fetch_array($q1)) {
                                                    $IdProject = $data_q1['IdProject'];
                                                    $NmProject = $data_q1['NmProject'];
                                                    echo "<option value='" . $IdProject . "'>" . $NmProject . "</option>";
                                                }
                                                ?>
                                            </select>

                                        </div>

                                        <!-- icon -->
                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i class="fa-solid fa-location-dot"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- tgl awal -->
                            <div class="col-12 col-md-2 mb-2">
                                <div class="form-group">
                                    <div class="input-group date" id="TglAwalFilter" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input" data-target="#TglAwalFilter" name="TglAwalFilter_FormAdd" id="TglAwalFilter_FormAdd" placeholder="Start" required />
                                        <div class="input-group-append" data-target="#TglAwalFilter" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- tgl akhir -->
                            <div class="col-12 col-md-2 mb-2">
                                <div class="form-group">
                                    <div class="input-group date" id="TglAkhirFilter" data-target-input="nearest">
                                        <input type="text" class="form-control datepicker-input" data-target="#TglAkhirFilter" name="TglAkhirFilter_FormAdd" id="TglAkhirFilter_FormAdd" placeholder="End" required />
                                        <div class="input-group-append" data-target="#TglAkhirFilter" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>




                            <!-- Tombol Show -->
                            <div class="col-6 col-md-2 mb-2 ">
                                <a class="btn btn-success btn-block" id="submit">SHOW</a>
                            </div>

                            <!-- Tombol Clear -->
                            <div class="col-6 col-md-2 mb-2">
                                <button type="reset" class="btn btn-danger btn-block" id="BtnReset_AddDetail" name="BtnReset_AddDetail">CLEAR</button>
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
                            var IdProjectFilter_FormAdd = $('#IdProjectFilter_FormAdd').val(); // <- ini sudah array

                            $("#loaderIcon-Broker").show();

                            $.ajax({
                                cache: false,
                                type: 'post',
                                url: 'Pages/Report/Payroll/AttendanceList/SaveData.php',
                                data: {
                                    d_TglAwalFilter: TglAwalFilter_FormAdd,
                                    d_TglAkhirFilter: TglAkhirFilter_FormAdd,
                                    "d_IdProjectFilter[]": IdProjectFilter_FormAdd // penting: pakai [] supaya PHP terbaca array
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
                        var TglAwalFilter_FormAdd = $('#TglAwalFilter_FormAdd').val();
                        var TglAkhirFilter_FormAdd = $('#TglAkhirFilter_FormAdd').val();
                        var IdProjectFilter_FormAdd = $('#IdProjectFilter_FormAdd').val(); // array

                        $.ajax({
                            cache: false,
                            type: 'post',
                            url: 'Pages/Report/Payroll/AttendanceList/GetData.php',
                            data: {
                                c_TglAwalFilter: TglAwalFilter_FormAdd,
                                c_TglAkhirFilter: TglAkhirFilter_FormAdd,
                                "c_IdProjectFilter[]": IdProjectFilter_FormAdd // kirim array
                            },

                            success: function(data) {
                                if (data != '') {
                                    $('#DataList').html(data);
                                }
                            }
                        })
                    }
                </script>

                <!-- RESET BUTTON -->
                <script>
                    $(document).ready(function() {
                        $('#BtnReset_AddDetail').click(function(e) {
                            e.preventDefault(); // cegah reset form default

                            // kosongkan input tanggal
                            $('#TglAkhirFilter_FormAdd').val('');

                            $('#TglAwalFilter_FormAdd').val('');

                            // kosongkan select2
                            $('#IdProjectFilter_FormAdd').val(null).trigger('change');

                            // kosongkan pesan
                            $('#Pesan').html('');

                            // kosongkan data list
                            $('#DataList').html('');

                            // sembunyikan loader kalau ada
                            $("#loaderIcon-Broker").hide();
                        });
                    });
                </script>


            </div>
        </section>

    </body>

    </html>

    <!-- select 2 -->
    <style>
        /* Untuk dropdown select2 */
        .select2-container--default .select2-results__option {
            color: #fff;
            background-color: #343a40;
            /* warna gelap */
        }

        /* Untuk input select2 (bagian atas) */
        .select2-container--default .select2-selection--multiple {
            background-color: #343a40;
            border: 1px solid #6c757d;
            color: #fff;
        }

        /* Teks yang dipilih */
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #495057;
            color: #fff;
            border: none;
        }

        /* Placeholder */
        .select2-container--default .select2-selection--multiple .select2-search__field {
            color: #fff;
        }
    </style>

    <!-- DATETIME -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const TglAwalFilter = new tempusDominus.TempusDominus(document.getElementById('TglAwalFilter'), {
                display: {
                    viewMode: 'calendar',
                    components: {
                        calendar: true,
                        year: true,
                        month: true,
                        date: true, // Nonaktifkan tanggal/hari
                        decades: false,
                        clock: false
                    }
                },
                localization: {
                    format: 'dd-MM-yyyy' // Hanya bulan dan tahun
                }
            });

            const TglAkhirFilter = new tempusDominus.TempusDominus(document.getElementById('TglAkhirFilter'), {
                display: {
                    viewMode: 'calendar',
                    components: {
                        calendar: true,
                        year: true,
                        month: true,
                        date: true, // Nonaktifkan tanggal/hari
                        decades: false,
                        clock: false
                    }
                },
                localization: {
                    format: 'dd-MM-yyyy' // Hanya bulan dan tahun
                }
            });
        });
    </script>


<?php
}
?>