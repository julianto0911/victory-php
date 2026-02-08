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
    <title>StockCard</title>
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
                        <small class="text-muted">Stock Card</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Report</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Inventory</a></li>
                        <li class="breadcrumb-item active">Stockcard</li>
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
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-sm-5">
                                <div class="form-group">
                                    <label>Barang :</label>
                                    <select class="form-control select2"  name="IdBarang" required>  
                                        <option value="" hidden selected disabled>Pilih</option>
                                            <?php
                                                 $q1 = mysqli_query($koneksi, "SELECT 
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

                                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                                                $IdBarang = $data_q1['IdBarang'];
                                                                $NmBarang = $data_q1['NmBarang'];
                                                                $NmMsMerek = $data_q1['NmMsMerek'];

                                                                echo "<option value=" . $IdBarang . ">(".$IdBarang.') '.strtoupper($NmMsMerek).' - '.$NmBarang. "</option>";
                                                    }
                                            ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm">
                                <div class="form-group">
                                    <label>Project :</label>
                                    <select class="form-control select2"  name="IdProject" required>  
                                        <option value="" hidden selected disabled>Pilih</option>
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
                                    <label>Periode</label>
                                    <div class="input-group date" id="TglAkhirFilter" data-target-input="nearest" >
                                        <input type="text" class="form-control datepicker-input" data-target="#TglAkhirFilter" name="TglAkhirFilter_FormAdd" placeholder="End" required/>
                                        <div class="input-group-append" data-target="#TglAkhirFilter" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-1">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn form-control" name="BttnSearchStockCard">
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
                    include 'StockCardTampil.php';
                    
                ?>
            </div>

        </div>
    </section>





</body>
</html>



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
