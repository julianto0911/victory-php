
<?php
    if(!in_array('12',$IdMenu)){
        session_destroy();
        echo("<script>window.location = 'home?page=auth&0002';</script>");
        exit();
    }
    else {
        $IdPoHd = $_GET['detail_1'];
        //echo 'IdPoHd = '.$IdPoHd.'<br>';

        //mengambil detaail PO
        $q1 = mysqli_query($koneksi,"SELECT
                                            ms_supplier.NmSupplier,
                                            tr_po_hd.TglPoHd,
                                            ms_coa_project_hd.NmMsCoaProjectHd,
                                            tr_project.NmProject,
                                            tr_po_hd.Ppn,
                                            ms_payment_term.NmPaymentTerm,
                                            tr_po_hd.ApprovedBy,
                                            tr_po_hd.ApprovedDate,
                                            tr_po_hd.IdProject
                                        FROM
                                            tr_po_hd,
                                            ms_supplier,
                                            tr_project,
                                            ms_coa_project_hd,
                                            ms_payment_term
                                        WHERE
                                            tr_po_hd.IdPoHd = '".$IdPoHd."' AND
                                            tr_po_hd.IdSupplier = ms_supplier.IdSupplier AND
                                            tr_po_hd.IdProject = tr_project.IdProject AND
                                            tr_po_hd.KdMsCoaProjectHd = ms_coa_project_hd.KdMsCoaProjectHd AND
                                            tr_po_hd.IdPaymentTerm = ms_payment_term.IdPaymentTerm






        
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $NmSupplier = $data_q1['NmSupplier'];
        $TglPoHd  = $data_q1['TglPoHd'];
        $NmProject  = $data_q1['NmProject'];
        $NmMsCoaProjectHd  = $data_q1['NmMsCoaProjectHd'];
        $Ppn  = $data_q1['Ppn'];
        $NmPaymentTerm = $data_q1['NmPaymentTerm'];
        $ApprovedBy = $data_q1['ApprovedBy'];
        $ApprovedDate = $data_q1['ApprovedDate'];
        $IdProject = $data_q1['IdProject'];

        ?>
            <!doctype html>
                <html>

                    <head>
                        <meta charset="utf-8">
                        <title>Inv Matching | <?php echo $IdPoHd; ?></title>
                        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
                    </head>

                    <body>
                        <section class="content-header">
                            <div class="container-fluid">
                                <div class="row mb-2">
                                    <div class="col-sm-12 text-right">
                                        <ol class="breadcrumb float-sm-right">
                                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Finance</a></li>
                                            <li class="breadcrumb-item"><a href='media?page=d100'>Inv Matching</a></li>
                                            <li class="breadcrumb-item active"><?php echo $IdPoHd; ?></li>
                                        </ol>
                                    </div>
                                    <div class="col-sm-6 text-left">
                                        <h4>Invoice Matching</h4>
                                    </div>                           
                                </div>

                                <div class="row">
                                    <div class="col-sm"><i class="fa-solid fa-hotel"></i> <?php echo $NmProject; ?></div>
                                    <div class="col-sm"><i class="fa-solid fa-hill-avalanche"></i> <?php echo ucfirst(strtolower($NmMsCoaProjectHd)); ?> Order</div>
                                    <div class="col-sm"><i class="fa-solid fa-hashtag"></i> <?php echo $IdPoHd; ?></div>
                                    <div class="col-sm"><i class="fa-solid fa-truck"></i> <?php echo $NmSupplier; ?></div>
                                </div>

                                <br>

                            </div>
                        </section>

                        <section class="content">
                            <div class="container-fluid">

                                <?php 
                                    //require_once 'Form_AddUser.php'; 
                                ?>

                                

                                <div id="pesan-sukses" class="callout callout-success"></div>

                                <div id="view"><?php include "View_StartMatching.php"; ?></div>

                            </div>

                            <script src="Pages/Finance/Pembayaran/InvoiceMatching/StartMatching/Ajax_StartMatching.js"></script>

                        </section>
                    </body>
                </html>
        <?php
    }
?>
