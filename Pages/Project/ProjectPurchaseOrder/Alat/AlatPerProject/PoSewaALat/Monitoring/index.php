<?php
if (!in_array('22_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    
    include 'Function/DatePendek.php';

    //memotong request url depan
    $var4 = substr(($_SERVER['REQUEST_URI']), 0, 25);
    $var2 = substr(($_SERVER['REQUEST_URI']), 35);

    $var5 = $var4 . $var2;

    $IdSpkSewaHd = $_GET['detail_1'];
    $IdProjectDefault = $_GET['detail_2'];
    $AsalTransaksi = $_GET['detail_3'];
    $IdTaskHd = $_GET['detail_4'];
    $TabWindow = $_GET['detail_5'];
    $PajakTujuanBack = $_GET['detail_6'];


    //echo 'IdSpkSewaHd = ' . $IdSpkSewaHd . '<br>';
    //echo 'IdProjectDefault = ' . $IdProjectDefault . '<br>';
    //echo 'AsalTransaksi = ' . $AsalTransaksi . '<br>';
    //echo 'IdTaskHd = ' . $IdTaskHd . '<br>';



    //MENGAMBIL DIVISI PENGIRIM TASK
    $q3 = mysqli_query($koneksi, "SELECT
                                        IdDivision AS IdDiv_Pengirim
                                    FROM
                                        ms_user
                                    WHERE
                                        UserId = '" . $UserId . "'
                                    ");
    $data_q3 = mysqli_fetch_array($q3);
    $IdDiv_Pengirim = $data_q3['IdDiv_Pengirim'];
    //echo 'IdDiv_Pengirim = '.$IdDiv_Pengirim.'<br>'; //divisi udser id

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
                                        tr_project.IdProject = tr_project_setting.IdProject
                            ");

    $data_q1 = mysqli_fetch_array($q1);
    $NmProject = $data_q1['NmProject'];
    $AlmtProject = $data_q1['AlmtProject'];
    $TelegramNotif  = $data_q1['TelegramNotif'];

    //cek task masih aktif ?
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

        //echo 'ada_q20 = '.$ada_q20.'<br>';

        if ($ada_q20 == 0) {
            //task sudah ditutp
            echo "<script>window.alert ('Task ini sudah tidak aktif'); document.location.href='media?page=f001';</script>";
        }
    }

?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Monitoring | <?php echo $IdSpkSewaHd; ?></title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    </head>

    <tbody>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6 ">
                        <?php echo $NmProject; ?><br>
                        <quote class="text-muted"><?php echo $AlmtProject; ?></quote>
                    </div>
                    <div class="col-sm-6 text-right">
                        <h4>
                            <small>SEWA ALAT MONITORING</small><br>
                        </h4>
                    </div>
                    <div class="col-12">
                        <?php
                        if ($AsalTransaksi == 'Finance') {
                        ?>
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Finance</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=f001">Task</a></li>
                                <li class="breadcrumb-item active"><?php echo $IdSpkSewaHd; ?></li>
                            </ol>
                        <?php
                        } else if ($AsalTransaksi == 'AdminHo') {
                        ?>
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href='?page=dashboard' style='text-decoration: none; color:aqua'><i class="fa-solid fa-house"></i></a></li>
                                <li class="breadcrumb-item"><a href="media?page=c301" style='text-decoration: none; color:aqua'>Alat Dashboard</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=c302&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=4'); ?>"><?php echo $NmProject; ?></a></li>
                                <li class="breadcrumb-item active"><?php echo $IdSpkSewaHd; ?></li>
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
                    <!--
                    <div class="col-sm-2">
                        <?php
                        if ($AsalTransaksi == 'Finance' and $IdTaskHd != 0) {
                        ?>
                            <a onclick="location.href='media?page=f001&<?php echo ('detail_1=' . $IdTaskHd . '&detail_2=Alat&detail_3=' . $IdSpkSewaHd); ?>&BackFromTask=y'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to Task List</a>
                            <br><br>
                        <?php
                        } else if ($AsalTransaksi == 'Tax') {
                        ?>
                            <a onclick="location.href='media?page=f100&<?php echo ('detail_1=' . $TabWindow); ?>'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to Vat List</a>
                            <br><br>
                        <?php
                        }
                        ?>
                    </div>
                    -->
                    <div class="col-sm-2">
                        <?php
                        if ($AsalTransaksi == 'Tax') {
                            if ($PajakTujuanBack == 'pph') {
                        ?>
                                <div class="col-sm">
                                    <a onclick="location.href='media?page=f300&<?php echo ('detail_1=' . $TabWindow); ?>'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to Vat List</a>
                                    <br><br>
                                </div>
                            <?php
                            } else {
                            ?>
                                <div class="col-sm">
                                    <a onclick="location.href='media?page=f100&<?php echo ('detail_1=' . $TabWindow); ?>'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to Vat List</a>
                                    <br><br>
                                </div>
                            <?php
                            }
                        } else {
                            if ($AsalTransaksi == 'Finance' and $IdTaskHd != 0) {
                            ?>
                                <a onclick="location.href='media?page=f001&<?php echo ('detail_1=' . $IdTaskHd . '&detail_2=Alat&detail_3=' . $IdSpkSewaHd); ?>&BackFromTask=y'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to Task List</a>
                                <br><br>
                        <?php
                            } else {
                            }
                        }
                        ?>
                    </div>

                    <?php
                    //spk
                    require_once 'Spk/Form_TerimaBarangSewa.php';
                    require_once 'Spk/Form_ApproveTerimaBarangSewa.php';
                    require_once 'Spk/Form_KembalikanSewa.php';
                    require_once 'Spk/Form_ApprovalClosing.php';

                    //dokumentasi
                    require_once 'Dokumentasi/Form_AddDoc.php';
                    require_once 'Dokumentasi/Form_DelDoc.php';
                    require_once 'Dokumentasi/Form_LockDoc.php';

                    //task
                    require_once 'Task/Form_AddTask.php';
                    require_once 'Task/Form_DelTask.php';

                    //finance
                    require_once 'Finance/Form_AddPay.php';
                    require_once 'Finance/Form_DelPay.php';
                    require_once 'Finance/Form_PostingPay.php';
                    require_once 'Finance/Form_ApprovePay.php';
                    require_once 'Finance/Matching/Form_MatchPay.php';
                    require_once 'Finance/Matching/Form_VoidMatching.php';
                    require_once 'Finance/Form_VoidPayment.php';

                    //tax
                    require_once 'Tax/Form_EditTax.php';
                    require_once 'Tax/Form_PostTax.php';
                    require_once 'Tax/Form_RevTax.php';

                    //return
                    require_once 'SpkReturn/Form_AddSwRtrMatch.php';
                    require_once 'SpkReturn/Form_DelSwRtrMatch.php';
                    require_once 'SpkReturn/Form_ApprSwRtrMatch.php';
                    require_once 'SpkReturn/Form_VoidSwRtrMatch.php';

                    //setting
                    require_once 'Setting/Form_CancelPo.php';


                    ?>


                </div>

                <div id="pesan-sukses" class="callout callout-success"></div>

                <input type="text" value="<?php echo $IdSpkSewaHd; ?>" id="IdSpkSewaHdDefault_view" readonly hidden>
                <input type="number" value="<?php echo $IdProjectDefault; ?>" id="IdProjectDefault_view" readonly hidden>
                <input type="text" value="<?php echo $NmProject; ?>" id="NmProjectDefault_view" readonly hidden>
                <input type="text" value="<?php echo $TelegramNotif; ?>" id="TelegramNotif_view" readonly hidden>
                <input type="number" value="<?php echo $IdDiv_Pengirim; ?>" id="IdDiv_Pengirim_view" readonly hidden>
                <input type="text" value="<?php echo $AsalTransaksi; ?>" id="AsalTransaksi_view" readonly hidden>
                <input type="number" value="<?php echo $IdTaskHd; ?>" id="IdTaskHd_view" readonly hidden>


                <div id="view"><?php include "View_MonitoringSewa.php";
                                ?></div>

            </div>

            <script src="Pages/Project/ProjectPurchaseOrder/Alat/AlatPerProject/PoSewaALat/Monitoring/AjaxSewa.js"></script>
        </section>
    </tbody>

    </html>

<?php
}
?>