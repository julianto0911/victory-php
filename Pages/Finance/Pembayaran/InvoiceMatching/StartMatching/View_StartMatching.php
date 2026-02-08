<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Untitled Document</title>
    <style>
        .custom-file-label {
        height: 30px;
        }
    </style>
</head>

<body>
    <div class="row">
        <!-- DROP ORDER -->
            <div class='col-sm'>
                <div class="card card-row card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Drop Order</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                <i class="fas fa-expand"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row" style="height: 30rem;">
                            <div class="col-sm">
                                <dl class="row">
                                    <dt class="col-sm-4"> &nbsp;</dt>
                                        <dd class="col-sm-8"> &nbsp;</dd>
                                    <dt class="col-sm-4"> &nbsp;</dt>
                                        <dd class="col-sm-8"> &nbsp;</dd>        
                                    <dt class="col-sm-4"> &nbsp;</dt>
                                        <dd class="col-sm-8"> &nbsp;</dd> 
                                    <dt class="col-sm-4"> &nbsp;</dt>
                                        <dd class="col-sm-8"> &nbsp;</dd>  
                                    <dt class="col-sm-4"> &nbsp;</dt>
                                        <dd class="col-sm-8"> &nbsp;</dd>                                                                 
                                </dl>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <table class="table table-hover">
                                    <tbody>
                                        <?php
                                            //mengambil detrauil barang yang direquest sesuai po
                                            $q2 = mysqli_query($koneksi,"SELECT
                                                                            tr_po_request_dt.IdBarang  AS IdBarang_Req,
                                                                            tr_po_request_dt.IdPoReqDt,
                                                                            tr_po_request_dt.TglPoReq,
                                                                            ms_inventory_barang.NmBarang,
                                                                            ms_inventory_merek.NmMsMerek,
                                                                            tr_po_request_dt.ApprovedBy,
                                                                            tr_po_request_dt.ApproveDate,
                                                                            tr_po_request_dt.QtyPoReq,
                                                                            ms_item_satuan.NmMsItemSat
                                                                        FROM
                                                                            tr_po_request_dt,
                                                                            ms_inventory_barang,
                                                                            ms_inventory_merek,
                                                                            ms_item_satuan
                                                                        WHERE
                                                                            tr_po_request_dt.IdPoHd = '".$IdPoHd."' AND
                                                                            tr_po_request_dt.StatusPoReq = 'd' AND
                                                                            tr_po_request_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                            ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                                                            ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                                                            tr_po_request_dt.IdProject = '".$IdProject."'
                                                                        ORDER BY
                                                                            tr_po_request_dt.IdBarang
                                                                        ");
                                            while($data_q2 = mysqli_fetch_array($q2)){
                                                $IdBarang_Req = $data_q2['IdBarang_Req'];
                                                $IdPoReqDt  = $data_q2['IdPoReqDt'];
                                                $TglPoReq  = $data_q2['TglPoReq'];
                                                $NmBarang_Req = $data_q2['NmBarang'];
                                                $NmMsMerek_Req  = $data_q2['NmMsMerek'];
                                                $ApprovedBy  = $data_q2['ApprovedBy'];
                                                $QtyPoReq  = $data_q2['QtyPoReq'];
                                                $NmMsItemSat = $data_q2['NmMsItemSat'];
                                                $ApproveDate = $data_q2['ApproveDate'];

                                                ?>
                                                    <tr style="height: 200px;">
                                                        <td>
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <i class="fa-solid fa-play text-primary"></i> &nbsp;  <quote class="text-muted"><?php echo $IdBarang_Req; ?></quote><br>                                                                                                    
                                                                </div>
                                                                <div class="col-6 text-right">
                                                                    <quote class="text-muted ">DO # <?php echo $IdPoReqDt; ?></quote>
                                                                </div>
                                                                             
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <quote class="text-bold"><?php echo $NmMsMerek_Req.' - '.$NmBarang_Req; ?></quote> 
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm">
                                                                    Request : <?php echo number_format($QtyPoReq,0,',','.'); ?> <?php echo $NmMsItemSat; ?>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm">
                                                                    <quote class='text-muted'>Approved By : <?php echo $ApprovedBy.' @ '.$ApproveDate; ?></quote>
                                                                </div>
                                                            </div>


                                                        </td>
                                                    </tr>
                                                <?php
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>




                    </div>
                </div>
            </div>

        <!-- PURCHASE ORDER -->
            <div class='col-sm'>
                <div class="card card-row card-danger">
                    <div class="card-header">
                        <h3 class="card-title">Purchase Order</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                <i class="fas fa-expand"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row" style="height: 30rem;">
                            <div class="col-sm">
                                <dl class="row">
                                    <dt class="col-sm-4">PO Doc No</dt>
                                        <dd class="col-sm-8"><?php echo $IdPoHd; ?></dd>
                                    <dt class="col-sm-4">PO Date</dt>
                                        <dd class="col-sm-8"><?php echo datetoindo($TglPoHd); ?></dd>
                                    <dt class="col-sm-4">Tax</dt>
                                        <?php
                                            if($Ppn == 'y'){
                                                $Ppn_Tampil = 'Yes';
                                            }
                                            else {
                                                $Ppn_Tampil = 'No';
                                            }
                                        ?>
                                        <dd class="col-sm-8"><?php echo $Ppn_Tampil; ?></dd>
                                    <dt class="col-sm-4">Payment Term</dt>
                                        <dd class="col-sm-8"><?php echo $NmPaymentTerm; ?></dd>
                                    <dt class="col-sm-4">Approval</dt>
                                        <dd class="col-sm-8"><?php echo $ApprovedBy.' @ '.$ApprovedDate; ?></dd>
                                </dl>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm">
                                <table class="table table-hover">
                                    <tbody>
                                        <?php
                                            //megambil detail barang dalam pesanan
                                            $GrandTotal_po = 0;
                                            $q3 = mysqli_query($koneksi,"SELECT
                                                                            tr_po_dt.IdBarang AS IdBarang_Po,
                                                                            tr_po_dt.IdPoDt,
                                                                            ms_inventory_barang.NmBarang,
                                                                            ms_inventory_merek.NmMsMerek,
                                                                            tr_po_dt.QtyOrder,
                                                                            tr_po_dt.HargaSatuan,
                                                                            tr_po_dt.Subtotal,
                                                                            ms_item_satuan.NmMsItemSat
                                                                        FROM
                                                                            tr_po_dt,
                                                                            ms_inventory_barang,
                                                                            ms_inventory_merek,
                                                                            ms_item_satuan
                                                                        WHERE
                                                                            tr_po_dt.IdPoHd = '".$IdPoHd."' AND
                                                                            tr_po_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                            ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                                                            ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                                                            tr_po_dt.StatusPoDt = 'c'
                                                                        ORDER BY
                                                                            tr_po_dt.IdBarang
                                                                        ");
                                            while($data_q3 = mysqli_fetch_array($q3)){
                                                $IdBarang_Po = $data_q3['IdBarang_Po'];
                                                $IdPoDt_po  = $data_q3['IdPoDt'];
                                                $NmBarang_po = $data_q3['NmBarang'];
                                                $NmMsMerek_po = $data_q3['NmMsMerek'];

                                                $QtyOrder_po = $data_q3['QtyOrder'];
                                                $HargaSatuan_po = $data_q3['HargaSatuan'];
                                                $Subtotal_po = $data_q3['Subtotal'];

                                                $NmMsItemSat_po = $data_q3['NmMsItemSat'];

                                                $GrandTotal_po = $GrandTotal_po+$Subtotal_po;

                                                ?>
                                                    <tr style="height: 200px;">
                                                        <td>
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <i class="fa-solid fa-play text-danger"></i> &nbsp;  <quote class="text-muted"><?php echo $IdBarang_Po; ?></quote>                                                  
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <quote class="text-bold"><?php echo $NmMsMerek_po.' - '.$NmBarang_po; ?></quote>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm">
                                                                    <?php echo number_format($QtyOrder_po,2,',','.').' '.$NmMsItemSat_po; ?>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm">
                                                                    <?php echo 'Rp. '.number_format($HargaSatuan_po,2,',','.'); ?>
                                                                </div>
                                                                <div class="col-sm text-right">
                                                                    <?php echo 'Rp. '.number_format($Subtotal_po,2,',','.'); ?>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        
        <!-- GOOD RECEIVING -->
            <div class='col-sm'>
                <div class="card card-row card-warning">
                    <div class="card-header">
                        <h3 class="card-title">Good Received</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                <i class="fas fa-expand"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row" style="height: 30rem;">
                            <div class="col-sm">
                                <?php
                                    //mengambil GR
                                    $q12 = mysqli_query($koneksi,"SELECT
                                                                       tr_gr_hd.IdGrHd,
                                                                       tr_gr_hd.TglGrHd,
                                                                       tr_gr_hd.PostingBy AS PostingBy_gr,
                                                                       tr_gr_hd.PostingDate AS PostingDate_gr,
                                                                       tr_gr_hd.Doc1, 
                                                                       tr_gr_hd.Doc2,
                                                                       tr_gr_hd.Doc3
                                                                    FROM
                                                                        tr_gr_hd
                                                                    WHERE
                                                                        tr_gr_hd.IdPoHd = '".$IdPoHd."'
                                    
                                                                ");
                                    while($data_q12 = mysqli_fetch_array($q12)){
                                        $IdGrHd = $data_q12['IdGrHd'];
                                        $TglGrHd = $data_q12['TglGrHd'];
                                        $PostingBy_gr = $data_q12['PostingBy_gr'];
                                        $PostingDate_gr = $data_q12['PostingDate_gr'];
                                        $Doc1 = $data_q12['Doc1'];
                                        $Doc2 = $data_q12['Doc2'];
                                        $Doc3 = $data_q12['Doc3'];

                                        ?>
                                            <dl class="row">
                                                <dt class="col-sm-4">GR Doc No</dt>
                                                    <dd class="col-sm-8"><?php echo $IdGrHd; ?> - <?php echo datetoindo($TglGrHd); ?></dd>
                                                <dt class="col-sm-4">Posting By</dt>
                                                    <dd class="col-sm-8"><?php echo $PostingBy_gr.' @ '.$PostingDate_gr; ?></dd>
                                                <dt class="col-sm-4">Document</dt>
                                                    <dd class="col-sm-8">
                                                        <div class="row">
                                                            <div class="col-sm">
                                                                <a class="example-image-link" href="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $IdProject; ?>/<?php echo $Doc1; ?>" data-lightbox="example-set"><img  height="50px" src="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $IdProject; ?>/<?php echo $Doc1; ?>"/></a>
                                                            </div>
                                                            <?php
                                                                if($Doc2 != ''){
                                                                    ?>
                                                                        <div class="col-sm">
                                                                            <a class="example-image-link" href="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $IdProject; ?>/<?php echo $Doc2; ?>" data-lightbox="example-set"><img  height="50px" src="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $IdProject; ?>/<?php echo $Doc2; ?>"/></a>
                                                                        </div>
                                                                    <?php
                                                                }
                                                                if($Doc3 != ''){
                                                                    ?>
                                                                        <div class="col-sm">
                                                                            <a class="example-image-link" href="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $IdProject; ?>/<?php echo $Doc3; ?>" data-lightbox="example-set"><img  height="50px" src="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $IdProject; ?>/<?php echo $Doc3; ?>"/></a>
                                                                        </div>
                                                                    <?php
                                                                }
                                                            ?>
                                                        </div>
                                                    </dd>
                                            </dl>
                                        <?php
                                    }
                                ?>
                            </div>
                        </div>
                       
                        <div class="row">
                            <div class="col-sm">
                                <table class="table table-hover">
                                    <tbody>
                                        <?php
                                            //mengambil barang yang GR
                                            $q4 = mysqli_query($koneksi,"SELECT
                                                                            tr_gr_dt.IdBarang AS IdBarang_gr,
                                                                            ms_inventory_barang.NmBarang AS NmBarang_gr,
                                                                            ms_inventory_merek.NmMsMerek,
                                                                            SUM(tr_gr_dt.QtyTerima) AS QtyTerima_gr,
                                                                            ms_item_satuan.NmMsItemSat
                                                                        FROM
                                                                            tr_gr_dt,
                                                                            tr_gr_hd,
                                                                            ms_inventory_barang,
                                                                            ms_inventory_merek,
                                                                            ms_item_satuan
                                                                        WHERE
                                                                            tr_gr_dt.IdGrHd = tr_gr_hd.IdGrHd AND
                                                                            tr_gr_hd.IdPoHd = '".$IdPoHd."' AND
                                                                            tr_gr_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                            ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                                                            ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat

                                                                       
                                                                        GROUP BY
                                                                            tr_gr_dt.IdBarang
                                                                        ORDER BY
                                                                            tr_gr_dt.IdBarang
                                                                        ");

                                            while($data_q4 = mysqli_fetch_array($q4)){
                                                $IdBarang_gr = $data_q4['IdBarang_gr'];
                                                $NmBarang_gr = $data_q4['NmBarang_gr'];
                                                $NmMsMerek_gr  = $data_q4['NmMsMerek'];
                                                $QtyTerima_gr  = $data_q4['QtyTerima_gr'];
                                                $NmMsItemSat_gr = $data_q4['NmMsItemSat'];                                                

                                                ?>
                                                    <tr style="height: 200px;">
                                                        <td>
                                                            <div class="row">
                                                                <div class="col-sm">
                                                                    <i class="fa-solid fa-play text-warning"></i> &nbsp;  <quote class="text-muted"><?php echo $IdBarang_gr; ?></quote>  
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm">
                                                                    <quote class="text-bold"><?php echo $NmMsMerek_gr.' - '.$NmBarang_gr; ?></quote>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-sm">
                                                                    Total : <?php echo number_format($QtyTerima_gr,0,',','.').' '.$NmMsItemSat_gr; ?>
                                                                </div>
                                                            </div>

                                                            <br>

                                                            <div class="row">
                                                                <?php
                                                                    //mengambil foto
                                                                        $q13 = mysqli_query($koneksi,"SELECT
                                                                                                            tr_gr_dt.FotoBarang
                                                                                                        FROM
                                                                                                            tr_gr_dt,
                                                                                                            tr_gr_hd
                                                                                                        WHERE
                                                                                                            tr_gr_dt.IdBarang = '".$IdBarang_gr."' AND
                                                                                                            tr_gr_dt.StatusGrDt = 'a' AND
                                                                                                            tr_gr_dt.IdGrHd = tr_gr_hd.IdGrHd AND
                                                                                                            tr_gr_hd.IdPoHd = '".$IdPoHd."'


                                                                                                    ");
                                                                        while($data_q13 = mysqli_fetch_array($q13)){
                                                                            $FotoBarang = $data_q13['FotoBarang'];
                                                                       
                                                                            ?>
                                                                                <div class="col-sm">
                                                                                    <a class="example-image-link" href="UploadFile/Logistik/PenerimaanMaterial/Barang/<?php echo $IdProject; ?>/<?php echo $FotoBarang; ?>" data-lightbox="example-set"><img width="50px" src="UploadFile/Logistik/PenerimaanMaterial/Barang/<?php echo $IdProject; ?>/<?php echo $FotoBarang; ?>"/></a><br><br>
                                                                                </div>
                                                                            <?php
                                                                        }
                                                                ?>
                                                            </div>


                                                                                                             
                                                                    
                                                               

                                                                <div class="col-3 text-right">
                                                                    
                                                                </div>
                                                            </div>                        
                                                        </td>
                                                    </tr>
                                                    
                                                <?php
                                            }
                                        ?>                                       
                                    </tbody>
                                </table>
                            </div>
                        </div>                   
                    </div>
                </div>
            </div>

        <!-- INVOICING -->
            <div class='col-sm'>
                <!-- form input -->
                <form action="media?page=d102&<?php echo ('detail_1='.$IdPoHd); ?>" method="post" autocomplete="off" enctype="multipart/form-data">
                    <div class="card card-row card-success">
                        <div class="card-header">
                            <h3 class="card-title">Invoicing</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                    <i class="fas fa-expand"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-card-widget="remove">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>

                        
                            <div class="card-body">
                                <div class="row" style="height: 30rem;">
                                    <div class="col-sm">
                                        <dl class="row">
                                            <dt class="col-sm-4"> Invoice #</dt>
                                                <dd class="col-sm-8"> <input type = 'text' name="InvNo" id="InvNo" class="form-control form-control-sm" placeholder="Original Invoice Number" required></dd>
                                            <dt class="col-sm-4"> Inv Date</dt>
                                                <dd class="col-sm-8">
                                                    <div class="input-group date" id="reservationdate7" data-target-input="nearest">
                                                        <input type="text" class="form-control form-control-sm datetimepicker-input" data-target="#reservationdate7" id="InvDate"  name="InvDate" required placeholder="dd-mm-yyyy" />
                                                        <div class="input-group-append" data-target="#reservationdate7" data-toggle="datetimepicker">
                                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                        </div>
                                                    </div>
                                                </dd>
                                            <dt class="col-sm-4"> Due Date</dt>
                                                <dd class="col-sm-8">
                                                    <div class="input-group date" id="reservationdate6" data-target-input="nearest">
                                                        <input type="text" class="form-control form-control-sm datetimepicker-input" data-target="#reservationdate6" id="DueDateInv"  name="DueDateInv" required placeholder="dd-mm-yyyy" />
                                                        <div class="input-group-append" data-target="#reservationdate6" data-toggle="datetimepicker">
                                                            <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                        </div>
                                                    </div>
                                                </dd>
                                            <dt class="col-sm-4"> Document</dt>
                                                <dd class="col-sm-8">
                                                        <div class="input-group small">
                                                            <div class="custom-file">
                                                                <input type="file" class="custom-file-input" id="FotoInvoice1"  name="FotoInvoice1" required>
                                                                <label class="custom-file-label" for="FotoInvoice1">Invoice Photo</label>
                                                            </div>    
                                                                                                                                       
                                                        </div>
                                                         
                                                        <div class="input-group small">
                                                            <div class="custom-file">
                                                                <input type="file" class="custom-file-input" id="FotoInvoice2" name="FotoInvoice2">
                                                                <label class="custom-file-label" for="FotoInvoice2">Doc 2 (Optional)</label>
                                                            </div>                                                                                    
                                                        </div>
                                                        <i class = 'text-muted small'>* Portrait/Vertical Photo</i>
                                                    
                                                </dd>
                                        </dl>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm">
                                        <table class="table table-hover">
                                            <tbody>
                                                <?php
                                                    //mengambil barang yang GR
                                                    $noBarang_inv = 1;
                                                    $q5 = mysqli_query($koneksi,"SELECT
                                                                                    tr_gr_dt.IdBarang AS IdBarang_inv,
                                                                                    ms_inventory_barang.NmBarang,
                                                                                    ms_inventory_merek.NmMsMerek,
                                                                                    ms_item_satuan.NmMsItemSat,
                                                                                    tr_po_dt.IdPoDt,
                                                                                    tr_po_dt.IdPoReqDt,
                                                                                    SUM(tr_gr_dt.QtyTerima) AS QtyGr,
                                                                                    tr_po_dt.QtyOrder,
                                                                                    tr_po_request_dt.QtyPoReq AS QtyReq,
                                                                                    tr_po_dt.HargaSatuan AS HargaPo
                                                                                FROM
                                                                                    tr_gr_hd,
                                                                                    tr_gr_dt,
                                                                                    ms_inventory_barang,
                                                                                    ms_inventory_merek,
                                                                                    ms_item_satuan,
                                                                                    tr_po_dt,
                                                                                    tr_po_request_dt
                                                                                WHERE
                                                                                    tr_gr_hd.IdGrHd = tr_gr_dt.IdGrHd AND
                                                                                    tr_gr_hd.IdPoHd = '".$IdPoHd."' AND
                                                                                    ms_inventory_barang.IdBarang = tr_gr_dt.IdBarang AND
                                                                                    ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                                                                    ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat AND
                                                                                    tr_gr_hd.IdPoHd = tr_po_dt.IdPoHd AND
                                                                                    tr_po_dt.IdBarang = tr_gr_dt.IdBarang AND
                                                                                    tr_po_dt.IdPoReqDt = tr_po_request_dt.IdPoReqDt AND
                                                                                    tr_gr_dt.IdBarang = tr_po_request_dt.IdBarang
                                                                                GROUP BY
                                                                                    tr_gr_dt.IdBarang
                                                                                ORDER BY
                                                                                    tr_gr_dt.IdBarang
                                                                                    
                                                    
                                                                                ");
                                                    while($data_q5 = mysqli_fetch_array($q5)){
                                                        $IdBarang_inv = $data_q5['IdBarang_inv'];
                                                        $NmBarang_inv = $data_q5['NmBarang'];
                                                        $NmMsMerek_inv  = $data_q5['NmMsMerek'];
                                                        $NmMsItemSat_inv = $data_q5['NmMsItemSat'];
                                                        $IdPoReqDt_inv = $data_q5['IdPoReqDt'];
                                                        $IdPoDt_inv = $data_q5['IdPoDt'];
                                                        $QtyGr = $data_q5['QtyGr'];
                                                        $QtyPo = $data_q5['QtyOrder']; 
                                                        $QtyReq = $data_q5['QtyReq']; 
                                                        $HargaPo = $data_q5['HargaPo']; 




                                                        ?>
                                                             <tr style="height: 200px;">
                                                                <td>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <i class="fa-solid fa-play text-success"></i> &nbsp;  <quote class="text-muted"><?php echo $IdBarang_inv; ?></quote>   
                                                                            <input type="text" value="<?php echo $IdBarang_inv; ?>" name='IdBarang_inv-<?php echo $noBarang_inv; ?>' readonly required hidden>     
                                                                            <input type="text" value="<?php echo $QtyReq; ?>" name='QtyReq-<?php echo $noBarang_inv; ?>' readonly required hidden>
                                                                            <input type="text" value="<?php echo $QtyPo; ?>" name='QtyPo-<?php echo $noBarang_inv; ?>' readonly required hidden> 
                                                                            <input type="text" value="<?php echo $QtyGr; ?>" name='QtyGr-<?php echo $noBarang_inv; ?>' readonly required hidden> 
                                                                            <input type="text" value="<?php echo $HargaPo; ?>" name='HargaPo-<?php echo $noBarang_inv; ?>' readonly required hidden> 
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            <quote class="text-bold"><?php echo $NmMsMerek_inv.' - '.$NmBarang_inv; ?></quote>
                                                                        </div>
                                                                    </div>
                                                                    <br>
                                                                    <div class="row">
                                                                        <div class="col-sm">
                                                                            <div class="form-group">
                                                                                <input type='text' id='QtyInv-<?php echo $noBarang_inv; ?>' name='QtyInv-<?php echo $noBarang_inv; ?>' class="form-control form-control-sm" placeholder="Qty" onchange="kalkulator(<?php echo $noBarang_inv; ?>)" required>                                                
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm">
                                                                            <div class="form-group">
                                                                                <input type='text' id='HargaSatuanInv-<?php echo $noBarang_inv; ?>' name='HargaSatuanInv-<?php echo $noBarang_inv; ?>' class="form-control form-control-sm" placeholder="Price" onchange="kalkulator(<?php echo $noBarang_inv; ?>)" required>                                                
                                                                        
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <div class="row">
                                                                        <div class="col-sm">
                                                                            <input type='text' id='SubTotalInv-<?php echo $noBarang_inv; ?>' name='SubTotalInv-<?php echo $noBarang_inv; ?>' class="form-control form-control-sm" placeholder="Subtotal" required>                                                
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>

                                                            <!-- fungsi calculator subtotal -->
                                                                <script>
                                                                    function kalkulator(noBarang_inv){	
                                                                        var QtyInv = document.getElementById('QtyInv-' + noBarang_inv).value;
                                                                        
                                                                        var HargaSatuanInv = document.getElementById('HargaSatuanInv-' + noBarang_inv).value;

                                                                        SubtotalRapDetail = (QtyInv)*HargaSatuanInv;

                                                                        document.getElementById('SubTotalInv-' + noBarang_inv).value = SubtotalRapDetail;	
                                                                                        
                                                                    }			
                                                                </script>	
                                                            
                                                        <?php
                                                        $noBarang_inv++;
                                                        
                                                    }
                                                ?>

                                                <!-- For Validation value -->
                                                <input type='number' value="<?php echo $noBarang_inv; ?>" id="JumlahBarang_inv" name="JumlahBarang_inv" readonly hidden>
                                                <input type='text' value="<?php echo $IdPoHd; ?>" id="IdPoHd_inv" name="IdPoHd_inv" readonly hidden>
                                                <input type='text' value="<?php echo $Ppn; ?>" id="Ppn_inv" name="Ppn_inv" readonly hidden>
                                                <input type='number' value="<?php echo $IdProject; ?>" id="IdProject_inv" name="IdProject_inv" readonly hidden>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>               
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <a href="javascript:history.back()" rel="noopener" class="btn btn-default col-12 float-left"><i class="fa-solid fa-backward"></i> Back</a>
                        </div>
                        <div class="col-6">
                            <input type="submit" name="bttn_StartMatcing1" value="Next" class='btn btn-success btn-solid col-12'/>
                        </div>                       
                    </div>
                </form>     
            </div>       
    </div>
</body>

<!-- datepicker -->
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
    <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <script>
        $('#reservationdate6').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });

        $('#reservationdate7').datetimepicker({
            format: 'DD-MM-YYYY',
            autoclose: true,
            todayHighlight: true
        });

        //mencegah spasi
        $(function() {
            $('#InvNo').on('keypress', function(e) {
                if (e.which == 32){
                    console.log('Space Detected');
                    return false;
                }
            });
        });
    </script>






</html>




