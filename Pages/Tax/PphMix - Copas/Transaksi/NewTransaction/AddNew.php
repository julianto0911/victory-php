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

    //echo 'StatusTaxPphHd_Dba = ' . $StatusTaxPphHd_Dba . '<br>';
    //echo 'TaxPeriode_Dba = ' . $TaxPeriode_Dba . '<br>';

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
                            <small class=""> PPH TRANSACTION </small><br>
                        </h4>
                    </div>
                    <div class="col-sm-6 text-right">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Tax</a></li>
                            <li class="breadcrumb-item"><a href='?page=f000' style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item"><a href='?page=f300&<?php echo ('detail_1=' . $TabWindow); ?>' style='text-decoration: none; color:aqua'>PPH</a></li>
                            <li class="breadcrumb-item active"><?php echo $IdTaxPphHd; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <?php
                //submit to finance
                include 'Form_SubmitToFinance.php';

                //Bupot
                include 'Form_AddBupot.php';
                ?>

                <div id="pesan-sukses" class="callout callout-success"></div>

                <form method="POST" action="Pages/Tax/PphMix/Transaksi/NewTransaction/Save_all.php" autocomplete="off">
                    <input type="text" id="IdTaxPphHd" name="IdTaxPphHd" value="<?php echo $IdTaxPphHd; ?>" readonly hidden>
                    <div id="view"><?php include "AddNew_View.php";  ?></div>
                </form>

            </div>

            <script src="Pages/Tax/PphMix/Transaksi/NewTransaction/Ajax_Pph.js"></script>
        </section>
    </tbody>

    </html>

    <!-- submit to finance -->
    <script>
        function SubmitToFinance() {
            $("#PesanError_SubmitToFinance, #BtnReset_SubmitToFinance, #Loading_SubmitToFinance").hide();
            $("#ModalTitle_SubmitToFinance").html("Submit to Finance");
            $('#Form_SubmitToFinance').modal({
                backdrop: 'static',
                keyboard: false
            });

            var IdTaxPphHd = $("#IdTaxPphHd").val();
            $("#IdTaxPphHd_FormAdd").val(IdTaxPphHd).attr("readonly", "readonly");

            var TotalPajak_Default = $("#TotalPajak_Default").val();
            $("#TotalPajak_FormAdd").val(TotalPajak_Default).attr("readonly", "readonly");


        }
    </script>
<?php
}
