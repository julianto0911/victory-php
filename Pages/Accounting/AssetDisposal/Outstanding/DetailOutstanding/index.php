<?php
if (!in_array('167_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else { 

    $IdDisposalHd = $_GET['detail_1'];
    $TabWindow = $_GET['detail_2'];

    include('Function/DatePendek.php');

?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Assets Disposal | <?php echo $IdDisposalHd; ?></title>
        <style>
            .hover-row:hover {
                background-color: rgba(0, 0, 0, .075);
                /* sama persis dgn table-hover */
            }
        </style>

    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">

                    <div class="col-sm-6 ">
                        <h4>ACCOUNTING
                            <small class="text-muted">Asset Disposal</small><br>
                        </h4>

                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Accounting</a></li>
                            <li class="breadcrumb-item"><a href='?page=k000' style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item"><a href='media?page=k210&<?php echo ('detail_1=' . $TabWindow); ?>' style='text-decoration: none; color:aqua'>Assets Disposal</a></li>
                            <li class="breadcrumb-item active"><?php echo $IdDisposalHd; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <?php
                //ASSET JOURNAL
                include 'Form_AddAction.php';
                include 'Form_DelAction.php';
                include 'Form_EditAction.php';
                include 'Form_SubmitAction.php';
                include 'Form_UnsubmitAction.php';
                include 'Form_PostingAction.php';

                //Header
                include 'Form_RejectOutstanding.php';

                //tax
                include 'Form_EditTax.php';
                include 'Form_PostTax.php';

                ?>

                <input id="IdDisposalHd_view" value="<?php echo $IdDisposalHd; ?>" hidden readonly>
                <input id="TabWindow_view" value="<?php echo $TabWindow; ?>" hidden readonly>

                <div id="view"><?php include "Detail_Outstanding.php"; ?></div>
            </div>

            <script src="Pages/Accounting/AssetDisposal/Outstanding/DetailOutstanding/Ajax_Outstanding.js"></script>
        </section>

    </body>

    </html>
<?php

}
