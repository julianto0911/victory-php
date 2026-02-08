<div class="row">
    <div class="col-sm">
        <?php
        //echo 'StatusSubkonHd = ' . $StatusSubkonHd . '<br>';
        //card header
        if ($StatusSubkonHd == 'r' or $StatusSubkonHd == 's' or $StatusSubkonHd == 't' or $StatusSubkonHd == 'u' or $StatusSubkonHd == 'v'  or $StatusSubkonHd == 'w'  or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c' or $StatusSubkonHd == 'z' or $StatusSubkonHd == 'f' or $StatusSubkonHd == 'g' or $StatusSubkonHd == 'h') {
        ?>
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title text-sm">Documentations</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="maximize">
                            <i class="fas fa-expand fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus fa-xs"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                            <i class="fas fa-times  fa-xs"></i>
                        </button>
                    </div>
                </div>
            <?php
        } else {
            ?>
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title text-sm">Documentation</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                <i class="fas fa-expand fa-xs"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus fa-xs"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="remove">
                                <i class="fas fa-times  fa-xs"></i>
                            </button>
                        </div>
                    </div>
                <?php
            }
                ?>

                <div class="card-body">
                    <div class="row">
                        <div class="col-sm">
                            <a data-toggle="modal" data-target="#Form_AddDoc" onclick="AddDoc();" class="btn btn-warning btn-xs">Add Document</a>
                        </div>
                    </div>

                    <br>


                    <div class="row">
                        <div class="col-sm">
                            <table class="table table-sm table-hover small" style="width: 100%;">
                                <tbody>
                                    <!-- mengambil document -->
                                    <?php
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                        ms_project_documentations.NmMsDoc,
                                                                        tr_transaksi_upload.NmFile,
                                                                        tr_transaksi_upload.FileLokasi,
                                                                        tr_transaksi_upload.KetUpload,
                                                                        tr_transaksi_upload.IdTrUpload,
                                                                        tr_transaksi_upload.IdMsDoc
                                                                    FROM
                                                                        tr_transaksi_upload,
                                                                        ms_project_documentations
                                                                    WHERE
                                                                        tr_transaksi_upload.TypeTransaksi = 'VDR' AND
                                                                        tr_transaksi_upload.DocNumber = '$IdSupplier' AND
                                                                        ms_project_documentations.IdMsDoc = tr_transaksi_upload.IdMsDoc
                                                                    ");

                                    while ($data_q2 = mysqli_fetch_assoc($q2)) {
                                        $IdTrUpload = $data_q2['IdTrUpload'];
                                        $NmMsDoc = $data_q2['NmMsDoc'];
                                        $FileLokasi = $data_q2['FileLokasi'];
                                        $NmFile = $data_q2['NmFile'];
                                        $IdMsDoc  = $data_q2['IdMsDoc'];

                                    ?>

                                        <tr>
                                            <td>
                                                <a class="btn btn-danger btn-xs btn-xs btn-xs small disabled"><i class="fa-solid fa-lock"></i> </a>
                                                <a class="btn btn-success btn-xs btn-xs btn-xs small disabled"><i class="fa-solid fa-trash"></i> </a>
                                            </td>
                                            <td>
                                                <?php echo $NmMsDoc; ?>
                                            </td>
                                            <td class="col-sm-4 text-right">

                                                <a href="<?php echo $FileLokasi . $NmFile; ?>" rel="noopener" target="_blank"><i class="fa-solid fa-download"></i></a>

                                            </td>
                                        </tr>
                                    <?php


                                    }
                                    ?>

                                    <!-- Other data from upload -->
                                    <?php
                                    $no = 1;
                                    $q1 = mysqli_query($koneksi, "SELECT
                                                                        ms_project_documentations.NmMsDoc,
                                                                        tr_transaksi_upload.FileLokasi,
                                                                        tr_transaksi_upload.NmFile,
                                                                        tr_transaksi_upload.IdTrUpload,
                                                                        tr_transaksi_upload.IdMsDoc,
                                                                        tr_transaksi_upload.StatusTrUpload,
                                                                        tr_transaksi_upload.UploadDate,
                                                                        tr_transaksi_upload.KetUpload,
                                                                        tr_transaksi_upload.UploadBy
                                                                    FROM
                                                                        tr_transaksi_upload,
                                                                        ms_project_documentations
                                                                    WHERE
                                                                        tr_transaksi_upload.IdMsDoc = ms_project_documentations.IdMsDoc AND 
                                                                        tr_transaksi_upload.DocNumber = '" . $IdDraftHd . "'
                                                                ");
                                    $ada_q1 = mysqli_num_rows($q1);

                                    if ($StatusSubkonHd == 'u' or $StatusSubkonHd == 'v' or $StatusSubkonHd == 'w' or $StatusSubkonHd == 'b' or $StatusSubkonHd == 'c' or $StatusSubkonHd == 'z') {


                                        if ($StatusSubkonHd == 'b' or $StatusSubkonHd == 'c'  or $StatusSubkonHd == 'z') {
                                    ?>
                                            <tr>
                                                <td>
                                                    <a class="btn btn-danger btn-xs btn-xs btn-xs small disabled"><i class="fa-solid fa-trash"></i> </a>
                                                    <a class="btn btn-success btn-xs btn-xs btn-xs small disabled"><i class="fa-solid fa-lock"></i> </a>
                                                </td>
                                                <td>
                                                    Surat Perintah Kerja (SPK)
                                                </td>
                                                <td class="col-sm-4 text-right">
                                                    <a href="Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/Report/PrintRealSpk?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdDraftHd . '&detail_3=3&detail_4=' . $NmProject); ?>" target="_blank"><i class="fa-solid fa-download"></i></a>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>
                                                    <a class="btn btn-danger btn-xs btn-xs btn-xs small disabled"><i class="fa-solid fa-trash"></i> </a>
                                                    <a class="btn btn-success btn-xs btn-xs btn-xs small disabled"><i class="fa-solid fa-lock"></i> </a>
                                                </td>
                                                <td>
                                                    Contract
                                                </td>
                                                <td class="col-sm-4 text-right">
                                                    <a href="Pages/Project/ProjectPurchaseOrder/Subcontractor/SubconPerProject/Report/PrintLegal?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=' . $IdDraftHd . '&detail_3=3&detail_4=' . $NmProject); ?>" target="_blank"><i class="fa-solid fa-download"></i></a>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                    } else {
                                        if ($ada_q1 == 0) {
                                            echo '<i class="fa-solid fa-circle-info"></i> Tidak ada document untuk transaksi ini';
                                        }
                                    }


                                    while ($data_q1 = mysqli_fetch_array($q1)) {
                                        $NmMsDoc = $data_q1['NmMsDoc'];
                                        $FileLokasi = $data_q1['FileLokasi'];
                                        $NmFile = $data_q1['NmFile'];
                                        $IdTrUpload = $data_q1['IdTrUpload'];
                                        $IdMsDoc = $data_q1['IdMsDoc'];
                                        $StatusTrUpload = $data_q1['StatusTrUpload'];
                                        $UploadDate = $data_q1['UploadDate'];
                                        $KetUpload = $data_q1['KetUpload'];
                                        $UploadBy = $data_q1['UploadBy'];


                                        ?>
                                        <tr>
                                            <td class="align-middle">
                                                <?php
                                                if ($StatusTrUpload == 'a') {
                                                ?>
                                                    <a data-toggle="modal" data-target="#Form_DelDoc" onclick="DelDoc(<?php echo $no; ?>);" class="btn btn-danger btn-xs btn-xs btn-xs small text-sm"><i class="fa-solid fa-trash"></i></a>
                                                    <a data-toggle="modal" data-target="#Form_LockDoc" onclick="LockDoc(<?php echo $no; ?>);" class="btn btn-success btn-xs btn-xs btn-xs small text-sm"><i class="fa-solid fa-lock"></i></a>
                                                <?php
                                                } else {
                                                ?>
                                                    <a class="btn btn-danger btn-xs disabled btn-xs btn-xs btn-xs small"><i class="fa-solid fa-trash"></i> </a>
                                                    <a class="btn btn-success btn-xs disabled btn-xs btn-xs btn-xs small"><i class="fa-solid fa-lock"></i> </a>
                                                <?php
                                                }
                                                ?>

                                            </td>
                                            <td>
                                                <?php echo $NmMsDoc; ?> <br>
                                                <?php echo $UploadBy . ' @ ' . $UploadDate; ?> <br>
                                                <quote class="text-muted"><?php echo $KetUpload; ?></quote>
                                            </td>
                                            <td class="col-sm-1 text-right">
                                                <a href="<?php echo $FileLokasi . '/' . $NmFile; ?>" target="_blank"><i class="fa-solid fa-download fa-xs"></i></a>
                                            </td>
                                        </tr>

                                        <input type="number" id="IdTrUpload_view-<?php echo $no; ?>" value="<?php echo $IdTrUpload; ?>" hidden>
                                        <input type="number" id="IdMsDoc_view-<?php echo $no; ?>" value="<?php echo $IdMsDoc; ?>" hidden>
                                        <input type="text" id="FileLokasi_view-<?php echo $no; ?>" value="<?php echo $FileLokasi; ?>" hidden>
                                        <input type="text" id="NmFile_view-<?php echo $no; ?>" value="<?php echo $NmFile; ?>" hidden>

                                    <?php
                                        $no++;
                                    }

                                    ?>

                                    <input type="text" id="StatusSubkonHd_view" value="<?php echo $StatusSubkonHd; ?>" readonly hidden>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
                </div>
            </div>
    </div>

    <!-- add new doc -->
    <script>
        function AddDoc() {
            $("#PesanError_AddDoc, #BtnReset_AddDoc, #Loading_AddDoc").hide();
            $("#ModalTitle_AddDoc").html("Add Document");
            $('#Form_AddDoc').modal({
                backdrop: 'static',
                keyboard: false
            });


            //defaulat
            var IdSpkSubkonHd_view = $("#IdSpkSubkonHd_view").val();
            $("#IdDraftHd_FormAddDoc").val(IdSpkSubkonHd_view).attr("readonly", "readonly");

            var IdProjectDefault_view = $("#IdProjectDefault_view").val();
            $("#IdProjectDefault_FormAddDoc").val(IdProjectDefault_view).attr("readonly", "readonly");

            var StatusSubkonHd_view = $("#StatusSubkonHd_view").val();
            $("#StatusSubkonHd_FormAddDoc").val(StatusSubkonHd_view).attr("readonly", "readonly");

        }
    </script>

    <!-- delete doc -->
    <script>
        function DelDoc(no) {
            $("#PesanError_DelDoc, #BtnReset_DelDoc, #Loading_DelDoc").hide();
            $("#ModalTitle_DelDoc").html("Delete Document");
            $('#Form_DelDoc').modal({
                backdrop: 'static',
                keyboard: false
            });

            var IdSpkSubkonHd_view = $("#IdSpkSubkonHd_view").val();
            $("#IdDraftHd_FormDelDoc").val(IdSpkSubkonHd_view).attr("readonly", "readonly");

            var IdProjectDefault_view = $("#IdProjectDefault_view").val();
            $("#IdProjectDefault_FormDelDoc").val(IdProjectDefault_view).attr("readonly", "readonly");

            var IdTrUpload_view = $("#IdTrUpload_view-" + no).val();
            $("#IdTrUpload_FormDelDoc").val(IdTrUpload_view).attr("readonly", "readonly");

            var IdMsDoc_view = $("#IdMsDoc_view-" + no).val();
            $("#IdMsDoc_FormDelDoc").val(IdMsDoc_view).attr("readonly", "readonly");

            var FileLokasi_view = $("#FileLokasi_view-" + no).val();
            $("#FileLokasi_FormDelDoc").val(FileLokasi_view).attr("readonly", "readonly");

            var NmFile_view = $("#NmFile_view-" + no).val();
            $("#NmFile_FormDelDoc").val(NmFile_view).attr("readonly", "readonly");

            var StatusSubkonHd_view = $("#StatusSubkonHd_view").val();
            $("#StatusSubkonHd_FormDelDoc").val(StatusSubkonHd_view).attr("readonly", "readonly");
        }
    </script>

    <!-- lock doc -->
    <script>
        function LockDoc(no) {
            $("#PesanError_LockDoc, #BtnReset_LockDoc, #Loading_LockDoc").hide();
            $("#ModalTitle_LockDoc").html("Lock Document");
            $('#Form_LockDoc').modal({
                backdrop: 'static',
                keyboard: false
            });

            var IdDraftHd_SetupDraftView = $("#IdDraftHd_SetupDraftView").val();
            $("#IdDraftHd_FormLockDoc").val(IdDraftHd_SetupDraftView).attr("readonly", "readonly");

            var IdProjectDefault_SetupDraftView = $("#IdProjectDefault_SetupDraftView").val();
            $("#IdProjectDefault_FormLockDoc").val(IdProjectDefault_SetupDraftView).attr("readonly", "readonly");

            var IdTrUpload_view = $("#IdTrUpload_view-" + no).val();
            $("#IdTrUpload_FormLockDoc").val(IdTrUpload_view).attr("readonly", "readonly");

            var IdMsDoc_view = $("#IdMsDoc_view-" + no).val();
            $("#IdMsDoc_FormLockDoc").val(IdMsDoc_view).attr("readonly", "readonly");

            var StatusSubkonHd_view = $("#StatusSubkonHd_view").val();
            $("#StatusSubkonHd_FormLockDoc").val(StatusSubkonHd_view).attr("readonly", "readonly");

        }
    </script>