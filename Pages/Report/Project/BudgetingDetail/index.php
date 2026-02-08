<?php
    if(!in_array('32_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Report | Rap</title>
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
                        <small class="text-muted">RAP</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Report</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Budgeting</a></li>
                        <li class="breadcrumb-item active">RAP</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <h2 class="text-center display-6">Rencana Anggaran Pelaksanaan</h2>

            <!-- SEARCH AREA -->
                <form action="<?php $_SERVER['PHP_SELF']; ?>" id="form_filter" method="post">
                    <div class="row text-center">
                        <div class="col-md-10 offset-md-1">
                            <div class="row">
                                <div class="col-sm">
                                    <div class="form-group">
                                        <label> &nbsp; </label>
                                        <select class="form-control form-control-sm"  id="IdProject" name="IdProject" required>  
                                            <option value="" selected disabled>Choose Project</option>
                                                <?php
                                                    $q1 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project WHERE StatusProject = 'a' ORDER BY NmProject");
                                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                                                $IdProject = $data_q1['IdProject'];
                                                                $NmProject = $data_q1['NmProject'];
                                                                echo "<option value=" . $IdProject . ">" .$NmProject. "</option>";
                                                        }
                                                ?>
                                        </select>
                                    </div>
                                </div>

                                

                                <div class="col-sm">
                                    <div class="form-group">
                                        <label> &nbsp; </label>
                                        <select class="form-control form-control-sm" name="IdTrRapHd" id="IdTrRapHd" required>
                                            <option value=""  selected disabled>Choose Rap Document</option>
                                            <option value=""></option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm">
                                    <div class="form-group">
                                        <label> &nbsp; </label>
                                        <select class="form-control form-control-sm"  id="KdMsCoaProjectHd" name="KdMsCoaProjectHd">  
                                            <option value="" selected disabled>Choose Account</option>
                                            <option value="%">All Account</option>
                                                <?php
                                                    $q1 = mysqli_query($koneksi, "SELECT KdMsCoaProjectHd, NmMsCoaProjectHd FROM ms_coa_project_hd WHERE StatusMsCoaProjectHd = 'y' ORDER BY KdMsCoaProjectHd");
                                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                                                $KdMsCoaProjectHd = $data_q1['KdMsCoaProjectHd'];
                                                                $NmMsCoaProjectHd = $data_q1['NmMsCoaProjectHd'];
                                                                echo "<option value=" . $KdMsCoaProjectHd . ">" .$NmMsCoaProjectHd. "</option>";
                                                        }
                                                ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-1">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="submit" class="btn form-control form-control-sm" name="BttnSearchRap">
                                            <i class="fa fa-search text-danger"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                       
                        </div>
                    </div>
                </form>

                <!--RESULT AREA -->
                    <div id="view">
                        <?php
                            include 'RapTampil.php';                        
                        ?>
                    </div>

        </div>
    </section>


</body>
</html>

<!-- ajax chain combo -->
<script type="text/javascript">
    $("#IdProject").change(function(){
        var IdProject = $("#IdProject").val();
            $.ajax({
                type: 'POST',
                url: "Pages/Report/Project/BudgetingDetail/DetailRap.php",
                data: {IdProject: IdProject},
                cache: false,
                success: function(msg){
                $("#IdTrRapHd").html(msg);
                }
            });
    });
</script>