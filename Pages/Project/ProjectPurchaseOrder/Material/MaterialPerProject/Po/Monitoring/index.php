<?php
if (!in_array('104_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    
    include 'Function/DatePendek.php';

    //memotong request url depan
    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    //echo 'var4 = '.$var4.'<br>';

    //memotong REQUEST_URI belakang
    $var2 = substr(($_SERVER['REQUEST_URI']), 35);
    //echo 'var2 = '.$var2.'<br>';

    //menggabungkan url
    $var5 = $var4 . $var2;
    //echo 'var5 = '.$var5.'<br>';	

    //untuk mendecode url yang di enrypsi
    $IdProjectDefault = $_GET['detail_1'];
    $IdPoHd = $_GET['detail_2'];
    $AsalTransaksi = $_GET['detail_3'];
    $IdTaskHd = $_GET['detail_4'];

    //untuk tax
    $TabWindow = $var6['detail_5'];

    //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
    //echo 'IdPoHd = '.$IdPoHd.'<br>';
    //echo 'AsalTransaksi = ' . $AsalTransaksi . '<br>';
    //echo 'IdTaskHd = '.$IdTaskHd.'<br>';
    if ($IdTaskHd != 0) {
        //cek task apa sudah close
        $q20 = mysqli_query($koneksi, "SELECT
                                        IdTaskHd AS IdTaskHdCek,
                                        KetTaskHd AS KetTaskAwal,
                                        NoTransaksi AS NoTransaksiAwal
                                    from
                                        tr_task_hd
                                    where
                                        IdTaskHd = '" . $IdTaskHd . "' AND
                                        StatusTaskHd != 'c'
                                    ");
        $ada_q20 = mysqli_num_rows($q20);

        $data_q20 = mysqli_fetch_assoc($q20);
        $IdTaskHdCek = $data_q20['IdTaskHdCek'];
        $KetTaskAwal = $data_q20['KetTaskAwal'];
        $NoTransaksiAwal  = $data_q20['NoTransaksiAwal'];

        //echo 'NoTransaksiAwal = ' . $NoTransaksiAwal . '<br>';


        if ($ada_q20 == 0) {
            //task sudah ditutp
            echo "<script>window.alert ('Task ini sudah tidak aktif'); document.location.href='media?page=f001';</script>";
        }
    }

    //mengambil projectid
    $q1 = mysqli_query($koneksi, "SELECT 
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        tr_project_setting.TelegramNotif
                                    FROM 
                                        tr_project,
                                        tr_project_setting
                                    WHERE 
                                        tr_project.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_project.StatusProject = 'a' AND
                                        tr_project_setting.IdProject = tr_project.IdProject
                            ");


    $data_q1 = mysqli_fetch_array($q1);
    $NmProject = $data_q1['NmProject'];
    $AlmtProject = $data_q1['AlmtProject'];
    $TelegramNotif = $data_q1['TelegramNotif'];


    //MENGAMBIL DIVISI PENGIRIM TASK
    $q3 = mysqli_query($koneksi, "SELECT
                                        IdDivision AS IdDiv_Pengirim
                                    FROM
                                        ms_user
                                    WHERE
                                        UserId = '" . $UserId . "'
                                    ");
    $data_q3 = mysqli_fetch_array($q3);
    $IdDiv_Pengirim = $data_q3['IdDiv_Pengirim']; //divisi asal login

    //echo 'IdDiv_Pengirim = '.$IdDiv_Pengirim.'<br>';


    if (!in_array($IdProjectDefault, $IdProjectAccess)) {
        echo '<div class="error-content text-center">';
        echo '<br><br>';
        echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Project</h3>';
        echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    } else {

?>
        <!doctype html>
        <html>

        <head>
            <meta charset="utf-8">
            <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
            <meta http-equiv="Pragma" content="no-cache">
            <meta http-equiv="Expires" content="0">
            <title>Monitoring | <?php echo $IdPoHd; ?></title>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
            <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
            <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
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
                                <small>PURCHASE ORDER MONITORING</small><br>
                            </h4>
                        </div>
                        <div class="col-sm-12">
                            <?php
                            if ($AsalTransaksi == 'Finance') {
                            ?>
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Finance</a></li>
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=f001">Task</a></li>
                                    <li class="breadcrumb-item active"><?php echo $IdPoHd; ?></li>
                                </ol>
                            <?php
                            } else if ($AsalTransaksi == 'Purchasing') {
                            ?>
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Project</a></li>
                                    <li class="breadcrumb-item"><a href="media?page=J000" style='text-decoration: none; color:aqua'>PO Monitoring</a></li>
                                    <li class="breadcrumb-item"><a href="media?page=J001&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=3'); ?>" style='text-decoration: none; color:aqua'><?php echo $NmProject; ?></a></li>
                                    <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Monitoring</a></li>
                                    <li class="breadcrumb-item active"><?php echo $IdPoHd; ?></li>
                                </ol>
                            <?php
                            }
                            ?>

                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">

                        <div class="col-sm-2">
                            <?php
                            if ($AsalTransaksi == 'Finance' and $IdTaskHd != 0) {
                            ?>
                                <a onclick="location.href='media?page=f001&<?php echo ('detail_1=' . $IdTaskHd . '&detail_2=Mataterial&detail_3=' . $IdPoHd); ?>&BackFromTask=y'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to Task List</a>
                            <?php
                            } else if ($AsalTransaksi == 'Tax') {
                            ?>
                                <a onclick="location.href='media?page=f100&<?php echo ('detail_1=' . $TabWindow); ?>'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to Vat List</a>
                            <?php
                            }
                            ?>


                            <!-- <button type="button" class="btn btn-block btn-outline-info btn-xs" id="Btn_AddVendor" data-toggle="modal" data-target="#Form_AddVendor"  onclick="AddVendor()">Add New Vendor</button> -->
                        </div>

                        <?php
                        //PO
                        require_once 'Po/Form_ClosePo.php';

                        //TASK
                        require_once 'TaskUpdate/Form_AddTask.php';
                        require_once 'TaskUpdate/Form_DelTask.php';

                        //DOCUMENTATION
                        require_once 'Documentation/Form_AddDoc.php';
                        require_once 'Documentation/Form_DelDoc.php';
                        require_once 'Documentation/Form_LockDoc.php';

                        //FINANCE
                        require_once 'Finance/Form_AddPay.php';
                        require_once 'Finance/Form_DelPay.php';
                        require_once 'Finance/Form_PostingPay.php';
                        require_once 'Finance/Form_ApprovePay.php';
                        require_once 'Finance/Matching/Form_Matching.php';
                        require_once 'Finance/Matching/Form_VoidMatching.php';
                        require_once 'Finance/Form_VoidPayment.php';

                        //retur
                        require_once 'Return/ReturMatching/Form_AddRtrMatch.php';
                        require_once 'Return/ReturMatching/Form_DelMatchRtr.php';
                        require_once 'Return/ReturMatching/Form_PostMatchRtr.php';

                        //SETTING
                        require_once 'Setting/Form_CancelPo.php';

                        //Tax
                        require_once 'Tax/Form_EditTax.php';
                        require_once 'Tax/Form_PostTax.php';
                        require_once 'Tax/Form_RevTax.php';

                        //Logistik
                        require_once 'Logistik/Form_EditLogistik.php';

                        ?>

                    </div>

                    <br>
                    <div id="pesan-sukses" class="callout callout-success"></div>

                    <input type="number" id="IdProjectDefault_view" value="<?php echo $IdProjectDefault; ?>" hidden>
                    <input type="text" id="NmProject_view" value="<?php echo $NmProject; ?>" hidden>
                    <input type="text" id="IdPoHd_view" value="<?php echo $IdPoHd; ?>" hidden>
                    <input type="number" id="IdDiv_Pengirim_view" value="<?php echo $IdDiv_Pengirim; ?>" hidden>
                    <input type="number" id="IdTaskHd_view" value="<?php echo $IdTaskHd; ?>" hidden>
                    <input type="text" id="AsalTransaksi_view" value="<?php echo $AsalTransaksi; ?>" hidden>
                    <input type="text" id="TelegramNotif_view" value="<?php echo $TelegramNotif; ?>" hidden>
                    <input type="text" id="MyIdJabatan_view" value="<?php echo $MyIdJabatan; ?>" hidden>


                    <div id="view"><?php include "View_MonitoringMaterial.php";  ?></div>

                </div>

                <script src="Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Monitoring/Ajax_MonitoringMaterial.js"></script>
            </section>


    <?php
    }
}
    ?>