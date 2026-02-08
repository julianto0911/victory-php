<?php
if (!in_array('87_y', $ValidasiAccess)) {
    session_destroy();
    echo ("<script>window.location = 'logout';</script>");
    exit();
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
    $IdProjectDefault = $_GET['detail_1'];
    $IdSpkSubkonHd = $_GET['detail_2'];
    $TabWindow = $_GET['detail_3'];
    $IdTaskHd = $_GET['detail_5'];

    //echo 'IdProjectDefault = '.$IdProjectDefault.'<br>';
    //echo 'IdDraftHd = '.$IdSpkSubkonHd.'<br>';
    //echo 'TabWindow = '.$TabWindow.'<br>';
    //echo 'IdTaskHd = '.$IdTaskHd.'<br>';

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

    //mengambil projectid
    $q1 = mysqli_query($koneksi, "SELECT 
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        ms_supplier.NmSupplier,
                                        tr_spk_subkon_hd.KetSubkonHd,
                                        tr_spk_subkon_hd.TglSpkSubkonHd,
                                        tr_spk_subkon_hd.NmPekerjaanSubkonHd,
                                        tr_spk_subkon_hd.TglMulaiSubkonHd,
                                        tr_spk_subkon_hd.TglSelesaiSubkonHd,
                                        tr_spk_subkon_hd.Retensi,
                                        tr_spk_subkon_hd.StatusSubkonHd,
                                        tr_spk_subkon_hd.IdSupplier
                                    FROM 
                                        tr_project,
                                        tr_spk_subkon_hd,
                                        ms_supplier
                                    WHERE 
                                        tr_project.IdProject = '" . $IdProjectDefault . "' AND
                                        tr_project.StatusProject = 'a' AND
                                        tr_spk_subkon_hd.IdProject = tr_project.IdProject AND
                                        ms_supplier.IdSupplier = tr_spk_subkon_hd.IdSupplier AND
                                        tr_spk_subkon_hd.IdSpkSubkonHd  = '" . $IdSpkSubkonHd . "'
                            ");


    $data_q1 = mysqli_fetch_array($q1);
    $NmProject = $data_q1['NmProject'];
    $AlmtProject = $data_q1['AlmtProject'];



    $KetSubkonHd = $data_q1['KetSubkonHd'];
    $NmSupplier = $data_q1['NmSupplier'];
    $TglSpkSubkonHd = $data_q1['TglSpkSubkonHd'];
    $NmPekerjaanSubkonHd = $data_q1['NmPekerjaanSubkonHd'];
    $TglMulaiSubkonHd = $data_q1['TglMulaiSubkonHd'];
    $TglSelesaiSubkonHd = $data_q1['TglSelesaiSubkonHd'];
    $Retensi = $data_q1['Retensi'];

    $IdSupplier = $data_q1['IdSupplier'];

    $StatusSubkonHd = $data_q1['StatusSubkonHd'];

    if ($StatusSubkonHd == 'b') {
        $StatusSubkonHd_table = '<span class="badge badge-success text-xs">SPK RELEASE</span>';
    } else if ($StatusSubkonHd == 'c') {
        $StatusSubkonHd_table = '<span class="badge bg-fuchsia text-xs">OPNAME RUNNING</span>';
    } else if ($StatusSubkonHd == 'z') {
        $StatusSubkonHd_table = '<span class="badge bg-danger text-xs">SPK CLOSED</span>';
    }

?>
    <!doctype html>
    <html>

    <head>
        <meta charset="utf-8">
        <title>OP | <?php echo $IdSpkSubkonHd; ?></title>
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
                            <small>SPK SUBKON OPNAME</small><br>
                        </h4>
                    </div>
                    <div class="col-sm-12">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Project</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=s001">Subkontraktor</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Final SPK</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Opname</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=s101&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=2'); ?>"><?php echo $NmProject; ?></a></li>
                            <li class="breadcrumb-item active"><?php echo $IdSpkSubkonHd; ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-2">
                        <button type="button" onclick="self.close()" class="btn btn-outline-danger btn-solid btn-xs col-sm">Close Window </button>
                    </div>
                    <div class="col-sm-2">
                        <?php
                        if ((in_array('87_y', $ValidasiPost)) and $StatusSubkonHd != 'z') {
                        ?>
                            <button type="button" class="btn btn-block btn-info btn-xs" id="Btn_AddOpname" data-toggle="modal" data-target="#Form_AddOpname" onclick="AddOpname();">New Opname</button>
                        <?php
                        }
                        ?>
                    </div>

                    <div class="col-sm-2">
                        <?php
                        if ((in_array('87_y', $ValidasiPost)) and $StatusSubkonHd != 'z') {
                        ?>
                            <a class="btn btn-block btn-success btn-xs" id="Btn_AddCreditNote" data-toggle="modal" data-target="#Form_AddCreditNote" onclick="AddCreditNote();">New Credit Note</a>
                        <?php
                        }
                        ?>

                    </div>

                    <div class="col-sm-2">
                        <a href="media?page=s301&<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdSpkSubkonHd . '&detail_4=0&detail_5=2'); ?>" class="btn btn-info btn-xs col-sm-12" target="_self">Monitoring</a>
                    </div>

                </div>

                <?php
                require_once 'Form_AddOpmaneSubkon.php';
                require_once 'Form_PostOpname.php'; //ganti ke submit
                require_once 'Form_ResponPm.php';
                require_once 'Form_EditOpname.php';
                require_once 'Form_DelOpname.php';
                require_once 'Form_ResponOd.php';

                require_once 'Form_RevokeOp.php';

                //doc
                require_once 'AddDocument/Form_AddDoc.php';
                require_once 'AddDocument/Form_DelDoc.php';

                //CREDIT NOTE
                require_once 'CreditNote/Form_AddCreditNote.php';
                require_once 'CreditNote/Form_PostCreditNote.php';  // PM Approval
                require_once 'CreditNote/Form_EditCreditNote.php';
                require_once 'CreditNote/Form_DelCreditNote.php';
                require_once 'CreditNote/Form_OdApprovalCn.php';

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
                                                : <?php echo $IdSpkSubkonHd; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-4">
                                                Tanggal Doc
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo DateToIndo($TglSpkSubkonHd); ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-4">
                                                Status
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo $StatusSubkonHd_table; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                SubKontraktor
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo $NmSupplier; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-4">
                                                Pekerjaan
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo $NmPekerjaanSubkonHd; ?>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-4">
                                                Periode
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo DateToIndo($TglMulaiSubkonHd) . ' s/d ' . DateToIndo($TglSelesaiSubkonHd); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                Catatan
                                            </div>
                                            <div class="col-sm">
                                                : <?php echo $KetSubkonHd; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <input type="number" id="IdProjectDefault_view" value="<?php echo $IdProjectDefault; ?>" readonly hidden>
                <input type="text" id="IdSpkSubkonHdDefault_view" value="<?php echo $IdSpkSubkonHd; ?>" readonly hidden>
                <input type="number" id="TabWindowDefault_view" value="<?php echo $TabWindow; ?>" readonly hidden>
                <input type="number" id="IdSupplierDefault_view" value="<?php echo $IdSupplier; ?>" readonly hidden>
                <input type="text" id="NmSupplier_view" value="<?php echo $NmSupplier; ?>" readonly hidden>
                <input type="number" id="IdTaskHd_view" value="<?php echo $IdTaskHd; ?>" readonly hidden>

                <!-- tele 
                        <input type="text" id="TelegramNotif_view" value="<?php //echo $TelegramNotif; 
                                                                            ?>" >
                        <input type="text" id="NmProjectDefault_view" value="<?php //echo $NmProject; 
                                                                                ?>" >
                        -->

                <div id="view"><?php include "View_OpnameSubkon.php"; ?></div>


                <script src="Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/FinalSPk/Opname/Ajax_OpnameSubkon.js"></script>


            </div>
        </section>

    </body>

    </html>


<?php
}
?>

<!-- Add Opname Subkon -->
<script>
    function AddOpname() {
        $("#PesanError_AddOpname, #BtnReset_AddOpname, #Loading_AddOpname, #Detail_Pekerjaan_div, #DetailCn_div").hide();
        $("#ModalTitle_AddOpname").html("New Opname");
        $('#Form_AddOpname').modal({
            backdrop: 'static',
            keyboard: false
        });

        //DEFAULT
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormAdd").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkSubkonHdDefault_view = $("#IdSpkSubkonHdDefault_view").val();
        $("#IdSpkSubkonHdDefault_FormAdd").val(IdSpkSubkonHdDefault_view).attr("readonly", "readonly");

        var TabWindowDefault_view = $("#TabWindowDefault_view").val();
        $("#TabWindowDefault_FormAdd").val(TabWindowDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHdDefault_FormAdd").val(IdTaskHd_view).attr("readonly", "readonly");

    }
</script>

<!-- ADD CREDIT NOTE -->
<script>
    function AddCreditNote() {
        $("#PesanError_AddCreditNote, #BtnReset_AddCreditNote, #Loading_AddCreditNote").hide();
        $("#ModalTitle_AddCreditNote").html("New Subkon Credit Note");
        $('#Form_AddCreditNote').modal({
            backdrop: 'static',
            keyboard: false
        });

        //default
        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormAddCreditNote").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdSpkSubkonHdDefault_view = $("#IdSpkSubkonHdDefault_view").val();
        $("#IdSpkSubkonHdDefault_FormAddCreditNote").val(IdSpkSubkonHdDefault_view).attr("readonly", "readonly");

        var TabWindowDefault_view = $("#TabWindowDefault_view").val();
        $("#TabWindowDefault_FormAddCreditNote").val(TabWindowDefault_view).attr("readonly", "readonly");

        var IdTaskHd_view = $("#IdTaskHd_view").val();
        $("#IdTaskHd_FormAddCreditNote").val(IdTaskHd_view).attr("readonly", "readonly");

        //content
        var IdSupplierDefault_view = $("#IdSupplierDefault_view").val();
        $("#IdSupplierDefault_FormAddCreditNote").val(IdSupplierDefault_view).attr("readonly", "readonly");

        var NmSupplier_view = $("#NmSupplier_view").val();
        $("#NmSupplier_FormAddCreditNote").val(NmSupplier_view).attr("readonly", "readonly");

    }
</script>