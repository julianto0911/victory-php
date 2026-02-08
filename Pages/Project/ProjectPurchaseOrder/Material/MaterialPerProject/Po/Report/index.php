<?php
    if(!in_array('10_y',$ValidasiAccess)){
        session_destroy();
        echo("<script>window.location = 'logout';</script>");
        exit();
    }
    else {
        $IdProject = $_GET['detail_1'];
        $IdPoHd = $_GET['detail_2'];
        $TabWindow = $_GET['detail_3'];

        $q1 = mysqli_query($koneksi,"SELECT
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        tr_po_hd.TglPoHd,
                                        tr_po_hd.CatatanPoHd,
                                        tr_po_hd.Ppn,
                                        tr_po_hd.GrandTotalPoHd,
                                        ms_supplier.NmSupplier,
                                        ms_supplier.AlmtSupplier,
                                        ms_supplier.OfficeTelp,
                                        ms_supplier.Pic,
                                        ms_supplier.PicContact,
                                        ms_payment_term.NmPaymentTerm
                                    FROM
                                       tr_po_hd,
                                       tr_project,
                                       ms_supplier,
                                       ms_payment_term
                                    WHERE
                                        tr_po_hd.IdPoHd = '".$IdPoHd."' AND
                                        tr_po_hd.ShipTo =  tr_project.IdProject AND
                                        tr_po_hd.IdSupplier = ms_supplier.IdSupplier AND
                                        tr_po_hd.IdPaymentTerm = ms_payment_term.IdPaymentTerm
        
                                    ");
        $data_q1 = mysqli_fetch_array($q1);
        $TglPoHd = $data_q1['TglPoHd'];
        $NmSupplier = $data_q1['NmSupplier']; 
        $AlmtSupplier = $data_q1['AlmtSupplier'];  
        $OfficeTelp  = $data_q1['OfficeTelp']; 
        $Pic  = $data_q1['Pic']; 
        $PicContact  = $data_q1['PicContact']; 
        $NmProject = $data_q1['NmProject']; 
        $AlmtProject = $data_q1['AlmtProject']; 
        $NmPaymentTerm = $data_q1['NmPaymentTerm']; 
        $CatatanPoHd = $data_q1['CatatanPoHd'];  
        $Ppn = $data_q1['Ppn'];
        $GrandTotalPoHd = $data_q1['GrandTotalPoHd'];

        if($Ppn == 'y'){
            $q2 = mysqli_query($koneksi, "SELECT NilaiTax FROM ms_tax WHERE NmTax = 'PPN' AND StatusTax = 'y'");
            $data_q2 = mysqli_fetch_array($q2);
            $NilaiTax = $data_q2['NilaiTax'];

            $Dpp = ceil($GrandTotalPoHd/(1+($NilaiTax/100)));
            $NilaiPpn = $GrandTotalPoHd - $Dpp;



            


        }
        else {
            $Dpp = $GrandTotalPoHd;
            $NilaiPpn = 0;
        }


        ?>
            <!doctype html>
            <html>
                <head>
                    <meta charset="utf-8">
                    <title>PO | <?php echo $IdPoHd; ?></title>
                    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
                </head>
                <body>
                    <section class="content-header">
                        <div class="container-fluid">
                            <div class="row mb-2">
                                <div class="col-sm-12 text-right">
                                    <ol class="breadcrumb float-sm-right">
                                        <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Project</a></li>
                                        <li class="breadcrumb-item"><a href='media?page=c211&<?php echo ('detail_1='.$IdProject); ?>'>Ho Side</a></li>
                                        <li class="breadcrumb-item active">Report</li>
                                    </ol>
                                </div>
                                <div class="col-sm-6 text-left">
                                    <h5>PURCHASE ORDER</h5>
                                </div>                           
                            </div>
                        </div>
                    </section>

                    <section class="content">
                        <div class="container-fluid">
                            <div class="invoice p-3 mb-3">
                                <div class="row">
                                    <div class="col-4">
                                        <img src="<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="50%">
                                    </div>
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="col-12 text-right">
                                                <h1 class="display-4 text-bold">Purchase order</h1>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="row">
                                            <div class="col-6">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Purchase order no :
                                            </div>
                                            <div class="col-3 text-right">
                                                <?php echo $IdPoHd; ?>
                                            </div>
                                        </div>
                                                    
                                        <div class="row">
                                            <div class="col-6">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Order Date :
                                            </div>
                                            <div class="col-3 text-right">
                                                <?php echo datetoindo($TglPoHd); ?>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-6">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Status :
                                            </div>
                                            <div class="col-3 text-right">
                                                Release
                                            </div>
                                        </div>
                                    </div>   
                                </div>

                                <br><br>

                                <div class="row invoice-info">
                                    <div class="col-sm-4 invoice-col">
                                        From
                                        <address>
                                            <strong>PT VICTORY UTAMA KARYA</strong><br>
                                            Jl Prof Dr Latumeten No 33. Seasons City Unit SH/A No. 19 - 20. Jakarta Barat, 11320<br>
                                            Phone: (021) 296-18073<br>
                                            Email: office@victoryutamakarya.com
                                        </address>
                                    </div>

                                    <div class="col-sm-4 invoice-col">
                                        To
                                        <address>
                                            <strong><?php echo $NmSupplier; ?></strong><br>
                                            <?php echo $AlmtSupplier; ?><br>
                                            Phone: <?php echo $OfficeTelp; ?><br>
                                            Pic: <?php echo $Pic.' ( '.$PicContact.' )'; ?>
                                        </address>
                                    </div>

                                    <div class="col-sm-4 invoice-col">
                                        Ship to
                                        <address>
                                            <strong><?php echo $NmProject; ?></strong><br>
                                            <?php echo $AlmtProject; ?>
                                        </address>
                                    </div>
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col-12 table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr style="background-color: #08204d;">
                                                    <th>No</th>
                                                    <th>Code</th>
                                                    <th>Product</th>
                                                    <th>Unit</th>
                                                    <th class = 'text-right'>Qty</th>
                                                    <th class = 'text-right'>Unit Price</th>
                                                    <th class = 'text-right'>Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $no = 1;
                                                    $Subtotal_bruto = 0;
                                                    $q2 = mysqli_query($koneksi,"SELECT
                                                                                    tr_po_dt.IdBarang,
                                                                                    ms_inventory_barang.NmBarang,
                                                                                    ms_item_satuan.NmMsItemSat,
                                                                                    tr_po_dt.QtyOrder,
                                                                                    tr_po_dt.HargaSatuan,
                                                                                    tr_po_dt.Subtotal
                                                                                FROM
                                                                                    tr_po_dt,
                                                                                    ms_inventory_barang,
                                                                                    ms_item_satuan
                                                                                WHERE
                                                                                    tr_po_dt.IdPoHd = '".$IdPoHd."' AND
                                                                                    tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                                    ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat

                                                    
                                                                                ");
                                                    while($data_q2 = mysqli_fetch_array($q2)){
                                                        $IdBarang = $data_q2['IdBarang'];
                                                        $NmBarang = $data_q2['NmBarang'];
                                                        $NmMsItemSat = $data_q2['NmMsItemSat']; 
                                                        $QtyOrder = $data_q2['QtyOrder']; 
                                                        $HargaSatuan = $data_q2['HargaSatuan']; 
                                                        $Subtotal = $data_q2['Subtotal']; 

                                                        $Subtotal_bruto = $Subtotal_bruto + $Subtotal; 

                                                    
                                                        ?>
                                                            <tr>
                                                                <td><?php echo $no; ?></td>
                                                                <td><?php echo $IdBarang; ?></td>
                                                                <td><?php echo $NmBarang; ?></td>
                                                                <td><?php echo $NmMsItemSat; ?></td>
                                                                <td class = 'text-right'><?php echo number_format($QtyOrder,0,',','.'); ?></td>
                                                                <td class = 'text-right'><?php echo number_format($HargaSatuan,0,',','.'); ?></td>
                                                                <td class = 'text-right'><?php echo number_format($Subtotal,0,',','.'); ?></td>
                                                            </tr>
                                                        <?php
                                                        $no++;
                                                    }
                                                ?>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col-6">
                                        <div class="row">
                                            <div class="col-12">
                                                <h6 class="text-bold">Comments or Special Instructions</h6>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                Payment Term : 
                                                <?php echo $NmPaymentTerm; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                Other : 
                                                <?php echo $CatatanPoHd; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="table-responsive" >
                                            <table class="table">
                                                <tr>
                                                    <td style="width:50%">Subtotal:</td>
                                                    <td class = 'text-right'><?php echo number_format($Dpp,0,',','.'); ?></td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <?php
                                                            if($Ppn == 'y'){
                                                                echo 'Vat ( '.$NilaiTax.' % )';
                                                            }
                                                            else{
                                                                echo 'Vat 0 %';
                                                            }
                                                        ?>
                                                    </td>
                                                    <td class = 'text-right'><?php echo number_format($NilaiPpn,0,',','.'); ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Total:</td>
                                                    <td class = 'text-right'><?php echo number_format($GrandTotalPoHd,0,',','.'); ?></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <br>

                                <div class="row align-items-end">
                                    <div class="col-sm text-left">
                                        <br>
                                        <img src="../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFile; ?>" width="150px">
                                        <br>
                                        <b><?php echo ucwords($NamaYangApprove); ?></b><br><i>Director</i>
                                    </div>
                                    <div class="col-sm text-right">
                                        <img src="Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdPoHd; ?>">
                                        <br>
                                        Print @ <br><?php echo date('l, d-m-Y  H:i:s'); ?> 
                                    </div>
                                </div>

                              

                                <br><br>

                                <div class="row no-print">
                                    <div class="col-12">
                                        <a href="../../../../../VictoryUtamaKarya/Pages/Project/ProjectPurchaseOrder/HoSide/HoSideDetail/Report/PoReportPrint?<?php echo ('detail_1='.$IdProject.'&detail_2='.$KdMsCoaProjectHd.'&detail_3='.$IdPoHd); ?>" rel="noopener" target="_blank" class="btn btn-default col-1 float-right"><i class="fas fa-print"></i> Print</a>
                                        <a href="media?page=c211&<?php echo ('detail_1='.$IdProject); ?>" rel="noopener" class="btn btn-default col-1 float-left"><i class="fa-solid fa-backward"></i> Back</a>
                                        
                                        <!--
                                        <button type="button" class="btn btn-primary float-right col-1" style="margin-right: 5px;">
                                            <i class="fas fa-download"></i> Generate PDF
                                        </button>
                                        -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </body>
            </html>
        <?php
    }
?>