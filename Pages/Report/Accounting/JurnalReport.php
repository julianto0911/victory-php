<?php
    if(!in_array('94_y',$ValidasiAccess)){
        ?>
            <div class="error-content text-center">
                <br><br>
                <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>            
                <p>If you are team member of any project, Please contact your team leader immediately.</p>
            </div>   
        <?php            
    } 
    else {
        ?>
            <!doctype html>
            <html>

            <head>
                <meta charset="utf-8">
                <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
                <title>Journal Report</title>

                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
                <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
                <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">  
                
                
            </head>

            <tbody>
                <section class="content-header">
                    <div class="container-fluid">
                        <div class="row mb-2">
                            <div class="col-sm">
                                <h5>REPORT
                                    <small class="text-muted">Accounting Journal</small>
                                </h5>
                            </div>
                            <div class="col-sm">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Report</a></li>
                                    <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Accounting</a></li>
                                    <li class="breadcrumb-item active">Journal</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="content">
                    <div class="container-fluid">

                        <!-- SEARCH AREA -->
                        <form action="<?php $_SERVER['PHP_SELF']; ?>" id="form_filter" method="post">
                            <div class="row">
                                <div class="col-md-10 offset-md-1">
                                    <div class="row">
                                        <div class="col-sm-5">
                                            <div class="form-group">
                                                <label>Keywords</label>
                                                <input type="text" id="Keywords_FormAdd" class="form-control" placeholder="(OPTIONAL) spk no, inv no, cashbank no, voucher no" spellcheck="false" name="Keywords_FormAdd">
                                            </div>
                                        </div>

                                        <div class="col-sm">
                                            <div class="form-group">
                                                <label>Periode :</label>
                                                <div class="input-group date" id="TglAwalFilter" data-target-input="nearest" >
                                                    <input type="text" class="form-control datepicker-input" data-target="#TglAwalFilter" name="TglAwalFilter_FormAdd" placeholder="Start"/>
                                                    <div class="input-group-append" data-target="#TglAwalFilter" data-toggle="datetimepicker">
                                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                    </div>
                                                </div>                                   
                                            </div>
                                        </div>

                                        <div class="col-sm">
                                            <div class="form-group">
                                                <label>&nbsp</label>
                                                <div class="input-group date" id="TglAkhirFilter" data-target-input="nearest" >
                                                    <input type="text" class="form-control datepicker-input" data-target="#TglAkhirFilter" name="TglAkhirFilter_FormAdd" placeholder="End"/>
                                                    <div class="input-group-append" data-target="#TglAkhirFilter" data-toggle="datetimepicker">
                                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                    </div>
                                                </div>                                   
                                            </div>
                                        </div>

                                        <div class="col-1">
                                            <div class="form-group">
                                                <label>&nbsp;</label>
                                                <button type="submit" class="btn form-control" name="BttnSearchJournal">
                                                    <i class="fa fa-search text-danger"></i>
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </form>

                        <br>

                        <!--RESULT AREA -->
                        <div id="view">
                            <?php
                                include 'JurnalReport_dt.php';
                            ?>
                        </div>

                    </div>
                </section>







            </tbody>







        <?php
    }
?>

<!-- seklectr -->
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