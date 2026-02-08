<?php
    if(!in_array('87_y',$ValidasiAccess)){
        ?>
            <div class="error-content text-center">
                <br><br>
                <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>            
                <p>If you are team member of any project, Please contact your team leader immediately.</p>
            </div>   
        <?php
    }
    else {
        //
        include('Function/DatePendek.php');
        include('Function/terbilang.php');

        //memotong request url depan
        $var4 = substr(($_SERVER['REQUEST_URI']),0,25);
        
        //memotong REQUEST_URI belakang
        $var2 = substr(($_SERVER['REQUEST_URI']),35);
        //echo 'var2 = '.$var2.'<br>';
        
        //menggabungkan url
        $var5 = $var4.$var2;
        //echo 'var5 = '.$var5.'<br>';	
        
        //untuk mendecode url yang di enrypsi
        $IdProjectDefault = $_GET['detail_1'];
        $IdDraftHd = $_GET['detail_2'];
        $IdTaskHd = $_GET['detail_5'];

        //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
        //echo 'IdTaskHd = '.$IdTaskHd.'<br>';

        //cek task
        if($IdTaskHd != 0){
            //cek task apa sudah close
            $q20 = mysqli_query($koneksi,"SELECT
                                            IdTaskHd AS IdTaskHdCek
                                        from
                                            tr_task_hd
                                        where
                                            IdTaskHd = '".$IdTaskHd."' AND
                                            StatusTaskHd != 'c'            
                                        ");
            $ada_q20 = mysqli_num_rows($q20);

            if($ada_q20 == 0){
                //task sudah ditutp
                echo"<script>window.alert ('Task ini sudah tidak aktif'); window.history.go(-1)</script>"; 
            }
        }

                //mengambil projectid
                $q1 = mysqli_query($koneksi,"SELECT
                                                tr_project.NmProject,
                                                tr_project.AlmtProject,
                                                tr_project_setting.PakaiKomparasiHarga,
                                                tr_project_setting.TelegramNotif,
                                                tr_project_setting.PakaiRap
                                            FROM
                                                tr_project,
                                                tr_project_setting
                                            WHERE
                                                tr_project.IdProject = '".$IdProjectDefault."' AND
                                                tr_project.IdProject = tr_project_setting.IdProject
                                        ");
                
                    $data_q1 = mysqli_fetch_array($q1);
                    $NmProject = $data_q1['NmProject'];
                    $AlmtProject = $data_q1['AlmtProject'];

                    $PakaiKomparasiHarga = $data_q1['PakaiKomparasiHarga'];
                    $PakaiRap  = $data_q1['PakaiRap'];

                    //telegram
                    $TelegramNotif = $data_q1['TelegramNotif'];

                    $q3 = mysqli_query($koneksi,"SELECT
                                                    IdTrRapHd
                                                FROM
                                                    tr_spk_subkon_hd
                                                WHERE
                                                    IdSpkSubkonHd = '".$IdDraftHd."' AND
                                                    IdProject = '".$IdProjectDefault."'
                                                ");
                    $data_q3 = mysqli_fetch_assoc($q3);
                        $IdTrRapHd = $data_q3['IdTrRapHd'];

                    //mengambil data untuk task
                    $qDiv = mysqli_query($koneksi,"SELECT
                                                        IdDivision AS IdDivAsal
                                                    FROM
                                                        ms_user
                                                    WHERE
                                                        UserId = '".$UserId."'
                                                    ");

                    $dataDiv = mysqli_fetch_assoc($qDiv);
                    $IdDivAsal = $dataDiv['IdDivAsal'];

                    //echo 'IdDivAsal = '.$IdDivAsal.'<br>';
                    //echo 'MyIdJabatan = '.$MyIdJabatan.'<br>';
                   



                    ?>
                    <!doctype html>
                    <html>

                    <head>
                        <meta charset="utf-8">
                        <title>Draft | <?php echo $IdDraftHd; ?></title>
                        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
                        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
                        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
                        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
                        <link rel="stylesheet" href="Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/Steps.css">
                        
                    </head>

                    <body>
                        <section class="content-header">
                            <div class="container-fluid">
                                <div class="row mb-2">
                                    <div class="col-sm-6 ">
                                        <?php echo $NmProject; ?><br>
                                        <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                                    </div>
                                    <div class="col-sm-6 text-right">
                                        <h4>
                                            <small>View Draft SPK Subcon</small><br>
                                        </h4>
                                    </div>
                                    <div class="col-sm-12">
                                        <ol class="breadcrumb float-sm-right">
                                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Project</a></li>
                                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=s001">Subkontraktor</a></li>
                                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=s101&<?php echo ('detail_1='.$IdProjectDefault.'&detail_2=1'); ?>"><?php echo $NmProject; ?></a></li>
                                            <li class="breadcrumb-item active"><?php echo $IdDraftHd; ?></li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section class="content">
                            <div class="container-fluid">
                                <div id="pesan-sukses" class="callout callout-success"></div>
                                    <?php 
                                        require_once 'Form_AddIsiDraft.php'; 
                                        require_once 'Form_HapusIsiDraft.php'; 
                                        require_once 'Form_EditIsiDraft.php'; 

                                        //dokumentasi Form_AddDoc
                                        require_once 'Dokumentasi/Form_AddDoc.php'; 
                                        require_once 'Dokumentasi/Form_DelDoc.php'; 
                                        require_once 'Dokumentasi/Form_LockDoc.php'; 

                                        //hitung proyek
                                        require_once 'HitungVolLapangan/Form_RubahVol.php'; 
                                        require_once 'HitungVolLapangan/Form_ResponVol.php'; 
                                        require_once 'HitungVolLapangan/Form_PmVol.php'; 

                                        //Komparasi harga
                                        require_once 'KomparasiHarga/Form_AddVendor.php'; 
                                        require_once 'KomparasiHarga/Form_DelVendor.php'; 
                                        require_once 'KomparasiHarga/Form_AddHargaSatuanInstall.php'; 
                                        require_once 'KomparasiHarga/Form_ReqVendor.php'; 
                                            require_once 'KomparasiHarga/Form_AddPaymentTerm.php'; 
                                            require_once 'KomparasiHarga/Form_GrossUpInstall.php'; 
                                            require_once 'KomparasiHarga/Form_DocToPay.php'; 
                                            require_once 'KomparasiHarga/Form_DelTerm.php'; 


                                        //pemilihan vendor
                                        require_once 'PemilihanVendor/Form_ChooseVendor.php'; 
                                        require_once 'PemilihanVendor/Form_UnChooseVendor.php'; 
                                        require_once 'PemilihanVendor/Form_ResponPilihVendor.php'; 

                                        //term and cond
                                        require_once 'TermAndCond/Form_AddTc.php'; 
                                        require_once 'TermAndCond/Form_DelTc.php'; 
                                        

                                        //Tax Review
                                        require_once 'TaxReview/Form_ResponTaxReview.php';

                                        //legal review
                                        require_once 'LegalReview/Form_ResponLegalReview.php';

                                        //book to final spk
                                        require_once 'BookToFinal/Form_ResponFinalSpk.php';



                                    ?>

                                <div id="view"><?php include "View_SetupPekerjaan_0.php"; ?></div>

                            </div>

                        
                            

                            <script src="Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/DraftSpk/SetupDraftSpk/Ajax_SetupDraftSpk.js"></script>

                        </section>
                    </body>
                    </html>

                <?php
    }
?>

