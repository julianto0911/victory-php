<?php
if (!in_array('32_y', $ValidasiAccess)) {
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
        <title>Report | Batch Stockcard</title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
        <style>
            .tab-yellow {
                color: #ffc107 !important;
                /* Bootstrap warning color */
            }
        </style>
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm">
                        <h5>REPORT
                            <small class="text-muted">Inventory</small>
                        </h5>
                    </div>
                    <div class="col-sm">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Report</a></li>
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Inventory</a></li>
                            <li class="breadcrumb-item active">Batch Stockcard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <!-- Filter Area -->
                <div class="col-md-12 offset-md-0">
                    <div class="row">

                        <div class="col-5">
                            <label for="IdBarang_Form" class="col text-xs text-muted">Item</label>
                            <select class="form-control select2" id="IdBarang_Form" required style="width: 100%;">
                                <option value="" hidden selected disabled>Select Your Item</option>
                                <?php
                                $q2 = mysqli_query($koneksi, "SELECT 
                                                                        ms_inventory_barang.IdBarang, 
                                                                        ms_inventory_barang.NmBarang,
                                                                        ms_inventory_merek.NmMsMerek
                                                                    FROM 
                                                                        ms_inventory_barang,
                                                                        ms_inventory_merek
                                                                    WHERE 
                                                                        ms_inventory_barang.StatusBarang = 'y' AND
                                                                        ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek
                                                                    ORDER BY 
                                                                        ms_inventory_merek.NmMsMerek
                                                                ");

                                while ($data_q2 = mysqli_fetch_array($q2)) {
                                    $IdBarang = $data_q2['IdBarang'];
                                    $NmBarang = $data_q2['NmBarang'];
                                    $NmMsMerek = $data_q2['NmMsMerek'];

                                    echo "<option value=" . $IdBarang . ">(" . $IdBarang . ') ' . strtoupper($NmMsMerek) . ' - ' . $NmBarang . "</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-3">
                            <label for="IdProjectFilter_Form" class="col text-xs text-muted">Location</label>
                            <select class="form-control select2" id="IdProjectFilter_Form" required style="width: 100%;">
                                <!--<option value="%">All Project</option>-->
                                <option value="" hidden disabled selected>Select Project</option>
                                <?php
                                $q1 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a' ORDER BY IdProject");
                                while ($data_q1 = mysqli_fetch_array($q1)) {
                                    $IdProject = $data_q1['IdProject'];
                                    $NmProject = $data_q1['NmProject'];

                                    //jika dipilih == menampilkan semua
                                    if(in_array('32_y',$ValidasiInput)){
                                        echo "<option value=" . $IdProject . ">" . $IdProject . ' - ' . $NmProject . "</option>";
                                    }
                                    else {
                                        if (in_array($IdProject, $IdProjectAccess)) {
                                            echo "<option value=" . $IdProject . ">" . $IdProject . ' - ' . $NmProject . "</option>";
                                        } 
                                    }
                                    
                                }
                                ?>
                            </select>
                        </div>


                        <div class="col-2">
                            <div class="form-group">
                                <label for="TglFilter_Form" class="col text-xs text-muted">Last periode</label>
                                <div class="input-group date" id="TglFilter" data-target-input="nearest">
                                    <input type="text" class="form-control datepicker-input" data-target="#TglFilter" id="TglFilter_Form" placeholder="Per As" />
                                    <div class="input-group-append" data-target="#TglFilter" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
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
                        const datetimepicker = new tempusDominus.TempusDominus(document.getElementById('TglFilter'), {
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
                            var TglFilter_Form = $('#TglFilter_Form').val();
                            var IdProjectFilter_Form = $('#IdProjectFilter_Form').val();
                            var IdBarang_Form = $('#IdBarang_Form').val();

                            $("#loaderIcon-Broker").show();

                            $.ajax({
                                cache: false,
                                type: 'post',
                                url: 'Pages/Report/Inventory/StockcardBatch/SaveData.php',
                                data: {
                                    d_TglFilter: TglFilter_Form,
                                    d_IdProjectFilter: IdProjectFilter_Form,
                                    d_IdBarang: IdBarang_Form,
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
                        var TglFilter_Form = $('#TglFilter_Form').val();
                        var IdProjectFilter_Form = $('#IdProjectFilter_Form').val();
                        var IdBarang_Form = $('#IdBarang_Form').val();

                        $.ajax({
                            cache: false,
                            type: 'post',
                            url: 'Pages/Report/Inventory/StockcardBatch/GetData.php',
                            data: {
                                c_TglFilter: TglFilter_Form,
                                c_IdProjectFilter_Form: IdProjectFilter_Form,
                                c_IdBarang: IdBarang_Form,
                            },

                            success: function(data) {
                                if (data != '') {
                                    $('#DataList').html(data);
                                }
                            }
                        })
                    }
                </script>
            </div>
        </section>
    </body>

    </html>
<?php
}
?>