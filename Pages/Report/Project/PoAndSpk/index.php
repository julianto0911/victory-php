<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Report | PO Material</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>   
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>REPORT
                        <small class="text-muted">PO Material</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Report</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>PO & SPK</a></li>
                        <li class="breadcrumb-item active">Material Order</li>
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
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Project</label>
                                        <select class="form-control select2"  id="IdProject_Cari" required>  
                                            <option value="%" selected>Semua Project</option>
                                                <?php
                                                    $q1 = mysqli_query($koneksi, "SELECT IdProject, NmProject FROM tr_project  ORDER BY NmProject");
                                                            while ($data_q1 = mysqli_fetch_array($q1)) {
                                                                $IdProject = $data_q1['IdProject'];
                                                                $NmProject = $data_q1['NmProject'];
                                                                echo "<option value=" . $IdProject . ">" .$NmProject. "</option>";
                                                            }
                                                ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Supplier or Vendors</label>
                                        <select class="form-control select2"  id="IdSupplier_Cari" required>  
                                            <option value="%" selected>Semua Supplier</option>
                                                <?php
                                                    $q2 = mysqli_query($koneksi, "SELECT IdSupplier, NmSupplier FROM ms_supplier  ORDER BY NmSupplier");
                                                        while ($data_q2 = mysqli_fetch_array($q2)) {
                                                            $IdSupplier = $data_q2['IdSupplier'];
                                                            $NmSupplier = $data_q2['NmSupplier'];
                                                            echo "<option value=" . $IdSupplier . ">" .$NmSupplier. "</option>";
                                                        }
                                                ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm">
                                    <div class="form-group">
                                        <div class="input-group input-group-lg">
                                            <input type="search" class="form-control form-control-lg" placeholder="Cari nomor SPK/PO disini" name="KataKunci_Cari">
                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-lg btn-default" name="BttnSearchPoMaterial">
                                                    <i class="fa fa-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            
            <!--RESULT AREA -->
            <div id="view">
                <?php
                    //include 'StockCardTampil.php';
                ?>
            </div>

            
        </div>
    </section>
</body>

</html>