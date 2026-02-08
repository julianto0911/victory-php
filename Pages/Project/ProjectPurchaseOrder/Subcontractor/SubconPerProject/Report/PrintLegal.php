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

    $MyIdDivision = $_SESSION['MyIdDivision'];
    $IdUserLevel = $_SESSION['IdUserLevel'];
    $MyIdJabatan  = $IdUserLevel;

    include('../../../../../../Connection/DbaConnection.php');
    include('../../../../../../Library/inc.session.php');
    include('../../../../../../Function/DateToIndo.php');
    include('../../../../../../Function/TglMysql_Vuk.php');
    include('../../../../../../Function/Enkripsi/function.php');
    include('../../../../../../Function/DatePendek.php');

    if(in_array('8999_y',$ValidasiAccess)){
        ?>
            <div class="error-content text-center">
                <br><br>
                <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>            
                <p>If you are team member of any project, Please contact your team leader immediately.</p>
            </div>   
        <?php            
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
        $IdSpkSubkonHd = $_GET['detail_2'];
        $TabWindow = $_GET['detail_3'];
        $NmProject = $_GET['detail_4'];

        //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
        //echo 'IdSpkSubkonHd = '.$IdSpkSubkonHd.'<br>';
        //echo 'TabWindow = '.$TabWindow.'<br>';
        //echo 'NmProject = '.$NmProject.'<br>';

        //MENGAMBIL data header
        $q1 = mysqli_query($koneksi,"SELECT
                                        tr_spk_subkon_hd.ApproveBy,
                                        tr_project.AlmtProject,
                                        tr_spk_subkon_hd.TglSpkSubkonHd,
                                        tr_spk_subkon_hd.IdSupplier,
                                        ms_supplier.NmSupplier,
                                        tr_spk_subkon_hd.NmPekerjaanSubkonHd,
                                        tr_spk_subkon_hd.TglMulaiSubkonHd,
                                        tr_spk_subkon_hd.TglSelesaiSubkonHd,
                                        ms_supplier.AlmtSupplier,
                                        ms_supplier.OfficeTelp,
                                        ms_supplier.EmailVendor,
                                        tr_spk_subkon_hd.TotalDpp,
                                        tr_spk_subkon_hd.TotalPpn,
                                        tr_spk_subkon_hd.TotalPph,
                                        tr_spk_subkon_hd.TotalSubkonHd,
                                        tr_spk_subkon_hd.KetSubkonHd,
                                        tr_legaldoc_hd.IsiContract,
                                        ms_supplier.Pic
                                    FROM
                                        tr_spk_subkon_hd,
                                        tr_project,
                                        ms_supplier,
                                        tr_legaldoc_hd
                                    WHERE
                                        tr_spk_subkon_hd.IdSpkSubkonHd = '".$IdSpkSubkonHd."' AND
                                        tr_spk_subkon_hd.IdProject = '".$IdProjectDefault."' AND
                                        tr_spk_subkon_hd.IdProject =  tr_project.IdProject AND
                                        tr_spk_subkon_hd.IdSupplier = ms_supplier.IdSupplier AND
                                        tr_spk_subkon_hd.IdSpkSubkonHd = tr_legaldoc_hd.DocNo

                                    ");

        $data_q1 = mysqli_fetch_array($q1);
            $ApproveBy = $data_q1['ApproveBy'];
            $AlmtProject = $data_q1['AlmtProject'];
            $TglSpkSubkonHd = $data_q1['TglSpkSubkonHd'];
            $IdSupplier = $data_q1['IdSupplier'];
            $NmSupplier = $data_q1['NmSupplier'];
            $NmPekerjaanSubkonHd = $data_q1['NmPekerjaanSubkonHd'];
            $TglMulaiSubkonHd = $data_q1['TglMulaiSubkonHd'];
            $TglSelesaiSubkonHd = $data_q1['TglSelesaiSubkonHd'];

            $AlmtSupplier = $data_q1['AlmtSupplier'];
            $OfficeTelp = $data_q1['OfficeTelp'];
            $EmailVendor   = $data_q1['EmailVendor'];

            $TotalDpp = $data_q1['TotalDpp'];
            $TotalPpn = $data_q1['TotalPpn'];
            $TotalPph = $data_q1['TotalPph'];
            $TotalSubkonHd = $data_q1['TotalSubkonHd'];

            $KetSubkonHd = $data_q1['KetSubkonHd'];
            $IsiContract = $data_q1['IsiContract'];

            $Pic = $data_q1['Pic'];





        //mengambil NamaYangApprove
        $q5 = mysqli_query($koneksi,"SELECT
                                        UserName AS NamaYangApprove,
                                        SignFile
                                    FROM
                                        ms_user
                                    WHERE
                                        UserId = '".$ApproveBy."' AND
                                        StatusUser = 'y'
                                ");
        $data_q5 = mysqli_fetch_array($q5);
        $NamaYangApprove = $data_q5['NamaYangApprove'];
        $SignFile = $data_q5['SignFile'];


        


        ?>
            <!DOCTYPE html>
                <html lang="en">
                    <head>
                        <meta charset="utf-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1">
                        <title>SPS | <?php echo $IdSpkSubkonHd; ?></title>

                        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
                        <link rel="stylesheet" href="../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
                        <link rel="stylesheet" href="../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/dist/css/adminlte.min.css">
                        <link rel="stylesheet" href="../../../../../../<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/fontawesome-free/css/all.min.css">
                        <script src="../../../../../../JsLibrary/FontAwesome.js" crossorigin="anonymous"></script>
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

                    </head>
                    <body>
                        <div class="wrapper">
                            <section class="invoice">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col-4">
                                                <img src="../../../../../../<?php echo IMAGES_BASE_PATH; ?>/VukLogo.png" width="100%">
                                            </div>
                                            <div class="col-8">
                                                <div class="row">
                                                    <div class="col-12 text-center">
                                                        <h3 class= "text-bold">PERJANJIAN  <?php echo  strtoupper(strtolower($NmPekerjaanSubkonHd)); ?></h3>
                                                        <h4>PROYEK <?php echo strtoupper(strtolower($NmProject)); ?></h4>
                                                        <quote class=""><?php echo strtoupper(strtolower($AlmtProject)); ?><br><br>
                                                        <h4>No : <?Php echo strtoupper(strtolower($IdSpkSubkonHd)); ?></h4> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <br><br>

                                <div class="row">
                                    <div class="col-sm">
                                        <?php echo $IsiContract; ?>
                                    </div>
                                </div>

                                <br> <br>


                                <div class="row">
                                            
                                            <div class="col-sm text-center">
                                                Pihak Pertama,<br>
                                                <b>PT Victory Utama Karya</b> 
                                                <br>
                                                <img src="../../../../../../UploadFile/MasterData/User/Tandatangan/<?php echo $SignFile; ?>" width="100px">
                                                <br>
                                                <b> <?php echo $NamaYangApprove; ?></b><br><i>Operational Director</i>
                                            </div>
                                            
                                            <div class="col-sm text-center">
                                                Pihak Kedua,<br>
                                                <b><?php echo $NmSupplier; ?></b>
                                                <br>
                                                <br>
                                                <br>
                                                <br>
                                                <b> <?php echo $Pic; ?></b><br><i>Director</i>
                                            </div>

                                </div>
                                


                            </section>

                             
                        </div>
                    </body>
                </html>

        <?php
    }

?>