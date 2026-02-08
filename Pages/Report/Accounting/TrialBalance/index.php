<?php
if (!in_array('133_y', $ValidasiAccess)) {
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
        <title>Report | Trial Balance</title>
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
                            <small class="text-muted">Accounting Trial Balance</small>
                        </h5>
                    </div>
                    <div class="col-sm">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Report</a></li>
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Accounting</a></li>
                            <li class="breadcrumb-item active">Trial Balance</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <form method="post" id="AddDetailId" autocomplete="off">

                    <!-- Filter Area -->
                    <div class="col-md-6 offset-md-3">
                        <div class="row">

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

                            <div class="col-sm-2">
                                <div class="form-group">
                                    <a class="btn form-contro btn-success col-sm" id="submit">SHOW</a>
                                </div>
                            </div>

                            <div class="col-sm-2">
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
                    <span id="DataList" class="text-left"></span>
                </div>


                <!-- submit detail data -->
                <script type="text/javascript">
                    $(document).ready(function() {
                        $('#submit').click(function() {
                            var TglAwalFilter_FormAdd = $('#TglAwalFilter_FormAdd').val();
                            var TglAkhirFilter_FormAdd = $('#TglAkhirFilter_FormAdd').val();

                            $("#loaderIcon-Broker").show();

                            $.ajax({
                                cache: false,
                                type: 'post',
                                url: 'Pages/Report/Accounting/TrialBalance/SaveData.php',
                                data: {
                                    d_TglAwalFilter: TglAwalFilter_FormAdd,
                                    d_TglAkhirFilter: TglAkhirFilter_FormAdd,
                                },
                                success: function(data) {
                                    if (data == 'false') {
                                        $('#Pesan').html('<div class="callout callout-danger"> Semua filter harus diisi! </div>');
                                        $("#ResultId").hide();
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


            <!-- date -->
            <script>
                $('#TglAwalFilter').datetimepicker({
                    format: 'MM-YYYY',
                    autoclose: true,
                    todayHighlight: true,
                });
                $('#TglAkhirFilter').datetimepicker({
                    format: 'MM-YYYY',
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

                    $.ajax({
                        cache: false,
                        type: 'post',
                        url: 'Pages/Report/Accounting/TrialBalance/GetData.php',
                        data: {
                            c_TglAwalFilter: TglAwalFilter_FormAdd,
                            c_TglAkhirFilter: TglAkhirFilter_FormAdd,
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