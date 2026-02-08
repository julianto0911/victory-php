<?php
if (!in_array('128_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $TabWindow = $_GET['detail_1'];
    $IdTaxPphHd = $_GET['detail_2'];

    //echo 'TabWindow = ' . $TabWindow . '<br>';
    //echo 'IdTaxVatHd = ' . $IdTaxVatHd . '<br>';
?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>New Pph <?php echo $IdTaxPphHd; ?></title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    </head>

    <tbody>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6 ">
                        <h4>
                            <small class=""> VAT TRANSACTION </small><br>
                        </h4>
                    </div>
                    <div class="col-sm-6 text-right">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Tax</a></li>
                            <li class="breadcrumb-item"><a href='?page=f000' style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item"><a href='?page=f400&<?php echo ('detail_1=' . $TabWindow); ?>' style='text-decoration: none; color:aqua'>Vat Transaction</a></li>
                            <li class="breadcrumb-item active"><?php echo $IdTaxPphHd; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <!-- Overlay loading -->
                <div id="loadingOverlay" style="
                                                display: none;
                                                position: fixed;
                                                z-index: 9999;
                                                top: 0; left: 0;
                                                width: 100%; height: 100%;
                                                background-color: rgba(0,0,0,0.5);
                                                text-align: center;
                                                color: white;
                                                font-size: 1.5em;
                                                padding-top: 20%;
                                            ">
                    <div>Loading... Please Wait</div>
                </div>



                <?php
                //submit to finance
                include 'Form_SubmitToFinance.php';

                //Bupot
                //include 'Form_AddBupot.php';
                ?>



                <div id="pesan-sukses" class="callout callout-success"></div>

                <form method="POST" action="Pages/Tax/VatTransaction/TransactionList/NewTransaction/Save_all.php" autocomplete="off" id="formTransaksi">
                    <input type="text" id="IdTaxPphHd" name="IdTaxPphHd" value="<?php echo $IdTaxPphHd; ?>" readonly hidden>
                    <div id="view"><?php include "AddNew_View.php";  ?></div>
                </form>

                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        const form = document.getElementById("formTransaksi");
                        const overlay = document.getElementById("loadingOverlay");

                        form.addEventListener("submit", function() {
                            overlay.style.display = "block";
                        });
                    });
                </script>

            </div>

            <script src="Pages/Tax/VatTransaction/TransactionList/NewTransaction/Ajax_Pph.js"></script>
        </section>




    </tbody>

    </html>
<?php
}
