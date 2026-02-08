<?php

if (!in_array('17_y', $ValidasiAccess)) {
?>
    <div class="error-content text-center">
        <br><br>
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>
        <p>If you are team member of any project, Please contact your team leader immediately.</p>
    </div>
<?php
} else {
    //
    include('Function/DatePendek.php');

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
    $IdTaskHd = $var6['detail_5'];
    //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
    //echo 'IdSpkUpahHd = '.$IdSpkUpahHd.'<br>';
    //echo 'IdTaskHd = '.$IdTaskHd.'<br>';
    //echo 'AsalTransaksi = ' . $AsalTransaksi . '<br>';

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
                                        tr_project.StatusProject = 'a' and
                                        tr_project.IdProject = tr_project_setting.IdProject
                            ");


    $data_q1 = mysqli_fetch_array($q1);
    $NmProject = $data_q1['NmProject'];
    $AlmtProject = $data_q1['AlmtProject'];
    $TelegramNotif = $data_q1['TelegramNotif'];

    //mengambil data tr_spk_upah_hd
    $q2 = mysqli_query($koneksi, "SELECT 
                                        ms_mandor.NmMandor,
                                        tr_spk_upah_hd.IdMandor,
                                        tr_spk_upah_hd.NmPekerjaan,
                                        tr_spk_upah_hd.TglMulai,
                                        tr_spk_upah_hd.TglSelesai,
                                        tr_spk_upah_hd.KetSpkUpahHd,
                                        tr_spk_upah_hd.StatusSpkUpahHd,
                                        ms_jenis_pekerjaan.NmJenisPekerjaan,
                                        tr_spk_upah_hd.IdJenisPekerjaan,
                                        ms_jenis_pekerjaan.UpahMaxPayOff,
                                        ms_ketentuan_harga_tax.PersenGrossup,
                                        tr_spk_upah_hd.Retensi
                                    FROM
                                        tr_spk_upah_hd,
                                        ms_mandor,
                                        ms_jenis_pekerjaan,
                                        ms_ketentuan_harga_tax
                                    WHERE
                                        tr_spk_upah_hd.IdMandor = ms_mandor.IdMandor AND
                                        tr_spk_upah_hd.IdSpkUpahHd = '" . $IdSpkUpahHd . "'  AND
                                        tr_spk_upah_hd.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_spk_upah_hd.KdMsCoaProjectHd = 4 AND
                                        tr_spk_upah_hd.IdJenisPekerjaan = ms_jenis_pekerjaan.IdJenisPekerjaan AND
                                        ms_ketentuan_harga_tax.IdKetentuan = ms_ketentuan_harga_tax.IdKetentuan
                                    ");

    $data_q2 = mysqli_fetch_array($q2);
    $NmMandor = $data_q2['NmMandor'];
    $IdMandor = $data_q2['IdMandor'];
    $NmPekerjaan = $data_q2['NmPekerjaan'];
    $TglMulai = $data_q2['TglMulai'];
    $TglSelesai = $data_q2['TglSelesai'];
    $KetSpkUpahHd = $data_q2['KetSpkUpahHd'];
    $StatusSpkUpahHd = $data_q2['StatusSpkUpahHd'];

    $IdJenisPekerjaan = $data_q2['IdJenisPekerjaan'];
    $NmJenisPekerjaan = $data_q2['NmJenisPekerjaan'];

    $UpahMaxPayOff = $data_q2['UpahMaxPayOff'];

    $PersenGrossup = $data_q2['PersenGrossup'];

    $Retensi = $data_q2['Retensi'];

?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>OP | <?php echo $IdSpkUpahHd; ?></title>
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
                            <small>SPK UPAH OPNAME</small><br>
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
                        } else {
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
                        if ($AsalTransaksi == 'Finance' and $IdTaskHd != 0) {
                        ?>
                            <a onclick="location.href='media?page=f001&<?php echo ('detail_1=' . $IdTaskHd . '&detail_2=Mandor&detail_3=' . $IdSpkUpahHd); ?>&BackFromTask=y'" class="btn btn-secondary btn-xs col-sm"><i class="fa-solid fa-backward"></i> Back to Task List</a>
                        <?php
                        } else {
                        ?>
                            <button type="button" onclick="self.close()" class="btn btn-outline-danger btn-solid btn-xs col-sm">Close Window </button>
                        <?php
                        }
                        ?>
                    </div>
                    <div class="col-sm-3">
                        <?php
                        if ($StatusSpkUpahHd == 'e' or $StatusSpkUpahHd == 'z') {
                        ?>
                            <div class="row">
                                <div class="col-sm">
                                    <button type="button" class="btn btn-block btn-primary btn-xs disabled">New Opname</button>
                                </div>
                                <div class="col-sm">
                                    <button type="button" class="btn btn-block btn-success btn-xs disabled">New Credit Note</button>
                                </div>
                            </div>
                        <?php

                        } else {
                        ?>
                            <div class="row">
                                <div class="col-sm">
                                    <?php
                                    if (in_array('17_y', $ValidasiInput)) {
                                    ?>
                                        <a data-toggle="modal" data-target="#Form_AddNewOp" onclick="AddNewOp();" class="btn btn-primary btn-xs col">New Opname</a>
                                    <?php
                                    } else {
                                    ?>
                                        <button type="button" class="btn btn-block btn-primary btn-xs disabled">New Opname</button>
                                    <?php
                                    }
                                    ?>
                                </div>
                                <div class="col-sm">
                                    <?php
                                    if (in_array('17_y', $ValidasiInput)) {
                                    ?>
                                        <button type="button" class="btn btn-block btn-success btn-xs" id="Btn_AddCreditNote" data-toggle="modal" data-target="#Form_AddCreditNote" onclick="AddCreditNote();">New Credit Note</button>
                                    <?php
                                    } else {
                                    ?>
                                        <button type="button" class="btn btn-block btn-success btn-xs disabled">New Credit Note</button>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php
                        }
                        ?>

                    </div>
                    <div class="col-sm-2">
                        <a href="media?page=c268&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkUpahHd . '&detail_3=Purchasing&detail_4=0'); ?>" class="btn btn-info btn-xs col-12" target="_blank">Monitoring</a>
                    </div>

                    <?php
                    if ($Retensi > 0) {
                    ?>
                        <div class="col-sm-2">
                            <button type="button" class="btn btn-block bg-purple btn-xs" id="Btn_AddRetensi" data-toggle="modal" data-target="#Form_AddRetensi" onclick="AddRetensi();">Request Retensi</button>
                        </div>
                    <?php
                    }

                    ?>



                </div>

                <?php
                require_once 'Form_NewOp.php';
                require_once 'Form_EditOpname.php';
                require_once 'Form_PostOpname.php'; //submit
                require_once 'Form_PostOpname_1.php'; //PM post
                require_once 'Form_ApproveOpname.php'; //OD post
                require_once 'Form_DelOpname.php';
                require_once 'Form_AddCreditNote.php';
                require_once 'Form_ApproveCreditNote.php';
                require_once 'Form_DelCreditNote.php';
                require_once 'Form_PostCreditNote.php';


                require_once 'AddDocument/Form_AddDoc.php';
                require_once 'AddDocument/Form_DelDoc.php';

                require_once 'Retensi/Form_AddRetensi.php';
                require_once 'Retensi/Form_SubmitRetensi.php';
                require_once 'Retensi/Form_PostRetensi.php';
                require_once 'Retensi/Form_ApproveRetensi.php';

                ?>

                <br>

                <div id="pesan-sukses" class="callout callout-success"></div>

                <!-- HEADER INFORMATION -->
                <div class="row">
                    <div class="col-sm">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                Document No
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo $IdSpkUpahHd; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-4">
                                                Mandor
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo $NmMandor . ' (' . $IdMandor . ')'; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-4">
                                                Keterangan
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo $KetSpkUpahHd; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                Pekerjaan
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo $NmJenisPekerjaan; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-4">
                                            </div>
                                            <div class="col-sm">
                                                &nbsp; &nbsp;<?php echo $NmPekerjaan; ?>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-sm">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                Tanggal Mulai
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo DateToIndo($TglMulai); ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-4">
                                                Tanggal Selesai
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo DateToIndo($TglSelesai); ?>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div id="view"><?php include "View_OpnameUpah.php"; ?></div>

            </div>
            <input type="number" id="IdProjectDefault_view" value="<?php echo $IdProjectDefault; ?>" hidden>
            <input type="text" id="IdSpkUpahHdDefault_view" value="<?php echo $IdSpkUpahHd; ?>" hidden>
            <input type="number" id="TabWindowDefault_view" value="<?php echo $TabWindow; ?>" hidden>
            <input type="text" id="IdMandorCreditNote_view" value="<?php echo $IdMandor; ?>" hidden>
            <input type="text" id="NmMandorCreditNote_view" value="<?php echo $NmMandor; ?>" hidden>
            <input type="text" id="UpahMaxPayOff_view" value="<?php echo $UpahMaxPayOff; ?>" hidden>
            <input type="text" id="PersenGrossup_view" value="<?php echo $PersenGrossup; ?>" hidden>

            <!-- nbotif -->
            <input type="text" id="NmProjectDefault_View" value="<?php echo $NmProject; ?>" hidden>
            <input type="text" id="TelegramNotif_View" value="<?php echo $TelegramNotif; ?>" hidden>

            <!-- task -->
            <input type="number" id="IdTaskHd_View" value="<?php echo $IdTaskHd; ?>" hidden>


            <script src="Pages/Project/ProjectPurchaseOrder/MandorBorong/MandorPerProject/Final/Opname/Ajax_OpmaneUpah.js"></script>
        </section>

    </body>

    </html>

<?php
}
?>

<!-- ADD CREDIT NOTE -->
<script>
    function AddCreditNote() {
        $("#PesanError_AddCreditNote, #BtnReset_AddCreditNote, #Loading_AddCreditNote").hide();
        $("#ModalTitle_AddCreditNote").html("New Mandor Credit Note");
        $('#Form_AddCreditNote').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdProjectDefault_view = $("#IdProjectDefault_view").val(); //default
        $("#IdProjectDefault_FormAddCreditNote").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkUpahHdDefault_view = $("#IdSpkUpahHdDefault_view").val(); //default
        $("#IdSpkUpahHdDefault_FormAddCreditNote").val(IdSpkUpahHdDefault_view).attr("readonly", "readonly");

        var TabWindowDefault_view = $("#TabWindowDefault_view").val(); //default
        $("#TabWindowDefault_FormAddCreditNote").val(TabWindowDefault_view).attr("readonly", "readonly");

        var IdMandorCreditNote_view = $("#IdMandorCreditNote_view").val();
        $("#IdMandorCreditNote_FormAddCreditNote").val(IdMandorCreditNote_view).attr("readonly", "readonly");

        var NmMandorCreditNote_view = $("#NmMandorCreditNote_view").val();
        $("#NmMandorCreditNote_FormAddCreditNote").val(NmMandorCreditNote_view).attr("readonly", "readonly");

        var PersenGrossup_view = $("#PersenGrossup_view").val();
        $("#PersenGrossup_FormAddCreditNote").val(PersenGrossup_view).attr("readonly", "readonly");



        //for motif telegram
        var NmProjectDefault_View = $("#NmProjectDefault_View").val();
        $("#NmProjectDefault_FormAddCreditNote").val(NmProjectDefault_View).attr("readonly", "readonly");

        var TelegramNotif_View = $("#TelegramNotif_View").val();
        $("#TelegramNotif_FormAddCreditNote").val(TelegramNotif_View).attr("readonly", "readonly");

    }
</script>

<!-- Add Retensi -->
<script>
    function AddRetensi() {
        $("#PesanError_AddRetensi, #BtnReset_AddRetensi, #Loading_AddRetensi, #DetailRetensi_div").hide();
        $("#ModalTitle_AddRetensi").html("Request Retensi");
        $('#Form_AddRetensi').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormAddRetensi").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkUpahHdDefault_view = $("#IdSpkUpahHdDefault_view").val();
        $("#IdSpkUpahHdDefault_FormAddRetensi").val(IdSpkUpahHdDefault_view).attr("readonly", "readonly");

        var TabWindowDefault_view = $("#TabWindowDefault_view").val();
        $("#TabWindowDefault_FormAddRetensi").val(TabWindowDefault_view).attr("readonly", "readonly");

        //kontent
        var UpahMaxPayOff_view = $("#UpahMaxPayOff_view").val();
        $("#UpahMaxPayOff_FormAddRetensi").val(UpahMaxPayOff_view).attr("readonly", "readonly");

        //for motif telegram
        var NmProjectDefault_View = $("#NmProjectDefault_View").val();
        $("#NmProjectDefault_FormAddRetensi").val(NmProjectDefault_View).attr("readonly", "readonly");

        var TelegramNotif_View = $("#TelegramNotif_View").val();
        $("#TelegramNotif_FormAddRetensi").val(TelegramNotif_View).attr("readonly", "readonly");

    }
</script>

<!-- Add New Opname baru -->
<script>
    function AddNewOp() {
        $("#PesanError_AddNewOp, #BtnReset_AddNewOp, #Loading_AddNewOp").hide();
        $("#ModalTitle_AddNewOp").html("New Opname");
        $('#Form_AddNewOp').modal({
            backdrop: 'static',
            keyboard: false
        })

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormAddNewOp").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkUpahHdDefault_view = $("#IdSpkUpahHdDefault_view").val();
        $("#IdSpkUpahHdDefault_FormAddNewOp").val(IdSpkUpahHdDefault_view).attr("readonly", "readonly");

        var TabWindowDefault_view = $("#TabWindowDefault_view").val();
        $("#TabWindowDefault_FormAddNewOp").val(TabWindowDefault_view).attr("readonly", "readonly");

        //contern

        var NmProjectDefault_View = $("#NmProjectDefault_View").val();
        $("#NmProjectDefault_FormAddNewOp").val(NmProjectDefault_View).attr("readonly", "readonly");
    }
</script>