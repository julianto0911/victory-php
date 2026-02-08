<!doctype html>
    <html>
        <head>
            <meta charset="utf-8">
            <title>Inv Matching | Validation</title>
        </head>

        <body>
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-12 text-right">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Finance</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Inv Matching</a></li>
                                <li class="breadcrumb-item active"><?php echo $IdPoHd_inv; ?></li>
                            </ol>
                        </div>
                        <div class="col-sm-6 text-left">
                            <h4>Invoice Matching</h4>
                        </div>                           
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <!-- HEADER -->
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm">
                                    <?php
                                        //info header
                                        $q2 = mysqli_query($koneksi,"SELECT
                                                                        ms_supplier.NmSupplier,
                                                                        ms_supplier.AlmtSupplier,
                                                                        tr_inv_match_hd.DueDateInvMatchHd,
                                                                        tr_inv_match_hd.Ppn,
                                                                        tr_inv_match_hd.GrandTotal,
                                                                        tr_inv_match_hd.InvoiceNo,
                                                                        tr_inv_match_hd.InvDate,
                                                                        tr_project.NmProject,
                                                                        tr_project.IdProject,
                                                                        tr_inv_match_hd.FotoInv1,
                                                                        tr_inv_match_hd.FotoInv2
                                                                    FROM
                                                                        ms_supplier,
                                                                        tr_inv_match_hd,
                                                                        tr_po_hd,
                                                                        tr_project
                                                                    WHERE
                                                                        tr_inv_match_hd.IdPoHd = tr_po_hd.IdPoHd AND
                                                                        tr_po_hd.IdSupplier = ms_supplier.IdSupplier AND
                                                                        tr_po_hd.IdProject = tr_project.IdProject
                                        
                                                                    ");
                                        $data_q2 = mysqli_fetch_array($q2);
                                        $NmSupplier = $data_q2['NmSupplier'];
                                        $AlmtSupplier = $data_q2['AlmtSupplier'];
                                        $DueDateInvMatchHd = $data_q2['DueDateInvMatchHd'];
                                        $Ppn = $data_q2['Ppn'];
                                        $GrandTotal = $data_q2['GrandTotal'];
                                        $InvoiceNo = $data_q2['InvoiceNo'];
                                        $InvDate = $data_q2['InvDate'];
                                        $NmProject = $data_q2['NmProject'];
                                        $IdProject = $data_q2['IdProject']; 
                                        $FotoInv1 = $data_q2['FotoInv1'];
                                        $FotoInv2 = $data_q2['FotoInv2'];

                                        //mengambvikl data ppn
                                        if($Ppn == 'y'){
                                            $q3 = mysqli_query($koneksi,"SELECT
                                                                                NilaiTax
                                                                            FROM
                                                                                ms_tax
                                                                            WHERE
                                                                                NmTax = 'PPN'
                                                                        ");
                                            $data_q3 = mysqli_fetch_array($q3);
                                            $NilaiTax = $data_q3['NilaiTax'];

                                            $Dpp = ceil($GrandTotal/(1+($NilaiTax/100))); 
                                            $NilaiPpn = $GrandTotal - $Dpp;
                                        }

                                        


                                    ?>
                                    <dl class="row">
                                        <dt class="col-sm-4">Doc No</dt>
                                            <dd class="col-sm-8"><?php echo $IdInvMatchHd; ?></dd>
                                        <dt class="col-sm-4">Project</dt>
                                            <dd class="col-sm-8"><?php echo $NmProject; ?></dd>
                                        <dt class="col-sm-4">Supplier</dt>
                                            <dd class="col-sm-8"><?php echo $NmSupplier; ?></dd>
                                            <dd class="col-sm-8 offset-sm-4"><?php echo $AlmtSupplier; ?></dd>
                                        <dt class="col-sm-4">Payment Due date</dt>
                                            <dd class="col-sm-8"><?php echo datetoindo($DueDateInvMatchHd); ?></dd>
                                        <dt class="col-sm-4">Document</dt>
                                            <dd class="col-sm-8"> 
                                                <a class="example-image-link" href="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $IdProject; ?>/<?php echo $FotoInv1; ?>" data-lightbox="example-set"><img  height="50px" src="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $IdProject; ?>/<?php echo $FotoInv1; ?>"/></a>
                                                <?php
                                                    if($FotoInv2 != ''){
                                                        ?>
                                                            <a class="example-image-link" href="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $IdProject; ?>/<?php echo $FotoInv2; ?>" data-lightbox="example-set"><img  height="50px" src="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $IdProject; ?>/<?php echo $FotoInv2; ?>"/></a>
                                                        <?php
                                                    }
                                                ?>
                                            </dd>
                                    </dl>
                                </div>
                                <div class="col-sm-4">
                                    <dl class="row">
                                        <dt class="col-sm-4">Inv No</dt>
                                            <dd class="col-sm-8 text-right"><?php echo $InvoiceNo; ?></dd>
                                        <dt class="col-sm-4">Inv Date</dt>
                                            <dd class="col-sm-8 text-right"><?php echo datetoindo($InvDate); ?></dd>
                                        
                                        <?php 
                                            if($Ppn == 'y'){
                                                ?>
                                                    <dt class="col-sm-4">Tax</dt>
                                                        <dd class="col-sm-8 text-right">Ppn</dd>
                                                    <dt class="col-sm-4">DPP</dt>
                                                        <dd class="col-sm-8 text-right"><?php echo number_format($Dpp,0,',','.'); ?></dd>
                                                    <dt class="col-sm-4">PPN</dt>
                                                        <dd class="col-sm-8 text-right"><?php echo number_format($NilaiPpn,0,',','.'); ?></dd>
                                                    <dt class="col-sm-4">Grand Total</dt>
                                                        <dd class="col-sm-8 text-right"><?php echo number_format($GrandTotal,0,',','.'); ?></dd>
                                                <?php
                                            }
                                            else {
                                                ?>
                                                    <dt class="col-sm-4">Tax</dt>
                                                        <dd class="col-sm-8 text-right">No Ppn</dd>
                                                    <dt class="col-sm-4">Grand Total</dt>
                                                        <dd class="col-sm-8 text-right"><?php echo number_format($GrandTotal,0,',','.'); ?></dd>
                                                <?php
                                            }
                                        ?>
                                        
                                    </dl>
                                </div>
                                <div class="col-sm-1">

                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- detail matching -->
                    <div class="card">
                        <div class="card-body">
                            <table id="example2" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Product</th>  
                                        <th class = 'text-center'>Drop Order</th>  
                                        <th colspan="2" class = 'text-center'>Purchase Order</th>
                                        <th class = 'text-center'>Good Received</th>
                                        <th colspan="2" class = 'text-center'>Invoice</th>
                                        <th class = 'text-center'>Result</th>
                                        <th class = 'text-center'>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        //mengambil detail invoice matching'
                                        $no = 1;
                                        $JumlahFullMatch = 0;
                                        $q1 = mysqli_query($koneksi,"SELECT
                                                                        tr_inv_match_dt.IdBarang AS IdBarang_inv,
                                                                        ms_inventory_barang.NmBarang,
                                                                        ms_inventory_merek.NmMsMerek,
                                                                        tr_inv_match_dt.QtyReq,
                                                                        tr_inv_match_dt.QtyPo,
                                                                        tr_inv_match_dt.QtyGr,
                                                                        tr_inv_match_dt.QtyInv,
                                                                        tr_inv_match_dt.HargaPo,
                                                                        tr_inv_match_dt.HargaInv,
                                                                        ms_item_satuan.NmMsItemSat
                                                                    FROM
                                                                        tr_inv_match_hd,
                                                                        tr_inv_match_dt,
                                                                        ms_inventory_barang,
                                                                        ms_inventory_merek,
                                                                        ms_item_satuan
                                                                    WHERE
                                                                        tr_inv_match_hd.IdInvMatchHd = tr_inv_match_dt.IdInvMatchHd AND
                                                                        tr_inv_match_hd.IdInvMatchHd = '".$IdInvMatchHd."' AND
                                                                        tr_inv_match_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                        ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                                                        ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                                                    ");

                                        while($data_q1 = mysqli_fetch_array($q1)){
                                            $IdBarang_inv = $data_q1['IdBarang_inv'];
                                            $QtyReq  = $data_q1['QtyReq'];
                                            $QtyPo  = $data_q1['QtyPo'];
                                            $HargaPo  = $data_q1['HargaPo'];
                                            $QtyGr  = $data_q1['QtyGr'];
                                            $QtyInv = $data_q1['QtyInv']; 
                                            $HargaInv = $data_q1['HargaInv']; 
                                            $NmBarang = $data_q1['NmBarang'];
                                            $NmMsMerek = $data_q1['NmMsMerek'];
                                            $NmMsItemSat = $data_q1['NmMsItemSat']; 


                                            //QTY CHECKING
                                                if($QtyReq == $QtyPo and $QtyPo == $QtyGr and $QtyGr == $QtyInv){
                                                    //qty sesuai semua
                                                    $Qty_Result = 'QtyMatch';
                                                }
                                                else {
                                                    $Qty_Result = 'QtyNotMatch';
                                                }

                                                //echo 'Qty_Result = '.$Qty_Result.'<br>';


                                            //HARGA SATUAN CHECKING
                                                if($HargaPo == $HargaInv){
                                                    $HargaSatuan_Result = 'PriceMatch';
                                                }
                                                else {
                                                    $HargaSatuan_Result = 'PriceNotMatch';
                                                }

                                                //echo 'HargaSatuan_Result = '.$HargaSatuan_Result.'<br>';



                                            //RESULT
                                                //qty dan harga sama semua
                                                if($Qty_Result == 'QtyMatch' AND $HargaSatuan_Result == 'PriceMatch'){
                                                    $FinalResult_code = 1;
                                                    $JumlahFullMatch ++;
                                                }
                                                else{
                                                    $FinalResult_code = 0;
                                                    $JumlahFullMatch --;
                                                }


                                            //TAMPIL DI TABLE
                                                //all match
                                                    if($FinalResult_code == 1){
                                                        $FinalResult_tampil = '<i class="fa-solid fa-square-check text-success"></i> <quote class="text-success"> Full Match</quote>';
                                                        $Action = '<i class="fa-solid fa-square-check text-success"></i> <quote class="text-success"> Book to system</quote>';
                                                    }
                                                    else if($FinalResult_code == 0){
                                                        $FinalResult_tampil = '<i class="fa-solid fa-square-xmark text-danger"></i> <quote class="text-danger"> Mismatch</quote>';
                                                        $Action = '<i class="fa-solid fa-square-xmark text-danger"></i> <quote class="text-danger"> Need to revise</quote>';
                                                    }
                                                
                                            ?>
                                                <tr>
                                                    <td><?php echo $no; ?></td>
                                                    <td>
                                                        <quote class="text-muted"><?php echo $IdBarang_inv; ?></quote>
                                                        <br>
                                                        <quote><?php echo $NmMsMerek.' - '.$NmBarang; ?></quote>
                                                    </td>
                                                    <td class = 'text-right'><?php echo number_format($QtyReq,2,',','.').' <br> <quote class="text-muted">/'.$NmMsItemSat.'</quote>'; ?></td>
                                                    <td class= 'text-right'><?php echo number_format($QtyPo,2,',','.').' <br> <quote class="text-muted">/'.$NmMsItemSat.'</quote>'; ?></td>
                                                    <td class= 'text-right'><?php echo number_format($HargaPo,2,',','.').' <br> <quote class="text-muted">/Rupiah</quote>'; ?></td>
                                                    <td class= 'text-right'><?php echo number_format($QtyGr,2,',','.').' <br> <quote class="text-muted">/'.$NmMsItemSat.'</quote>'; ?></td>
                                                    <td class= 'text-right'><?php echo number_format($QtyInv,2,',','.').' <br> <quote class="text-muted">/'.$NmMsItemSat.'</quote>'; ?></td>
                                                    <td class= 'text-right'><?php echo number_format($HargaInv,2,',','.').' <br> <quote class="text-muted">/Rupiah</quote>'; ?></td>
                                                    <td class = 'text-center align-middle'>
                                                        <?php echo $FinalResult_tampil; ?>
                                                    </td>
                                                    <td  class = 'text-center align-middle'>
                                                        <?php echo $Action; ?>
                                                    </td>
                                                </tr>
                                            <?php
                                            $no++;
                                        }                                      
                                    ?>    
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>


                    <!-- button -->
                    <a href="javascript:history.back()" rel="noopener" class="btn btn-default col-1 float-left"><i class="fa-solid fa-backward"></i> Back</a>

                    <?php
                        if(($no-1) == $JumlahFullMatch){
                            ?>
                                <form action="media?page=d103" method="post" autocomplete="off">
                                    <div class="row justify-content-end">
                                        <div class="col-sm-2">
                                            <input type="text" id="IdInvMatchHd" name="IdInvMatchHd" value="<?php echo $IdInvMatchHd; ?>" readonly hidden>
                                            <input type="text" id="FinalResult_code" name="FinalResult_code" value="<?php echo $FinalResult_code; ?>" readonly hidden>
                                            <input type="text" id="IdPoHd_inv" name="IdPoHd_inv" value="<?php echo $IdPoHd_inv; ?>" readonly hidden>
                                            <input type="number" value="<?php echo $no-1; ?>" id="JumlahDataBarang" name="JumlahDataBarang" readonly hidden>
                                            <input type="number" value="<?php echo $JumlahFullMatch; ?>" id="JumlahFullMatch" name="JumlahFullMatch" readonly hidden>
                                            <input type="number" value="<?php echo $IdProject; ?>" id="IdProject" name="IdProject" readonly hidden>
                                            <input type="submit" name="bttn_StartMatcing3" value="Book To System" class='btn btn-success btn-solid col-12'/>
                                        </div>
                                    </div>
                                </form>
                            <?php
                        }
                        else {
                            ?>
                                <div class="row justify-content-end">
                                    <div class="col-sm-2">
                                        <input value="Book To System" class='btn btn-success btn-outline-success col-12 disabled'/>
                                    </div>
                                </div>
                            <?php
                        }
                    ?>
                </div>
            </section>
        </body>
    </html>