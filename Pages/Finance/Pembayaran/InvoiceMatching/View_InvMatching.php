<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Untitled Document</title>
</head>

<body>
    <div class="row">
        <div class='col-sm'>
            <div class="card">
                <div class="card-body">
                    <table id="example2" class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>PO No</th>
                                <th>PO Date</th>
                                <th>Project</th>
                                <th>Type</th>    
                                <th>Supplier</th>
                                <th>Original Inv</th>   
                                <th>Matching Inv</th>                         
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $q1 = mysqli_query($koneksi,"SELECT
                                                                    tr_po_hd.IdPoHd,
                                                                    tr_po_hd.TglPoHd,
                                                                    tr_project.NmProject,
                                                                    ms_coa_project_hd.NmMsCoaProjectHd,
                                                                    ms_supplier.NmSupplier,
                                                                    tr_po_hd.StatusPoHd
                                                                FROM
                                                                    tr_po_hd,
                                                                    tr_project,
                                                                    ms_coa_project_hd,
                                                                    ms_supplier
                                                                WHERE
                                                                    tr_po_hd.StatusPoHd in('d','f') AND
                                                                    tr_po_hd.IdProject = tr_project.IdProject AND
                                                                    tr_po_hd.KdMsCoaProjectHd =  ms_coa_project_hd.KdMsCoaProjectHd AND
                                                                    tr_po_hd.IdSupplier = ms_supplier.IdSupplier
                                                                ORDER BY 
                                                                    tr_po_hd.TglPoHd                                                              
                                                            ");

                                while($data_q1 = mysqli_fetch_array($q1)){
                                    $IdPoHd = $data_q1['IdPoHd'];
                                    $TglPoHd =  $data_q1['TglPoHd'];
                                    $NmProject =  $data_q1['NmProject'];
                                    $NmMsCoaProjectHd = $data_q1['NmMsCoaProjectHd'];
                                    $NmSupplier = $data_q1['NmSupplier'];
                                    $StatusPoHd = $data_q1['StatusPoHd'];

                                    if($StatusPoHd == 'd'){
                                        $StatusPoHd_taampil = '<span class = "badge badge-danger col-12"> Waiting</span>';
                                    }
                                    else if($StatusPoHd == 'f'){
                                        $StatusPoHd_taampil = '<span class = "badge badge-success col-12"> Matched</span>';
                                    }

                                    //Mengambil document
                                    $q2 = mysqli_query($koneksi,"SELECT
                                                                    InvoiceNo,
                                                                    IdInvMatchHd
                                                                FROM
                                                                    tr_inv_match_hd
                                                                WHERE
                                                                    IdPoHd = '".$IdPoHd."'
                                                                ");
                                    $data_q2 = mysqli_fetch_array($q2);
                                    $InvoiceNo_dba = $data_q2['InvoiceNo'];
                                    $IdInvMatchHd_dba = $data_q2['IdInvMatchHd'];

                                    if($InvoiceNo_dba == ''){
                                        $InvoiceNo = '<quote class = "text-danger">Not Available</quote>';
                                    }
                                    else{
                                        $InvoiceNo = $InvoiceNo_dba;
                                    }

                                    if($IdInvMatchHd_dba == ''){
                                        $IdInvMatchHd = '<quote class = "text-danger">Not Available</quote>';
                                    }
                                    else{
                                        $IdInvMatchHd = $IdInvMatchHd_dba;
                                    }       
                                    


                                    ?>
                                        <tr>
                                            <td><?php echo $IdPoHd; ?></td>
                                            <td><?php echo datetoindo($TglPoHd); ?></td>
                                            <td><?php echo $NmProject; ?></td>
                                            <td><?php echo $NmMsCoaProjectHd; ?></td>
                                            <td><?php echo $NmSupplier; ?></td>
                                            <td><?php  echo $InvoiceNo; ?></td>
                                            <td><?php  echo $IdInvMatchHd; ?></td>
                                            <td class="text-center"><?php echo $StatusPoHd_taampil; ?></td>
                                            <td class = 'align-middle'> 
                                                <div class="row">
                                                    <div class="col-sm">
                                                        <?php
                                                            if($StatusPoHd == 'd'){
                                                                ?>
                                                                    <a href="media?page=d101&<?php echo ('detail_1='.$IdPoHd); ?>" class="btn btn-info btn-xs">Start</a>
                                                                <?php
                                                            }
                                                            else if($StatusPoHd == 'f'){
                                                                ?>
                                                                    <a class="btn btn-info btn-xs disabled">Start</a>
                                                                <?php
                                                            }
                                                        ?>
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
</body>
</html>

<!-- table properties -->
    <script>
        $(function() {
            $('#example2').DataTable({
            });
        });
    </script>