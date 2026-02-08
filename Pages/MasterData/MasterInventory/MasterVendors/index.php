<?php
if (!in_array('14_y', $ValidasiAccess)) {
    session_destroy();
    echo ("<script>window.location = 'logout';</script>");
    exit();
}
?>

<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Master Vendors</title>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm">
                    <h5>MASTER DATA
                        <small class="text-muted">Vendors and Suppliers</small>
                    </h5>
                </div>
                <div class="col-sm">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Master Data</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Project</a></li>
                        <li class="breadcrumb-item"><a href="#" style='text-decoration: none; color:white'>Materials</a></li>
                        <li class="breadcrumb-item active">Vendors</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-sm-2">
                    <?php
                    if (in_array('14_y', $ValidasiInput)) {
                    ?>
                        <button type="button" class="btn btn-block btn-outline-info btn-xs" id="Btn_AddVendors" data-toggle="modal" data-target="#Form_AddVendors">Add New Vendor</button>
                    <?php
                    } else {
                    ?>
                        <button type="button" class="btn btn-block btn-outline-info btn-xs disabled">Add New Vendor</button>
                    <?php
                    }
                    ?>

                </div>

                <?php
                // Fetch documentations from API once for use in both Form_AddDoc and Form_DelDoc
                require_once __DIR__ . '/../../../../API/ProjectApi.php';
                $apiResponse = ProjectApi::apiGetDocumentations();
                
                $activeDocumentations = [];
                if ($apiResponse && isset($apiResponse['code']) && $apiResponse['code'] == 200 && isset($apiResponse['data'])) {
                    $documentations = $apiResponse['data'];
                    
                    // Filter active documentations and sort by name
                    foreach ($documentations as $doc) {
                        if (isset($doc['status']) && $doc['status'] == 'y') {
                            $activeDocumentations[] = $doc;
                        }
                    }
                    
                    // Sort by name
                    usort($activeDocumentations, function($a, $b) {
                        $nameA = isset($a['name']) ? $a['name'] : '';
                        $nameB = isset($b['name']) ? $b['name'] : '';
                        return strcasecmp($nameA, $nameB);
                    });
                }
                
                require_once 'Form_AddVendors.php';
                require_once 'Form_EditVendor.php';
                require_once 'Form_DeleteVendor.php';
                require_once 'Form_AddDoc.php';
                require_once 'Form_DelDoc.php';
                ?>

            </div>

            <br>

            <div id="pesan-sukses" class="callout callout-success"></div>

            <div id="view"><?php include "View_Vendors.php"; ?></div>

        </div>

        <script src="Pages/MasterData/MasterInventory/MasterVendors/Ajax_Vendors.js"></script>

    </section>
</body>

</html>