<?php session_start(); ?>
<div id='Detail_View_div'>
<?php
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];

    include('../../../../../Connection/DbaConnection.php');
    include('../../../../../Library/inc.session.php');
    include('../../../../../Function/DateToIndo.php');
            
    date_default_timezone_set('Asia/Jakarta');
    

    $NilaiValidasi = trim($_POST['NilaiValidasi']);
    $IdGrHd_FormDelPm = trim($_POST['IdGrHd_FormDelPm']);
    $IdProject= trim($_POST['IdProject_FormDelPm']);
    $StatusGrHd = trim($_POST['StatusGrHd_FormDelPm']);

    if($NilaiValidasi == 1){
        $q1 = mysqli_query($koneksi,"SELECT
                                        tr_gr_hd.StatusGrHd,
                                        tr_gr_hd.Doc1,
                                        tr_gr_hd.Doc2,
                                        tr_gr_hd.Doc3
                                    FROM
                                        tr_gr_hd
                                    WHERE
                                        IdGrHd = '".$IdGrHd_FormDelPm."' AND
                                        IdProject = '".$IdProject."'
                                    ");

        $data_q1 = mysqli_fetch_array($q1);
        $StatusGrHd = $data_q1['StatusGrHd'];
        $Doc1 = $data_q1['Doc1'];
        $Doc2 = $data_q1['Doc2'];
        $Doc3 = $data_q1['Doc3'];

        if($StatusGrHd != ''){
            ?>
                <table class="table table-hover">
                    <thead>
                        <tr class = 'text-center'>
                            <th>
                                <?php 
                                    if($StatusGrHd == 'a'){
                                        echo '<span class = "badge badge-success"> Menunggu Posting</span>';
                                    }
                                    else if($StatusGrHd == 'b'){
                                        echo '<span class = "badge badge-danger"> Sudah Diposting</span>';
                                    }
                                ?>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            //mengambil detail barang          
                            $q2 = mysqli_query($koneksi,"SELECT
                                                                tr_gr_dt.IdBarang,
                                                                ms_inventory_barang.NmBarang,
                                                                ms_inventory_merek.NmMsMerek,
                                                                tr_po_request_dt.IdPoReqDt,
                                                                tr_gr_dt.QtyTerima,
                                                                tr_po_request_dt.QtyPoReq,
                                                                tr_gr_dt.FotoBarang
                                                            FROM
                                                                tr_gr_dt,
                                                                ms_inventory_barang,
                                                                ms_inventory_merek,
                                                                tr_gr_hd,
                                                                tr_po_request_dt
                                                            WHERE
                                                                tr_gr_dt.StatusGrDt = 'a' AND
                                                                tr_gr_dt.IdGrHd = '".$IdGrHd_FormDelPm."' AND
                                                                tr_gr_dt.IdBarang = ms_inventory_barang.IdBarang AND
                                                                ms_inventory_barang.IdMsMerek = ms_inventory_merek.IdMsMerek AND
                                                                tr_gr_dt.IdGrHd = tr_gr_hd.IdGrHd AND
                                                                tr_gr_hd.IdPoHd = tr_po_request_dt.IdPoHd AND
                                                                tr_po_request_dt.IdBarang = tr_gr_dt.IdBarang
                                                        ");

                            while($data_q2 = mysqli_fetch_array($q2)){
                                $IdBarang = $data_q2['IdBarang'];
                                $NmBarang = $data_q2['NmBarang'];
                                $NmMsMerek = $data_q2['NmMsMerek'];
                                $IdPoReqDt = $data_q2['IdPoReqDt'];
                                $QtyTerima = $data_q2['QtyTerima'];
                                $QtyPoReq = $data_q2['QtyPoReq']; 

                                $RatioTerima = ($QtyTerima/$QtyPoReq)*100;

                                $FotoBarang = $data_q2['FotoBarang']; 


                                ?>
                                    <tr>
                                        <td>
                                            <div class="row">
                                                <div class="col-6">
                                                    <i class="fa-solid fa-play text-info"></i> &nbsp;  <quote class="text-muted"><?php echo $IdBarang; ?></quote>                                                  
                                                </div>
                                                <div class="col-6 text-right">
                                                    <quote class="text-muted ">DO # <?php echo $IdPoReqDt; ?></quote>
                                                </div>
                                            </div>
                                            <quote class="text-bold"><?php echo $NmMsMerek.' - '.$NmBarang; ?></quote>

                                            

                                            <div class="row">
                                                <div class="col-8">
                                                    <?php
                                                        $imageUploadPath_0 = "UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject/$FotoBarang";
                                                        $fileType_0 = pathinfo($imageUploadPath_0, PATHINFO_EXTENSION);

                                                        if ($fileType_0 == 'pdf') {
                                                            ?>
                                                                <embed type="application/pdf" src="UploadFile/Logistik/PenerimaanMaterial/Barang/<?php echo $IdProject; ?>/<?php echo $FotoBarang; ?>" class="col-sm" height="400px"></embed>
                                                            <?php
                                                        }
                                                        else{
                                                            ?>
                                                                <img src="UploadFile/Logistik/PenerimaanMaterial/Barang/<?php echo $IdProject; ?>/<?php echo $FotoBarang; ?>" width="100%">
                                                            <?php
                                                        }
                                                    ?>
                                                </div>
                                                <div class="col-4">
                                                    <div class="row text-right">
                                                        <div class="col-12">
                                                            <quote class="text-bold">Order</quote><br>
                                                            <quote class="text-muted"><?php echo number_format($QtyPoReq,2,',','.');?></quote>
                                                        </div>
                                                        <div class="col-12">
                                                            <quote class="text-bold">Received</quote><br>
                                                            <quote class="text-muted"><?php echo number_format($QtyTerima,2,',','.');?></quote>
                                                        </div>
                                                        <div class="col-12">
                                                            <quote class="text-success text-bold"><?php echo number_format($RatioTerima,2,',','.');?> % </quote>
                                                        </div>
                                                    </div>
                                                </div>
                                               
                                            </div>
                                        </td>
                                    </tr>
                                <?php
                            }
                        ?>
                        <tr>
                            <td>
                                <?php
                                    if($Doc1 != ''){
                                        $imageUploadPath_1 = "UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject/$Doc1";
                                        $fileType_1 = pathinfo($imageUploadPath_1, PATHINFO_EXTENSION);

                                        if ($fileType_1 == 'pdf') {
                                            ?>
                                                <embed type="application/pdf" src="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $IdProject; ?>/<?php echo $Doc1; ?>" class="col-sm" height="400px"></embed>
                                            <?php
                                        }
                                        else{
                                            ?>
                                                <img src="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $IdProject; ?>/<?php echo $Doc1; ?>" width="100%">
                                            <?php
                                        }
                                    }

                                    if($Doc2 != ''){
                                        $imageUploadPath_2 = "UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject/$Doc2";
                                        $fileType_2 = pathinfo($imageUploadPath_2, PATHINFO_EXTENSION);

                                        if ($fileType_2 == 'pdf') {
                                            ?>
                                                <embed type="application/pdf" src="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $IdProject; ?>/<?php echo $Doc2; ?>" class="col-sm" height="400px"></embed>
                                            <?php
                                        }
                                        else{
                                            ?>
                                                <img src="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $IdProject; ?>/<?php echo $Doc2; ?>" width="100%">
                                            <?php
                                        }
                                    }

                                    if($Doc3 != ''){
                                        $imageUploadPath_3 = "UploadFile/Logistik/PenerimaanMaterial/Document/$IdProject/$Doc3";
                                        $fileType_3 = pathinfo($imageUploadPath_3, PATHINFO_EXTENSION);

                                        if ($fileType_3 == 'pdf') {
                                            ?>
                                                <embed type="application/pdf" src="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $IdProject; ?>/<?php echo $Doc3; ?>" class="col-sm" height="400px"></embed>
                                            <?php
                                        }
                                        else{
                                            ?>
                                                <img src="UploadFile/Logistik/PenerimaanMaterial/Document/<?php echo $IdProject; ?>/<?php echo $Doc3; ?>" width="100%">
                                            <?php
                                        }
                                    }
                                ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            <?php
        }
        else {
            //statrus sudah bukan a
            echo '<i class="fa-solid fa-triangle-exclamation text-danger"></i> <quote class = "text-danger"> Status transaksi ini sudah berubah</quote>';
        }
    }
    else {
        //validasi tidak dicheck
    }
?>
</div>