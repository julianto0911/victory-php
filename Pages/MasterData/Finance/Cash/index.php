<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ms Cash</title>
</head>

<body>
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">

                <div class="col-sm-6 ">
                    <h4>Master Data
                        <small class="text-muted">Master Cash</small><br>
                    </h4>

                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none;'><i class="fa-solid fa-house"></i></a></li>
                        <li class="breadcrumb-item"><a style='text-decoration: none;'>Master Data</a></li>
                        <li class="breadcrumb-item"><a style='text-decoration: none;'>Finance</a></li>
                        <li class="breadcrumb-item active">Master Cash</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <?php
    if (!in_array('174_y', $ValidasiAccess)) {
        echo '<div class="error-content text-center">';
        echo '<br><br>';
        echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
        echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
        echo '</div>';
    } else {
    ?>
        <section class="content">
            <div class="container-fluid">
                <div class="row form-group">
                    <?php
                    include 'Form_AddCash.php';
                    include 'Form_EditCash.php';
                    include 'Form_DelCash.php';
                    ?>

                    <div class="col-2">
                        <button type="button" class="btn btn-block btn-xs btn-primary" id="Btn_Add" data-toggle="modal" data-target="#Form_Add">Add New</button>
                    </div>
                </div>

                <div id="view"><?php include "View_Cash.php"; ?></div>
            </div>

            <script src="Pages/MasterData/Finance/Cash/Ajax_Cash.js"></script>
        </section>

    <?php
    }
    ?>


</body>

</html>