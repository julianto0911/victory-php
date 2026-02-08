<?php
if (!in_array('128_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $TabWindow = $_GET['detail_1'];
?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>PPh</title>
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
                        <h5>TAX
                            <small class="text-muted">PPh</small>
                        </h5>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Tax</a></li>
                            <li class="breadcrumb-item"><a href='?page=f000' style='text-decoration: none; color:aqua'>Dashboard</a></li>
                            <li class="breadcrumb-item active">PPH</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <div id="pesan-sukses" class="callout callout-success"></div>

                <div class="row">
                    <?php
                    ?>
                </div>

                <div class="row">
                    <div class="col-sm text-warning text-center">
                        <i class="fa-solid fa-circle-info fa-beat"></i> Transaksi yang sudah connect ke sini hanya transaksi yang berasal dari 2000(Material), 3000(Subkon), 4000(Mandor Borong), ManualBills(MVB). Sisanya sedang on progress. Mohon baca keterangan pada daily update software.
                        <br>
                        Transaksi yang muncul adalah transaksi yang tanggal invoicenya lebih besar atau sama dengan 1-Nov-2024.
                    </div>
                </div>

                <br>

                <div class="row">
                    <div class="col-sm-2">
                        <a href="media?page=f301&<?php echo ('detail_1=4'); ?>" class="btn btn-outline-warning btn-xs col-sm text-white"><i class="fa-solid fa-plus"></i> New Transaction</a>
                    </div>
                </div>

                <br>

                <div id="view"><?php include "View_Pph.php"; ?></div>
            </div>

            <script src="Pages/Tax/Ajax_Fp.js"></script>
        </section>


    </body>

    </html>





<?php
}
?>