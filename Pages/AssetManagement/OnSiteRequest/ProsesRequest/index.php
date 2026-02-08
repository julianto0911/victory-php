<?php
if (!in_array('141_y', $ValidasiInput)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $IdOnsiteReq = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2'];

    //echo 'IdOnsiteReq = ' . $IdOnsiteReq . '<br>';
    //echo 'TabWindow = ' . $TabWindow . '<br>';

    $q01 = mysqli_query($koneksi, "SELECT
                                    tr_onsitereq_hd.ReqDate,
                                    tr_onsitereq_hd.ToDo,
                                    tr_onsitereq_hd.ReqDesc,
                                    tr_onsitereq_hd.StatusOnsiteReq,
                                    tr_onsitereq_hd.LastUpdateBy,
                                    tr_onsitereq_hd.LastUpdateDate,
                                    tr_onsitereq_hd.FotoAsset,
                                    tr_onsitereq_hd.FotoPart,
                                    tr_onsitereq_hd.IdAssetProject,
                                    tr_asset_project_hd.NmAsset,
                                    tr_asset_project_hd.IdProjectLokasiAlat,
                                    tr_project.NmProject AS NmProjectLokasiAlat,
                                    tr_onsitereq_hd.Solution AS IdSolusi
                                FROM
                                    tr_onsitereq_hd
                                    JOIN tr_asset_project_hd ON tr_onsitereq_hd.IdAssetProject = tr_asset_project_hd.IdAssetProject
                                    JOIN tr_project ON tr_asset_project_hd.IdProjectLokasiAlat = tr_project.IdProject
                                WHERE
                                    tr_onsitereq_hd.IdOnsiteReq = '$IdOnsiteReq'
                                ");
    $data_q01 = mysqli_fetch_assoc($q01);

    $FotoAsset = $data_q01['FotoAsset'];
    $FotoPart = $data_q01['FotoPart'];
    $PicPathAsset = 'UploadFile/AssetManagement/ReqLapangan/' . $FotoAsset;
    $PicPathPart = 'UploadFile/AssetManagement/ReqLapangan/' . $FotoPart;

    $IdAssetProject = $data_q01['IdAssetProject'];
    $NmAsset = $data_q01['NmAsset'];

    $ToDo = $data_q01['ToDo'];
    if ($ToDo == 1) {
        $ToDoKataPakai = 'SPAREPART';
        $ToDoKata = '<quote class="text-warning">SPAREPART</quote>';
    } else {
        $ToDoKataPakai = 'SERVICE & MAINTENANCE';
        $ToDoKata = '<quote class="text-warning">SERVICE & MAINTENANCE</quote>';
    }

    $ReqDesc = $data_q01['ReqDesc'];

    $LastUpdateBy = $data_q01['LastUpdateBy'];
    $LastUpdateDate = $data_q01['LastUpdateDate'];

    $StatusOnsiteReq = $data_q01['StatusOnsiteReq'];
    if ($StatusOnsiteReq == 'a') {
        $StatusKata = '<quote class="text-success">Waiting</quote>';
    } else if ($StatusOnsiteReq == 'b') {
        $StatusKata = '<quote class="text-warning">Processed</quote>';
    } else if ($StatusOnsiteReq == 'v') {
        $StatusKata = '<quote class="text-danger">Rejected</quote>';
    }

    $IdProjectLokasiAlat  = $data_q01['IdProjectLokasiAlat'];
    $NmProjectLokasiAlat = $data_q01['NmProjectLokasiAlat'];

    $IdSolusi = $data_q01['IdSolusi'];



?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>OnsiteReq # <?php echo $IdOnsiteReq; ?></title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm">
                        <h5>ASSET MANAGEMENT
                            <small class="text-muted">Onsite Request</small>
                        </h5>
                    </div>
                    <div class="col-sm">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Asset Management</a></li>
                            <li class="breadcrumb-item"><a href="?page=h200" style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="?page=h100&<?php echo ('detail_1=' . $TabWindow); ?>" style='text-decoration: none; color:aqua'>Onsite Request</a></li>
                            <li class="breadcrumb-item active"><?php echo $IdOnsiteReq; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <form action="Pages/AssetManagement/OnSiteRequest/ProsesRequest/Save_Finalized.php" method="POST">

                    <!-- button -->
                    <div class="row">
                        <div class="col-sm-1">
                            <a onclick="location.href='media?page=h100&<?php echo ('detail_1=' . $TabWindow); ?>'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back</a>
                        </div>

                        <input type="number" value="<?php echo $TabWindow; ?>" name="TabWindow_Final" readonly hidden>
                        <input type="text" value="<?php echo $IdOnsiteReq; ?>" readonly name="IdOnsiteReq_Final" hidden>
                        <input type="text" value="<?php echo $IdSolusi; ?>" readonly name="IdSolusi_Final" hidden>
                        <input type="text" value="<?php echo $IdAssetProject; ?>" readonly name="IdAssetProject_Final" hidden>

                        <div class="col-sm-1">
                            <?php
                            if ($StatusOnsiteReq == 'a') {
                                echo '<input type="submit" name="Save_reject" value="Reject" class="btn btn-outline-danger btn-xs col-sm" onclick="return confirm(`Are you sure you want to reject this transaction?\n您确定要拒绝此交易吗？ `)" />';
                            }
                            ?>
                        </div>

                        <div class="col-sm-1">
                            <?php
                            if ($StatusOnsiteReq == 'a') {
                                echo '<input type="submit" name="Save_finalize" value="Finalize" class="btn btn-outline-success btn-xs col-sm" onclick="return confirm(`Are you sure you want to finalize this transaction?\n您确定要完成此交易吗？ `)" />';
                            }
                            ?>
                        </div>
                    </div>
                </form>

                <br>

                <div id="pesan-sukses" class="callout callout-success"></div>

                <?php
                require_once 'Form_Proses.php';
                require_once 'FormAddDo2000.php';
                require_once 'FormDelDo2000.php';

                require_once 'FormAddDo5000.php';
                require_once 'FormDelDo5000.php';

                require_once 'FormAddDo200T.php';
                require_once 'FormDelDo200T.php';
                ?>

                <div class="row">

                    <!-- FOTO -->
                    <div class="col-sm-4 text-center">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm">
                                        <img src="<?php echo $PicPathAsset; ?>" alt="Preview" style="max-width: 100%; cursor: pointer;" data-toggle="modal" data-target="#imgModal" onclick="showImageInModal(this)">
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-sm">
                                        <img src="<?php echo $PicPathPart; ?>" alt="Preview" style="max-width: 100%; cursor: pointer;" data-toggle="modal" data-target="#imgModal" onclick="showImageInModal(this)">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm">
                        <!-- Header -->
                        <div class="row">
                            <div class="col-sm">

                                <div class="callout callout-info">
                                    <h5>HEADER INFORMATION</h5>

                                    <table class="table table-sm table-hover" style="width: 100%;">
                                        <tr>
                                            <td>Request ID</td>
                                            <td>:</td>
                                            <td><?php echo $IdOnsiteReq; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Request By</td>
                                            <td>:</td>
                                            <td><?php echo $LastUpdateBy; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Request Date</td>
                                            <td>:</td>
                                            <td><?php echo $LastUpdateDate; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Asset ID</td>
                                            <td>:</td>
                                            <td><?php echo $IdAssetProject; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Asset Name</td>
                                            <td>:</td>
                                            <td><?php echo $NmAsset; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Asset Location</td>
                                            <td>:</td>
                                            <td><?php echo $IdProjectLokasiAlat . ' - ' . $NmProjectLokasiAlat; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Request Type</td>
                                            <td>:</td>
                                            <td><?php echo $ToDoKataPakai; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Request Description</td>
                                            <td>:</td>
                                            <td><?php echo $ReqDesc; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Status</td>
                                            <td>:</td>
                                            <td><?php echo $StatusKata; ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>



                        <!-- action detail -->
                        <div class="row">
                            <div class="col-sm">
                                <div id="view"><?php include "View_ProsesRequest.php"; ?></div>
                            </div>
                        </div>
                    </div>

                </div>

                <script src="Pages/AssetManagement/OnSiteRequest/ProsesRequest/Ajax_ProsesRequest.js"></script>


        </section>

        <!-- Modal Gambar -->
        <div class="modal fade" id="imgModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                <div class="modal-content bg-transparent border-0 shadow-none">
                    <div class="modal-body text-center p-0">
                        <img id="modalImage" src="" alt="Preview" style="max-width: 100%; height: auto;" class="img-fluid rounded">
                    </div>
                </div>
            </div>
        </div>
        <script>
            function showImageInModal(img) {
                var modalImg = document.getElementById("modalImage");
                modalImg.src = img.src;
            }
        </script>

    </body>

    </html>

<?php
}
?>