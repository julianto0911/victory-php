<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Untitled Document</title>
</head>

<body>
    <?php
        

        if($TabWindow){
        }
        else {
            $TabWindow = $_GET['TabWindow'];
        }
    ?>

    <!-- NEW REQUEST -->
    <div class="row">
        <div class="col-sm">
            <?php include 'NewRequest/index.php'; ?>
        </div>
    </div>

    <br>


    <!-- DROPDOWN HEADER -->
    <div class="row">
        <div class="col-sm">
            <?php
                //mengambil project yang masih berjalan
                $q0 = mysqli_query($koneksi,"SELECT
                                                IdProject,
                                                NmProject
                                            FROM
                                                tr_project
                                            WHERE
                                                StatusProject = 'a'
                                            ");
                $ada_q0 = mysqli_num_rows($q0);

                if($ada_q0 == 0){
                    ?>
                        <div class="lockscreen-wrapper">
                            <div class="lockscreen-logo">
                                No project found
                            </div>
                        </div>
                    <?php
                }
                else{
                    ?>
                        <div class="row">
                            <?php
                                while($data_q0 = mysqli_fetch_array($q0)){
                                    $IdProject = $data_q0['IdProject'];
                                    $NmProject = $data_q0['NmProject'];

                                    //mengambil detail invoice inputed = status =a
                                    $q2 = mysqli_query($koneksi,"SELECT
                                                                    IdInv
                                                                FROM
                                                                    tr_finance_invoicing
                                                                WHERE
                                                                    StatusInv = 'a' AND
                                                                    IdProject = '".$IdProject."'
                                                            ");
                                    $Jumlah_Inputed = mysqli_num_rows($q2);

                                    //mengambil detail invoice inputed = status =b
                                    $q3 = mysqli_query($koneksi,"SELECT
                                                                    IdInv
                                                                FROM
                                                                    tr_finance_invoicing
                                                                WHERE
                                                                    StatusInv = 'b' AND
                                                                    IdProject = '".$IdProject."'
                                                            ");
                                    $Jumlah_Posted = mysqli_num_rows($q3);

                                    //mengambil detail invoice inputed = status =b
                                    $q4 = mysqli_query($koneksi,"SELECT
                                                                    IdInv
                                                                FROM
                                                                    tr_finance_invoicing
                                                                WHERE
                                                                    StatusInv = 'c' AND
                                                                    IdProject = '".$IdProject."'
                                                            ");
                                    $Jumlah_Approve = mysqli_num_rows($q4);





                                    ?>
                                        <div class="col-12 col-sm-6 col-md-3">
                                            <div class="info-box">

                                                <span class="info-box-icon bg-info elevation-1"><a href="media?page=d111&<?php echo ('detail_1='.$IdProject); ?>"><b>S<small><?php echo $IdProject; ?></small></b></a></span>
                                                            
                                                    <div class="info-box-content">
                                                        <span class="info-box-text"><?php echo $IdProject.' # '.$NmProject; ?></span>
                                                            <div class="row text-warning">
                                                                <div class="col-sm">Menunggu Posting</div>
                                                                <div class="col-sm-3"><?php echo number_format($Jumlah_Inputed,0,',','.'); ?></div>
                                                            </div>
                                                            <div class="row text-success">
                                                                <div class="col-sm">Menunggu Approval</div>
                                                                <div class="col-sm-3"><?php echo number_format($Jumlah_Posted,0,',','.'); ?></div>
                                                            </div>
                                                            <div class="row text-danger">
                                                                <div class="col-sm">Menunggu Pembayaran</div>
                                                                <div class="col-sm-3"><?php echo number_format($Jumlah_Approve,0,',','.'); ?></div>
                                                            </div>
                                                                
                                                    </div>
                                            </div>
                                        </div>

                                    <?php
                                }
                            ?>
                        </div>
                    <?php
                }
            ?>
        </div>
    </div>
</body>
</html>