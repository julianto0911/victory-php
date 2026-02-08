<?php
if (!in_array('80_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
<?php
} else {
    //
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
    $IdProject = $_GET['detail_1'];
    $IdSpkUpahHd = $_GET['detail_2'];
    $TabWindow = $_GET['detail_3'];
    $IdTaskHd = $var6['detail_4'];
    $TabWindow = $var6['detail_5'];
    $PajakTujuanBack = $var6['detail_6'];

    //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
    //echo 'IdSpkUpahHd = '.$IdSpkUpahHd.'<br>';
    //echo 'AsalTransaksi = '.$AsalTransaksi.'<br>';
    //echo 'PajakTujuanBack = '.$PajakTujuanBack.'<br>';

    //mengambil projectid
    $q1 = mysqli_query($koneksi, "SELECT 
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        tr_project_setting.TelegramNotif,
                                        tr_project_setting.PakaiRap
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

    $PakaiRap = $data_q1['PakaiRap'];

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
        <title>Monitoring | <?php echo $IdSpkUpahHd; ?></title>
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
                            <small>SPK UPAH MONITORING</small><br>
                        </h4>
                    </div>
                    <div class="col-sm-12">
                        <?php
                        if ($AsalTransaksi == 'Finance') {
                        ?>
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Finance</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=d120">Task</a></li>
                                <li class="breadcrumb-item active"><?php echo $IdSpkUpahHd; ?></li>
                            </ol>
                        <?php
                        } else if ($AsalTransaksi == 'Purchasing') {
                        ?>
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Transaction</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=c258">Mandor Borong</a></li>
                                <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=c259&<?php echo ('detail_1=' . $IdProjectDefault); ?>"><?php echo $NmProject; ?></a></li>
                                <li class="breadcrumb-item active"><?php echo $IdSpkUpahHd; ?></li>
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
                            if ($AsalTransaksi == 'Tax') {
                                If($PajakTujuanBack == 'pph'){
                                ?>
                                    <div class="col-sm">
                                        <a onclick="location.href='media?page=f300&<?php echo ('detail_1=' . $TabWindow); ?>'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to Vat List</a>
                                    </div>
                                <?php
                                }
                                else {
                                    ?>
                                    <div class="col-sm">
                                        <a onclick="location.href='media?page=f100&<?php echo ('detail_1=' . $TabWindow); ?>'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to Vat List</a>
                                    </div>
                                    <?php
                                }
                            } else {
                                if ($AsalTransaksi == 'Finance' and $IdTaskHd != 0) {
                                ?>
                                    <a onclick="location.href='media?page=f001&<?php echo ('detail_1=' . $IdTaskHd . '&detail_2=MandorBorong&detail_3=' . $IdSpkUpahHd); ?>&BackFromTask=y'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to Task List</a>
                                    <br><br>
                                <?php
                                } else {
                                ?>
                                    <button type="button" onclick="self.close()" class="btn btn-outline-danger btn-solid btn-xs col-sm">Close Window </button>
                                <?php
                                }
                            }
                        ?>
                    </div>

                    <?php
                        if ($AsalTransaksi != 'Tax') {
                            ?>
                                <div class="col-sm-2">
                                    <a onclick="location.href='media?page=c257&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkUpahHd . '&detail_3=4&detail_4=' . $NmProject . '&detail_5=0'); ?>'" class="btn btn-warning btn-xs col-sm" target="_blank">Opname</a>
                                </div>
                            <?php
                        }
                    ?>


                    <?php
                    //OPNAME
                    require_once 'Opname/Form_ApproveOpname.php';

                    //TASK
                    require_once 'Task/Form_AddTask.php';
                    require_once 'Task/Form_DelTask.php';

                    //DOKUMENTASI
                    require_once 'Dokumentasi/Form_AddDoc.php';
                    require_once 'Dokumentasi/Form_DelDoc.php';
                    require_once 'Dokumentasi/Form_LockDoc.php';

                    //FINANCE
                    require_once 'Finance/Form_AddPay.php';
                    require_once 'Finance/Form_DelPay.php';
                    require_once 'Finance/Form_PostingPay.php';
                    require_once 'Finance/Form_ApprovePay.php';
                    require_once 'Finance/Form_ProsesPay.php';

                    //SPK
                    require_once 'Spk/Form_ApproveCloseSpk.php';
                    require_once 'Spk/Form_AddRev.php';
                    require_once 'Spk/Form_DelRev.php';
                    require_once 'Spk/Form_SubmitRev.php';
                    require_once 'Spk/Form_PmRev.php';
                    require_once 'Spk/Form_OdRev.php';

                    //TAX
                    require_once 'Tax/Form_EditTax.php';
                    require_once 'Tax/Form_PostTax.php';

                    ?>

                </div>

                <br>
                <div id="pesan-sukses" class="callout callout-success"></div>

                <input type="number" id="IdProjectDefault_view" value="<?php echo $IdProjectDefault; ?>" readonly hidden>
                <input type="text" id="NmProject_view" value="<?php echo $NmProject; ?>" readonly hidden>
                <input type="text" id="IdSpkUpahHd_view" value="<?php echo $IdSpkUpahHd; ?>" readonly hidden>
                <input type="number" id="IdDiv_Pengirim_view" value="<?php echo $IdDiv_Pengirim; ?>" readonly hidden>
                <input type="number" id="IdTaskHd_view" value="<?php echo $IdTaskHd; ?>" readonly hidden>
                <input type="text" id="AsalTransaksi_view" value="<?php echo $AsalTransaksi; ?>" readonly hidden>
                <input type="text" id="TelegramNotif_view" value="<?php echo $TelegramNotif; ?>" readonly hidden>

                <div id="view"><?php include "View_MonitoringUpah.php"; ?></div>

            </div>

            <script src="Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Monitoring/Ajax_MonitoringUpah.js"></script>
        </section>
    </body>

    </html>


<?php
}
?>