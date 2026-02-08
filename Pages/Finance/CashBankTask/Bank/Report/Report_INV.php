<?php
    $q1 = mysqli_query($koneksi,"SELECT
                                    ms_customer.NmCustomer,
                                    ms_customer.AlmtCust
                                FROM
                                    tr_finance_invoicing,
                                    tr_project,
                                    ms_customer
                                WHERE
                                    tr_finance_invoicing.IdProject = tr_project.IdProject AND
                                    tr_project.IdCustomer = ms_customer.IdCustomer AND
                                    tr_finance_invoicing.IdInv = '".$IdReferensi."'
                                ");
    $data_q1 = mysqli_fetch_array($q1);
    $NmCustomer = $data_q1['NmCustomer'];
    $AlmtCust = $data_q1['AlmtCust'];


?>


<!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Receipt | <?php echo $IdTrCashBankHd; ?></title>

            <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
            <link rel="stylesheet" href="../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
            <link rel="stylesheet" href="../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
            <link rel="stylesheet" href="../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
            <script src="../../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>

            <style>
                @media print {
                    .table th { 
                        background-color: #08204d !important;
                        -webkit-print-color-adjust: exact;
                    } 
                }
            </style>

            <!-- kertas print -->
                <style media="print">
                    @page {
                        size: auto;
                    }
                </style>
        </head>
            <tbody>
                <div class="wrapper">
                    <section class="invoice" style="padding: 0.5em;">
                        <div class="row">
                            <div class="col-4">
                                <img src="../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                            </div>
                            <div class="col-8">
                                <div class="row">
                                    <div class="col-12 text-right">
                                        <h3 class= "text-bold">KWITANSI / RECEIPT</h3>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-5">

                                    </div>
                                    <div class="col-sm text-muted">
                                        
                                    </div>
                                    <div class="col-6 text-right">
                                        <?php echo 'KWT/'.$IdTrCashBankHd; ?>
                                    </div>
                                </div>                                       
                            </div>
                        </div>

                        <br><br>
                        

                        <div class="row">
                            <div class="col-sm">
                                <div class="card border border-primary">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <i>Telah terima dari</i>
                                            </div>
                                            <div class="col-sm-1 text-right">
                                                :
                                            </div>
                                            <div class="col-sm text-bold">
                                                <?php echo strtoupper($NmCustomer); ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-3">
                                                
                                            </div>
                                            <div class="col-sm-1 text-right">
                                                
                                            </div>
                                            <div class="col-sm">
                                                <?php echo ucwords(strtolower($AlmtCust)); ?>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <i>Uang Sejumlah</i>
                                            </div>
                                            <div class="col-sm-1 text-right">
                                                :
                                            </div>
                                            <div class="col-sm">
                                                <?php echo ucwords(terbilang(($TotalCashBank))); ?>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <i>Untuk Pembayaran</i>
                                            </div>
                                            <div class="col-sm-1 text-right">
                                                :
                                            </div>
                                            <div class="col-sm">
                                                <?php echo 'Invoice No '.$IdReferensi;  ?>
                                            </div>
                                        </div>
                                        <br><br>

                                        <div class="row">
                                            <div class="col-sm-4">
                                                <input type="text" class="form-control form-control-lg text-bold text-center" value="Rp. <?php echo number_format($TotalCashBank,0,',','.'); ?>" readonly>        
                                            </div>
                                            <div class="col-sm-3">
                                            </div>
                                            
                                            <div class="col-sm align-middle text-center">
                                                <?php echo 'Jakarta, '.datetoindo($ApproveDate); ?> 
                                            </div>
                                        </div>

                                        <br><br><br>

                                        <div class="row">
                                            <div class="col-sm-4">
                                            </div>
                                            <div class="col-sm-3">
                                            </div>
                                            
                                            <div class="col-sm align-middle text-center">
                                                <b><u><?php echo ucwords($NamaYangApprove); ?></u></b><br>
                                                Director
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>









                    </section>
                </div>
            </tbody>
    </html>