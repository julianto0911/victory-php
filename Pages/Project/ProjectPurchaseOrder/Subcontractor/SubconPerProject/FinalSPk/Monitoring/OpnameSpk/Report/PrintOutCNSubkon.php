<?php
    session_start();
    $UserId = $_SESSION['UserId'];
    $UserName = $_SESSION['UserName'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $IdSysUserLoc = $_SESSION['IdSysUserLoc'];

    $IdMenu = $_SESSION['IdMenu'];
    $ValidasiAccess = $_SESSION['ValidasiAccess'];
    $ValidasiInput = $_SESSION['ValidasiInput'];
    $ValidasiPost = $_SESSION['ValidasiPost'];
    $ValidasiApprove = $_SESSION['ValidasiApprove'];

    include('../../../../../../../../../../Connection/DbaConnection.php');
    include('../../../../../../../../../../Library/inc.session.php');
    include('../../../../../../../../../../Function/DateToIndo.php');
    include('../../../../../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../../../../../Function/Terbilang.php');

    if(!in_array('21',$IdMenu)){
        session_destroy();
        echo("<script>window.location = '('../../../../../../../../../../home?page=auth&0002';</script>");
        exit();
    }
    else {
        //memotong request url depan
        $var4 = substr(($_SERVER['REQUEST_URI']),0,25);
        //echo 'var4 = '.$var4.'<br>';
        
        //memotong REQUEST_URI belakang
        $var2 = substr(($_SERVER['REQUEST_URI']),35);
        //echo 'var2 = '.$var2.'<br>';
        
        //menggabungkan url
        $var5 = $var4.$var2;
        //echo 'var5 = '.$var5.'<br>';	
        
        //untuk mendecode url yang di enrypsi
        $IdProjectDefault = $_GET['detail_1'];
        $IdSpkUpahHd = $_GET['detail_2'];
        $IdOpnameUpahHd = $_GET['detail_3'];
        $TabWindow = $_GET['detail_4'];
        
        /*
        echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
        echo 'IdSpkUpahHd = '.$IdSpkUpahHd.'<br>';
        echo 'IdOpnameUpahHd = '.$IdOpnameUpahHd.'<br>';
        echo 'TabWindow = '.$TabWindow.'<br>';
        */

        //mengambil data header
        $q2 = mysqli_query($koneksi,"SELECT
                                        tr_opname_subkon_hd.TglMulaiOpname,
                                        tr_opname_subkon_hd.TglSelesaiOpname,
                                        ms_supplier.NmSupplier,
                                        tr_spk_subkon_hd.NmPekerjaanSubkonHd,
                                        tr_project.NmProject,
                                        tr_opname_subkon_hd.InputBy,
                                        tr_opname_subkon_hd.PostBy,
                                        tr_opname_subkon_hd.ApproveBy,
                                        tr_opname_subkon_hd.TglDoc
                                    from
                                        tr_opname_subkon_hd,
                                        tr_spk_subkon_hd,
                                        ms_supplier,
                                        tr_project
                                    WHERE
                                        tr_opname_subkon_hd.IdOpnameSubkonHd = '".$IdOpnameUpahHd."' AND
                                        tr_opname_subkon_hd.IdSpkSubkonHd = '".$IdSpkUpahHd."' AND
                                        tr_opname_subkon_hd.StatusOpnameSubkonHd = 'c' AND
                                        tr_opname_subkon_hd.IdSpkSubkonHd = tr_spk_subkon_hd.IdSpkSubkonHd AND
                                        tr_spk_subkon_hd.IdProject = '".$IdProjectDefault."' AND
                                        tr_spk_subkon_hd.KdMsCoaProjectHd = 3 AND
                                        tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier AND
                                        tr_spk_subkon_hd.IdProject = tr_project.IdProject 

                                    ");

        $data_q2 = mysqli_fetch_array($q2);
        $TglMulaiOpname = $data_q2['TglMulaiOpname'];
        $TglSelesaiOpname = $data_q2['TglSelesaiOpname'];
        $NmMandor = $data_q2['NmSupplier']; 
        $NmPekerjaan = $data_q2['NmPekerjaanSubkonHd']; 
        $NmProject = $data_q2['NmProject']; 
        $TglDoc = $data_q2['TglDoc']; 
        
        $InputBy = $data_q2['InputBy']; 
        $PostBy = $data_q2['PostBy']; 
        $ApproveBy = $data_q2['ApproveBy'];

        //mengambil NamaYangInput
        $q100 = mysqli_query($koneksi,"SELECT
                                            UserName AS NamaYangInput,
                                            SignFile AS SignFileYangInput
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '".$InputBy."' 
                                    ");
        $data_q100 = mysqli_fetch_array($q100);                                
        $NamaYangInput = $data_q100['NamaYangInput'];
        $SignYangInput = $data_q100['SignFileYangInput'];

        //mengambil NamaYangPosting
        $q200 = mysqli_query($koneksi,"SELECT
                                            UserName AS NamaYangPosting,
                                            SignFile AS SignFileYangPosting
                                        FROM
                                            ms_user
                                        WHERE
                                            UserId = '".$PostBy."' 
                                    ");
        $data_q200 = mysqli_fetch_array($q200);                                
        $NamaYangPosting = $data_q200['NamaYangPosting'];
        $SignYangPosting = $data_q200['SignFileYangPosting'];

        ?>
            <!DOCTYPE html>
                <html lang="en">
                    <head>
                        <meta charset="utf-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1">
                        <title>CN | <?php echo $IdSpkUpahHd; ?></title>

                        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
                        <link rel="stylesheet" href="../../../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
                        <link rel="stylesheet" href="../../../../../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
                        <script src="../../../../../../../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>
                        <style>
                            @media print {
                                .table th { 
                                    background-color: #08204d !important;
                                    -webkit-print-color-adjust: exact;
                                } 
                            }
                        </style>

                        <!-- kertas print
                        <style media="print">
                            @page {
                                size: auto;
                            }
                        </style>
                        -->
                    </head>
                    <body>
                        <div class="wrapper">
                            <section class="invoice">
                                <div class="row">
                                    <div class="col-4">
                                        <img src="../../../../../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="50%">
                                    </div>
                                    <div class="col-8">
                                        <div class="row">
                                            <div class="col-12 text-right">
                                                <h3 class= "text-bold">SUBKON CREDIT NOTE REPORT</h3>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Project :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $NmProject; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Opname Doc No :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $IdOpnameUpahHd; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                SPK Doc No :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $IdSpkUpahHd; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Tanggal Opname :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo datetoindo($TglDoc) ;?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Periode Pekerjaan :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo datetoindo($TglMulaiOpname).' - '.datetoindo($TglSelesaiOpname); ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Mandor :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $NmMandor; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-3">

                                            </div>
                                            <div class="col-3 text-muted">
                                                Pekerjaan :
                                            </div>
                                            <div class="col-6 text-right">
                                                <?php echo $NmPekerjaan; ?>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <br>

                                <div class="row">
                                    <div class="col-12 table-responsive">
                                            <table  class="table table-striped table-hover text-sm" style="width: 100%;">
                                                <thead>
                                                    <tr style="background-color: #08204d;" class="text-white">
                                                        <th>No</th>
                                                        <th>Tanggal</th>
                                                        <th>Keterangan</th>
                                                        <th class="text-right">Subtotal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        $NoCn = 1;
                                                        $TotalCreditNote = 0;
                                                        $q8 = mysqli_query($koneksi,"SELECT
                                                                                            IdSubkonCnDt,
                                                                                            TglSubkonCnDt,
                                                                                            KetSubkonCnDt,
                                                                                            TotalSubkonCnDt

                                                                                        FROM
                                                                                            tr_subkon_cn_dt
                                                                                        WHERE
                                                                                            IdSpkSubkonHd = '".$IdSpkUpahHd."' AND
                                                                                            StatusSubkonCnDt = 'c' AND
                                                                                            OpnamePotong = '".$IdOpnameUpahHd."'                                                  
                                                                                    ");
                                                        while($data_q8 = mysqli_fetch_array($q8)){
                                                            $IdUpahCnDt = $data_q8['IdSubkonCnDt'];
                                                            $TglUpahCnDt = $data_q8['TglSubkonCnDt'];
                                                            $KetUpahCnDt = $data_q8['KetSubkonCnDt'];
                                                            $TotalUpahCnDt = $data_q8['TotalSubkonCnDt'];

                                                            $TotalCreditNote = $TotalUpahCnDt+$TotalCreditNote;


                                                            ?>
                                                                <tr>
                                                                    <td><?php echo $NoCn; ?></td>
                                                                    <td><?php echo datetoindo($TglUpahCnDt); ?></td>
                                                                    <td><?php echo $KetUpahCnDt; ?></td>
                                                                    <td class="text-right"><?php echo number_format($TotalUpahCnDt,2,',','.'); ?></td>
                                                                </tr>
                                                            <?php
                                                            $NoCn++;
                                                        }
                                                    ?>
                                                    
                                                </tbody>
                                                <foot>
                                                    <tr class="text-bold">
                                                        <td></td>
                                                        <td></td>
                                                        <td>Total Credit Note</td>
                                                        <td class="text-right"><?php echo number_format($TotalCreditNote,2,',','.'); ?></td>
                                                    </tr>
                                                </foot>
                                            </table>
                                    </div>
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col-sm">
                                        <div class="row">
                                            <div class="col-sm">
                                                Diajukan Oleh, 
                                                <br>
                                                <br>
                                                <br>
                                                <br>
                                                <br>
                                                <b><?php echo $NmMandor; ?></b><br><i>Mandor</i>
                                            </div>
                                            <div class="col-sm">
                                                Diinput Oleh, 
                                                <br>
                                                <br>
                                                <img src="../../../../../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangInput; ?>" width="100px">
                                                <br>
                                                <b><?php echo $NamaYangInput; ?></b><br><i>Quantity Surveyor</i>
                                            </div>
                                            
                                            <div class="col-sm">
                                                Disetujui Oleh, 
                                                <br>
                                                <br>
                                                <img src="../../../../../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignYangPosting; ?>" width="100px">
                                                <br>
                                                <b><?php echo $NamaYangPosting; ?></b><br><i>Operational Director</i>
                                            </div>

                                            <div class="col-sm text-right float-right">
                                                <br>
                                                <img src="../../../../../../../../../../Library/Barcode/barcode.php?s=qrl&d=<?php echo $IdSpkUpahHd; ?>"><br>
                                                Print @ <br><?php echo date('l, d-m-Y  H:i:s'); ?> 
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>

                        
                    </body>
                </html>




        <?php
    }
?>