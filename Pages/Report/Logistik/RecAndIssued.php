<?php
if (!in_array('95_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
<?php
} else {
?>

    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Logistics | Rec & Issued</title>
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
                            <small class="text-muted">Logistics Received & Issued</small>
                        </h5>
                    </div>
                    <div class="col-sm">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Report</a></li>
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Logistics</a></li>
                            <li class="breadcrumb-item active">Received & Issued</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <form method="post" id="AddDetailId" autocomplete="off">

                    <!-- Filter Area -->
                    <div class="col-md-10 offset-md-1">
                        <div class="row">
                            <div class="col-sm">
                                <div class="form-group">
                                    <select id="TypePilihan" name="TypePilihan" class="form-control" required>
                                        <option value="" selected disabled>Choose One</option>
                                        <option value="1">Received</option>
                                        <option value="2">Issued</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm">
                                <div class="form-group">
                                    <select class="form-control select2" id="IdProject" required>
                                        <option value="" hidden selected disabled>Pilih</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a' ORDER BY NmProject");
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $IdProject = $data_q1['IdProject'];
                                            $NmProject = $data_q1['NmProject'];
                                            echo "<option value=" . $IdProject . ">#" . $IdProject . ' - ' . $NmProject . "</option>";
                                        }
                                        ?>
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
                <div id="list" class="text-center">
                    <img src="<?php echo IMAGES_BASE_PATH; ?>/loader.gif" height='60px' width='120px' id="loaderIcon-Broker" style="display:none" />
                    <div id="DataList" class="text-left"></div>
                </div>

                <!-- submit detail data -->
                <script type="text/javascript">
                    $(document).ready(function() {
                        $('#submit').click(function() {
                            var TypePilihan = $('#TypePilihan').val();
                            var TglAwalFilter_FormAdd = $('#TglAwalFilter_FormAdd').val();
                            var TglAkhirFilter_FormAdd = $('#TglAkhirFilter_FormAdd').val();
                            var IdProject = $('#IdProject').val();

                            $("#loaderIcon-Broker").show();

                            if (TypePilihan == '') {
                                $('#PesanSukses').html('<div class="text-danger">Data Biaya tidak boleh kosong</div><br>');
                            } else {
                                $.ajax({
                                    type: 'post',
                                    url: 'Pages/Report/Logistik/SaveData.php',
                                    data: {
                                        d_TypePilihan: TypePilihan,
                                        d_TglAwalFilter: TglAwalFilter_FormAdd,
                                        d_TglAkhirFilter: TglAkhirFilter_FormAdd,
                                        d_IdProject: IdProject,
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

                                    /*
                                    success: function(data) {
                                        if (data == 'false') {
                                            $('#Pesan').html('<div class="callout callout-danger"> Semua filter harus diisi! </div>');
                                        } else if (data == 'true') {
                                            FetchRecord();
                                            $('#Pesan').html('');
                                        }
                                    }
                                    */
                                })
                            }


                        })
                    })
                </script>










            </div>


            <!-- seklect -->
            <script>
                $('#TglAwalFilter').datetimepicker({
                    format: 'DD-MM-YYYY',
                    autoclose: true,
                    todayHighlight: true
                });
                $('#TglAkhirFilter').datetimepicker({
                    format: 'DD-MM-YYYY',
                    autoclose: true,
                    todayHighlight: true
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
                    var TypePilihan = $('#TypePilihan').val();
                    var TglAwalFilter_FormAdd = $('#TglAwalFilter_FormAdd').val();
                    var TglAkhirFilter_FormAdd = $('#TglAkhirFilter_FormAdd').val();
                    var IdProject = $('#IdProject').val();

                    $.ajax({
                        type: 'post',
                        url: 'Pages/Report/Logistik/GetDataView.php',
                        data: {
                            c_TypePilihan: TypePilihan,
                            c_TglAwalFilter: TglAwalFilter_FormAdd,
                            c_TglAkhirFilter: TglAkhirFilter_FormAdd,
                            c_IdProject: IdProject,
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
?>