<?php
if (!in_array('75_y', $ValidasiAccess)) {
    echo '<div class="error-content text-center">';
    echo '<br><br>';
    echo '<h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! You Do Not Have Permission To Access This Page</h3>';
    echo '<p>If you are team member of any project, Please contact your team leader immediately.</p>';
    echo '</div>';
} else {
    $IdProject = $_GET['detail_1'];
    $IdMacHd = $_GET['detail_2'];
    $TypeMacDiAsal = $_GET['detail_3'];
    $IdProjectAsal = $_GET['detail_4'];
    $IdProjectTujuan = $_GET['detail_5'];

    //echo 'IdProject = ' . $IdProject . '<br>';
    //echo 'IdProjectAsal = '.$IdProjectAsal.'<br>';
    //echo 'IdProjectTujuan = '.$IdProjectTujuan.'<br>';

    $q1 = mysqli_query($koneksi, "SELECT
                                        tr_project.NmProject,
                                        tr_project.AlmtProject,
                                        tr_project_setting.PakaiKomparasiHarga,
                                        tr_project_setting.PakaiRap,
                                        tr_project_setting.TelegramNotif
                                    FROM
                                        tr_project,
                                        tr_project_setting
                                    WHERE
                                        tr_project.IdProject = '" . $IdProject . "' AND
                                        tr_project.IdProject = tr_project_setting.IdProject 
                                ");

    $data_q1 = mysqli_fetch_array($q1);
    $NmProject = $data_q1['NmProject'];
    $AlmtProject = $data_q1['AlmtProject'];

    $PakaiKomparasiHarga = $data_q1['PakaiKomparasiHarga'];
    $PakaiRap = $data_q1['PakaiRap'];
    $TelegramNotif = $data_q1['TelegramNotif'];

    //mengambil nama project
    $q100 = mysqli_query($koneksi, "SELECT
                                                NmProject AS NmProjectAsal
                                            FROM
                                                tr_project
                                            WHERE
                                                IdProject = '" . $IdProjectAsal . "'
                                        ");
    $data_q100 = mysqli_fetch_assoc($q100);
    $NmProjectAsal = $data_q100['NmProjectAsal'];

    $q200 = mysqli_query($koneksi, "SELECT
                                            NmProject AS NmProjectTujuan
                                        FROM
                                            tr_project
                                        WHERE
                                            IdProject = '" . $IdProjectTujuan . "'
                                    ");
    $data_q200 = mysqli_fetch_assoc($q200);
    $NmProjectTujuan = $data_q200['NmProjectTujuan'];

    if ($IdProject == $IdProjectAsal) {
        $HeaderKata = '#' . $IdProjectAsal . ' <i class="fa-solid fa-angles-left fa-fade"></i> #' . $IdProjectTujuan;
        $HeaderKata1 = $NmProjectAsal . '  <i class="fa-solid fa-angles-left fa-fade"></i> ' . $NmProjectTujuan;
    } else {
        $HeaderKata = '#' . $IdProjectAsal . ' <i class="fa-solid fa-angles-right fa-fade"></i> #' . $IdProjectTujuan;
        $HeaderKata1 = $NmProjectTujuan . ' <i class="fa-solid fa-angles-right fa-fade"></i> ' . $NmProjectAsal;
    }

    //ambil status induk
    $q300 = mysqli_query($koneksi, "SELECT
                                        StatusMacHd AS StatusMacHdIndex
                                    from
                                        tr_mac_hd
                                    where
                                        IdMacHd = '$IdMacHd'
                                ");
    $data_q300 = mysqli_fetch_assoc($q300);
    $StatusMacHdIndex = $data_q300['StatusMacHdIndex'];

    //echo 'StatusMacHdIndex = ' . $StatusMacHdIndex;

?>
    <html>

    <head>
        <meta charset="utf-8">
        <title>Logistics | Transfer</title>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/jquery/jquery.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/moment/moment.min.js"></script>
        <script src="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
        <link rel="stylesheet" href="<?php echo ADMINLTE3_BASE_PATH; ?>/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    </head>

    <body>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12 text-right">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:white'>Project</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media.php?page=c226">Logistics</a></li>
                            <li class="breadcrumb-item"><a style='text-decoration: none; color:aqua' href="media?page=c225&<?php echo ('detail_1=' . $IdProject . '&detail_2=4'); ?>"><?php echo $NmProject; ?></a></li>
                            <li class="breadcrumb-item active"><?php echo $IdMacHd; ?></li>
                        </ol>
                    </div>
                    <div class="col-sm-6 text-left">
                        <h5><?php echo $NmProject; ?><br>
                            <small class="text-muted">Material Transfers</small>
                        </h5>
                    </div>
                    <div class="col-sm-6 text-right">
                        <br>
                        <quote class="text-lg"><?php echo $HeaderKata1; ?></quote>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-sm">
                        <a onclick="location.href='media?page=c225&<?php echo ('detail_1=' . $IdProject . '&detail_2=4'); ?>'" class="btn bg-gradient-secondary btn-xs col-1"><i class="fa-solid fa-backward"></i> Back to List</a>
                    </div>
                </div>

                <br>

                <!-- notif -->
                <div class="row">
                    <div class="col-sm">
                        <div id="alert"></div>
                    </div>
                </div>

                <!-- detail add barang -->
                <form method="POST">
                    <?php
                    if ($StatusMacHdIndex == 'a') {
                    ?>
                        <div class="card">
                            <div class="card-body">


                                <?php
                                if ($IdProject == $IdProjectAsal) {
                                    if (in_array('75_y', $ValidasiInput)) {

                                ?>
                                        <!-- content -->
                                        <div class="row">
                                            <div class="col-sm-2">
                                                <div class="form-group">
                                                    <label class="text-muted small">Brand Name</label>
                                                    <select class="form-control select2" id="IdMsMerek_Detail" name="IdMsMerek_Detail" required>
                                                        <option value="" hidden selected disabled>Pilih merek</option>
                                                        <?php
                                                        $q1 = mysqli_query($koneksi, "SELECT IdMsMerek, NmMsMerek FROM ms_inventory_merek WHERE StatusMsMerek = 'y' ORDER BY NmMsMerek");
                                                        while ($data_q1 = mysqli_fetch_array($q1)) {
                                                            $IdMsMerek_Detail = $data_q1['IdMsMerek'];
                                                            $NmMsMerek_Detail = $data_q1['NmMsMerek'];

                                                            if ($IdMsMerek_Detail <= 9) {
                                                                $IdMsMerek_Code = '00' . $IdMsMerek_Detail;
                                                            } else if ($IdMsMerek_Detail <= 99) {
                                                                $IdMsMerek_Code = '0' . $IdMsMerek_Detail;
                                                            } else {
                                                                $IdMsMerek_Code = $IdMsMerek_Detail;
                                                            }

                                                            echo "<option value=" . $IdMsMerek_Detail . ">" . $IdMsMerek_Code . ' - ' . $NmMsMerek_Detail . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-sm-4">
                                                <div class="form-group">
                                                    <label class="text-muted small">Item Name</label>
                                                    <select class="form-control select2" name="IdBarang_Detail" id="IdBarang_Detail">
                                                        <option value="">Pilih merek dulu</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-sm-3">
                                                <div class="form-group">
                                                    <span id="IdSatuan_Detail1"></span>
                                                </div>
                                            </div>

                                            <div class="col-3">
                                                <div class="form-group">
                                                    <span id="Qoh_Detail1"></span>
                                                </div>
                                            </div>
                                        </div>

                                <?php
                                    }
                                }

                                ?>

                            </div>
                        </div>
                    <?php
                    }
                    ?>

                    <input type="number" id="IdProjectAsalBarang" value="<?php echo $IdProjectAsal; ?>" hidden readonly>
                    <input type="number" id="IdProjectTujuanBarang" value="<?php echo $IdProjectTujuan; ?>" hidden readonly>
                    <input type="text" id="IdMacHd_Detail" value="<?php echo $IdMacHd; ?>" hidden readonly hidden>
                    <input type="text" id="IdProject_Detail" value="<?php echo $IdProject; ?>" readonly hidden>
                </form>


                <div id="list">
                    <div id="countryList"></div>
                </div>

            </div>

            <!-- modal upadte here -->
            <?php
            include 'FormEdit.php';
            include 'Form_PmOriginApproval.php';
            include 'Form_HoApproval.php';
            include 'Form_DestApproval.php';
            ?>


        </section>
    </body>

    </html>

<?php
}
?>


<!-- pilih detail barang -->
<script type="text/javascript">
    $(document).ready(function() {
        //menampilkan data saat load
        FetchRecord();

        $('#IdMsMerek_Detail').change(function() {
            var IdMsMerek_Detail = $('#IdMsMerek_Detail').val();

            $.ajax({
                type: 'POST',
                url: "Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/DetailItem.php",
                data: {
                    IdMsMerek_Detail: IdMsMerek_Detail
                },
                cache: false,
                success: function(msg) {
                    $("#IdBarang_Detail").html(msg);
                }
            });
        });

        // uom 
        $('#IdBarang_Detail').change(function() {
            var IdBarang_Detail = $('#IdBarang_Detail').val();
            var IdProjectLokasiBarangAsal = $('#IdProjectTujuanBarang').val();

            $.ajax({
                type: 'POST',
                url: "Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/DetailUom.php",
                data: {
                    IdBarang_Detail: IdBarang_Detail,
                    a_IdProjectLokasiBarangAsal: IdProjectLokasiBarangAsal,
                },
                cache: false,
                success: function(msg) {
                    $("#IdSatuan_Detail1").html(msg);
                }
            });
        });

        /*
        //qoh
        $('#IdBarang_Detail').change(function() {
            var IdBarang_Detail = $('#IdBarang_Detail').val();
            var IdProjectTerimaBarang = $('#IdProjectTujuanBarang').val();

            $.ajax({
                type: 'POST',
                url: "Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/DetailQoh.php",
                data: {
                    IdBarang_Detail: IdBarang_Detail,
                    IdProjectTerimaBarang: IdProjectTerimaBarang
                },
                cache: false,
                success: function(msg) {
                    $("#Qoh_Detail1").html(msg);
                }
            });
        });
        */


        //edit
        $('#BtnSave_Edit').click(function() {
            $("#Loading_Edit").show();

            var IdMacHd_Edit = $('#IdMacHd_Edit').val();
            var IdMacDt_Edit = $('#IdMacDt_Edit').val();
            var Qty_Edit = $('#Qty_Edit').val();
            var IdBarang_Edit = $('#IdBarang_Edit').val();
            var IdProjectAsalBarang = $('#IdProjectAsalBarang').val();
            var IdProjectTujuanBarang = $('#IdProjectTujuanBarang').val();

            if (Qty_Edit == '') {
                alert('Qty tidak boleh kosong');
                return false;
            }


            $.ajax({
                type: 'post',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/updaterecord.php',
                data: {
                    IdMacHd_Edit: IdMacHd_Edit,
                    IdMacDt_Edit: IdMacDt_Edit,
                    Qty_Edit: Qty_Edit,
                    IdBarang_Edit: IdBarang_Edit,
                    IdProjectAsalBarang: IdProjectAsalBarang,
                    IdProjectTujuanBarang: IdProjectTujuanBarang,
                },

                success: function(data) {
                    if (data == 'true') {
                        $('#Form_Edit').modal('hide');
                        FetchRecord();
                        $('#alert').html('<div class="callout callout-success">Record updated successfully</div>');
                    } else if (data == 'false2') {
                        $("#PesanError_Edit").html("Qty on hand pada cabang yang diminta tidak cukup").show();
                        $("#Loading_Edit").hide();
                    } else if (data == 'false1') {
                        $("#PesanError_Edit").html("Edit gagal, Status document ini sudah berubah").show();
                        $("#Loading_Edit").hide();
                    } else {
                        $("#PesanError_Edit").html("Cek kembali inputan").show();
                        $("#Loading_Edit").hide();
                    }

                }

            })
        })


        //PM origin approval
        $('#BtnApprove_PmOriginApproval').click(function() {
            $("#Loading_PmOriginApproval").show();

            var IdMacHd_PmOriApproval = $('#IdMacHd_PmOriApproval').val();

            if (IdMacHd_PmOriApproval == '') {
                alert('error');
                return false;
            }


            $.ajax({
                type: 'post',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/RequestPmOriginApproval.php',
                data: {
                    IdMacHd_PmOriApproval: IdMacHd_PmOriApproval,
                },

                success: function(data) {
                    if (data == 'true') {
                        $('#Form_PmOriginApproval').modal('hide');
                        FetchRecord();
                        $('#alert').html('<div class="callout callout-success">Request Approved Successfully</div>');
                    } else {
                        $("#PesanError_PmOriginApproval").html("Request Approval Failed").show();
                        $("#Loading_PmOriginApproval").hide();
                    }

                }

            })
        })

        $('#BtnReject_PmOriginApproval').click(function() {
            $("#Loading_PmOriginApproval").show();

            var IdMacHd_PmOriApproval = $('#IdMacHd_PmOriApproval').val();

            if (IdMacHd_PmOriApproval == '') {
                alert('error');
                return false;
            }


            $.ajax({
                type: 'post',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/RejectRequestPmOriginApproval.php',
                data: {
                    IdMacHd_PmOriApproval: IdMacHd_PmOriApproval,
                },

                success: function(data) {
                    if (data == 'true') {
                        $('#Form_PmOriginApproval').modal('hide');
                        FetchRecord();
                        $('#alert').html('<div class="callout callout-success">Request Reject Successfully</div>');
                    } else {
                        $("#PesanError_PmOriginApproval").html("Request Reject Failed").show();
                        $("#Loading_PmOriginApproval").hide();
                    }

                }

            })
        })

        //HO Approval
        $('#BtnApprove_HoApproval').click(function() {
            $("#Loading_HoApproval").show();

            var IdMacHd_HoApproval = $('#IdMacHd_HoApproval').val();

            if (IdMacHd_HoApproval == '') {
                alert('error');
                return false;
            }


            $.ajax({
                type: 'post',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/save_HoApprove.php',
                data: {
                    IdMacHd_HoApproval: IdMacHd_HoApproval,
                },

                success: function(data) {
                    if (data == 'true') {
                        $('#Form_HoApproval').modal('hide');
                        FetchRecord();
                        $('#alert').html('<div class="callout callout-success">HO Approved Successfully</div>');
                    } else {
                        $("#PesanError_HoApproval").html("HO Approval Failed").show();
                        $("#Loading_HoApproval").hide();
                    }

                }

            })
        })

        $('#BtnReject_HoApproval').click(function() {
            $("#Loading_HoApproval").show();

            var IdMacHd_HoApproval = $('#IdMacHd_HoApproval').val();

            if (IdMacHd_HoApproval == '') {
                alert('error');
                return false;
            }


            $.ajax({
                type: 'post',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/save_RejectHoApprove.php',
                data: {
                    IdMacHd_HoApproval: IdMacHd_HoApproval,
                },

                success: function(data) {
                    if (data == 'true') {
                        $('#Form_HoApproval').modal('hide');
                        FetchRecord();
                        $('#alert').html('<div class="callout callout-success">HO Reject Successfully</div>');
                    } else {
                        $("#PesanError_HoApproval").html("HO Reject Failed").show();
                        $("#Loading_HoApproval").hide();
                    }

                }

            })
        })

        //Destination approval
        $('#BtnApprove_DestApproval').click(function() {
            $("#Loading_DestApproval").show();

            var IdMacHd_DestApproval = $('#IdMacHd_DestApproval').val();
            var IdProject_Detail = $('#IdProject_Detail').val();
            var IdProjectLawanDetail = $('#IdProjectTujuanBarang').val();


            if (IdMacHd_DestApproval == '') {
                alert('error');
                return false;
            }


            $.ajax({
                type: 'post',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/save_DestApprove.php',
                data: {
                    IdMacHd_DestApproval: IdMacHd_DestApproval,
                    IdProject_Detail: IdProject_Detail,
                    IdProjectLawanDetail: IdProjectLawanDetail
                },

                success: function(data) {
                    if (data == 'true') {
                        $('#Form_DestApproval').modal('hide');
                        FetchRecord();
                        $('#alert').html('<div class="callout callout-success">Approved Successfully</div>');
                    } else if (data == 'false1') {
                        $("#PesanError_DestApproval").html('Approved Failed, Ada barang yang diminta melebihi stock yang ada di cabang anda.').show();
                        $("#Loading_DestApproval").hide();
                    } else {
                        $("#PesanError_DestApproval").html('Approved Failed').show();
                        $("#Loading_DestApproval").hide();
                    }

                }

            })
        })

        $('#BtnReject_DestApproval').click(function() {
            $("#Loading_DestApproval").show();

            var IdMacHd_DestApproval = $('#IdMacHd_DestApproval').val();
            var IdProject_Detail = $('#IdProject_Detail').val();
            var IdProjectLawanDetail = $('#IdProjectTujuanBarang').val();


            if (IdMacHd_DestApproval == '') {
                alert('error');
                return false;
            }


            $.ajax({
                type: 'post',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/save_RejectDestApprove.php',
                data: {
                    IdMacHd_DestApproval: IdMacHd_DestApproval,
                    IdProject_Detail: IdProject_Detail,
                    IdProjectLawanDetail: IdProjectLawanDetail
                },

                success: function(data) {
                    if (data == 'true') {
                        $('#Form_DestApproval').modal('hide');
                        FetchRecord();
                        $('#alert').html('<div class="callout callout-success">Reject Successfully</div>');
                    } else if (data == 'false1') {
                        $("#PesanError_DestApproval").html('Reject Failed, Ada barang yang diminta melebihi stock yang ada di cabang anda.').show();
                        $("#Loading_DestApproval").hide();
                    } else {
                        $("#PesanError_DestApproval").html('Reject Failed').show();
                        $("#Loading_DestApproval").hide();
                    }

                }

            })
        })

    });

    //menampilkan data
    function FetchRecord() {
        var IdMacHd_Detail = $('#IdMacHd_Detail').val();
        var IdProject_Detail = $('#IdProject_Detail').val();
        //var IdProjectAsalBarang_Detail = $('#IdProjectAsalBarang').val();
        //var IdProjectTujuanBarang_Detail = $('#IdProjectTujuanBarang').val();
        var IdProjectAsalBarang_Detail = $('#IdProjectTujuanBarang').val();
        var IdProjectTujuanBarang_Detail = $('#IdProjectAsalBarang').val();


        $.ajax({
            type: 'post',
            url: 'Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/getrecord.php',
            data: {
                IdMacHd_Detail: IdMacHd_Detail,
                IdProject_Detail: IdProject_Detail,
                IdProjectAsalBarang_Detail: IdProjectAsalBarang_Detail,
                IdProjectTujuanBarang_Detail: IdProjectTujuanBarang_Detail
            },

            success: function(data) {
                if (data != '') {
                    $('#countryList').html(data);
                }
            }
        })
    }

    //delete data satuan
    function DeleteRecord(id) {
        var conf = confirm('are you sure want to delete ?');
        var IdMacHd_Delete = $('#IdMacHd_Detail').val();

        if (conf) {
            $.ajax({
                type: 'post',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/deleterecord.php',
                data: {
                    c_id: id,
                    IdMacHd_Delete: IdMacHd_Delete
                },

                success: function(data) {
                    /*
                    if(data != ''){
                        FetchRecord();
                    }
                    */
                    if (data == 'true') {
                        FetchRecord();
                        $('#alert').html('<div class="callout callout-success">Delete data successfully</div>');
                    } else {
                        FetchRecord();
                        $('#alert').html('<div class="callout callout-danger">Delete data not successfully</div>');
                    }



                }
            })
        }


    }

    //HEADER FUNC
    //request for posting (origin)
    function ReqPosting(id) {
        var conf = confirm('are you sure want to request posting ?');
        var IdMacHd_ReqPost = $('#IdMacHd_Detail').val();
        if (conf) {
            $.ajax({
                type: 'post',
                url: 'Pages/Project/ProjectLogistik/LogistikPerProject/TransferMaterial/DetailTransfer/RequestPosting.php',
                data: {
                    c_id: id,
                    IdMacHd_ReqPost: IdMacHd_ReqPost
                },

                success: function(data) {
                    /*
                    if(data != ''){
                        FetchRecord();
                    }
                    */
                    if (data == 'true') {
                        FetchRecord();
                        $('#alert').html('<div class="callout callout-success">Request Posting success</div>');
                    } else {
                        FetchRecord();
                        $('#alert').html('<div class="callout callout-danger">Request Posting Failed</div>');
                    }



                }
            })
        }


    }

    //PM Approval (origin)
    function PmOriginApproval(id) {
        $("#PesanError_PmOriginApproval, #BtnReset_PmOriginApproval, #Loading_PmOriginApproval").hide();
        $("#ModalTitle_PmOriginApproval").html("PM Origin Approval");
        $('#Form_PmOriginApproval').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdMacHd_PmOriApproval = $("#IdMacHd_Detail").val();
        $("#IdMacHd_PmOriApproval").val(IdMacHd_PmOriApproval).attr("readonly", "readonly");


    }

    //HO Approval
    function HoApproval(id) {
        $("#PesanError_HoApproval, #BtnReset_HoApproval, #Loading_HoApproval").hide();
        $("#ModalTitle_HoApproval").html("HO Approval");
        $('#Form_HoApproval').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdMacHd_HoApproval = $("#IdMacHd_Detail").val();
        $("#IdMacHd_HoApproval").val(IdMacHd_HoApproval).attr("readonly", "readonly");


    }

    //Destination Approval
    function DestApproval(id) {
        $("#PesanError_DestApproval, #BtnReset_DestApproval, #Loading_DestApproval").hide();
        $("#ModalTitle_DestApproval").html("Transfer Approval");
        $('#Form_DestApproval').modal({
            backdrop: 'static',
            keyboard: false
        })

        var IdMacHd_DestApproval = $("#IdMacHd_Detail").val();
        $("#IdMacHd_DestApproval").val(IdMacHd_DestApproval).attr("readonly", "readonly");


    }
</script>

<!-- number arrow -->
<style>
    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }
</style>