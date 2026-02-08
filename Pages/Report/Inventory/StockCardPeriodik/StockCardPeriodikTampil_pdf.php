<?php
        include('../../../../Connection/DbaConnection.php');
        include('../../../../Connection/DbaConnection.php');
        include('../../../../Function/DateToIndo.php');

        $IdProject = $_GET['detail_1'];
        $TglAwalFilter_FormAdd = $_GET['detail_2'];
        $TglAkhirFilter_FormAdd = $_GET['detail_3'];
        //echo 'TglAwalFilter_FormAdd = '.$TglAwalFilter_FormAdd.'<br>';




        //$IdProject = mysqli_real_escape_string($koneksi, trim($_GET['IdProject'])); 
        //$TglAwalFilter_FormAdd = (mysqli_real_escape_string($koneksi, trim($_GET['TglAwalFilter_FormAdd']))); 
        //$TglAkhirFilter_FormAdd = (mysqli_real_escape_string($koneksi, trim($_GET['TglAkhirFilter_FormAdd']))); 

        if($IdProject == '%'){
            $Project_FilterTampil = 'Semua Record';
        }
        else{
            $q1 = mysqli_query($koneksi, "SELECT 
                                                NmProject,
                                                AlmtProject
                                            FROM 
                                                tr_project
                                            WHERE 
                                                IdProject = '".$IdProject."'
                                        ");

            $data_q1 = mysqli_fetch_array($q1);
                $NmProject = $data_q1['NmProject'];
                $AlmtProject = $data_q1['AlmtProject'];

            $Project_FilterTampil = '<quote class="text-warning">('.$NmProject.')</quote> '.$AlmtProject.'';



        ?>
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="utf-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <title>StockCard Periodik</title>

                <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
                <link rel="stylesheet" href="../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
                <link rel="stylesheet" href="../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">

                
                <style>
                    @media print {
                        .table th { 
                             background-color: #08204d !important;
                            -webkit-print-color-adjust: exact;
                        } 
                        
                        .invoice , col-12{
                            page-break-after: always;
                            page-break-inside: avoid;
                            -webkit-column-break-inside: avoid;
                            break-inside: avoid;

                            display: block !important;
                        }
                    }
                </style>
                <!-- kertas print -->
                <style media="print">
                    @page {
                        size: auto;
                    }
                </style>
                <!--
                <style>
                    .card-header {
                        background-color: #08204d;
                    }
                </style>
                -->
            </head>
            <body>

                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm">
                                <b>PT VICTORY UTAMA KARYA</b>
                            </div>
                        </div>

                        <br>


                        <div class="row">
                            <div class="col-sm">
                                Stockcard Report <br>
                                <div class="row">
                                    <div class="col-1">
                                        <li>Project
                                    </div>
                                    <div class="col-sm">
                                        : <?php echo $Project_FilterTampil; ?></li>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-1">
                                        <li>Periode
                                    </div>
                                    <div class="col-sm">
                                        : <?php echo datetoindo($TglAwalFilter_FormAdd).' - '.datetoindo($TglAkhirFilter_FormAdd); ?></li>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

               

                <div class="card">
                    <div class="card-body">
                        
                        <div class="row">
                            <div class="col-sm">
                                <table id='exampleTablePeriodik' class="table table-sm table-hover" style="width: 100%;">
                                    <thead>
                                        <tr style="background-color: #08204d;" class="text-white">
                                            <th>No</th>
                                            <th>Item Code</th>
                                            <th>Brand</th>
                                            <th>Item Name</th>
                                            <th >Unit</th>
                                            <th>
                                                <div class="row ">
                                                    <div class="col-sm text-center">
                                                        OPENING BALANCE
                                                    </div>
                                                </div>  
                                                <div class="row">
                                                    <div class="col-sm text-center">
                                                        Qty
                                                    </div>
                                                    <div class="col-sm text-center">
                                                        Cogs   
                                                    </div>
                                                    
                                                </div>    
                                            </th>
                                            <th>
                                                <div class="row ">
                                                    <div class="col-sm text-center">
                                                        RECEIVED
                                                    </div>
                                                </div>  
                                                <div class="row">
                                                    <div class="col-sm text-center">
                                                        Qty
                                                    </div>
                                                    <div class="col-sm text-center">
                                                        Cogs   
                                                    </div>
                                                    
                                                </div>    
                                            </th>
                                            <th>
                                                <div class="row ">
                                                    <div class="col-sm text-center">
                                                        ISSUED
                                                    </div>
                                                </div>  
                                                <div class="row">
                                                    <div class="col-sm text-center">
                                                        Qty
                                                    </div>
                                                    <div class="col-sm text-center">
                                                        Cogs   
                                                    </div>
                                                    
                                                </div>    
                                            </th>
                                            <th>
                                                <div class="row ">
                                                    <div class="col-sm text-center">
                                                        ENDING BALANCE
                                                    </div>
                                                </div>  
                                                <div class="row">
                                                    <div class="col-sm text-center">
                                                        Qty
                                                    </div>
                                                    <div class="col-sm text-center">
                                                        Cogs   
                                                    </div>
                                                    
                                                </div>    
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody> 
                                        <?php
                                            $no = 1;
                                            $gt_all_hpp_open = 0;
                                            $gt_all_hpp_Rec = 0;
                                            $gt_all_hpp_Isu = 0;
                                            $gt_all_hpp_End = 0;

                                            $q1 = mysqli_query($koneksi,"SELECT
                                                                                rpt_stockcard.IdBarang,
                                                                                ms_inventory_barang.NmBarang,
                                                                                ms_inventory_merek.NmMsMerek,
                                                                                ms_item_satuan.NmMsItemSat
                                                                            FROM
                                                                                rpt_stockcard,
                                                                                ms_inventory_barang,
                                                                                ms_inventory_merek,
                                                                                ms_item_satuan
                                                                            WHERE
                                                                                IdProject = '".$IdProject."' AND
                                                                                rpt_stockcard.Idbarang = ms_inventory_barang.Idbarang AND
                                                                                ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                                                                ms_inventory_barang.IdMsItemSat = ms_item_satuan.IdMsItemSat
                                                                            GROUP BY
                                                                                rpt_stockcard.IdBarang
                                                                        ");
                                        
                                            while($data_q1 = mysqli_fetch_array($q1)){
                                                $IdBarang = $data_q1['IdBarang'];
                                                $NmMsMerek = $data_q1['NmMsMerek'];
                                                $NmBarang = $data_q1['NmBarang'];
                                                $NmMsItemSat = $data_q1['NmMsItemSat'];


                                                //OPENING BALANCE
                                                    //In
                                                        $gt_Qty_Open_in = 0;
                                                        $gt_HppSubtotal_Open_in = 0;

                                                        $q2 = mysqli_query($koneksi,"SELECT
                                                                                        Qty AS Qty_Open_in,
                                                                                        Hpp AS Hpp_Open_in
                                                                                    FROM
                                                                                        rpt_stockcard
                                                                                    WHERE
                                                                                        IdBarang = '".$IdBarang."' AND
                                                                                        KeluarMasuk = 'i' AND
                                                                                        IdProject = '".$IdProject."' AND
                                                                                        TglRecord < '".$TglAwalFilter_FormAdd."'                                    
                                                                                    ");
                                                        while($data_q2 = mysqli_fetch_array($q2)){

                                                            $Qty_Open_in = $data_q2['Qty_Open_in'];
                                                            $gt_Qty_Open_in = $gt_Qty_Open_in + $Qty_Open_in;


                                                            $Hpp_Open_in = $data_q2['Hpp_Open_in'];
                                                            $HppSubtotal_Open_in = $Qty_Open_in * $Hpp_Open_in;
                                                            $gt_HppSubtotal_Open_in = $gt_HppSubtotal_Open_in+ $HppSubtotal_Open_in;
                                                
                                                        }


                                                    //out
                                                        $gt_Qty_Open_out = 0;
                                                        $gt_HppSubtotal_Open_out = 0;

                                                        $q6 = mysqli_query($koneksi,"SELECT
                                                                                        Qty AS Qty_Open_out,
                                                                                        Hpp AS Hpp_Open_out
                                                                                    FROM
                                                                                        rpt_stockcard
                                                                                    WHERE
                                                                                        IdBarang = '".$IdBarang."' AND
                                                                                        KeluarMasuk = 'o' AND
                                                                                        IdProject = '".$IdProject."' AND
                                                                                        TglRecord < '".$TglAwalFilter_FormAdd."'                                    
                                                                                    ");
                                                        while($data_q6 = mysqli_fetch_array($q6)){

                                                            $Qty_Open_out = $data_q6['Qty_Open_out'];
                                                            $gt_Qty_Open_out = $gt_Qty_Open_out + $Qty_Open_out;


                                                            $Hpp_Open_out = $data_q6['Hpp_Open_out'];
                                                            $HppSubtotal_Open_out = $Qty_Open_out * $Hpp_Open_out;
                                                            $gt_HppSubtotal_Open_out = $gt_HppSubtotal_Open_out + $HppSubtotal_Open_out;
                                                
                                                        }


                                                    //resume
                                                        $gt_Qty_Open = $gt_Qty_Open_in + $gt_Qty_Open_out;
                                                        $gt_HppSubtotal_Open = $gt_HppSubtotal_Open_in + $gt_HppSubtotal_Open_out;

                                                        /*
                                                        echo 'IdBarang = '.$IdBarang.'<br>';
                                                        echo 'gt_Qty_Open_in = '.$gt_Qty_Open_in.'<br>';
                                                        echo 'gt_Qty_Open_out = '.$gt_Qty_Open_out.'<br>';
                                                        echo '<br>';
                                                        */


                                                //RECEIVED ITEM
                                                    $gt_Qty_Rec = 0;
                                                    $gt_HppSubtotal_Rec = 0;

                                                    $q3 = mysqli_query($koneksi,"SELECT
                                                                                    Qty AS Qty_Rec,
                                                                                    Hpp AS Hpp_Rec
                                                                                FROM
                                                                                    rpt_stockcard
                                                                                WHERE
                                                                                    IdBarang = '".$IdBarang."' AND
                                                                                    IdProject = '".$IdProject."' AND
                                                                                    KeluarMasuk = 'i' AND 
                                                                                    TglRecord >= '".$TglAwalFilter_FormAdd."' AND
                                                                                    TglRecord <= '".$TglAkhirFilter_FormAdd."'


                                                                                ");

                                                    while($data_q3 = mysqli_fetch_array($q3)){
                                                        $Qty_Rec = $data_q3['Qty_Rec'];
                                                        $gt_Qty_Rec = $gt_Qty_Rec +  $Qty_Rec;

                                                        $Hpp_Rec = $data_q3['Hpp_Rec'];
                                                        $HppSubtotal_Rec = $Qty_Rec * $Hpp_Rec;
                                                        $gt_HppSubtotal_Rec = $gt_HppSubtotal_Rec+ $HppSubtotal_Rec;


                                                    }

                                                //ISSUED ITEM
                                                    $gt_Qty_Isu = 0;
                                                    $gt_HppSubtotal_Isu = 0;

                                                    $q4 = mysqli_query($koneksi,"SELECT
                                                                                    Qty AS Qty_Isu,
                                                                                    Hpp AS Hpp_Isu
                                                                                FROM
                                                                                    rpt_stockcard
                                                                                WHERE
                                                                                    IdBarang = '".$IdBarang."' AND
                                                                                    IdProject = '".$IdProject."' AND
                                                                                    KeluarMasuk = 'o' AND 
                                                                                    TglRecord >= '".$TglAwalFilter_FormAdd."' AND
                                                                                    TglRecord <= '".$TglAkhirFilter_FormAdd."'
                                                                                ");

                                                    while($data_q4 = mysqli_fetch_array($q4)){
                                                        $Qty_Isu = $data_q4['Qty_Isu'];
                                                        $gt_Qty_Isu = $gt_Qty_Isu +  $Qty_Isu;

                                                        $Hpp_Isu = $data_q4['Hpp_Isu'];
                                                        $HppSubtotal_Isu = $Qty_Isu * $Hpp_Isu;
                                                        $gt_HppSubtotal_Isu = $gt_HppSubtotal_Isu+ $HppSubtotal_Isu;

                                                    }

                                                
                                                //ENDING BALANCE
                                                    $gt_Qty_End = 0;
                                                    $gt_HppSubtotal_End = 0;

                                                    $q5 = mysqli_query($koneksi,"SELECT
                                                                                    SisaQty AS Qty_End,
                                                                                    Hpp AS Hpp_End
                                                                                FROM
                                                                                    rpt_stockcard
                                                                                WHERE
                                                                                    IdBarang = '".$IdBarang."' AND
                                                                                    IdProject = '".$IdProject."' AND
                                                                                    TglRecord <= '".$TglAkhirFilter_FormAdd."'
                                                                                ");

                                                    while($data_q5 = mysqli_fetch_array($q5)){
                                                        $Qty_End = $data_q5['Qty_End'];
                                                        $gt_Qty_End = $gt_Qty_End +  $Qty_End;

                                                        $Hpp_End = $data_q5['Hpp_End'];
                                                        $HppSubtotal_End = $Qty_End * $Hpp_End;
                                                        $gt_HppSubtotal_End = $gt_HppSubtotal_End+ $HppSubtotal_End;

                                                    }



                                                    //GT ALL
                                                        $gt_all_hpp_open = $gt_all_hpp_open + $gt_HppSubtotal_Open;
                                                        $gt_all_hpp_Rec = $gt_all_hpp_Rec + $gt_HppSubtotal_Rec;
                                                        $gt_all_hpp_Isu = $gt_all_hpp_Isu + $gt_HppSubtotal_Isu;
                                                        $gt_all_hpp_End = $gt_all_hpp_End + $gt_HppSubtotal_End;
                                                    
                                                ?>

                                                    <tr>
                                                        <td><?php echo $no; ?></td >
                                                        <td><?php echo $IdBarang; ?></td>
                                                        <td><?php echo $NmMsMerek; ?></td>
                                                        <td><?php echo $NmBarang; ?></td>
                                                        <td><?php echo $NmMsItemSat; ?></td>
                                                        <td>
                                                            <div class="row">
                                                                <div class="col-sm text-right">
                                                                    <?php echo number_format($gt_Qty_Open,2,',','.'); ?>
                                                                </div>
                                                                <div class="col-sm text-right">
                                                                    <?php echo number_format($gt_HppSubtotal_Open,2,',','.');; ?>
                                                                </div>
                                                            </div>  
                                                        </td>
                                                        <td>
                                                            <div class="row">
                                                                <div class="col-sm text-right">
                                                                    <?php echo number_format($gt_Qty_Rec,2,',','.'); ?>
                                                                </div>
                                                                <div class="col-sm text-right">
                                                                    <?php echo number_format($gt_HppSubtotal_Rec,2,',','.'); ?>
                                                                </div>
                                                            </div>  
                                                        </td>
                                                        <td>
                                                            <div class="row">
                                                                <div class="col-sm text-right">
                                                                    <?php echo number_format($gt_Qty_Isu,2,',','.'); ?>
                                                                </div>
                                                                <div class="col-sm text-right">
                                                                    <?php echo number_format($gt_HppSubtotal_Isu,2,',','.'); ?>
                                                                </div>
                                                            </div>  
                                                        </td>
                                                        <td>
                                                            <div class="row">
                                                                <div class="col-sm text-right">
                                                                    <?php echo number_format($gt_Qty_End,2,',','.'); ?>
                                                                </div>
                                                                <div class="col-sm text-right">
                                                                    <?php echo number_format($gt_HppSubtotal_End,2,',','.'); ?>
                                                                </div>
                                                            </div>  
                                                        </td>
                                                    </tr>

                                                <?php
                                                $no++;
                                            }
                                        ?>

                                    </tbody>
                                    <foot>
                                        <tr style="background-color: #08204d;" class="text-white">
                                            <th colspan="5">TOTAL</th>
                                            <th>
                                                <div class="row">
                                                    <div class="col-sm text-right">
                                                        <?php echo number_format($gt_all_hpp_open,2,',','.'); ?>
                                                    </div>
                                                </div>
                                            </th>
                                            <th>
                                                <div class="row">
                                                    <div class="col-sm text-right">
                                                        <?php echo number_format($gt_all_hpp_Rec,2,',','.'); ?>
                                                    </div>
                                                </div>
                                            </th>
                                            <th>
                                                <div class="row">
                                                    <div class="col-sm text-right">
                                                        <?php echo number_format($gt_all_hpp_Isu,2,',','.'); ?>
                                                    </div>
                                                </div>
                                            </th>
                                            <th>
                                                <div class="row">
                                                    <div class="col-sm text-right">
                                                        <?php echo number_format($gt_all_hpp_End,2,',','.'); ?>
                                                    </div>
                                                </div>
                                            </th>
                                        </tr>
                                    </foot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </body>
            </html>

        <?php
    }
?>

    <script>
        window.addEventListener("load", window.print());
    </script>









            