<div class="row">
    <div class="col-sm">
        <div class="card card-primary">

            <div class="card-header py-2 px-3 d-flex align-items-center justify-content-between">
                <h3 class="card-title text-sm mb-0">Documentations</h3>
                <div class="card-tools ml-auto d-flex align-items-center">
                    <button type="button" class="btn btn-tool" data-card-widget="maximize">
                        <i class="fas fa-expand fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus fa-xs"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times fa-xs"></i>
                    </button>
                </div>
            </div>

            <div class="card-body">
                <?php
                if (in_array('60_y', $ValidasiAccess)) {
                ?>
                    <div class="row">
                        <div class="col-sm">
                            <?php
                            if ($StatusPoHd != 'f') {
                                if (in_array('60_y', $ValidasiInput) and $StatusPoHd != 'y') {
                            ?>
                                    <a data-toggle="modal" data-target="#Form_AddDoc" onclick="AddDoc();" class="btn btn-warning btn-xs">Add Document</a>
                                <?php
                                } else {
                                ?>
                                    <a class="btn btn-warning btn-xs disabled">Add Document</a>
                                <?php
                                }
                            } else {
                                ?>
                                <a class="btn btn-warning btn-xs disabled">Add Document</a>
                            <?php
                            }
                            ?>

                        </div>
                    </div>

                    <br>

                    <div class="row">
                        <div class="col-sm">
                            <table class="table table-sm table-hover small" style="width: 100%;">
                                <tbody>




                                    <tr>
                                        <td>
                                            <a class="btn btn-danger btn-xs disabled "><i class="fa-solid fa-trash"></i></a>
                                            <a class="btn btn-success btn-xs disabled small"><i class="fa-solid fa-lock"></i></a>
                                        </td>
                                        <td>
                                            Purchase Order (latest)
                                        </td>
                                        <td class="col-sm-4 text-right">
                                            <a href="Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Report/PoReportPrint.php?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=2&detail_3=' . $IdPoHd); ?>" rel="noopener" target="_blank"><i class="fa-solid fa-download"></i></a>
                                        </td>
                                    </tr>



                                    <?php
                                    $q2 = mysqli_query($koneksi, "SELECT
                                                                                IdPoHd
                                                                            FROM
                                                                                tr_po_hd_old
                                                                            WHERE
                                                                                IdPoHd = '" . $IdPoHd . "'
                                                                            ");
                                    $ada_q2 = mysqli_num_rows($q2);

                                    if ($ada_q2) {
                                    ?>
                                        <tr>
                                            <td>
                                                <a class="btn btn-danger btn-xs disabled"><i class="fa-solid fa-trash"></i> </a>
                                                <a class="btn btn-success btn-xs disabled"><i class="fa-solid fa-lock"></i> </a>

                                            </td>
                                            <td>
                                                Purchase Order (Old)
                                            </td>
                                            <td class="col-sm-4 text-right">
                                                <a href="Pages/Project/ProjectPurchaseOrder/Material/MaterialPerProject/Po/Report/PoReportPrint_Old?<?php echo ('detail_1=' . $IdProjectDefault . '&detail_2=2&detail_3=' . $IdPoHd); ?>" rel="noopener" target="_blank"><i class="fa-solid fa-download"></i></a>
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
                                                                                    tr_transaksi_upload.DocNumber = '" . $IdPoHd . "'
                                                                            ");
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
                                            <td>
                                                <?php
                                                if ($StatusTrUpload == 'a' and $StatusPoHd != 'f') {
                                                    if (in_array('60_y', $ValidasiInput)) {
                                                ?>
                                                        <a data-toggle="modal" data-target="#Form_DelDoc" onclick="DelDoc(<?php echo $no; ?>);" class="btn btn-danger btn-xs"><i class="fa-solid fa-trash"></i> </a>
                                                    <?php
                                                    } else {
                                                    ?>
                                                        <a class="btn btn-danger btn-xs disabled"><i class="fa-solid fa-trash"></i> </a>
                                                    <?php
                                                    }

                                                    if (in_array('60_y', $ValidasiPost)) {
                                                    ?>
                                                        <a data-toggle="modal" data-target="#Form_LockDoc" onclick="LockDoc(<?php echo $no; ?>);" class="btn btn-success btn-xs"><i class="fa-solid fa-lock"></i> </a>
                                                    <?php
                                                    } else {
                                                    ?>
                                                        <a class="btn btn-success btn-xs disabled"><i class="fa-solid fa-lock"></i> </a>
                                                    <?php
                                                    }
                                                } else {
                                                    ?>
                                                    <a class="btn btn-danger btn-xs disabled"><i class="fa-solid fa-trash"></i> </a>
                                                    <a class="btn btn-success btn-xs disabled"><i class="fa-solid fa-lock"></i> </a>
                                                <?php
                                                }

                                                ?>

                                            </td>
                                            <td>
                                                <?php echo ucwords($NmMsDoc); ?><br>
                                                <?php echo $UploadBy . ' @ ' . $UploadDate; ?> <br>
                                                <quote class="text-muted"><?php echo $KetUpload; ?></quote>
                                            </td>


                                            <td class="col-sm-4 text-right">
                                                <a href="<?php echo $FileLokasi . '/' . $NmFile; ?>" target="_blank"><i class="fa-solid fa-download"></i></a>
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
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php
                } else {
                    echo '<i class="fa-solid fa-eye-low-vision"></i> You dont have permission to access this menu';
                }
                ?>

            </div>
        </div>
    </div>
</div>

<!-- add new task -->
<script>
    function AddDoc() {
        $("#PesanError_AddDoc, #BtnReset_AddDoc, #Loading_AddDoc").hide();
        $("#ModalTitle_AddDoc").html("Add Document");
        $('#Form_AddDoc').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdPoHd_view = $("#IdPoHd_view").val();
        $("#IdPoHd_FormAddDoc").val(IdPoHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormAddDoc").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdDiv_Pengirim_view = $("#IdDiv_Pengirim_view").val();
        $("#IdDivPengirim_FormAddDoc").val(IdDiv_Pengirim_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormAddDoc").val(AsalTransaksi_view).attr("readonly", "readonly");
    }
</script>

<!-- delete new task -->
<script>
    function DelDoc(no) {
        $("#PesanError_DelDoc, #BtnReset_DelDoc, #Loading_DelDoc").hide();
        $("#ModalTitle_DelDoc").html("Delete Document");
        $('#Form_DelDoc').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdPoHd_view = $("#IdPoHd_view").val();
        $("#IdPoHd_FormDelDoc").val(IdPoHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormDelDoc").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdDiv_Pengirim_view = $("#IdDiv_Pengirim_view").val();
        $("#IdDivPengirim_FormDelDoc").val(IdDiv_Pengirim_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormDelDoc").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTrUpload_view = $("#IdTrUpload_view-" + no).val();
        $("#IdTrUpload_FormDelDoc").val(IdTrUpload_view).attr("readonly", "readonly");

        var IdMsDoc_view = $("#IdMsDoc_view-" + no).val();
        $("#IdMsDoc_FormDelDoc").val(IdMsDoc_view).attr("readonly", "readonly");

        var FileLokasi_view = $("#FileLokasi_view-" + no).val();
        $("#FileLokasi_FormDelDoc").val(FileLokasi_view).attr("readonly", "readonly");

        var NmFile_view = $("#NmFile_view-" + no).val();
        $("#NmFile_FormDelDoc").val(NmFile_view).attr("readonly", "readonly");
    }
</script>

<!-- lock new task -->
<script>
    function LockDoc(no) {
        $("#PesanError_LockDoc, #BtnReset_LockDoc, #Loading_LockDoc").hide();
        $("#ModalTitle_LockDoc").html("Lock Document");
        $('#Form_LockDoc').modal({
            backdrop: 'static',
            keyboard: false
        });

        var IdPoHd_view = $("#IdPoHd_view").val();
        $("#IdPoHd_FormLockDoc").val(IdPoHd_view).attr("readonly", "readonly");

        var IdProjectDefault_view = $("#IdProjectDefault_view").val();
        $("#IdProjectDefault_FormLockDoc").val(IdProjectDefault_view).attr("readonly", "readonly");

        var IdDiv_Pengirim_view = $("#IdDiv_Pengirim_view").val();
        $("#IdDivPengirim_FormLockDoc").val(IdDiv_Pengirim_view).attr("readonly", "readonly");

        var AsalTransaksi_view = $("#AsalTransaksi_view").val();
        $("#AsalTransaksi_FormLockDoc").val(AsalTransaksi_view).attr("readonly", "readonly");

        var IdTrUpload_view = $("#IdTrUpload_view-" + no).val();
        $("#IdTrUpload_FormLockDoc").val(IdTrUpload_view).attr("readonly", "readonly");

        var IdMsDoc_view = $("#IdMsDoc_view-" + no).val();
        $("#IdMsDoc_FormLockDoc").val(IdMsDoc_view).attr("readonly", "readonly");

    }
</script>