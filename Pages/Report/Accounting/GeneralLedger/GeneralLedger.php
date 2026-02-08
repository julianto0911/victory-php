<?php
if (!in_array('132_y', $ValidasiAccess)) {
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
        <title>Report | General Ledger</title>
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
                            <small class="text-muted">Accounting General Ledger</small>
                        </h5>
                    </div>
                    <div class="col-sm">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Report</a></li>
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Accounting</a></li>
                            <li class="breadcrumb-item active">General Ledger</li>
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
                                    <select class="form-control select2" id="KdCoaDetail" required>
                                        <option value="" hidden selected disabled>Choose an account</option>
                                        <option value="%">All Account</option>
                                        <?php
                                        $q1 = mysqli_query($koneksi, "SELECT KdCoaDetail, NmCoaDetail FROM mscoa4_detail WHERE StatusCoaDetail = 'y' ORDER BY KdCoaDetail");
                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                            $KdCoaDetail = $data_q1['KdCoaDetail'];
                                            $NmCoaDetail = $data_q1['NmCoaDetail'];
                                            echo "<option value=" . $KdCoaDetail . ">#" . $KdCoaDetail . ' - ' . $NmCoaDetail . "</option>";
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
                            var KdCoaDetail = $('#KdCoaDetail').val();

                            if (KdCoaDetail == '') {
                                $('#PesanSukses').html('<div class="text-danger">Data Biaya tidak boleh kosong</div><br>');
                            } else {

                                $("#loaderIcon-Broker").show();

                                $.ajax({
                                    type: 'post',
                                    url: 'Pages/Report/Accounting/GeneralLedger/SaveGeneralLedger.php',
                                    data: {
                                        d_TglAwalFilter: TglAwalFilter_FormAdd,
                                        d_TglAkhirFilter: TglAkhirFilter_FormAdd,
                                        d_KdCoaDetail: KdCoaDetail,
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
                    var TglAwalFilter_FormAdd = $('#TglAwalFilter_FormAdd').val();
                    var TglAkhirFilter_FormAdd = $('#TglAkhirFilter_FormAdd').val();
                    var KdCoaDetail = $('#KdCoaDetail').val();

                    $.ajax({
                        type: 'post',
                        url: 'Pages/Report/Accounting/GeneralLedger/GeneralLedgerDt.php',
                        data: {
                            c_TglAwalFilter: TglAwalFilter_FormAdd,
                            c_TglAkhirFilter: TglAkhirFilter_FormAdd,
                            c_KdCoaDetail: KdCoaDetail,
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